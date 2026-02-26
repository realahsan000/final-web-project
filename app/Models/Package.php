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
        'total_price',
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
            'total_price' => 'decimal:2',
            'is_active'   => 'boolean',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get all tests included in this package.
     */
    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class, 'package_test');
    }
}
