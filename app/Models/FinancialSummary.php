<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_type',
        'start_date',
        'end_date',
        'total_revenue',
        'total_collected',
        'total_discounts',
        'total_pending',
        'total_invoices_generated',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_revenue' => 'decimal:2',
        'total_collected' => 'decimal:2',
        'total_discounts' => 'decimal:2',
        'total_pending' => 'decimal:2',
    ];
}
