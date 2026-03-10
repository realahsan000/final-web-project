<?php

namespace App\Listeners;

use App\Events\ReportCompleted;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendReportReadySms implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct(
        protected SmsService $smsService,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(ReportCompleted $event): void
    {
        // Skip if no valid phone number
        if (! SmsService::isValidPhone($event->patientPhone)) {
            Log::warning('SMS skipped: invalid phone number', [
                'patient_id' => $event->patientId,
                'phone'      => $event->patientPhone,
            ]);
            return;
        }

        $message = "Dear {$event->patientName}, your lab report #{$event->reportNumber} is ready. Please collect it from the lab or check online.";

        $this->smsService->send(
            phoneNumber: $event->patientPhone,
            message: $message,
            patientId: $event->patientId,
        );
    }
}
