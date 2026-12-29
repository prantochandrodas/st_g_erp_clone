<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factory extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Factory $factory): void {
            $factory->created_by = auth()->id();
            $factory->updated_by = auth()->id();
        });

        static::updating(function (Factory $factory): void {
            $factory->updated_by = auth()->id();
        });
    }

    public function floors()
    {
        return $this->hasMany(Floor::class);
    }
}
