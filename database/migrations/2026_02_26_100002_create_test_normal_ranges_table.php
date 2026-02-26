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
        Schema::create('test_normal_ranges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')
                  ->constrained('tests')
                  ->cascadeOnDelete();
            $table->enum('gender', ['male', 'female', 'child']);
            $table->decimal('min_value', 10, 2);
            $table->decimal('max_value', 10, 2);
            $table->timestamps();

            $table->unique(['test_id', 'gender']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_normal_ranges');
    }
};
