<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'total_price',
        'discount_type',
        'discount_value',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_price'    => 'decimal:2',
            'discount_value' => 'decimal:2',
            'is_active'      => 'boolean',
        ];
    }

    // ─── Constants ────────────────────────────────────────

    public const DISCOUNT_FIXED      = 'fixed';
    public const DISCOUNT_PERCENTAGE = 'percentage';

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get all tests included in this package.
     */
    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class, 'package_test');
    }

    // ─── Business Logic ────────────────────────────────────

    /**
     * Calculate the precise total price of the package given a collection of tests.
     * Returns a string to avoid floating point inaccuracies.
     * System assumes a single default currency.
     */
    public function calculateTotalPrice(\Illuminate\Support\Collection $tests): string
    {
        $sum = '0.00';
        foreach ($tests as $test) {
            $sum = bcadd($sum, (string) $test->price, 2);
        }

        if (!$this->discount_type || !$this->discount_value) {
            return $sum;
        }

        $discountValue = (string) $this->discount_value;

        if ($this->discount_type === self::DISCOUNT_PERCENTAGE) {
            // (sum * percentage) / 100
            $discountAmount = bcdiv(bcmul($sum, $discountValue, 4), '100', 2);
            $total = bcsub($sum, $discountAmount, 2);
        } else {
            // Fixed discount
            $total = bcsub($sum, $discountValue, 2);
        }

        // Failsafe: return '0.00' if calculation results in negative
        return bccomp($total, '0.00', 2) === -1 ? '0.00' : $total;
    }
}
