<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubcategoryTest extends TestCase
{
    use RefreshDatabase;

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
}
