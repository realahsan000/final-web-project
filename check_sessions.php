<?php
// Quick sessions table check
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $count = \Illuminate\Support\Facades\DB::table('sessions')->count();
    echo "Sessions table OK: {$count} rows\n";
    
    // Show recent sessions
    $sessions = \Illuminate\Support\Facades\DB::table('sessions')
        ->orderByDesc('last_activity')
        ->limit(3)
        ->get(['id', 'user_id', 'ip_address', 'last_activity']);
    foreach ($sessions as $s) {
        echo "  ID: " . substr($s->id, 0, 12) . "... | User: {$s->user_id} | IP: {$s->ip_address} | Last: " . date('Y-m-d H:i:s', $s->last_activity) . "\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
