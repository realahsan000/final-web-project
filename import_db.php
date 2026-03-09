<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    $kernel->call('db:wipe');
    echo "Wiped database successfully.\n";

    $sql = file_get_contents(__DIR__.'/lab_mgmt_system.sql');
    DB::unprepared($sql);
    echo "Database imported successfully.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
