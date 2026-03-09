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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reagent_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('reagent_batches')->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->enum('movement_type', ['Stock In', 'Usage', 'Adjustment']);
            $table->decimal('quantity', 10, 2); // Positive or negative
            $table->text('reference_note')->nullable();

            $table->timestamps();

            // Indexes for fast lookup on history page
            $table->index(['reagent_id', 'created_at']);
            $table->index('movement_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
