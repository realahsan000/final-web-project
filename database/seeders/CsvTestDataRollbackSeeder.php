<?php

namespace Database\Seeders;

use App\Models\Test;
use App\Models\TestCategory;
use App\Models\TestComponent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CsvTestDataRollbackSeeder extends Seeder
{
    /**
     * Rollback the CSV data import.
     * Removes all tests, components, and orphan categories.
     *
     * Usage: php artisan db:seed --class=CsvTestDataRollbackSeeder
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $testCount = Test::count();
            $componentCount = TestComponent::count();

            $this->command->info('🔄 Rolling back CSV data import...');

            // Delete all components
            TestComponent::query()->delete();
            $this->command->info("  ✓ Deleted {$componentCount} test components");

            // Delete all tests (including soft-deleted)
            Test::withTrashed()->forceDelete();
            $this->command->info("  ✓ Deleted {$testCount} tests");

            // Delete orphan categories
            $orphanCategories = TestCategory::whereDoesntHave('tests')->delete();
            $this->command->info("  ✓ Removed {$orphanCategories} orphan categories");

            DB::commit();

            $this->command->newLine();
            $this->command->info('✅ Rollback complete. Database is clean.');
            $this->command->info('   You can now re-run: php artisan db:seed --class=CsvTestDataSeeder');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("❌ Rollback failed: " . $e->getMessage());
        }
    }
}
