<?php

namespace Tests\Feature;

use App\Models\Reagent;
use App\Models\ReagentBatch;
use App\Models\User;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpiryAlertTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::firstOrCreate(['name' => 'Admin']);
        $this->admin = User::factory()->create([
            'role_id' => $role->id,
            'username' => 'admin_r20_' . uniqid(),
        ]);
    }

    public function test_batch_expiry_status_is_calculated_correctly()
    {
        $reagent = Reagent::create([
            'name' => 'Expiry Calc',
            'item_code' => 'EXP-001',
            'quantity' => 0,
            'unit' => 'ml',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        // Valid
        $validBatch = ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B1',
            'quantity' => 10,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addDays(35),
        ]);
        $this->assertEquals(ReagentBatch::STATUS_VALID, $validBatch->expiry_status);

        // Expiring Soon
        $expiringBatch = ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B2',
            'quantity' => 10,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addDays(20),
        ]);
        $this->assertEquals(ReagentBatch::STATUS_EXPIRING_SOON, $expiringBatch->fresh()->expiry_status);

        // Critical
        $criticalBatch = ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B3',
            'quantity' => 10,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addDays(5),
        ]);
        $this->assertEquals(ReagentBatch::STATUS_CRITICAL, $criticalBatch->fresh()->expiry_status);

        // Expired
        $expiredBatch = ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B4',
            'quantity' => 10,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->subDays(2),
        ]);
        $this->assertEquals(ReagentBatch::STATUS_EXPIRED, $expiredBatch->fresh()->expiry_status);
    }

    public function test_reagent_quantity_only_sums_active_batches()
    {
        $reagent = Reagent::create([
            'name' => 'Sum Test',
            'item_code' => 'EXP-002',
            'quantity' => 0,
            'unit' => 'ml',
            'minimum_level' => 50,
            'last_updated' => now(),
        ]);

        // Add 100 valid
        ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B1',
            'quantity' => 100,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addDays(35),
        ]);

        $this->assertEquals(100, $reagent->fresh()->quantity);

        // Add 50 expired - it should NOT add to the quantity
        ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B2',
            'quantity' => 50,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->subDays(5),
        ]);

        $this->assertEquals(100, $reagent->fresh()->quantity);

        // Edit the valid one to be 150
        $validBatch = $reagent->batches()->valid()->first();
        $validBatch->update(['quantity' => 150]);

        $this->assertEquals(150, $reagent->fresh()->quantity);
        $this->assertEquals('Normal', $reagent->fresh()->stock_status); // Because 150 > 50 min
    }

    public function test_artisan_command_scans_and_updates_expiries()
    {
        $reagent = Reagent::create([
            'name' => 'Cmd Test',
            'item_code' => 'EXP-003',
            'quantity' => 0,
            'unit' => 'ml',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        // Let's create a batch that is valid...
        $batch = ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B1',
            'quantity' => 10,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addDays(40),
        ]);
        $this->assertEquals(ReagentBatch::STATUS_VALID, $batch->fresh()->expiry_status);

        // Now let's artificially change the date in DB to test the command "discovering" it
        // We avoid observer by using raw DB update
        \Illuminate\Support\Facades\DB::table('reagent_batches')->where('id', $batch->id)->update([
            'expiry_date' => Carbon::now()->subDays(1)
        ]);
        $this->assertEquals(ReagentBatch::STATUS_VALID, $batch->fresh()->expiry_status); // Still valid because we skipped observer

        $this->artisan('inventory:check-expiry-dates')
            ->expectsOutputToContain('Automated expiry date check completed.')
            ->assertSuccessful();

        $this->assertEquals(ReagentBatch::STATUS_EXPIRED, $batch->fresh()->expiry_status);
    }

    public function test_expiry_dashboard_loads_with_alerts()
    {
        $reagent = Reagent::create([
            'name' => 'Dash Test',
            'item_code' => 'EXP-004',
            'quantity' => 0,
            'unit' => 'ml',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);
        ReagentBatch::create([
            'reagent_id' => $reagent->id,
            'batch_number' => 'B1',
            'quantity' => 10,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addDays(5),
        ]);

        $response = $this->actingAs($this->admin)->get(route('expiry-alerts.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Expiry Alerts');
        $response->assertSee('B1');
    }

    public function test_nested_reagent_batch_crud_operations()
    {
        $reagent = Reagent::create([
            'name' => 'CRUD Test',
            'item_code' => 'EXP-005',
            'quantity' => 0,
            'unit' => 'ml',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        // Create
        $response = $this->actingAs($this->admin)->post(route('reagents.batches.store', $reagent), [
            'batch_number' => 'TC-101',
            'quantity' => 50,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addMonths(6)->format('Y-m-d')
        ]);
        $response->assertRedirect(route('reagents.edit', $reagent));
        $this->assertDatabaseHas('reagent_batches', ['batch_number' => 'TC-101']);

        // Edit
        $batch = ReagentBatch::first();
        $response = $this->actingAs($this->admin)->put(route('reagents.batches.update', [$reagent, $batch]), [
            'batch_number' => 'TC-101-UPDATED',
            'quantity' => 100,
            'unit' => 'ml',
            'expiry_date' => Carbon::now()->addMonths(6)->format('Y-m-d')
        ]);
        $this->assertDatabaseHas('reagent_batches', ['batch_number' => 'TC-101-UPDATED']);

        // Delete
        $response = $this->actingAs($this->admin)->delete(route('reagents.batches.destroy', [$reagent, $batch]));
        $this->assertDatabaseMissing('reagent_batches', ['batch_number' => 'TC-101-UPDATED']);
    }
}
