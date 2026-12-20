<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\PlantShortDescriptionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlantShortDescriptionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_updates_catalogue_descriptions_and_preserves_later_edits(): void
    {
        $snakePlant = Product::factory()->create(['slug' => 'snake-plant']);
        $hibiscus = Product::factory()->create([
            'slug' => 'lanthan-hibiscus',
            'short_description' => 'Lanthan Hibiscus is a beautiful ornamental flowering plant that adds a tropical touch to gardens, balconies and outdoor spaces. Its attractive blooms and lush green foliage make it an excellent choice for enhancing your home garden.',
        ]);
        $other = Product::factory()->create(['slug' => 'other-plant']);

        $this->seed(PlantShortDescriptionSeeder::class);

        $this->assertStringContainsString('sword-shaped', $snakePlant->refresh()->short_description);
        $this->assertStringContainsString('Bright blooms', $hibiscus->refresh()->short_description);
        $this->assertNull($other->refresh()->short_description);
        $this->assertDatabaseCount('products', 3);

        $hibiscus->update(['short_description' => 'Custom nursery description']);
        $this->seed(PlantShortDescriptionSeeder::class);

        $this->assertSame('Custom nursery description', $hibiscus->refresh()->short_description);
    }
}
