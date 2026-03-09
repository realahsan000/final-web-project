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
        Schema::create('reagents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('item_code')->unique();
            $table->string('category')->nullable(); // Reagent, Consumable, Chemical, etc.
            $table->decimal('quantity', 10, 2)->default(0);
            $table->string('unit'); // ml, kit, bottle, pieces, boxes, etc.
            $table->decimal('minimum_level', 10, 2)->default(0);
            $table->enum('stock_status', ['Normal', 'Low', 'Critical'])->default('Normal');
            $table->string('supplier')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();

            // Indexes for optimized queries
            $table->index('quantity');
            $table->index('stock_status');
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reagents');
    }
};
