<?php

namespace App\Http\Controllers;

use App\Models\Reagent;
use App\Models\ReagentBatch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    /**
     * Display a listing of all stock movements.
     */
    public function index(Request $request)
    {
        $query = StockMovement::with(['reagent', 'batch', 'user'])->latest();

        // Filter by reagent
        if ($reagentId = $request->query('reagent_id')) {
            $query->where('reagent_id', $reagentId);
        }

        // Filter by movement type
        if ($type = $request->query('movement_type')) {
            $query->where('movement_type', $type);
        }

        // Filter by date range
        if ($startDate = $request->query('start_date')) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate = $request->query('end_date')) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $movements = $query->paginate(30)->withQueryString();
        $reagents = Reagent::orderBy('name')->get();

        return view('stock-movements.index', compact('movements', 'reagents'));
    }

    /**
     * Record usage of a specific reagent batch.
     */
    public function storeUsage(Request $request, Reagent $reagent, ReagentBatch $batch)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0.01|max:' . $batch->quantity,
            'reference_note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($reagent, $batch, $validated) {
            // Deduct from batch
            $batch->decrement('quantity', $validated['quantity']);

            // Log movement
            StockMovement::create([
                'reagent_id' => $reagent->id,
                'batch_id' => $batch->id,
                'user_id' => auth()->id() ?? 1,
                'movement_type' => StockMovement::TYPE_USAGE,
                'quantity' => -$validated['quantity'],
                'reference_note' => $validated['reference_note'] ?? 'Lab usage',
            ]);
        });

        return redirect()->back()->with('success', "Usage of {$validated['quantity']} {$batch->unit} recorded successfully.");
    }

    /**
     * Manually adjust stock for a specific reagent batch (add or deduct).
     */
    public function storeAdjustment(Request $request, Reagent $reagent, ReagentBatch $batch)
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:Add,Deduct',
            'quantity' => 'required|numeric|min:0.01',
            'reference_note' => 'required|string',
        ]);

        // If deducting, ensure we don't drop below 0
        if ($validated['adjustment_type'] === 'Deduct' && $validated['quantity'] > $batch->quantity) {
            return redirect()->back()->with('error', 'Cannot deduct more than the currently available batch quantity.');
        }

        DB::transaction(function () use ($reagent, $batch, $validated) {
            $adjustmentAmount = $validated['adjustment_type'] === 'Add' ? $validated['quantity'] : -$validated['quantity'];

            // Adjust batch
            if ($validated['adjustment_type'] === 'Add') {
                $batch->increment('quantity', $validated['quantity']);
            }
            else {
                $batch->decrement('quantity', $validated['quantity']);
            }

            // Log movement
            StockMovement::create([
                'reagent_id' => $reagent->id,
                'batch_id' => $batch->id,
                'user_id' => auth()->id() ?? 1,
                'movement_type' => StockMovement::TYPE_ADJUSTMENT,
                'quantity' => $adjustmentAmount,
                'reference_note' => $validated['reference_note'],
            ]);
        });

        return redirect()->back()->with('success', "Stock adjustment applied to batch {$batch->batch_number}.");
    }
}
