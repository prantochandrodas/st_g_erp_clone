<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id');
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('grade')->nullable();
            $table->string('section')->nullable();
            $table->string('floor')->nullable();
            $table->string('line')->nullable();
            $table->date('join_date')->nullable();
            $table->string('phone')->nullable();
            $table->string('status')->nullable();
            $table->unique('employee_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
