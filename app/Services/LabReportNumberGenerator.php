<?php

namespace App\Services;

use App\Models\LabReport;
use Illuminate\Support\Facades\DB;

class LabReportNumberGenerator
{
    /**
     * Generate a unique lab report number (Visit No).
     *
     * Format: YYYY-MON-NNNN  (resets monthly)
     * Example: 2026-APR-0001, 2026-APR-0002, ... 2026-MAY-0001
     *
     * @return string
     */
    public function generate(): string
    {
        return DB::transaction(function () {
            $year  = now()->year;
            $month = strtoupper(now()->format('M')); // JAN, FEB, MAR, APR, etc.
            $prefix = "{$year}-{$month}-";

            // Get the highest existing number for this year-month
            $lastNumber = LabReport::where('report_number', 'like', "{$prefix}%")
                ->orderByDesc('report_number')
                ->lockForUpdate()
                ->value('report_number');

            if ($lastNumber) {
                // Extract numeric part after the prefix and increment
                $numericPart = (int) substr($lastNumber, strlen($prefix));
                $next = $numericPart + 1;
            } else {
                $next = 1;
            }

            return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
        });
    }
}
