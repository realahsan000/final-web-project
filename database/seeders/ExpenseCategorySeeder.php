<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Rent', 'description' => 'Monthly facility leasing expenses'],
            ['name' => 'Utilities', 'description' => 'Electricity, water, gas, and internet bills'],
            ['name' => 'Reagents & Supplies', 'description' => 'Laboratory testing kits and chemicals'],
            ['name' => 'Salaries', 'description' => 'Payroll for staff and doctors'],
            ['name' => 'Maintenance', 'description' => 'Equipment repair and facility upkeep'],
            ['name' => 'Marketing', 'description' => 'Advertising and promotional costs'],
            ['name' => 'Office Supplies', 'description' => 'Stationery and administrative materials'],
            ['name' => 'Other', 'description' => 'Miscellaneous laboratory expenses'],
        ];

        foreach ($categories as $category) {
            \App\Models\ExpenseCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
