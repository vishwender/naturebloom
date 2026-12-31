<?php

namespace Tests\Feature;

use App\Models\CartEnquiry;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CartEnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_enquiries_allow_both_a_product_and_a_colour_without_stock(): void
    {
        $product = Product::factory()->create(['name' => 'Rose', 'stock_quantity' => 0, 'manage_stock' => true]);
        $red = $product->variants()->create(['name' => 'Red', 'colour' => '#cc0000', 'stock_quantity' => 0, 'status' => true]);
        $product->images()->create(['image' => 'rose.jpg', 'is_primary' => true]);
        $product->images()->create(['image' => 'red.jpg', 'product_variant_id' => $red->id]);

        $this->get('/shop?available=1')->assertOk()->assertSeeText('Rose')->assertDontSeeText('In stock only')
            ->assertDontSeeText('Choose option')->assertSee('?colour='.$red->id);
        $this->get(route('products.show', $product->slug))->assertOk()->assertDontSeeText('No preference')->assertDontSeeText('Choose option')
            ->assertSee('aria-label="Red"', false)->assertSee('#cc0000')->assertDontSeeText('Out of stock')->assertSee('rose.jpg')->assertSee('red.jpg');
        foreach ([null, $red->id] as $id) {
            $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1, 'variant_id' => $id])->assertSessionHasNoErrors();
            $this->patch(route('cart.update', $product->id.':'.($id ?? 0)), ['quantity' => 3])->assertSessionHasNoErrors();
        }
        $this->assertCount(2, session('cart'));
        $this->assertSame('red.jpg', session('cart')[$product->id.':'.$red->id]['image']);
        $this->post(route('cart.enquire'), ['submission_id' => (string) Str::uuid()])->assertSessionHasNoErrors();
        $this->assertCount(2, CartEnquiry::sole()->items);
    }

    public function test_guest_cart_is_saved_once_before_opening_whatsapp(): void
    {
        $product = Product::factory()->create(['name' => 'Jasmine', 'stock_quantity' => 8]);
        $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 3])->assertSessionHasNoErrors();
        $data = ['submission_id' => (string) Str::uuid(), 'customer_name' => 'Asha', 'phone' => '9876543210', 'items' => [], 'status' => 'confirmed'];
        $response = $this->post(route('cart.enquire'), $data)->assertRedirect()->assertSessionHas('cart');
        $url = rawurldecode($response->headers->get('Location'));
        $this->assertStringStartsWith('https://wa.me/'.config('services.whatsapp.enquiry_number').'?text=', $url);
        $this->post(route('cart.enquire'), $data)->assertRedirect($response->headers->get('Location'));
        $enquiry = CartEnquiry::sole();
        foreach ([$enquiry->reference, 'Asha', '9876543210', 'Jasmine × 3'] as $part) {
            $this->assertStringContainsString($part, $url);
        }
        $this->assertSame('pending', $enquiry->status);
        $this->assertArrayNotHasKey('price', $enquiry->items[0]);
        $this->assertSame(8, $product->refresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_empty_cart_and_invalid_contact_details_are_rejected(): void
    {
        $data = ['submission_id' => (string) Str::uuid()];
        $this->post(route('cart.enquire'), $data)->assertSessionHasErrors('cart');
        $this->post(route('cart.enquire'), $data + ['phone' => 'abc', 'customer_name' => "A\nB"])->assertSessionHasErrors(['phone', 'customer_name']);
        foreach (['987654321', '98765432101', '+919876543210'] as $phone) {
            $this->post(route('cart.enquire'), $data + ['phone' => $phone])->assertSessionHasErrors('phone');
        }
        $this->assertDatabaseCount('cart_enquiries', 0);
    }

    public function test_enquiries_are_private_and_admin_can_find_and_cancel_a_request(): void
    {
        $enquiry = CartEnquiry::factory()->create(['customer_name' => '<b>Asha</b>']);
        $other = CartEnquiry::factory()->create();
        $this->get(route('admin.enquiries.index'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get(route('admin.enquiries.index'))->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.enquiries.index', ['reference' => $enquiry->reference]))
            ->assertOk()->assertSee($enquiry->customer_name)->assertDontSee($other->reference);
        $this->patch(route('admin.enquiries.update', $enquiry), ['status' => 'cancelled'])->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $enquiry->refresh()->status);
        $this->get(route('admin.enquiries.convert', $enquiry))->assertRedirect(route('admin.enquiries.index'));
    }

    public function test_conversion_prefills_variant_and_creates_one_confirmed_order(): void
    {
        $product = Product::factory()->create();
        $variant = $product->variants()->create(['name' => 'Large', 'price' => 100, 'stock_quantity' => 5, 'status' => true]);
        $enquiry = CartEnquiry::factory()->create(['items' => [[
            'product_id' => $product->id, 'name' => $product->name, 'variant_id' => $variant->id, 'variant_name' => 'Large', 'quantity' => 3,
        ]]]);
        $key = $product->id.':'.$variant->id;
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.orders.create'))->assertOk()->assertSee(route('admin.orders.store'));
        $this->get(route('admin.enquiries.convert', $enquiry))->assertOk()->assertSee($enquiry->phone)
            ->assertSee('value="'.$key.'" selected', false)->assertSee('value="3"', false);
        $data = ['submission_id' => (string) Str::uuid(), 'source' => 'whatsapp', 'customer_name' => 'Asha',
            'phone' => '9876543210', 'delivery_method' => 'pickup', 'delivery_charge' => 0,
            'items' => [['product' => $key, 'quantity' => 3, 'unit_price' => 75]]];
        $this->post(route('admin.enquiries.order', $enquiry), $data)->assertSessionHasNoErrors();
        $order = Order::sole();
        $this->assertSame('whatsapp', $order->source);
        $this->assertSame('confirmed', $order->status);
        $this->assertSame(225, (int) $order->total);
        $this->assertSame($order->id, $enquiry->refresh()->order_id);
        $this->get(route('admin.enquiries.index'))->assertSee($order->order_number);
        $data['submission_id'] = (string) Str::uuid();
        $this->post(route('admin.enquiries.order', $enquiry), $data)->assertSessionHasErrors('enquiry');
        $this->patch(route('admin.enquiries.update', $enquiry), ['status' => 'cancelled'])->assertSessionHasErrors('status');
        $this->assertSame('confirmed', $enquiry->refresh()->status);
        $this->assertSame(5, $variant->refresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 1);
    }
}
