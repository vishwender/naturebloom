<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_public_pages_and_active_catalog_entries_once(): void
    {
        $category = Category::factory()->create(['status' => true]);
        Category::factory()->create(['status' => false]);
        $product = Product::factory()->for($category)->create();
        Product::factory()->for($category)->create(['status' => false]);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);
        $xml->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        $this->assertEqualsCanonicalizing([
            route('home'), route('shop.index'), route('shop.categories'), route('about'),
            route('shipping'), route('contact.index'), route('terms'), route('privacy'),
            route('shop.category', $category->slug), route('products.show', $product->slug),
        ], array_map('strval', $xml->xpath('/sm:urlset/sm:url/sm:loc')));
    }

    public function test_storefront_links_to_the_sitemap(): void
    {
        $this->get('/about')->assertOk()->assertSee('rel="sitemap" type="application/xml" href="'.route('sitemap').'"', false);
    }
}
