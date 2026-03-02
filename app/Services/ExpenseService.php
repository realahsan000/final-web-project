<?php

namespace App\Services;

use App\Models\Expense;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ExpenseService
{
    /**
     * Threshold amount above which expenses require Admin approval
     */
    const APPROVAL_THRESHOLD = 5000;

    /**
     * Record a new expense
     * @param array $data
     * @param UploadedFile|null $attachment
     * @return Expense
     */
    public function recordExpense(array $data, ?UploadedFile $attachment = null): Expense
    {
        // Determine Status based on Threshold Amount
        $status = 'Approved';
        if ($data['amount'] > self::APPROVAL_THRESHOLD) {
            $status = 'Pending';
        }

        $expense = Expense::create([
            'expense_category_id' => $data['expense_category_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'expense_date' => $data['expense_date'],
            'vendor' => $data['vendor'] ?? null,
            'reference_number' => $data['reference_number'] ?? null,
            'user_id' => auth()->id(),
            'status' => $status,
        ]);

        if ($attachment) {
            $path = $attachment->store('expenses', 'public');
            $expense->attachments()->create([
                'file_path' => $path,
                'file_name' => $attachment->getClientOriginalName(),
                'file_type' => $attachment->getClientMimeType(),
            ]);
        }

        return $expense;
    }

    /**
     * Approve a pending expense
     */
    public function approveExpense(Expense $expense, int $adminId): void
    {
        $expense->update([
            'status' => 'Approved',
            'approved_by' => $adminId,
            'approved_at' => now(),
        ]);
    }

    /**
     * Reject a pending expense
     */
    public function rejectExpense(Expense $expense, int $adminId): void
    {
        $expense->update([
            'status' => 'Rejected',
            'approved_by' => $adminId,
            'approved_at' => now(),
        ]);
    }
}
