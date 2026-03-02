<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExpenseModuleTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $receptionistUser;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Prevent Storage during testing
        Storage::fake('public');

        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $recRole = Role::firstOrCreate(['name' => 'Receptionist']);

        $this->adminUser = User::factory()->create([
            'role_id' => $adminRole->id,
            'username' => 'admin_test_' . uniqid(),
            'name' => 'Test Admin',
        ]);

        $this->receptionistUser = User::factory()->create([
            'role_id' => $recRole->id,
            'username' => 'rec_test_' . uniqid(),
            'name' => 'Test Receptionist',
        ]);

        $this->category = ExpenseCategory::create([
            'name' => 'Test Equipment',
            'description' => 'Cost of lab machinery',
            'is_active' => true,
        ]);
    }

    public function test_expenses_list_loads_for_authenticated_users()
    {
        $response = $this->actingAs($this->receptionistUser)->get(route('expenses.index'));

        $response->assertStatus(200);
        $response->assertSee('Laboratory Expense Ledger');
        $response->assertSee('Test Equipment'); // Ensure filter options load
    }

    public function test_small_expense_auto_approves()
    {
        // 5000 is our threshold in ExpenseService
        $response = $this->actingAs($this->receptionistUser)->post(route('expenses.store'), [
            'expense_category_id' => $this->category->id,
            'title' => 'Small Syringe Buy',
            'amount' => 4000,
            'payment_method' => 'Cash',
            'expense_date' => Carbon::today()->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('expenses.index'));

        $this->assertDatabaseHas('expenses', [
            'title' => 'Small Syringe Buy',
            'amount' => 4000,
            'status' => 'Approved', // Auto-approved via threshold logic
            'user_id' => $this->receptionistUser->id
        ]);
    }

    public function test_large_expense_requires_approval()
    {
        $response = $this->actingAs($this->receptionistUser)->post(route('expenses.store'), [
            'expense_category_id' => $this->category->id,
            'title' => 'New Microscope',
            'amount' => 150000,
            'payment_method' => 'Bank',
            'expense_date' => Carbon::today()->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('expenses.index'));

        $this->assertDatabaseHas('expenses', [
            'title' => 'New Microscope',
            'amount' => 150000,
            'status' => 'Pending', // Exceeds threshold, requires Admin
            'user_id' => $this->receptionistUser->id
        ]);
    }

    public function test_admin_can_approve_pending_expense()
    {
        $expense = Expense::create([
            'expense_category_id' => $this->category->id,
            'title' => 'Pending Expense',
            'amount' => 20000,
            'payment_method' => 'Bank',
            'expense_date' => Carbon::today(),
            'user_id' => $this->receptionistUser->id,
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('expenses.approve', $expense));

        $response->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'status' => 'Approved',
            'approved_by' => $this->adminUser->id,
        ]);
    }
}
