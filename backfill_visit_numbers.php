<?php

use App\Models\LabReport;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Starting backfill of visit numbers...\n";

// Get all unique phone numbers
$phones = Patient::whereNotNull('phone')->where('phone', '!=', '')->distinct()->pluck('phone');

foreach ($phones as $phone) {
    echo "Processing phone: $phone\n";
    
    // Get all reports for this phone number, ordered by date
    $reports = LabReport::whereHas('patient', function($q) use ($phone) {
        $q->where('phone', $phone);
    })->orderBy('created_at')->get();

    $count = 1;
    foreach ($reports as $report) {
        $report->update(['visit_number' => $count]);
        $count++;
    }
}

echo "Backfill complete.\n";
