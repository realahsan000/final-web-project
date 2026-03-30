<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesmanPurchase extends Model
{
    protected $fillable = [
        'salesman_id',
        'reagent_id',
        'item_description',
        'quantity',
        'unit_price',
        'total_price',
        'purchase_date',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity'      => 'decimal:2',
            'unit_price'    => 'decimal:2',
            'total_price'   => 'decimal:2',
            'purchase_date' => 'date',
        ];
    }

    public function salesman()
    {
        return $this->belongsTo(Salesman::class);
    }

    public function reagent()
    {
        return $this->belongsTo(Reagent::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
