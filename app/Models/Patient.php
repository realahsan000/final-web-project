<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Patient extends Model
{
    use SoftDeletes;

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
        'phone',
        'address',
        'referring_doctor',
        'registration_date',
        'created_by',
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
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the user who registered this patient.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all visits for this patient.
     */
    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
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

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the patient can be safely deleted.
     * A patient cannot be deleted if they have any visit records.
     */
    public function isDeletable(): bool
    {
        return $this->visits()->count() === 0;
    }
}
