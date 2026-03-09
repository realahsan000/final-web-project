<?php

namespace App\Http\Controllers;

use App\Models\LabReport;
use App\Models\Patient;
use App\Services\LowStockService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'today');

        // Determine Date Range
        $startDate = Carbon::today();
        $endDate = Carbon::today()->endOfDay();

        switch ($filter) {
            case 'yesterday':
                $startDate = Carbon::yesterday();
                $endDate = Carbon::yesterday()->endOfDay();
                break;
            case 'this_week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'last_week':
                $startDate = Carbon::now()->subWeek()->startOfWeek();
                $endDate = Carbon::now()->subWeek()->endOfWeek();
                break;
            case 'this_month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'this_year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            default: // today
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
        }

        // --- Calculate Stats ---

        $totalPatients = Patient::count();

        $testsInPeriod = LabReport::whereBetween('created_at', [$startDate, $endDate])->count();

        $pendingReports = LabReport::where('status', LabReport::STATUS_PENDING)->count();

        // Billing calculation
        $revenueInPeriod = 0;
        $dueAmount = 0;

        if (\Illuminate\Support\Facades\Schema::hasColumn('lab_reports', 'paid_amount')) {
            $revenueInPeriod = LabReport::whereBetween('created_at', [$startDate, $endDate])->sum('paid_amount');
            $dueAmount = LabReport::where('payment_status', '!=', 'Paid')->sum(\Illuminate\Support\Facades\DB::raw('total_amount - paid_amount'));
        }

        // --- Low Stock Alert (R19) ---
        $lowStockService = new LowStockService();
        $lowStockCount = $lowStockService->getLowStockCount();
        $criticalStockCount = \App\Models\Reagent::critical()->count();

        // --- Expiry Alert (R20) ---
        $expiryService = new \App\Services\ExpiryAlertService();
        $expiryAlertCount = $expiryService->getAlertCount();

        // --- Fetch Lists ---
        $recentReports = LabReport::with('patient')->orderByDesc('created_at')->limit(5)->get();
        $upcomingAppointments = [];

        return view('dashboard', compact(
            'filter',
            'startDate',
            'endDate',
            'totalPatients',
            'testsInPeriod',
            'pendingReports',
            'revenueInPeriod',
            'dueAmount',
            'recentReports',
            'upcomingAppointments',
            'lowStockCount',
            'criticalStockCount',
            'expiryAlertCount'
        ));
    }
}
