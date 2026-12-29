<?php

namespace Database\Seeders;

use App\Models\Product;

class FloweringPlantSeeder extends PlantCatalogSeeder
{
    public const SUMMER_PLANTS = [
        'Zinnia' => 'Zinnia (Zinnia elegans) is a cheerful annual with layers of brightly coloured petals arranged around a golden centre. Its sturdy stems hold the blooms high above the leaves, making them easy to cut for summer bouquets.',
        'Portulaca' => 'Portulaca (Portulaca grandiflora) is a low-growing succulent commonly known as Moss Rose. Its jewel-toned flowers open in sunshine above slender, fleshy leaves that spill over the edges of pots and rock gardens.',
        'Gomphrena' => 'Gomphrena (Gomphrena globosa) is a branching annual with rounded flower heads that resemble tiny clover blossoms. The papery bracts hold their colour beautifully when dried, making Globe Amaranth a favourite for everlasting arrangements.',
        'Cosmos' => 'Cosmos (Cosmos bipinnatus) is a graceful annual with fine, feathery leaves and open pink, white or magenta flowers. Slender stems let the blooms sway in a light breeze above the surrounding foliage.',
        'Celosia' => 'Celosia (Celosia cristata) is prized for its velvety, intricately folded flower heads, often called cockscomb. The rippled crests stand out against smooth green leaves and bring rich colour to sunny borders.',
        'Marigold' => 'Marigold (Tagetes patula) is a compact flowering plant with aromatic, finely divided leaves. Frilled petals in warm shades of gold, orange and russet form a colourful edging along garden paths.',
        'Vinca (Sadabahar)' => 'Vinca (Sadabahar) (Catharanthus roseus) is an evergreen favourite with glossy oval leaves and neat five-petalled flowers. A contrasting eye at the centre of each bloom adds a delicate detail to its generous display of pink and white.',
        'Sunflower' => 'Sunflower (Helianthus annuus) is a sun-loving annual with broad, heart-shaped leaves and a prominent central disc framed by golden petals. Its sturdy upright stems bring height to a summer flower bed.',
        'Gaillardia' => 'Gaillardia (Gaillardia pulchella) is a colourful daisy relative commonly called Blanket Flower. Red petals tipped with yellow form a fiery ring around a raised central disc, creating a striking display in sunny beds.',
        'Gazania' => 'Gazania (Gazania rigens) is a compact plant with bold, daisy-like flowers that open in bright sunshine. Dark markings at the base of each petal form an intricate ring around the golden centre.',
        'Tithonia' => 'Tithonia (Tithonia rotundifolia) is a tall, branching annual known as Mexican Sunflower. Its vivid orange flowers rise above large, softly textured leaves and attract butterflies to the back of a sunny border.',
        'Cleome' => 'Cleome (Cleome hassleriana) is an airy annual with rounded clusters of pink or white blooms. Long, fine stamens extend well beyond the petals, giving the plant its familiar name of Spider Flower.',
        'Balsam' => 'Balsam (Impatiens balsamina) is an upright annual with narrow, finely toothed leaves and colourful blooms tucked close to the stem. Its ruffled flowers nestle among the foliage rather like miniature roses.',
        'Kochia' => 'Kochia (Bassia scoparia) is a decorative annual grown for its dense, finely textured foliage. The naturally rounded green plant can take on brilliant shades of crimson as the weather cools.',
        'Amaranthus' => 'Amaranthus (Amaranthus tricolor) is an ornamental annual prized for its boldly coloured upper leaves. Splashes of scarlet, gold and green gather at the tips of tall stems to create a vivid display even before flowering.',
        'Four O\'Clock' => 'Four O\'Clock (Mirabilis jalapa) is a bushy plant whose trumpet-shaped flowers usually open in the late afternoon. Its fragrant blooms in shades of pink, yellow or white make it a lovely choice near evening seating areas.',
        'Morning Glory' => 'Morning Glory (Ipomoea purpurea) is a quick-growing climber with heart-shaped leaves and silky funnel-shaped blooms. Its twining stems wind around trellises, opening fresh flowers in the morning light.',
        'Moonflower' => 'Moonflower (Ipomoea alba) is a twining vine with large white flowers that unfurl around dusk. Their soft fragrance and luminous petals make a delightful addition to a pergola or terrace enjoyed in the evening.',
        'Sweet Sultan' => 'Sweet Sultan (Centaurea moschata) is a fragrant annual with finely fringed petals gathered into soft, fluffy flower heads. Its delicate blooms sit on slender stems that lend a light texture to fresh arrangements.',
        'Ageratum' => 'Ageratum (Ageratum houstonianum) is a compact bedding plant with soft clusters of powder-blue or lilac flowers. Fine threads give each flower head a fluffy texture that contrasts with its broad, gently toothed leaves.',
        'Torenia' => 'Torenia (Torenia fournieri) is a compact flowering plant with two-toned, trumpet-shaped blooms and a bright yellow mark at the throat. Its rounded growth suits window boxes and sheltered balconies with gentle morning light.',
        'Rudbeckia' => 'Rudbeckia (Rudbeckia hirta) is a cheerful garden favourite commonly known as Black-eyed Susan. Golden rays surround a dark domed centre, giving each flower a bold outline against the textured green foliage.',
        'Coreopsis' => 'Coreopsis (Coreopsis tinctoria) is a delicate annual with finely divided leaves and branching flower stems. Golden petals marked with deep red near the centre create a lively display above the airy foliage.',
        'Nicotiana' => 'Nicotiana (Nicotiana alata) is an ornamental tobacco plant with slender tubes that open into five-pointed stars. The fragrant flowers are especially appealing in the evening beside a garden path or patio.',
        'Salvia' => 'Salvia (Salvia splendens) is an upright bedding plant with vivid scarlet flower spikes above deep green leaves. Closely spaced tubular blossoms give each spike a dense column of colour in sunny beds.',
        'Asiatic Lily' => 'Asiatic Lily (Lilium) is an upright flowering bulb with bold, star-shaped blooms and prominent stamens. Several buds open in succession near the top of each leafy stem, creating an elegant display for fresh bouquets.',
        'Oriental Lily' => 'Oriental Lily (Lilium) is prized for its large, fragrant blooms with gently curling petals. Fine speckles and contrasting edges give each flower an intricate pattern, especially striking in a vase or beside a garden path.',
        'Gladiolus' => 'Gladiolus is a striking flowering plant with sword-shaped leaves and tall spikes of ruffled blooms. The flowers open from the base upwards, adding height to garden borders and making a dramatic centrepiece in a tall vase.',
        'Canna Lily' => 'Canna Lily (Canna) is a bold tropical plant with broad, paddle-shaped leaves and upright clusters of vivid flowers. Its orange and scarlet blooms rise above the foliage, adding height and colour to sunny garden beds.',
        'Tuberous Begonia' => 'Tuberous Begonia (Begonia × tuberhybrida) produces full, rose-like flowers with layers of gently ruffled petals. The large blooms stand out against dark, angular leaves and bring warm colour to pots on a shaded balcony.',
        'Calla Lily' => 'Calla Lily (Zantedeschia) features a smooth, sculpted spathe that curls around a slender golden flower spike. Its elegant silhouette and arrow-shaped leaves make it a favourite for patio planters and simple floral arrangements.',
        'Rain Lily' => 'Rain Lily (Zephyranthes) forms neat clumps of narrow, grass-like leaves. A shower of rain often brings a flush of delicate star-shaped blooms on slender stems, creating a carpet of colour along garden paths.',
    ];

