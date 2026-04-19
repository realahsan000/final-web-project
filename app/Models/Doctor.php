<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Doctor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'doctor_name',
        'phone',
        'shortcut_id',
        'photo_path',
        'commission_type',
        'commission_value',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'commission_value' => 'decimal:2',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get all patients referred by this doctor.
     */
    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Get all commission records for this doctor.
     */
    public function commissions(): HasMany
    {
        return $this->hasMany(DoctorCommission::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    /**
     * Scope: only active doctors.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Calculate commission amount for a given invoice total.
     */
    public function calculateCommission(float $invoiceTotal): float
    {
        if ($this->commission_type === 'percentage') {
            return round(($invoiceTotal * $this->commission_value) / 100, 2);
        }

        // Fixed commission
        return (float) $this->commission_value;
    }

    /**
     * Check if the doctor is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
