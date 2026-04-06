<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tests = \App\Models\Test::whereHas('components', function($q) { 
    $q->whereNotNull('options'); 
})->get();

$names = [];
foreach($tests as $t) {
    if (!in_array($t->name, $names)) {
        $names[] = $t->name;
    }
}
echo implode("\n", $names);
