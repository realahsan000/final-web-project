<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\DoctorCommission;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommissionService
{
    /**
     * Generate a commission record for the given invoice.
     * Only creates a commission if:
     * - The invoice's patient has a linked doctor_id
     * - The doctor is active
     * - No commission already exists for this invoice (unique constraint)
     */
    public function generateCommission(Invoice $invoice): ?DoctorCommission
    {
        $patient = $invoice->patient;

        if (!$patient || !$patient->doctor_id) {
            return null;
        }

        $doctor = Doctor::find($patient->doctor_id);

        if (!$doctor || !$doctor->isActive()) {
            return null;
        }

        // Check if commission already exists for this invoice
        if (DoctorCommission::where('invoice_id', $invoice->id)->exists()) {
            return null;
        }

        $invoiceAmount = (float) $invoice->total_amount;
        $commissionAmount = $doctor->calculateCommission($invoiceAmount);

        return DoctorCommission::create([
            'doctor_id'         => $doctor->id,
            'patient_id'        => $patient->id,
            'invoice_id'        => $invoice->id,
            'invoice_amount'    => $invoiceAmount,
            'commission_amount' => $commissionAmount,
            'status'            => 'pending',
        ]);
    }

    /**
     * Recalculate commission if invoice totals have changed.
     */
    public function recalculateCommission(Invoice $invoice): ?DoctorCommission
    {
        $commission = DoctorCommission::where('invoice_id', $invoice->id)->first();

        if (!$commission) {
            // Try generating it if it doesn't exist
            return $this->generateCommission($invoice);
        }

        $doctor = $commission->doctor;

        if (!$doctor) {
            $commission->delete();
            return null;
        }

        $invoiceAmount = (float) $invoice->total_amount;
        $commissionAmount = $doctor->calculateCommission($invoiceAmount);

        $commission->update([
            'invoice_amount'    => $invoiceAmount,
            'commission_amount' => $commissionAmount,
        ]);

        return $commission;
    }

    /**
     * Delete commission record when invoice is deleted.
     */
    public function deleteCommission(Invoice $invoice): bool
    {
        return DoctorCommission::where('invoice_id', $invoice->id)->delete() > 0;
    }

    /**
     * Mark a commission as paid. Prevents double-payment.
     */
    public function markAsPaid(DoctorCommission $commission): DoctorCommission
    {
        if ($commission->isPaid()) {
            throw new \Exception('Commission has already been marked as paid.');
        }

        $commission->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        return $commission;
    }
}
