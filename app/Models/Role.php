<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $guarded = [];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function screens()
    {
        return $this->belongsToMany(Screen::class)->withPivot('can_view', 'can_edit');
    }
}
