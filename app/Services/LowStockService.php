<?php

namespace App\Services;

use App\Models\Reagent;
use Illuminate\Support\Carbon;

class LowStockService
{
    /**
     * Get all low or critical stock items.
     */
    public function getLowStockItems()
    {
        return Reagent::lowStock()
            ->orderByRaw("CASE stock_status WHEN 'Critical' THEN 1 WHEN 'Low' THEN 2 ELSE 3 END")
            ->orderBy('quantity')
            ->get();
    }

    /**
     * Get only critical stock items.
     */
    public function getCriticalItems()
    {
        return Reagent::critical()
            ->orderBy('quantity')
            ->get();
    }

    /**
     * Get dashboard summary statistics.
     */
    public function getDashboardSummary(): array
    {
        return [
            'total_items' => Reagent::count(),
            'low_stock_count' => Reagent::where('stock_status', Reagent::STATUS_LOW)->count(),
            'critical_count' => Reagent::where('stock_status', Reagent::STATUS_CRITICAL)->count(),
            'normal_count' => Reagent::where('stock_status', Reagent::STATUS_NORMAL)->count(),
            'recently_updated' => Reagent::whereNotNull('last_updated')
            ->orderByDesc('last_updated')
            ->limit(5)
            ->get(),
        ];
    }

    /**
     * Get low stock count for notification badge.
     */
    public function getLowStockCount(): int
    {
        return Reagent::lowStock()->count();
    }

    /**
     * Get filtered low stock report.
     */
    public function getFilteredReport(array $filters = [])
    {
        $query = Reagent::lowStock();

        if (!empty($filters['category'])) {
            $query->ofCategory($filters['category']);
        }

        if (!empty($filters['supplier'])) {
            $query->ofSupplier($filters['supplier']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('last_updated', '>=', Carbon::parse($filters['date_from'])->startOfDay());
        }

        if (!empty($filters['date_to'])) {
            $query->where('last_updated', '<=', Carbon::parse($filters['date_to'])->endOfDay());
        }

        return $query
            ->orderByRaw("CASE stock_status WHEN 'Critical' THEN 1 WHEN 'Low' THEN 2 ELSE 3 END")
            ->orderBy('quantity')
            ->get();
    }

    /**
     * Update stock status for a single reagent.
     */
    public function updateStockStatus(Reagent $reagent): Reagent
    {
        $reagent->stock_status = $reagent->calculateStockStatus();
        $reagent->saveQuietly(); // avoid observer loop
        return $reagent;
    }

    /**
     * Scan all inventory and update stock statuses.
     * Used by the scheduled command.
     */
    public function scanAllInventory(): array
    {
        $reagents = Reagent::all();
        $updated = 0;

        foreach ($reagents as $reagent) {
            $newStatus = $reagent->calculateStockStatus();
            if ($reagent->stock_status !== $newStatus) {
                $reagent->stock_status = $newStatus;
                $reagent->saveQuietly();
                $updated++;
            }
        }

        return [
            'total_scanned' => $reagents->count(),
            'statuses_updated' => $updated,
            'low_stock' => Reagent::lowStock()->count(),
            'critical' => Reagent::critical()->count(),
        ];
    }
}
