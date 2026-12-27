<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_depts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pbuyer_id')->nullable()->constrained('pbuyers');
            $table->string('no');
            $table->string('name');
            $table->string('dept_code')->nullable();
            $table->foreignId('acc_holder_id')->nullable()->constrained('acc_holders');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyer_depts');
    }
};
