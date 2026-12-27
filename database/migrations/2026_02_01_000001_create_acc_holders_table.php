<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acc_holders', function (Blueprint $table) {
            $table->id();
            $table->string('no');
            $table->string('name');
            $table->string('job_title')->nullable();
            $table->string('department')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unique('no');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acc_holders');
    }
};
