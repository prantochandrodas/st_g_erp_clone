<?php

namespace App\Models;

use App\Models\Concerns\TracksUser;
use Illuminate\Database\Eloquent\Model;

class ProductionDefault extends Model
{
    use TracksUser;

    protected $guarded = [];
}
