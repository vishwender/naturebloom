<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\NurseryCatalogSeeder;
use Database\Seeders\StoreCategorySeeder;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NurseryCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_category_tiles_only_show_active_featured_categories(): void
    {
        Category::factory()->create(['featured' => false]);
        Category::factory()->create(['featured' => true, 'status' => false]);
        $this->get('/')->assertOk()->assertDontSee('class="nb-categories"', false);

        $featured = Category::factory()->create(['featured' => true]);
        $html = $this->get('/')->assertOk()->getContent();
        $tiles = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');

        $this->assertCount(1, $tiles);
        $this->assertSame(route('shop.category', $featured->slug), $tiles->item(0)->getAttribute('href'));
    }

    public function test_all_categories_lists_active_categories_before_showing_the_selected_plants(): void
    {
        $featured = Category::factory()->create(['featured' => true, 'sort_order' => 2]);
        $other = Category::factory()->create(['featured' => false, 'sort_order' => 1]);
        Category::factory()->create(['status' => false]);
        Product::factory()->for($featured)->create(['name' => 'Pink Rose']);
        Product::factory()->for($other)->create(['name' => 'Boston Fern']);

        $this->get('/')->assertOk()->assertSee(route('shop.categories'));
        $html = $this->get(route('shop.categories'))->assertOk()
            ->assertDontSeeText('Pink Rose')->assertDontSeeText('Boston Fern')->getContent();
        $tiles = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('.nb-categories a');

        $this->assertCount(2, $tiles);
        $this->assertSame(route('shop.category', $other->slug), $tiles->item(0)->getAttribute('href'));
        $this->get($tiles->item(0)->getAttribute('href'))->assertOk()
            ->assertSeeText('Boston Fern')->assertDontSeeText('Pink Rose');
    }

    public function test_import_preserves_existing_prices_and_groups_seasonal_flowers(): void
    {
        $this->seed(NurseryCatalogSeeder::class);
        $rose = Product::where('slug', 'rose')->firstOrFail();
        $rose->update(['price' => 245, 'stock_quantity' => 7]);

        $this->seed(NurseryCatalogSeeder::class);
        $this->assertDatabaseCount('products', 56);
        $this->assertDatabaseCount('categories', 8);
        $this->assertDatabaseHas('products', ['id' => $rose->id, 'price' => 245, 'stock_quantity' => 7]);
        $this->get(route('shop.category', 'flowering-plants'))->assertOk()->assertSeeText('Daisy');
    }

    public function test_mixed_cart_can_be_sent_to_the_nursery_for_a_quote(): void
    {
        $this->seed(NurseryCatalogSeeder::class);
        $plant = Product::where('slug', 'thyme')->firstOrFail();
        $rose = Product::where('slug', 'rose')->firstOrFail();
        $rose->update(['price' => 245, 'stock_quantity' => 2]);

        $this->get(route('shop.category', 'herbs-medicinal-plants'))->assertOk()->assertSeeText('Add to Cart');
        $this->get(route('products.show', 'thyme'))->assertOk()->assertSeeText('Add to Cart');
        foreach ([$plant, $plant, $rose] as $product) {
            $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1])
                ->assertRedirect(route('cart.index'));
        }
        $this->patch(route('cart.update', $plant->id.':0'), ['quantity' => 3])->assertSessionHasNoErrors();
        $this->get(route('cart.index'))->assertOk()
            ->assertSeeText('Send Cart on WhatsApp')
            ->assertSee('https://wa.me/'.config('services.whatsapp.enquiry_number').'?text=')
            ->assertSee(rawurlencode("Thyme × 3\n- Rose × 1"))
            ->assertSeeText('On request')->assertDontSeeText('₹0')->assertDontSeeText('Proceed to Checkout');
        $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
        $this->post(route('checkout.store'))->assertRedirect(route('cart.index'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_category_pagination_keeps_the_selected_sort_order(): void
    {
        $this->seed(NurseryCatalogSeeder::class);
        $url = route('shop.category', 'succulents-cacti').'?sort=name';

        $this->get($url)->assertOk()
            ->assertSeeText('Showing 1–20 of 24 results')
            ->assertSee($url.'&page=2')
            ->assertSee('rel="next"', false);

        $this->get($url.'&page=2')->assertOk()
            ->assertSeeText('Showing 21–24 of 24 results')
            ->assertSee($url.'&page=1')
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_category_merge_keeps_existing_products_and_old_links(): void
    {
        $seasonal = Category::factory()->create(['slug' => 'seasonal-flowers']);
        $landscaping = Category::factory()->create(['slug' => 'landscaping']);
        $daisy = Product::factory()->for($seasonal)->create();
        $tree = Product::factory()->for($landscaping)->create();

        $this->seed(StoreCategorySeeder::class);
        $this->seed(StoreCategorySeeder::class);

        $this->assertSame('flowering-plants', $daisy->refresh()->category->slug);
        $this->assertSame('outdoor-plants', $tree->refresh()->category->slug);
        $this->get('/category/seasonal-flowers')->assertRedirect('/category/flowering-plants');
        $this->get('/category/landscaping')->assertRedirect('/category/outdoor-plants');
        $this->assertSame(6, Category::where('status', true)->count());
        $this->get('/')->assertOk()->assertSeeText('Bringing Nature Closer to You')
            ->assertSeeText('Exotic & Rare Plants')->assertSeeText('Miniature Garden & Pebbles')
            ->assertSeeText('Succulents & Cactus')->assertSeeText('Indoor & Ornamental Plants')
            ->assertSeeText('Outdoor & Landscaping Plants')->assertDontSeeText('Seasonal Flowers');
    }
}
