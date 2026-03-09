<?php

namespace App\Observers;

use App\Models\Reagent;

class ReagentObserver
{
    /**
     * Handle the Reagent "saving" event.
     * Auto-calculates stock_status and updates last_updated timestamp.
     */
    public function saving(Reagent $reagent): void
    {
        // Auto-calculate the stock status based on quantity vs minimum_level
        $reagent->stock_status = $reagent->calculateStockStatus();

        // Update the last_updated timestamp whenever stock changes
        if ($reagent->isDirty('quantity')) {
            $reagent->last_updated = now();
        }
    }
}
