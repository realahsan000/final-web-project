<?php

namespace App\Services;

use App\Models\LabReport;
use Illuminate\Support\Facades\DB;

class LabReportNumberGenerator
{
    /**
     * Generate a unique lab report number in the format: REP-YYYY-XXXXX
     *
     * @return string e.g. REP-2026-00001
     */
    public function generate(): string
    {
        $year   = now()->year;
        $prefix = "REP-{$year}-";

        // Get the highest existing number for this year
        $lastNumber = LabReport::where('report_number', 'like', "{$prefix}%")
            ->orderByDesc('report_number')
            ->lockForUpdate()
            ->value('report_number');

        if ($lastNumber) {
            // Extract numeric part and increment
            $numericPart = (int) substr($lastNumber, strlen($prefix));
            $next = $numericPart + 1;
        } else {
            $next = 1;
        }

        return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
    }
}
