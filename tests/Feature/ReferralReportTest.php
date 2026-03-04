<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\DoctorCommission;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class ReferralReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $receptionist;
    protected Doctor $doctor1;
    protected Doctor $doctor2;

    protected function setUp(): void
    {
        parent::setUp();
        
        $adminRole = Role::create(['name' => 'Admin']);
        $receptionistRole = Role::create(['name' => 'Receptionist']);

        $this->admin = User::factory()->create(['role_id' => $adminRole->id, 'username' => 'admin_test_1']); // Admin
        $this->receptionist = User::factory()->create(['role_id' => $receptionistRole->id, 'username' => 'receptionist_test_1']); // Receptionist

        $this->doctor1 = Doctor::create(['doctor_name' => 'Dr. Alpha', 'status' => 'active', 'commission_type' => 'percentage', 'commission_value' => '10']);
        $this->doctor2 = Doctor::create(['doctor_name' => 'Dr. Beta', 'status' => 'active', 'commission_type' => 'fixed', 'commission_value' => '500']);
    }

    public function test_only_admin_can_access_referral_reports()
    {
        $response = $this->actingAs($this->receptionist)->get(route('referral-report.index'));
        $response->assertStatus(302); // Redirects to login/dashboard because of AdminMiddleware

        $responseAdmin = $this->actingAs($this->admin)->get(route('referral-report.index'));
        $responseAdmin->assertStatus(200);
    }

    public function test_overview_calculates_correct_totals_grouped_by_doctor()
    {
        // Setup some data
        $patient1 = Patient::create(['name' => 'John', 'mr_number' => 'MR-1', 'age' => 20, 'gender' => 'Male', 'phone' => '03001234567', 'referring_doctor' => '', 'doctor_id' => $this->doctor1->id, 'created_by' => $this->admin->id]);
        $patient2 = Patient::create(['name' => 'Jane', 'mr_number' => 'MR-2', 'age' => 30, 'gender' => 'Female', 'phone' => '03001234568', 'referring_doctor' => '', 'doctor_id' => $this->doctor1->id, 'created_by' => $this->admin->id]);
        $patient3 = Patient::create(['name' => 'Alice', 'mr_number' => 'MR-3', 'age' => 40, 'gender' => 'Female', 'phone' => '03001234569', 'referring_doctor' => '', 'doctor_id' => $this->doctor2->id, 'created_by' => $this->admin->id]);
        
        $invoice1 = Invoice::create(['patient_id' => $patient1->id, 'invoice_number' => 'INV-1', 'subtotal' => 1000, 'total_amount' => 1000, 'paid_amount' => 1000, 'status' => 'Paid', 'created_by' => $this->admin->id]);
        $invoice2 = Invoice::create(['patient_id' => $patient2->id, 'invoice_number' => 'INV-2', 'subtotal' => 2000, 'total_amount' => 2000, 'paid_amount' => 2000, 'status' => 'Paid', 'created_by' => $this->admin->id]);
        $invoice3 = Invoice::create(['patient_id' => $patient3->id, 'invoice_number' => 'INV-3', 'subtotal' => 5000, 'total_amount' => 5000, 'paid_amount' => 5000, 'status' => 'Paid', 'created_by' => $this->admin->id]);

        // Dr Alpha Commissions
        DoctorCommission::create([
            'doctor_id' => $this->doctor1->id, 'patient_id' => $patient1->id, 'invoice_id' => $invoice1->id,
            'invoice_amount' => 1000, 'commission_amount' => 200, 'status' => 'paid', 'created_at' => now()
        ]);
        DoctorCommission::create([
            'doctor_id' => $this->doctor1->id, 'patient_id' => $patient2->id, 'invoice_id' => $invoice2->id,
            'invoice_amount' => 2000, 'commission_amount' => 400, 'status' => 'pending', 'created_at' => now()
        ]);

        // Dr Beta Commissions
        DoctorCommission::create([
            'doctor_id' => $this->doctor2->id, 'patient_id' => $patient3->id, 'invoice_id' => $invoice3->id,
            'invoice_amount' => 5000, 'commission_amount' => 1000, 'status' => 'pending', 'created_at' => now()
        ]);

        $response = $this->actingAs($this->admin)->get(route('referral-report.index'));
        
        // Check Top Level Summary stats pass to view correctly
        $response->assertViewHas('totalRevenue', 8000.0);
        $response->assertViewHas('totalLiability', 1600.0);
        
        // Check doctor grouping logic mapped correctly
        $referrals = $response->original->getData()['referrals'];
        
        $drAlphaData = $referrals->where('doctor_id', $this->doctor1->id)->first();
        $this->assertEquals(2, $drAlphaData->total_patients);
        $this->assertEquals(3000, $drAlphaData->total_revenue);
        $this->assertEquals(600, $drAlphaData->total_commission);
        $this->assertEquals(200, $drAlphaData->paid_commission);
        $this->assertEquals(400, $drAlphaData->pending_commission);
    }

    public function test_detailed_view_shows_specific_doctor_invoices()
    {
        $patient1 = Patient::create(['name' => 'John Doe', 'mr_number' => 'MR-1', 'age' => 20, 'gender' => 'Male', 'phone' => '03001234567', 'referring_doctor' => '', 'doctor_id' => $this->doctor1->id, 'created_by' => $this->admin->id]);
        $invoice1 = Invoice::create(['patient_id' => $patient1->id, 'invoice_number' => 'INV-1', 'subtotal' => 1000, 'total_amount' => 1000, 'paid_amount' => 1000, 'status' => 'Paid', 'created_by' => $this->admin->id, 'created_at' => now()]);
        
        DoctorCommission::create([
            'doctor_id' => $this->doctor1->id, 'patient_id' => $patient1->id, 'invoice_id' => $invoice1->id,
            'invoice_amount' => 1000, 'commission_amount' => 200, 'status' => 'paid', 'paid_at' => now(), 'created_at' => now()
        ]);



        $response = $this->actingAs($this->admin)->get(route('referral-report.show', $this->doctor1->id));
        $response->assertStatus(200);
        
        $response->assertSee('John Doe'); // Ensure patient name is visible
        $response->assertViewHas('totalRevenue', 1000.0);
    }

    public function test_pdf_export_downloads_stream()
    {
        // Add fake commission to ensure PDF compiler doesn't throw errors on empty loops
        $patient = Patient::create(['name' => 'Jane', 'mr_number' => 'MR-2', 'age' => 30, 'gender' => 'Female', 'phone' => '03001234568', 'referring_doctor' => '', 'doctor_id' => $this->doctor1->id, 'created_by' => $this->admin->id]);
        $invoice = Invoice::create(['patient_id' => $patient->id, 'invoice_number' => 'INV-2', 'subtotal' => 100, 'total_amount' => 100, 'paid_amount' => 100, 'status' => 'Paid', 'created_by' => $this->admin->id]);
        DoctorCommission::create([
            'doctor_id' => $this->doctor1->id, 'patient_id' => $patient->id, 'invoice_id' => $invoice->id,
            'invoice_amount' => 100, 'commission_amount' => 20, 'status' => 'pending'
        ]);

        // Overview PDF
        $response = $this->actingAs($this->admin)->get(route('referral-report.export'));
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');

        // Detail PDF
        $responseDetail = $this->actingAs($this->admin)->get(route('referral-report.export', ['doctor_id' => $this->doctor1->id]));
        $responseDetail->assertStatus(200);
        $responseDetail->assertHeader('content-type', 'application/pdf');
    }
}
