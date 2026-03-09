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
        Schema::create('reagent_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reagent_id')->constrained()->onDelete('cascade');
            $table->string('batch_number');
            $table->date('manufacture_date')->nullable();
            $table->date('expiry_date');
            $table->decimal('quantity', 10, 2)->default(0);
            $table->string('unit');
            $table->string('supplier')->nullable();
            $table->enum('expiry_status', ['Valid', 'Expiring Soon', 'Critical', 'Expired'])->default('Valid');
            $table->timestamps();

            $table->index('expiry_date');
            $table->index(['reagent_id', 'expiry_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reagent_batches');
    }
};
