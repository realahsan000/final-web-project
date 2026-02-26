<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('report_tests', function (Blueprint $table) {
            $table->string('unit_snapshot', 50)->nullable()->after('normal_max');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_tests', function (Blueprint $table) {
            $table->dropColumn('unit_snapshot');
        });
    }
};
