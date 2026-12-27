<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    protected $guarded = [];

    public function lines()
    {
        return $this->hasMany(Line::class);
    }

    public function factory()
    {
        return $this->belongsTo(Factory::class);
    }
}
