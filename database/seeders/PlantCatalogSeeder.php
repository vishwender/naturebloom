<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

abstract class PlantCatalogSeeder extends Seeder
{
    /**
     * @param  array<string, string>  $plants
     * @param  array<string, string>  $imageSources
     */
    protected function seedPlants(string $categoryName, array $plants, ?string $categorySlug = null, array $imageSources = []): void
    {
        DB::transaction(function () use ($categoryName, $plants, $categorySlug, $imageSources): void {
            $category = Category::firstOrCreate(['slug' => $categorySlug ?? Str::slug($categoryName)], [
                'name' => $categoryName,
                'status' => true,
            ]);
            $disk = Storage::disk('public');

            foreach ($plants as $name => $description) {
                $slug = Str::slug($name);
                $product = Product::firstOrCreate(['slug' => $slug], [
                    'category_id' => $category->id,
                    'name' => $name,
                    'short_description' => $description,
                    'price' => 0,
                    'status' => true,
                    'manage_stock' => true,
                    'stock_quantity' => 0,
                ]);

                if ($product->category_id !== $category->id) {
                    continue;
                }

                if (blank($product->short_description)) {
                    $product->update(['short_description' => $description]);
                }

                $primaryImage = $product->primaryImage;
                if ($primaryImage && $disk->exists($primaryImage->image)) {
                    continue;
                }

                $path = "products/{$slug}.webp";
                $source = $imageSources[$slug] ?? $slug;
                if (! $disk->exists($path) && ! $disk->put($path, file_get_contents(__DIR__."/images/{$source}.webp"))) {
                    throw new RuntimeException("Could not save image for {$name}.");
                }

                if ($primaryImage) {
                    $primaryImage->update(['image' => $path]);
                } else {
                    $product->images()->create(['image' => $path, 'is_primary' => true, 'sort_order' => 0]);
                }
            }
        });
    }
}
