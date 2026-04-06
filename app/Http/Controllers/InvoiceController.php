<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Test;
use App\Models\Package;
use App\Services\BillingService;
use App\Http\Requests\StoreInvoiceRequest;

class InvoiceController extends Controller
{
    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index()
    {
        $invoices = Invoice::with(['patient', 'creator'])->latest()->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::select('id', 'name', 'mr_number')->get();
        $tests = Test::where('is_active', true)->get();
        $packages = Package::where('is_active', true)->get();
        return view('invoices.create', compact('patients', 'tests', 'packages'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        try {
            $validated = $request->validated();

            $invoice = $this->billingService->createInvoice(
                Patient::findOrFail($validated['patient_id']),
                $validated['items'],
                auth()->id(),
                $validated['discount_type'] ?? null,
                $validated['discount_value'] ?? null,
                $validated['lab_report_id'] ?? null
            );

            return redirect()->route('invoices.show', $invoice->id)->with('success', 'Invoice generated successfully.');
        }
        catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error generating invoice: ' . $e->getMessage());
        }
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'items.item', 'payments.receiver', 'creator', 'labReport']);
        return view('invoices.show', compact('invoice'));
    }
}
