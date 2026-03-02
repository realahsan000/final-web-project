<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Check user count
$count = DB::table('users')->count();
echo "Current user count: $count\n";

if ($count == 0) {
    // Re-create roles
    $roleCount = DB::table('roles')->count();
    if ($roleCount == 0) {
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Admin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Receptionist', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Technician', 'created_at' => now(), 'updated_at' => now()],
        ]);
        echo "Created roles\n";
    }

    // Re-create admin user
    DB::table('users')->insert([
        'id' => 1,
        'name' => 'Admin User',
        'username' => 'admin',
        'email' => 'admin@labsys.com',
        'password' => Hash::make('admin'),
        'role_id' => 1,
        'is_active' => 1,
        'must_change_password' => 0,
        'failed_attempts' => 0,
        'locked_until' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Created admin user (username: admin, password: admin)\n";

    // Create receptionist
    DB::table('users')->insert([
        'id' => 2,
        'name' => 'Muhammad adeel',
        'username' => 'Adeel16',
        'email' => 'adeel@labsys.com',
        'password' => Hash::make('password'),
        'role_id' => 2,
        'is_active' => 1,
        'must_change_password' => 0,
        'failed_attempts' => 0,
        'locked_until' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Created receptionist user\n";

    // Create technician
    DB::table('users')->insert([
        'id' => 3,
        'name' => 'Arfat Muzammil',
        'username' => 'Arfat17',
        'email' => 'arfat@labsys.com',
        'password' => Hash::make('password'),
        'role_id' => 3,
        'is_active' => 1,
        'must_change_password' => 0,
        'failed_attempts' => 0,
        'locked_until' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Created technician user\n";
} else {
    // Reset failed_attempts and locked_until for admin
    DB::table('users')->where('username', 'admin')->update([
        'failed_attempts' => 0,
        'locked_until' => null,
        'password' => Hash::make('admin'),
    ]);
    echo "Reset admin login attempts and password\n";
}

echo "Done!\n";
