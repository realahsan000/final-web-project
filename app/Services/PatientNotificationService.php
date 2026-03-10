<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientNotification;

class PatientNotificationService
{
    protected SmsService $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Notify patient that a lab report is completed.
     */
    public function notifyReportCompleted(Patient $patient, LabReport $labReport): void
    {
        // Create in-portal notification
        PatientNotification::create([
            'patient_id' => $patient->id,
            'type'       => PatientNotification::TYPE_REPORT_COMPLETED,
            'title'      => 'Report Ready',
            'message'    => "Your lab report #{$labReport->report_number} is now ready. You can view and download it from your portal.",
            'data'       => [
                'lab_report_id'     => $labReport->id,
                'report_number'     => $labReport->report_number,
            ],
        ]);

        // Send SMS notification if patient has a phone number
        if (! empty($patient->phone)) {
            $message = "Dear {$patient->name}, your lab report #{$labReport->report_number} is ready. "
                     . "Log in to the Patient Portal to view and download it.";

            $this->smsService->send($patient->phone, $message, $patient->id);
        }
    }

    /**
     * Notify patient that an appointment has been confirmed.
     */
    public function notifyAppointmentConfirmed(Patient $patient, Appointment $appointment): void
    {
        $dateFormatted = $appointment->appointment_date->format('M d, Y');
        $time = $appointment->appointment_time;

        // Create in-portal notification
        PatientNotification::create([
            'patient_id' => $patient->id,
            'type'       => PatientNotification::TYPE_APPOINTMENT_CONFIRMED,
            'title'      => 'Appointment Confirmed',
            'message'    => "Your appointment on {$dateFormatted} at {$time} has been confirmed.",
            'data'       => [
                'appointment_id'   => $appointment->id,
                'appointment_date' => $dateFormatted,
                'appointment_time' => $time,
            ],
        ]);

        // Send SMS notification
        if (! empty($patient->phone)) {
            $message = "Dear {$patient->name}, your appointment on {$dateFormatted} at {$time} has been confirmed. "
                     . "Thank you for choosing our lab.";

            $this->smsService->send($patient->phone, $message, $patient->id);
        }
    }

    /**
     * Notify patient that an appointment has been cancelled.
     */
    public function notifyAppointmentCancelled(Patient $patient, Appointment $appointment): void
    {
        $dateFormatted = $appointment->appointment_date->format('M d, Y');
        $time = $appointment->appointment_time;

        // Create in-portal notification
        PatientNotification::create([
            'patient_id' => $patient->id,
            'type'       => PatientNotification::TYPE_APPOINTMENT_CANCELLED,
            'title'      => 'Appointment Cancelled',
            'message'    => "Your appointment on {$dateFormatted} at {$time} has been cancelled. Please contact us to reschedule.",
            'data'       => [
                'appointment_id'   => $appointment->id,
                'appointment_date' => $dateFormatted,
                'appointment_time' => $time,
            ],
        ]);

        // Send SMS notification
        if (! empty($patient->phone)) {
            $message = "Dear {$patient->name}, your appointment on {$dateFormatted} at {$time} has been cancelled. "
                     . "Please contact us to reschedule.";

            $this->smsService->send($patient->phone, $message, $patient->id);
        }
    }
}
