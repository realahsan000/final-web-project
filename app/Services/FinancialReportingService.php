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
     * Get a live summary of today's basic financial metrics.
     */
    public function getLiveDailySummary(Carbon $date): array
    {
        $startOfDay = $date->startOfDay()->toDateTimeString();
        $endOfDay = $date->endOfDay()->toDateTimeString();

        // 1. Invoices Generated Today
        $invoices = Invoice::whereBetween('created_at', [$startOfDay, $endOfDay])->get();
        // Sum total generated amounts today (expected income, regardless of paid status)
        $totalRevenue = $invoices->sum('subtotal');
        $totalDiscounts = $invoices->sum(function ($invoice) {
            return $invoice->subtotal - $invoice->total_amount;
        });
        $netReceivable = $invoices->sum('total_amount'); // Expected actual collectable

        // 2. Payments Received Today (from invoices, can be for past invoices too)
        // Group by Method
        $payments = Payment::whereBetween('payment_date', [$startOfDay, $endOfDay])->get();
        $invoiceCashReceived = $payments->where('payment_method', 'Cash')->sum('amount');
        $invoiceCardReceived = $payments->where('payment_method', 'Card')->sum('amount');
        $invoiceOnlineReceived = $payments->where('payment_method', 'Online')->sum('amount');
        $totalReceived = $payments->sum('amount');

        // Total Pending specifically for TODAY's invoices
        $totalPending = $invoices->sum(function ($invoice) {
            return max(0, $invoice->total_amount - $invoice->paid_amount);
        });

        // 3. Cash Drawer Activity (Opening, Closing, Adjustments)
        $cashEntries = CashEntry::whereBetween('entry_date', [$startOfDay, $endOfDay])->get();
        $openingCash = $cashEntries->where('category', 'opening_balance')->sum('amount');
        $closingCash = $cashEntries->where('category', 'closing_balance')->sum('amount');
        $cashIn = $cashEntries->where('type', 'in')->whereNotIn('category', ['opening_balance', 'closing_balance'])->sum('amount');
        $cashOut = $cashEntries->where('type', 'out')->whereNotIn('category', ['opening_balance', 'closing_balance'])->sum('amount');

        // Drawer Calculation: Opening + Received Cash + Misc Cash In - Misc Cash Out
        $calculatedCashInDrawer = $openingCash + $invoiceCashReceived + $cashIn - $cashOut;

        return [
            'report_date' => $date->toDateString(),
            'total_invoices' => $invoices->count(),
            'total_revenue' => $totalRevenue,
            'total_discounts' => $totalDiscounts,
            'net_receivable' => $netReceivable,
            'invoice_cash_received' => $invoiceCashReceived,
            'invoice_card_received' => $invoiceCardReceived,
            'invoice_online_received' => $invoiceOnlineReceived,
            'total_received' => $totalReceived,
            'total_pending' => $totalPending,
            'opening_cash' => $openingCash,
            'closing_cash' => $closingCash,
            'cash_in' => $cashIn,
            'cash_out' => $cashOut,
            'calculated_cash_in_drawer' => $calculatedCashInDrawer,
        ];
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
     * Get overarching trends for the dashboard comparing today and yesterday
     */
    public function getDashboardMetrics(): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        $todayMetrics = $this->getLiveDailySummary($today);
        $yesterdayMetrics = $this->getLiveDailySummary($yesterday);

        $revenueGrowth = 0;
        if ($yesterdayMetrics['total_revenue'] > 0) {
            $revenueGrowth = (($todayMetrics['total_revenue'] - $yesterdayMetrics['total_revenue']) / $yesterdayMetrics['total_revenue']) * 100;
        }

        $collectionsGrowth = 0;
        if ($yesterdayMetrics['total_received'] > 0) {
            $collectionsGrowth = (($todayMetrics['total_received'] - $yesterdayMetrics['total_received']) / $yesterdayMetrics['total_received']) * 100;
        }

        return [
            'today' => $todayMetrics,
            'yesterday' => $yesterdayMetrics,
            'revenue_growth' => round($revenueGrowth, 1),
            'collections_growth' => round($collectionsGrowth, 1),
            'pending_payments' => $todayMetrics['total_pending'], // Just today's pending
        ];
    }
}
