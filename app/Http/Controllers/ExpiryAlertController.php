<?php

namespace App\Http\Controllers;

use App\Services\ExpiryAlertService;
use App\Models\Reagent;
use Illuminate\Http\Request;

class ExpiryAlertController extends Controller
{
    protected ExpiryAlertService $expiryService;

    public function __construct(ExpiryAlertService $expiryService)
    {
        $this->expiryService = $expiryService;
    }

    /**
     * Display the Expiry Alert Dashboard.
     */
    public function dashboard()
    {
        $summary = $this->expiryService->getDashboardSummary();
        $criticalItems = $this->expiryService->getFilteredReport(['status' => 'Critical']);
        $expiredItems = $this->expiryService->getFilteredReport(['status' => 'Expired']);
        $expiringItems = $this->expiryService->getFilteredReport(['status' => 'Expiring Soon']);

        // Merge all alerts for the table
        $allAlerts = $criticalItems->concat($expiredItems)->concat($expiringItems)->sortBy('expiry_date');

        return view('expiry-alerts.dashboard', compact('summary', 'criticalItems', 'expiredItems', 'allAlerts'));
    }

    /**
     * Display the filterable Expiry Report.
     */
    public function report(Request $request)
    {
        $filters = $request->only(['status', 'supplier', 'reagent_id', 'from_date', 'to_date']);

        $items = $this->expiryService->getFilteredReport($filters);

        // For filter dropdowns
        $reagents = Reagent::orderBy('name')->get();

        // Compute counts based on the filtered dataset if needed, or get overall summary
        $summary = $this->expiryService->getDashboardSummary();
        $totalResults = $items->count();

        // Unique suppliers existing in the filtered list
        $suppliers = Reagent::whereNotNull('supplier')->distinct()->pluck('supplier');

        return view('expiry-alerts.report', compact('items', 'filters', 'summary', 'totalResults', 'reagents', 'suppliers'));
    }
}
