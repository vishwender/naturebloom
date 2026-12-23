<?php

namespace Database\Factories;

use App\Models\CartEnquiry;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartEnquiry>
 */
class CartEnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => 'WA-'.strtoupper(fake()->unique()->bothify('????########')),
            'customer_name' => fake()->name(),
            'phone' => fake()->numerify('98########'),
            'items' => fn (): array => [[
                'product_id' => ($product = Product::factory()->create())->id,
                'name' => $product->name, 'quantity' => 2, 'variant_id' => null, 'variant_name' => null,
            ]],
        ];
    }
}
