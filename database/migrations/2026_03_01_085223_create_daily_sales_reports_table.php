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
        Schema::create('daily_sales_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date')->unique();
            $table->integer('total_invoices')->default(0);

            // Expected
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->decimal('total_discounts', 12, 2)->default(0);
            $table->decimal('net_receivable', 12, 2)->default(0); // revenue - discounts

            // Actual Collections from Invoices
            $table->decimal('invoice_cash_received', 12, 2)->default(0);
            $table->decimal('invoice_card_received', 12, 2)->default(0);
            $table->decimal('invoice_online_received', 12, 2)->default(0);

            // General Balances
            $table->decimal('total_received', 12, 2)->default(0); // all methods
            $table->decimal('total_pending', 12, 2)->default(0);

            // Cash Drawer EOD
            $table->decimal('opening_cash', 12, 2)->default(0);
            $table->decimal('closing_cash', 12, 2)->default(0);
            $table->decimal('cash_in', 12, 2)->default(0); // Misc income
            $table->decimal('cash_out', 12, 2)->default(0); // Expenses
            $table->decimal('calculated_cash_in_drawer', 12, 2)->default(0);

            $table->enum('status', ['Draft', 'Finalized'])->default('Draft');
            $table->foreignId('finalized_by')->nullable()->constrained('users');
            $table->dateTime('finalized_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_sales_reports');
    }
};
