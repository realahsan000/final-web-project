<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportResult extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'lab_report_id',
        'test_id',
        'test_component_name',
        'result_value',
        'unit',
        'normal_range',
        'normal_range_min',
        'normal_range_max',
        'methodology',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'normal_range_min' => 'decimal:2',
            'normal_range_max' => 'decimal:2',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the lab report this result belongs to.
     */
    public function labReport(): BelongsTo
    {
        return $this->belongsTo(LabReport::class);
    }

    /**
     * Get the test this result is for.
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }
}
