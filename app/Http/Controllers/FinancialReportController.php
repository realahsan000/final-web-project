<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FinancialReportingService;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportController extends Controller
{
    protected $reportingService;

    public function __construct(FinancialReportingService $reportingService)
    {
        $this->reportingService = $reportingService;
    }

    /**
     * Display the high-level financial dashboard.
     */
    public function dashboard(Request $request)
    {
        $filter = $request->input('period', 'daily');
        $metrics = $this->reportingService->getDashboardMetrics($filter);
        $chartData = $this->reportingService->getComparisonChartData($filter);
        
        return view('financial-reports.dashboard', compact('metrics', 'chartData', 'filter'));
    }

    /**
     * Display the detailed daily sales report.
     */
    public function dailyReport(Request $request)
    {
        $dateParam = $request->input('date', Carbon::today()->toDateString());
        $date = Carbon::parse($dateParam);

        $summary = $this->reportingService->getLiveDailySummary($date);

        return view('financial-reports.daily', compact('summary', 'date'));
    }
}
