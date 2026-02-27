<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestComponent extends Model
{
    protected $fillable = [
        'test_id',
        'component_name',
        'unit',
        'normal_range',
        'normal_range_min',
        'normal_range_max',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'normal_range_min' => 'decimal:2',
            'normal_range_max' => 'decimal:2',
            'sort_order'       => 'integer',
        ];
    }

    /**
     * The test this component belongs to.
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }
}
