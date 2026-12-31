<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Screen;
use App\Support\PermissionRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function index()
    {
        return view('pages.admin-panel.settings-roles-page', $this->payload());
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only an Administrator can manage roles.');
        $request->merge(['code' => Str::slug($request->code ?: $request->name, '_')]);
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'code' => 'required|string|max:100|unique:roles,code',
            'description' => 'nullable|string|max:255',
            'from' => 'required|exists:roles,id',
        ]);
        $from = Role::with('screens', 'permissions')->find($data['from']);
        unset($data['from']);
        $role = Role::create($data + ['guard_name' => 'web']);

        // Clone legacy role_screen pivot (kept intact for backward compatibility)
        $access = Screen::all()->mapWithKeys(function ($s) use ($from) {
            $pivot = $from->screens->find($s->id)?->pivot;

            return [$s->id => [
                'can_view' => $from->is_locked || $pivot?->can_view,
                'can_edit' => ! $s->view_only && ($from->is_locked || $pivot?->can_edit),
            ]];
        });
        $role->screens()->sync($access->all());

        // Clone Spatie grouped permissions
        if ($from->is_locked) {
            $role->syncPermissions(Permission::where('guard_name', 'web')->get());
        } else {
            $role->syncPermissions($from->permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $this->payload() + ['current' => $role->id];
    }

    public function update(Request $request, Role $role)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only an Administrator can manage roles.');
        abort_if($role->is_locked, 422, 'Administrator access is locked.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles')->ignore($role)],
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
            'access' => 'nullable|array',
            'access.*' => 'in:e,v,-',
            'mode' => 'nullable|in:spatie,screens',
        ]);

        $screens = Screen::orderBy('sort')->get();

        $role->update([
            'name' => $role->is_builtin ? $role->name : $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        $mode = $data['mode'] ?? (isset($data['permissions']) ? 'spatie' : 'screens');

        if ($mode === 'spatie') {
            $selectedNames = array_values(array_unique($data['permissions'] ?? []));
            $selectedPermissions = Permission::query()
                ->where('guard_name', 'web')
                ->whereIn('name', $selectedNames)
                ->get();

            // Selecting any write/action permission automatically grants view on that same submenu
            $autoViewNames = [];
            foreach ($selectedPermissions as $perm) {
                if ($perm->action !== 'view') {
                    $autoViewNames[] = PermissionRegistry::permissionName($perm->menu_key, $perm->submenu_key, 'view');
                }
            }

            if ($autoViewNames !== []) {
                $viewPermissions = Permission::query()
                    ->where('guard_name', 'web')
                    ->whereIn('name', array_unique($autoViewNames))
                    ->get();
                $selectedPermissions = $selectedPermissions->merge($viewPermissions)->unique('id')->values();
            }

            $role->syncPermissions($selectedPermissions);
            $this->syncLegacyScreensFromPermissions($role, $screens, $selectedPermissions->pluck('name')->all());
        } else {
            abort_unless(isset($data['access']) && count($data['access']) === $screens->count(), 422, 'Reload the page and try again.');

            $role->screens()->sync($screens->values()->mapWithKeys(fn ($s, $i) => [$s->id => [
                'can_view' => $data['access'][$i] !== '-',
                'can_edit' => ! $s->view_only && $data['access'][$i] === 'e',
            ]])->all());

            $this->syncPermissionsFromLegacyScreens($role, $screens, $data['access']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $this->payload() + ['current' => $role->id];
    }

    /**
     * Keep legacy role_screen pivot summarized from the granted Spatie permissions.
     *
     * @param  Collection<int, Screen>  $screens
     * @param  list<string>  $grantedNames
     */
    private function syncLegacyScreensFromPermissions(Role $role, $screens, array $grantedNames): void
    {
        $grantedSet = array_flip($grantedNames);
        $syncData = [];

        foreach ($screens as $screen) {
            $viewPerms = PermissionRegistry::permissionsForLegacyScreen($screen->name, 'view');
            $editPerms = PermissionRegistry::permissionsForLegacyScreen($screen->name, 'edit');

            $canView = false;
            foreach ($viewPerms as $permName) {
                if (isset($grantedSet[$permName])) {
                    $canView = true;
                    break;
                }
            }

            $canEdit = false;
            if (! $screen->view_only) {
                foreach ($editPerms as $permName) {
                    if (isset($grantedSet[$permName])) {
                        $canEdit = true;
                        break;
                    }
                }
            }

            $syncData[$screen->id] = [
                'can_view' => $canView || $canEdit,
                'can_edit' => $canEdit,
            ];
        }

        $role->screens()->sync($syncData);
    }

    /**
     * Update Spatie permissions when editing via the legacy Quick View/Edit screen tab.
     *
     * @param  Collection<int, Screen>  $screens
     * @param  list<string>  $access
     */
    private function syncPermissionsFromLegacyScreens(Role $role, $screens, array $access): void
    {
        $grantNames = [];

        foreach ($screens->values() as $i => $screen) {
            $val = $access[$i] ?? '-';

            if ($val !== '-') {
                foreach (PermissionRegistry::permissionsForLegacyScreen($screen->name, 'view') as $permName) {
                    $grantNames[$permName] = true;
                }
            }

            if (! $screen->view_only && $val === 'e') {
                foreach (PermissionRegistry::permissionsForLegacyScreen($screen->name, 'edit') as $permName) {
                    $grantNames[$permName] = true;
                }
            }
        }

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', array_keys($grantNames))
            ->get();

        $role->syncPermissions($permissions);
    }

    /**
     * Build grouped permission payload plus legacy screen matrix.
     *
     * @return array<string, mixed>
     */
    private function payload(): array
    {
        $screens = Screen::orderBy('sort')->get();
        $allPermissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $allPermissionNames = $allPermissions->pluck('name')->values()->all();

        $permissionGroups = [];
        foreach ($allPermissions->groupBy('group_name') as $groupName => $groupPerms) {
            $submenus = [];

            foreach ($groupPerms->groupBy(fn (Permission $p) => $p->menu_key.'::'.$p->submenu_key) as $subPerms) {
                $first = $subPerms->first();
                $actions = [];

                foreach ($subPerms as $perm) {
                    $actions[] = [
                        'name' => $perm->name,
                        'action' => $perm->action,
                        'label' => $perm->display_name,
                    ];
                }

                $submenus[] = [
                    'key' => $first->menu_key.'.'.$first->submenu_key,
                    'label' => $first->submenu_label,
                    'actions' => $actions,
                ];
            }

            $permissionGroups[] = [
                'name' => $groupName,
                'submenus' => $submenus,
            ];
        }

        $actionColumns = array_map(
            fn (string $key, string $label) => ['key' => $key, 'label' => $label],
            array_keys(PermissionRegistry::ACTION_LABELS),
            array_values(PermissionRegistry::ACTION_LABELS),
        );

        return [
            'screens' => $screens->map(fn ($s) => [$s->name, $s->description, $s->view_only ? 1 : 0])->values(),
            'permissionGroups' => $permissionGroups,
            'actionColumns' => $actionColumns,
            'totalPermissions' => count($allPermissionNames),
            'roles' => Role::with('screens', 'permissions')->withCount('assignedUsers as users_count')->orderBy('id')->get()->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->name,
                'desc' => (string) $r->description,
                'users' => $r->users_count,
                'built' => (bool) $r->is_builtin,
                'lock' => (bool) $r->is_locked,
                'perms' => $r->is_locked
                    ? $allPermissionNames
                    : $r->permissions->pluck('name')->values()->all(),
                'p' => $screens->map(function ($s) use ($r) {
                    $p = $r->screens->find($s->id)?->pivot;
                    if ($r->is_locked) {
                        return $s->view_only ? 'v' : 'e';
                    }

                    return $p?->can_edit ? 'e' : ($p?->can_view ? 'v' : '-');
                })->values(),
            ])->values(),
        ];
    }
}
