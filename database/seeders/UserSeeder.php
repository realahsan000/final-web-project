<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed specific admin and receptionist users as requested.
     */
    public function run(): void
    {
        // 1. Seed Admin Account
        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            User::updateOrCreate(
                ['email' => 'admin7724@gmail.com'],
                [
                    'name'      => 'Administrator',
                    'username'  => 'admin7724',
                    'password'  => Hash::make('Lahorelab7724'),
                    'role_id'   => $adminRole->id,
                    'is_active' => true,
                ]
            );
        }

        // 2. Seed Receptionist Account
        $receptionRole = Role::where('name', 'Receptionist')->first();
        if ($receptionRole) {
            User::updateOrCreate(
                ['email' => 'hassnain7724@gmail.com'],
                [
                    'name'      => 'Hassnain',
                    'username'  => 'hassnain7724',
                    'password'  => Hash::make('hassnain123'),
                    'role_id'   => $receptionRole->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
