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
        Schema::table('reagent_batches', function (Blueprint $table) {
            $table->date('purchase_date')->nullable()->after('batch_number');
            $table->string('invoice_number')->nullable()->after('supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reagent_batches', function (Blueprint $table) {
            $table->dropColumn(['purchase_date', 'invoice_number']);
        });
    }
};
