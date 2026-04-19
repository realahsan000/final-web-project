<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\StorePatientVisitRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Doctor;
use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\ReportResult;
use App\Models\Test;
use App\Services\BillingService;
use App\Services\LabReportNumberGenerator;
use App\Services\MrNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatientController extends Controller
{
    /**
     * Display a paginated list of patients with search.
     */
    public function index(Request $request): View
    {
        $patients = Patient::with('creator')
            ->search($request->input('search'))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('patients', compact('patients'));
    }

    /**
     * Show the patient registration form.
     */
    public function create(): View
    {
        $tests = Test::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        $doctors = Doctor::active()->orderBy('doctor_name')->get();

        $reusePatient = null;
        if (request()->has('reuse_patient_id')) {
            $reusePatient = Patient::find(request()->input('reuse_patient_id'));
        }

        // Pre-generate next specimen ID for display on the form
        $nextSpecimenId = app(\App\Services\SpecimenIdGenerator::class)->generate();

        return view('patients.create', compact('tests', 'doctors', 'reusePatient', 'nextSpecimenId'));
    }

    /**
     * Store a newly registered patient.
     * If tests are selected, also creates a Pending lab report.
     */
    public function store(StorePatientRequest $request, MrNumberGenerator $mrGenerator): RedirectResponse
    {
        $result = DB::transaction(function () use ($request, $mrGenerator) {
            $patient = Patient::create([
                'mr_number'         => $mrGenerator->generate(),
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
                'registration_date' => now()->toDateString(),
                'sample_source'     => $request->sample_source,
                'created_by'        => auth()->id(),
            ]);

            // Automatically create the first visit record
            $visit = PatientVisit::create([
                'patient_id' => $patient->id,
                'visit_date' => now()->toDateString(),
                'notes'      => 'Initial registration visit.',
                'created_by' => auth()->id(),
            ]);

            $labReport = null;

            // If tests were selected, create a Pending lab report
            $testIds = $request->input('test_ids', []);
            if (!empty($testIds)) {
                $reportGenerator = new LabReportNumberGenerator();

                $labReport = LabReport::create([
                    'patient_id'    => $patient->id,
                    'visit_id'      => $visit->id,
                    'report_number' => $reportGenerator->generate(),
                    'report_date'   => now()->toDateString(),
                    'status'        => LabReport::STATUS_PENDING,
                    'created_by'    => auth()->id(),
                ]);

                // Create result rows — use pre-defined components if available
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
                                'sort_order'          => $component->sort_order,
                            ]);
                        }
                    } else {
                        ReportResult::create([
                            'lab_report_id'       => $labReport->id,
                            'test_id'             => $test->id,
                            'test_component_name' => $test->name,
                            'unit'                => $test->unit,
                            'sort_order'          => 0,
                        ]);
                    }
                }
            }

            // If action is save_and_bill or save_and_result, auto-create an invoice from the selected tests
            $invoice = null;
            if (in_array(request()->input('action'), ['save_and_bill', 'save_and_result']) && !empty($testIds)) {
                $billingService = app(BillingService::class);
                $itemsData = collect($testIds)->map(fn($id) => [
                    'type' => 'test',
                    'id' => $id,
                    'quantity' => 1,
                ])->toArray();

                $invoice = $billingService->createInvoice(
                    $patient,
                    $itemsData,
                    auth()->id(),
                    $request->discount_type,
                    $request->discount_value,
                    $labReport?->id,
                    $request->expected_report_date
                );

                if ($request->filled('paid_amount') && $request->paid_amount > 0) {
                    $billingService->addPayment(
                        $invoice,
                        $request->paid_amount,
                        'Cash',
                        auth()->id(),
                        'Advance payment during registration'
                    );
                }
            }

            return compact('patient', 'labReport', 'invoice');
        });

        $msg = "Patient registered successfully. MR Number: {$result['patient']->mr_number}";
        if ($result['labReport']) {
            $msg .= " | Lab Report {$result['labReport']->report_number} created (Pending).";

            if ($request->input('action') === 'save_and_result') {
                return redirect()->route('lab-reports.results.enter', $result['labReport']->id)
                    ->with('success', $msg);
            }
        }

        // Redirect to invoice/receipt page if bill was generated
        if (!empty($result['invoice'])) {
            $msg .= " | Invoice {$result['invoice']->invoice_number} generated.";
            return redirect()->route('invoices.show', [
                'invoice' => $result['invoice']->id,
                'dual_slip' => request()->has('print_dual_slip') ? 1 : 0,
                'auto_print' => 1
            ])->with('success', $msg);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Display the patient detail / history page.
     */
    public function show(Patient $patient): View
    {
        $patient->load('creator');

        $visits = $patient->visits()
            ->with(['creator', 'labReports.results.test'])
            ->orderByDesc('visit_date')
            ->paginate(10, ['*'], 'visits_page')
            ->withQueryString();

        return view('patients.show', compact('patient', 'visits'));
    }

    /**
     * Show the patient edit form (Admin + Receptionist only).
     */
    public function edit(Patient $patient): View
    {

        $doctors = Doctor::active()->orderBy('doctor_name')->get();
        return view('patients.edit', compact('patient', 'doctors'));
    }

    /**
     * Update an existing patient record (Admin + Receptionist only).
     */
    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {

        $patient->update([
            'name'             => $request->name,
            'age'              => $request->age,
            'gender'           => $request->gender,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'referring_doctor' => $request->referring_doctor ?? '',
            'doctor_id'        => $request->doctor_id,
            'cnic'             => $request->cnic,
            'marital_status'   => $request->marital_status,
            'sample_source'    => $request->sample_source,
        ]);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient record updated successfully.');
    }

    /**
     * Soft-delete a patient (Admin only, only if no visits exist).
     */
    public function destroy(Patient $patient): RedirectResponse
    {
        if (! $patient->isDeletable()) {
            return redirect()->route('patients.show', $patient)
                ->with('error', 'Cannot delete patient with existing visit history.');
        }

        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', "Patient {$patient->mr_number} has been deleted.");
    }

    /**
     * Record a new visit for an existing patient (Admin + Receptionist).
     */
    public function storeVisit(Request $request, Patient $patient): RedirectResponse
    {

        $request->validate([
            'visit_date' => 'required|date',
            'notes'      => 'nullable|string',
        ]);

        PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => $request->visit_date,
            'notes'      => $request->notes,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Visit recorded successfully.');
    }
}
