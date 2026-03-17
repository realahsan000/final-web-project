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
        Schema::table('lab_reports', function (Blueprint $table) {
            $table->string('specimen_id', 50)->nullable()->after('report_number');
            $table->string('location', 100)->nullable()->after('specimen_id');
            $table->string('account_number', 50)->nullable()->after('location');
            $table->text('clinical_info')->nullable()->after('account_number');
            $table->timestamp('requested_on')->nullable()->after('clinical_info');
            $table->timestamp('collected_on')->nullable()->after('requested_on');
            $table->timestamp('reported_on')->nullable()->after('collected_on');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lab_reports', function (Blueprint $table) {
            $table->dropColumn([
                'specimen_id',
                'location',
                'account_number',
                'clinical_info',
                'requested_on',
                'collected_on',
                'reported_on',
            ]);
        });
    }
};
