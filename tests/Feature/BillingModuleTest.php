<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Patient;
use App\Models\Test;
use App\Models\Package;
use App\Models\Invoice;

class BillingModuleTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $receptionistUser;
    protected $technicianUser;
    protected $patient;
    protected $testItem;
    protected $packageItem;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure roles exist
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $receptionRole = Role::firstOrCreate(['name' => 'Receptionist']);
        $techRole = Role::firstOrCreate(['name' => 'Technician']);

        // Create Users
        $this->adminUser = User::factory()->create(['role_id' => $adminRole->id]);
        $this->receptionistUser = User::factory()->create(['role_id' => $receptionRole->id]);
        $this->technicianUser = User::factory()->create(['role_id' => $techRole->id]);

        // Create Patient
        $this->patient = Patient::factory()->create();

        // Create Test and Package
        $this->testItem = Test::factory()->create(['price' => 5000, 'is_active' => true]);
        $this->packageItem = Package::factory()->create(['total_price' => 8000, 'is_active' => true]);
    }

    public function test_admin_can_view_create_invoice_page()
    {
        $response = $this->actingAs($this->adminUser)->get('/invoices/create');
        $response->assertStatus(200);
        $response->assertSee('Create New Invoice');
    }

    public function test_technician_cannot_access_billing()
    {
        $response = $this->actingAs($this->technicianUser)->get('/invoices/create');
        $response->assertStatus(403); // Or 302 if redirecting, adjust based on middleware
    }

    public function test_invoice_creation_calculates_correct_totals()
    {
        $response = $this->actingAs($this->adminUser)->post('/invoices', [
            'patient_id' => $this->patient->id,
            'items' => [
                ['type' => 'test', 'id' => $this->testItem->id, 'quantity' => 2], // 10,000
                ['type' => 'package', 'id' => $this->packageItem->id, 'quantity' => 1] // 8,000
            ],
            // Requesting 10% discount on 18,000
            'discount_type' => 'percentage',
            'discount_value' => 10,
        ]);

        $response->assertRedirect();

        $invoice = Invoice::first();

        $this->assertNotNull($invoice);
        $this->assertEquals(18000.00, $invoice->subtotal);
        $this->assertEquals(16200.00, $invoice->total_amount); // 18000 - 10%
        $this->assertEquals(0, $invoice->paid_amount);
        $this->assertEquals('Unpaid', $invoice->status);
        $this->assertCount(2, $invoice->items);
    }

    public function test_receptionist_cannot_exceed_discount_limit()
    {
        $response = $this->actingAs($this->receptionistUser)->post('/invoices', [
            'patient_id' => $this->patient->id,
            'items' => [
                ['type' => 'test', 'id' => $this->testItem->id, 'quantity' => 1],
            ],
            'discount_type' => 'percentage',
            'discount_value' => 20, // Receptioinsts max is 15%
        ]);

        $response->assertSessionHasErrors('discount_value');
        $this->assertEquals(0, Invoice::count());
    }

    public function test_partial_payment_updates_invoice_status()
    {
        // 1. Create an invoice (e.g. Total 5000)
        $invoice = Invoice::create([
            'invoice_number' => 'INV-TEST-001',
            'patient_id' => $this->patient->id,
            'subtotal' => 5000,
            'total_amount' => 5000,
            'paid_amount' => 0,
            'status' => 'Unpaid',
            'created_by' => $this->adminUser->id
        ]);

        // 2. Make a partial payment of 2000
        $response = $this->actingAs($this->receptionistUser)->post("/invoices/{$invoice->id}/payments", [
            'amount' => 2000,
            'payment_method' => 'Cash',
            'notes' => 'Initial deposit'
        ]);

        $response->assertRedirect();

        $invoice->refresh();

        $this->assertEquals(2000, $invoice->paid_amount);
        $this->assertEquals('Partial', $invoice->status);
        $this->assertCount(1, $invoice->payments);
    }

    public function test_full_payment_marks_invoice_as_paid()
    {
        // 1. Create an invoice
        $invoice = Invoice::create([
            'invoice_number' => 'INV-TEST-002',
            'patient_id' => $this->patient->id,
            'subtotal' => 3000,
            'total_amount' => 3000,
            'paid_amount' => 0,
            'status' => 'Unpaid',
            'created_by' => $this->adminUser->id
        ]);

        // 2. Make a full payment
        $response = $this->actingAs($this->adminUser)->post("/invoices/{$invoice->id}/payments", [
            'amount' => 3000,
            'payment_method' => 'Card',
        ]);

        $invoice->refresh();

        $this->assertEquals(3000, $invoice->paid_amount);
        $this->assertEquals('Paid', $invoice->status);
    }

    public function test_payment_cannot_exceed_remaining_balance()
    {
        $invoice = Invoice::create([
            'invoice_number' => 'INV-TEST-003',
            'patient_id' => $this->patient->id,
            'subtotal' => 1000,
            'total_amount' => 1000,
            'paid_amount' => 0,
            'status' => 'Unpaid',
            'created_by' => $this->adminUser->id
        ]);

        // Try paying 1500
        $response = $this->actingAs($this->adminUser)->post("/invoices/{$invoice->id}/payments", [
            'amount' => 1500,
            'payment_method' => 'Cash',
        ]);

        // BillingService throws an Exception which the Controller catches and redirects back with 'error'
        $response->assertSessionHas('error');

        $invoice->refresh();
        $this->assertEquals(0, $invoice->paid_amount);
    }
}
