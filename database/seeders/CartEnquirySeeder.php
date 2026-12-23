<?php

namespace Database\Seeders;

use App\Models\CartEnquiry;
use Illuminate\Database\Seeder;

class CartEnquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CartEnquiry::factory()->count(3)->create();
    }
}
