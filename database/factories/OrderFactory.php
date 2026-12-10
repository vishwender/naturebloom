<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'NB-'.fake()->unique()->numerify('########'),
            'public_token' => fake()->uuid(),
            'customer_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '9876543210',
            'address_line1' => '12 Garden Road',
            'city' => 'Dharamshala',
            'state' => 'Himachal Pradesh',
            'postal_code' => '176215',
            'subtotal' => 500,
            'delivery_charge' => 100,
            'total' => 600,
            'payment_method' => 'cod',
        ];
    }
}
