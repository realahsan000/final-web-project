<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $categories = [
            ['name' => 'Beverages', 'description' => 'Tea, coffee, water, and other drinks', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dinner', 'description' => 'Dinner expenses for staff or events', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lunch', 'description' => 'Lunch expenses for staff or events', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Food', 'description' => 'General food and snacks', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('expense_categories')->insert($categories);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('expense_categories')
            ->whereIn('name', ['Beverages', 'Dinner', 'Lunch', 'Food'])
            ->delete();
    }
};
