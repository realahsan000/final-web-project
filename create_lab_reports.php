<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

try {
    if (!Schema::hasTable('lab_reports')) {
        Schema::create('lab_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients');
            $table->foreignId('visit_id')->nullable()->constrained('patient_visits');
            $table->string('report_number', 20)->unique();
            $table->date('report_date');
            $table->enum('status', ['Pending', 'Completed'])->default('Pending');
            $table->foreignId('created_by')->constrained('users');
            
            // From add_pdf_fields_to_lab_reports_table
            $table->string('pdf_path')->nullable();
            $table->string('pdf_status')->nullable(); // 'pending', 'generating', 'completed', 'failed'
            $table->timestamp('pdf_generated_at')->nullable();
            
            // From add_billing_columns_to_lab_reports_table
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->string('billing_status', 20)->default('unpaid'); // unpaid, partial, paid
            $table->string('payment_method', 20)->nullable(); // cash, card, online
            $table->text('billing_notes')->nullable();

            $table->timestamps();

            // Performance indexes
            $table->index('patient_id');
            $table->index('report_number');
            $table->index('status');
            $table->index(['patient_id', 'report_date']);
        });
        echo "Created lab_reports table\n";
    } else {
        echo "lab_reports table already exists\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
