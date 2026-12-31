<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sort' => 'integer',
        ];
    }
}
