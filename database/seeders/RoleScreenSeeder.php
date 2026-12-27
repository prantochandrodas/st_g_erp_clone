<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Screen;
use Illuminate\Database\Seeder;

class RoleScreenSeeder extends Seeder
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
        $hidden = ['Unlock old dates', 'Admin Panel', 'Commercial', 'Accounts', 'Quality approval'];
        $screens = Screen::all();

        foreach (array_merge(array_keys($builtIn), $others) as $name) {
            $role = Role::where('name', $name)->first();

            if ($role === null || $role->screens()->exists()) {
                continue;
            }

            $edit = $builtIn[$name] ?? [];
            $role->screens()->sync($screens->mapWithKeys(fn ($screen) => [$screen->id => [
                'can_view' => $role->is_locked || ! in_array($screen->name, $hidden) || in_array($screen->name, $edit),
                'can_edit' => ! $screen->view_only && ($role->is_locked || in_array($screen->name, $edit)),
            ]])->all());
        }
    }
}
