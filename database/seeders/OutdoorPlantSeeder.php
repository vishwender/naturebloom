<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class OutdoorPlantSeeder extends Seeder
{
    private const PLANTS = [
        'Gardenia' => 'Creamy white, fragrant blooms nestle among glossy green leaves on this evergreen shrub.',
        'Lantern Hibiscus' => 'Lantern Hibiscus (Hibiscus schizopetalus) bears hanging red flowers with finely fringed petals and a long central column.',
        'Ixora' => 'Dense clusters of small, four-petalled flowers stand out against glossy foliage on this compact hedging shrub.',
        'Bougainvillea' => 'Papery, colourful bracts surround tiny flowers on long stems that can be trained over walls and arches.',
        'Plumeria (Champa)' => 'Champa carries clusters of fragrant, waxy flowers at the tips of thick, spreading branches.',
        'Allamanda' => 'Large trumpet blooms come in golden yellow (Allamanda cathartica) or purple (Allamanda blanchetii).',
        'Lagerstroemia' => 'Lagerstroemia indica, or crape myrtle, produces upright sprays of flowers with delicately crinkled petals.',
        'Tecoma' => 'Clusters of trumpet-shaped blooms brighten garden borders. Choose yellow bells (Tecoma stans) or orange bells (Tecoma fulva subsp. guarume).',
        'Golden Cypress' => 'Fine sprays of golden foliage form a bright upright accent along paths and entrances.',
        'Loropetalum' => 'Narrow, ribbon-like pink petals contrast with the deep burgundy leaves of this ornamental shrub.',
        'Cycas Palm' => 'Cycas revoluta is a slow-growing cycad with a symmetrical crown of arching, feather-like fronds.',
        'Green Thuja (Morpankhi)' => 'Dense, fan-shaped sprays of green foliage form an upright screen for garden boundaries.',
        'Silver Pine' => 'Silvery blue-green needles add texture and a cool colour accent to evergreen plantings.',
        'Camellia' => 'Camellia japonica bears layered flowers against a backdrop of dark, glossy evergreen leaves.',
        'Ficus' => 'A leafy ornamental tree with a dense green canopy for garden borders and large planters.',
    ];

    private const COLOURS = [
        'Ixora' => ['Red' => '#dc202b', 'Yellow' => '#f9cc28'],
        'Bougainvillea' => ['Pink' => '#df1783', 'White' => '#ffffff'],
        'Allamanda' => ['Yellow' => '#ffda00', 'Purple' => '#ad458f'],
        'Lagerstroemia' => ['Pink' => '#ee77ac', 'White' => '#ffffff'],
        'Tecoma' => ['Yellow' => '#ffcf00', 'Orange' => '#fa7612'],
        'Camellia' => ['Red' => '#ca1831', 'White' => '#ffffff'],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $category = Category::updateOrCreate(['slug' => 'outdoor-plants'], [
                'name' => 'Outdoor & Landscaping Plants', 'parent_id' => null, 'status' => true,
            ]);
            $duplicate = $category->children()->where('slug', 'outdoor-landscaping-plants')->first();
            if ($duplicate) {
                $duplicate->products()->update(['category_id' => $category->id]);
                $duplicate->children()->update(['parent_id' => $category->id]);
                $duplicate->delete();
            }

            foreach (self::PLANTS as $name => $description) {
                $slug = 'outdoor-'.Str::slug($name);
                $product = $category->products()->where('name', $name)->first()
                    ?? $category->products()->firstOrCreate(['slug' => $slug], [
                        'name' => $name, 'short_description' => $description,
                        'status' => true, 'price' => 0, 'manage_stock' => false, 'stock_quantity' => 0,
                    ]);

                if (! isset(self::COLOURS[$name])) {
                    $this->addPhoto($product, $slug);

                    continue;
                }

                foreach (self::COLOURS[$name] as $colour => $hex) {
                    $variant = $product->variants()->firstOrCreate(['name' => $colour], [
                        'colour' => $hex, 'status' => true,
                    ]);
                    if (! $variant->colour) {
                        $variant->update(['colour' => $hex]);
                    }
                    $this->addPhoto($product, $slug.'-'.Str::slug($colour), $variant->id);
                }
            }
        });
    }

    private function addPhoto(Product $product, string $source, ?int $variantId = null): void
    {
        $disk = Storage::disk('public');
        $path = "products/{$source}.webp";
        $existing = $product->images()->where('product_variant_id', $variantId)->first();
        if ($existing && $disk->exists($existing->image)) {
            return;
        }
        if (! $disk->exists($path) && ! $disk->put($path, file_get_contents(__DIR__."/images/{$source}.webp"))) {
            throw new RuntimeException("Could not save image for {$product->name}.");
        }
        if ($existing) {
            $existing->update(['image' => $path]);

            return;
        }
        $product->images()->create([
            'image' => $path, 'product_variant_id' => $variantId,
            'is_primary' => ! $product->primaryImage()->exists(),
            'sort_order' => (int) $product->images()->max('sort_order') + 1,
        ]);
    }
}
