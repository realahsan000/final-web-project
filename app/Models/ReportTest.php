<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportTest extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'report_id',
        'test_id',
        'price_snapshot',
        'result_value',
        'normal_min',
        'normal_max',
        'unit_snapshot',
        'flag',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_snapshot' => 'decimal:2',
            'result_value'   => 'decimal:4',
            'normal_min'     => 'decimal:4',
            'normal_max'     => 'decimal:4',
        ];
    }

    // ─── Constants ────────────────────────────────────────

    public const FLAG_NORMAL = 'normal';
    public const FLAG_HIGH   = 'high';
    public const FLAG_LOW    = 'low';

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the report this test entry belongs to.
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * Get the test definition.
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if this result has been entered.
     */
    public function hasResult(): bool
    {
        return $this->result_value !== null;
    }

    /**
     * Check if result is flagged high.
     */
    public function isHigh(): bool
    {
        return $this->flag === self::FLAG_HIGH;
    }

    /**
     * Check if result is flagged low.
     */
    public function isLow(): bool
    {
        return $this->flag === self::FLAG_LOW;
    }

    /**
     * Get the CSS class for the flag.
     */
    public function getFlagClass(): string
    {
        return match ($this->flag) {
            self::FLAG_HIGH => 'flag-high',
            self::FLAG_LOW  => 'flag-low',
            default         => 'flag-normal',
        };
    }
}
