<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'is_active',
        'must_change_password',
        'failed_attempts',
        'locked_until',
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
            'email_verified_at'    => 'datetime',
            'password'             => 'hashed',
            'is_active'            => 'boolean',
            'must_change_password' => 'boolean',
            'locked_until'         => 'datetime',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the role that this user belongs to.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get security log entries for this user.
     */
    public function securityLogs(): HasMany
    {
        return $this->hasMany(SecurityLog::class);
    }

    /**
     * Get patients registered by this user.
     */
    public function patients(): HasMany
    {
        return $this->hasMany(\App\Models\Patient::class, 'created_by');
    }

    /**
     * Get patient visits recorded by this user.
     */
    public function patientVisits(): HasMany
    {
        return $this->hasMany(\App\Models\PatientVisit::class, 'created_by');
    }

    /**
     * Get appointments created by this user (R23).
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(\App\Models\Appointment::class, 'created_by');
    }

    // ─── Role Helper Methods ───────────────────────────────

    /**
     * Check if the user has the Admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role?->name === 'Admin';
    }

    /**
     * Check if the user has the Receptionist role.
     */
    public function isReceptionist(): bool
    {
        return $this->role?->name === 'Receptionist';
    }

    /**
     * Check if the user has the Technician role.
     */
    public function isTechnician(): bool
    {
        return $this->role?->name === 'Technician';
    }

    /**
     * Check if the user account is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    // ─── Account Lockout Methods ───────────────────────────

    /**
     * Check if the account is currently locked.
     */
    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    /**
     * Get remaining lock duration in minutes.
     */
    public function lockRemainingMinutes(): int
    {
        if (! $this->isLocked()) {
            return 0;
        }

        return (int) ceil(Carbon::now()->diffInSeconds($this->locked_until) / 60);
    }

    /**
     * Increment failed login attempts. Lock account at threshold.
     */
    public function incrementFailedAttempts(): void
    {
        $this->increment('failed_attempts');

        if ($this->failed_attempts >= 5) {
            $this->lockAccount();
        }
    }

    /**
     * Lock the account for 30 minutes.
     */
    public function lockAccount(): void
    {
        $this->update([
            'locked_until'    => Carbon::now()->addMinutes(30),
            'failed_attempts' => 0,
        ]);

        SecurityLog::log($this->id, SecurityLog::ACTION_ACCOUNT_LOCKED);
    }

    /**
     * Unlock the account (auto or manual).
     */
    public function unlockAccount(): void
    {
        $this->update([
            'locked_until'    => null,
            'failed_attempts' => 0,
        ]);

        SecurityLog::log($this->id, SecurityLog::ACTION_ACCOUNT_UNLOCKED);
    }

    /**
     * Reset failed attempts on successful login.
     */
    public function resetFailedAttempts(): void
    {
        if ($this->failed_attempts > 0) {
            $this->update(['failed_attempts' => 0]);
        }
    }

    // ─── Password Methods ──────────────────────────────────

    /**
     * Check if user must change their password.
     */
    public function mustChangePassword(): bool
    {
        return (bool) $this->must_change_password;
    }
}
