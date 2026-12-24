<?php

namespace Database\Seeders;

class AquaticPlantSeeder extends PlantCatalogSeeder
{
    private const PLANTS = [
        'Water Lettuce' => 'Water Lettuce (Pistia stratiotes) is a floating aquatic plant with velvety, pale green leaves arranged in a loose rosette. Deep parallel ridges give each leaf a pleated look, while fine, feathery roots trail beneath the water.',
        'Water Hyacinth' => 'Water Hyacinth (Pontederia crassipes) is a floating plant with glossy, rounded leaves and buoyant, swollen leaf stalks. Spikes of soft lavender flowers rise above the foliage, each bloom marked with a vivid yellow spot on its upper petal.',
        'Water Lily' => 'Water Lily (Nymphaea) is an aquatic plant with broad, notched leaves that float on the surface of the water. Layers of pointed petals open around a golden centre, creating a colourful focal point among the lily pads.',
        'Lotus' => 'Lotus (Nelumbo nucifera) is an elegant aquatic plant with large, rounded leaves that rise above the water on long stems. Broad petals unfold around a distinctive golden centre, leaving behind a sculptural seed head as the bloom fades.',
        'Lucky Bamboo (2 Layer)' => 'Two-layer Lucky Bamboo (Dracaena sanderiana) features a low outer ring of green canes surrounding a taller central cluster. Fresh, narrow leaves soften the stepped outline, making this compact arrangement a lovely choice for a desk or side table.',
        'Lucky Bamboo (3 Layer)' => 'Three-layer Lucky Bamboo (Dracaena sanderiana) features three tiers of upright green canes rising towards a tall central cluster. Slender leafy shoots arch outwards at each level, giving the arrangement a full, graceful shape for a tabletop display.',
        'Hydrilla' => 'Hydrilla (Hydrilla verticillata) is a submerged aquatic plant with slender, branching stems and narrow green leaves. The leaves grow in small whorls along each stem, forming delicate star-shaped patterns that are especially visible through the glass of an aquarium.',
    ];

    public function run(): void
    {
        $this->seedPlants('Aquatic & Water Garden', self::PLANTS);
    }
}
