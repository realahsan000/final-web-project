<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService,
    ) {}

    /**
     * Display a list of appointments with filters.
     */
    public function index(Request $request): View
    {
        $query = Appointment::with(['patient', 'creator'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->forDate($request->input('date'));
        }

        // Search by patient name / phone
        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        $appointments = $query->paginate(15)->withQueryString();

        // Stats
        $totalCount     = Appointment::count();
        $pendingCount   = Appointment::where('status', Appointment::STATUS_PENDING)->count();
        $confirmedCount = Appointment::where('status', Appointment::STATUS_CONFIRMED)->count();
        $todayCount     = Appointment::forDate(now()->toDateString())->count();

        return view('appointments.index', compact(
            'appointments',
            'totalCount',
            'pendingCount',
            'confirmedCount',
            'todayCount',
        ));
    }

    /**
     * Show the form to create a new appointment (staff-side).
     */
    public function create(): View
    {
        $patients = Patient::orderBy('name')->get(['id', 'name', 'phone', 'mr_number']);

        return view('appointments.create', compact('patients'));
    }

    /**
     * Store a new appointment.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $this->appointmentService->createAppointment(
            $request->validated(),
            $request->user()->id,
        );

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment created successfully.');
    }

    /**
     * Show appointment details.
     */
    public function show(Appointment $appointment): View
    {
        $appointment->load(['patient', 'creator']);

        return view('appointments.show', compact('appointment'));
    }

    /**
     * Show edit form for an appointment.
     */
    public function edit(Appointment $appointment): View
    {
        $appointment->load('patient');

        return view('appointments.edit', compact('appointment'));
    }

    /**
     * Update an appointment (reschedule or change status).
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validated();

        // Handle status transition
        if (isset($validated['status']) && $validated['status'] !== $appointment->status) {
            try {
                $this->appointmentService->updateStatus($appointment, $validated['status']);
            } catch (\InvalidArgumentException $e) {
                return back()->with('error', $e->getMessage());
            }
            unset($validated['status']);
        }

        // Update remaining fields (date, time, notes)
        if (! empty($validated)) {
            $appointment->update($validated);
        }

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    /**
     * Cancel (soft-delete in spirit) an appointment.
     */
    public function destroy(Appointment $appointment): RedirectResponse
    {
        if ($appointment->canTransitionTo(Appointment::STATUS_CANCELLED)) {
            $this->appointmentService->updateStatus($appointment, Appointment::STATUS_CANCELLED);
            $message = 'Appointment cancelled successfully.';
        } else {
            $appointment->delete();
            $message = 'Appointment deleted successfully.';
        }

        return redirect()
            ->route('appointments.index')
            ->with('success', $message);
    }

    /**
     * AJAX: return available time slots for a given date.
     */
    public function availableSlots(Request $request): JsonResponse
    {
        $request->validate(['date' => 'required|date']);

        $slots = $this->appointmentService->getAvailableSlots($request->input('date'));

        return response()->json(['slots' => $slots]);
    }
}
