<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SummerSeasonalPlantSeeder extends PlantCatalogSeeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $parent = Category::firstOrCreate(['slug' => 'flowering-plants'], [
                'name' => 'Flowering Plants',
                'status' => true,
            ]);
            $summer = Category::firstOrCreate(['slug' => 'summer-seasonal-flowering-plants-march-june'], [
                'name' => 'Summer Seasonal Flowering Plants (March-June)',
                'parent_id' => $parent->id,
                'status' => true,
            ]);

            $plants = FloweringPlantSeeder::SUMMER_PLANTS + [
                'Dahlia (Summer)' => FloweringPlantSeeder::PERENNIAL_PLANTS['Dhalia'],
                'Calendula (Early Summer)' => 'Calendula brings golden and orange blooms to pots and borders in early summer in cooler areas.',
            ];
            $slugs = array_map(fn (string $name): string => Str::slug($name), array_keys($plants));
            $parent->products()->whereIn('slug', $slugs)->update(['category_id' => $summer->id]);

            $this->seedPlants($summer->name, $plants, $summer->slug, [
                'dahlia-summer' => 'dhalia',
                'calendula-early-summer' => 'calendula',
            ]);
        });
    }
}
