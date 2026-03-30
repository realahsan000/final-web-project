<?php

namespace App\Http\Controllers;

use App\Models\Salesman;
use App\Models\SalesmanPurchase;
use App\Models\SalesmanPayment;
use App\Models\Reagent;
use App\Models\StockMovement;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesmanController extends Controller
{
    public function index()
    {
        $salesmen = Salesman::orderBy('name')->get();
        $reagents = Reagent::active()->orderBy('name')->get();

        $totalSalesmen  = $salesmen->count();
        $activeSalesmen = $salesmen->where('is_active', true)->count();
        $totalDue       = $salesmen->sum('total_due');
        $totalPaid      = 0;

        foreach ($salesmen as $s) {
            $totalPaid += $s->payments()->sum('amount');
        }

        return view('salesmen.index', compact(
            'salesmen', 'reagents', 'totalSalesmen', 'activeSalesmen', 'totalDue', 'totalPaid'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
        ]);

        Salesman::create([
            'name'         => $request->name,
            'phone'        => $request->phone,
            'company_name' => $request->company_name,
            'is_active'    => true,
        ]);

        return redirect()->route('admin.salesmen.index')->with('success', 'Salesman added successfully.');
    }

    public function update(Request $request, Salesman $salesman)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'company_name' => 'nullable|string|max:255',
        ]);

        $salesman->update([
            'name'         => $request->name,
            'phone'        => $request->phone,
            'company_name' => $request->company_name,
            'is_active'    => $request->has('is_active'),
        ]);

        return redirect()->route('admin.salesmen.index')->with('success', 'Salesman updated successfully.');
    }

    public function destroy(Salesman $salesman)
    {
        $salesman->delete();
        return redirect()->route('admin.salesmen.index')->with('success', 'Salesman removed successfully.');
    }

    public function addPurchase(Request $request, Salesman $salesman)
    {
        $request->validate([
            'items'                      => 'required|array|min:1',
            'items.*.item_description'   => 'required|string|max:255',
            'items.*.quantity'           => 'required|numeric|min:0.01',
            'items.*.unit_price'         => 'required|numeric|min:0',
            'items.*.reagent_id'         => 'nullable|exists:reagents,id',
            'purchase_date'              => 'required|date',
            'notes'                      => 'nullable|string',
        ]);

        $grandTotal = 0;
        $itemCount  = 0;

        DB::transaction(function () use ($request, $salesman, &$grandTotal, &$itemCount) {
            foreach ($request->items as $item) {
                $qty        = $item['quantity'];
                $price      = $item['unit_price'];
                $totalPrice = $qty * $price;
                $grandTotal += $totalPrice;
                $itemCount++;

                SalesmanPurchase::create([
                    'salesman_id'      => $salesman->id,
                    'reagent_id'       => $item['reagent_id'] ?? null,
                    'item_description' => $item['item_description'],
                    'quantity'         => $qty,
                    'unit_price'       => $price,
                    'total_price'      => $totalPrice,
                    'purchase_date'    => $request->purchase_date,
                    'notes'            => $request->notes,
                    'recorded_by'      => auth()->id(),
                ]);

                // Auto-add stock to inventory if a reagent is selected
                if (!empty($item['reagent_id'])) {
                    $reagent = Reagent::find($item['reagent_id']);
                    if ($reagent) {
                        $reagent->increment('quantity', $qty);
                        $reagent->update([
                            'last_updated'  => now(),
                            'stock_status'  => $reagent->calculateStockStatus(),
                        ]);

                        StockMovement::create([
                            'reagent_id'     => $reagent->id,
                            'batch_id'       => null,
                            'user_id'        => auth()->id(),
                            'movement_type'  => 'Stock In',
                            'quantity'       => $qty,
                            'reference_note' => "Purchase from salesman: {$salesman->name} - {$item['item_description']}",
                        ]);
                    }
                }
            }

            // Update salesman due
            $salesman->increment('total_due', $grandTotal);
        });

        return redirect()->route('admin.salesmen.index')->with('success', "{$itemCount} item(s) purchased — ₨ " . number_format($grandTotal) . " added to {$salesman->name}'s due.");
    }

    public function makePayment(Request $request, Salesman $salesman)
    {
        $request->validate([
            'amount'           => 'required|numeric|min:1',
            'payment_date'     => 'required|date',
            'payment_method'   => 'required|string|max:50',
            'reference_number' => 'nullable|string|max:100',
            'notes'            => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $salesman) {
            // Record payment
            SalesmanPayment::create([
                'salesman_id'      => $salesman->id,
                'amount'           => $request->amount,
                'payment_date'     => $request->payment_date,
                'payment_method'   => $request->payment_method,
                'reference_number' => $request->reference_number,
                'notes'            => $request->notes,
                'recorded_by'      => auth()->id(),
            ]);

            // Update salesman due
            $newDue = max(0, $salesman->total_due - $request->amount);
            $salesman->update(['total_due' => $newDue]);

            // Record as Expense
            $category = ExpenseCategory::firstOrCreate(
                ['name' => 'Supplier Payments'],
                ['description' => 'Payments to salesmen/suppliers', 'is_active' => true]
            );

            Expense::create([
                'expense_category_id' => $category->id,
                'title'               => 'Supplier Payment - ' . $salesman->name,
                'description'         => "Payment to {$salesman->name} ({$salesman->company_name})" . ($request->notes ? " - {$request->notes}" : ""),
                'amount'              => $request->amount,
                'payment_method'      => $request->payment_method,
                'expense_date'        => $request->payment_date,
                'user_id'             => auth()->id(),
                'status'              => 'Approved',
                'approved_by'         => auth()->id(),
                'approved_at'         => now(),
            ]);
        });

        return redirect()->route('admin.salesmen.index')->with('success', "Payment of ₨ " . number_format($request->amount) . " to {$salesman->name} recorded successfully.");
    }

    public function ledger()
    {
        $salesmen = Salesman::with(['purchases' => function ($q) {
            $q->with('reagent')->orderBy('purchase_date', 'desc');
        }, 'payments' => function ($q) {
            $q->orderBy('payment_date', 'desc');
        }])->orderByDesc('total_due')->get();

        $totalDue  = $salesmen->sum('total_due');
        $totalPaid = 0;
        $totalPurchases = 0;
        foreach ($salesmen as $s) {
            $totalPaid      += $s->payments->sum('amount');
            $totalPurchases += $s->purchases->sum('total_price');
        }

        return view('salesmen.ledger', compact('salesmen', 'totalDue', 'totalPaid', 'totalPurchases'));
    }

    public function receipt(SalesmanPayment $payment)
    {
        $payment->load('salesman', 'recordedBy');
        return view('salesmen.receipt', compact('payment'));
    }
}
