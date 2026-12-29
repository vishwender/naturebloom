<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WinterSeasonalPlantSeeder extends PlantCatalogSeeder
{
    private const PLANTS = [
        'Petunia' => 'Petunia produces soft trumpet-shaped blooms that spill over the edges of window boxes and hanging baskets.',
        'Pansy' => 'Pansy has rounded, overlapping petals with contrasting markings that give each flower a distinctive face.',
        'Dianthus' => 'Dianthus bears fringed flowers in pink, red and white above narrow leaves.',
        'Antirrhinum' => 'Antirrhinum, also called Snapdragon, carries upright spikes of colourful blooms that open from the bottom upwards.',
        'Calendula' => 'Calendula brings warm shades of orange and gold to winter pots with its layered daisy-like blooms.',
        'Phlox' => 'Annual Phlox forms clusters of five-petalled flowers, often with a contrasting eye at the centre.',
        'Cineraria' => 'Cineraria produces a dense display of blue, purple or pink daisies above broad green leaves.',
        'Alyssum' => 'Sweet Alyssum spreads into a low carpet of tiny, honey-scented flowers along garden paths.',
        'Stock' => 'Stock carries closely packed, fragrant flowers on upright stems that suit winter bouquets.',
        'Larkspur' => 'Larkspur sends up slender spires of blue, pink or white blossoms above finely divided foliage.',
        'Godetia' => 'Godetia has silky cup-shaped blooms with splashes of deeper colour near the base of each petal.',
        'Sweet William' => 'Sweet William forms rounded clusters of patterned flowers in shades of red, pink and white.',
        'Sweet Pea' => 'Sweet Pea (Lathyrus odoratus) climbs a trellis with curling tendrils and bears fragrant, ruffled flowers.',
        'Cornflower' => 'Cornflower (Centaurea cyanus) carries vivid blue, finely fringed blooms on slender stems.',
        'China Aster' => 'China Aster (Callistephus chinensis) produces full flower heads with layers of narrow petals.',
        'Candytuft' => 'Candytuft (Iberis umbellata) forms low mounds topped with clusters of white, pink or lilac flowers.',
        'Nemesia' => 'Nemesia (Nemesia strumosa) bears small, often two-toned flowers that brighten compact balcony planters.',
        'Verbena' => 'Garden Verbena spreads across pots and borders with rounded clusters of small starry flowers.',
        'Linaria' => 'Linaria (Linaria maroccana) bears delicate miniature snapdragon-like blooms on wiry stems.',
        'Clarkia' => 'Clarkia (Clarkia amoena) has satiny petals in shades of pink and salmon that open into broad cups.',
        'Nemophila' => 'Nemophila (Nemophila menziesii), known as Baby Blue Eyes, has sky-blue petals with pale centres.',
        'Lupin' => 'Lupin (Lupinus) bears tall spires of pea-like flowers above fan-shaped leaves.',
        'Brachycome' => 'Brachycome (Brachyscome iberidifolia), the Swan River Daisy, produces small lavender daisies above feathery foliage.',
        'Wallflower' => 'Wallflower (Erysimum cheiri) bears scented clusters of warm yellow, orange and russet flowers.',
        'Mignonette' => 'Mignonette (Reseda odorata) produces slender spikes of tiny greenish flowers prized for their sweet scent.',
        'Annual Chrysanthemum' => 'Annual Chrysanthemum bears open daisy-like blooms with colourful rings around a central disc.',
        'Ornamental Cabbage' => 'Ornamental Cabbage (Brassica oleracea) forms large rosettes with pink, purple or creamy centres in cool weather.',
        'Asiatic Lily (Winter)' => FloweringPlantSeeder::SUMMER_PLANTS['Asiatic Lily'],
        'Gladiolus (Winter)' => FloweringPlantSeeder::SUMMER_PLANTS['Gladiolus'],
        'Dahlia (Winter)' => FloweringPlantSeeder::PERENNIAL_PLANTS['Dhalia'],
        'Tuberous Begonia (Winter)' => FloweringPlantSeeder::SUMMER_PLANTS['Tuberous Begonia'],
    ] + FloweringPlantSeeder::WINTER_PLANTS;

    public function run(): void
    {
        DB::transaction(function (): void {
            $parent = Category::firstOrCreate(['slug' => 'flowering-plants'], [
                'name' => 'Flowering Plants',
                'status' => true,
            ]);
            $winter = Category::firstOrCreate(['slug' => 'winter-seasonal-flowering-plants-sep-march'], [
                'name' => 'Winter Seasonal Flowering Plants (Sep-March)',
                'parent_id' => $parent->id,
                'status' => true,
            ]);

            $slugs = array_map(fn (string $name): string => Str::slug($name), array_keys(self::PLANTS));
            $slugs[] = 'star-petunia';
            $parent->products()->whereIn('slug', $slugs)->update(['category_id' => $winter->id]);

            $previous = $parent->children()->where('slug', 'winter-seasonal-plants')->first();
            if ($previous) {
                $previous->products()->whereIn('slug', $slugs)->update(['category_id' => $winter->id]);
                if (! $previous->products()->exists() && ! $previous->children()->exists()) {
                    $previous->delete();
                }
            }

            $this->seedPlants($winter->name, self::PLANTS, $winter->slug, [
                'asiatic-lily-winter' => 'asiatic-lily',
                'gladiolus-winter' => 'gladiolus',
                'dahlia-winter' => 'dhalia',
                'tuberous-begonia-winter' => 'tuberous-begonia',
            ]);
        });
    }
}
