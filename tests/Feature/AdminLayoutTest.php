<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    #[DataProvider('adminPages')]
    public function test_the_menu_highlights_only_the_current_section(string $route, string $section): void
    {
        $current = $this->page(route($route))->querySelectorAll('.admin-nav [aria-current="page"]');

        $this->assertCount(1, $current);
        $this->assertSame($section, trim($current->item(0)->textContent));
    }

    /** @return array<string, array{string, string}> */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['admin.dashboard', 'Dashboard'],
            'products' => ['admin.products.index', 'Products'],
            'new product' => ['admin.products.create', 'Products'],
            'categories' => ['admin.categories.index', 'Categories'],
            'storefront' => ['admin.storefront.edit', 'Storefront'],
            'orders' => ['admin.orders.index', 'Orders'],
            'enquiries' => ['admin.enquiries.index', 'WhatsApp Enquiries'],
            'contact messages' => ['admin.contact-messages.index', 'Contact Messages'],
        ];
    }

    public function test_products_without_a_price_show_price_on_request(): void
    {
        $category = Category::factory()->create();
        Product::factory()->for($category)->create(['name' => 'Unpriced Fern', 'price' => 0]);
        Product::factory()->for($category)->create(['name' => 'Priced Rose', 'price' => 349]);

        $prices = [];
        foreach ($this->page(route('admin.products.index'))->querySelectorAll('.admin-catalog-table tbody tr') as $row) {
            $prices[trim($row->querySelector('.admin-product-info strong')->textContent)] = trim($row->querySelectorAll('td')->item(2)->textContent);
        }

        $this->assertEquals(['Unpriced Fern' => 'Price on request', 'Priced Rose' => '₹349'], $prices);
    }

    public function test_every_product_form_field_has_a_label(): void
    {
        $page = $this->page(route('admin.products.create'));
        $fields = $page->querySelectorAll('.admin-content input:not([type="hidden"]), .admin-content select, .admin-content textarea');
        $this->assertGreaterThan(0, $fields->length);

        foreach ($fields as $field) {
            $label = $field->closest('label') ?? $page->querySelector('label[for="'.$field->id.'"]');
            $this->assertNotNull($label, 'Missing label for '.$field->getAttribute('name'));
        }
    }

    private function page(string $url): HTMLDocument
    {
        return HTMLDocument::createFromString($this->get($url)->assertOk()->getContent(), LIBXML_NOERROR);
    }
}
