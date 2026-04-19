<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$test = \App\Models\Test::find(677); // Sugar Random ID

if ($test) {
    echo "Found test: ID={$test->id}, Name={$test->name}, Format={$test->report_format}\n";
    
    $test->update([
        'report_format' => 'glucose_bar',
        'report_description' => 'A blood sample requires fasting of 12 hours. High blood glucose level can be found in people with diabetes, critical medical conditions, as well as pregnant women with gestational diabetes. Low blood glucose level commonly affects people with diabetes, rarely it can also occur as a result of other underlying conditions.',
        'report_reference' => 'American Diabetes Association (ADA). Standards of medical care in diabetes - 2017',
    ]);
    
    echo "Updated successfully! New format: {$test->fresh()->report_format}\n";
} else {
    echo "No test found with ID 677.\n";
}
