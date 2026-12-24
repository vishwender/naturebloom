<?php

namespace Database\Seeders;

class SucculentPlantSeeder extends PlantCatalogSeeder
{
    private const PLANTS = [
        'String of Pearls' => 'String of Pearls (Curio rowleyanus) is a trailing succulent with round, pea-sized leaves strung along slender green stems. A fine translucent stripe runs down each bead, catching the light as the strands cascade over the rim of a planter.',
        'String of Bananas' => 'String of Bananas (Curio radicans) has plump, curved leaves that resemble miniature green bananas. Its branching vines form a thick curtain of foliage that looks especially striking spilling from a high shelf.',
        'Burro\'s Tail' => 'Burro\'s Tail (Sedum morganianum) is a trailing succulent with tightly overlapping, blue-green leaves. The plump leaves taper to soft points and give each hanging stem the appearance of a thick, braided rope.',
        'String of Dolphins' => 'String of Dolphins (Curio × peregrinus) is a playful trailing succulent with curved leaves that resemble tiny leaping dolphins. A small fin-like projection on each leaf gives the long, arching strands their distinctive silhouette.',
        'String of Hearts' => 'String of Hearts (Ceropegia woodii) has slender purple stems threaded with pairs of heart-shaped leaves. Silver marbling decorates the green upper surfaces, while trailing tips reveal glimpses of the purple undersides.',
        'String of Turtles' => 'String of Turtles (Peperomia prostrata) is a miniature trailing plant with round leaves patterned like tiny turtle shells. Pale veins trace intricate shapes across the deep green foliage, best appreciated in a basket hung near eye level.',
        'Ruby Necklace' => 'Ruby Necklace (Othonna capensis) is a trailing succulent with slender, bean-shaped leaves and wine-red stems. Bright light brings out rich ruby tones in the foliage, setting off its small yellow daisy-like flowers.',
        'String of Tears' => 'String of Tears (Curio herreianus) has plump, teardrop-shaped leaves with fine stripes running towards the pointed tips. Its slender stems branch as they trail, creating a dense fringe of green around the planter.',
        'Variegated String of Tears' => 'Variegated String of Tears (Curio herreianus variegated form) features plump, pointed leaves streaked with cream and soft green. A blush of pink can appear on the pale sections, giving each trailing strand a delicate mix of colours.',
        'Calico Kitten' => 'Calico Kitten (Crassula pellucida subsp. marginalis ‘Variegata’) is a compact trailing succulent with small, heart-shaped leaves edged in cream. Pink and rose tones develop along the margins, adding warmth to the layers of foliage spilling over the pot.',
        'Variegated Stonecrop' => 'Variegated Stonecrop (Sedum lineare ‘Variegatum’) forms a loose mat of fine, pointed leaves edged in creamy white. Its flexible stems spread outwards before dipping over the rim, giving a hanging planter a soft, wiry outline.',
        'Golden Japanese Stonecrop' => 'Golden Japanese Stonecrop (Sedum makinoi ‘Ogon’) is a low-growing succulent with small, rounded leaves in shades of lime and gold. The closely spaced leaves form a bright cushion that gently spills over the edge of a shallow pot.',
        'Golden Pothos' => 'Golden Pothos (Epipremnum aureum) is a vigorous vine with glossy, heart-shaped leaves splashed with golden yellow. Its long stems can trail freely from a basket or follow a support around a bright window.',
        'Marble Queen Pothos' => 'Marble Queen Pothos (Epipremnum aureum ‘Marble Queen’) is a trailing vine with creamy white and green marbling across broad, pointed leaves. Each leaf carries a different mix of fine speckles and bold patches, giving the plant a beautifully mottled appearance.',
        'Neon Pothos' => 'Neon Pothos (Epipremnum aureum ‘Neon’) is known for its luminous chartreuse foliage and smooth, heart-shaped leaves. Fresh growth opens a bright lemon yellow and gradually deepens to lime green along the trailing vines.',
        'Heartleaf Philodendron' => 'Heartleaf Philodendron (Philodendron hederaceum) has smooth, deep green leaves with a pronounced heart shape and long, tapered tips. New leaves unfurl with a soft bronze tint before joining the glossy layers of mature foliage.',
        'Philodendron Brasil' => 'Philodendron Brasil (Philodendron hederaceum ‘Brasil’) features heart-shaped leaves marked with broad strokes of lime and yellow down the centre. The uneven stripes vary from leaf to leaf and stand out against the dark green margins.',
        'Satin Pothos' => 'Satin Pothos (Scindapsus pictus) has velvety, deep green leaves scattered with silvery spots. The markings shimmer as the light changes, giving its gently trailing vines a soft satin sheen.',
        'Spider Plant (Hanging Basket)' => 'Spider Plant (Chlorophytum comosum) forms a fountain of narrow, arching leaves. Long runners carry miniature plantlets beyond the main clump, creating a second tier of foliage beneath the basket.',
        'English Ivy' => 'English Ivy (Hedera helix) is a trailing evergreen with lobed leaves and a delicate network of pale veins. Its flexible stems drape over the sides of a basket in long, leafy strands.',
        'Tradescantia Zebrina' => 'Tradescantia Zebrina (Tradescantia zebrina) has pointed leaves marked by two broad silver bands and a deep green central stripe. As the stems tumble over the pot, the rich purple undersides come into view.',
        'Tradescantia Nanouk' => 'Tradescantia Nanouk (Tradescantia ‘Nanouk’) is a colourful trailing plant with broad leaves striped in pink, cream and green. The sturdy stems branch into a full mound before arching gently over the planter.',
        'Pink Lady' => 'Pink Lady (Callisia repens ‘Pink Lady’) forms a delicate mound of tiny leaves patterned in blush pink, cream and green. Fine pink stems weave through the foliage and spill over the edges of small hanging pots.',
        'Variegated Periwinkle' => 'Variegated Periwinkle (Vinca major ‘Variegata’) has oval green leaves framed by irregular creamy white margins. Its long stems arch gracefully over the rim of a planter and can carry blue-violet flowers among the foliage.',
        'String of Nickels' => 'String of Nickels (Dischidia nummularia) is a trailing plant with flat, coin-shaped leaves growing in pairs along thin stems. The overlapping discs form long green chains that hang neatly from a raised basket.',
        'Watermelon Dischidia' => 'Watermelon Dischidia (Dischidia ovata) features oval green leaves traced with pale stripes that resemble the skin of a miniature watermelon. Its gently winding stems carry pairs of patterned leaves along their length.',
        'Variegated String of Hearts' => 'Variegated String of Hearts (Ceropegia woodii ‘Variegata’) has heart-shaped leaves with silvery green centres and creamy pink edges. The small leaves sit in pairs along fine, rosy vines that fall in delicate strands from a hanging pot.',
        'Trailing Peperomia' => 'Trailing Peperomia (Peperomia rotundifolia) produces soft, branching stems covered in small, rounded green leaves. The glossy foliage gathers into a dense mound before trailing down in loose, overlapping sprays.',
        'Baby Tears Pilea' => 'Baby Tears Pilea (Pilea depressa) is a fine-textured trailing plant with tiny, scalloped green leaves. Its slender stems branch freely to form a soft cushion of foliage that cascades down the sides of a basket.',
        'Boston Fern (Hanging Basket)' => 'Boston Fern (Nephrolepis exaltata) forms a lush fountain of long, arching fronds. Neat rows of narrow green leaflets give each frond a gently ruffled edge that looks particularly graceful in a hanging basket.',
        'Asparagus Fern (Hanging Basket)' => 'Asparagus Fern (Asparagus setaceus) has delicate sprays of finely divided greenery arranged along wiry stems. Its airy, lace-like foliage extends beyond the basket in soft layers that contrast beautifully with broad-leaved plants.',
        'Maidenhair Fern (Hanging Basket)' => 'Maidenhair Fern (Adiantum spp.) is admired for its delicate, fan-shaped leaflets held on slender dark stems. The light green fronds spread in graceful tiers and flutter with the slightest movement of air.',
        'Rabbit\'s Foot Fern (Hanging Basket)' => 'Rabbit\'s Foot Fern (Davallia fejeensis) features finely divided green fronds and distinctive furry rhizomes. The soft, silvery rhizomes creep over the rim of the basket, giving this fern its memorable common name.',
        'Staghorn Fern (Hanging Basket)' => 'Staghorn Fern (Platycerium bifurcatum) has broad shield fronds at the base and long, forked fronds that resemble antlers. Its sculptural silhouette is especially striking when suspended with room for the foliage to spread.',
        'Blue Star Fern (Hanging Basket)' => 'Blue Star Fern (Phlebodium aureum) is a distinctive fern with softly lobed fronds in muted shades of blue-green. The irregularly divided leaves arch in different directions, giving the basket a loose, flowing shape.',
    ];

    public function run(): void
    {
        $this->seedPlants('Succulents & Cactus', self::PLANTS, 'succulents-cacti');
    }
}
