<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackType extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (PackType $packType) {
            $packType->created_by = auth()->id();
            $packType->updated_by = auth()->id();
        });

        static::updating(function (PackType $packType) {
            $packType->updated_by = auth()->id();
        });
    }
}
