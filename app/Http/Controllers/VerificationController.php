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
            return view('verification.report', compact('report', 'type'));
        } else {
            // It's a lab_report. Check for unpaid invoices first (Security)
            $report->load(['patient', 'results.test.category', 'visit', 'creator']);
            $patient = $report->patient;
            
            if ($patient) {
                $totalDue = $patient->invoices()
                    ->selectRaw('SUM(total_amount - paid_amount) as balance')
                    ->where('status', '!=', 'Paid')
                    ->value('balance') ?? 0;

                if ($totalDue > 0) {
                    abort(403, 'This report cannot be viewed online because there is an outstanding balance of Rs ' . number_format($totalDue, 2) . ' on this account. Please clear your dues at the laboratory to access your reports.');
                }
            }

            // Return the PDF view directly for browser rendering
            return view('pdf.lab-report', ['labReport' => $report, 'forPrint' => false]);
        }
    }
}
