<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Company $company) {
            $company->created_by = auth()->id();
            $company->updated_by = auth()->id();
        });

        static::updating(function (Company $company) {
            $company->updated_by = auth()->id();
        });
    }
}
