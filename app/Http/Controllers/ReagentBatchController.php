<?php

namespace App\Http\Controllers;

use App\Models\Reagent;
use App\Models\ReagentBatch;
use Illuminate\Http\Request;

class ReagentBatchController extends Controller
{
    /**
     * Show the form for creating a new batch under a reagent.
     */
    public function create(Reagent $reagent)
    {
        return view('reagents.batches.create', compact('reagent'));
    }

    /**
     * Store a newly created batch.
     */
    public function store(Request $request, Reagent $reagent)
    {
        $validated = $request->validate([
            'batch_number' => 'required|string|max:255',
            'purchase_date' => 'nullable|date',
            'manufacture_date' => 'nullable|date',
            'expiry_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'supplier' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $reagent) {
            $batch = new ReagentBatch($validated);
            $reagent->batches()->save($batch);

            // Log "Stock In" movement
            \App\Models\StockMovement::create([
                'reagent_id' => $reagent->id,
                'batch_id' => $batch->id,
                'user_id' => auth()->id() ?? 1, // Fallback for tests if needed
                'movement_type' => \App\Models\StockMovement::TYPE_STOCK_IN,
                'quantity' => $batch->quantity,
                'reference_note' => ($validated['invoice_number'] ?? null) ? 'Invoice: ' . $validated['invoice_number'] : 'Initial Stock In',
            ]);
        });

        return redirect()->route('reagents.edit', $reagent)
            ->with('success', 'Batch added successfully and Stock In movement logged.');
    }

    /**
     * Show the form for editing the specified batch.
     */
    public function edit(Reagent $reagent, ReagentBatch $batch)
    {
        return view('reagents.batches.edit', compact('reagent', 'batch'));
    }

    /**
     * Update the specified batch.
     */
    public function update(Request $request, Reagent $reagent, ReagentBatch $batch)
    {
        $validated = $request->validate([
            'batch_number' => 'required|string|max:255',
            'purchase_date' => 'nullable|date',
            'manufacture_date' => 'nullable|date',
            'expiry_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'supplier' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        $batch->update($validated);

        return redirect()->route('reagents.edit', $reagent)
            ->with('success', 'Batch updated successfully.');
    }

    /**
     * Remove the specified batch.
     */
    public function destroy(Reagent $reagent, ReagentBatch $batch)
    {
        $batch->delete();

        return redirect()->route('reagents.edit', $reagent)
            ->with('success', 'Batch deleted successfully.');
    }
}
