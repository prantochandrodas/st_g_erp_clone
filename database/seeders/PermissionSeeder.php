<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\PermissionRegistry;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $definitions = PermissionRegistry::definitions();
        $permissionMap = [];

        foreach ($definitions as $def) {
            $permission = Permission::updateOrCreate(
                [
                    'name' => $def['name'],
                    'guard_name' => 'web',
                ],
                [
                    'group_name' => $def['group_name'],
                    'menu_key' => $def['menu_key'],
                    'submenu_key' => $def['submenu_key'],
                    'submenu_label' => $def['submenu_label'],
                    'action' => $def['action'],
                    'display_name' => $def['display_name'],
                    'sort' => $def['sort'],
                ]
            );

            $permissionMap[$permission->name] = $permission;
        }

        $allPermissions = array_values($permissionMap);

        // Migrate existing role_screen permissions to Spatie role_has_permissions without losing any role setup
        $roles = Role::with('screens')->get();

        foreach ($roles as $role) {
            if ($role->guard_name !== 'web') {
                $role->forceFill(['guard_name' => 'web'])->save();
            }

            if ($role->is_locked) {
                $role->syncPermissions($allPermissions);

                continue;
            }

            // Only initialize Spatie permissions if role has none yet (so manual role edits aren't overwritten on re-seed)
            if ($role->permissions()->exists()) {
                continue;
            }

            $grantNames = [];

            foreach ($role->screens as $screen) {
                if ($screen->pivot?->can_view) {
                    foreach (PermissionRegistry::permissionsForLegacyScreen($screen->name, 'view') as $name) {
                        $grantNames[$name] = true;
                    }
                }

                if (! $screen->view_only && $screen->pivot?->can_edit) {
                    foreach (PermissionRegistry::permissionsForLegacyScreen($screen->name, 'edit') as $name) {
                        $grantNames[$name] = true;
                    }
                }
            }

            $toSync = array_values(array_intersect_key($permissionMap, $grantNames));
            $role->syncPermissions($toSync);
        }

        // Sync existing users.role_id into Spatie model_has_roles table
        $roleById = $roles->keyBy('id');

        User::query()->whereNotNull('role_id')->each(function (User $user) use ($roleById): void {
            $role = $roleById->get($user->role_id);

            if ($role !== null && ! $user->hasRole($role->name)) {
                $user->syncRoles([$role]);
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
