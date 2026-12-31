<?php

namespace App\Models;

use App\Models\Concerns\TracksUser;
use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
    use TracksUser;

    protected $guarded = [];

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }
}
