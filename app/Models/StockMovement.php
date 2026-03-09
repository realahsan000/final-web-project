<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    // Movement Type Constants
    public const TYPE_STOCK_IN = 'Stock In';
    public const TYPE_USAGE = 'Usage';
    public const TYPE_ADJUSTMENT = 'Adjustment';

    protected $fillable = [
        'reagent_id',
        'batch_id',
        'user_id',
        'movement_type',
        'quantity',
        'reference_note',
    ];

    protected $casts = [
        'quantity' => 'float',
    ];

    /**
     * Relationship: The reagent this movement belongs to.
     */
    public function reagent(): BelongsTo
    {
        return $this->belongsTo(Reagent::class);
    }

    /**
     * Relationship: The specific batch this movement belongs to (nullable).
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ReagentBatch::class , 'batch_id');
    }

    /**
     * Relationship: The user who recorded this movement.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
