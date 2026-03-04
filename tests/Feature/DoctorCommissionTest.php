<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Test;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DoctorCommissionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Doctor $percentDoctor;
    protected Doctor $fixedDoctor;
    protected Patient $patient;
    protected Test $testItem;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role_id' => 1]); // Admin
        
        $this->percentDoctor = Doctor::create([
            'doctor_name'      => 'Dr. Percentage',
            'commission_type'  => 'percentage',
            'commission_value' => 20, // 20%
            'status'           => 'active',
        ]);
        
        $this->fixedDoctor = Doctor::create([
            'doctor_name'      => 'Dr. Fixed',
            'commission_type'  => 'fixed',
            'commission_value' => 500, // 500 fixed
            'status'           => 'active',
        ]);

        $this->testItem = Test::factory()->create([
            'name'  => 'CBC',
            'price' => 2000,
        ]);
    }

    public function test_commission_is_auto_generated_for_percentage_doctor()
    {
        $patient = Patient::factory()->create([
            'doctor_id' => $this->percentDoctor->id,
            'created_by'=> $this->admin->id,
        ]);

        $billingService = app(BillingService::class);
        $invoice = $billingService->createInvoice($patient->id, [
            ['test_id' => $this->testItem->id, 'price' => 2000]
        ], 'none', 0, 0);

        // 20% of 2000 = 400
        $this->assertDatabaseHas('doctor_commissions', [
            'doctor_id'         => $this->percentDoctor->id,
            'patient_id'        => $patient->id,
            'invoice_id'        => $invoice->id,
            'invoice_amount'    => 2000.00,
            'commission_amount' => 400.00,
            'status'            => 'pending',
        ]);
    }

    public function test_commission_is_auto_generated_for_fixed_doctor()
    {
        $patient = Patient::factory()->create([
            'doctor_id' => $this->fixedDoctor->id,
            'created_by'=> $this->admin->id,
        ]);

        $billingService = app(BillingService::class);
        $invoice = $billingService->createInvoice($patient->id, [
            ['test_id' => $this->testItem->id, 'price' => 2000]
        ], 'none', 0, 0);

        // Fixed 500
        $this->assertDatabaseHas('doctor_commissions', [
            'doctor_id'         => $this->fixedDoctor->id,
            'patient_id'        => $patient->id,
            'invoice_id'        => $invoice->id,
            'invoice_amount'    => 2000.00,
            'commission_amount' => 500.00,
            'status'            => 'pending',
        ]);
    }

    public function test_commission_is_not_generated_if_no_doctor_linked()
    {
        $patient = Patient::factory()->create([
            'doctor_id' => null, // No doctor
            'created_by'=> $this->admin->id,
        ]);

        $billingService = app(BillingService::class);
        $invoice = $billingService->createInvoice($patient->id, [
            ['test_id' => $this->testItem->id, 'price' => 2000]
        ], 'none', 0, 0);

        $this->assertDatabaseMissing('doctor_commissions', [
            'invoice_id' => $invoice->id,
        ]);
    }

    public function test_admin_can_mark_commission_as_paid()
    {
        $patient = Patient::factory()->create([
            'doctor_id' => $this->percentDoctor->id,
            'created_by'=> $this->admin->id,
        ]);

        $billingService = app(BillingService::class);
        $invoice = $billingService->createInvoice($patient->id, [
            ['test_id' => $this->testItem->id, 'price' => 2000]
        ], 'none', 0, 0);

        $commission = $invoice->commission;
        $this->assertNotNull($commission);

        $response = $this->actingAs($this->admin)->patch(route('commissions.pay', $commission));

        $response->assertRedirect();
        
        $this->assertDatabaseHas('doctor_commissions', [
            'id'     => $commission->id,
            'status' => 'paid',
        ]);
        
        $this->assertNotNull($commission->fresh()->paid_at);
    }
}
