<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\CashEntry;
use App\Services\FinancialReportingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FinancialModuleTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $receptionistUser;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $recRole = Role::firstOrCreate(['name' => 'Receptionist']);

        $this->adminUser = User::factory()->create([
            'role_id' => $adminRole->id,
            'username' => 'admin_reports_' . uniqid(),
        ]);

        $this->receptionistUser = User::factory()->create([
            'role_id' => $recRole->id,
            'username' => 'rec_reports_' . uniqid(),
        ]);
    }

    public function test_financial_dashboard_loads_for_admin()
    {
        $response = $this->actingAs($this->adminUser)->get(route('financial-reports.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Financial Overview');
    }

    public function test_cash_entry_creation()
    {
        $response = $this->actingAs($this->receptionistUser)
            ->post(route('cash-entries.store'), [
            'type' => 'in',
            'category' => 'opening_balance',
            'amount' => 5000,
            'reason' => 'Morning start',
        ]);

        $response->assertRedirect(route('cash-entries.index'));

        $this->assertDatabaseHas('cash_entries', [
            'type' => 'in',
            'category' => 'opening_balance',
            'amount' => 5000,
            'user_id' => $this->receptionistUser->id,
        ]);
    }

    public function test_financial_reporting_service_calculations()
    {
        $patient = \App\Models\Patient::create([
            'mr_number' => 'MR-' . uniqid(),
            'name' => 'Test Patient',
            'age' => 30,
            'gender' => 'Male',
            'phone' => '1234567890',
            'address' => 'Test Address',
            'referring_doctor' => 'Self',
            'registration_date' => now(),
            'created_by' => $this->adminUser->id,
        ]);

        // 1. Add some invoices and payments
        $invoice = Invoice::create([
            'invoice_number' => 'INV-TEST-001',
            'patient_id' => $patient->id,
            'subtotal' => 2000,
            'discount_amount' => 200,
            'total_amount' => 1800,
            'paid_amount' => 1000,
            'status' => 'Partial',
            'created_by' => $this->adminUser->id,
        ]);

        Payment::create([
            'invoice_id' => $invoice->id,
            'patient_id' => $patient->id,
            'amount' => 1000,
            'payment_method' => 'Cash',
            'payment_date' => now(),
            'received_by' => $this->receptionistUser->id,
        ]);

        // 2. Add Cash Entries
        CashEntry::create([
            'amount' => 5000,
            'type' => 'in',
            'category' => 'opening_balance',
            'user_id' => $this->adminUser->id,
            'entry_date' => now(),
        ]);

        CashEntry::create([
            'amount' => 500,
            'type' => 'out',
            'category' => 'expense',
            'user_id' => $this->adminUser->id,
            'entry_date' => now(),
        ]);

        // 3. Test Service
        $service = new FinancialReportingService();
        $summary = $service->getLiveDailySummary(Carbon::today());

        $this->assertEquals(1, $summary['total_invoices']);
        $this->assertEquals(2000, $summary['total_revenue']);
        $this->assertEquals(200, $summary['total_discounts']);
        $this->assertEquals(1800, $summary['net_receivable']);

        // Expected Collections: 1000 (Invoice Cash)
        $this->assertEquals(1000, $summary['invoice_cash_received']);
        $this->assertEquals(1000, $summary['total_received']);
        $this->assertEquals(800, $summary['total_pending']); // 1800 - 1000

        // Cash Drawer: 5000(Opening) + 1000(Invoice) + 0(Misc In) - 500(Misc Out) = 5500
        $this->assertEquals(5000, $summary['opening_cash']);
        $this->assertEquals(500, $summary['cash_out']);
        $this->assertEquals(5500, $summary['calculated_cash_in_drawer']);
    }
}
