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
        Schema::create('report_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('test_id')->constrained('tests')->restrictOnDelete();
            $table->decimal('result_value', 10, 4)->nullable();
            $table->decimal('normal_min', 10, 4)->nullable();
            $table->decimal('normal_max', 10, 4)->nullable();
            $table->enum('flag', ['normal', 'high', 'low'])->nullable();
            $table->timestamps();

            // Prevent duplicate tests inside the same report
            $table->unique(['report_id', 'test_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_tests');
    }
};
