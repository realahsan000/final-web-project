<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salesman extends Model
{
    protected $table = 'salesmen';

    protected $fillable = [
        'name',
        'phone',
        'company_name',
        'total_due',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'total_due' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function purchases()
    {
        return $this->hasMany(SalesmanPurchase::class);
    }

    public function payments()
    {
        return $this->hasMany(SalesmanPayment::class);
    }

    public function getTotalPurchasesAttribute(): float
    {
        return (float) $this->purchases()->sum('total_price');
    }

    public function getTotalPaymentsAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithDue($query)
    {
        return $query->where('total_due', '>', 0);
    }

    public function recalculateDue(): void
    {
        $totalPurchases = $this->purchases()->sum('total_price');
        $totalPayments  = $this->payments()->sum('amount');
        $this->update(['total_due' => max(0, $totalPurchases - $totalPayments)]);
    }
}
