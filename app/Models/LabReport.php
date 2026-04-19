<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class LabReport extends Model
{
    // ─── Status Constants ─────────────────────────────────
    const STATUS_PENDING   = 'Pending';
    const STATUS_COMPLETED = 'Completed';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'visit_id',
        'report_number',
        'report_date',
        'status',
        'total_amount',
        'paid_amount',
        'payment_status',
        'created_by',
        'specimen_id',
        'location',
        'account_number',
        'clinical_info',
        'requested_on',
        'collected_on',
        'reported_on',
        'verified_at',
        'comments',
        'remarks',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'report_date'   => 'date',
            'generated_at'  => 'datetime',
            'verified_at'   => 'datetime',
            'requested_on'  => 'datetime',
            'collected_on'  => 'datetime',
            'reported_on'   => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->specimen_id) {
                $model->specimen_id = app(\App\Services\SpecimenIdGenerator::class)->generate();
            }
            if (!$model->requested_on) {
                $model->requested_on = now();
            }
            if (!$model->collected_on) {
                $model->collected_on = now();
            }

            // Calculate visit number based on phone number history
            if ($model->patient_id) {
                $patient = \App\Models\Patient::find($model->patient_id);
                if ($patient && $patient->phone) {
                    $phone = $patient->phone;
                    $previousVisits = \App\Models\LabReport::whereHas('patient', function ($q) use ($phone) {
                        $q->where('phone', $phone);
                    })->count();
                    $model->visit_number = $previousVisits + 1;
                } else {
                    $model->visit_number = 1;
                }
            }
        });
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the patient this report belongs to.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the invoice for this report.
     */
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Get the visit this report is linked to.
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(PatientVisit::class, 'visit_id');
    }

    /**
     * Get the user who created this report.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who generated the PDF.
     */
    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    /**
     * Get all result entries for this report.
     */
    public function results(): HasMany
    {
        return $this->hasMany(ReportResult::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    /**
     * Scope: search reports by report number or patient name.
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
                     ->orWhere('mr_number', 'like', "%{$term}%")
                     ->orWhere('phone', 'like', "%{$term}%");
              });
        });
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the report is still pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the report has been completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function allResultsFilled(): bool
    {
        if ($this->results()->count() === 0) {
            return false;
        }

        return $this->results()->whereNull('result_value')->count() === 0;
    }

    /**
     * Get unique test IDs referenced by this report's results.
     */
    public function uniqueTestIds(): array
    {
        return $this->results()->distinct()->pluck('test_id')->toArray();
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
