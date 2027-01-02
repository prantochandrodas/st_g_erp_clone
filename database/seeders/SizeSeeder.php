<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL'] as $name) {
            Size::firstOrCreate(['name' => $name]);
        }
    }
}
