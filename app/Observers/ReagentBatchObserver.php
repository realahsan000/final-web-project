<?php

namespace App\Observers;

use App\Models\ReagentBatch;

class ReagentBatchObserver
{
    /**
     * Handle the ReagentBatch "saving" event.
     * This fires before created/updated.
     */
    public function saving(ReagentBatch $batch): void
    {
        // Auto-calculate expiry status
        $batch->expiry_status = $batch->calculateExpiryStatus();
    }

    /**
     * Handle the ReagentBatch "saved" event.
     * This fires after created/updated (DB record exists/updated).
     */
    public function saved(ReagentBatch $batch): void
    {
        $this->syncReagentTotalQuantity($batch);
    }

    /**
     * Handle the ReagentBatch "deleted" event.
     */
    public function deleted(ReagentBatch $batch): void
    {
        $this->syncReagentTotalQuantity($batch);
    }

    /**
     * Sync the total active quantity back to the parent Reagent model.
     * We only sum batches that are NOT Expired.
     */
    private function syncReagentTotalQuantity(ReagentBatch $batch): void
    {
        $reagent = $batch->reagent;
        if (!$reagent)
            return;

        // Calculate total quantity of active (non-expired) batches
        $totalActiveQuantity = $reagent->batches()
            ->active()
            ->sum('quantity');

        // Update the Reagent quantity silently avoiding loops (using ReagentObserver)
        $reagent->quantity = $totalActiveQuantity;
        $reagent->last_updated = now();
        $reagent->save(); // This will trigger ReagentObserver which updates the low stock status correctly!
    }
}
