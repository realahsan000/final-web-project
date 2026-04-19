<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorShortcutSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['doctor_name' => 'Dr. Ahmad Khan',        'phone' => '0300-1234567', 'shortcut_id' => 1,  'commission_type' => 'percentage', 'commission_value' => 10, 'status' => 'active'],
            ['doctor_name' => 'Dr. Fatima Noor',        'phone' => '0301-2345678', 'shortcut_id' => 2,  'commission_type' => 'percentage', 'commission_value' => 12, 'status' => 'active'],
            ['doctor_name' => 'Dr. Usman Ali',          'phone' => '0302-3456789', 'shortcut_id' => 3,  'commission_type' => 'fixed',      'commission_value' => 500, 'status' => 'active'],
            ['doctor_name' => 'Dr. Ayesha Siddiqui',    'phone' => '0303-4567890', 'shortcut_id' => 4,  'commission_type' => 'percentage', 'commission_value' => 8, 'status' => 'active'],
            ['doctor_name' => 'Dr. Hassan Raza',        'phone' => '0304-5678901', 'shortcut_id' => 5,  'commission_type' => 'percentage', 'commission_value' => 15, 'status' => 'active'],
            ['doctor_name' => 'Dr. Sana Malik',         'phone' => '0305-6789012', 'shortcut_id' => 6,  'commission_type' => 'fixed',      'commission_value' => 400, 'status' => 'active'],
            ['doctor_name' => 'Dr. Bilal Hussain',      'phone' => '0306-7890123', 'shortcut_id' => 7,  'commission_type' => 'percentage', 'commission_value' => 10, 'status' => 'active'],
            ['doctor_name' => 'Dr. Zainab Akhtar',      'phone' => '0307-8901234', 'shortcut_id' => 8,  'commission_type' => 'percentage', 'commission_value' => 12, 'status' => 'active'],
            ['doctor_name' => 'Dr. Tariq Mehmood',      'phone' => '0308-9012345', 'shortcut_id' => 9,  'commission_type' => 'fixed',      'commission_value' => 600, 'status' => 'active'],
            ['doctor_name' => 'Dr. Rabia Shah',         'phone' => '0309-0123456', 'shortcut_id' => 10, 'commission_type' => 'percentage', 'commission_value' => 10, 'status' => 'active'],
            ['doctor_name' => 'Dr. Imran Qureshi',      'phone' => '0310-1234567', 'shortcut_id' => 11, 'commission_type' => 'percentage', 'commission_value' => 8, 'status' => 'active'],
            ['doctor_name' => 'Dr. Nadia Bukhari',      'phone' => '0311-2345678', 'shortcut_id' => 12, 'commission_type' => 'fixed',      'commission_value' => 350, 'status' => 'active'],
            ['doctor_name' => 'Dr. Kamran Javed',       'phone' => '0312-3456789', 'shortcut_id' => 13, 'commission_type' => 'percentage', 'commission_value' => 10, 'status' => 'active'],
            ['doctor_name' => 'Dr. Hira Aslam',         'phone' => '0313-4567890', 'shortcut_id' => 14, 'commission_type' => 'percentage', 'commission_value' => 15, 'status' => 'active'],
            ['doctor_name' => 'Dr. Waqas Ahmed',        'phone' => '0314-5678901', 'shortcut_id' => 15, 'commission_type' => 'fixed',      'commission_value' => 450, 'status' => 'active'],
            ['doctor_name' => 'Dr. Samina Yasmeen',     'phone' => '0315-6789012', 'shortcut_id' => 16, 'commission_type' => 'percentage', 'commission_value' => 12, 'status' => 'active'],
            ['doctor_name' => 'Dr. Faisal Rehman',      'phone' => '0316-7890123', 'shortcut_id' => 17, 'commission_type' => 'percentage', 'commission_value' => 10, 'status' => 'active'],
            ['doctor_name' => 'Dr. Maryam Nawaz',       'phone' => '0317-8901234', 'shortcut_id' => 18, 'commission_type' => 'fixed',      'commission_value' => 550, 'status' => 'active'],
            ['doctor_name' => 'Dr. Asad Iqbal',         'phone' => '0318-9012345', 'shortcut_id' => 19, 'commission_type' => 'percentage', 'commission_value' => 8, 'status' => 'active'],
            ['doctor_name' => 'Dr. Lubna Khalid',       'phone' => '0319-0123456', 'shortcut_id' => 20, 'commission_type' => 'percentage', 'commission_value' => 10, 'status' => 'active'],
        ];

        foreach ($doctors as $data) {
            // Skip if a doctor with this shortcut_id already exists
            if (Doctor::where('shortcut_id', $data['shortcut_id'])->exists()) {
                continue;
            }
            Doctor::create($data);
        }
    }
}
