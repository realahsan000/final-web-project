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
        Schema::table('reagents', function (Blueprint $table) {
            $table->text('description')->nullable()->after('minimum_level');
            $table->boolean('is_active')->default(true)->after('stock_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reagents', function (Blueprint $table) {
            $table->dropColumn(['description', 'is_active']);
        });
    }
};
