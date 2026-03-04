<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DoctorController extends Controller
{
    /**
     * Display a paginated list of doctors.
     */
    public function index(Request $request): View
    {
        $doctors = Doctor::query()
            ->when($request->input('search'), function ($q, $search) {
                $q->where('doctor_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })
            ->orderBy('doctor_name')
            ->paginate(15)
            ->withQueryString();

        return view('doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new doctor.
     */
    public function create(): View
    {
        return view('doctors.create');
    }

    /**
     * Store a newly created doctor.
     */
    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        Doctor::create($request->validated());

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor added successfully.');
    }

    /**
     * Show the form for editing the specified doctor.
     */
    public function edit(Doctor $doctor): View
    {
        return view('doctors.edit', compact('doctor'));
    }

    /**
     * Update the specified doctor.
     */
    public function update(UpdateDoctorRequest $request, Doctor $doctor): RedirectResponse
    {
        $doctor->update($request->validated());

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor updated successfully.');
    }

    /**
     * Soft-delete the specified doctor.
     */
    public function destroy(Doctor $doctor): RedirectResponse
    {
        $doctor->delete();

        return redirect()->route('doctors.index')
            ->with('success', "Doctor '{$doctor->doctor_name}' has been deleted.");
    }

    /**
     * API: Return list of active doctors for patient form dropdown.
     */
    public function activeList(): JsonResponse
    {
        $doctors = Doctor::active()
            ->select('id', 'doctor_name')
            ->orderBy('doctor_name')
            ->get();

        return response()->json($doctors);
    }
}
