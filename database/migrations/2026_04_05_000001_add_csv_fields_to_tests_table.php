<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add CSV-sourced fields to the tests table.
     */
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->string('test_code', 20)->nullable()->after('id')->index();
            $table->string('sample_required', 255)->nullable()->after('report_turnaround');
            $table->smallInteger('after_days')->nullable()->default(0)->after('sample_required');
            $table->string('report_heading', 255)->nullable()->after('after_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropIndex(['test_code']);
            $table->dropColumn(['test_code', 'sample_required', 'after_days', 'report_heading']);
        });
    }
};
