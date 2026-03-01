<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailySalesReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_date',
        'total_invoices',
        'total_revenue',
        'total_discounts',
        'net_receivable',
        'invoice_cash_received',
        'invoice_card_received',
        'invoice_online_received',
        'total_received',
        'total_pending',
        'opening_cash',
        'closing_cash',
        'cash_in',
        'cash_out',
        'calculated_cash_in_drawer',
        'status',
        'finalized_by',
        'finalized_at',
    ];

    protected $casts = [
        'report_date' => 'date',
        'finalized_at' => 'datetime',
        'total_revenue' => 'decimal:2',
        'total_discounts' => 'decimal:2',
        'net_receivable' => 'decimal:2',
        'invoice_cash_received' => 'decimal:2',
        'invoice_card_received' => 'decimal:2',
        'invoice_online_received' => 'decimal:2',
        'total_received' => 'decimal:2',
        'total_pending' => 'decimal:2',
        'opening_cash' => 'decimal:2',
        'closing_cash' => 'decimal:2',
        'cash_in' => 'decimal:2',
        'cash_out' => 'decimal:2',
        'calculated_cash_in_drawer' => 'decimal:2',
    ];

    public function finalizer(): BelongsTo
    {
        return $this->belongsTo(User::class , 'finalized_by');
    }
}
