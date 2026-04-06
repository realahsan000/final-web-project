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
        'default_result',
        'normal_range_min',
        'normal_range_max',
        'child_min',
        'child_max',
        'male_min',
        'male_max',
        'male_range',
        'female_min',
        'female_max',
        'female_range',
        'methodology',
        'sort_order',
        'options',
    ];

    protected function casts(): array
    {
        return [
            'normal_range_min' => 'decimal:2',
            'normal_range_max' => 'decimal:2',
            'child_min'        => 'decimal:2',
            'child_max'        => 'decimal:2',
            'male_min'         => 'decimal:2',
            'male_max'         => 'decimal:2',
            'female_min'       => 'decimal:2',
            'female_max'       => 'decimal:2',
            'sort_order'       => 'integer',
            'options'          => 'array',
        ];
    }

    /**
     * The test this component belongs to.
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }

    /**
     * Evaluate the patient's age and gender against the configured component reference bounds.
     * Returns an array containing the matched min/max values and a string defining the range type used.
     */
    public function getRangeForPatient(Patient $patient): array
    {
        // Default to the standard minimum/maximum generic range
        $min = $this->normal_range_min;
        $max = $this->normal_range_max;
        $type = 'Default';

        // Apply rules based on age AND configured presence of explicit bounds
        if ($patient->age < 18) {
            if ($this->child_min !== null && $this->child_max !== null) {
                $min = $this->child_min;
                $max = $this->child_max;
                $type = 'Child';
            }
        } else {
            // Adults (>= 18)
            if (strtolower($patient->gender) === 'male' && $this->male_min !== null && $this->male_max !== null) {
                $min = $this->male_min;
                $max = $this->male_max;
                $type = 'Adult Male';
            } elseif (strtolower($patient->gender) === 'female' && $this->female_min !== null && $this->female_max !== null) {
                $min = $this->female_min;
                $max = $this->female_max;
                $type = 'Adult Female';
            }
        }

        return [
            'min'  => $min,
            'max'  => $max,
            'type' => $type,
        ];
    }
}
