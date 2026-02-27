<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->decimal('normal_range_min', 10, 2)->nullable()->after('normal_range');
            $table->decimal('normal_range_max', 10, 2)->nullable()->after('normal_range_min');
        });

        Schema::table('report_results', function (Blueprint $table) {
            $table->decimal('normal_range_min', 10, 2)->nullable()->after('normal_range');
            $table->decimal('normal_range_max', 10, 2)->nullable()->after('normal_range_min');
        });
    }

    public function down(): void
    {
        Schema::table('test_components', function (Blueprint $table) {
            $table->dropColumn(['normal_range_min', 'normal_range_max']);
        });

        Schema::table('report_results', function (Blueprint $table) {
            $table->dropColumn(['normal_range_min', 'normal_range_max']);
        });
    }
};
