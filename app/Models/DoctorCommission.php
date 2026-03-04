<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorCommission extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'invoice_id',
        'invoice_amount',
        'commission_amount',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'invoice_amount'    => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'paid_at'           => 'datetime',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    // ─── Helpers ───────────────────────────────────────────

    public function isPending(): bool
    {
        return strtolower($this->status) === 'pending';
    }

    public function isPaid(): bool
    {
        return strtolower($this->status) === 'paid';
    }
}
