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
                'last_visit_date' => DB::table('patient_visits')
                    ->selectRaw('MAX(visit_date)')
                    ->whereColumn('patient_visits.patient_id', 'patients.id')
                    ->limit(1),
            ])
            ->smartSearch($term)
            ->orderByDesc('last_visit_date')
            ->orderByDesc('patients.created_at');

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
}
