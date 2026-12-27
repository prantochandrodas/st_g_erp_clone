<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchandisers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('user_no')->nullable();
            $table->string('user_name')->nullable();
            $table->string('emp_id')->nullable();
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('acc_holder')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchandisers');
    }
};
