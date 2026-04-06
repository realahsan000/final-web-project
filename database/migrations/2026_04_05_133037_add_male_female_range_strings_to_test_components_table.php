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
        Schema::table('test_components', function (Blueprint $table) {
            $table->string('male_range', 150)->nullable()->after('normal_range');
            $table->string('female_range', 150)->nullable()->after('male_range');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->dropColumn(['male_range', 'female_range']);
        });
    }
};
