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
        Schema::table('test_components', function (Blueprint $table) {
            $table->string('methodology', 150)->nullable()->after('normal_range');
        });

        Schema::table('report_results', function (Blueprint $table) {
            $table->string('methodology', 150)->nullable()->after('normal_range_max');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->dropColumn('methodology');
        });

        Schema::table('report_results', function (Blueprint $table) {
            $table->dropColumn('methodology');
        });
    }
};
