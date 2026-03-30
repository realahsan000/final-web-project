<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Patient extends Authenticatable
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'mr_number',
        'name',
        'age',
        'gender',
        'marital_status',
        'phone',
        'cnic',
        'address',
        'referring_doctor',
        'doctor_id',
        'consultant_doctor',
        'email',
        'password',
        'blood_group',
        'registration_date',
        'created_by',
        'phone_verified_at',
        'portal_enabled',
        'sample_source',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age'               => 'integer',
            'registration_date' => 'date',
            'portal_enabled'    => 'boolean',
            'phone_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the referring doctor for this patient.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the user who registered this patient.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class , 'created_by');
    }

    /**
     * Get all visits for this patient.
     */
    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
    }

    /**
     * Get all reports for this patient.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get all lab reports (R9) for this patient.
     */
    public function labReports(): HasMany
    {
        return $this->hasMany(LabReport::class);
    }

    /**
     * Get all invoices for this patient.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get all appointments (R23) for this patient.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get all portal notifications for this patient.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(PatientNotification::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    /**
     * Scope: search patients by MR number, name, or phone (partial match).
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('mr_number', 'like', "%{$term}%")
                ->orWhere('name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    /**
     * Scope: optimized smart search with exact-MR-match priority.
     *
     * - MR Number: prefix LIKE (index-friendly) + exact match ordering
     * - Name: partial LIKE (uses index on short prefix)
     * - Phone: prefix LIKE (index-friendly)
     */
    public function scopeSmartSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $term = trim($term);

        return $query->where(function (Builder $q) use ($term) {
            $q->where('mr_number', '=', $term) // exact MR match (fastest)
                ->orWhere('mr_number', 'like', "{$term}%") // MR prefix
                ->orWhere('name', 'like', "%{$term}%") // partial name
                ->orWhere('phone', 'like', "{$term}%"); // phone prefix
        })
            // Bring exact MR matches to the top
            ->orderByRaw('CASE WHEN mr_number = ? THEN 0 WHEN mr_number LIKE ? THEN 1 ELSE 2 END', [$term, "{$term}%"]);
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Get the total outstanding dues for the patient from all unpaid or partially paid invoices.
     */
    public function getOutstandingDuesAttribute(): float
    {
        return $this->invoices()
            ->whereIn('status', ['Unpaid', 'Partial'])
            ->get()
            ->sum(function ($invoice) {
                return max(0, $invoice->total_amount - $invoice->paid_amount);
            });
    }

    /**
     * Check if the patient can be safely deleted.
     * A patient cannot be deleted if they have any visit records.
     */
    public function isDeletable(): bool
    {
        return $this->visits()->count() === 0;
    }

    /**
     * Check if the patient has portal access enabled.
     */
    public function hasPortalAccess(): bool
    {
        return $this->portal_enabled && $this->password !== null;
    }
}
