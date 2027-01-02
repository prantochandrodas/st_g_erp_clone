<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        $colors = [
            'Black' => '#000000',
            'White' => '#FFFFFF',
            'Red' => '#FF0000',
            'Green' => '#008000',
            'Blue' => '#0000FF',
            'Navy' => '#000080',
            'Yellow' => '#FFFF00',
            'Orange' => '#FFA500',
            'Purple' => '#800080',
            'Pink' => '#FFC0CB',
            'Brown' => '#A52A2A',
            'Grey' => '#808080',
            'Maroon' => '#800000',
            'Olive' => '#808000',
            'Beige' => '#F5F5DC',
            'Sky Blue' => '#87CEEB',
        ];

        foreach ($colors as $name => $code) {
            Color::firstOrCreate(['name' => $name], ['code' => $code]);
        }
    }
}
