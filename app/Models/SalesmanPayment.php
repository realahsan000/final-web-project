<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesmanPayment extends Model
{
    protected $fillable = [
        'salesman_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function salesman()
    {
        return $this->belongsTo(Salesman::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
