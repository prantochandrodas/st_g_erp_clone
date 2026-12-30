<?php

namespace Database\Seeders;

use App\Models\FabricType;
use Illuminate\Database\Seeder;

class FabricTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Woven', 'Knit'] as $name) {
            FabricType::firstOrCreate(['name' => $name]);
        }
    }
}
