<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

try {
    Schema::table('patients', function (Blueprint $table) {
        if (!Schema::hasColumn('patients', 'consultant_doctor')) {
            $table->string('consultant_doctor', 255)->nullable()->after('referring_doctor');
            echo "Added consultant_doctor column.\n";
        }
        if (!Schema::hasColumn('patients', 'email')) {
            $table->string('email', 255)->nullable()->after('phone');
            echo "Added email column.\n";
        }
        if (!Schema::hasColumn('patients', 'blood_group')) {
            $table->string('blood_group', 10)->nullable()->after('gender');
            echo "Added blood_group column.\n";
        }
    });
    echo "Done updating patients table.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
