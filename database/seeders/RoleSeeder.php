<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $builtIn = [
            'Administrator' => [],
            'Cutting operator' => ['Cutting entry', 'Outsourcing Work'],
            'Finishing operator' => ['Finishing entry'],
            'IE Manager' => ['IE & SAM', 'Production Planning', 'Unlock old dates'],
            'Input operator' => ['Input entry'],
            'Line QC' => ['Quality'],
            'Line entry (floor)' => ['Sewing entry', 'Input entry'],
            'Management viewer' => [],
            'Mechanic' => [],
        ];
        $others = ['A/C Holder', 'Account Officer', 'Audit', 'CAD Manager', 'CFO', 'COO', 'Commercial', 'Director', 'Fabric QC', 'Factory Manager', 'HR', 'Management', 'Managing Director', 'Merchandiser', 'Purchase Officer', 'QC Inspector', 'Quality Manager', 'Sample Section', 'Security', 'Store', 'Store Manager'];

        foreach (array_merge(array_keys($builtIn), $others) as $name) {
            $role = Role::firstOrCreate(['name' => $name], [
                'code' => Str::slug($name, '_'),
                'description' => match ($name) {
                    'Administrator' => 'Full access.',
                    'Cutting operator' => 'Cutting entry only.',
                    default => $name.' role.',
                },
                'is_builtin' => isset($builtIn[$name]),
                'is_locked' => $name === 'Administrator',
            ]);

        }
    }
}
