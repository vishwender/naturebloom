<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminCatalogValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_a_generated_product_slug_must_be_unique_but_can_be_kept_on_update(): void
    {
        $product = Product::factory()->create(['name' => 'Money Plant', 'slug' => 'money-plant']);
        $fields = ['category_id' => $product->category_id, 'name' => 'Money Plant', 'price' => 100, 'slug' => ''];

        $this->post(route('admin.products.store'), $fields)
            ->assertSessionHasErrors(['slug' => 'Another product already uses this slug. Enter a different slug.']);
        $this->assertDatabaseCount('products', 1);

        $this->put(route('admin.products.update', $product), $fields)->assertSessionHasNoErrors();
        $this->assertSame('money-plant', $product->refresh()->slug);

        $this->post(route('admin.products.store'), [...$fields, 'slug' => 'money-plant-large'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['slug' => 'money-plant-large']);
    }

    public function test_a_generated_category_slug_must_be_unique_but_can_be_kept_on_update(): void
    {
        $category = Category::factory()->create(['name' => 'Ferns', 'slug' => 'ferns']);

        $this->post(route('admin.categories.store'), ['name' => 'Ferns', 'slug' => ''])
            ->assertSessionHasErrors(['slug' => 'Another category already uses this slug. Enter a different slug.']);
        $this->assertDatabaseCount('categories', 1);

        $this->put(route('admin.categories.update', $category), ['name' => 'Ferns', 'slug' => ''])->assertSessionHasNoErrors();
        $this->assertSame('ferns', $category->refresh()->slug);
    }

    public function test_a_name_that_cannot_form_a_slug_asks_for_one(): void
    {
        $category = Category::factory()->create();

        $this->post(route('admin.categories.store'), ['name' => '!!!'])->assertSessionHasErrors('slug');
        $this->post(route('admin.products.store'), ['category_id' => $category->id, 'name' => '!!!', 'price' => 100])
            ->assertSessionHasErrors('slug');
    }

    public function test_a_blank_category_sort_order_becomes_zero_and_an_omitted_one_is_kept(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Mosses', 'sort_order' => ''])->assertSessionHasNoErrors();
        $category = Category::sole();
        $this->assertSame(0, (int) $category->sort_order);

        $category->update(['sort_order' => 5]);
        $this->put(route('admin.categories.update', $category), ['name' => 'Mosses'])->assertSessionHasNoErrors();
        $this->assertSame(5, (int) $category->refresh()->sort_order);

        $this->put(route('admin.categories.update', $category), ['name' => 'Mosses', 'sort_order' => ''])->assertSessionHasNoErrors();
        $this->assertSame(0, (int) $category->refresh()->sort_order);
    }

    #[DataProvider('invalidSalePrices')]
    public function test_an_invalid_sale_price_is_rejected(string $salePrice): void
    {
        $this->post(route('admin.products.store'), [
            'category_id' => Category::factory()->create()->id,
            'name' => 'Rose',
            'price' => '100',
            'sale_price' => $salePrice,
        ])->assertSessionHasErrors('sale_price');
        $this->assertDatabaseCount('products', 0);
    }

    /** @return array<string, array{string}> */
    public static function invalidSalePrices(): array
    {
        return [
            'zero' => ['0'],
            'same as the price' => ['100'],
            'above the price' => ['150'],
        ];
    }

    public function test_a_lower_or_blank_sale_price_is_accepted(): void
    {
        $product = Product::factory()->create();
        $fields = ['category_id' => $product->category_id, 'name' => 'Rose', 'price' => '100'];

        $this->put(route('admin.products.update', $product), [...$fields, 'sale_price' => '99.50'])->assertSessionHasNoErrors();
        $this->assertSame('99.50', $product->refresh()->sale_price);

        $this->put(route('admin.products.update', $product), [...$fields, 'sale_price' => ''])->assertSessionHasNoErrors();
        $this->assertNull($product->refresh()->sale_price);
    }

    public function test_photos_can_be_reordered_only_within_their_own_product(): void
    {
        $product = Product::factory()->create();
        $first = $product->images()->create(['image' => 'products/a.jpg', 'sort_order' => 1]);
        $second = $product->images()->create(['image' => 'products/b.jpg', 'sort_order' => 2]);
        $foreign = Product::factory()->create()->images()->create(['image' => 'products/c.jpg', 'sort_order' => 7]);
        $url = route('admin.products.images.sort', $product);

        $this->postJson($url, ['images' => [$second->id, $first->id]])->assertOk()->assertJson(['success' => true]);
        $this->assertSame([$second->id, $first->id], $product->images()->pluck('id')->all());

        $this->postJson($url, ['images' => [$first->id, $foreign->id]])->assertForbidden();
        $this->assertSame([$second->id, $first->id], $product->images()->pluck('id')->all());
        $this->assertSame(7, (int) $foreign->refresh()->sort_order);

        $this->actingAs(User::factory()->create())->postJson($url, ['images' => [$first->id]])->assertForbidden();
    }

    public function test_unused_detail_urls_do_not_crash(): void
    {
        $product = Product::factory()->create();

        $this->get('/admin/products/'.$product->id)->assertMethodNotAllowed();
        $this->get('/admin/categories/'.$product->category_id)->assertMethodNotAllowed();
    }
}
