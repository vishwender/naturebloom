<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NurseryCatalogSeeder extends Seeder
{
    private const PLANTS = [
        'Flowering Plants' => [
            'Lanthan Hibiscus', 'Rose Abaradabra', 'Rose',
        ],
        'Indoor Plants' => [
            'Phoenix Palm in 6" Pot', 'ZZ Plant Green', 'Areca Palm',
            'Fittonia (Nerve Plants)', 'Chamedora Palm', 'Redermachera (China Doll)',
            'Sansevieria Cylindrical', 'Rubber Plant', 'Rax Begonia', 'ZZ Plant Black', 'Spider Plant',
        ],
        'Herbs & Medicinal Plants' => [
            'Drumstick', 'Lemon Grass', 'Thyme', 'Rosemary',
        ],
        'Succulents & Cacti' => [
            'Hoya Keri', 'Crassula Campfire', 'Graptopetalum Ghost', 'Moon Cactus',
            'Sempervivum (Laxmi Kamal)', 'Opuntia Microdasys (Bunny Ears)',
            'Fairy Castle Cactus (Tower Cactus)', 'Crassula Ovata', 'Jade Plant',
            'Variegated Jade Plant', 'Crassula Horntree', 'Crassula Tetragona',
            'Zebra Alloy', 'Howarthia Mirabilis', 'Howarthia Obtusa', 'Sedum Allantoides',
            'Cotyledon Tomentosa (Bear Paw)', 'Echeveria Pulvinata (Red Velvet)',
            'Huernia Pillansii (Cocklebur)', 'Kalanchoe Humilis Desert Surprise',
            'Kalanchoe Tetraphylla', 'Pachyphytum Oviferum', "Aptenia Cordifolia 'Baby Sun Rose'",
            'Aloae Piranha',
        ],
        'Seasonal Flowers' => [
            'Daisy', 'Pansy', 'Star Petunia', 'Begonia', 'Gazania', 'Nemesia', 'Dhalia', 'Stock',
        ],
        'Outdoor Plants' => ['Kale'],
        'Hanging Baskets' => [
            'English Ivy Hanging Baskets', 'Wandering Jew Hanging Basket',
            'String of Banana Hanging Basket', "Burro's Tail Hanging Basket", 'Trailing Jade Hanging Basket',
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $sortOrder = Category::max('sort_order') ?? 0;
            $categories = [];

            foreach (self::PLANTS as $name => $plants) {
                $category = Category::firstOrCreate(['slug' => Str::slug($name)], [
                    'name' => $name,
                    'status' => true,
                    'sort_order' => ++$sortOrder,
                    'parent_id' => $name === 'Seasonal Flowers' ? $categories['Flowering Plants']->id : null,
                ]);
                $categories[$name] = $category;

                foreach ($plants as $plant) {
                    Product::firstOrCreate(['slug' => Str::slug($plant)], [
                        'name' => $plant,
                        'category_id' => $category->id,
                        'status' => true,
                        'price' => 0,
                        'manage_stock' => true,
                        'stock_quantity' => 0,
                    ]);
                }
            }
        });
    }
}
