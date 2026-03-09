<?php

namespace Tests\Feature;

use App\Models\Reagent;
use App\Models\ReagentBatch;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = \App\Models\Role::firstOrCreate(['name' => 'Admin']);

        $this->admin = User::factory()->create([
            'role_id' => $adminRole->id,
            'username' => 'admin_stock_' . uniqid()
        ]);
        $this->actingAs($this->admin);
    }

    private function createReagent($overrides = [])
    {
        return Reagent::create(array_merge([
            'name' => 'Test Reagent ' . uniqid(),
            'item_code' => 'TR-' . uniqid(),
            'category' => 'Chemistry',
            'unit' => 'ml',
            'quantity' => 0,
            'threshold_quantity' => 10,
            'is_active' => true,
        ], $overrides));
    }

    private function createBatch($reagentId, $overrides = [])
    {
        return ReagentBatch::create(array_merge([
            'reagent_id' => $reagentId,
            'batch_number' => 'BATCH-' . uniqid(),
            'quantity' => 50,
            'unit' => 'ml',
            'expiry_date' => now()->addYear(),
            'status' => 'Available',
        ], $overrides));
    }

    public function test_creating_batch_logs_stock_in_movement()
    {
        $reagent = $this->createReagent(['quantity' => 0]);

        $response = $this->post(route('reagents.batches.store', $reagent), [
            'batch_number' => 'BATCH-XX',
            'expiry_date' => now()->addYear()->format('Y-m-d'),
            'quantity' => 50,
            'unit' => 'ml',
            'invoice_number' => 'INV-2023-XX',
        ]);

        $response->assertRedirect(route('reagents.edit', $reagent));

        $this->assertDatabaseHas('reagent_batches', [
            'batch_number' => 'BATCH-XX',
            'quantity' => 50,
            'invoice_number' => 'INV-2023-XX',
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'reagent_id' => $reagent->id,
            'movement_type' => StockMovement::TYPE_STOCK_IN,
            'quantity' => 50,
            'reference_note' => 'Invoice: INV-2023-XX',
        ]);
    }

    public function test_recording_usage_deducts_from_batch_and_logs_movement()
    {
        $reagent = $this->createReagent(['quantity' => 100]);
        $batch = $this->createBatch($reagent->id, ['quantity' => 100]);

        $response = $this->post(route('reagents.batches.usage', [$reagent, $batch]), [
            'quantity' => 15.5,
            'reference_note' => 'Daily Test Run',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reagent_batches', [
            'id' => $batch->id,
            'quantity' => 84.5, // 100 - 15.5
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'batch_id' => $batch->id,
            'movement_type' => StockMovement::TYPE_USAGE,
            'quantity' => -15.5,
            'reference_note' => 'Daily Test Run',
        ]);
    }

    public function test_cannot_record_usage_exceeding_batch_quantity()
    {
        $reagent = $this->createReagent(['quantity' => 10]);
        $batch = $this->createBatch($reagent->id, ['quantity' => 10]);

        $response = $this->post(route('reagents.batches.usage', [$reagent, $batch]), [
            'quantity' => 15, // more than 10
            'reference_note' => 'Exceeding test',
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertEquals(10, $batch->fresh()->quantity); // unchanged
    }

    public function test_adjusting_stock_adds_quantity_and_logs_movement()
    {
        $reagent = $this->createReagent(['quantity' => 50]);
        $batch = $this->createBatch($reagent->id, ['quantity' => 50]);

        $response = $this->post(route('reagents.batches.adjust', [$reagent, $batch]), [
            'adjustment_type' => 'Add',
            'quantity' => 5,
            'reference_note' => 'Found extra box',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reagent_batches', [
            'id' => $batch->id,
            'quantity' => 55, // 50 + 5
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'batch_id' => $batch->id,
            'movement_type' => StockMovement::TYPE_ADJUSTMENT,
            'quantity' => 5,
            'reference_note' => 'Found extra box',
        ]);
    }

    public function test_adjusting_stock_deducts_quantity_and_logs_movement()
    {
        $reagent = $this->createReagent(['quantity' => 50]);
        $batch = $this->createBatch($reagent->id, ['quantity' => 50]);

        $response = $this->post(route('reagents.batches.adjust', [$reagent, $batch]), [
            'adjustment_type' => 'Deduct',
            'quantity' => 10,
            'reference_note' => 'Spillage',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('reagent_batches', [
            'id' => $batch->id,
            'quantity' => 40, // 50 - 10
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'batch_id' => $batch->id,
            'movement_type' => StockMovement::TYPE_ADJUSTMENT,
            'quantity' => -10,
            'reference_note' => 'Spillage',
        ]);
    }

    public function test_toggling_reagent_active_status()
    {
        $reagent = $this->createReagent(['is_active' => true]);

        $response = $this->patch(route('reagents.toggle-status', $reagent));

        $response->assertSessionHas('success');
        $this->assertFalse((bool)$reagent->fresh()->is_active);

        // Toggle back
        $this->patch(route('reagents.toggle-status', $reagent));
        $this->assertTrue((bool)$reagent->fresh()->is_active);
    }

    public function test_history_page_loads_and_filters()
    {
        $reagent = $this->createReagent();

        StockMovement::create([
            'reagent_id' => $reagent->id,
            'user_id' => $this->admin->id,
            'movement_type' => StockMovement::TYPE_USAGE,
            'quantity' => -5,
            'reference_note' => 'Lab Test XYZ',
            'created_at' => now()->subDays(2),
        ]);

        $response = $this->get(route('stock-movements.index'));
        $response->assertStatus(200);
        $response->assertSee('Lab Test XYZ');

        // Filter by specific type
        $filterResponse = $this->get(route('stock-movements.index', ['movement_type' => StockMovement::TYPE_STOCK_IN]));
        $filterResponse->assertDontSee('Lab Test XYZ');
    }
}
