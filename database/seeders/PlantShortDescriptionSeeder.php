<?php

namespace Database\Seeders;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlantShortDescriptionSeeder extends Seeder
{
    private const ORIGINAL_HIBISCUS = 'Lanthan Hibiscus is a beautiful ornamental flowering plant that adds a tropical touch to gardens, balconies and outdoor spaces. Its attractive blooms and lush green foliage make it an excellent choice for enhancing your home garden.';

    private const DESCRIPTIONS = [
        'monstera-deliciosa' => 'Large, glossy leaves develop striking splits and openings as this tropical climber matures. Give it a sturdy support and room to spread.',
        'snake-plant' => 'Upright, sword-shaped leaves bring height to narrow spaces. Let the soil dry between waterings.',
        'peace-lily' => 'White, sail-shaped blooms rise above arching dark green leaves. A spot with bright, indirect light encourages flowering.',
        'zz-plant' => 'Glossy leaflets line gracefully arching stems. This slow-growing houseplant stores water underground and suits a light watering routine.',
        'red-aglaonema' => 'Shades of red and pink brighten the broad green leaves of this compact houseplant. Indirect light helps the colours stand out.',
        'jade-plant' => 'Plump oval leaves sit in pairs along branching stems. With age, this succulent develops the shape of a miniature tree.',
        'hibiscus' => 'Broad petals frame a prominent central column of stamens. Grow this showy flowering shrub in a sunny garden or patio pot.',
        'lanthan-hibiscus' => 'Bright blooms stand out against lush foliage on this ornamental hibiscus. Give it a sunny spot on a balcony or in a garden border.',
        'rose-abaradabra' => 'Contrasting streaks of colour run across the petals of this striped rose, giving each bloom a pattern of its own.',
        'rose' => 'Layered petals open from pointed buds on this classic garden shrub. Choose a sunny spot with good air circulation.',
        'phoenix-palm-in-6-pot' => 'Feather-like fronds fan out from a central crown. This young Phoenix palm comes in a 6-inch pot.',
        'zz-plant-green' => 'Rows of smooth green leaflets catch the light along upright stems. A good choice for an indoor corner with indirect light.',
        'areca-palm' => 'Slender canes carry arching, feathery fronds that form a soft green screen beside a bright window.',
        'fittonia-nerve-plants' => 'Fine contrasting veins trace a network across each leaf. This low-growing plant thrives in the humidity of a terrarium.',
        'chamedora-palm' => 'Delicate fronds and slender stems give this small palm an airy shape. It grows slowly in filtered indoor light.',
        'redermachera-china-doll' => 'Small, glossy leaflets form a dense canopy on this upright indoor tree. Give it bright, filtered light for compact growth.',
        'sansevieria-cylindrical' => 'Long, cylindrical leaves taper to fine points. Their upright shape makes a striking contrast with softer, trailing plants.',
        'rubber-plant' => 'Thick, glossy leaves unfold along sturdy upright stems. Allow space for this bold houseplant to grow into a small indoor tree.',
        'rax-begonia' => 'Asymmetrical leaves with intricate patterns make the foliage the main attraction. Place it in bright light away from direct afternoon sun.',
        'zz-plant-black' => 'Fresh green leaves deepen to a glossy, nearly black shade as they mature, giving new shoots a vivid contrast against older growth.',
        'spider-plant' => 'Arching ribbons of foliage spill over the pot. Mature plants send out long runners with miniature plants at their tips.',
        'drumstick' => 'A fast-growing moringa tree with airy sprays of small leaflets and long, slender pods. Give it sun and plenty of outdoor space.',
        'lemon-grass' => 'Long blades form a fountain of fragrant foliage. Crush a leaf to release its fresh citrus scent.',
        'thyme' => 'Tiny aromatic leaves cover slender, woody stems. Its low growth suits the sunny edge of a herb planter.',
        'rosemary' => 'Narrow evergreen leaves release a pine-like aroma when brushed. This woody herb enjoys sunshine and freely draining soil.',
        'hoya-keri' => 'Thick, heart-shaped leaves give this slow-growing hoya its distinctive look. Keep it in bright, filtered light.',
        'crassula-campfire' => 'Pointed leaves stack closely along the stems, turning from green to fiery shades of orange and red in strong light.',
        'graptopetalum-ghost' => 'Powdery grey leaves form loose rosettes that can take on pink tones in the sun. Older stems trail over the edge of a pot.',
        'moon-cactus' => 'A colourful, rounded cactus sits atop a green cactus stem. The two plants grow together as a single grafted display.',
        'sempervivum-laxmi-kamal' => 'Tightly layered leaves form neat rosettes. Smaller offsets grow around the parent plant and gradually fill a shallow bowl.',
        'opuntia-microdasys-bunny-ears' => 'Flat oval pads grow in pairs like rabbit ears. The evenly spaced dots contain fine bristles, so avoid touching the pads.',
        'fairy-castle-cactus-tower-cactus' => 'Ribbed green stems branch into towers of different heights, creating the silhouette of a miniature castle.',
        'crassula-ovata' => 'Rounded, glossy leaves grow on thick stems that become woody with age. Prune lightly to encourage a branching shape.',
        'variegated-jade-plant' => 'Cream streaks brighten the fleshy green leaves of this branching jade. Bright light can bring out a pink blush along the edges.',
        'crassula-horntree' => 'Narrow, tubular leaves fan out like little horns from branching stems. A compact succulent for a bright windowsill.',
        'crassula-tetragona' => 'Pairs of narrow, pointed leaves line upright woody stems, giving this succulent the appearance of a tiny pine tree.',
        'zebra-alloy' => 'Pale markings contrast with pointed green leaves arranged in a compact rosette. Display it in a small, well-drained pot.',
        'howarthia-mirabilis' => 'A slow-growing succulent with a low rosette of angular green leaves. Look closely at the flattened tips to see their fine patterns.',
        'howarthia-obtusa' => 'Rounded, translucent leaf tips catch the light like tiny windows. This small rosette prefers bright, indirect light.',
        'sedum-allantoides' => 'Plump, elongated leaves have a powdery blue-green finish. The branching stems gradually form a small succulent shrub.',
        'cotyledon-tomentosa-bear-paw' => 'Fuzzy leaves end in a row of tiny teeth that resemble bear claws. Their tips can turn reddish in bright light.',
        'echeveria-pulvinata-red-velvet' => 'Fine silvery hairs give the spoon-shaped leaves a velvety surface. Red edges accent the rosettes in bright light.',
        'huernia-pillansii-cocklebur' => 'Soft bristles cover clusters of chunky upright stems. Look near the base for unusual star-shaped flowers.',
        'kalanchoe-humilis-desert-surprise' => 'Irregular maroon bands cross pale green leaves, creating a bold pattern on this low-growing succulent.',
        'kalanchoe-tetraphylla' => 'Broad, thick leaves grow in opposing pairs at the top of a stout stem, forming an open rosette.',
        'pachyphytum-oviferum' => 'Smooth, pebble-shaped leaves with a powdery pastel coating cluster in plump rosettes, giving this succulent its Moonstones nickname.',
        'aptenia-cordifolia-baby-sun-rose' => 'Small, vivid pink flowers appear among fleshy, heart-shaped leaves. Let the spreading stems cover a sunny patch or cascade from a pot.',
        'aloae-piranha' => 'Textured leaves with toothed edges form a sculptural rosette. This compact aloe suits a sunny shelf or a mixed succulent planter.',
        'daisy' => 'A ring of slender petals surrounds a bright central disc. Plant daisies in groups for a cheerful border or window box.',
        'pansy' => 'Broad, overlapping petals often carry dark markings like little faces. Pansies bring colour to pots and beds in cooler weather.',
        'star-petunia' => 'Contrasting stripes radiate from the centre of each trumpet-shaped bloom. Show off the star pattern in a sunny window box.',
        'begonia' => 'Clusters of delicate flowers sit above unevenly shaped leaves. A sheltered planter lets you enjoy both the blooms and foliage up close.',
        'gazania' => 'Bold, daisy-like blooms open in sunshine, often revealing a dark ring around the centre. Ideal for a bright, well-drained border.',
        'nemesia' => 'Small, two-lipped flowers gather in colourful sprays above neat foliage. Tuck it into mixed planters or along the front of a bed.',
        'dhalia' => 'Showy flower heads rise on upright stems above leafy growth. Choose a sunny position and remove faded blooms to encourage more flowers.',
        'stock' => 'Upright spikes of closely clustered flowers carry a sweet, spicy fragrance. Plant near a path or doorway to enjoy the scent.',
        'kale' => 'Broad, textured leaves grow in a loose rosette around a central stem. Kale adds bold foliage to cool-season beds and containers.',
        'english-ivy-hanging-baskets' => 'Lobed evergreen leaves grow along trailing vines. Trim the tips to keep the basket full and the strands at your preferred length.',
        'wandering-jew-hanging-basket' => 'Leafy stems spill over the basket in colourful layers. Pinch back long shoots to encourage fuller growth near the rim.',
        'string-of-banana-hanging-basket' => 'Curved, banana-shaped leaves hang along thin trailing stems. Place the basket in bright light and let the soil dry between waterings.',
        'burros-tail-hanging-basket' => 'Rows of plump blue-green leaves form thick, trailing ropes. Hang it away from busy walkways as the leaves detach easily.',
        'trailing-jade-hanging-basket' => 'Small, rounded green leaves line cascading stems. Hang the basket at eye level to enjoy the layers of trailing foliage.',
    ];

    public function run(): void
    {
        $updated = DB::transaction(function (): int {
            $count = 0;

            foreach (self::DESCRIPTIONS as $slug => $description) {
                $count += DB::table('products')->where('slug', $slug)
                    ->where(function (Builder $query) use ($slug): void {
                        $query->whereNull('short_description')->orWhere('short_description', '');

                        if ($slug === 'lanthan-hibiscus') {
                            $query->orWhere('short_description', self::ORIGINAL_HIBISCUS);
                        }
                    })->update(['short_description' => $description]);
            }

            return $count;
        });

        $this->command?->info("Updated {$updated} of ".count(self::DESCRIPTIONS).' plant descriptions.');
    }
}
