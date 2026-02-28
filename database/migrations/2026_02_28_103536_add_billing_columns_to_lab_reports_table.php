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
            $table->decimal('total_amount', 10, 2)->default(0)->after('status');
            $table->decimal('paid_amount', 10, 2)->default(0)->after('total_amount');
            $table->string('payment_status', 20)->default('Unpaid')->after('paid_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lab_reports', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'paid_amount', 'payment_status']);
        });
    }
};
