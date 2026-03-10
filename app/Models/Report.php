<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Report extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'package_id',
        'report_number',
        'report_date',
        'created_by',
        'verification_token',
        'qr_code_path',
        'verified_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'report_date'  => 'date',
            'verified_at'  => 'datetime',
        ];
    }

    // ─── Constants ────────────────────────────────────────

    public const STATUS_PENDING   = 'pending';
    public const STATUS_COMPLETED = 'completed';

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the patient this report belongs to.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the package this report originated from (if any).
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get the referring doctor (user) for this report.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Get the user who created this report.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all test entries for this report.
     */
    public function reportTests(): HasMany
    {
        return $this->hasMany(ReportTest::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    /**
     * Scope: search reports by report number, patient name, or MR number.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('report_number', 'like', "%{$term}%")
              ->orWhereHas('patient', function (Builder $pq) use ($term) {
                  $pq->where('name', 'like', "%{$term}%")
                     ->orWhere('mr_number', 'like', "%{$term}%");
              });
        });
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the report is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the report is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if the report can be edited by the given user.
     * - Pending reports: Admin and Technician can edit
     * - Completed reports: only Admin can edit
     */
    public function isEditableBy(User $user): bool
    {
        if ($this->isPending()) {
            return $user->isAdmin() || $user->isTechnician();
        }

        // Completed reports can only be edited by Admin
        return $user->isAdmin();
    }

    /**
     * Generate a unique 64-character verification token.
     */
    public function generateVerificationToken(): string
    {
        do {
            $token = Str::random(64);
        } while (static::where('verification_token', $token)->exists());

        return $token;
    }
}
