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

        // Define file name using patient name + MR number
        $patientName = preg_replace('/[^A-Za-z0-9\-_ ]/', '', $labReport->patient->name ?? 'Unknown');
        $patientName = str_replace(' ', '_', trim($patientName));
        $mrNumber = $labReport->patient->mr_number ?? $labReport->specimen_id ?? $labReport->report_number;
        $fileName = $patientName . '_MR_' . $mrNumber . '.pdf';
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

        return response()->file(Storage::disk('public')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"'
        ]);
    }

    /**
     * Download the latest generated PDF
     */
    public function download(LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensurePdfExists($labReport);
        $this->ensureInvoiceIsPaid($labReport);

        // Use patient name + MR number for download filename
        $labReport->load('patient');
        $patientName = preg_replace('/[^A-Za-z0-9\-_ ]/', '', $labReport->patient->name ?? 'Unknown');
        $patientName = str_replace(' ', '_', trim($patientName));
        $mrNumber = $labReport->patient->mr_number ?? $labReport->specimen_id ?? $labReport->report_number;
        $downloadName = $patientName . '_MR_' . $mrNumber . '.pdf';

        return response()->file(Storage::disk('public')->path($labReport->pdf_file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $downloadName . '"'
        ]);
    }

    /**
     * Return PDF directly to the browser for printing
     */
    public function print(Request $request, LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensureReportIsCompleted($labReport);
        $this->ensureInvoiceIsPaid($labReport);
        
        $labReport->load(['patient.doctor', 'visit', 'results.test.category', 'creator']);

        $withoutHeading = $request->has('without_heading') && $request->without_heading == 1;

        // Return the HTML view directly for browser printing to prevent 
        // download managers from intercepting PDF streams.
        return view('pdf.lab-report', [
            'labReport' => $labReport, 
            'forPrint' => true,
            'withoutHeading' => $withoutHeading
        ]);
    }

    /**
     * Helper to ensure basic validation
     */
    private function ensureReportIsCompleted(LabReport $labReport)
    {
        // Allow generating PDFs for pending/incomplete reports
        // if ($labReport->status !== 'Completed') {
        //     abort(403, 'PDF can only be generated for Completed reports.');
        // }
    }

    private function ensurePdfExists(LabReport $labReport)
    {
        if (!$labReport->pdf_file_path || !Storage::disk('public')->exists($labReport->pdf_file_path)) {
            abort(404, 'PDF file not found. Please click Generate PDF first.');
        }
    }

    private function ensureInvoiceIsPaid(LabReport $labReport)
    {
        // Access is no longer restricted based on pending invoices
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
