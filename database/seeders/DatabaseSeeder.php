<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            NurseryCatalogSeeder::class,
            ExoticPlantSeeder::class,
            HerbPlantSeeder::class,
            FloweringPlantSeeder::class,
            WinterSeasonalPlantSeeder::class,
            SummerSeasonalPlantSeeder::class,
            PerennialFloweringPlantSeeder::class,
            OutdoorPlantSeeder::class,
            AquaticPlantSeeder::class,
            SucculentPlantSeeder::class,
        ]);
    }
}
