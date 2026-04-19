<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$report = \App\Models\LabReport::whereHas('results', function($q){
    $q->where('test_component_name', 'Like', '%Blood Group%');
    // or just any test with options
})->first();

if (!$report) {
    // just find any component with options
    $compWithOpt = \App\Models\TestComponent::whereNotNull('options')->first();
    echo "No report with Blood Group. Example component with options: {$compWithOpt->component_name} (Test ID: {$compWithOpt->test_id})" . PHP_EOL;
} else {
    echo "Found report: " . $report->id . PHP_EOL;
    foreach($report->results as $res) {
        if(strpos($res->test_component_name, 'Blood Group') !== false) {
            echo "Result comp: '" . $res->test_component_name . "'" . PHP_EOL;
            $comp = \App\Models\TestComponent::where('test_id',$res->test_id)->where('component_name',$res->test_component_name)->first();
            if ($comp) {
                echo "Comp found! Options: " . json_encode($comp->options) . " Type: " . gettype($comp->options) . PHP_EOL;
                echo "is_array(options): " . (is_array($comp->options) ? 'true' : 'false') . PHP_EOL;
            } else {
                echo "Comp NOT found!" . PHP_EOL;
            }
        }
    }
}
