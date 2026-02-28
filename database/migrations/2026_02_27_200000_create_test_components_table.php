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
        Schema::create('test_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('tests')->cascadeOnDelete();
            $table->string('component_name');
            $table->string('unit', 50)->nullable();
            $table->string('normal_range', 100)->nullable();
            
            // Demographic Reference Bounds
            $table->decimal('child_min', 8, 2)->nullable();
            $table->decimal('child_max', 8, 2)->nullable();
            $table->decimal('male_min', 8, 2)->nullable();
            $table->decimal('male_max', 8, 2)->nullable();
            $table->decimal('female_min', 8, 2)->nullable();
            $table->decimal('female_max', 8, 2)->nullable();

            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('test_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_components');
    }
};
