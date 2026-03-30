<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Services\ExpenseService;
use App\Http\Requests\StoreExpenseRequest;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    protected $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    /**
     * Display a listing of expenses with inline form and stats
     */
    public function index(Request $request)
    {
        $query = Expense::with(['category', 'creator', 'approver'])->latest();

        // Apply filters
        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->input('category_id'));
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->dateRange($request->input('start_date'), $request->input('end_date'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $expenses = $query->paginate(20);
        $categories = ExpenseCategory::where('is_active', true)->get();

        // Today's stats
        $todaySales = Invoice::whereDate('created_at', today())->sum('paid_amount');
        $todayExpenses = Expense::whereDate('expense_date', today())->approved()->sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'todaySales', 'todayExpenses'));
    }

    /**
     * Store a newly created expense.
     */
    public function store(StoreExpenseRequest $request)
    {
        $attachments = $request->file('attachments', []);

        $expense = $this->expenseService->recordExpense($request->validated(), $attachments);

        $message = $expense->status === 'Pending'
            ? 'Expense recorded and submitted for approval.'
            : 'Expense logged successfully.';

        return redirect()->route('expenses.index')->with('success', $message);
    }

    /**
     * Display the specified expense detail.
     */
    public function show(Expense $expense)
    {
        $expense->load(['category', 'creator', 'approver', 'attachments']);
        return view('expenses.show', compact('expense'));
    }

    /**
     * Approve a pending expense
     */
    public function approve(Expense $expense)
    {
        // Authorization check assumed in routes middleware
        if ($expense->status !== 'Pending') {
            return redirect()->back()->with('error', 'Only pending expenses can be approved.');
        }

        $this->expenseService->approveExpense($expense, auth()->id());

        return redirect()->back()->with('success', 'Expense approved successfully.');
    }

    /**
     * Reject a pending expense
     */
    public function reject(Expense $expense)
    {
        if ($expense->status !== 'Pending') {
            return redirect()->back()->with('error', 'Only pending expenses can be rejected.');
        }

        $this->expenseService->rejectExpense($expense, auth()->id());

        return redirect()->back()->with('success', 'Expense rejected.');
    }

    /**
     * Print today's daily expense slip
     */
    public function dailySlip()
    {
        $date = today();

        $todaysExpenses = Expense::with('category')
            ->whereDate('expense_date', $date)
            ->approved()
            ->get();

        // Lab categories
        $labCategoryNames = ['Reagents & Supplies', 'Utilities', 'Salaries', 'Maintenance', 'Rent'];

        $labExpenses = $todaysExpenses->filter(function ($exp) use ($labCategoryNames) {
            return $exp->category && in_array($exp->category->name, $labCategoryNames);
        })->values();

        $supplierPayments = $todaysExpenses->filter(function ($exp) {
            return $exp->category && $exp->category->name === 'Supplier Payments';
        })->values();

        $externalExpenses = $todaysExpenses->filter(function ($exp) use ($labCategoryNames) {
            return !$exp->category || (!in_array($exp->category->name, $labCategoryNames) && $exp->category->name !== 'Supplier Payments');
        })->values();

        $totalExpenses = $todaysExpenses->sum('amount');
        $todaySales = Invoice::whereDate('created_at', $date)->sum('paid_amount');

        return view('expenses.daily-slip', compact(
            'date', 'labExpenses', 'externalExpenses', 'supplierPayments',
            'totalExpenses', 'todaySales'
        ));
    }
}
