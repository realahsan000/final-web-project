<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed a default admin user.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();

        if ($adminRole) {
            User::firstOrCreate(
                ['email' => 'admin@labsys.com'],
                [
                    'name'      => 'Admin User',
                    'username'  => 'admin',
                    'password'  => Hash::make('password'),
                    'role_id'   => $adminRole->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
