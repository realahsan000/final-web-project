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
        Schema::create('financial_summaries', function (Blueprint $table) {
            $table->id();
            $table->enum('period_type', ['Weekly', 'Monthly', 'Yearly']);
            $table->date('start_date');
            $table->date('end_date');

            $table->decimal('total_revenue', 15, 2)->default(0);
            $table->decimal('total_collected', 15, 2)->default(0);
            $table->decimal('total_discounts', 15, 2)->default(0);
            $table->decimal('total_pending', 15, 2)->default(0);
            $table->integer('total_invoices_generated')->default(0);

            $table->timestamps();

            $table->unique(['period_type', 'start_date', 'end_date'], 'fs_period_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_summaries');
    }
};
