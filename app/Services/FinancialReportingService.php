<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\CashEntry;
use App\Models\DailySalesReport;
use Illuminate\Support\Facades\DB;

class FinancialReportingService
{
    /**
     * Get a summary of financial metrics for a specific date range.
     */
    public function getSummaryForRange(Carbon $start, Carbon $end): array
    {
        $startStr = $start->startOfDay()->toDateTimeString();
        $endStr = $end->endOfDay()->toDateTimeString();

        // 1. Invoices & Revenue
        $invoices = Invoice::whereBetween('created_at', [$startStr, $endStr])->get();
        $totalRevenue = $invoices->sum('subtotal');
        $totalDiscounts = $invoices->sum(function ($invoice) {
            return $invoice->subtotal - $invoice->total_amount;
        });
        $netReceivable = $invoices->sum('total_amount');

        // 2. Payments Received (Collections)
        $payments = Payment::whereBetween('payment_date', [$startStr, $endStr])->get();
        $invoiceCashReceived = $payments->where('payment_method', 'Cash')->sum('amount');
        $invoiceCardReceived = $payments->where('payment_method', 'Card')->sum('amount');
        $invoiceOnlineReceived = $payments->where('payment_method', 'Online')->sum('amount');
        $totalReceived = $payments->sum('amount');

        // Total Pending specifically for these invoices
        $totalPending = $invoices->sum(function ($invoice) {
            return max(0, $invoice->total_amount - $invoice->paid_amount);
        });

        // 3. Expenses
        $totalExpenses = \App\Models\Expense::whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'Approved')
            ->sum('amount');

        // 4. Cash Flow
        $cashEntries = CashEntry::whereBetween('entry_date', [$start->toDateString(), $end->toDateString()])->get();
        $cashIn = $cashEntries->where('type', 'in')->whereNotIn('category', ['opening_balance', 'closing_balance'])->sum('amount');
        $cashOut = $cashEntries->where('type', 'out')->whereNotIn('category', ['opening_balance', 'closing_balance'])->sum('amount');

        return [
            'total_invoices' => $invoices->count(),
            'total_revenue' => $totalRevenue,
            'total_discounts' => $totalDiscounts,
            'net_receivable' => $netReceivable,
            'invoice_cash_received' => $invoiceCashReceived,
            'invoice_card_received' => $invoiceCardReceived,
            'invoice_online_received' => $invoiceOnlineReceived,
            'total_received' => $totalReceived,
            'total_pending' => $totalPending,
            'total_expenses' => $totalExpenses,
            'cash_in' => $cashIn,
            'cash_out' => $cashOut,
            'net_profit' => $totalReceived - $totalExpenses,
        ];
    }

    /**
     * Get a live summary of today's basic financial metrics.
     */
    public function getLiveDailySummary(Carbon $date): array
    {
        return $this->getSummaryForRange($date, $date);
    }

    /**
     * Generate or Update the Daily Sales Report snapshot for a specific date.
     */
    public function snapshotDailyReport(Carbon $date): DailySalesReport
    {
        $metrics = $this->getLiveDailySummary($date);

        return DailySalesReport::updateOrCreate(
        ['report_date' => $metrics['report_date']],
            $metrics
        );
    }

    /**
     * Finalize the report (Lock it from future EOD auto-updates)
     */
    public function finalizeReport(DailySalesReport $report, int $finalizedBy): bool
    {
        if ($report->status === 'Finalized') {
            return false;
        }

        $report->update([
            'status' => 'Finalized',
            'finalized_by' => $finalizedBy,
            'finalized_at' => now(),
        ]);

        return true;
    }

    /**
     * Get chart data for comparison.
     */
    public function getComparisonChartData(string $period): array
    {
        $data = [
            'labels' => [],
            'revenue' => [],
            'expenses' => [],
        ];

        switch ($period) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                for ($i = 0; $i < 7; $i++) {
                    $date = $start->copy()->addDays($i);
                    $data['labels'][] = $date->format('D');
                    $summary = $this->getLiveDailySummary($date);
                    $data['revenue'][] = $summary['total_received'] ?? 0;
                    $data['expenses'][] = $summary['total_expenses'] ?? 0;
                }
                break;
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end = Carbon::now()->endOfMonth();
                while ($start->lte($end)) {
                    $data['labels'][] = $start->format('d M');
                    $summary = $this->getLiveDailySummary($start);
                    $data['revenue'][] = $summary['total_received'] ?? 0;
                    $data['expenses'][] = $summary['total_expenses'] ?? 0;
                    $start->addDays(2); // Every 2 days to keep chart clean
                }
                break;
            case 'yearly':
                for ($m = 1; $m <= 12; $m++) {
                    $data['labels'][] = Carbon::create()->month($m)->format('M');
                    $startMonth = Carbon::now()->month($m)->startOfMonth();
                    $endMonth = Carbon::now()->month($m)->endOfMonth();
                    $summary = $this->getSummaryForRange($startMonth, $endMonth);
                    $data['revenue'][] = $summary['total_received'] ?? 0;
                    $data['expenses'][] = $summary['total_expenses'] ?? 0;
                }
                break;
            default: // daily
                for ($h = 9; $h <= 20; $h++) { // Working hours
                    $data['labels'][] = Carbon::create()->hour($h)->format('ga');
                    $startHour = Carbon::now()->hour($h)->startOfHour();
                    $endHour = Carbon::now()->hour($h)->endOfHour();
                    
                    $rev = Payment::whereBetween('payment_date', [$startHour, $endHour])->sum('amount');
                    $exp = \App\Models\Expense::whereBetween('created_at', [$startHour, $endHour])->sum('amount');
                    
                    $data['revenue'][] = $rev;
                    $data['expenses'][] = $exp;
                }
                break;
        }

        return $data;
    }

    /**
     * Get overarching trends for the dashboard comparing today and yesterday
     */
    public function getDashboardMetrics(string $period = 'daily'): array
    {
        $start = Carbon::today();
        $end = Carbon::today();

        switch ($period) {
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                $end = Carbon::now()->endOfWeek();
                break;
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                $end = Carbon::now()->endOfMonth();
                break;
            case 'yearly':
                $start = Carbon::now()->startOfYear();
                $end = Carbon::now()->endOfYear();
                break;
        }

        return $this->getSummaryForRange($start, $end);
    }
}
