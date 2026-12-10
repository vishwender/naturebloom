<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Indoor Plants',
            'Outdoor Plants',
            'Flowering Plants',
            'Fruit Plants',
            'Pots & Planters',
            'Seeds',
        ];

        foreach ($categories as $index => $name) {
            Category::updateOrCreate(
                [
                    'slug' => Str::slug($name),
                ],
                [
                    'name' => $name,
                    'featured' => true,
                    'status' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
