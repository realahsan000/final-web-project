<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Remove fake placeholder min/max values (10.00 / 50.00) from test_components.
     * These were likely inserted as placeholder data and do not represent real reference ranges.
     *
     * Affects: normal_range_min/max, male_min/max, female_min/max, child_min/max
     */
    public function up(): void
    {
        // Null out normal_range_min/max where both are exactly 10/50
        DB::table('test_components')
            ->where('normal_range_min', 10.00)
            ->where('normal_range_max', 50.00)
            ->update([
                'normal_range_min' => null,
                'normal_range_max' => null,
                'normal_range'     => null,
            ]);

        // Null out male_min/max where both are exactly 10/50
        DB::table('test_components')
            ->where('male_min', 10.00)
            ->where('male_max', 50.00)
            ->update([
                'male_min' => null,
                'male_max' => null,
                'male_range' => null,
            ]);

        // Null out female_min/max where both are exactly 10/50
        DB::table('test_components')
            ->where('female_min', 10.00)
            ->where('female_max', 50.00)
            ->update([
                'female_min' => null,
                'female_max' => null,
                'female_range' => null,
            ]);

        // Null out child_min/max where both are exactly 10/50
        DB::table('test_components')
            ->where('child_min', 10.00)
            ->where('child_max', 50.00)
            ->update([
                'child_min' => null,
                'child_max' => null,
            ]);
    }

    /**
     * This migration is not reversible — once fake data is removed, we cannot
     * know which rows had it.
     */
    public function down(): void
    {
        // Not reversible
    }
};
