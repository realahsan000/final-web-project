<?php

namespace App\Services;

use App\Models\LabReport;

class SpecimenIdGenerator
{
    /**
     * Generate a unique specimen ID in the format: DDMMYYYY:XXXXX
     *
     * @return string e.g. 17032026:00001
     */
    public function generate(): string
    {
        $datePart = now()->format('dmY');
        $prefix = "{$datePart}:";

        // Get the highest existing number for today
        $lastSpecimen = LabReport::where('specimen_id', 'like', "{$prefix}%")
            ->orderByDesc('specimen_id')
            ->value('specimen_id');

        if ($lastSpecimen) {
            // Extract numeric part and increment
            $parts = explode(':', $lastSpecimen);
            $numericPart = (int) ($parts[1] ?? 0);
            $next = $numericPart + 1;
        } else {
            $next = 1;
        }

        return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
    }
}
