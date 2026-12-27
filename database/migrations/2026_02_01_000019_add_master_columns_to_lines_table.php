<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lines', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string('type')->nullable();
            $table->string('report_sheet')->nullable();
            $table->foreignId('production_manager_id')->nullable()->constrained('production_managers');
            $table->decimal('sort', 12, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lines', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('type');
            $table->dropColumn('report_sheet');
            $table->dropConstrainedForeignId('production_manager_id');
            $table->dropColumn('sort');
        });
    }
};
