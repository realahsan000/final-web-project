<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id', 'item_type', 'item_id', 'description',
        'unit_price', 'quantity', 'total'
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function item()
    {
        return $this->morphTo();
    }

    public function getRelatedTestAttribute()
    {
        if ($this->item_type === 'App\Models\Test' || $this->item_type === 'App\Models\Package') {
            return $this->item;
        }
        return null;
    }
}
