<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uom extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Uom $uom): void {
            $uom->created_by = auth()->id();
            $uom->updated_by = auth()->id();
        });

        static::updating(function (Uom $uom): void {
            $uom->updated_by = auth()->id();
        });
    }
}
