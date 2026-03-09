<?php

namespace App\Http\Controllers;

use App\Models\Reagent;
use App\Services\LowStockService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowStockController extends Controller
{
    protected LowStockService $lowStockService;

    public function __construct(LowStockService $lowStockService)
    {
        $this->lowStockService = $lowStockService;
    }

    /**
     * Low Stock Alert Dashboard Panel.
     */
    public function dashboard(): View
    {
        $summary = $this->lowStockService->getDashboardSummary();
        $lowStockItems = $this->lowStockService->getLowStockItems();
        $criticalItems = $this->lowStockService->getCriticalItems();

        return view('low-stock.dashboard', compact('summary', 'lowStockItems', 'criticalItems'));
    }

    /**
     * Low Stock Report with filters.
     */
    public function report(Request $request): View
    {
        $filters = $request->only(['category', 'supplier', 'date_from', 'date_to']);

        $items = $this->lowStockService->getFilteredReport($filters);

        // Get unique categories and suppliers for filter dropdowns
        $categories = Reagent::whereNotNull('category')->distinct()->pluck('category');
        $suppliers = Reagent::whereNotNull('supplier')->distinct()->pluck('supplier');

        return view('low-stock.report', compact('items', 'filters', 'categories', 'suppliers'));
    }
}
