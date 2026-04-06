<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Patient;
use App\Models\Test;
use App\Models\Package;
use Illuminate\Support\Facades\DB;
use Exception;

class BillingService
{
    /**
     * Create a new invoice containing tests or packages
     */
    public function createInvoice(Patient $patient, array $itemsData, int $createdBy, ?string $discountType = null, ?float $discountValue = null, ?int $labReportId = null, ?string $expectedReportDate = null)
    {
        return DB::transaction(function () use ($patient, $itemsData, $discountType, $discountValue, $labReportId, $createdBy, $expectedReportDate) {

            // 1. Calculate Subtotal
            $subtotal = 0;
            $itemsToInsert = [];

            foreach ($itemsData as $item) {
                $unitPrice = 0;
                $description = '';

                if ($item['type'] === 'test') {
                    $test = Test::findOrFail($item['id']);
                    $unitPrice = $test->price;
                    $description = $test->name;
                    $modelType = Test::class;
                }
                elseif ($item['type'] === 'package') {
                    $package = Package::findOrFail($item['id']);
                    $unitPrice = $package->total_price;
                    $description = $package->name;
                    $modelType = Package::class;
                }
                else {
                    throw new Exception("Invalid item type");
                }

                $quantity = $item['quantity'] ?? 1;
                $total = $unitPrice * $quantity;
                $subtotal += $total;

                $itemsToInsert[] = [
                    'item_type' => $modelType,
                    'item_id' => $item['id'],
                    'description' => $description,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'total' => $total,
                ];
            }

            // 2. Calculate Discount & Total
            $discountAmount = 0;
            if ($discountType && $discountValue) {
                if ($discountType === 'percentage') {
                    $discountAmount = ($subtotal * $discountValue) / 100;
                }
                elseif ($discountType === 'fixed') {
                    $discountAmount = $discountValue;
                }
            }

            // Prevent negative total
            $totalAmount = max(0, $subtotal - $discountAmount);

            // 3. Create Invoice
            $invoice = Invoice::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'patient_id' => $patient->id,
                'lab_report_id' => $labReportId,
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'total_amount' => $totalAmount,
                'paid_amount' => 0.00,
                'expected_report_date' => $expectedReportDate,
                'status' => $totalAmount == 0 ? 'Paid' : 'Unpaid',
                'created_by' => $createdBy,
            ]);

            // 4. Create Items
            foreach ($itemsToInsert as $insertItem) {
                $invoice->items()->create($insertItem);
            }

            // 5. Auto-generate doctor commission (R16)
            try {
                $commissionService = app(CommissionService::class);
                $commissionService->generateCommission($invoice);
            } catch (\Exception $e) {
                // Log but don't fail invoice creation if commission fails
                \Illuminate\Support\Facades\Log::warning('Commission generation failed for invoice #' . $invoice->id . ': ' . $e->getMessage());
            }

            return $invoice;
        });
    }

    /**
     * Update an existing invoice (used when editing a lab report).
     */
    public function updateInvoice(Invoice $invoice, array $itemsData, ?string $discountType = null, ?float $discountValue = null, float $paidAmount = 0.00)
    {
        return DB::transaction(function () use ($invoice, $itemsData, $discountType, $discountValue, $paidAmount) {

            // 1. Calculate new Subtotal
            $subtotal = 0;
            $itemsToInsert = [];

            foreach ($itemsData as $item) {
                $unitPrice = 0;
                $description = '';

                if ($item['type'] === 'test') {
                    $test = Test::findOrFail($item['id']);
                    $unitPrice = $test->price;
                    $description = $test->name;
                    $modelType = Test::class;
                } elseif ($item['type'] === 'package') {
                    $package = Package::findOrFail($item['id']);
                    $unitPrice = $package->total_price;
                    $description = $package->name;
                    $modelType = Package::class;
                } else {
                    throw new Exception("Invalid item type");
                }

                $quantity = $item['quantity'] ?? 1;
                $total = $unitPrice * $quantity;
                $subtotal += $total;

                $itemsToInsert[] = [
                    'item_type' => $modelType,
                    'item_id' => $item['id'],
                    'description' => $description,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'total' => $total,
                ];
            }

            // 2. Calculate Discount & Total
            $discountAmount = 0;
            if ($discountType && $discountValue) {
                if ($discountType === 'percentage') {
                    $discountAmount = ($subtotal * $discountValue) / 100;
                } elseif ($discountType === 'fixed') {
                    $discountAmount = $discountValue;
                }
            }

            $totalAmount = max(0, $subtotal - $discountAmount);

            // 3. Update Invoice Header
            $invoice->subtotal = $subtotal;
            $invoice->discount_type = $discountType;
            $invoice->discount_value = $discountValue;
            $invoice->total_amount = $totalAmount;
            
            // Advance payment update (if provided, it updates the initial paid amount)
            if ($paidAmount > 0) {
                $invoice->paid_amount = $paidAmount;
            }

            if ($invoice->total_amount == 0) {
                $invoice->status = 'Paid';
            } elseif ($invoice->paid_amount >= $invoice->total_amount) {
                $invoice->status = 'Paid';
            } elseif ($invoice->paid_amount > 0) {
                $invoice->status = 'Partial';
            } else {
                $invoice->status = 'Unpaid';
            }

            $invoice->save();

            // 4. Replace Items
            $invoice->items()->delete();
            foreach ($itemsToInsert as $insertItem) {
                $invoice->items()->create($insertItem);
            }

            // 5. Update/Regenerate doctor commission (R16)
            try {
                if ($invoice->commission) {
                    $invoice->commission()->delete();
                }
                $commissionService = app(CommissionService::class);
                $commissionService->generateCommission($invoice);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Commission regeneration failed for invoice #' . $invoice->id . ': ' . $e->getMessage());
            }

            return $invoice;
        });
    }

    /**
     * Add a payment to an existing invoice
     */
    public function addPayment(Invoice $invoice, float $amount, string $paymentMethod, int $receivedBy, ?string $notes = null)
    {
        return DB::transaction(function () use ($invoice, $amount, $paymentMethod, $receivedBy, $notes) {

            $remaining = $invoice->total_amount - $invoice->paid_amount;

            if ($amount > $remaining) {
                throw new Exception("Payment amount cannot exceed the remaining balance of $remaining");
            }

            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'patient_id' => $invoice->patient_id,
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'payment_date' => now(),
                'received_by' => $receivedBy,
                'notes' => $notes,
            ]);

            // Update Invoice Totals
            $invoice->paid_amount += $amount;

            if ($invoice->paid_amount >= $invoice->total_amount) {
                $invoice->status = 'Paid';
            }
            elseif ($invoice->paid_amount > 0) {
                $invoice->status = 'Partial';
            }
            else {
                $invoice->status = 'Unpaid';
            }

            $invoice->save();

            return $payment;
        });
    }

    private function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $lastInvoice = Invoice::whereYear('created_at', $year)->orderBy('id', 'desc')->first();

        if (!$lastInvoice) {
            $number = 1;
        }
        else {
            $parts = explode('-', $lastInvoice->invoice_number);
            $number = intval(end($parts)) + 1;
        }

        return 'INV-' . $year . '-' . str_pad((string)$number, 5, '0', STR_PAD_LEFT);
    }
}
