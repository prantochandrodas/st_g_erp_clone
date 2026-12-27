<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_active' => 'boolean'];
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
        return (bool) $this->role?->is_locked;
    }

    public function canScreen(?string $screen, string $ability = 'view'): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $found = $this->role?->screens->firstWhere('name', $screen);

        return (bool) $found?->pivot->{'can_'.$ability};
    }

    /** Sidebar-er prothom je page-e user-er access ache */
    public function homeUrl(): ?string
    {
        $links = collect(config('menu.top'))->merge(collect(config('menu.groups'))->flatMap(fn ($g) => $g['links']));
        $link = $links->first(fn ($l) => $this->canScreen(screen_for($l['url'])));

        return $link ? '/'.$link['url'] : null;
    }
}
