<?php

namespace App\Http\Controllers;

use App\Models\LabReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'this_month'); // Defaulting to this month for billing

        // Determine Date Range
        $startDate = Carbon::today()->startOfMonth();
        $endDate = Carbon::today()->endOfMonth();

        switch ($filter) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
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
            default: // this_month
                break;
        }

        // Stats Calculation
        $totalRevenue = LabReport::whereBetween('created_at', [$startDate, $endDate])->sum('paid_amount');
        
        $dueAmount = LabReport::where('payment_status', '!=', 'Paid')->sum(\Illuminate\Support\Facades\DB::raw('total_amount - paid_amount'));

        $totalInvoicesCount = LabReport::whereBetween('created_at', [$startDate, $endDate])->count();

        // 3 Data Tables: Tests Pending, Payment Due, and Paid
        $testsPending = LabReport::with('patient')
            ->where('status', 'Pending')
            ->orderByDesc('created_at')
            ->get();

        $paymentDue = LabReport::with('patient')
            ->where('status', 'Completed')
            ->where('payment_status', '!=', 'Paid')
            ->orderByDesc('created_at')
            ->get();

        $recentPaid = LabReport::with('patient')
            ->where('payment_status', 'Paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        return view('billing', compact(
            'filter',
            'startDate',
            'endDate',
            'totalRevenue',
            'dueAmount',
            'totalInvoicesCount',
            'testsPending',
            'paymentDue',
            'recentPaid'
        ));
    }

    public function update(Request $request, LabReport $report)
    {
        $request->validate([
            'total_amount' => 'required|numeric|min:0',
            'paid_amount'  => 'required|numeric|min:0',
        ]);

        $total = $request->total_amount;
        $paid = $request->paid_amount;
        
        $status = 'Unpaid';
        if ($paid >= $total && $total > 0) {
            $status = 'Paid';
        } elseif ($paid > 0 && $paid < $total) {
            $status = 'Partial';
        }

        $report->update([
            'total_amount'   => $total,
            'paid_amount'    => $paid,
            'payment_status' => $status,
        ]);

        return redirect()->back()->with('success', 'Billing updated for Report ' . $report->report_number);
    }
}
