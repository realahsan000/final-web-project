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
            $table->decimal('child_min', 8, 2)->nullable()->after('normal_range_max');
            $table->decimal('child_max', 8, 2)->nullable()->after('child_min');
            $table->decimal('male_min', 8, 2)->nullable()->after('child_max');
            $table->decimal('male_max', 8, 2)->nullable()->after('male_min');
            $table->decimal('female_min', 8, 2)->nullable()->after('male_max');
            $table->decimal('female_max', 8, 2)->nullable()->after('female_min');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->dropColumn([
                'child_min',
                'child_max',
                'male_min',
                'male_max',
                'female_min',
                'female_max',
            ]);
        });
    }
};
