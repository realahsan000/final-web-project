<?php

namespace App\Http\Controllers;

use App\Events\ReportCompleted;
use App\Http\Requests\SaveReportResultsRequest;
use App\Http\Requests\StoreLabReportRequest;
use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\ReportResult;
use App\Models\Test;
use App\Services\LabReportNumberGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LabReportController extends Controller
{
    public function __construct(
        private readonly LabReportNumberGenerator $numberGenerator,
    ) {}

    // ─── List ──────────────────────────────────────────────

    /**
     * Display a paginated list of lab reports with search & filter.
     */
    public function index(Request $request): View
    {
        $reports = LabReport::with(['patient', 'visit', 'creator'])
            ->withCount('results')
            ->search($request->input('search'))
            ->when($request->input('status'), function ($q, $status) {
                $q->where('status', $status);
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        // Counts for tab badges
        $pendingCount   = LabReport::where('status', LabReport::STATUS_PENDING)->count();
        $completedCount = LabReport::where('status', LabReport::STATUS_COMPLETED)->count();
        $totalCount     = $pendingCount + $completedCount;

        return view('lab-reports.index', compact('reports', 'pendingCount', 'completedCount', 'totalCount'));
    }

    // ─── Create ────────────────────────────────────────────

    /**
     * Show the form for creating a new lab report.
     */
    public function create(Request $request): View
    {
        $patients = Patient::orderBy('name')->get();
        $tests    = Test::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        // Pre-select patient if passed via query string (from R5 search)
        $selectedPatientId = $request->input('patient_id');

        // Pre-load visits if patient is pre-selected
        $visits = [];
        if ($selectedPatientId) {
            $visits = PatientVisit::where('patient_id', $selectedPatientId)
                ->orderByDesc('visit_date')
                ->get();
        }

        return view('lab-reports.create', compact('patients', 'tests', 'selectedPatientId', 'visits'));
    }

    /**
     * Store a newly created lab report with its initial result rows.
     */
    public function store(StoreLabReportRequest $request): RedirectResponse
    {
        $labReport = DB::transaction(function () use ($request) {
            // Generate unique report number
            $reportNumber = $this->numberGenerator->generate();

            // Create the lab report
            $labReport = LabReport::create([
                'patient_id'    => $request->patient_id,
                'visit_id'      => $request->visit_id,
                'report_number' => $reportNumber,
                'report_date'   => $request->report_date,
                'status'        => LabReport::STATUS_PENDING,
                'created_by'    => auth()->id(),
            ]);

            $patient = Patient::find($request->patient_id);

            // Create result rows — use pre-defined components if available
            foreach ($request->input('test_ids', []) as $testId) {
                $test = Test::with('components')->find($testId);
                if (! $test) continue;

                if ($test->components->isNotEmpty()) {
                    foreach ($test->components as $component) {
                        $range = $component->getRangeForPatient($patient);
                        $rangeStr = $range['type'] !== 'Default' 
                            ? "{$range['min']} - {$range['max']}" 
                            : $component->normal_range;

                        ReportResult::create([
                            'lab_report_id'       => $labReport->id,
                            'test_id'             => $testId,
                            'test_component_name' => $component->component_name,
                            'unit'                => $component->unit,
                            'normal_range'        => $rangeStr,
                            'normal_range_min'    => $range['min'],
                            'normal_range_max'    => $range['max'],
                        ]);
                    }
                } else {
                    // Fallback for tests with no components configured
                    ReportResult::create([
                        'lab_report_id'       => $labReport->id,
                        'test_id'             => $testId,
                        'test_component_name' => $test->name,
                        'unit'                => $test->unit,
                    ]);
                }
            }

            return $labReport;
        });

        return redirect()
            ->route('lab-reports.results.enter', $labReport)
            ->with('success', "Lab report {$labReport->report_number} created. Enter results below.");
    }

    // ─── Show ──────────────────────────────────────────────

    /**
     * Display the specified lab report with all results.
     */
    public function show(LabReport $labReport): View
    {
        $labReport->load([
            'patient',
            'visit',
            'creator',
            'results.test.category',
        ]);

        return view('lab-reports.show', compact('labReport'));
    }

    // ─── Result Entry ──────────────────────────────────────

    /**
     * Show the dynamic result entry form.
     */
    public function enterResults(LabReport $labReport): View
    {
        // Only Admin can edit completed reports
        $user = auth()->user();
        if ($labReport->isCompleted() && ! $user->isAdmin()) {
            abort(403, 'This report has been completed and cannot be edited.');
        }

        $labReport->load([
            'patient',
            'visit',
            'results.test.category',
        ]);

        return view('lab-reports.enter-results', compact('labReport'));
    }

    /**
     * Save the entered results (component-level).
     */
    public function saveResults(SaveReportResultsRequest $request, LabReport $labReport): RedirectResponse
    {
        // Only Admin can edit completed reports
        $user = auth()->user();
        if ($labReport->isCompleted() && ! $user->isAdmin()) {
            abort(403, 'This report has been completed and cannot be edited.');
        }

        DB::transaction(function () use ($request, $labReport) {
            $patient = $labReport->patient;

            // Delete existing results and replace with new ones
            $labReport->results()->delete();

            foreach ($request->input('results') as $row) {
                $min = $row['normal_range_min'] ?? null;
                $max = $row['normal_range_max'] ?? null;
                $rangeStr = $row['normal_range'] ?? null;

                $component = \App\Models\TestComponent::where('test_id', $row['test_id'])
                    ->where('component_name', $row['test_component_name'])
                    ->first();

                if ($component) {
                    $range = $component->getRangeForPatient($patient);
                    $min = $range['min'];
                    $max = $range['max'];
                    $rangeStr = $range['type'] !== 'Default' 
                                  ? "{$range['min']} - {$range['max']}" 
                                  : $component->normal_range;
                }

                ReportResult::create([
                    'lab_report_id'       => $labReport->id,
                    'test_id'             => $row['test_id'],
                    'test_component_name' => $row['test_component_name'],
                    'result_value'        => $row['result_value'],
                    'unit'                => $row['unit'] ?? null,
                    'normal_range'        => $rangeStr,
                    'normal_range_min'    => $min,
                    'normal_range_max'    => $max,
                ]);
            }
        });

        return redirect()
            ->route('lab-reports.show', $labReport)
            ->with('success', 'Results saved successfully.');
    }

    // ─── Mark Completed ────────────────────────────────────

    /**
     * Mark the lab report as completed.
     */
    public function markCompleted(LabReport $labReport): RedirectResponse
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isTechnician()) {
            abort(403, 'Unauthorized action.');
        }

        if ($labReport->isCompleted()) {
            return redirect()
                ->route('lab-reports.show', $labReport)
                ->with('info', 'This report is already completed.');
        }

        // Check that all result rows have values
        $emptyResults = $labReport->results()->whereNull('result_value')->count();
        if ($emptyResults > 0) {
            return redirect()
                ->route('lab-reports.results.enter', $labReport)
                ->with('error', "Cannot complete: {$emptyResults} result(s) still have no value entered.");
        }

        // R25: Generate QR verification token and code
        $token = $labReport->generateVerificationToken();
        $verificationUrl = url('/verify-report/' . $token);

        // Generate QR code image (SVG — no imagick required)
        $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($verificationUrl);

        // Save QR image to public storage
        $qrFileName = 'lab_report_' . $labReport->id . '.svg';
        \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('qrcodes');
        \Illuminate\Support\Facades\Storage::disk('public')->put('qrcodes/' . $qrFileName, $qrImage);

        $labReport->update([
            'status'             => LabReport::STATUS_COMPLETED,
            'verification_token' => $token,
            'qr_code_path'       => $qrFileName,
        ]);

        // R22: Dispatch SMS notification event
        $labReport->load('patient');
        if ($labReport->patient) {
            ReportCompleted::dispatch(
                $labReport->patient->name,
                $labReport->patient->phone,
                $labReport->report_number,
                $labReport->patient->id,
            );
        }

        return redirect()
            ->route('lab-reports.show', $labReport)
            ->with('success', 'Report marked as completed.');
    }

    // ─── AJAX Endpoints ────────────────────────────────────

    /**
     * API: Get visits for a patient (used by create form AJAX).
     */
    public function visitsByPatient(Patient $patient): JsonResponse
    {
        $visits = $patient->visits()
            ->orderByDesc('visit_date')
            ->get()
            ->map(fn ($visit) => [
                'id'         => $visit->id,
                'visit_date' => $visit->visit_date->format('Y-m-d'),
                'notes'      => $visit->notes,
            ]);

        return response()->json(['visits' => $visits]);
    }

    /**
     * API: Get all test components for a given test.
     * Used by the dynamic Result Entry frontend to construct rows.
     */
    public function testComponents(Test $test): JsonResponse
    {
        // Add the test's components, ordered
        $test->load(['components' => function ($query) {
            $query->orderBy('sort_order');
        }]);

        return response()->json($test);
    }
}
