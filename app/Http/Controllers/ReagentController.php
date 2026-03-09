<?php

namespace App\Http\Controllers;

use App\Models\Reagent;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ReagentController extends Controller
{
    /**
     * Display a listing of all reagents.
     */
    public function index(Request $request): View
    {
        $query = Reagent::query();

        // Search
        if ($search = $request->query('search')) {
            $query->where(function (\Illuminate\Database\Eloquent\Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        // Status filter
        if ($status = $request->query('status')) {
            $query->where('stock_status', $status);
        }

        $reagents = $query->orderByRaw("CASE stock_status WHEN 'Critical' THEN 1 WHEN 'Low' THEN 2 WHEN 'Normal' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        // Stats
        $totalItems = Reagent::active()->count();
        $lowStockItems = Reagent::active()->where('stock_status', Reagent::STATUS_LOW)->count();
        $criticalItems = Reagent::active()->where('stock_status', Reagent::STATUS_CRITICAL)->count();
        $normalItems = Reagent::active()->where('stock_status', Reagent::STATUS_NORMAL)->count();

        // Get unique categories for filter dropdown
        $categories = Reagent::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('reagents.index', compact(
            'reagents', 'totalItems', 'lowStockItems', 'criticalItems',
            'normalItems', 'categories'
        ));
    }

    /**
     * Show the form for creating a new reagent.
     */
    public function create(): View
    {
        return view('reagents.create');
    }

    /**
     * Store a newly created reagent.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'item_code' => 'required|string|max:50|unique:reagents,item_code',
            'category' => 'nullable|string|max:100',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'minimum_level' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        if (!isset($validated['is_active'])) {
            $validated['is_active'] = true;
        }

        $validated['last_updated'] = now();

        Reagent::create($validated);

        return redirect()->route('reagents.index')
            ->with('success', 'Reagent added successfully.');
    }

    /**
     * Show the form for editing a reagent.
     */
    public function edit(Reagent $reagent): View
    {
        return view('reagents.edit', compact('reagent'));
    }

    /**
     * Update the specified reagent.
     */
    public function update(Request $request, Reagent $reagent): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'item_code' => 'required|string|max:50|unique:reagents,item_code,' . $reagent->id,
            'category' => 'nullable|string|max:100',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'minimum_level' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        if (!isset($validated['is_active'])) {
            $validated['is_active'] = false; // if unchecked in form, it might be missing
        }

        $reagent->update($validated);

        return redirect()->route('reagents.index')
            ->with('success', 'Reagent updated successfully.');
    }

    /**
     * Remove the specified reagent.
     */
    public function destroy(Reagent $reagent): RedirectResponse
    {
        $reagent->delete();

        return redirect()->route('reagents.index')
            ->with('success', 'Reagent deleted successfully.');
    }

    /**
     * Quick stock update (PATCH).
     */
    public function updateStock(Request $request, Reagent $reagent): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0',
        ]);

        $reagent->update([
            'quantity' => $validated['quantity'],
        ]);

        $statusMessage = $reagent->isLowStock()
            ? "⚠ Stock updated. Warning: {$reagent->name} is now {$reagent->stock_status}!"
            : "Stock updated successfully for {$reagent->name}.";

        return redirect()->back()->with(
            $reagent->isLowStock() ? 'warning' : 'success',
            $statusMessage
        );
    }

    /**
     * Toggle the active status of a reagent.
     */
    public function toggleStatus(Reagent $reagent): RedirectResponse
    {
        $reagent->update(['is_active' => !$reagent->is_active]);

        $status = $reagent->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Reagent successfully {$status}.");
    }
}
