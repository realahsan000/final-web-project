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
        Schema::create('lab_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients');
            $table->foreignId('visit_id')->constrained('patient_visits');
            $table->string('report_number', 20)->unique();
            $table->date('report_date');
            $table->enum('status', ['Pending', 'Completed'])->default('Pending');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            // Performance indexes
            $table->index('patient_id');
            $table->index('report_number');
            $table->index('status');
            $table->index(['patient_id', 'report_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_reports');
    }
};
