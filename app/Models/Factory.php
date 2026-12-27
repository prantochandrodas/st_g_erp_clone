<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    protected $guarded = [];

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }
}
