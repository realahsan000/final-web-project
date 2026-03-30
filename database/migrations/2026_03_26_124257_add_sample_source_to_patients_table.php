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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('sample_source')->default('Sample from Allied Lahore Lab')->after('name');
            $table->dropColumn('is_outside_sample');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->boolean('is_outside_sample')->default(false)->after('name');
            $table->dropColumn('sample_source');
        });
    }
};
