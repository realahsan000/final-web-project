<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatientSearchController extends Controller
{
    /**
     * Show the dedicated smart search page.
     */
    public function index(): View
    {
        return view('patients.search');
    }

    /**
     * Perform a patient search (supports both AJAX and standard requests).
     *
     * Performance-optimized:
     * - Uses indexed columns (mr_number, name, phone)
     * - Prefix LIKE for index utilization where possible
     * - Left-anchored search on MR number for exact/prefix match
     * - Subquery for latest visit date (avoids N+1)
     * - Server-side pagination (10 per page)
     */
    public function search(Request $request): View|JsonResponse
    {
        $term = trim($request->input('q', ''));

        $query = Patient::query()
            ->select('patients.*')
            ->addSelect([
                'recent_test_name' => DB::table('report_results')
                    ->join('lab_reports', 'report_results.lab_report_id', '=', 'lab_reports.id')
                    ->join('tests', 'report_results.test_id', '=', 'tests.id')
                    ->select('tests.short_name')
                    ->whereColumn('lab_reports.patient_id', 'patients.id')
                    ->orderByDesc('lab_reports.created_at')
                    ->limit(1),
            ])
            ->smartSearch($term);

        if ($request->filled('date_from')) {
            $query->whereDate('registration_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('registration_date', '<=', $request->input('date_to'));
        }

        $query->orderByDesc('patients.created_at');

        $patients = $query->paginate(10)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html'       => view('patients._search_results', compact('patients', 'term'))->render(),
                'total'      => $patients->total(),
                'pagination' => $patients->hasPages()
                    ? view('patients._search_pagination', compact('patients'))->render()
                    : '',
            ]);
        }

        return view('patients.search', compact('patients', 'term'));
    }

    /**
     * Autocomplete endpoint for the search input dropdown.
     * Returns a lightweight JSON array of matched patients.
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $term = trim($request->input('q', ''));

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $patients = Patient::query()
            ->smartSearch($term)
            ->select('id', 'mr_number', 'name', 'phone', 'age', 'gender', 'blood_group', 'marital_status', 'cnic', 'email', 'address', 'doctor_id', 'referring_doctor', 'consultant_doctor')
            ->addSelect([
                'recent_test_name' => DB::table('report_results')
                    ->join('lab_reports', 'report_results.lab_report_id', '=', 'lab_reports.id')
                    ->join('tests', 'report_results.test_id', '=', 'tests.id')
                    ->select('tests.name')
                    ->whereColumn('lab_reports.patient_id', 'patients.id')
                    ->orderByDesc('lab_reports.created_at')
                    ->limit(1),
                'recent_test_date' => DB::table('lab_reports')
                    ->select('created_at')
                    ->whereColumn('patient_id', 'patients.id')
                    ->orderByDesc('created_at')
                    ->limit(1),
            ])
            ->limit(8)
            ->get()
            ->map(function ($patient) {
                if ($patient->recent_test_date) {
                    $patient->recent_test_date_formatted = \Carbon\Carbon::parse($patient->recent_test_date)->format('d M, Y');
                }
                $patient->append('outstanding_dues');
                return $patient;
            });

        return response()->json($patients);
    }
}
