<?php

namespace Database\Seeders;

use App\Models\IncotermType;
use Illuminate\Database\Seeder;

class IncotermTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['FOB', 'FCA', 'CFR', 'CIF', 'EXW', 'DDP'] as $name) {
            IncotermType::firstOrCreate(['name' => $name]);
        }
    }
}