    private const PLANTS = [
        'Calendula' => 'Calendula (Calendula officinalis) is a bright annual also known as Pot Marigold. Rows of golden or orange petals surround a distinctive central disc and bring warm colour to pots in the cooler months.',
    ];

    public const PERENNIAL_PLANTS = [
        'Hibiscus' => 'Hibiscus (Hibiscus rosa-sinensis) is a tropical shrub known as Gudhal, with broad petals and a distinctive central column of stamens. Its large flowers stand out against a backdrop of glossy, toothed leaves.',
        'Bougainvillea' => 'Bougainvillea (Bougainvillea glabra) is a vigorous climber with colourful, paper-thin bracts surrounding tiny pale flowers. Its long branches can be trained across sunny walls and gateways to form sweeping curtains of colour.',
        'Rose' => 'Rose (Rosa) is a classic flowering shrub with layered petals that unfold from tightly furled buds. Its graceful blooms and deep green foliage make it a favourite for garden borders and cut arrangements.',
        'Plumbago' => 'Plumbago (Plumbago auriculata) is a spreading shrub with loose clusters of delicate sky-blue flowers. Each bloom opens into five rounded petals, creating a soft cloud of colour along garden walls and fences.',
        'Ixora' => 'Ixora (Ixora coccinea) is a tropical evergreen shrub with dense clusters of small, star-shaped flowers. The vivid red blooms sit at the ends of branches framed by pairs of glossy green leaves.',
        'Crossandra' => 'Crossandra (Crossandra infundibuliformis) is a compact tropical plant with wavy, glossy leaves and bright orange flowers. Its fan-shaped petals open in succession along upright spikes, adding warm colour to sheltered patios.',
        'Jasmine (Mogra)' => 'Jasmine (Mogra) (Jasminum sambac) is a fragrant evergreen shrub with creamy white buds and richly scented double blooms. The tightly layered petals of Mogra are a familiar sight in traditional Indian flower garlands.',
        'Allamanda' => 'Allamanda (Allamanda cathartica) is a vigorous tropical climber with large golden trumpets and glossy green leaves. Its arching stems can be guided along a sunny fence to display the flowers at eye level.',
        'Tecoma' => 'Tecoma (Tecoma stans) is a branching shrub often called Yellow Bells. Clusters of bright yellow, funnel-shaped flowers rise above finely toothed leaflets, bringing colour and height to sunny garden boundaries.',
        'Lantana' => 'Lantana (Lantana camara) is a bushy flowering shrub with rough, aromatic leaves and rounded clusters of tiny blooms. Individual flowers change colour as they age, creating several shades within a single cluster.',
        'Chrysanthemum' => 'Chrysanthemum is a bushy flowering plant with lobed leaves and masses of colourful blooms. Its densely packed petals form rounded flower heads that brighten balconies and garden beds in cooler weather.',
        'Gerbera' => 'Gerbera (Gerbera jamesonii) is a striking daisy with broad rays arranged around a finely patterned centre. Long, leafless stems lift each bloom above a low rosette of foliage, making it ideal for cut flowers.',
        'Dhalia' => 'Dahlia is a showy flowering plant with carefully arranged layers of petals. Its sculptural blooms range from neat rounded forms to large, open flowers that make a striking centrepiece in bouquets.',
        'Delphinium' => 'Delphinium is an elegant plant with tall spires of closely spaced flowers in rich shades of blue and violet. Pale centres pick out each bloom against the darker petals high above the divided leaves.',
        'Agapanthus' => 'Agapanthus is a clump-forming perennial with arching, strap-shaped leaves. Tall stems carry rounded clusters of slender blue trumpets that open outwards like the spokes of a wheel.',
        'Echinacea' => 'Echinacea (Echinacea purpurea) is a sturdy perennial commonly known as Purple Coneflower. Rose-pink petals sweep gently downwards around a raised coppery cone that attracts visiting bees and butterflies.',
        'Daylily' => 'Daylily (Hemerocallis) is a graceful perennial with long, arching leaves and lily-shaped blooms. Each flower lasts about a day, with fresh buds opening in succession along the branching stalks.',
        'Mandevilla' => 'Mandevilla is a tropical climber with glossy oval leaves and large trumpet-shaped flowers. Its twining stems wrap around a small trellis to create a colourful upright display on a sunny balcony.',
    ];

