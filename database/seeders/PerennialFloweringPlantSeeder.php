<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PerennialFloweringPlantSeeder extends PlantCatalogSeeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $parent = Category::firstOrCreate(['slug' => 'flowering-plants'], [
                'name' => 'Flowering Plants',
                'status' => true,
            ]);
            $perennial = Category::firstOrCreate(['slug' => 'perennial-flowering-plants'], [
                'name' => 'Perennial Flowering Plants',
                'parent_id' => $parent->id,
                'status' => true,
            ]);

            $plants = FloweringPlantSeeder::PERENNIAL_PLANTS + [
                'Vinca (Sadabahar) (Perennial)' => FloweringPlantSeeder::SUMMER_PLANTS['Vinca (Sadabahar)'],
                'Coreopsis (Perennial)' => 'Coreopsis bears golden daisy-like flowers on slender stems above a low mound of foliage.',
                'Rudbeckia (Perennial)' => 'Rudbeckia has golden petals surrounding dark raised centres on sturdy upright stems.',
                'Gaillardia (Perennial)' => 'Gaillardia produces red and yellow blanket flowers that brighten sunny borders.',
                'Lupin (Perennial)' => 'Lupin (Lupinus) is a distinctive flowering plant with tall, tapered spires of pea-like blossoms. Its leaves spread out like fingers from a central point, adding interest even before the flowers open.',
                'Salvia (Perennial)' => 'Salvia carries upright spikes of tubular flowers above aromatic green foliage.',
            ];
            $slugs = array_map(fn (string $name): string => Str::slug($name), array_keys($plants));
            $parent->products()->whereIn('slug', $slugs)->update(['category_id' => $perennial->id]);

            $this->seedPlants($perennial->name, $plants, $perennial->slug, [
                'vinca-sadabahar-perennial' => 'vinca-sadabahar',
                'coreopsis-perennial' => 'coreopsis',
                'rudbeckia-perennial' => 'rudbeckia',
                'gaillardia-perennial' => 'gaillardia',
                'lupin-perennial' => 'lupin',
                'salvia-perennial' => 'salvia',
            ]);
            $perennial->products()->where('slug', 'dhalia')->where('name', 'Dhalia')->update(['name' => 'Dahlia']);
        });
    }
}
