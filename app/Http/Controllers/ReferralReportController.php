<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorCommission;
use App\Models\Invoice;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class ReferralReportController extends Controller
{
    /**
     * Display the Referral Report Overview.
     */
    public function index(Request $request): View
    {
        $doctors = Doctor::orderBy('doctor_name')->get();

        // Base query for aggregations
        $query = DoctorCommission::with(['doctor'])
            ->select('doctor_id',
                DB::raw('count(distinct patient_id) as total_patients'),
                DB::raw('sum(invoice_amount) as total_revenue'),
                DB::raw('sum(commission_amount) as total_commission'),
                DB::raw('sum(case when status = "paid" then commission_amount else 0 end) as paid_commission'),
                DB::raw('sum(case when status = "pending" then commission_amount else 0 end) as pending_commission')
            )
            ->groupBy('doctor_id');

        $this->applyFilters($query, $request);

        $referrals = $query->paginate(15)->withQueryString();

        // ─── Summary Stats ─────────────────────────────────
        $summaryQuery = DoctorCommission::query();
        $this->applyFilters($summaryQuery, $request);

        $totalDoctorsActive     = Doctor::where('status', 'active')->count();
        $totalReferralsThisMonth = DoctorCommission::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->distinct('patient_id')
                                    ->count('patient_id');
        
        $totalRevenue       = (clone $summaryQuery)->sum('invoice_amount');
        $totalLiability     = (clone $summaryQuery)->sum('commission_amount');

        return view('referral-reports.index', compact(
            'referrals',
            'doctors',
            'totalDoctorsActive',
            'totalReferralsThisMonth',
            'totalRevenue',
            'totalLiability'
        ));
    }

    /**
     * Display Detailed Referral View for a specific doctor.
     */
    public function show(Doctor $doctor, Request $request): View
    {
        $query = DoctorCommission::with(['patient', 'invoice'])
            ->where('doctor_id', $doctor->id);

        $this->applyDetailFilters($query, $request);

        $commissions = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        // Summary for this specific doctor (matching current filters)
        $summaryQuery = DoctorCommission::where('doctor_id', $doctor->id);
        $this->applyDetailFilters($summaryQuery, $request);
        
        $totalReferred = (clone $summaryQuery)->distinct('patient_id')->count('patient_id');
        $totalRevenue  = (clone $summaryQuery)->sum('invoice_amount');
        $totalComm     = (clone $summaryQuery)->sum('commission_amount');
        $totalPaid     = (clone $summaryQuery)->where('status', 'paid')->sum('commission_amount');
        $totalPending  = (clone $summaryQuery)->where('status', 'pending')->sum('commission_amount');

        return view('referral-reports.show', compact(
            'doctor',
            'commissions',
            'totalReferred',
            'totalRevenue',
            'totalComm',
            'totalPaid',
            'totalPending'
        ));
    }

    /**
     * Export the referral report to PDF.
     */
    public function exportPdf(Request $request)
    {
        // If doctor_id is present in request, we export details for that doctor.
        // Otherwise, we export the overview report.
        if ($request->filled('doctor_id')) {
            $doctor = Doctor::findOrFail($request->doctor_id);
            $query = DoctorCommission::with(['patient', 'invoice'])
                        ->where('doctor_id', $doctor->id);
            
            $this->applyDetailFilters($query, $request);
            $commissions = $query->orderByDesc('created_at')->get();
            
            $summaryQuery = DoctorCommission::where('doctor_id', $doctor->id);
            $this->applyDetailFilters($summaryQuery, $request);
            
            $summary = [
                'type'          => 'detail',
                'doctor_name'   => $doctor->doctor_name,
                'total_referred'=> (clone $summaryQuery)->distinct('patient_id')->count('patient_id'),
                'total_revenue' => (clone $summaryQuery)->sum('invoice_amount'),
                'total_comm'    => (clone $summaryQuery)->sum('commission_amount'),
                'total_paid'    => (clone $summaryQuery)->where('status', 'paid')->sum('commission_amount'),
                'total_pending' => (clone $summaryQuery)->where('status', 'pending')->sum('commission_amount'),
            ];

            $pdf = Pdf::loadView('referral-reports.pdf', compact('commissions', 'summary', 'doctor', 'request'));
            return $pdf->download('referral_report_dr_'.$doctor->id.'.pdf');
            
        } else {
            // Overview export
            $query = DoctorCommission::with(['doctor'])
                ->select('doctor_id',
                    DB::raw('count(distinct patient_id) as total_patients'),
                    DB::raw('sum(invoice_amount) as total_revenue'),
                    DB::raw('sum(commission_amount) as total_commission'),
                    DB::raw('sum(case when status = "paid" then commission_amount else 0 end) as paid_commission'),
                    DB::raw('sum(case when status = "pending" then commission_amount else 0 end) as pending_commission')
                )
                ->groupBy('doctor_id');

            $this->applyFilters($query, $request);
            $referrals = $query->get();

            $summaryQuery = DoctorCommission::query();
            $this->applyFilters($summaryQuery, $request);
            
            $summary = [
                'type'          => 'overview',
                'total_revenue' => (clone $summaryQuery)->sum('invoice_amount'),
                'total_comm'    => (clone $summaryQuery)->sum('commission_amount'),
            ];

            $pdf = Pdf::loadView('referral-reports.pdf', compact('referrals', 'summary', 'request'));
            return $pdf->download('referral_report_overview.pdf');
        }
    }

    /**
     * Helper to apply common filters for overview.
     */
    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('date_from')) {
            $query->whereDate('doctor_commissions.created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('doctor_commissions.created_at', '<=', $request->input('date_to'));
        }
        if ($request->filled('status') && in_array(strtolower($request->input('status')), ['pending', 'paid'])) {
            $query->where('doctor_commissions.status', strtolower($request->input('status')));
        }
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mr_number', 'like', "%{$search}%");
            });
        }
    }

    /**
     * Helper to apply detail filters.
     */
    protected function applyDetailFilters($query, Request $request)
    {
        $this->applyFilters($query, $request);
    }
}
