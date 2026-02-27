<?php

namespace Tests\Feature;

use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\ReportResult;
use App\Models\Role;
use App\Models\Test;
use App\Models\TestCategory;
use App\Models\TestComponent;
use App\Models\User;
use App\Services\MrNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for:
 *  1. Test ID column + search on patient registration
 *  2. Pre-defined test components (CBC → 6 rows auto-created)
 *  3. Enhanced result entry with normal_range_min / normal_range_max
 */
class TestComponentsAndSearchTest extends TestCase
{
    use RefreshDatabase;

    // ─── Helpers ──────────────────────────────────────────────

    private function createRoles(): void
    {
        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Receptionist']);
        Role::firstOrCreate(['name' => 'Technician']);
    }

    private function makeUser(string $roleName): User
    {
        $role = Role::where('name', $roleName)->first();

        return User::factory()->create([
            'role_id'              => $role->id,
            'username'             => fake()->unique()->userName(),
            'is_active'            => true,
            'must_change_password' => false,
        ]);
    }

    private function createPatientDirect(User $creator): Patient
    {
        return Patient::create([
            'mr_number'         => (new MrNumberGenerator())->generate(),
            'name'              => 'Test Patient',
            'age'               => 30,
            'gender'            => 'Male',
            'phone'             => '03001234567',
            'address'           => '123 Test Street',
            'referring_doctor'  => 'Dr. Test',
            'registration_date' => now()->toDateString(),
            'created_by'        => $creator->id,
        ]);
    }

