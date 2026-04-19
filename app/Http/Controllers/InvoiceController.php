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
            
            $patient = Patient::findOrFail($validated['patient_id']);

            $invoice = $this->billingService->createInvoice(
                $patient,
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

    /**
     * Auto-generate an invoice from a lab report's tests (when no invoice exists yet)
     * and redirect to the invoice show page for printing.
     */
    public function generateSlipFromReport(\App\Models\LabReport $labReport)
    {
        // Check if invoice already exists for this lab report
        $existing = Invoice::where('lab_report_id', $labReport->id)->first();
        if ($existing) {
            return redirect()->route('invoices.show', ['invoice' => $existing->id, 'auto_print' => 1]);
        }

        $labReport->load('patient', 'results');

        // Get unique test IDs from the lab report results
        $testIds = $labReport->results->pluck('test_id')->unique()->filter()->values();

        if ($testIds->isEmpty()) {
            return redirect()->back()->with('error', 'No tests found in this report to generate a slip.');
        }

        $itemsData = $testIds->map(fn($id) => [
            'type' => 'test',
            'id' => $id,
            'quantity' => 1,
        ])->toArray();

        $invoice = $this->billingService->createInvoice(
            $labReport->patient,
            $itemsData,
            auth()->id(),
            null, // no discount
            null, // no discount value
            $labReport->id
        );

        return redirect()->route('invoices.show', ['invoice' => $invoice->id, 'auto_print' => 1]);
    }
}
