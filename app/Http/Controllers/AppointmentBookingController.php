<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookAppointmentRequest;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentBookingController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService,
    ) {}

    /**
     * Show the public appointment booking form.
     */
    public function showForm(): View
    {
        return view('appointments.book');
    }

    /**
     * AJAX: return available time slots for the public booking form.
     */
    public function getSlots(Request $request): JsonResponse
    {
        $request->validate(['date' => 'required|date|after_or_equal:today']);

        $slots = $this->appointmentService->getAvailableSlots($request->input('date'));

        return response()->json(['slots' => $slots]);
    }

    /**
     * Process the public booking request.
     */
    public function book(BookAppointmentRequest $request): RedirectResponse
    {
        $this->appointmentService->bookAppointment($request->validated());

        return redirect()
            ->route('appointments.book.success')
            ->with('booking_success', true);
    }

    /**
     * Show the booking success page.
     */
    public function success(): View
    {
        return view('appointments.book-success');
    }
}
