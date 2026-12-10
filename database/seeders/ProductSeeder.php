<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Indoor Plants',
                'name' => 'Areca Palm',
                'price' => 399,
                'stock' => 25,
                'best_seller' => true,
            ],

            [
                'category' => 'Indoor Plants',
                'name' => 'Monstera Deliciosa',
                'price' => 499,
                'stock' => 18,
                'best_seller' => true,
            ],

            [
                'category' => 'Indoor Plants',
                'name' => 'Snake Plant',
                'price' => 349,
                'stock' => 30,
                'best_seller' => true,
            ],

            [
                'category' => 'Flowering Plants',
                'name' => 'Peace Lily',
                'price' => 449,
                'stock' => 20,
                'best_seller' => true,
            ],

            [
                'category' => 'Indoor Plants',
                'name' => 'ZZ Plant',
                'price' => 399,
                'stock' => 15,
                'new_arrival' => true,
            ],

            [
                'category' => 'Indoor Plants',
                'name' => 'Red Aglaonema',
                'price' => 449,
                'stock' => 12,
                'new_arrival' => true,
            ],

            [
                'category' => 'Outdoor Plants',
                'name' => 'Jade Plant',
                'price' => 299,
                'stock' => 22,
                'new_arrival' => true,
            ],

            [
                'category' => 'Flowering Plants',
                'name' => 'Hibiscus',
                'price' => 399,
                'stock' => 14,
                'new_arrival' => true,
            ],
        ];

        foreach ($products as $item) {

            $category = Category::where(
                'name',
                $item['category']
            )->firstOrFail();

            Product::updateOrCreate(
                [
                    'slug' => Str::slug($item['name']),
                ],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'stock_quantity' => $item['stock'],
                    'best_seller' => $item['best_seller'] ?? false,
                    'new_arrival' => $item['new_arrival'] ?? false,
                    'status' => true,
                ]
            );
        }
    }
}
