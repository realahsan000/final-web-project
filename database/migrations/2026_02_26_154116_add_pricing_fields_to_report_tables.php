<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('package_id')
                  ->nullable()
                  ->after('patient_id')
                  ->constrained('packages')
                  ->nullOnDelete();
        });

        Schema::table('report_tests', function (Blueprint $table) {
            $table->decimal('price_snapshot', 10, 2)->nullable()->after('test_id');
        });

        // Add CHECK constraint (MySQL 8.0.16+ only — skip for SQLite in tests)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE report_tests ADD CONSTRAINT chk_report_tests_price_snapshot CHECK (price_snapshot >= 0)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE report_tests DROP CHECK chk_report_tests_price_snapshot');
        }

        Schema::table('report_tests', function (Blueprint $table) {
            $table->dropColumn('price_snapshot');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
            $table->dropColumn('package_id');
        });
    }
};
