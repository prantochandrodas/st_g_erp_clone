<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('factories', function (Blueprint $table) {
            $table->string('code')->nullable();
            $table->string('company_no')->nullable();
            $table->string('day_start', 10)->nullable();
            $table->string('lunch_break')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('factories', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropColumn('company_no');
            $table->dropColumn('day_start');
            $table->dropColumn('lunch_break');
        });
    }
};
