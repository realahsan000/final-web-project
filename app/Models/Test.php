<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Test extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'short_name',
        'price',
        'unit',
        'is_active',
        'test_frequency',
        'report_turnaround',
        'test_code',
        'sample_required',
        'after_days',
        'report_heading',
        'report_format',
        'report_description',
        'report_reference',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price'     => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get the category this test belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TestCategory::class, 'category_id');
    }

    /**
     * Get all normal ranges for this test.
     */
    public function normalRanges(): HasMany
    {
        return $this->hasMany(TestNormalRange::class);
    }

    /**
     * Get all packages that include this test.
     */
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'package_test');
    }

    /**
     * Get all report test entries that reference this test.
     */
    public function reportTests(): HasMany
    {
        return $this->hasMany(ReportTest::class);
    }

    /**
     * Get pre-defined components for this test (e.g. CBC → Hemoglobin, WBC, RBC, Platelets).
     */
    public function components(): HasMany
    {
        return $this->hasMany(TestComponent::class)->orderBy('sort_order');
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the test can be safely deleted.
     * Future-proof: will return false if test is used in any report.
     */
    public function isDeletable(): bool
    {
        return $this->reportTests()->count() === 0;
    }
}
