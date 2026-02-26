<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Facades\DB;

class ReportNumberGenerator
{
    /**
     * Generate the next unique report number.
     *
     * Format: RPT-YYYY-XXXXX
     * Example: RPT-2026-00001
     *
     * Sequence resets yearly. Thread-safe via DB locking.
     */
    public function generate(): string
    {
        return DB::transaction(function () {
            $year   = now()->year;
            $prefix = "RPT-{$year}-";

            // Get the latest report number for the current year (with lock)
            $latest = Report::where('report_number', 'like', "{$prefix}%")
                ->lockForUpdate()
                ->orderByDesc('report_number')
                ->value('report_number');

            if ($latest) {
                // Extract the numeric part and increment
                $lastSequence = (int) substr($latest, -5);
                $nextSequence = $lastSequence + 1;
            } else {
                // First report of the year
                $nextSequence = 1;
            }

            return $prefix . str_pad($nextSequence, 5, '0', STR_PAD_LEFT);
        });
    }
}
