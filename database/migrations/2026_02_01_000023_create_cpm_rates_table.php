<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cpm_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('factory_id')->constrained('factories');
            $table->date('effective_from');
            $table->decimal('cpm', 12, 4);
            $table->decimal('regular_hours', 12, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cpm_rates');
    }
};
