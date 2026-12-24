<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class HerbPlantSeeder extends Seeder
{
    private const PLANTS = [
        'Tulsi' => 'Tulsi (Ocimum tenuiflorum), also known as Holy Basil, is a fragrant herb with soft green leaves, gently toothed edges and slender spikes of tiny flowers. Its distinctive clove-like aroma and upright, branching habit make it a favourite in Indian courtyard gardens.',
        'Mint' => 'Mint (Mentha spicata), commonly known as Spearmint, is a vigorous herb with bright green, deeply veined leaves and a refreshing fragrance. Its tender shoots bring a cool, sweet flavour to chutneys, summer drinks and freshly brewed tea.',
        'Rosemary' => 'Rosemary (Salvia rosmarinus) is a fragrant evergreen shrub with slender, needle-like leaves and woody stems. Its deep green foliage has silvery undersides and releases a warm, pine-like aroma that pairs beautifully with roasted vegetables and fresh bread.',
        'Thyme' => 'Thyme (Thymus vulgaris) is a compact perennial herb with tiny aromatic leaves growing in pairs along slender, woody stems. Delicate clusters of pale pink or lilac flowers appear above the foliage, making it a charming addition to sunny kitchen gardens.',
        'Oregano' => 'Oregano (Origanum vulgare) is a bushy culinary herb with soft oval leaves and a warm, earthy fragrance. Its leafy stems spread gently over the edges of pots and provide a rich, savoury flavour for tomato sauces, pizzas and grilled vegetables.',
        'Sweet Basil' => 'Sweet Basil (Ocimum basilicum) is a lush culinary herb with broad, glossy green leaves and a sweet, peppery fragrance. The tender leaves have a delicate hint of clove and are a favourite for fresh pesto, salads and homemade pasta sauces.',
        'Lemon Balm' => 'Lemon Balm (Melissa officinalis) is a fragrant perennial herb with softly crinkled green leaves and rounded, scalloped edges. A gentle brush against the foliage releases a fresh lemon scent, making it a lovely choice for pots beside a sunny seating area.',
        'Parsley' => 'Parsley (Petroselinum crispum) is a compact kitchen herb with finely divided green leaves held on slender, upright stalks. Its dense, leafy growth looks attractive in balcony planters, while its fresh, mild flavour complements soups, salads and savoury dishes.',
        'Coriander' => 'Coriander (Coriandrum sativum), popularly known as Dhania, is an aromatic herb with delicate lobed leaves and tender green stems. Its distinctive citrusy fragrance brings freshness to chutneys, dals and curries, making it a favourite in Indian kitchen gardens.',
        'Chives' => 'Chives (Allium schoenoprasum) form graceful clumps of slender, hollow green leaves with a delicate onion flavour. Rounded clusters of lilac flowers rise above the foliage, adding a splash of colour to herb borders and balcony planters.',
        'Aloe Vera' => 'Aloe Vera (Aloe vera) is a sculptural succulent with thick, fleshy green leaves arranged in a spreading rosette. Fine teeth line the leaf margins, while pale speckles often decorate the younger leaves and lend texture to this distinctive plant.',
        'Ashwagandha' => 'Ashwagandha (Withania somnifera), also known as Indian Ginseng, is a small branching shrub with softly textured, oval green leaves. Its subtle greenish flowers give way to striking orange-red berries enclosed in delicate, papery husks.',
        'Giloy' => 'Giloy (Tinospora cordifolia), also known as Guduchi, is a vigorous climber with broad, heart-shaped leaves and prominent veins radiating from the base. Its long, winding stems weave around supports to create a leafy green screen on a garden trellis.',
        'Brahmi' => 'Brahmi (Bacopa monnieri) is a low-growing perennial herb with small, fleshy green leaves arranged in pairs along creeping stems. Delicate white to pale lilac flowers sit among the foliage, bringing a soft touch of colour to moist garden borders.',
        'Kalmegh' => 'Kalmegh (Andrographis paniculata) is an upright annual herb with slender branching stems and narrow, pointed green leaves. Its tiny white flowers feature intricate purple markings that stand out against the smooth green foliage.',
        'Shatavari' => 'Shatavari (Asparagus racemosus) is a graceful climbing plant with fine, needle-like foliage growing in delicate clusters along arching stems. Its feathery green sprays create an airy texture that contrasts beautifully with broad-leaved plants in the garden.',
        'Patharchatta' => 'Patharchatta (Kalanchoe pinnata) is a distinctive succulent with fleshy green leaves edged with rounded scallops. Tiny plantlets can develop in the notches along the leaf margins, each forming miniature leaves and roots of its own.',
        'Neem' => 'Neem (Azadirachta indica) is a graceful evergreen to semi-evergreen tree with long, arching leaves made up of pointed, finely toothed leaflets. As it matures, its spreading branches form a broad canopy that offers welcome shade in spacious gardens.',
        'Patchouli' => 'Patchouli (Pogostemon cablin) is a tropical herb with broad, velvety green leaves, deeply textured veins and gently toothed edges. Its foliage is prized for the rich, earthy fragrance that develops as the leaves dry and is widely used in perfumery.',
        'Scented Geranium' => 'Scented Geranium (Pelargonium graveolens) is a fragrant shrub with soft, deeply divided leaves and delicate clusters of pale pink flowers. Brushing the textured foliage releases a sweet, rose-like aroma, making it a delightful choice for patio pots and garden paths.',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $category = Category::firstOrCreate(['slug' => 'herbs-medicinal-plants'], [
                'name' => 'Herbs & Medicinal Plants',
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
                if (! $disk->exists($path) && ! $disk->put($path, file_get_contents(__DIR__."/images/{$slug}.webp"))) {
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
