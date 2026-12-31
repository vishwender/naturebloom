<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RazorpayDisabledTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_endpoints_are_unavailable_and_cannot_mark_an_order_paid(): void
    {
        $order = Order::factory()->create([
            'payment_method' => 'razorpay',
            'payment_status' => 'pending',
            'razorpay_order_id' => 'order_test',
        ]);
        $event = [
            'event' => 'order.paid',
            'payload' => ['order' => ['entity' => ['id' => 'order_test']]],
        ];

        $this->postJson('/webhooks/razorpay', $event, [
            'X-Razorpay-Signature' => hash_hmac('sha256', json_encode($event), ''),
        ])->assertNotFound();
        $this->get('/payment/razorpay/'.$order->public_token)->assertNotFound();
        $this->postJson('/payment/razorpay/'.$order->public_token.'/verify')->assertNotFound();

        $this->assertSame('pending', $order->refresh()->payment_status);
    }

    public function test_checkout_does_not_offer_or_accept_razorpay(): void
    {
        config(['services.quote_only' => false]);
        $product = Product::factory()->create();
        $this->post('/cart', ['product_id' => $product->id, 'quantity' => 1]);
        $this->get('/checkout')->assertOk()->assertSee('value="cod"', false)->assertDontSee('value="razorpay"', false);

        $data = [
            'customer_name' => 'Asha',
            'phone' => '9876543210',
            'delivery_method' => 'pickup',
            'submission_id' => session('checkout_id'),
        ];
        $this->post('/checkout', [...$data, 'payment_method' => 'razorpay'])->assertSessionHasErrors('payment_method');
        $this->assertDatabaseCount('orders', 0);

        $this->post('/checkout', [...$data, 'payment_method' => 'cod'])->assertSessionHasNoErrors();
        $this->assertSame('cod', Order::sole()->payment_method);
    }
}
