<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderType extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (OrderType $orderType): void {
            $orderType->created_by = auth()->id();
            $orderType->updated_by = auth()->id();
        });

        static::updating(function (OrderType $orderType): void {
            $orderType->updated_by = auth()->id();
        });
    }
}
