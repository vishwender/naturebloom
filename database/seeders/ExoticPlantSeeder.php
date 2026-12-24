<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ExoticPlantSeeder extends Seeder
{
    private const PLANTS = [
        'Philodendron White Princess' => 'Philodendron White Princess is a stunning tropical evergreen plant featuring glossy, deep green leaves with striking white patches, delicate speckles and occasional pink markings. Its distinctive pink and white-striped stems and unique leaf patterns make it a favourite among exotic plant collectors.',
        'Philodendron Pink Princess' => 'Philodendron Pink Princess is a tropical climber with glossy, heart-shaped leaves in shades of deep green and burgundy. Each new leaf reveals a different pattern of pink, from delicate blush speckles to broad splashes of vivid rose.',
        'Monstera Thai Constellation' => 'Monstera Thai Constellation is a striking tropical evergreen with large, glossy green leaves scattered with creamy speckles that resemble stars in the night sky. As the plant matures, deep splits and oval openings appear alongside bold patches of cream.',
        'Alocasia Dragon Scale' => 'Alocasia Dragon Scale is a compact tropical plant with thick, shield-shaped leaves in shades of silvery green. Deep emerald veins outline raised sections of the leaf, creating an intricate texture that resembles the overlapping scales of a dragon.',
        'Anthurium Black Queen' => 'Anthurium Black Queen is an elegant tropical evergreen with glossy green foliage and heart-shaped blooms in rich shades of burgundy. The blooms deepen to an almost black hue as they mature, creating a dramatic contrast with the surrounding leaves.',
        'Hoya Compacta' => 'Hoya Compacta is a trailing tropical plant with thick, waxy leaves that curl tightly around its stems to form long, twisting ropes of green. Mature plants can produce rounded clusters of fragrant, star-shaped pink flowers among the cascading foliage.',
        'Spanish Moss' => 'Spanish Moss is a silvery green air plant that grows in long, delicate strands without soil. Its fine, curling leaves absorb moisture from the air and rain, forming soft, airy curtains as the plant drapes over branches or hanging displays.',
        'Guzmania' => 'Guzmania is a tropical bromeliad with smooth, arching green leaves arranged in a graceful rosette. A vivid cluster of colourful bracts rises from the centre, surrounding the tiny flowers and retaining its colour long after the flowers fade.',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $category = Category::firstOrCreate(['slug' => 'exotic-rare-plants'], [
                'name' => 'Exotic & Rare Plants',
                'status' => true,
            ]);
            $disk = Storage::disk('public');

            foreach (self::PLANTS as $name => $description) {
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

                if (! $product->wasRecentlyCreated) {
                    continue;
                }

                $path = "products/{$slug}.webp";
                if (! $disk->exists($path) && ! $disk->put($path, file_get_contents(__DIR__."/images/{$slug}.webp"))) {
                    throw new RuntimeException("Could not save image for {$name}.");
                }

                $product->images()->create(['image' => $path, 'is_primary' => true, 'sort_order' => 0]);
            }
        });
    }
}
