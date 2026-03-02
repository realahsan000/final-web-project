<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\CashEntry;
use Illuminate\Support\Carbon;

class ProfitLossService
{
    public function getIncomeStatement($startDate, $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $grossRevenue = (float) Invoice::whereBetween('created_at', [$start, $end])->sum('subtotal');
        $netRevenue = (float) Invoice::whereBetween('created_at', [$start, $end])->sum('total_amount');
        $totalDiscounts = $grossRevenue - $netRevenue;
        $totalInvoices = Invoice::whereBetween('created_at', [$start, $end])->count();

        $totalCollected = (float) Payment::whereBetween('created_at', [$start, $end])->sum('amount');
        $cashCollected = (float) Payment::whereBetween('created_at', [$start, $end])->where('payment_method', 'Cash')->sum('amount');
        $cardCollected = (float) Payment::whereBetween('created_at', [$start, $end])->where('payment_method', 'Card')->sum('amount');
        $onlineCollected = (float) Payment::whereBetween('created_at', [$start, $end])->where('payment_method', 'Online')->sum('amount');
        $otherCollected = $totalCollected - $cashCollected - $cardCollected - $onlineCollected;
        $pendingReceivables = $netRevenue - $totalCollected;

        $totalExpenses = (float) Expense::approved()->whereBetween('expense_date', [$start, $end])->sum('amount');
        $totalExpenseCount = Expense::approved()->whereBetween('expense_date', [$start, $end])->count();

        $cashIn = (float) CashEntry::where('type', 'in')->whereBetween('entry_date', [$start, $end])->sum('amount');
        $cashOut = (float) CashEntry::where('type', 'out')->whereBetween('entry_date', [$start, $end])->sum('amount');

        $grossProfit = $netRevenue - $totalExpenses;
        $netProfit = $totalCollected - $totalExpenses;
        $profitMargin = $netRevenue > 0 ? round(($grossProfit / $netRevenue) * 100, 1) : 0;

        return [
            'gross_revenue' => $grossRevenue,
            'total_discounts' => $totalDiscounts,
            'net_revenue' => $netRevenue,
            'total_invoices' => $totalInvoices,
            'total_collected' => $totalCollected,
            'cash_collected' => $cashCollected,
            'card_collected' => $cardCollected,
            'online_collected' => $onlineCollected,
            'other_collected' => $otherCollected,
            'pending_receivables' => $pendingReceivables,
            'total_expenses' => $totalExpenses,
            'total_expense_count' => $totalExpenseCount,
            'cash_in' => $cashIn,
            'cash_out' => $cashOut,
            'gross_profit' => $grossProfit,
            'net_profit' => $netProfit,
            'profit_margin' => $profitMargin,
        ];
    }

    public function getExpenseBreakdown($startDate, $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        return Expense::approved()
            ->whereBetween('expense_date', [$start, $end])
            ->join('expense_categories', 'expenses.expense_category_id', '=', 'expense_categories.id')
            ->selectRaw('expense_categories.name as category_name, SUM(expenses.amount) as total')
            ->groupBy('expense_categories.name')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }

    public function getPeriodComparison($p1Start, $p1End, $p2Start, $p2End): array
    {
        $current = $this->getIncomeStatement($p1Start, $p1End);
        $previous = $this->getIncomeStatement($p2Start, $p2End);
        $comparison = [];
        foreach ($current as $key => $value) {
            $prevValue = $previous[$key] ?? 0;
            $change = $value - $prevValue;
            $changePercent = $prevValue > 0 ? round(($change / $prevValue) * 100, 1) : ($value > 0 ? 100 : 0);
            $comparison[$key] = [
                'current' => $value,
                'previous' => $prevValue,
                'change' => $change,
                'change_percent' => $changePercent,
            ];
        }
        return $comparison;
    }
}