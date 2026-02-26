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
        Schema::create('report_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_report_id')->constrained('lab_reports')->onDelete('cascade');
            $table->foreignId('test_id')->constrained('tests');
            $table->string('test_component_name');
            $table->string('result_value')->nullable();
            $table->string('unit', 50)->nullable();
            $table->string('normal_range', 100)->nullable();
            $table->timestamps();

            // Prevent duplicate component entries per report + test
            $table->unique(['lab_report_id', 'test_id', 'test_component_name'], 'report_results_unique_component');

            // Performance indexes
            $table->index('lab_report_id');
            $table->index('test_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_results');
    }
};
