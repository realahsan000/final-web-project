<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReportCompleted
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public readonly string $patientName,
        public readonly ?string $patientPhone,
        public readonly string $reportNumber,
        public readonly int $patientId,
    ) {}
}
