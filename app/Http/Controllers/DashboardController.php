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

        try {
            $totalPatients = Patient::count();
        } catch (\Exception $e) {
            $totalPatients = 0;
        }

        try {
            $testsInPeriod = LabReport::whereBetween('created_at', [$startDate, $endDate])->count();

            $pendingReports = LabReport::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', LabReport::STATUS_PENDING)
                ->count();
        } catch (\Exception $e) {
            $testsInPeriod = 0;
            $pendingReports = 0;
        }

        // Billing calculation
        try {
            $revenueInPeriod = \App\Models\Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount');
            
            $dueAmount = \App\Models\Invoice::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', '!=', 'Paid')
                ->sum(\Illuminate\Support\Facades\DB::raw('total_amount - paid_amount'));
        } catch (\Exception $e) {
            $revenueInPeriod = 0;
            $dueAmount = 0;
        }

        // --- Low Stock Alert (R19) ---
        try {
            $lowStockService = new LowStockService();
            $lowStockCount = $lowStockService->getLowStockCount();
            $criticalStockCount = \App\Models\Reagent::critical()->count();
        } catch (\Exception $e) {
            $lowStockCount = 0;
            $criticalStockCount = 0;
        }

        // --- Expiry Alert (R20) ---
        try {
            $expiryService = new \App\Services\ExpiryAlertService();
            $expiryAlertCount = $expiryService->getAlertCount();
        } catch (\Exception $e) {
            $expiryAlertCount = 0;
        }

        // --- Fetch Lists ---
        try {
            $recentReports = LabReport::with('patient')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentReports = collect();
        }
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
