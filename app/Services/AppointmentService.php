<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AppointmentService
{
    /**
     * Working hours configuration.
     */
    protected string $startTime = '09:00';
    protected string $endTime   = '17:00';
    protected int    $slotInterval = 30; // minutes

    /**
     * Generate all possible time slots for a day.
     *
     * @return Collection<int, string>
     */
    public function generateAllSlots(): Collection
    {
        $slots = collect();
        $current = Carbon::createFromFormat('H:i', $this->startTime);
        $end     = Carbon::createFromFormat('H:i', $this->endTime);

        while ($current->lt($end)) {
            $slots->push($current->format('H:i'));
            $current->addMinutes($this->slotInterval);
        }

        return $slots;
    }

    /**
     * Get available time slots for a given date.
     * Excludes already booked slots.
     *
     * @return Collection<int, string>
     */
    public function getAvailableSlots(string $date): Collection
    {
        $allSlots = $this->generateAllSlots();

        $bookedSlots = Appointment::where('appointment_date', $date)
            ->whereNotIn('status', [Appointment::STATUS_CANCELLED])
            ->pluck('appointment_time')
            ->map(fn ($t) => Carbon::parse($t)->format('H:i'));

        return $allSlots->diff($bookedSlots)->values();
    }

    /**
     * Check if a specific slot is available.
     */
    public function isSlotAvailable(string $date, string $time): bool
    {
        return ! Appointment::where('appointment_date', $date)
            ->where('appointment_time', $time)
            ->whereNotIn('status', [Appointment::STATUS_CANCELLED])
            ->exists();
    }

    /**
     * Create a new appointment (staff-side).
     */
    public function createAppointment(array $data, ?int $createdBy = null): Appointment
    {
        return Appointment::create([
            'patient_id'       => $data['patient_id'],
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status'           => Appointment::STATUS_PENDING,
            'notes'            => $data['notes'] ?? null,
            'created_by'       => $createdBy,
        ]);
    }

    /**
     * Create an appointment from public booking form.
     * Finds or creates the patient record.
     */
    public function bookAppointment(array $data): Appointment
    {
        // Find existing patient by phone, or create a new one
        $patient = Patient::where('phone', $data['phone'])->first();

        if (! $patient) {
            $patient = Patient::create([
                'name'              => $data['patient_name'],
                'phone'             => $data['phone'],
                'age'               => 0,
                'gender'            => 'Other',
                'registration_date' => now()->toDateString(),
            ]);
        }

        return Appointment::create([
            'patient_id'       => $patient->id,
            'appointment_date' => $data['appointment_date'],
            'appointment_time' => $data['appointment_time'],
            'status'           => Appointment::STATUS_PENDING,
            'notes'            => $data['notes'] ?? null,
            'created_by'       => null,
        ]);
    }

    /**
     * Update appointment status with transition validation.
     * Triggers SMS on confirm/cancel.
     *
     * @throws \InvalidArgumentException
     */
    public function updateStatus(Appointment $appointment, string $newStatus): Appointment
    {
        if (! $appointment->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition from '{$appointment->status}' to '{$newStatus}'."
            );
        }

        $appointment->update(['status' => $newStatus]);

        // Send SMS notifications
        if ($newStatus === Appointment::STATUS_CONFIRMED) {
            $this->sendConfirmationSms($appointment);
        } elseif ($newStatus === Appointment::STATUS_CANCELLED) {
            $this->sendCancellationSms($appointment);
        }

        return $appointment;
    }

    /**
     * Send SMS when appointment is confirmed.
     */
    protected function sendConfirmationSms(Appointment $appointment): void
    {
        $appointment->loadMissing('patient');
        $patient = $appointment->patient;

        if (! $patient || empty($patient->phone)) {
            return;
        }

        $message = "Dear {$patient->name}, your appointment on "
            . $appointment->appointment_date->format('M d, Y')
            . " at " . Carbon::parse($appointment->appointment_time)->format('h:i A')
            . " has been confirmed. Please arrive 10 minutes early.";

        app(SmsService::class)->send($patient->phone, $message, $patient->id);
    }

    /**
     * Send SMS when appointment is cancelled.
     */
    protected function sendCancellationSms(Appointment $appointment): void
    {
        $appointment->loadMissing('patient');
        $patient = $appointment->patient;

        if (! $patient || empty($patient->phone)) {
            return;
        }

        $message = "Your appointment scheduled on "
            . $appointment->appointment_date->format('M d, Y')
            . " has been cancelled. Please contact the lab to reschedule.";

        app(SmsService::class)->send($patient->phone, $message, $patient->id);
    }
}
