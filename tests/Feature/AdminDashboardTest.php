<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_five_latest_orders_without_prices(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $orders = Order::factory()->count(6)->create(['status' => 'pending', 'created_at' => now()]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeTextInOrder($orders->reverse()->take(5)->pluck('order_number')->all())
            ->assertDontSeeText($orders->first()->order_number)
            ->assertSee(route('admin.orders.show', $orders->last()))
            ->assertViewHas('ordersCount', 6)
            ->assertViewHas('pendingOrdersCount', 6)
            ->assertDontSeeText('Order Value')
            ->assertDontSeeText('₹');
    }

    public function test_dashboard_offers_order_creation_when_empty(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.dashboard'))
            ->assertOk()->assertSeeText('No orders yet')->assertSee(route('admin.orders.create'));
    }
}
