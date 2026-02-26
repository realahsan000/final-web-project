<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestCategory extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    // ─── Relationships ─────────────────────────────────────

    /**
     * Get all tests belonging to this category.
     */
    public function tests(): HasMany
    {
        return $this->hasMany(Test::class, 'category_id');
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Check if the category can be safely deleted.
     * A category cannot be deleted if it has active (non-trashed) tests.
     */
    public function isDeletable(): bool
    {
        return $this->tests()->count() === 0;
    }

    /**
     * Force-delete any soft-deleted tests so the FK constraint
     * won't block category deletion.
     */
    public function cleanupTrashedTests(): void
    {
        $this->tests()->onlyTrashed()->forceDelete();
    }
}
