<?php

namespace App\Models;

use App\Models\Concerns\TracksUser;
use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    use TracksUser;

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