    private const OTHER_PLANTS = [
        'Lupin' => 'Lupin (Lupinus) is a distinctive flowering plant with tall, tapered spires of pea-like blossoms. Its leaves spread out like fingers from a central point, adding interest even before the flowers open.',
        'Rangoon Creeper (Madhumalti)' => 'Rangoon Creeper (Madhumalti) (Combretum indicum) is a fragrant climber whose star-shaped flowers open white and gradually turn pink and red. The different colours often appear together in long, hanging clusters over a garden arch.',
        'Jasmine (Jasminum grandiflorum)' => 'Jasmine (Jasminum grandiflorum) is a fragrant climber with slender branches and finely divided leaves. Blush-tinted buds unfold into white, star-shaped flowers that perfume the air around a terrace or garden entrance.',
        'Blue Sky Vine' => 'Blue Sky Vine (Thunbergia grandiflora) is a vigorous climber with large lavender-blue trumpets and pale golden throats. Long clusters hang from leafy stems, creating a soft curtain of flowers along a pergola.',
        'Passion Flower' => 'Passion Flower (Passiflora) is a tendril-bearing climber with remarkably intricate blooms. A ring of fine, colourful filaments surrounds the raised centre of each flower, making it especially rewarding to view up close.',
        'Bleeding Heart Vine' => 'Bleeding Heart Vine (Clerodendrum thomsoniae) is a tropical climber with clusters of white, lantern-shaped calyces. Bright red flowers emerge from their tips, creating a vivid contrast against the broad, dark green leaves.',
        'Flame Vine' => 'Flame Vine (Pyrostegia venusta) is a vigorous evergreen climber with cascading clusters of narrow orange trumpets. The densely packed flowers hang over walls and fences in brilliant sheets of colour.',
        'Wisteria' => 'Wisteria (Wisteria sinensis) is a woody climber with long, pendant clusters of fragrant lilac flowers. Its twisting stems develop a sculptural form with age and are best displayed on a sturdy pergola.',
        'Queen\'s Wreath' => 'Queen\'s Wreath (Petrea volubilis) is a woody climber with long sprays of violet, star-shaped blooms. Pale lavender calyces remain after the darker flowers fall, extending the display against the rough green leaves.',
        'Hardenbergia' => 'Hardenbergia (Hardenbergia violacea) is a slender evergreen climber with leathery leaves and sprays of small purple flowers. Its pea-shaped blooms gather along arching stems that weave through a fence or trellis.',
        'Butterfly Pea' => 'Butterfly Pea (Clitoria ternatea) is a delicate twining vine with rounded leaflets and striking blue blooms. A pale throat and fine lines of deeper blue draw the eye towards the centre of each folded flower.',
        'Black-eyed Susan Vine' => 'Black-eyed Susan Vine (Thunbergia alata) is a cheerful climber with rounded orange or yellow petals surrounding a dark central throat. Its slender stems wind around balcony supports or tumble from hanging baskets.',
        'Carolina Jasmine' => 'Carolina Jasmine (Gelsemium sempervirens) is a twining evergreen vine with narrow, glossy leaves and clusters of golden trumpets. The sweetly scented flowers appear along slender stems that weave through trellises and railings.',
        'Wax Plant' => 'Wax Plant (Hoya carnosa) is a trailing climber with thick, glossy leaves and rounded clusters of waxy flowers. Each pale pink star has a smaller, richly coloured centre that gives the bloom a porcelain-like finish.',
        'Miniature Wax Plant' => 'Miniature Wax Plant (Hoya bella) is a compact Hoya with slender, trailing stems lined with pointed green leaves. Dainty clusters of white stars with jewel-like pink centres hang beneath the foliage, ideal for a raised planter.',
        'Madagascar Jasmine' => 'Madagascar Jasmine (Stephanotis floribunda) is an evergreen climber with deep green, leathery leaves and fragrant white flowers. The waxy tubular buds open into five pointed petals, a classic choice for bridal bouquets.',
        'Star Jasmine' => 'Star Jasmine (Trachelospermum jasminoides) is a glossy evergreen climber with sweetly scented white blossoms. The narrow petals twist gently into a pinwheel shape, creating a delicate pattern across the dense foliage.',
        'Potato Vine' => 'Potato Vine (Solanum jasminoides) is a scrambling climber with loose sprays of star-shaped white flowers. Bright yellow centres stand out against the pale petals as the stems arch over garden walls and trellises.',
        'Dusky Coral Pea' => 'Dusky Coral Pea (Kennedia rubicunda) is a vigorous Australian climber with leaves divided into three broad leaflets. Long clusters of dusky red, pea-shaped flowers stand out beautifully against the deep green foliage.',
        'Flaming Glory Bower' => 'Flaming Glory Bower (Clerodendrum splendens) is a tropical climber with large, richly textured leaves and rounded clusters of scarlet flowers. Long stamens project beyond the petals, giving the blooms a delicate, whiskered outline.',
        'Red Jade Vine' => 'Red Jade Vine (Mucuna bennettii) is a tropical climber with spectacular hanging clusters of curved scarlet flowers. The claw-shaped blooms overlap along long stems, creating a dramatic display beneath a strong overhead support.',
        'Japanese Honeysuckle' => 'Japanese Honeysuckle (Lonicera japonica) is a twining climber with pairs of slender, sweetly scented flowers. The blooms open white and gradually turn creamy yellow, giving the leafy stems a two-toned appearance.',
    ];

