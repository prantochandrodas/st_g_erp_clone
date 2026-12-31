<?php

namespace Database\Seeders;

use App\Models\SettingOrderProcess;
use Illuminate\Database\Seeder;

class SettingOrderProcessSeeder extends Seeder
{
    public function run(): void
    {
        $processes = [
            '1' => 'Cutting',
            '2' => 'Sewing',
            '3' => 'Washing',
            '4' => 'Finishing',
            '5' => 'Printing',
            '6' => 'Embroidery',
            '7' => 'Smoking',
            '8' => 'Finishing (Iron)',
            '9' => 'Finishing (Floding)',
        ];

        foreach ($processes as $no => $name) {
            SettingOrderProcess::firstOrCreate(
                ['process_no' => (string) $no],
                ['process_name' => $name]
            );
        }
    }
}
