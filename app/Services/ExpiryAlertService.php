<?php

namespace App\Services;

use App\Models\ReagentBatch;
use Carbon\Carbon;

class ExpiryAlertService
{
    /**
     * Get expiring and expired items, usually for lists or reports.
     * Optionally exclude expired if we only want active alerts.
     */
    public function getExpiringItems($includeExpired = true)
    {
        $query = ReagentBatch::with('reagent')
            ->whereIn('expiry_status', [
            ReagentBatch::STATUS_EXPIRING_SOON,
            ReagentBatch::STATUS_CRITICAL,
            ReagentBatch::STATUS_EXPIRED
        ]);

        if (!$includeExpired) {
            $query->where('expiry_status', '!=', ReagentBatch::STATUS_EXPIRED);
        }

        // Custom sort logic: Expired first, then Critical, then Expiring Soon.
        // Fallback simple sort by expiry_date ascending
        return $query->orderBy('expiry_date', 'asc')->get();
    }

    /**
     * Get the count of expiring items (for notification badges).
     * Includes Expiring Soon, Critical, and optionally Expired.
     */
    public function getAlertCount(): int
    {
        return ReagentBatch::whereIn('expiry_status', [
            ReagentBatch::STATUS_EXPIRING_SOON,
            ReagentBatch::STATUS_CRITICAL,
            ReagentBatch::STATUS_EXPIRED
        ])->count();
    }

    /**
     * Get summary statistics for the expiry dashboard
     */
    public function getDashboardSummary(): array
    {
        return [
            'total_expiring' => ReagentBatch::where('expiry_status', ReagentBatch::STATUS_EXPIRING_SOON)->count(),
            'total_critical' => ReagentBatch::where('expiry_status', ReagentBatch::STATUS_CRITICAL)->count(),
            'total_expired' => ReagentBatch::where('expiry_status', ReagentBatch::STATUS_EXPIRED)->count(),
            'total_valid' => ReagentBatch::where('expiry_status', ReagentBatch::STATUS_VALID)->count(),
        ];
    }

    /**
     * Perform a batch scan to recalculate the expiry status of ALL batches.
     * This is intended to be run by a daily scheduled cron task.
     */
    public function scanAllExpiries(): array
    {
        $batches = ReagentBatch::all();
        $updatedCount = 0;

        foreach ($batches as $batch) {
            $oldStatus = $batch->expiry_status;
            $newStatus = $batch->calculateExpiryStatus();

            if ($oldStatus !== $newStatus) {
                // Changing status triggers the Observer -> updating reagent total quantity if expired
                $batch->save();
                $updatedCount++;
            }
        }

        return [
            'total_scanned' => $batches->count(),
            'total_updated' => $updatedCount,
        ];
    }

    /**
     * Get filtered report data
     */
    public function getFilteredReport(array $filters)
    {
        $query = ReagentBatch::with('reagent');

        if (!empty($filters['status'])) {
            $query->where('expiry_status', $filters['status']);
        }
        else {
            // Default: show everything that isn't completely generic/valid without explicit ask
            $query->whereIn('expiry_status', [
                ReagentBatch::STATUS_EXPIRING_SOON,
                ReagentBatch::STATUS_CRITICAL,
                ReagentBatch::STATUS_EXPIRED
            ]);
        }

        if (!empty($filters['supplier'])) {
            // Check batch level supplier, fallback to reagent supplier conceptually
            $query->where('supplier', $filters['supplier']);
        }

        if (!empty($filters['reagent_id'])) {
            $query->where('reagent_id', $filters['reagent_id']);
        }

        if (!empty($filters['from_date']) && !empty($filters['to_date'])) {
            $query->whereBetween('expiry_date', [$filters['from_date'], $filters['to_date']]);
        }

        return $query->orderBy('expiry_date', 'asc')->get();
    }
}
