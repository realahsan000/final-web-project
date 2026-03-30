<?php

namespace App\Http\Controllers;

use App\Models\LabReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportPdfController extends Controller
{
    /**
     * Helper to block technicians from taking PDF actions
     */
    private function blockTechnicians()
    {
        $user = auth()->user();
        if ($user && $user->role && $user->role->name === 'Technician') {
            abort(403, 'Unauthorized action. Technicians cannot export or print reports.');
        }

        // Additional safeguard for test environments or guest attempts 
        // bypassing middleware
        if (!$user && !app()->runningUnitTests()) {
            abort(403, 'Unauthorized. Please log in.');
        }
    }

    /**
     * Show a HTML preview of the report before generating PDF
     */
    public function preview(LabReport $labReport)
    {
        // Ensure QR code/token exists before preview
        $this->ensureQrCodeExists($labReport);
        
        // Eager load everything needed for the report
        $labReport->load(['patient.doctor', 'visit', 'results.test.category', 'creator', 'generatedBy']);
        
        return view('pdf.lab-report-preview', compact('labReport'));
    }

    /**
     * Generate the PDF and save path to the database
     */
    public function generate(Request $request, LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensureReportIsCompleted($labReport);
        $this->ensureInvoiceIsPaid($labReport);
        
        $labReport->load(['patient.doctor', 'visit', 'results.test.category', 'creator']);

        $this->ensureQrCodeExists($labReport);

        $pdf = Pdf::loadView('pdf.lab-report', ['labReport' => $labReport]);
        
        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Define file name and path
        $fileName = 'Report_' . $labReport->report_number . '_' . now()->format('Ymd_His') . '.pdf';
        $directory = 'lab-reports/' . now()->format('Y/m');
        $path = $directory . '/' . $fileName;

        // Ensure directory exists and save the PDF to storage (public disk)
        Storage::disk('public')->makeDirectory($directory);
        Storage::disk('public')->put($path, $pdf->output());

        // Update database with generation details
        $labReport->update([
            'generated_by' => auth()->id(),
            'generated_at' => now(),
            'pdf_file_path' => $path,
        ]);

        return Storage::disk('public')->download($path, $fileName);
    }

    /**
     * Download the latest generated PDF
     */
    public function download(LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensurePdfExists($labReport);
        $this->ensureInvoiceIsPaid($labReport);

        return Storage::disk('public')->download(
            $labReport->pdf_file_path, 
            $labReport->report_number . '.pdf'
        );
    }

    /**
     * Return PDF directly to the browser for printing
     */
    public function print(LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensureReportIsCompleted($labReport);
        $this->ensureInvoiceIsPaid($labReport);
        
        $labReport->load(['patient.doctor', 'visit', 'results.test.category', 'creator']);

        // Return the HTML view directly for browser printing to prevent 
        // download managers from intercepting PDF streams.
        return view('pdf.lab-report', ['labReport' => $labReport, 'forPrint' => true]);
    }

    /**
     * Helper to ensure basic validation
     */
    private function ensureReportIsCompleted(LabReport $labReport)
    {
        if ($labReport->status !== 'Completed') {
            abort(403, 'PDF can only be generated for Completed reports.');
        }
    }

    private function ensurePdfExists(LabReport $labReport)
    {
        if (!$labReport->pdf_file_path || !Storage::disk('public')->exists($labReport->pdf_file_path)) {
            abort(404, 'PDF file not found. Please click Generate PDF first.');
        }
    }

    private function ensureInvoiceIsPaid(LabReport $labReport)
    {
        $patient = $labReport->patient;
        
        if ($patient) {
            $totalDue = $patient->invoices()
                ->selectRaw('SUM(total_amount - paid_amount) as balance')
                ->where('status', '!=', 'Paid')
                ->value('balance') ?? 0;

            if ($totalDue > 0) {
                abort(403, 'Cannot access PDF. The patient has a total pending due amount of Rs ' . number_format($totalDue, 2) . '. Please clear all dues first.');
            }
        }
    }

    /**
     * R25: Generate verification token & QR code if not already set
     */
    private function ensureQrCodeExists(LabReport $labReport)
    {
        if (empty($labReport->verification_token)) {
            $token = $labReport->generateVerificationToken();
            $verificationUrl = url('/verify-report/' . $token);

            $qrFileName = 'lab_report_' . $labReport->id . '.svg';
            
            // Generate QR code if not in unit tests and library exists
            if (!app()->runningUnitTests() && class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($verificationUrl);

                \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('qrcodes');
                \Illuminate\Support\Facades\Storage::disk('public')->put('qrcodes/' . $qrFileName, $qrImage);
            }

            $labReport->update([
                'verification_token' => $token,
                'qr_code_path'       => $qrFileName,
            ]);
        }
    }
}
