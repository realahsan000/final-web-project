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
        $this->blockTechnicians();
        $this->ensureReportIsCompleted($labReport);
        
        // Eager load everything needed for the report
        $labReport->load(['patient', 'visit', 'results.test', 'creator', 'generatedBy']);
        
        return view('pdf.lab-report-preview', compact('labReport'));
    }

    /**
     * Generate the PDF and save path to the database
     */
    public function generate(Request $request, LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensureReportIsCompleted($labReport);
        
        $labReport->load(['patient', 'visit', 'results.test', 'creator']);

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

        return redirect()->route('lab-reports.show', $labReport)
            ->with('success', 'PDF Report generated successfully.');
    }

    /**
     * Download the latest generated PDF
     */
    public function download(LabReport $labReport)
    {
        $this->blockTechnicians();
        $this->ensurePdfExists($labReport);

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
        
        // If a PDF is already generated recently, we could serve it directly.
        // Or we can just build it on the fly for printing. Building on the fly 
        // ensures it's always up to date.
        $labReport->load(['patient', 'visit', 'results.test', 'creator']);

        $pdf = Pdf::loadView('pdf.lab-report', ['labReport' => $labReport]);
        $pdf->setPaper('A4', 'portrait');

        // Stream to browser inline rather than forcing download
        return $pdf->stream($labReport->report_number . '.pdf');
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
}