    public const WINTER_PLANTS = [
        'Tulip' => 'Tulip (Tulipa) is a spring-flowering bulb with smooth, cup-shaped blooms held on upright stems. Broad, blue-green leaves frame the flowers, making a group of tulips especially striking in a low planter.',
        'Hyacinth' => 'Hyacinth (Hyacinthus orientalis) is a fragrant bulb with a dense spike of small, curled flowers. The waxy blossoms open above fleshy green leaves and bring a rich perfume to a windowsill or patio.',
        'Daffodil' => 'Daffodil (Narcissus) is a cheerful bulb with a distinctive central trumpet framed by six spreading petals. Its golden and cream flowers rise above narrow leaves to brighten cool-season containers and borders.',
        'Ranunculus' => 'Ranunculus (Ranunculus asiaticus) is a cool-season favourite with layers of tissue-thin petals arranged in tight circles. Rounded buds gradually unfold into full, rose-like blooms above finely cut green foliage.',
        'Anemone' => 'Anemone (Anemone coronaria) is a colourful flowering plant with silky petals surrounding a striking dark centre. The open, poppy-like flowers stand on slender stems above a low mound of finely divided leaves.',
        'Freesia' => 'Freesia is a fragrant flowering plant with slender leaves and arching sprays of trumpet-shaped blooms. The buds open one after another along one side of each stem, giving fresh bouquets a graceful curve and a sweet perfume.',
        'Dwarf Iris' => 'Dwarf Iris (Iris reticulata) is a compact bulb with rich violet petals and delicate yellow markings. Its flowers appear close to the ground in late winter, bringing early colour to shallow pots and rock gardens.',
        'Cyclamen' => 'Cyclamen (Cyclamen persicum) has heart-shaped leaves patterned with silvery markings. Slender stems lift pink blooms above the foliage, with petals that sweep upwards like the wings of a butterfly.',
    ];

    public function run(): void
    {
        $this->seedPlants('Flowering Plants', self::SUMMER_PLANTS + self::PLANTS + self::PERENNIAL_PLANTS + self::OTHER_PLANTS + self::WINTER_PLANTS);

        Product::where('slug', 'dhalia')->where('name', 'Dhalia')->update(['name' => 'Dahlia']);
    }
}
