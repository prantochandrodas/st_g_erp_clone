<?php

namespace App\Models;

use App\Models\Concerns\TracksUser;
use Illuminate\Database\Eloquent\Model;

class ProductionManager extends Model
{
    use TracksUser;

    protected $guarded = [];
}
