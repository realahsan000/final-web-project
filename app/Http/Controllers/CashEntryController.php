<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashEntry;
use Illuminate\Support\Facades\Auth;

class CashEntryController extends Controller
{
    /**
     * Display a listing of recent cash entries.
     */
    public function index()
    {
        $entries = CashEntry::with('user')
            ->orderBy('entry_date', 'desc')
            ->paginate(20);

        return view('cash-entries.index', compact('entries'));
    }

    /**
     * Show the form for creating a new cash entry.
     */
    public function create()
    {
        return view('cash-entries.create');
    }

    /**
     * Store a newly created cash entry in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:in,out',
            'category' => 'required|string',
            'reason' => 'nullable|string|max:500',
        ]);

        CashEntry::create([
            'amount' => $validated['amount'],
            'type' => $validated['type'],
            'category' => $validated['category'],
            'reason' => $validated['reason'],
            'user_id' => Auth::id(),
            'entry_date' => now(),
        ]);

        return redirect()->route('cash-entries.index')
            ->with('success', 'Cash entry recorded successfully.');
    }
}
