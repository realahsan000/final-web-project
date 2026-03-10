<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmsNotification extends Model
{
    // ─── Status Constants ─────────────────────────────────
    public const STATUS_PENDING = 'pending';
    public const STATUS_SENT    = 'sent';
    public const STATUS_FAILED  = 'failed';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'phone_number',
        'message',
        'status',
        'provider_response',
        'sent_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the patient this SMS was sent to.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the SMS is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the SMS was sent successfully.
     */
    public function isSent(): bool
    {
        return $this->status === self::STATUS_SENT;
    }

    /**
     * Check if the SMS failed.
     */
    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Get the status badge CSS class.
     */
    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_SENT    => 'green',
            self::STATUS_FAILED  => 'red',
            self::STATUS_PENDING => 'yellow',
            default              => 'gray',
        };
    }
}
