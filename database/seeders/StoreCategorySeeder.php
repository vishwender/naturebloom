<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreCategorySeeder extends Seeder
{
    private const CATEGORIES = [
        'flowering-plants' => ['Flowering Plants', ['seasonal-flowers', 'seasonal-plants', 'seasonal']],
        'indoor-plants' => ['Indoor & Ornamental Plants', ['indoor-ornamental-plants']],
        'outdoor-plants' => ['Outdoor & Landscaping Plants', ['landscaping', 'landscaping-plants', 'outdoor-landscaping-plants']],
        'exotic-rare-plants' => ['Exotic & Rare Plants', []],
        'miniature-garden-pebbles' => ['Miniature Garden & Pebbles', []],
        'succulents-cacti' => ['Succulents & Cactus', ['succulents-cactus']],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::CATEGORIES as $slug => [$name, $aliases]) {
                $category = Category::updateOrCreate(['slug' => $slug], [
                    'name' => $name, 'status' => true, 'parent_id' => null,
                ]);

                foreach (Category::whereIn('slug', $aliases)->get() as $old) {
                    $old->products()->update(['category_id' => $category->id]);
                    $old->children()->update(['parent_id' => $category->id]);
                    $old->update(['status' => false, 'parent_id' => $category->id]);
                }
            }
        });
    }
}
