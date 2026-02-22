<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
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
            'mr_number'        => $generator->generate(),
            'name'             => $request->name,
            'age'              => $request->age,
            'gender'           => $request->gender,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'referring_doctor' => $request->referring_doctor,
            'created_by'       => auth()->id(),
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

        return view('patients.show', compact('patient'));
    }
}