    private function createVisit(Patient $patient, User $creator): PatientVisit
    {
        return PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now()->toDateString(),
            'notes'      => 'Test visit',
            'created_by' => $creator->id,
        ]);
    }

    /**
     * Create a CBC test with 6 pre-defined components including min/max ranges.
     */
    private function createCBCTestWithComponents(): Test
    {
        $category = TestCategory::firstOrCreate(
            ['name' => 'Hematology'],
            ['description' => 'Blood tests']
        );

        $cbc = Test::create([
            'category_id' => $category->id,
            'name'        => 'Complete Blood Count',
            'short_name'  => 'CBC',
            'price'       => 800.00,
            'unit'        => null,
            'is_active'   => true,
        ]);

        $components = [
            ['component_name' => 'Hemoglobin',                   'unit' => 'g/dL',    'normal_range' => '13.5 - 17.5',  'normal_range_min' => 13.5,  'normal_range_max' => 17.5,  'sort_order' => 1],
            ['component_name' => 'WBC (White Blood Cells)',       'unit' => '×10³/µL', 'normal_range' => '4.5 - 11.0',   'normal_range_min' => 4.5,   'normal_range_max' => 11.0,  'sort_order' => 2],
            ['component_name' => 'RBC (Red Blood Cells)',         'unit' => '×10⁶/µL', 'normal_range' => '4.7 - 6.1',    'normal_range_min' => 4.7,   'normal_range_max' => 6.1,   'sort_order' => 3],
            ['component_name' => 'Platelets',                     'unit' => '×10³/µL', 'normal_range' => '150 - 400',    'normal_range_min' => 150,   'normal_range_max' => 400,   'sort_order' => 4],
            ['component_name' => 'Hematocrit (HCT)',              'unit' => '%',       'normal_range' => '38.3 - 48.6',  'normal_range_min' => 38.3,  'normal_range_max' => 48.6,  'sort_order' => 5],
            ['component_name' => 'MCV (Mean Corpuscular Volume)', 'unit' => 'fL',      'normal_range' => '80 - 100',     'normal_range_min' => 80,    'normal_range_max' => 100,   'sort_order' => 6],
        ];

        foreach ($components as $comp) {
            TestComponent::create(array_merge($comp, ['test_id' => $cbc->id]));
        }

        return $cbc;
    }

    /**
     * Create a simple test WITHOUT pre-defined components.
     */
    private function createSimpleTest(): Test
    {
        $category = TestCategory::firstOrCreate(
            ['name' => 'Biochemistry'],
            ['description' => 'Chemical analysis']
        );

        return Test::create([
            'category_id' => $category->id,
            'name'        => 'Fasting Blood Sugar',
            'short_name'  => 'FBS',
            'price'       => 400.00,
            'unit'        => 'mg/dL',
            'is_active'   => true,
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    //  CHANGE 1: Test ID + Search on Registration
    // ═══════════════════════════════════════════════════════════

    public function test_registration_page_shows_test_id_column(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $cbc   = $this->createCBCTestWithComponents();

        $response = $this->actingAs($admin)->get(route('patients.create'));

        $response->assertStatus(200);
        // The view should contain the test ID in the table
        $response->assertSee('#' . $cbc->id);
        $response->assertSee('Complete Blood Count');
    }

    public function test_registration_page_shows_search_input(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $this->createCBCTestWithComponents();

        $response = $this->actingAs($admin)->get(route('patients.create'));

        $response->assertStatus(200);
        $response->assertSee('testSearchInput', false); // ID for JS
        $response->assertSee('Search by Test ID or Name', false);
    }

    public function test_registration_page_shows_all_tests_with_prices(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $cbc   = $this->createCBCTestWithComponents();
        $fbs   = $this->createSimpleTest();

        $response = $this->actingAs($admin)->get(route('patients.create'));

        $response->assertStatus(200);
        $response->assertSee($cbc->name);
        $response->assertSee($fbs->name);
        $response->assertSee('800');  // CBC price
        $response->assertSee('400');  // FBS price
    }

    // ═══════════════════════════════════════════════════════════
    //  CHANGE 2: Pre-defined Test Components
    // ═══════════════════════════════════════════════════════════

    public function test_test_components_table_exists_with_correct_columns(): void
    {
        // After migration, the test_components table should exist
        $this->assertTrue(
            \Schema::hasTable('test_components'),
            'test_components table should exist'
        );

        $this->assertTrue(\Schema::hasColumn('test_components', 'component_name'));
        $this->assertTrue(\Schema::hasColumn('test_components', 'unit'));
        $this->assertTrue(\Schema::hasColumn('test_components', 'normal_range'));
        $this->assertTrue(\Schema::hasColumn('test_components', 'normal_range_min'));
        $this->assertTrue(\Schema::hasColumn('test_components', 'normal_range_max'));
        $this->assertTrue(\Schema::hasColumn('test_components', 'sort_order'));
    }

    public function test_report_results_table_has_min_max_columns(): void
    {
        $this->assertTrue(\Schema::hasColumn('report_results', 'normal_range_min'));
        $this->assertTrue(\Schema::hasColumn('report_results', 'normal_range_max'));
    }

    public function test_cbc_creates_6_component_rows_on_patient_registration(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $cbc   = $this->createCBCTestWithComponents();

        $response = $this->actingAs($admin)->post(route('patients.store'), [
            'name'             => 'CBC Test Patient',
            'age'              => 25,
            'gender'           => 'Male',
            'phone'            => '03001111111',
            'referring_doctor' => 'Dr. CBC',
            'test_ids'         => [$cbc->id],
        ]);

        $response->assertRedirect();

        // Should have 6 result rows (one per CBC component)
        $labReport = LabReport::first();
        $this->assertNotNull($labReport);
        $this->assertEquals(6, $labReport->results()->count());

        // Verify specific components were created
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'Hemoglobin',
            'unit'                => 'g/dL',
            'normal_range_min'    => 13.50,
            'normal_range_max'    => 17.50,
        ]);

        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'Platelets',
            'unit'                => '×10³/µL',
            'normal_range_min'    => 150.00,
            'normal_range_max'    => 400.00,
        ]);

        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'MCV (Mean Corpuscular Volume)',
            'unit'                => 'fL',
            'normal_range_min'    => 80.00,
            'normal_range_max'    => 100.00,
        ]);
    }

    public function test_simple_test_creates_single_result_row(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $fbs   = $this->createSimpleTest();

        $this->actingAs($admin)->post(route('patients.store'), [
            'name'             => 'FBS Test Patient',
            'age'              => 40,
            'gender'           => 'Female',
            'phone'            => '03002222222',
            'referring_doctor' => 'Dr. FBS',
            'test_ids'         => [$fbs->id],
        ]);

        $labReport = LabReport::first();
        $this->assertNotNull($labReport);

        // FBS has no components → single generic row
        $this->assertEquals(1, $labReport->results()->count());
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'Fasting Blood Sugar',
            'unit'                => 'mg/dL',
        ]);
    }

    public function test_cbc_plus_simple_test_creates_correct_total_rows(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $cbc   = $this->createCBCTestWithComponents();
        $fbs   = $this->createSimpleTest();

        $this->actingAs($admin)->post(route('patients.store'), [
            'name'             => 'Dual Test Patient',
            'age'              => 35,
            'gender'           => 'Male',
            'phone'            => '03003333333',
            'referring_doctor' => 'Dr. Both',
            'test_ids'         => [$cbc->id, $fbs->id],
        ]);

        $labReport = LabReport::first();
        $this->assertNotNull($labReport);

        // CBC = 6 rows + FBS = 1 row = 7 total
        $this->assertEquals(7, $labReport->results()->count());

        // CBC components
        $cbcResults = $labReport->results()->where('test_id', $cbc->id)->count();
        $this->assertEquals(6, $cbcResults);

        // FBS single row
        $fbsResults = $labReport->results()->where('test_id', $fbs->id)->count();
        $this->assertEquals(1, $fbsResults);
    }

    public function test_lab_report_store_also_creates_component_rows(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatientDirect($admin);
        $visit   = $this->createVisit($patient, $admin);
        $cbc     = $this->createCBCTestWithComponents();

        $response = $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => [$cbc->id],
            'report_date' => now()->toDateString(),
        ]);

        $response->assertRedirect();

        $labReport = LabReport::first();
        $this->assertNotNull($labReport);

        // LabReportController::store should also create 6 rows
        $this->assertEquals(6, $labReport->results()->count());

        // Verify min/max were copied
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'WBC (White Blood Cells)',
            'normal_range_min'    => 4.50,
            'normal_range_max'    => 11.00,
        ]);
    }

    // ═══════════════════════════════════════════════════════════
    //  CHANGE 3: Enhanced Result Entry with Min/Max
    // ═══════════════════════════════════════════════════════════

    public function test_enter_results_page_shows_min_max_columns(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatientDirect($admin);
        $visit   = $this->createVisit($patient, $admin);
        $cbc     = $this->createCBCTestWithComponents();

        $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => [$cbc->id],
            'report_date' => now()->toDateString(),
        ]);

        $labReport = LabReport::first();

        $response = $this->actingAs($admin)
            ->get(route('lab-reports.results.enter', $labReport));

        $response->assertStatus(200);
        $response->assertSee('Low (Min)');
        $response->assertSee('High (Max)');
        $response->assertSee('Status');
        $response->assertSee('Summary');
        $response->assertSee('Complete Blood Count');
        $response->assertSee('Hematology');
    }

    public function test_enter_results_page_shows_all_6_cbc_components(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatientDirect($admin);
        $visit   = $this->createVisit($patient, $admin);
        $cbc     = $this->createCBCTestWithComponents();

        $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => [$cbc->id],
            'report_date' => now()->toDateString(),
        ]);

        $labReport = LabReport::first();

        $response = $this->actingAs($admin)
            ->get(route('lab-reports.results.enter', $labReport));

        $response->assertStatus(200);
        $response->assertSee('Hemoglobin');
        $response->assertSee('WBC (White Blood Cells)');
        $response->assertSee('RBC (Red Blood Cells)');
        $response->assertSee('Platelets');
        $response->assertSee('Hematocrit (HCT)');
        $response->assertSee('MCV (Mean Corpuscular Volume)');
    }

    public function test_saving_results_preserves_min_max_values(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatientDirect($admin);
        $visit   = $this->createVisit($patient, $admin);
        $cbc     = $this->createCBCTestWithComponents();

        $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => [$cbc->id],
            'report_date' => now()->toDateString(),
        ]);

        $labReport = LabReport::first();

        // Submit results with min/max included
        $results = [
            [
                'test_id'             => $cbc->id,
                'test_component_name' => 'Hemoglobin',
                'result_value'        => '14.5',
                'unit'                => 'g/dL',
                'normal_range'        => '13.5 - 17.5',
                'normal_range_min'    => '13.50',
                'normal_range_max'    => '17.50',
            ],
            [
                'test_id'             => $cbc->id,
                'test_component_name' => 'WBC (White Blood Cells)',
                'result_value'        => '3.0',
                'unit'                => '×10³/µL',
                'normal_range'        => '4.5 - 11.0',
                'normal_range_min'    => '4.50',
                'normal_range_max'    => '11.00',
            ],
            [
                'test_id'             => $cbc->id,
                'test_component_name' => 'Platelets',
                'result_value'        => '500',
                'unit'                => '×10³/µL',
                'normal_range'        => '150 - 400',
                'normal_range_min'    => '150.00',
                'normal_range_max'    => '400.00',
            ],
        ];

        $response = $this->actingAs($admin)
            ->put(route('lab-reports.results.save', $labReport), ['results' => $results]);

        $response->assertRedirect(route('lab-reports.show', $labReport));
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('report_results', 3);

        // Normal result (14.5 within 13.5-17.5)
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'Hemoglobin',
            'result_value'        => '14.5',
            'normal_range_min'    => 13.50,
            'normal_range_max'    => 17.50,
        ]);

        // Low result (3.0 below 4.5)
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'WBC (White Blood Cells)',
            'result_value'        => '3.0',
            'normal_range_min'    => 4.50,
            'normal_range_max'    => 11.00,
        ]);

        // High result (500 above 400)
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'Platelets',
            'result_value'        => '500',
            'normal_range_min'    => 150.00,
            'normal_range_max'    => 400.00,
        ]);
    }

    public function test_test_component_model_has_correct_relationships(): void
    {
        $this->createRoles();
        $cbc = $this->createCBCTestWithComponents();

        // Test -> components relationship
        $this->assertEquals(6, $cbc->components()->count());
        $this->assertInstanceOf(TestComponent::class, $cbc->components->first());

        // TestComponent -> test relationship
        $component = $cbc->components->first();
        $this->assertInstanceOf(Test::class, $component->test);
        $this->assertEquals($cbc->id, $component->test->id);
    }

    public function test_test_component_casts_min_max_to_decimal(): void
    {
        $this->createRoles();
        $cbc = $this->createCBCTestWithComponents();

        $hemoglobin = $cbc->components()->where('component_name', 'Hemoglobin')->first();

        $this->assertNotNull($hemoglobin);
        $this->assertEquals('13.50', $hemoglobin->normal_range_min);
        $this->assertEquals('17.50', $hemoglobin->normal_range_max);
    }

    public function test_report_result_casts_min_max_to_decimal(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatientDirect($admin);
        $visit   = $this->createVisit($patient, $admin);
        $cbc     = $this->createCBCTestWithComponents();

        $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => [$cbc->id],
            'report_date' => now()->toDateString(),
        ]);

        $labReport = LabReport::first();
        $result    = $labReport->results()->where('test_component_name', 'Hemoglobin')->first();

        $this->assertNotNull($result);
        $this->assertEquals('13.50', $result->normal_range_min);
        $this->assertEquals('17.50', $result->normal_range_max);
    }

    // ═══════════════════════════════════════════════════════════
    //  EDGE CASES
    // ═══════════════════════════════════════════════════════════

    public function test_test_without_components_still_works_via_lab_report_store(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatientDirect($admin);
        $visit   = $this->createVisit($patient, $admin);
        $fbs     = $this->createSimpleTest();

        $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => [$fbs->id],
            'report_date' => now()->toDateString(),
        ]);

        $labReport = LabReport::first();
        $this->assertEquals(1, $labReport->results()->count());

        $result = $labReport->results->first();
        $this->assertEquals('Fasting Blood Sugar', $result->test_component_name);
        $this->assertNull($result->normal_range_min);
        $this->assertNull($result->normal_range_max);
    }

    public function test_component_sort_order_is_respected(): void
    {
        $this->createRoles();
        $cbc = $this->createCBCTestWithComponents();

        $components = $cbc->components()->orderBy('sort_order')->get();

        $this->assertEquals('Hemoglobin',                      $components[0]->component_name);
        $this->assertEquals('WBC (White Blood Cells)',          $components[1]->component_name);
        $this->assertEquals('RBC (Red Blood Cells)',            $components[2]->component_name);
        $this->assertEquals('Platelets',                        $components[3]->component_name);
        $this->assertEquals('Hematocrit (HCT)',                 $components[4]->component_name);
        $this->assertEquals('MCV (Mean Corpuscular Volume)',    $components[5]->component_name);
    }

    public function test_deleting_test_cascades_to_components(): void
    {
        // Enable foreign keys for SQLite (test environment)
        if (\DB::getDriverName() === 'sqlite') {
            \DB::statement('PRAGMA foreign_keys = ON;');
        }

        $this->createRoles();
        $cbc = $this->createCBCTestWithComponents();

        $this->assertDatabaseCount('test_components', 6);

        $cbc->delete();

        $this->assertDatabaseCount('test_components', 0);
    }
}
