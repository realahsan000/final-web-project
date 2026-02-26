<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestNormalRange extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'test_id',
        'gender',
        'min_value',
        'max_value',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_value' => 'decimal:2',
            'max_value' => 'decimal:2',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the test this normal range belongs to.
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }
}
