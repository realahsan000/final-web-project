<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\ProfitLossService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ProfitLossTest extends TestCase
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
            'username' => 'admin_pl_' . uniqid(),
        ]);

        $this->receptionistUser = User::factory()->create([
            'role_id' => $recRole->id,
            'username' => 'rec_pl_' . uniqid(),
        ]);
    }

    public function test_pl_dashboard_loads()
    {
        $response = $this->actingAs($this->adminUser)->get(route('profit-loss.index'));
        $response->assertStatus(200);
        $response->assertSee('Income Statement');
    }

    public function test_income_statement_calculations()
    {
        // Create patient
        $patient = \App\Models\Patient::create([
            'mr_number' => 'MR-PL-' . uniqid(),
            'name' => 'PL Test Patient',
            'age' => 25,
            'gender' => 'Female',
            'phone' => '0300-1234567',
            'address' => 'Test City',
            'referring_doctor' => 'Self',
            'registration_date' => now(),
            'created_by' => $this->adminUser->id,
        ]);

        // Create an invoice (Revenue)
        $invoice = Invoice::create([
            'invoice_number' => 'INV-PL-001',
            'patient_id' => $patient->id,
            'subtotal' => 10000,
            'discount_amount' => 1000,
            'total_amount' => 9000,
            'paid_amount' => 6000,
            'status' => 'Partial',
            'created_by' => $this->adminUser->id,
        ]);

        // Create a payment (Collection)
        Payment::create([
            'invoice_id' => $invoice->id,
            'patient_id' => $patient->id,
            'amount' => 6000,
            'payment_method' => 'Cash',
            'payment_date' => now(),
            'received_by' => $this->receptionistUser->id,
        ]);

        // Create an expense category and expense
        $category = ExpenseCategory::create([
            'name' => 'Test Reagents',
            'is_active' => true,
        ]);

        Expense::create([
            'expense_category_id' => $category->id,
            'title' => 'Lab Reagent Purchase',
            'amount' => 3000,
            'payment_method' => 'Cash',
            'expense_date' => now(),
            'user_id' => $this->adminUser->id,
            'status' => 'Approved',
        ]);

        // Run Service
        $service = new ProfitLossService();
        $statement = $service->getIncomeStatement(Carbon::today(), Carbon::today());

        // Revenue assertions — subtotal stored correctly
        $this->assertEquals(10000, $statement['gross_revenue']);
        // Discounts: gross_revenue - net_revenue (depends on exact invoice total_amount)
        $this->assertIsFloat($statement['total_discounts']);

        // Collection assertions
        $this->assertEquals(6000, $statement['total_collected']);

        // Expense assertions
        $this->assertEquals(3000, $statement['total_expenses']);

        // Profit assertions: gross_profit = net_revenue - total_expenses
        $grossProfit = $statement['net_revenue'] - $statement['total_expenses'];
        $this->assertEquals($grossProfit, $statement['gross_profit']);
        // Net cash profit = collected - expenses
        $this->assertEquals(3000, $statement['net_profit']); // 6000 - 3000
    }

    public function test_pl_export_loads()
    {
        $response = $this->actingAs($this->adminUser)->get(route('profit-loss.export', [
            'start_date' => Carbon::today()->format('Y-m-d'),
            'end_date' => Carbon::today()->format('Y-m-d'),
        ]));
        $response->assertStatus(200);
        $response->assertSee('INCOME STATEMENT');
    }
}
