<?php

namespace Database\Seeders;

use App\Models\GarmentType;
use Illuminate\Database\Seeder;

class GarmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Jeans', 'Pant'] as $name) {
            GarmentType::firstOrCreate(['name' => $name]);
        }
    }
}
