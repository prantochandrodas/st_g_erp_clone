<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocalAgent extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (LocalAgent $localAgent): void {
            $localAgent->created_by = auth()->id();
            $localAgent->updated_by = auth()->id();
        });

        static::updating(function (LocalAgent $localAgent): void {
            $localAgent->updated_by = auth()->id();
        });
    }
}
