<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$data = \App\Models\TestComponent::whereNotNull('options')
    ->where('options','!=','null')
    ->where('options','!=','[]')
    ->get(['id','test_id','component_name','options']);

foreach($data as $c) {
    if (is_array($c->options) || is_string($c->options)) {
        echo $c->component_name . ' | ' . (is_array($c->options) ? json_encode($c->options) : $c->options) . PHP_EOL;
    }
}
echo "Total with options: " . $data->count() . PHP_EOL;

$allTests = \App\Models\Test::whereHas('components')->get();
echo "Total tests: " . $allTests->count() . PHP_EOL;

