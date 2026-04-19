<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$componentsList = [
    'HBsAg', 'Anti HCV', 'HIV', 'Pregnancy Test', 'Typhidot IgG', 'Typhidot IgM',
    'Blood Group', 'Rh Factor', 'Cross Match', 'Malaria', 'VDRL', 'R.A. Factor'
];

foreach ($componentsList as $name) {
    $comps = \App\Models\TestComponent::where('component_name', 'LIKE', "%$name%")->get();
    echo "\n=== $name ===\n";
    foreach ($comps as $c) {
        $hasOpts = is_array($c->options) ? implode(',', $c->options) : (empty($c->options) ? 'NONE' : 'INVALID');
        echo "Test ID: {$c->test_id} | Name: {$c->component_name} | Options: " . $hasOpts . "\n";
    }
}
