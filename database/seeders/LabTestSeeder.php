<?php

namespace Database\Seeders;

use App\Models\Test;
use App\Models\TestCategory;
use App\Models\TestComponent;
use Illuminate\Database\Seeder;

class LabTestSeeder extends Seeder
{
    /**
     * Seed 3 medical tests with categories, prices, and pre-defined components.
     */
    public function run(): void
    {
        // ── Categories ────────────────────────────────────
        $hematology = TestCategory::firstOrCreate(
            ['name' => 'Hematology'],
            ['description' => 'Blood cell and component analysis']
        );

        $biochemistry = TestCategory::firstOrCreate(
            ['name' => 'Biochemistry'],
            ['description' => 'Chemical analysis of blood and body fluids']
        );

        // ── Tests ─────────────────────────────────────────

        // 1. Complete Blood Count (CBC) — with 6 sub-components
        $cbc = Test::firstOrCreate(
            ['name' => 'Complete Blood Count'],
            [
                'category_id' => $hematology->id,
                'short_name'  => 'CBC',
                'price'       => 800.00,
                'unit'        => null,
                'is_active'   => true,
                'test_frequency'    => 'Everyday',
                'report_turnaround' => 'Same Day',
            ]
        );

        // Delete old components and re-seed with updated data
        $cbc->components()->delete();

        $cbcComponents = [
            [
                'component_name' => 'Hemoglobin', 'unit' => 'g/dL',     
                'normal_range' => 'M: 13.5-17.5 | F: 12.0-15.5 | C: 11.0-16.0', 
                'normal_range_min' => 13.5,  'normal_range_max' => 17.5, // Default (Male)
                'male_min' => 13.5, 'male_max' => 17.5,
                'female_min' => 12.0, 'female_max' => 15.5,
                'child_min' => 11.0, 'child_max' => 16.0,
                'sort_order' => 1
            ],
            [
                'component_name' => 'WBC (White Blood Cells)', 'unit' => '×10³/µL',  
                'normal_range' => 'A: 4.5-11.0 | C: 5.0-14.5',    
                'normal_range_min' => 4.5,   'normal_range_max' => 11.0, // Default (Adult)
                'male_min' => 4.5, 'male_max' => 11.0,
                'female_min' => 4.5, 'female_max' => 11.0,
                'child_min' => 5.0, 'child_max' => 14.5,
                'sort_order' => 2
            ],
            [
                'component_name' => 'RBC (Red Blood Cells)', 'unit' => '×10⁶/µL',  
                'normal_range' => 'M: 4.7-6.1 | F: 4.2-5.4 | C: 4.0-5.5',     
                'normal_range_min' => 4.7,   'normal_range_max' => 6.1, // Default (Male)
                'male_min' => 4.7, 'male_max' => 6.1,
                'female_min' => 4.2, 'female_max' => 5.4,
                'child_min' => 4.0, 'child_max' => 5.5,
                'sort_order' => 3
            ],
            [
                'component_name' => 'Platelets', 'unit' => '×10³/µL',  
                'normal_range' => '150 - 400',     
                'normal_range_min' => 150,   'normal_range_max' => 400, // Shared across demographics
                'male_min' => 150, 'male_max' => 400,
                'female_min' => 150, 'female_max' => 400,
                'child_min' => 150, 'child_max' => 400,
                'sort_order' => 4
            ],
            [
                'component_name' => 'Hematocrit (HCT)', 'unit' => '%',        
                'normal_range' => 'M: 41-50 | F: 36-48 | C: 35-45',   
                'normal_range_min' => 41.0,  'normal_range_max' => 50.0, // Default (Male)
                'male_min' => 41.0, 'male_max' => 50.0,
                'female_min' => 36.0, 'female_max' => 48.0,
                'child_min' => 35.0, 'child_max' => 45.0,
                'sort_order' => 5
            ],
            [
                'component_name' => 'MCV (Mean Corpuscular Volume)', 'unit' => 'fL',       
                'normal_range' => '80 - 100',      
                'normal_range_min' => 80,    'normal_range_max' => 100, // Shared across demographics
                'male_min' => 80, 'male_max' => 100,
                'female_min' => 80, 'female_max' => 100,
                'child_min' => 80, 'child_max' => 100,
                'sort_order' => 6
            ],
        ];

        foreach ($cbcComponents as $comp) {
            TestComponent::create(array_merge($comp, ['test_id' => $cbc->id]));
        }

        $this->command->info('  → CBC: 6 components seeded with demographic min/max ranges');

        // 2. Lipid Profile
        $lipidProfile = Test::firstOrCreate(
            ['name' => 'Lipid Profile'],
            [
                'category_id' => $biochemistry->id,
                'short_name'  => 'LP',
                'price'       => 1500.00,
                'unit'        => 'mg/dL',
                'is_active'   => true,
                'test_frequency'    => 'Everyday',
                'report_turnaround' => 'Same Day',
            ]
        );

        $lipidProfile->components()->delete();
        $lipidComponents = [
            [
                'component_name' => 'Total Cholesterol', 'unit' => 'mg/dL',
                'normal_range' => '< 200',
                'normal_range_min' => 0, 'normal_range_max' => 199.9,
                'male_min' => 0, 'male_max' => 199.9,
                'female_min' => 0, 'female_max' => 199.9,
                'child_min' => 0, 'child_max' => 169.9,
                'sort_order' => 1
            ],
            [
                'component_name' => 'HDL Cholesterol', 'unit' => 'mg/dL',
                'normal_range' => '> 40 (M) | > 50 (F)',
                'normal_range_min' => 40, 'normal_range_max' => 999, // default male
                'male_min' => 40, 'male_max' => 999,
                'female_min' => 50, 'female_max' => 999,
                'child_min' => 45, 'child_max' => 999,
                'sort_order' => 2
            ],
            [
                'component_name' => 'LDL Cholesterol', 'unit' => 'mg/dL',
                'normal_range' => '< 100',
                'normal_range_min' => 0, 'normal_range_max' => 99.9,
                'male_min' => 0, 'male_max' => 99.9,
                'female_min' => 0, 'female_max' => 99.9,
                'child_min' => 0, 'child_max' => 109.9,
                'sort_order' => 3
            ],
            [
                'component_name' => 'Triglycerides', 'unit' => 'mg/dL',
                'normal_range' => '< 150',
                'normal_range_min' => 0, 'normal_range_max' => 149.9,
                'male_min' => 0, 'male_max' => 149.9,
                'female_min' => 0, 'female_max' => 149.9,
                'child_min' => 0, 'child_max' => 99.9,
                'sort_order' => 4
            ]
        ];

        foreach ($lipidComponents as $comp) {
            TestComponent::create(array_merge($comp, ['test_id' => $lipidProfile->id]));
        }

        // 3. Fasting Blood Sugar
        $fbs = Test::firstOrCreate(
            ['name' => 'Fasting Blood Sugar'],
            [
                'category_id' => $biochemistry->id,
                'short_name'  => 'FBS',
                'price'       => 400.00,
                'unit'        => 'mg/dL',
                'is_active'   => true,
                'test_frequency'    => 'Everyday',
                'report_turnaround' => 'Same Day',
            ]
        );

        $fbs->components()->delete();
        TestComponent::create([
            'test_id' => $fbs->id,
            'component_name' => 'Glucose Fasting', 'unit' => 'mg/dL',
            'normal_range' => '70 - 100',
            'normal_range_min' => 70, 'normal_range_max' => 100,
            'male_min' => 70, 'male_max' => 100,
            'female_min' => 70, 'female_max' => 100,
            'child_min' => 60, 'child_max' => 100,
            'sort_order' => 1
        ]);

        // 4. Liver Function Test (LFT)
        $lft = Test::firstOrCreate(
            ['name' => 'Liver Function Test'],
            [
                'category_id' => $biochemistry->id,
                'short_name'  => 'LFT',
                'price'       => 1200.00,
                'unit'        => null,
                'is_active'   => true,
                'test_frequency'    => 'Everyday',
                'report_turnaround' => 'Next Day',
            ]
        );

        $lft->components()->delete();
        $lftComponents = [
            [
                'component_name' => 'Bilirubin Total', 'unit' => 'mg/dL', 'normal_range' => '0.1 - 1.2',
                'normal_range_min' => 0.1, 'normal_range_max' => 1.2,
                'male_min' => 0.1, 'male_max' => 1.2, 'female_min' => 0.1, 'female_max' => 1.2, 'child_min' => 0.0, 'child_max' => 1.0,
                'sort_order' => 1
            ],
            [
                'component_name' => 'Bilirubin Direct', 'unit' => 'mg/dL', 'normal_range' => '0.0 - 0.3',
                'normal_range_min' => 0.0, 'normal_range_max' => 0.3,
                'male_min' => 0.0, 'male_max' => 0.3, 'female_min' => 0.0, 'female_max' => 0.3, 'child_min' => 0.0, 'child_max' => 0.2,
                'sort_order' => 2
            ],
            [
                'component_name' => 'SGPT (ALT)', 'unit' => 'U/L', 'normal_range' => '7 - 56',
                'normal_range_min' => 7, 'normal_range_max' => 56,
                'male_min' => 7, 'male_max' => 56, 'female_min' => 7, 'female_max' => 56, 'child_min' => 5, 'child_max' => 45,
                'sort_order' => 3
            ],
            [
                'component_name' => 'SGOT (AST)', 'unit' => 'U/L', 'normal_range' => '8 - 48',
                'normal_range_min' => 8, 'normal_range_max' => 48,
                'male_min' => 8, 'male_max' => 48, 'female_min' => 8, 'female_max' => 48, 'child_min' => 10, 'child_max' => 50,
                'sort_order' => 4
            ],
            [
                'component_name' => 'Alkaline Phosphatase (ALP)', 'unit' => 'IU/L', 'normal_range' => '44 - 147',
                'normal_range_min' => 44, 'normal_range_max' => 147,
                'male_min' => 44, 'male_max' => 147, 'female_min' => 44, 'female_max' => 147, 'child_min' => 100, 'child_max' => 350,
                'sort_order' => 5
            ]
        ];
        foreach ($lftComponents as $comp) {
            TestComponent::create(array_merge($comp, ['test_id' => $lft->id]));
        }

        // 5. Thyroid Profile
        $immunology = TestCategory::firstOrCreate(
            ['name' => 'Immunology'],
            ['description' => 'Hormones and Immune system tests']
        );

        $thyroid = Test::firstOrCreate(
            ['name' => 'Thyroid Profile'],
            [
                'category_id' => $immunology->id,
                'short_name'  => 'TFT',
                'price'       => 2000.00,
                'unit'        => null,
                'is_active'   => true,
                'test_frequency'    => 'Twice a Week',
                'report_turnaround' => 'After 4 Days',
            ]
        );

        $thyroid->components()->delete();
        $thyroidComponents = [
            [
                'component_name' => 'T3 (Triiodothyronine)', 'unit' => 'ng/mL', 'normal_range' => '0.8 - 2.0',
                'normal_range_min' => 0.8, 'normal_range_max' => 2.0,
                'male_min' => 0.8, 'male_max' => 2.0, 'female_min' => 0.8, 'female_max' => 2.0, 'child_min' => 1.0, 'child_max' => 2.5,
                'sort_order' => 1
            ],
            [
                'component_name' => 'T4 (Thyroxine)', 'unit' => 'mcg/dL', 'normal_range' => '4.5 - 11.2',
                'normal_range_min' => 4.5, 'normal_range_max' => 11.2,
                'male_min' => 4.5, 'male_max' => 11.2, 'female_min' => 4.5, 'female_max' => 11.2, 'child_min' => 5.0, 'child_max' => 12.0,
                'sort_order' => 2
            ],
            [
                'component_name' => 'TSH (Thyroid Stimulating Hormone)', 'unit' => 'mIU/L', 'normal_range' => '0.4 - 4.0',
                'normal_range_min' => 0.4, 'normal_range_max' => 4.0,
                'male_min' => 0.4, 'male_max' => 4.0, 'female_min' => 0.4, 'female_max' => 4.0, 'child_min' => 0.5, 'child_max' => 5.0,
                'sort_order' => 3
            ]
        ];
        foreach ($thyroidComponents as $comp) {
            TestComponent::create(array_merge($comp, ['test_id' => $thyroid->id]));
        }

        // 6. Renal Function Test (RFT)
        $rft = Test::firstOrCreate(
            ['name' => 'Renal Function Test'],
            [
                'category_id' => $biochemistry->id,
                'short_name'  => 'RFT',
                'price'       => 1000.00,
                'unit'        => null,
                'is_active'   => true,
                'test_frequency'    => 'Everyday',
                'report_turnaround' => 'Next Day',
            ]
        );

        $rft->components()->delete();
        $rftComponents = [
            [
                'component_name' => 'Urea', 'unit' => 'mg/dL', 'normal_range' => '10 - 50',
                'normal_range_min' => 10, 'normal_range_max' => 50,
                'male_min' => 10, 'male_max' => 50, 'female_min' => 10, 'female_max' => 50, 'child_min' => 8, 'child_max' => 45,
                'sort_order' => 1
            ],
            [
                'component_name' => 'Creatinine', 'unit' => 'mg/dL', 'normal_range' => '0.6 - 1.2',
                'normal_range_min' => 0.6, 'normal_range_max' => 1.2,
                'male_min' => 0.6, 'male_max' => 1.2, 'female_min' => 0.5, 'female_max' => 1.1, 'child_min' => 0.3, 'child_max' => 0.7,
                'sort_order' => 2
            ],
            [
                'component_name' => 'Uric Acid', 'unit' => 'mg/dL', 'normal_range' => '3.5 - 7.2 (M) | 2.6 - 6.0 (F)',
                'normal_range_min' => 3.5, 'normal_range_max' => 7.2,
                'male_min' => 3.5, 'male_max' => 7.2, 'female_min' => 2.6, 'female_max' => 6.0, 'child_min' => 2.0, 'child_max' => 5.5,
                'sort_order' => 3
            ],
            [
                'component_name' => 'BUN (Blood Urea Nitrogen)', 'unit' => 'mg/dL', 'normal_range' => '7 - 20',
                'normal_range_min' => 7, 'normal_range_max' => 20,
                'male_min' => 7, 'male_max' => 20, 'female_min' => 7, 'female_max' => 20, 'child_min' => 5, 'child_max' => 18,
                'sort_order' => 4
            ]
        ];
        foreach ($rftComponents as $comp) {
            TestComponent::create(array_merge($comp, ['test_id' => $rft->id]));
        }

        $this->command->info('✅ 6 medical tests seeded (CBC, Lipid Profile, FBS, LFT, Thyroid Profile, RFT with matching min/max component ranges).');
    }
}
