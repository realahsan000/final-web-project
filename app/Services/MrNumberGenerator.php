<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class MrNumberGenerator
{
    /**
     * Generate the next unique MR number.
     *
     * Format: LAB-YYYY-XXXXX
     * Example: LAB-2026-00001
     *
     * Sequence resets yearly. Thread-safe via DB locking.
     */
    public function generate(): string
    {
        return DB::transaction(function () {
            $year = now()->year;
            $prefix = "LAB-{$year}-";

            // Get the latest MR number for the current year (with lock)
            $latest = Patient::where('mr_number', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderByDesc('mr_number')
                ->value('mr_number');

            if ($latest) {
                // Extract the numeric part and increment
                $lastSequence = (int) substr($latest, -5);
                $nextSequence = $lastSequence + 1;
            } else {
                // First patient of the year
                $nextSequence = 1;
            }

            return $prefix . str_pad($nextSequence, 5, '0', STR_PAD_LEFT);
        });
    }
}
