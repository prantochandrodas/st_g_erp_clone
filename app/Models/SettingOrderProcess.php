<?php

namespace App\Models;

use App\Models\Concerns\TracksUser;
use Illuminate\Database\Eloquent\Model;

// OrderProcess model Merchandising Masters (M14) er order_processes table er jonno
class SettingOrderProcess extends Model
{
    use TracksUser;

    protected $table = 'order_process';

    protected $guarded = [];
}
