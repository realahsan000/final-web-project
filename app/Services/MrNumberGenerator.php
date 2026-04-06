<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class MrNumberGenerator
{
    /**
     * Generate the next unique MR number.
     *
     * Format: Simple sequential integer (never resets)
     * Example: 1, 2, 3, 4, 5 ... (no prefix, no zero-padding)
     *
     * Thread-safe via DB locking.
     */
    public function generate(): string
    {
        return DB::transaction(function () {
            // Find the highest numeric-only MR number in the database.
            // This handles the transition from old format (LAB-2026-XXXXX)
            // by only looking at pure numeric MR numbers.
            $latest = Patient::whereRaw("mr_number REGEXP '^[0-9]+$'")
                ->lockForUpdate()
                ->orderByRaw('CAST(mr_number AS UNSIGNED) DESC')
                ->value('mr_number');

            if ($latest) {
                $nextSequence = (int) $latest + 1;
            } else {
                // First patient with new format
                $nextSequence = 1;
            }

            return (string) $nextSequence;
        });
    }
}
