<?php

namespace App\Http\Controllers;

use App\Services\ProfitLossService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProfitLossController extends Controller
{
    protected $plService;

    public function __construct(ProfitLossService $plService)
    {
        $this->plService = $plService;
    }

    /**
     * P&L Dashboard with date filtering and comparison
     */
    public function index(Request $request)
    {
        $preset = $request->input('preset', 'this_month');

        switch ($preset) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today();
                $prevStart = Carbon::yesterday();
                $prevEnd = Carbon::yesterday();
                break;
            case 'this_week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                $prevStart = Carbon::now()->subWeek()->startOfWeek();
                $prevEnd = Carbon::now()->subWeek()->endOfWeek();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                $prevStart = Carbon::now()->subMonths(2)->startOfMonth();
                $prevEnd = Carbon::now()->subMonths(2)->endOfMonth();
                break;
            case 'this_year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                $prevStart = Carbon::now()->subYear()->startOfYear();
                $prevEnd = Carbon::now()->subYear()->endOfYear();
                break;
            case 'custom':
                $startDate = Carbon::parse($request->input('start_date', Carbon::now()->startOfMonth()));
                $endDate = Carbon::parse($request->input('end_date', Carbon::today()));
                $diff = $startDate->diffInDays($endDate);
                $prevEnd = (clone $startDate)->subDay();
                $prevStart = (clone $prevEnd)->subDays($diff);
                break;
            default: // this_month
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                $prevStart = Carbon::now()->subMonth()->startOfMonth();
                $prevEnd = Carbon::now()->subMonth()->endOfMonth();
                break;
        }

        $statement = $this->plService->getIncomeStatement($startDate, $endDate);
        $expenseBreakdown = $this->plService->getExpenseBreakdown($startDate, $endDate);
        $comparison = $this->plService->getPeriodComparison(
            $startDate, $endDate, $prevStart, $prevEnd
        );

        return view('profit-loss.index', compact(
            'statement', 'expenseBreakdown', 'comparison',
            'startDate', 'endDate', 'preset',
            'prevStart', 'prevEnd'
        ));
    }

    /**
     * Print-optimized export view
     */
    public function export(Request $request)
    {
        $startDate = Carbon::parse($request->input('start_date', Carbon::now()->startOfMonth()));
        $endDate = Carbon::parse($request->input('end_date', Carbon::today()));

        $statement = $this->plService->getIncomeStatement($startDate, $endDate);
        $expenseBreakdown = $this->plService->getExpenseBreakdown($startDate, $endDate);

        return view('profit-loss.export', compact('statement', 'expenseBreakdown', 'startDate', 'endDate'));
    }
}
