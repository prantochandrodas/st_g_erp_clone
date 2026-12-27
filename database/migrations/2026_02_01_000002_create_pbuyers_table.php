<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pbuyers', function (Blueprint $table) {
            $table->id();
            $table->string('no');
            $table->string('short_name')->nullable();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->unique('no');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pbuyers');
    }
};
