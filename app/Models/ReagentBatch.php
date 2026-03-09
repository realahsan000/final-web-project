<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ReagentBatch extends Model
{
    use HasFactory;

    // Expiry Status Constants
    public const STATUS_VALID = 'Valid';
    public const STATUS_EXPIRING_SOON = 'Expiring Soon'; // <= 30 days
    public const STATUS_CRITICAL = 'Critical'; // <= 7 days
    public const STATUS_EXPIRED = 'Expired'; // < today

    protected $fillable = [
        'reagent_id',
        'batch_number',
        'purchase_date',
        'manufacture_date',
        'expiry_date',
        'quantity',
        'unit',
        'supplier',
        'invoice_number',
        'expiry_status',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'manufacture_date' => 'date',
        'expiry_date' => 'date',
        'quantity' => 'float',
    ];

    /**
     * Relationship: The reagent this batch belongs to.
     */
    public function reagent(): BelongsTo
    {
        return $this->belongsTo(Reagent::class);
    }

    /**
     * Relationship: Stock movements associated with this batch.
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class , 'batch_id');
    }

    /**
     * Determine the correct expiry status based on the expiry date.
     */
    public function calculateExpiryStatus(): string
    {
        if (!$this->expiry_date) {
            return self::STATUS_VALID;
        }

        $today = Carbon::today();
        $expiry = Carbon::parse($this->expiry_date)->startOfDay();

        $daysRemaining = $today->diffInDays($expiry, false); // false = return negative if past

        if ($daysRemaining < 0) {
            return self::STATUS_EXPIRED;
        }
        elseif ($daysRemaining <= 7) {
            return self::STATUS_CRITICAL;
        }
        elseif ($daysRemaining <= 30) {
            return self::STATUS_EXPIRING_SOON;
        }
        else {
            return self::STATUS_VALID;
        }
    }

    /**
     * Accessor: Get the number of days remaining until expiry.
     * Negative means elapsed days since expiry.
     */
    public function getDaysRemainingAttribute(): int
    {
        if (!$this->expiry_date)
            return 999;
        return (int)Carbon::today()->diffInDays(Carbon::parse($this->expiry_date)->startOfDay(), false);
    }

    /**
     * Helper: Is this batch expired?
     */
    public function isExpired(): bool
    {
        return $this->expiry_status === self::STATUS_EXPIRED || $this->getDaysRemainingAttribute() < 0;
    }

    /**
     * Helper: Is this batch critical?
     */
    public function isCritical(): bool
    {
        return $this->expiry_status === self::STATUS_CRITICAL;
    }

    /**
     * Helper: Is this batch expiring soon?
     */
    public function isExpiringSoon(): bool
    {
        return $this->expiry_status === self::STATUS_EXPIRING_SOON;
    }

    // --- Query Scopes ---

    public function scopeValid($query)
    {
        return $query->where('expiry_status', self::STATUS_VALID);
    }

    public function scopeExpiringSoon($query)
    {
        return $query->where('expiry_status', self::STATUS_EXPIRING_SOON);
    }

    public function scopeCritical($query)
    {
        return $query->where('expiry_status', self::STATUS_CRITICAL);
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_status', self::STATUS_EXPIRED);
    }

    public function scopeActive($query)
    {
        // Active means anything except expired
        return $query->where('expiry_status', '!=', self::STATUS_EXPIRED);
    }
}
