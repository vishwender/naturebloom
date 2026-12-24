<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubcategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_table_and_product_form_keep_three_levels_together(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $root = Category::factory()->create(['name' => 'Flowers']);
        $child = Category::factory()->for($root, 'parent')->create(['name' => 'Summer']);
        $leaf = Category::factory()->for($child, 'parent')->create(['name' => 'Annuals']);
        Category::factory()->create(['name' => 'Herbs', 'slug' => 'herbs']);
        Category::factory()->create(['name' => 'Herbs', 'slug' => 'garden-herbs']);
        $product = Product::factory()->for($leaf)->create();

        $html = $this->get(route('admin.categories.index'))->assertOk()->getContent();
        $rows = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.admin-category-info');
        $this->assertCount(5, $rows);
        foreach (['Flowers', 'Summer', 'Annuals'] as $level => $name) {
            $this->assertSame((string) $level, $rows->item($level)->getAttribute('data-depth'));
            $this->assertSame($name, trim($rows->item($level)->querySelector('strong')->textContent));
        }

        $html = $this->get(route('admin.products.edit', $product))->assertOk()
            ->assertSeeTextInOrder(['Flowers › Summer', 'Flowers › Summer › Annuals', 'Herbs (herbs)'])
            ->assertSeeText('Herbs (garden-herbs)')->getContent();
        $selected = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('select[name="category_id"] option[selected]');
        $this->assertSame((string) $leaf->id, $selected->getAttribute('value'));
    }

    public function test_admin_can_reorder_all_homepage_categories_from_a_filtered_list(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $rose = Category::factory()->create(['name' => 'Roses', 'featured' => true, 'sort_order' => 0]);
        $fern = Category::factory()->create(['name' => 'Ferns', 'featured' => true, 'sort_order' => 8]);
        $hidden = Category::factory()->create(['featured' => false, 'sort_order' => 7]);
        $url = route('admin.categories.index', ['q' => 'Roses']);

        $this->get($url)->assertOk()->assertSee('positions['.$fern->id.']')
            ->assertDontSee('positions['.$hidden->id.']');

        $this->from($url)->patch(route('admin.categories.featured.order'), [
            'positions' => [$rose->id => 2, $fern->id => 1, $hidden->id => 3],
        ])->assertRedirect($url)->assertSessionHasNoErrors();

        $this->assertSame(7, $hidden->refresh()->sort_order);
        $html = $this->get('/')->assertOk()->getContent();
        $tiles = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');
        $this->assertSame('Ferns', trim($tiles->item(0)->textContent));
        $this->assertSame('Roses', trim($tiles->item(1)->textContent));
    }

    public function test_invalid_positions_do_not_change_the_order(): void
    {
        $category = Category::factory()->create(['featured' => true, 'sort_order' => 4]);
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->patch(route('admin.categories.featured.order'), ['positions' => [$category->id => -1]])
            ->assertSessionHasErrors('positions.'.$category->id);
        $this->assertSame(4, $category->refresh()->sort_order);
    }

    public function test_admin_can_start_and_save_a_subcategory_under_a_parent(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $parent = Category::factory()->create(['name' => 'Indoor Plants']);
        $createUrl = route('admin.categories.create', ['parent_id' => $parent->id]);

        $this->actingAs($admin)->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee($createUrl);

        $this->get($createUrl)
            ->assertOk()
            ->assertSee('Add a subcategory under Indoor Plants.')
            ->assertSee('value="'.$parent->id.'"', false)
            ->assertSee('selected', false);

        $this->post(route('admin.categories.store'), [
            'name' => 'Ferns',
            'parent_id' => $parent->id,
            'status' => true,
            'sort_order' => 0,
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Ferns',
            'slug' => 'ferns',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_admin_can_create_a_third_level_but_cannot_exceed_it_or_create_cycles(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $root = Category::factory()->create(['name' => 'Flowers']);
        $middle = Category::factory()->for($root, 'parent')->create(['name' => 'Summer']);
        $url = route('admin.categories.create', ['parent_id' => $middle->id]);
        $this->get(route('admin.categories.index'))->assertOk()->assertSee($url);
        $this->get($url)->assertOk()->assertSeeText('Flowers › Summer');
        $this->post(route('admin.categories.store'), [
            'name' => 'Climbers', 'parent_id' => $middle->id, 'status' => true,
        ])->assertSessionHasNoErrors();
        $leaf = $middle->children()->sole();
        $this->get(route('admin.products.create'))->assertOk()->assertSeeText('Flowers › Summer › Climbers');
        $this->get(route('admin.categories.index'))->assertDontSee(route('admin.categories.create', ['parent_id' => $leaf->id]));
        $this->post(route('admin.categories.store'), [
            'name' => 'Too deep', 'parent_id' => $leaf->id,
        ])->assertSessionHasErrors('parent_id');

        $other = Category::factory()->create();
        $branch = Category::factory()->for($other, 'parent')->create();
        foreach ([[$root, $other], [$middle, $branch], [$middle, $leaf], [$leaf, $leaf], [$other, $branch]] as [$category, $parent]) {
            $this->put(route('admin.categories.update', $category), [
                'name' => $category->name, 'parent_id' => $parent->id,
            ])->assertSessionHasErrors('parent_id');
        }

        $this->put(route('admin.categories.update', $middle), [
            'name' => 'Summer', 'parent_id' => $other->id, 'status' => true,
        ])->assertSessionHasNoErrors();
        $this->assertSame($other->id, $middle->refresh()->parent_id);
    }

    public function test_shoppers_can_browse_three_levels_and_view_all_descendant_products(): void
    {
        $root = Category::factory()->create(['name' => 'Flowers']);
        $middle = Category::factory()->for($root, 'parent')->create(['name' => 'Summer']);
        $leaf = Category::factory()->for($middle, 'parent')->create(['name' => 'Climbers']);
        $product = Product::factory()->for($leaf)->create(['name' => 'Flame Vine']);
        Product::factory()->for($root)->create(['name' => 'Garden Rose']);
        Product::factory()->create(['name' => 'Unrelated plant']);

        $this->get(route('shop.category', $middle->slug))->assertOk()
            ->assertSee(route('shop.category', $leaf->slug));
        $this->get(route('shop.category', $leaf->slug))->assertOk()
            ->assertSeeText('Flame Vine')->assertDontSeeText('Garden Rose');
        $this->get(route('shop.index', ['category' => $root->slug]))->assertOk()
            ->assertSeeText('Garden Rose')->assertSeeText('Flame Vine')->assertDontSeeText('Unrelated plant');
        $this->get(route('products.show', $product->slug))->assertOk()
            ->assertSeeInOrder([route('shop.category', $root->slug), route('shop.category', $middle->slug), route('shop.category', $leaf->slug)]);
    }
}
