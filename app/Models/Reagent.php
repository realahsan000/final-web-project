<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reagent extends Model
{
    // ─── Stock Status Constants ────────────────────────────
    const STATUS_NORMAL = 'Normal';
    const STATUS_LOW = 'Low';
    const STATUS_CRITICAL = 'Critical';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'item_code',
        'category',
        'quantity',
        'unit',
        'minimum_level',
        'stock_status',
        'supplier',
        'description',
        'is_active',
        'notes',
        'last_updated',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'float',
            'minimum_level' => 'float',
            'is_active' => 'boolean',
            'last_updated' => 'datetime',
        ];
    }

    // ─── Stock Status Logic ───────────────────────────────

    /**
     * Calculate the appropriate stock status based on quantity vs minimum_level.
     * Critical: quantity <= 25% of minimum_level
     * Low: quantity <= minimum_level
     * Normal: quantity > minimum_level
     */
    public function calculateStockStatus(): string
    {
        if ($this->minimum_level <= 0) {
            return self::STATUS_NORMAL;
        }

        $criticalThreshold = $this->minimum_level * 0.25;

        if ($this->quantity <= $criticalThreshold) {
            return self::STATUS_CRITICAL;
        }

        if ($this->quantity <= $this->minimum_level) {
            return self::STATUS_LOW;
        }

        return self::STATUS_NORMAL;
    }

    /**
     * Get the stock deficit (how much is needed to reach minimum level).
     */
    public function getStockDeficitAttribute(): float
    {
        $deficit = $this->minimum_level - $this->quantity;
        return max(0, $deficit);
    }

    /**
     * Check if this reagent is in low or critical stock.
     */
    public function isLowStock(): bool
    {
        return in_array($this->stock_status, [self::STATUS_LOW, self::STATUS_CRITICAL]);
    }

    /**
     * Check if this reagent is in critical stock.
     */
    public function isCritical(): bool
    {
        return $this->stock_status === self::STATUS_CRITICAL;
    }

    // ─── Query Scopes ─────────────────────────────────────

    /**
     * Scope: only low or critical stock items.
     */
    public function scopeLowStock($query)
    {
        return $query->whereIn('stock_status', [self::STATUS_LOW, self::STATUS_CRITICAL]);
    }

    /**
     * Scope: only critical stock items.
     */
    public function scopeCritical($query)
    {
        return $query->where('stock_status', self::STATUS_CRITICAL);
    }

    /**
     * Scope: only normal stock items.
     */
    public function scopeNormal($query)
    {
        return $query->where('stock_status', self::STATUS_NORMAL);
    }

    /**
     * Scope: filter by category.
     */
    public function scopeOfCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: filter by supplier.
     */
    public function scopeOfSupplier($query, string $supplier)
    {
        return $query->where('supplier', $supplier);
    }

    /**
     * Scope: only active reagents.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the batches for the reagent.
     */
    public function batches()
    {
        return $this->hasMany(ReagentBatch::class);
    }

    /**
     * Get the stock movement history for the reagent.
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
