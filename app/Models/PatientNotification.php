<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class PatientNotification extends Model
{
    // ─── Type Constants ──────────────────────────────────
    public const TYPE_REPORT_COMPLETED       = 'report_completed';
    public const TYPE_APPOINTMENT_CONFIRMED  = 'appointment_confirmed';
    public const TYPE_APPOINTMENT_CANCELLED  = 'appointment_cancelled';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'type',
        'title',
        'message',
        'data',
        'read_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data'    => 'array',
            'read_at' => 'datetime',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the patient this notification belongs to.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    /**
     * Scope: unread notifications only.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope: recent notifications (last 30 days).
     */
    public function scopeRecent(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->subDays(30));
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the notification has been read.
     */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    /**
     * Mark the notification as read.
     */
    public function markAsRead(): void
    {
        if (! $this->isRead()) {
            $this->update(['read_at' => now()]);
        }
    }

    /**
     * Get the icon name for the notification type.
     */
    public function typeIcon(): string
    {
        return match ($this->type) {
            self::TYPE_REPORT_COMPLETED      => 'document',
            self::TYPE_APPOINTMENT_CONFIRMED => 'calendar-check',
            self::TYPE_APPOINTMENT_CANCELLED => 'calendar-x',
            default                          => 'bell',
        };
    }

    /**
     * Get the color for the notification type.
     */
    public function typeColor(): string
    {
        return match ($this->type) {
            self::TYPE_REPORT_COMPLETED      => 'green',
            self::TYPE_APPOINTMENT_CONFIRMED => 'blue',
            self::TYPE_APPOINTMENT_CANCELLED => 'red',
            default                          => 'gray',
        };
    }
}
