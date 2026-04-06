<?php

namespace App\Services;

use App\Models\LabReport;
use Illuminate\Support\Facades\DB;

class SpecimenIdGenerator
{
    /**
     * Generate a unique specimen ID (Sample No).
     *
     * Format: Day-MM-NNN  (resets daily)
     * Example: Wed-04-001, Wed-04-002, ... Thu-04-001
     *
     * - Day = 3-letter day abbreviation (Mon, Tue, Wed, Thu, Fri, Sat, Sun)
     * - MM  = 2-digit month number (01-12)
     * - NNN = 3-digit zero-padded daily counter (resets each new day)
     *
     * @return string
     */
    public function generate(): string
    {
        return DB::transaction(function () {
            $day   = now()->format('D');   // Mon, Tue, Wed, Thu, Fri, Sat, Sun
            $month = now()->format('m');   // 01-12
            $prefix = "{$day}-{$month}-";

            // Get the highest existing number for today's prefix
            // We filter by today's date to ensure daily reset even if
            // the same day-of-week occurs in consecutive weeks
            $todayStart = now()->startOfDay();

            $lastSpecimen = LabReport::where('specimen_id', 'like', "{$prefix}%")
                ->where('created_at', '>=', $todayStart)
                ->orderByDesc('specimen_id')
                ->lockForUpdate()
                ->value('specimen_id');

            if ($lastSpecimen) {
                // Extract numeric part after the prefix and increment
                $parts = explode('-', $lastSpecimen);
                $numericPart = (int) ($parts[2] ?? 0);
                $next = $numericPart + 1;
            } else {
                $next = 1;
            }

            return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
        });
    }
}
