<?php

namespace App\Models;

use App\Support\PermissionRegistry;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;

    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected string $guard_name = 'web';

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(function (User $user): void {
            if (! $user->role_id || ! ($user->wasRecentlyCreated || $user->wasChanged('role_id'))) {
                return;
            }

            if (! Schema::hasTable(config('permission.table_names.model_has_roles', 'model_has_roles'))) {
                return;
            }

            $role = Role::find($user->role_id);

            if ($role !== null && ! $user->hasRole($role->name)) {
                $user->syncRoles([$role]);
            }
        });
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function factory()
    {
        return $this->belongsTo(Factory::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function lines()
    {
        return $this->belongsToMany(Line::class);
    }

    public function isAdmin(): bool
    {
        if ($this->role?->is_locked) {
            return true;
        }

        if (Schema::hasTable(config('permission.table_names.model_has_roles', 'model_has_roles'))) {
            return $this->roles()->where('is_locked', true)->exists();
        }

        return false;
    }

    /**
     * Check a granular Spatie permission for a specific menu URL and action.
     */
    public function canMenu(string $url, string $action = 'view'): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $permissionName = PermissionRegistry::permissionForUrl($url, $action);

        if ($permissionName === null) {
            return false;
        }

        return $this->checkPermissionSafe($permissionName);
    }

    /**
     * Check a specific Spatie permission name safely without throwing if unseeded.
     */
    public function checkPermissionSafe(string $permissionName): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (! Schema::hasTable(config('permission.table_names.permissions', 'permissions'))) {
            return false;
        }

        try {
            return $this->hasPermissionTo($permissionName, 'web');
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /**
     * Legacy screen check preserved for existing controllers and views.
     */
    public function canScreen(?string $screen, string $ability = 'view'): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($screen === null) {
            return false;
        }

        $mapped = PermissionRegistry::permissionsForLegacyScreen($screen, $ability);

        if ($mapped !== [] && Schema::hasTable(config('permission.table_names.permissions', 'permissions'))) {
            foreach ($mapped as $permissionName) {
                if ($this->checkPermissionSafe($permissionName)) {
                    return true;
                }
            }
        }

        $found = $this->role?->screens->firstWhere('name', $screen);

        return (bool) $found?->pivot->{'can_'.$ability};
    }

    /** Sidebar-er prothom je page-e user-er access ache */
    public function homeUrl(): ?string
    {
        $links = collect(config('menu.top'))->merge(collect(config('menu.groups'))->flatMap(fn ($g) => $g['links']));
        $link = $links->first(fn ($l) => $this->canMenu($l['url'], 'view'));

        return $link ? '/'.$link['url'] : null;
    }
}
