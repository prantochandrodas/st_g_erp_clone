<?php

namespace App\Models;

use App\Models\Concerns\TracksUser;
use Illuminate\Database\Eloquent\Model;

class OrderProcess extends Model
{
    use TracksUser;

    protected $guarded = [];
}
