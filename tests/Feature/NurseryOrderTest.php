<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class NurseryOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_external_links_open_in_new_tabs_while_store_links_stay_in_place(): void
    {
        config(['services.quote_only' => false]);
        $product = Product::factory()->create(['best_seller' => true]);
        foreach (['/', '/contact', route('products.show', $product->slug)] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
            $external = $document->querySelectorAll('a[href^="https://wa.me/"], a[href^="https://www."]');
            $this->assertGreaterThan(0, $external->length);
            foreach ($external as $link) {
                $this->assertSame('_blank', $link->getAttribute('target'));
                $this->assertSame('noopener noreferrer', $link->getAttribute('rel'));
            }
            $this->assertFalse($document->querySelector('a.nb-logo')->hasAttribute('target'));
        }
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 1]);
        $this->get('/checkout')->assertOk()->assertSee('target="_blank" rel="noopener" data-checkout', false);
    }

    public function test_catalogue_search_filters_details_cart_and_sitemap(): void
    {
        $product = Product::factory()->create([
            'best_seller' => true,
            'sale_price' => 299]);
        Product::factory()->create([
            'name' => 'Sold Fern',
            'stock_quantity' => 0]);
        $this->get('/')->assertOk()->assertSee('https://wa.me/c/918091033809')->assertSee($product->name)->assertSee('Add to Cart');
        $this->get('/shop?q=Snake&min=200&max=300&available=1&sort=price_low')->assertOk()->assertSee($product->name)->assertDontSee('Sold Fern');
        $this->get(route('shop.category', $product->category->slug))->assertOk()->assertSee($product->name);
        $this->get(route('products.show', $product->slug))->assertOk()->assertSee('Request a Quote on WhatsApp')->assertSeeText('Price on request')->assertDontSee('₹299')->assertSee('application/ld+json');
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('products.show', $product->slug));
        $this->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 1])->assertRedirect('/cart');
        $key = array_key_first(session('cart'));
        $this->patch('/cart/'.$key, ['quantity' => 2])->assertRedirect();
        $this->get('/cart')->assertOk()->assertDontSee('₹598')->assertSeeText('Price on request')->assertSeeText('₹400')->assertSeeText('₹1,000')->assertDontSee('Proceed to Checkout');
        $this->delete('/cart/'.$key)->assertRedirect();
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_guest_order_reprices_lines_and_only_reserves_stock_once_on_confirmation(): void
    {
        config(['services.quote_only' => false]);
        $plant = Product::factory()->create();
        $pot = Product::factory()->create([
            'name' => 'Clay pot',
            'price' => 120]);
        foreach ([$plant, $pot] as $product) {
            $this->post('/cart', [
                'product_id' => $product->id,
                'quantity' => 2])->assertRedirect('/cart');
        }
        $this->get('/checkout')->assertOk()->assertSee('938.00');
        $plant->update(['price' => 300]);
        $cart = session('cart');
        $data = [
            'payment_method' => 'whatsapp',
            'phone' => '9876543210',
            'customer_name' => 'Asha',
            'delivery_method' => 'pickup',
            'submission_id' => session('checkout_id'),
            'total' => 1];
        $this->post('/checkout', [...$data,
            'delivery_method' => 'delivery'])->assertSessionHasErrors(['address_line1', 'postal_code']);
        $response = $this->post('/checkout', $data)->assertRedirect()->assertSessionMissing('cart');
        $order = Order::sole();
        $this->assertSame('awaiting_confirmation', $order->status);
        $this->assertSame('840.00', $order->total);
        $this->assertSame(10, $plant->refresh()->stock_quantity);
        $message = rawurldecode($response->headers->get('Location'));
        foreach (['https://wa.me/918091033809?text=', $order->order_number, 'Clay pot × 2', '₹840', 'Nursery Pickup', 'Asha'] as $part) {
            $this->assertStringContainsString($part, $message);
        }
        $this->withSession([
            'cart' => $cart,
            'checkout_id' => $data['submission_id']])->post('/checkout', $data)->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 1);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ([
            'confirmed' => 8,
            'processing' => 8,
            'cancelled' => 10,
            'ready_for_pickup' => 8] as $status => $stock) {
            $this->patch(route('admin.orders.status', $order), compact('status'))->assertSessionHasNoErrors();
            $this->assertSame($stock, $plant->refresh()->stock_quantity);
        }
        $this->assertDatabaseCount('order_histories', 5);
    }

    public function test_admin_can_enter_and_manage_phone_order(): void
    {
        $product = Product::factory()->create();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get('/admin/storefront')->assertOk();
        $this->get('/admin/orders/create')->assertOk()->assertSee($product->name);
        $customer = [
            'customer_name' => 'Asha',
            'phone' => '9876543210',
            'address_line1' => 'Main road',
            'delivery_charge' => 50];
        $this->post('/admin/orders', [...$customer,
            'source' => 'phone',
            'delivery_method' => 'delivery',
            'submission_id' => Str::uuid()->toString(),
            'items' => [[
                'product' => $product->id.':0',
                'unit_price' => '310.50',
                'quantity' => 2]]])->assertSessionHasNoErrors();
        $order = Order::sole();
        $this->assertSame('671.00', $order->total);
        $this->assertSame('349.00', $product->refresh()->price);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'price' => 310.50, 'total' => 621]);
        $this->get('/admin/orders?source=phone&date='.now()->toDateString())->assertOk()->assertSee($order->order_number);
        $this->patch(route('admin.orders.update', $order), [...$customer,
            'delivery_charge' => 25])->assertSessionHasNoErrors();
        $this->assertSame('646.00', $order->refresh()->total);
        $this->patch(route('admin.orders.payment-status', $order), ['payment_status' => 'paid'])->assertSessionHasNoErrors();
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Payment: paid');
    }

    public function test_variant_delivery_message_and_insufficient_stock_at_confirmation(): void
    {
        config(['services.quote_only' => false]);
        $product = Product::factory()->create();
        $variant = $product->variants()->create([
            'name' => 'Large',
            'price' => 549,
            'stock_quantity' => 2,
            'status' => true]);
        $this->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 1])->assertSessionHasErrors('cart');
        $this->post('/cart', [
            'product_id' => $product->id,
            'quantity' => 2,
            'variant_id' => $variant->id])->assertRedirect('/cart');
        $this->get('/checkout')->assertOk();
        $response = $this->post('/checkout', [
            'payment_method' => 'whatsapp',
            'phone' => '9876543210',
            'customer_name' => 'Asha',
            'delivery_method' => 'delivery',
            'delivery_zone' => 'outer',
            'address_line1' => 'A & B Road',
            'city' => 'Dharamshala',
            'state' => 'Himachal Pradesh',
            'postal_code' => '176001',
            'submission_id' => session('checkout_id')])->assertRedirect();
        $message = rawurldecode($response->headers->get('Location'));
        $this->assertStringContainsString('A & B Road, Dharamshala, Himachal Pradesh, 176001', $message);
        $this->assertStringContainsString('Total: ₹2098.00', $message);
        $this->assertStringContainsString('Snake Plant (Large) × 2 – ₹1098.00', $message);
        $order = Order::sole();
        $this->get(route('checkout.success', $order->public_token))->assertOk()->assertSee('Awaiting confirmation')->assertSee('Open WhatsApp');
        $variant->update(['stock_quantity' => 1]);
        $this->actingAs(User::factory()->create(['is_admin' => true]))->patch(route('admin.orders.status', $order), ['status' => 'confirmed'])->assertSessionHasErrors('status');
        $this->assertSame('awaiting_confirmation', $order->refresh()->status);
        $this->assertSame(1, $variant->refresh()->stock_quantity);
    }

    public function test_only_admin_can_save_storefront_and_upload_photos(): void
    {
        $settings = Storage::fake('local');
        $images = Storage::fake('public');
        $this->actingAs(User::factory()->create())->put('/admin/storefront', [])->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $photo = UploadedFile::fake()->image('photo.jpg');
        $this->put('/admin/storefront', [
            'headline' => 'Grow together',
            'announcement' => 'Local nursery',
            'address' => 'Dharamshala',
            'hours' => '9–7',
            'delivery' => 'Local delivery',
            'number' => '918091033809',
            'gallery' => [$photo]])->assertSessionHasNoErrors()->assertRedirect();
        $settings->assertExists('nursery.json');
        $this->assertSame('Grow together', $settings->json('nursery.json')['headline']);
        $images->assertExists('storefront/'.$photo->hashName());
    }

    public function test_quote_requests_include_the_variant_and_quantity_without_catalogue_prices(): void
    {
        $product = Product::factory()->create(['price' => 1599]);
        $variant = $product->variants()->create([
            'name' => 'Large', 'price' => 1799, 'stock_quantity' => 8, 'status' => true,
        ]);

        $this->get(route('products.show', $product->slug))->assertOk()
            ->assertSeeText('Price on request')->assertDontSee('data-price=')
            ->assertDontSee('₹1,799')->assertDontSee('₹1,599')->assertDontSee('"offers"', false);
        $this->post('/cart', ['product_id' => $product->id, 'variant_id' => $variant->id, 'quantity' => 4])
            ->assertRedirect('/cart');
        $cart = session('cart');
        $cart[array_key_first($cart)]['price'] = 1799;
        $this->withSession(['cart' => $cart])->get('/cart')->assertOk()
            ->assertDontSee('₹1,799')->assertDontSee('₹7,196')->assertDontSee('Proceed to Checkout');
        $redirect = $this->post(route('cart.enquire'), ['submission_id' => (string) Str::uuid()])->assertRedirect();
        $this->assertStringContainsString(rawurlencode($product->name.' (Large) × 4'), $redirect->headers->get('Location'));
        $this->get('/checkout')->assertRedirect('/cart');
        $this->post('/checkout')->assertRedirect('/cart');
        $this->assertDatabaseCount('orders', 0);
    }
}
