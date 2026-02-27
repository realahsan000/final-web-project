<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\TestComponent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemographicRangesTest extends TestCase
{
    public function test_demographic_ranges_calculate_correctly_based_on_age_and_gender()
    {
        // 1. Setup a TestComponent with all bounds configured
        $component = new TestComponent([
            'component_name'    => 'Demo Component',
            'normal_range_min'  => 10,
            'normal_range_max'  => 20,
            'child_min'         => 5,
            'child_max'         => 15,
            'male_min'          => 20,
            'male_max'          => 30,
            'female_min'        => 15,
            'female_max'        => 25,
        ]);

        // 2. Setup Patients
        $childPatient = new Patient(['age' => 10, 'gender' => 'Male']); // Gender shouldn't matter if < 18
        $malePatient = new Patient(['age' => 30, 'gender' => 'Male']);
        $femalePatient = new Patient(['age' => 28, 'gender' => 'Female']);

        // 3. Test Child bounds
        $childRange = $component->getRangeForPatient($childPatient);
        $this->assertEquals('Child', $childRange['type']);
        $this->assertEquals(5, $childRange['min']);
        $this->assertEquals(15, $childRange['max']);

        // 4. Test Male bounds
        $maleRange = $component->getRangeForPatient($malePatient);
        $this->assertEquals('Adult Male', $maleRange['type']);
        $this->assertEquals(20, $maleRange['min']);
        $this->assertEquals(30, $maleRange['max']);

        // 5. Test Female bounds
        $femaleRange = $component->getRangeForPatient($femalePatient);
        $this->assertEquals('Adult Female', $femaleRange['type']);
        $this->assertEquals(15, $femaleRange['min']);
        $this->assertEquals(25, $femaleRange['max']);
    }

    public function test_demographic_ranges_fallback_to_default_if_missing()
    {
        // 1. Setup a TestComponent with ONLY default ranges
        $component = new TestComponent([
            'component_name'    => 'Basic Component',
            'normal_range_min'  => 10,
            'normal_range_max'  => 20,
            'child_min'         => null,
            'child_max'         => null,
            'male_min'          => null,
            'male_max'          => null,
            'female_min'        => null,
            'female_max'        => null,
        ]);

        $childPatient = new Patient(['age' => 10, 'gender' => 'Male']);
        $malePatient = new Patient(['age' => 30, 'gender' => 'Male']);

        // 2. Test bounds (Should be default 10-20 for both)
        $childRange = $component->getRangeForPatient($childPatient);
        $this->assertEquals('Default', $childRange['type']);
        $this->assertEquals(10, $childRange['min']);
        $this->assertEquals(20, $childRange['max']);

        $maleRange = $component->getRangeForPatient($malePatient);
        $this->assertEquals('Default', $maleRange['type']);
        $this->assertEquals(10, $maleRange['min']);
        $this->assertEquals(20, $maleRange['max']);
    }
}
