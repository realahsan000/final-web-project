<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add default_result column for pre-set categorical results (e.g. "Positive/Negative").
     */
    public function up(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->string('default_result', 255)->nullable()->after('normal_range');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->dropColumn('default_result');
        });
    }
};
