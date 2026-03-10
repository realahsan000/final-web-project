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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('password')->nullable()->after('email');
            $table->timestamp('phone_verified_at')->nullable()->after('password');
            $table->boolean('portal_enabled')->default(false)->after('phone_verified_at');
            $table->rememberToken()->after('portal_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['password', 'phone_verified_at', 'portal_enabled', 'remember_token']);
        });
    }
};
