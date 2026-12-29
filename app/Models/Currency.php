<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Currency $currency): void {
            $currency->created_by = auth()->id();
            $currency->updated_by = auth()->id();
        });

        static::updating(function (Currency $currency): void {
            $currency->updated_by = auth()->id();
        });
    }
}
