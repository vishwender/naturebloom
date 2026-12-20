<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class AdminCatalogFiltersTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_search_combines_sku_category_visibility_and_stock(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $category = Category::factory()->create();
        $attributes = ['category_id' => $category->id, 'status' => false, 'featured' => true, 'stock_quantity' => 5];
        $match = Product::factory()->create(['sku' => 'FERN-123'] + $attributes);
        Product::factory()->create(['sku' => 'FERN-124', 'manage_stock' => false] + $attributes);
        Product::factory()->create(['sku' => 'FERN-125', 'status' => true] + $attributes);
        Product::factory()->create(['sku' => 'ROSE-126'] + $attributes);
        Product::factory()->create(['sku' => 'FERN-127', 'category_id' => Category::factory()] + $attributes);

        $this->get(route('admin.products.index', [
            'q' => 'FERN-', 'featured' => '1', 'status' => '0', 'category_id' => $category->id, 'stock' => 'low',
        ]))->assertOk()->assertSeeText('FERN-123')
            ->assertViewHas('products', fn (LengthAwarePaginator $products): bool => $products->modelKeys() === [$match->id]);

        $this->get(route('admin.products.index', ['stock' => 'out']))->assertOk()->assertSeeText('No products found.');
        $this->get(route('admin.products.index'))->assertOk()->assertSeeText('ROSE-126');
    }

    public function test_categories_can_be_narrowed_by_parent_search_status_and_featured_flag(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $parent = Category::factory()->create();
        $attributes = ['parent_id' => $parent->id, 'status' => false, 'featured' => false];
        $match = Category::factory()->create(['name' => 'Indoor ferns'] + $attributes);
        Category::factory()->create(['name' => 'Outdoor ferns', 'featured' => true] + $attributes);
        Category::factory()->create(['name' => 'Grasses'] + $attributes);
        Category::factory()->create(['name' => 'Garden ferns', 'parent_id' => null] + $attributes);

        $this->get(route('admin.categories.index', [
            'q' => 'ferns', 'parent' => $parent->id, 'status' => '0', 'featured' => '0',
        ]))->assertOk()->assertSeeText('Indoor ferns')
            ->assertViewHas('categories', fn (LengthAwarePaginator $categories): bool => $categories->modelKeys() === [$match->id]);
    }

    public function test_category_pagination_keeps_filters(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Category::factory()->count(21)->create(['status' => false]);
        Category::factory()->create();

        $this->get(route('admin.categories.index', ['parent' => 'root', 'status' => '0']))
            ->assertOk()->assertSee('parent=root&status=0&page=2')
            ->assertViewHas('categories', fn (LengthAwarePaginator $categories): bool => $categories->total() === 21);
    }
}
