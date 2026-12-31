<?php

namespace Database\Seeders;

use App\Models\ItemCategory;
use Illuminate\Database\Seeder;

class ItemCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Woven Bottom', 'Woven Top'] as $name) {
            ItemCategory::firstOrCreate(['name' => $name]);
        }
    }
}
