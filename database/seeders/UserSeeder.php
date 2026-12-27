<?php

namespace Database\Seeders;

use App\Models\Factory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $factory = Factory::firstOrCreate(['name' => 'Farseeing Knit Composite Ltd.']);

        $add = fn (string $username, string $name, string $role, string $password, bool $active) => User::firstOrCreate(['username' => $username], [
            'name' => $name,
            'password' => $password,
            'role_id' => Role::where('name', $role)->value('id'),
            'factory_id' => $factory->id,
            'is_active' => $active,
        ]);

        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'System Administrator',
            'email' => 'admin@gmail.com',
            'password' => '12345',
            'role_id' => Role::where('name', 'Administrator')->value('id'),
            'factory_id' => $factory->id,
            'is_active' => true,
        ]);

        foreach ([
            ['arif', 'Arif Mouniddin', 'Management viewer'],
            ['cutting', 'Cutting Operator', 'Cutting operator'],
            ['finishing', 'Finishing Operator', 'Finishing operator'],
            ['ie', 'IE Manager', 'IE Manager'],
            ['entry1', 'Line Entry (1st Floor)', 'Line entry (floor)'],
            ['entry2', 'Line Entry (2nd Floor)', 'Line entry (floor)'],
            ['viewer', 'Management Viewer', 'Management viewer'],
            ['sagir', 'Sagirul Islam', 'CFO'],
            ['sagor', 'sagor', 'Management viewer'],
        ] as [$username, $name, $role]) {
            $add($username, $name, $role, Str::random(32), false);
        }
    }
}
