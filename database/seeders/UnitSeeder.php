<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Pcs', 'Set', 'Pair', 'Yds', 'Mtr', 'Cone', 'Gross', 'Dzn', 'Kg', 'Roll', 'Lbs'] as $name) {
            Unit::firstOrCreate(['name' => $name]);
        }
    }
}
