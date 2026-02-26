<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('description')->nullable()->after('name');
            $table->enum('discount_type', ['fixed', 'percentage'])->nullable()->after('total_price');
            $table->decimal('discount_value', 10, 2)->nullable()->after('discount_type');
        });

        // Add CHECK constraints (requires MySQL 8.0.16+)
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE packages ADD CONSTRAINT chk_packages_discount_value CHECK (discount_value >= 0)');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE packages ADD CONSTRAINT chk_packages_total_price CHECK (total_price >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop CHECK constraints first
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE packages DROP CHECK chk_packages_discount_value');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE packages DROP CHECK chk_packages_total_price');

        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['description', 'discount_type', 'discount_value']);
        });
    }
};
