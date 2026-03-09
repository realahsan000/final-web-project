<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Reagent;
use App\Services\LowStockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LowStockAlertTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $this->adminUser = User::factory()->create([
            'role_id' => $adminRole->id,
            'username' => 'admin_r19_' . uniqid(),
        ]);
    }

    // ─── Stock Status Calculation ───────────────────────────

    public function test_reagent_normal_stock_status()
    {
        $reagent = Reagent::create([
            'name' => 'Test Reagent Normal',
            'item_code' => 'TST-001',
            'quantity' => 100,
            'unit' => 'Pieces',
            'minimum_level' => 50,
            'last_updated' => now(),
        ]);

        $this->assertEquals('Normal', $reagent->stock_status);
        $this->assertFalse($reagent->isLowStock());
    }

    public function test_reagent_low_stock_status()
    {
        $reagent = Reagent::create([
            'name' => 'Test Reagent Low',
            'item_code' => 'TST-002',
            'quantity' => 8,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        $this->assertEquals('Low', $reagent->stock_status);
        $this->assertTrue($reagent->isLowStock());
        $this->assertFalse($reagent->isCritical());
    }

    public function test_reagent_critical_stock_status()
    {
        $reagent = Reagent::create([
            'name' => 'Test Reagent Critical',
            'item_code' => 'TST-003',
            'quantity' => 2,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        $this->assertEquals('Critical', $reagent->stock_status);
        $this->assertTrue($reagent->isLowStock());
        $this->assertTrue($reagent->isCritical());
    }

    public function test_stock_status_updates_on_quantity_change()
    {
        $reagent = Reagent::create([
            'name' => 'Test Reagent Update',
            'item_code' => 'TST-004',
            'quantity' => 100,
            'unit' => 'Pieces',
            'minimum_level' => 50,
            'last_updated' => now(),
        ]);

        $this->assertEquals('Normal', $reagent->stock_status);

        // Reduce quantity below minimum
        $reagent->update(['quantity' => 5]);
        $reagent->refresh();

        $this->assertEquals('Critical', $reagent->stock_status);
    }

    public function test_stock_deficit_attribute()
    {
        $reagent = Reagent::create([
            'name' => 'Test Deficit',
            'item_code' => 'TST-005',
            'quantity' => 3,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        $this->assertEquals(7, $reagent->stock_deficit);
    }

    // ─── CRUD Operations ────────────────────────────────────

    public function test_reagent_index_page_loads()
    {
        $response = $this->actingAs($this->adminUser)->get(route('reagents.index'));
        $response->assertStatus(200);
        $response->assertSee('Inventory');
    }

    public function test_reagent_create_page_loads()
    {
        $response = $this->actingAs($this->adminUser)->get(route('reagents.create'));
        $response->assertStatus(200);
        $response->assertSee('Add Reagent');
    }

    public function test_reagent_can_be_stored()
    {
        $response = $this->actingAs($this->adminUser)->post(route('reagents.store'), [
            'name' => 'New Test Reagent',
            'item_code' => 'TST-NEW-001',
            'category' => 'Reagent',
            'quantity' => 25,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'supplier' => 'Test Supplier',
        ]);

        $response->assertRedirect(route('reagents.index'));
        $this->assertDatabaseHas('reagents', [
            'name' => 'New Test Reagent',
            'item_code' => 'TST-NEW-001',
            'stock_status' => 'Normal',
        ]);
    }

    public function test_reagent_edit_page_loads()
    {
        $reagent = Reagent::create([
            'name' => 'Edit Test',
            'item_code' => 'TST-EDIT',
            'quantity' => 50,
            'unit' => 'Pieces',
            'minimum_level' => 20,
            'last_updated' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('reagents.edit', $reagent));
        $response->assertStatus(200);
        $response->assertSee('Edit Reagent');
    }

    public function test_reagent_can_be_updated()
    {
        $reagent = Reagent::create([
            'name' => 'Update Test',
            'item_code' => 'TST-UPD',
            'quantity' => 50,
            'unit' => 'Pieces',
            'minimum_level' => 20,
            'last_updated' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)->put(route('reagents.update', $reagent), [
            'name' => 'Updated Reagent',
            'item_code' => 'TST-UPD',
            'quantity' => 5,
            'unit' => 'Pieces',
            'minimum_level' => 20,
        ]);

        $response->assertRedirect(route('reagents.index'));
        $reagent->refresh();
        $this->assertEquals('Updated Reagent', $reagent->name);
        $this->assertEquals('Critical', $reagent->stock_status);
    }

    public function test_reagent_can_be_deleted()
    {
        $reagent = Reagent::create([
            'name' => 'Delete Test',
            'item_code' => 'TST-DEL',
            'quantity' => 50,
            'unit' => 'Pieces',
            'minimum_level' => 20,
            'last_updated' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)->delete(route('reagents.destroy', $reagent));
        $response->assertRedirect(route('reagents.index'));
        $this->assertDatabaseMissing('reagents', ['id' => $reagent->id]);
    }

    public function test_quick_stock_update()
    {
        $reagent = Reagent::create([
            'name' => 'Quick Update Test',
            'item_code' => 'TST-QCK',
            'quantity' => 50,
            'unit' => 'Pieces',
            'minimum_level' => 20,
            'last_updated' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)->patch(route('reagents.update-stock', $reagent), [
            'quantity' => 5,
        ]);

        $response->assertRedirect();
        $reagent->refresh();
        $this->assertEquals(5, $reagent->quantity);
        $this->assertEquals('Critical', $reagent->stock_status);
    }

    // ─── Low Stock Dashboard & Report ───────────────────────

    public function test_low_stock_dashboard_loads()
    {
        $response = $this->actingAs($this->adminUser)->get(route('low-stock.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Low Stock Alerts');
    }

    public function test_low_stock_report_loads()
    {
        $response = $this->actingAs($this->adminUser)->get(route('low-stock.report'));
        $response->assertStatus(200);
        $response->assertSee('Low Stock Report');
    }

    // ─── Service Tests ──────────────────────────────────────

    public function test_low_stock_service_summary()
    {
        Reagent::create([
            'name' => 'Normal Item',
            'item_code' => 'SVC-001',
            'quantity' => 100,
            'unit' => 'Pieces',
            'minimum_level' => 20,
            'last_updated' => now(),
        ]);

        Reagent::create([
            'name' => 'Low Item',
            'item_code' => 'SVC-002',
            'quantity' => 8,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        Reagent::create([
            'name' => 'Critical Item',
            'item_code' => 'SVC-003',
            'quantity' => 1,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        $service = new LowStockService();
        $summary = $service->getDashboardSummary();

        $this->assertEquals(3, $summary['total_items']);
        $this->assertEquals(1, $summary['low_stock_count']);
        $this->assertEquals(1, $summary['critical_count']);
        $this->assertEquals(1, $summary['normal_count']);
    }

    public function test_low_stock_service_scan()
    {
        $reagent = Reagent::create([
            'name' => 'Scan Test',
            'item_code' => 'SCN-001',
            'quantity' => 5,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        // Force a wrong status
        $reagent->update(['stock_status' => 'Normal']);
        $reagent->saveQuietly();

        $service = new LowStockService();
        $result = $service->scanAllInventory();

        $this->assertEquals(1, $result['total_scanned']);
    }

    // ─── Artisan Command ────────────────────────────────────

    public function test_check_low_stock_command()
    {
        Reagent::create([
            'name' => 'Command Test',
            'item_code' => 'CMD-001',
            'quantity' => 2,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        $this->artisan('inventory:check-low-stock')
            ->expectsOutput('Scanning inventory for low stock items...')
            ->assertExitCode(0);
    }

    // ─── Dashboard Widget ───────────────────────────────────

    public function test_dashboard_shows_low_stock_widget()
    {
        Reagent::create([
            'name' => 'Dashboard Widget Test',
            'item_code' => 'DSH-001',
            'quantity' => 2,
            'unit' => 'Kits',
            'minimum_level' => 10,
            'last_updated' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Inventory Alerts');
    }
}
