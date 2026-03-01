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
        Schema::create('cash_entries', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['in', 'out']);
            $table->string('category'); // opening_balance, closing_balance, misc_income, expense, correction
            $table->text('reason')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('entry_date');

            $table->timestamps();
            $table->softDeletes();

            $table->index('entry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_entries');
    }
};
