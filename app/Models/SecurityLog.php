<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityLog extends Model
{
    /**
     * Disable default timestamps — we only use created_at.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'action',
        'ip_address',
    ];

    // ─── Actions Constants ─────────────────────────────────

    public const ACTION_PASSWORD_CHANGE  = 'password_change';
    public const ACTION_PASSWORD_RESET   = 'password_reset';
    public const ACTION_ACCOUNT_LOCKED   = 'account_locked';
    public const ACTION_ACCOUNT_UNLOCKED = 'account_unlocked';

    // ─── Relationships ─────────────────────────────────────

    /**
     * The user this log entry belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Helper ────────────────────────────────────────────

    /**
     * Create a security log entry.
     */
    public static function log(int $userId, string $action, ?string $ipAddress = null): static
    {
        return static::create([
            'user_id'    => $userId,
            'action'     => $action,
            'ip_address' => $ipAddress ?? request()->ip(),
        ]);
    }
}
