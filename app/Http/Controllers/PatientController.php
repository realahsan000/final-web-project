<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\StorePatientVisitRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Services\MrNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        return view('patients.create');
    }

    /**
     * Store a newly registered patient.
     */
    public function store(StorePatientRequest $request, MrNumberGenerator $generator): RedirectResponse
    {
        $patient = Patient::create([
            'mr_number'         => $generator->generate(),
            'name'              => $request->name,
            'age'               => $request->age,
            'gender'            => $request->gender,
            'phone'             => $request->phone,
            'address'           => $request->address,
            'referring_doctor'  => $request->referring_doctor,
            'registration_date' => now()->toDateString(),
            'created_by'        => auth()->id(),
        ]);

        // Automatically create the first visit record
        PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now()->toDateString(),
            'notes'      => 'Initial registration visit.',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('patients.index')
            ->with('success', "Patient registered successfully. MR Number: {$patient->mr_number}");
    }

    /**
     * Display the patient detail / history page.
     */
    public function show(Patient $patient): View
    {
        $patient->load('creator');

        $visits = $patient->visits()
            ->with('creator')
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
        return view('patients.edit', compact('patient'));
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
            'referring_doctor' => $request->referring_doctor,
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
    public function storeVisit(StorePatientVisitRequest $request, Patient $patient): RedirectResponse
    {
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
