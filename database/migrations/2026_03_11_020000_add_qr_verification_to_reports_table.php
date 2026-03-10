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
        // Add QR verification columns to reports table (R7)
        Schema::table('reports', function (Blueprint $table) {
            $table->string('verification_token', 64)->unique()->nullable()->after('status');
            $table->string('qr_code_path')->nullable()->after('verification_token');
            $table->timestamp('verified_at')->nullable()->after('qr_code_path');
        });

        // Add QR verification columns to lab_reports table (R9)
        Schema::table('lab_reports', function (Blueprint $table) {
            $table->string('verification_token', 64)->unique()->nullable()->after('status');
            $table->string('qr_code_path')->nullable()->after('verification_token');
            $table->timestamp('verified_at')->nullable()->after('qr_code_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['verification_token', 'qr_code_path', 'verified_at']);
        });

        Schema::table('lab_reports', function (Blueprint $table) {
            $table->dropColumn(['verification_token', 'qr_code_path', 'verified_at']);
        });
    }
};
