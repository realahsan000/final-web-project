<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reagent;
use App\Models\ReagentBatch;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReagentBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reagents = Reagent::all();
        if ($reagents->isEmpty()) {
            return;
        }

        // We will purposely create batches in different states for demonstrations.
        foreach ($reagents as $index => $reagent) {

            // Reagents 0..2 will have Expired items
            if ($index % 4 === 0) {
                ReagentBatch::create([
                    'reagent_id' => $reagent->id,
                    'batch_number' => 'B-' . strtoupper(Str::random(6)),
                    'manufacture_date' => Carbon::now()->subMonths(12),
                    'expiry_date' => Carbon::now()->subDays(rand(2, 45)),
                    'quantity' => rand(10, 50),
                    'unit' => $reagent->unit,
                    'supplier' => $reagent->supplier,
                ]);
            }

            // Reagents 1..3 will have Critical Items
            if ($index % 4 === 1) {
                ReagentBatch::create([
                    'reagent_id' => $reagent->id,
                    'batch_number' => 'B-' . strtoupper(Str::random(6)),
                    'manufacture_date' => Carbon::now()->subMonths(6),
                    'expiry_date' => Carbon::now()->addDays(rand(1, 6)), // <= 7
                    'quantity' => rand(20, 100),
                    'unit' => $reagent->unit,
                    'supplier' => $reagent->supplier,
                ]);
            }

            // Reagents 2..4 will have Expiring Soon items
            if ($index % 4 === 2) {
                ReagentBatch::create([
                    'reagent_id' => $reagent->id,
                    'batch_number' => 'B-' . strtoupper(Str::random(6)),
                    'manufacture_date' => Carbon::now()->subMonths(3),
                    'expiry_date' => Carbon::now()->addDays(rand(8, 28)), // <= 30
                    'quantity' => rand(30, 150),
                    'unit' => $reagent->unit,
                    'supplier' => $reagent->supplier,
                ]);
            }

            // All reagents get 1 Valid item to keep stock up
            ReagentBatch::create([
                'reagent_id' => $reagent->id,
                'batch_number' => 'B-' . strtoupper(Str::random(6)),
                'manufacture_date' => Carbon::now()->subDays(10),
                'expiry_date' => Carbon::now()->addMonths(rand(3, 12)),
                'quantity' => rand(100, 500),
                'unit' => $reagent->unit,
                'supplier' => $reagent->supplier,
            ]);
        }
    }
}
