<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportTest;
use App\Models\Test;
use App\Models\TestNormalRange;

class ClinicalRangeService
{
    /**
     * Get the normal range for a test based on patient gender.
     *
     * Lookup priority:
     *  1. Exact gender match (male / female / child)
     *  2. Fallback: any range for this test (if only one exists)
     */
    public function getNormalRange(Test $test, string $gender, ?int $age = null): ?TestNormalRange
    {
        // Normalize gender to lowercase
        $gender = strtolower($gender);

        // If patient is a child (under 12), try child range first
        if ($age !== null && $age < 12) {
            $childRange = $test->normalRanges()
                ->where('gender', 'child')
                ->first();

            if ($childRange) {
                return $childRange;
            }
        }

        // Exact gender match
        $range = $test->normalRanges()
            ->where('gender', $gender)
            ->first();

        if ($range) {
            return $range;
        }

        // Fallback: if the test has only one range (unisex), use that
        $ranges = $test->normalRanges;

        if ($ranges->count() === 1) {
            return $ranges->first();
        }

        return null;
    }

    /**
     * Evaluate the flag for a given result value against normal range boundaries.
     *
     * Medical-grade logic:
     *  - If no range boundaries exist → null (no flag)
     *  - If result < normal_min → LOW
     *  - If result > normal_max → HIGH
     *  - Otherwise → NORMAL
     */
    public function evaluateFlag(?float $value, ?float $min, ?float $max): ?string
    {
        // Cannot evaluate without a result value
        if ($value === null) {
            return null;
        }

        // Cannot evaluate without at least one boundary
        if ($min === null && $max === null) {
            return null;
        }

        if ($min !== null && $value < $min) {
            return ReportTest::FLAG_LOW;
        }

        if ($max !== null && $value > $max) {
            return ReportTest::FLAG_HIGH;
        }

        return ReportTest::FLAG_NORMAL;
    }

    /**
     * Process and save result values for a report.
     *
     * For each report test entry:
     *  1. Update the result_value
     *  2. Snapshot the correct normal range based on patient gender/age
     *  3. Compute and store the flag (normal/high/low)
     */
    public function processResults(Report $report, array $results): void
    {
        $report->load('reportTests');

        foreach ($report->reportTests as $reportTest) {
            $key = $reportTest->id;

            // Skip if no result submitted for this test
            if (! isset($results[$key]) || $results[$key]['result_value'] === null || $results[$key]['result_value'] === '') {
                continue;
            }

            $resultValue = (float) $results[$key]['result_value'];

            // Use the ALREADY-SNAPSHOTTED normal ranges from report creation
            // Do NOT re-fetch from test_normal_ranges — that would defeat the snapshot purpose
            $normalMin = $reportTest->normal_min !== null ? (float) $reportTest->normal_min : null;
            $normalMax = $reportTest->normal_max !== null ? (float) $reportTest->normal_max : null;

            // Evaluate flag against snapshotted range
            $flag = $this->evaluateFlag($resultValue, $normalMin, $normalMax);

            // Update only the result value and flag
            $reportTest->update([
                'result_value' => $resultValue,
                'flag'         => $flag,
            ]);
        }
    }
}
