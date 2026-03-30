<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorCommission;
use App\Services\CommissionService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorCommissionController extends Controller
{
    protected CommissionService $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    /**
     * Display commission report with filters and summary stats.
     */
    public function index(Request $request): View
    {
        $doctors = Doctor::orderBy('doctor_name')->get();

        // Build query with filters
        $query = DoctorCommission::with(['doctor', 'patient', 'invoice']);

        // Filter by doctor
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->input('doctor_id'));
        }

        // Filter by status
        if ($request->filled('status') && in_array($request->input('status'), ['pending', 'paid'])) {
            $query->where('status', $request->input('status'));
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $commissions = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        // ─── Summary Stats ─────────────────────────────────
        $totalDoctors = Doctor::count();

        // Build the same filter scope for summary calculations
        $summaryQuery = DoctorCommission::query();
        if ($request->filled('doctor_id')) {
            $summaryQuery->where('doctor_id', $request->input('doctor_id'));
        }
        if ($request->filled('date_from')) {
            $summaryQuery->whereDate('created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $summaryQuery->whereDate('created_at', '<=', $request->input('date_to'));
        }
        if ($request->filled('status') && in_array($request->input('status'), ['pending', 'paid'])) {
            $summaryQuery->where('status', $request->input('status'));
        }

        $totalInvoiceAmount = (clone $summaryQuery)->sum('invoice_amount');
        $totalCommission    = (clone $summaryQuery)->sum('commission_amount');
        $paidCommission     = (clone $summaryQuery)->where('status', 'paid')->sum('commission_amount');
        $pendingCommission  = (clone $summaryQuery)->where('status', 'pending')->sum('commission_amount');
        $totalReferred      = (clone $summaryQuery)->distinct('patient_id')->count('patient_id');

        // This month stats (always unfiltered by date for the card)
        $thisMonthCommission = DoctorCommission::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('commission_amount');

        $pendingPayments = DoctorCommission::where('status', 'pending')->sum('commission_amount');

        return view('commissions.index', compact(
            'commissions',
            'doctors',
            'totalDoctors',
            'totalInvoiceAmount',
            'totalCommission',
            'paidCommission',
            'pendingCommission',
            'totalReferred',
            'thisMonthCommission',
            'pendingPayments'
        ));
    }

    /**
     * Mark a commission record as paid.
     */
    public function markAsPaid(DoctorCommission $commission): RedirectResponse
    {
        try {
            $this->commissionService->markAsPaid($commission);
            return redirect()->back()->with('success', 'Commission marked as paid successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display detailed commission report for a specific doctor.
     */
    public function doctorDetail(Doctor $doctor, Request $request)
    {
        $query = DoctorCommission::where('doctor_id', $doctor->id)
            ->with(['patient', 'invoice']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->latest()->paginate(20);

        $summary = [
            'total_patients' => $query->count(),
            'total_invoice_amount' => $query->sum('invoice_amount'),
            'total_commission' => $query->sum('commission_amount'),
            'paid_commission' => (clone $query)->where('status', 'paid')->sum('commission_amount'),
            'pending_commission' => (clone $query)->where('status', 'pending')->sum('commission_amount'),
        ];

        return view('commissions.doctor-detail', compact('doctor', 'commissions', 'summary'));
    }

    /**
     * Generate a printable receipt for the doctor.
     */
    public function printReceipt(Doctor $doctor, Request $request)
    {
        $query = DoctorCommission::where('doctor_id', $doctor->id)
            ->with(['patient', 'invoice']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $commissions = $query->get();
        $summary = [
            'total_invoice_amount' => $commissions->sum('invoice_amount'),
            'total_commission' => $commissions->sum('commission_amount'),
            'date_range' => ($request->date_from ? $request->date_from : 'Start') . ' to ' . ($request->date_to ? $request->date_to : 'Now'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.commission-receipt', compact('doctor', 'commissions', 'summary'));
        return $pdf->stream("Commission-Receipt-{$doctor->doctor_name}.pdf");
    }
}
