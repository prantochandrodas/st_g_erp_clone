<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_builtin' => 'boolean',
            'is_locked' => 'boolean',
        ];
    }

    /**
     * Users linked via the legacy users.role_id column.
     */
    public function assignedUsers(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Legacy screen pivot relationship (kept for backward compatibility).
     */
    public function screens(): BelongsToMany
    {
        return $this->belongsToMany(Screen::class)->withPivot('can_view', 'can_edit');
    }
}
