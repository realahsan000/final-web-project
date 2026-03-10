<?php

namespace App\Http\Controllers;

use App\Models\LabReport;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificationController extends Controller
{
    /**
     * Verify a report by its verification token.
     *
     * This is a PUBLIC endpoint — no authentication required.
     * Rate-limited via throttle middleware in routes.
     */
    public function verify(string $token): View
    {
        // Try to find in reports table first, then lab_reports
        $report = Report::where('verification_token', $token)->first();
        $type = 'report';

        if (! $report) {
            $report = LabReport::where('verification_token', $token)->first();
            $type = 'lab_report';
        }

        // Invalid token — show generic error (prevent enumeration)
        if (! $report) {
            return view('verification.invalid');
        }

        // Set verified_at only on first verification
        if (is_null($report->verified_at)) {
            $report->update(['verified_at' => now()]);
        }

        // Load relationships for display
        if ($type === 'report') {
            $report->load(['patient', 'doctor', 'reportTests.test.category']);
        } else {
            $report->load(['patient', 'results.test']);
        }

        return view('verification.report', compact('report', 'type'));
    }
}
