<?php

namespace App\Http\Controllers;

use App\Events\ReportCompleted;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportResultsRequest;
use App\Models\Package;
use App\Models\Patient;
use App\Models\Report;
use App\Models\Test;
use App\Models\User;
use App\Services\ClinicalRangeService;
use App\Services\ReportNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly ClinicalRangeService $rangeService,
        private readonly ReportNumberGenerator $numberGenerator,
    ) {}

    /**
     * Display a paginated list of reports with eager-loaded relationships.
     */
    public function index(Request $request): View
    {
        $period = $request->input('period', 'today');

        $reports = Report::with(['patient', 'creator', 'doctor'])
            ->withCount('reportTests')
            ->search($request->input('search'))
            ->when(empty($request->input('search')), function ($q) use ($period) {
                if ($period === 'today') {
                    $q->whereDate('created_at', now()->toDateString());
                } elseif ($period === 'weekly') {
                    $q->where('created_at', '>=', now()->subDays(7));
                } elseif ($period === 'monthly') {
                    $q->where('created_at', '>=', now()->subDays(30));
                }
            })
            ->when($request->input('status'), function ($q, $status) {
                $q->where('status', $status);
            })
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('reports.index', compact('reports', 'period'));
    }

    /**
     * Show the form for creating a new report.
     */
    public function create(Request $request): View
    {
        $patients = Patient::orderBy('name')->get();
        $tests    = Test::where('is_active', true)->with('category')->orderBy('name')->get();
        $packages = Package::where('is_active', true)->with('tests')->orderBy('name')->get();
        $doctors  = User::whereHas('role', fn ($q) => $q->where('name', '!=', 'Receptionist'))
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Pre-select patient if passed via query string
        $selectedPatientId = $request->input('patient_id');

        return view('reports.create', compact('patients', 'tests', 'packages', 'doctors', 'selectedPatientId'));
    }

    /**
     * Store a newly created report with its tests in a database transaction.
     */
    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = DB::transaction(function () use ($request) {
            // Generate unique report number
            $reportNumber = $this->numberGenerator->generate();

            // Create the report
            $report = Report::create([
                'patient_id'    => $request->patient_id,
                'doctor_id'     => $request->doctor_id,
                'package_id'    => $request->package_id,
                'report_number' => $reportNumber,
                'report_date'   => $request->report_date,
                'created_by'    => auth()->id(),
            ]);

            // Set status explicitly (not mass-assignable)
            $report->status = Report::STATUS_PENDING;
            $report->save();

            // Collect test IDs (from individual selection + package)
            $testIds = collect($request->input('test_ids', []));

            if ($request->filled('package_id')) {
                $package = Package::with('tests')->find($request->package_id);
                if ($package) {
                    $packageTestIds = $package->tests->pluck('id');
                    $testIds = $testIds->merge($packageTestIds);
                }
            }

            // Deduplicate and load patient info for range snapshot
            $testIds  = $testIds->unique()->values();
            $patient  = Patient::findOrFail($request->patient_id);
            $gender   = strtolower($patient->gender);
            $age      = $patient->age;

            foreach ($testIds as $testId) {
                $test = Test::with('normalRanges')->find($testId);
                if (! $test) {
                    continue;
                }

                // Snapshot the normal range for this patient's gender/age
                $normalRange = $this->rangeService->getNormalRange($test, $gender, $age);

                $report->reportTests()->create([
                    'test_id'        => $testId,
                    'price_snapshot' => $test->price, // Snapshot actual price from test model
                    'normal_min'     => $normalRange?->min_value,
                    'normal_max'     => $normalRange?->max_value,
                    'unit_snapshot'  => $test->unit,
                ]);
            }

            return $report;
        });

        return redirect()
            ->route('reports.results.enter', $report)
            ->with('success', "Report {$report->report_number} created. Enter results below.");
    }

    /**
     * Display the specified report with test results and visual flags.
     */
    public function show(Report $report): View
    {
        $report->load([
            'patient',
            'doctor',
            'creator',
            'reportTests.test.category',
        ]);

        return view('reports.show', compact('report'));
    }

    /**
     * Show the result entry form for a report.
     */
    public function enterResults(Report $report): View
    {
        // Block non-Admin from editing completed reports
        if (! $report->isEditableBy(auth()->user())) {
            abort(403, 'This report cannot be edited.');
        }

        $report->load([
            'patient',
            'reportTests.test.category',
            'reportTests.test.normalRanges',
        ]);

        return view('reports.enter-results', compact('report'));
    }

    /**
     * Save the entered results with automatic clinical range evaluation.
     */
    public function saveResults(UpdateReportResultsRequest $request, Report $report): RedirectResponse
    {
        // Block non-Admin from editing completed reports
        if (! $report->isEditableBy(auth()->user())) {
            abort(403, 'This report cannot be edited.');
        }

        DB::transaction(function () use ($request, $report) {
            $this->rangeService->processResults($report, $request->input('results'));
        });

        // Auto-complete if all tests have results
        $report->refresh();
        $pendingTests = $report->reportTests()->whereNull('result_value')->count();

        if ($pendingTests === 0) {
            // Inline the mark-completed logic to skip intermediate page
            $report->status = Report::STATUS_COMPLETED;

            $token = $report->generateVerificationToken();
            $verificationUrl = url('/verify-report/' . $token);

            $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(300)
                ->errorCorrection('H')
                ->generate($verificationUrl);

            $qrFileName = 'report_' . $report->id . '.svg';
            \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('qrcodes');
            \Illuminate\Support\Facades\Storage::disk('public')->put('qrcodes/' . $qrFileName, $qrImage);

            $report->verification_token = $token;
            $report->qr_code_path = $qrFileName;
            $report->save();

            // Dispatch SMS notification
            $report->load('patient');
            if ($report->patient) {
                ReportCompleted::dispatch(
                    $report->patient->name,
                    $report->patient->phone,
                    $report->report_number,
                    $report->patient->id,
                );
            }

            return redirect()
                ->route('reports.show', $report)
                ->with('success', 'Results saved and report marked as completed.');
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Results saved successfully.');
    }

    /**
     * Mark the report as completed.
     */
    public function markCompleted(Report $report): RedirectResponse
    {
        $user = auth()->user();

        if (! $user->isAdmin() && ! $user->isTechnician()) {
            abort(403, 'Unauthorized action.');
        }

        // Prevent re-completion
        if ($report->isCompleted()) {
            return redirect()
                ->route('reports.show', $report)
                ->with('info', 'This report is already completed.');
        }

        // Check that all tests have results before completing
        $pendingTests = $report->reportTests()->whereNull('result_value')->count();
        if ($pendingTests > 0) {
            return redirect()
                ->route('reports.results.enter', $report)
                ->with('error', "Cannot complete: {$pendingTests} test(s) still have no result entered.");
        }

        $report->status = Report::STATUS_COMPLETED;

        // R25: Generate QR verification token and code
        $token = $report->generateVerificationToken();
        $verificationUrl = url('/verify-report/' . $token);

        // Generate QR code image (SVG — no imagick required)
        $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($verificationUrl);

        // Save QR image to public storage
        $qrFileName = 'report_' . $report->id . '.svg';
        \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('qrcodes');
        \Illuminate\Support\Facades\Storage::disk('public')->put('qrcodes/' . $qrFileName, $qrImage);

        $report->verification_token = $token;
        $report->qr_code_path = $qrFileName;
        $report->save();

        // R22: Dispatch SMS notification event
        $report->load('patient');
        if ($report->patient) {
            ReportCompleted::dispatch(
                $report->patient->name,
                $report->patient->phone,
                $report->report_number,
                $report->patient->id,
            );
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Report marked as completed.');
    }

    /**
     * API endpoint to get tests for a given package (AJAX).
     */
    public function packageTests(Package $package): \Illuminate\Http\JsonResponse
    {
        $package->load('tests.category');

        return response()->json([
            'tests' => $package->tests->map(fn ($test) => [
                'id'       => $test->id,
                'name'     => $test->name,
                'category' => $test->category->name,
            ]),
        ]);
    }
}
