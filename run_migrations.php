<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

try {
    if (!Schema::hasTable('cash_entries')) {
        Schema::create('cash_entries', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['in', 'out']);
            $table->string('category');
            $table->text('reason')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('entry_date');
            $table->timestamps();
            $table->softDeletes();
            $table->index('entry_date');
        });
        echo "Created cash_entries table\n";
    }

    if (!Schema::hasTable('daily_sales_reports')) {
        Schema::create('daily_sales_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date')->unique();
            $table->integer('total_invoices')->default(0);
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->decimal('total_discounts', 12, 2)->default(0);
            $table->decimal('net_receivable', 12, 2)->default(0);
            $table->decimal('invoice_cash_received', 12, 2)->default(0);
            $table->decimal('invoice_card_received', 12, 2)->default(0);
            $table->decimal('invoice_online_received', 12, 2)->default(0);
            $table->decimal('total_received', 12, 2)->default(0);
            $table->decimal('total_pending', 12, 2)->default(0);
            $table->decimal('opening_cash', 12, 2)->default(0);
            $table->decimal('closing_cash', 12, 2)->default(0);
            $table->decimal('cash_in', 12, 2)->default(0);
            $table->decimal('cash_out', 12, 2)->default(0);
            $table->decimal('calculated_cash_in_drawer', 12, 2)->default(0);
            $table->enum('status', ['Draft', 'Finalized'])->default('Draft');
            $table->foreignId('finalized_by')->nullable()->constrained('users');
            $table->dateTime('finalized_at')->nullable();
            $table->timestamps();
        });
        echo "Created daily_sales_reports table\n";
    }

    if (!Schema::hasTable('financial_summaries')) {
        Schema::create('financial_summaries', function (Blueprint $table) {
            $table->id();
            $table->enum('period_type', ['Weekly', 'Monthly', 'Yearly']);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_revenue', 15, 2)->default(0);
            $table->decimal('total_collected', 15, 2)->default(0);
            $table->decimal('total_discounts', 15, 2)->default(0);
            $table->decimal('total_pending', 15, 2)->default(0);
            $table->integer('total_invoices_generated')->default(0);
            $table->timestamps();
            $table->unique(['period_type', 'start_date', 'end_date'], 'fs_period_unique');
        });
        echo "Created financial_summaries table\n";
    }

    if (!Schema::hasTable('expense_categories')) {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        echo "Created expense_categories table\n";
    }

    if (!Schema::hasTable('expenses')) {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained('expense_categories')->restrictOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('amount', 12, 2)->unsigned();
            $table->string('payment_method');
            $table->dateTime('expense_date');
            $table->string('vendor')->nullable();
            $table->string('reference_number')->nullable();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('status')->default('Approved');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        echo "Created expenses table\n";
    }

    if (!Schema::hasTable('expense_attachments')) {
        Schema::create('expense_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_id')->constrained('expenses')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type')->nullable();
            $table->timestamps();
        });
        echo "Created expense_attachments table\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
