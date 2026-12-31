<?php

namespace Tests\Feature;

use App\Models\CartEnquiry;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StoreWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_plant_hidden_after_being_added_must_be_removed_before_sending_the_cart(): void
    {
        $rose = Product::factory()->create(['name' => 'Rose']);
        $fern = Product::factory()->create(['name' => 'Fern']);
        $this->addToCart($rose);
        $this->addToCart($fern);
        $rose->update(['status' => false]);
        $message = 'No longer available: Rose. Remove from your cart to continue.';

        $this->sendEnquiry()->assertRedirect(route('cart.index'))->assertSessionHasErrors(['cart' => $message]);
        $this->assertDatabaseCount('cart_enquiries', 0);
        $this->patch(route('cart.update', $rose->id.':0'), ['quantity' => 2])->assertSessionHasErrors(['cart' => $message]);

        $this->delete(route('cart.destroy', $rose->id.':0'));
        $this->sendEnquiry()->assertSessionHasNoErrors();
        $this->assertSame(['Fern'], array_column(CartEnquiry::sole()->items, 'name'));
    }

    public function test_a_removed_colour_cannot_be_sent(): void
    {
        $rose = Product::factory()->create(['name' => 'Rose']);
        $red = $rose->variants()->create(['name' => 'Red', 'status' => true]);
        $this->addToCart($rose, $red->id);
        $red->delete();

        $this->sendEnquiry()->assertSessionHasErrors(['cart' => 'No longer available: Rose (Red). Remove from your cart to continue.']);
    }

    public function test_converting_an_enquiry_shows_what_was_requested_even_if_it_is_gone(): void
    {
        $rose = Product::factory()->create(['name' => 'Rose']);
        $this->addToCart($rose);
        $this->addToCart(Product::factory()->create(['name' => 'Fern']));
        $this->sendEnquiry()->assertSessionHasNoErrors();
        $rose->delete();

        $this->actingAsAdmin();
        $html = $this->get(route('admin.enquiries.convert', CartEnquiry::sole()))->assertOk()
            ->assertSeeTextInOrder(['Rose × 1', 'no longer available', 'Fern × 1'])->getContent();
        $this->assertSame(1, substr_count($html, 'no longer available'));
    }

    public function test_plants_in_a_hidden_category_are_hidden_from_the_store_but_stay_editable(): void
    {
        $hidden = Category::factory()->create(['status' => false]);
        $rose = Product::factory()->for($hidden)->create(['name' => 'Hidden Rose', 'best_seller' => true]);
        $fern = Product::factory()->create(['name' => 'Visible Fern', 'best_seller' => true]);

        foreach (['/', '/shop', '/sitemap.xml'] as $page) {
            $this->get($page)->assertOk()->assertSee($fern->slug)->assertDontSee($rose->slug);
        }
        $this->get(route('products.show', $rose->slug))->assertNotFound();
        $this->post(route('cart.store'), ['product_id' => $rose->id, 'quantity' => 1])->assertNotFound();

        $this->actingAsAdmin();
        $html = $this->get(route('admin.products.edit', $rose))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<option\s+value="'.$hidden->id.'"\s+selected/', $html);

        $hidden->update(['status' => true]);
        $this->get(route('products.show', $rose->slug))->assertOk();
    }

    public function test_order_times_and_the_date_filter_use_indian_time(): void
    {
        $order = $this->orderPlacedAt('2026-12-30 20:00:00');
        $this->actingAsAdmin();

        $this->get(route('admin.orders.show', $order))->assertOk()->assertSeeText('31 Dec 2026, 01:30 AM');
        $this->get(route('admin.orders.index', ['date' => '2026-12-31']))->assertOk()
            ->assertSeeText($order->order_number)->assertSeeText('01:30 AM');
        $this->get(route('admin.orders.index', ['date' => '2026-12-30']))->assertOk()->assertDontSeeText($order->order_number);
    }

    public function test_order_amounts_show_paise(): void
    {
        $order = Order::factory()->create(['subtotal' => 310.50, 'delivery_charge' => 400, 'total' => 710.50]);
        $order->items()->create(['product_name' => 'Rose', 'price' => 310.50, 'quantity' => 1, 'total' => 310.50]);
        $this->actingAsAdmin();

        $this->get(route('admin.orders.show', $order))->assertOk()->assertSeeText('₹310.50')->assertSeeText('₹710.50')->assertDontSeeText('₹711');
        $this->get(route('admin.orders.index'))->assertOk()->assertSeeText('₹710.50');
        $this->get(route('checkout.success', $order->public_token))->assertOk()->assertSeeText('₹710.50');
    }

    public function test_opening_hours_are_shown_to_customers(): void
    {
        config(['services.nursery.hours' => '8 AM to 5 PM']);

        $this->get('/')->assertOk()->assertSeeText('Open 8 AM to 5 PM');
        $this->assertSame(2, substr_count($this->get('/contact')->assertOk()->getContent(), 'Open 8 AM to 5 PM'));
    }

    public function test_sending_enquiries_does_not_use_up_the_contact_form_limit(): void
    {
        $this->addToCart(Product::factory()->create());
        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $this->sendEnquiry()->assertSessionHasNoErrors();
        }
        $message = ['name' => 'Asha', 'email' => 'asha@example.com', 'subject' => 'Hello', 'message' => 'Hi'];

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('contact.store'), $message)->assertRedirect(route('contact.index'));
        }
        $this->post(route('contact.store'), $message)->assertTooManyRequests();
    }

    public function test_a_category_with_subcategories_cannot_be_deleted(): void
    {
        $parent = Category::factory()->create();
        $child = Category::factory()->for($parent, 'parent')->create();
        $this->actingAsAdmin();

        $this->delete(route('admin.categories.destroy', $parent))
            ->assertSessionHasErrors(['category' => 'This category has subcategories. Move or delete them first.']);
        $this->assertSame($parent->id, $child->refresh()->parent_id);

        $this->delete(route('admin.categories.destroy', $child))->assertSessionHasNoErrors();
        $this->delete(route('admin.categories.destroy', $parent))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('categories', 0);
    }

    private function actingAsAdmin(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    private function addToCart(Product $product, ?int $variantId = null): void
    {
        $this->post(route('cart.store'), ['product_id' => $product->id, 'variant_id' => $variantId, 'quantity' => 1])
            ->assertRedirect(route('cart.index'));
    }

    private function sendEnquiry(): TestResponse
    {
        return $this->post(route('cart.enquire'), ['submission_id' => (string) Str::uuid()]);
    }

    private function orderPlacedAt(string $utc): Order
    {
        $order = Order::factory()->create();
        $order->forceFill(['created_at' => $utc])->save();

        return $order;
    }
}
