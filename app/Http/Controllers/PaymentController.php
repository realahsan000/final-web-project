<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Invoice;
use App\Services\BillingService;
use App\Http\Requests\StorePaymentRequest;

class PaymentController extends Controller
{
    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function store(StorePaymentRequest $request, Invoice $invoice)
    {
        try {
            $validated = $request->validated();

            $this->billingService->addPayment(
                $invoice,
                $validated['amount'],
                $validated['payment_method'],
                auth()->id(),
                $validated['notes'] ?? null
            );

            return back()->with('success', 'Payment recorded successfully.');
        }
        catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error recording payment: ' . $e->getMessage());
        }
    }
}
