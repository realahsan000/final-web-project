<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\SalaryPayment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    public function index()
    {
        $staffMembers = Staff::withCount(['salaryPayments as total_taken' => function ($query) {
            $query->select(DB::raw('COALESCE(SUM(amount), 0)'));
        }])->orderBy('name')->get();

        return view('staff.index', compact('staffMembers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'joining_date' => 'required|date',
        ]);

        Staff::create([
            'name' => $request->name,
            'role' => $request->role,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'is_active' => true,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff member added successfully.');
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'joining_date' => 'required|date',
        ]);

        $staff->update([
            'name' => $request->name,
            'role' => $request->role,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff details updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff member removed successfully.');
    }

    public function paySalary(Request $request, Staff $staff)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'month_year' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $staff) {
            // Record Salary Payment
            $payment = SalaryPayment::create([
                'staff_id' => $staff->id,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'month_year' => $request->month_year,
                'notes' => $request->notes,
                'recorded_by' => auth()->id(),
            ]);

            // Ensure "Salaries" expense category exists
            $category = ExpenseCategory::firstOrCreate(
                ['name' => 'Salaries'],
                ['description' => 'Staff salary payments', 'is_active' => true]
            );

            // Record as Approved Expense
            Expense::create([
                'expense_category_id' => $category->id,
                'title' => 'Salary Payment - ' . $staff->name,
                'description' => "Salary for {$request->month_year}" . ($request->notes ? " - {$request->notes}" : ""),
                'amount' => $request->amount,
                'payment_method' => 'Cash',
                'expense_date' => $request->payment_date,
                'user_id' => auth()->id(),
                'status' => 'Approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()->route('admin.staff.index')->with('success', 'Salary payment recorded successfully.');
    }
}
