<?php

namespace App\Http\Controllers;

use App\Events\ReportCompleted;
use App\Http\Requests\SaveReportResultsRequest;
use App\Http\Requests\StoreLabReportRequest;
use App\Models\Invoice;
use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\ReportResult;
use App\Models\Test;
use App\Services\BillingService;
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
        $queryBase = LabReport::search($request->input('search'))
            ->when(empty($request->input('search')), function ($q) {
                // By default show only today's reports unless searching
                $q->whereDate('created_at', now()->toDateString());
            });

        $reports = (clone $queryBase)
            ->with(['patient', 'visit', 'creator'])
            ->withCount('results')
            ->when($request->input('status'), function ($q, $status) {
                $q->where('status', $status);
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        // Counts for tab badges based on current filter
        $pendingCount   = (clone $queryBase)->where('status', LabReport::STATUS_PENDING)->count();
        $completedCount = (clone $queryBase)->where('status', LabReport::STATUS_COMPLETED)->count();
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
                'location'      => $request->location ?? 'Lahore', // Default location
                'account_number'=> $request->account_number,
                'clinical_info' => $request->clinical_info ?? "No abnormal findings noted. Please correlate clinically.", // Default template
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
                            'methodology'         => $component->methodology,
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

    // ─── Edit / Update ───

    public function edit(LabReport $labReport): View
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $labReport->load([
            'patient',
            'visit',
            'results',
        ]);

        $patients = Patient::orderBy('name')->get();
        $tests    = Test::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();
            
        $selectedPatientId = $labReport->patient_id;
        $visits = PatientVisit::where('patient_id', $selectedPatientId)
            ->orderByDesc('visit_date')
            ->get();
            
        $invoice = Invoice::where('lab_report_id', $labReport->id)->first();
        
        $doctors = \App\Models\Doctor::active()->orderBy('doctor_name')->get();

        return view('patients.create', compact('patients', 'tests', 'selectedPatientId', 'visits', 'labReport', 'invoice', 'doctors'));
    }

    public function update(Request $request, LabReport $labReport, BillingService $billingService): RedirectResponse
    {
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'nullable|string|max:20',
            'gender'      => 'required|in:Male,Female,Other',
            'test_ids'    => 'required|array|min:1',
            'test_ids.*'  => 'exists:tests,id',
        ]);

        return DB::transaction(function () use ($request, $labReport, $billingService) {
            $patient = $labReport->patient;
            
            $patient->update([
                'name'              => $request->name,
                'age'               => $request->age,
                'gender'            => $request->gender,
                'phone'             => $request->phone,
                'address'           => $request->address,
                'referring_doctor'  => $request->referring_doctor ?? '',
                'doctor_id'         => $request->doctor_id,
                'consultant_doctor' => $request->consultant_doctor,
                'email'             => $request->email,
                'blood_group'       => $request->blood_group,
                'cnic'              => $request->cnic,
                'marital_status'    => $request->marital_status,
            ]);

            $testIds = $request->input('test_ids', []);
            
            // Delete old results
            $labReport->results()->delete();
            
            // Re-create results
            $tests = Test::with('components')->whereIn('id', $testIds)->get();
            foreach ($tests as $test) {
                if ($test->components->isNotEmpty()) {
                    foreach ($test->components as $component) {
                        ReportResult::create([
                            'lab_report_id'       => $labReport->id,
                            'test_id'             => $test->id,
                            'test_component_name' => $component->component_name,
                            'unit'                => $component->unit,
                            'normal_range'        => $component->normal_range,
                            'normal_range_min'    => $component->normal_range_min,
                            'normal_range_max'    => $component->normal_range_max,
                        ]);
                    }
                } else {
                    ReportResult::create([
                        'lab_report_id'       => $labReport->id,
                        'test_id'             => $test->id,
                        'test_component_name' => $test->name,
                        'unit'                => $test->unit,
                    ]);
                }
            }

            // Update Invoice
            $invoice = Invoice::where('lab_report_id', $labReport->id)->first();
            if ($invoice) {
                $itemsData = collect($testIds)->map(fn($id) => [
                    'type' => 'test',
                    'id' => $id,
                    'quantity' => 1,
                ])->toArray();
                
                $paidValue = floatval($request->paid_amount ?? 0);

                $billingService->updateInvoice(
                    $invoice,
                    $itemsData,
                    $request->discount_type,
                    $request->discount_value,
                    $paidValue
                );
            }

            // Process Outstanding Previous Dues
            if ($request->filled('outstanding_payment') && floatval($request->outstanding_payment) > 0) {
                $paymentAmount = floatval($request->outstanding_payment);
                
                $unpaidInvoices = \App\Models\Invoice::where('patient_id', $patient->id)
                    ->whereIn('status', ['Unpaid', 'Partial'])
                    ->orderBy('created_at')
                    ->get();

                foreach ($unpaidInvoices as $unpaidInvoice) {
                    if ($paymentAmount <= 0) break;
                    
                    $due = max(0, $unpaidInvoice->total_amount - $unpaidInvoice->paid_amount);
                    if ($due > 0) {
                        $payForThis = min($due, $paymentAmount);
                        $billingService->addPayment($unpaidInvoice, $payForThis, 'Cash', auth()->id(), 'Previous dues settled during report edit');
                        $paymentAmount -= $payForThis;
                    }
                }
            }

            return redirect()->route('lab-reports.show', $labReport->id)
                ->with('success', "Report {$labReport->report_number} updated successfully.");
        });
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
                // Skip rows where result_value is empty (partial entry allowed)
                if (empty($row['result_value']) && $row['result_value'] !== '0') {
                    continue;
                }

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
                    'methodology'         => $component ? $component->methodology : null,
                ]);
            }
        });

        // Auto-complete if all results now have values
        $labReport->refresh();
        $emptyResults = $labReport->results()->whereNull('result_value')->count();

        if ($emptyResults === 0) {
            // Inline the mark-completed logic to skip intermediate page
            $token = $labReport->generateVerificationToken();
            $verificationUrl = url('/verify-report/' . $token);

            $qrFileName = 'lab_report_' . $labReport->id . '.svg';

            if (!app()->runningUnitTests() && class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($verificationUrl);

                \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('qrcodes');
                \Illuminate\Support\Facades\Storage::disk('public')->put('qrcodes/' . $qrFileName, $qrImage);
            }

            $labReport->update([
                'status'             => LabReport::STATUS_COMPLETED,
                'verification_token' => $token,
                'qr_code_path'       => $qrFileName,
                'reported_on'        => now(),
            ]);

            // Dispatch SMS notification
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
                ->with('success', 'Results saved and report marked as completed.');
        }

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
        $qrFileName = 'lab_report_' . $labReport->id . '.svg';
        
        if (!app()->runningUnitTests() && class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
            $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(300)
                ->errorCorrection('H')
                ->generate($verificationUrl);

            // Save QR image to public storage
            \Illuminate\Support\Facades\Storage::disk('public')->makeDirectory('qrcodes');
            \Illuminate\Support\Facades\Storage::disk('public')->put('qrcodes/' . $qrFileName, $qrImage);
        }

        $labReport->update([
            'status'             => LabReport::STATUS_COMPLETED,
            'verification_token' => $token,
            'qr_code_path'       => $qrFileName,
            'reported_on'        => now(),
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
     * API: Live search for lab reports by MR Number or Report Number.
     */
    public function apiSearch(Request $request): JsonResponse
    {
        $query = $request->input('q');
        
        if (empty($query)) {
            return response()->json([]);
        }
        
        $reports = LabReport::with('patient')
            ->where('report_number', 'like', "%{$query}%")
            ->orWhereHas('patient', function ($q) use ($query) {
                $q->where('mr_number', 'like', "%{$query}%")
                  ->orWhere('name', 'like', "%{$query}%");
            })
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($report) {
                return [
                    'id'            => $report->id,
                    'report_number' => $report->report_number,
                    'mr_number'     => $report->patient?->mr_number,
                    'patient_name'  => $report->patient?->name,
                    'date'          => $report->report_date ? $report->report_date->format('Y-m-d') : null,
                ];
            });

        return response()->json($reports);
    }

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

    /**
     * Send selected test results via SMS to the patient.
     */
    public function sendSms(Request $request, LabReport $labReport, \App\Services\SmsService $smsService): RedirectResponse
    {
        $request->validate([
            'component_ids'   => 'nullable|array',
            'component_ids.*' => 'exists:report_results,id',
        ]);

        $labReport->load('patient');
        $patient = $labReport->patient;

        if (!$patient || empty($patient->phone)) {
            return redirect()->back()->with('error', 'Patient does not have a valid phone number.');
        }

        $ids = $request->input('component_ids', []);

        if (!empty($ids)) {
            $results = \App\Models\ReportResult::whereIn('id', $ids)
                ->where('lab_report_id', $labReport->id)
                ->with('test')
                ->get();

            if ($results->isEmpty()) {
                return redirect()->back()->with('error', 'No valid results selected.');
            }

            $messageLines = ["Dear {$patient->name}, your test results:"];
            foreach ($results as $result) {
                $testName = $result->test ? $result->test->name : 'Test';
                $unit = $result->unit ? " {$result->unit}" : "";
                $messageLines[] = "- {$testName} ({$result->test_component_name}): {$result->result_value}{$unit}";
            }
            $messageLines[] = "Regards, Allied Clinical Lab";
            $message = implode("\n", $messageLines);
        } else {
            // General message if no components selected
            $message = "Dear {$patient->name}, your lab report #{$labReport->report_number} is ready. Please collect it from the lab or check online.";
        }

        // Send SMS
        $smsService->send($patient->phone, $message, $patient->id);

        return redirect()->back()->with('success', 'SMS queued for sending.');
    }
}
