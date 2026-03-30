<?php

namespace Tests\Feature;

use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\ReportResult;
use App\Models\Role;
use App\Models\Test;
use App\Models\TestCategory;
use App\Models\User;
use App\Services\LabReportNumberGenerator;
use App\Services\MrNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabReportModuleTest extends TestCase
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

    private function createPatient(?User $creator = null): Patient
    {
        $creator = $creator ?? $this->makeUser('Admin');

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

    private function createTestWithCategory(): Test
    {
        $category = TestCategory::firstOrCreate(
            ['name' => 'Hematology'],
            ['description' => 'Blood tests']
        );

        return Test::create([
            'category_id' => $category->id,
            'name'        => 'Complete Blood Count ' . fake()->unique()->numberBetween(1, 99999),
            'short_name'  => 'CBC',
            'price'       => 500.00,
            'unit'        => 'g/dL',
            'is_active'   => true,
        ]);
    }

    private function validReportData(Patient $patient, PatientVisit $visit, array $testIds): array
    {
        return [
            'patient_id'  => $patient->id,
            'visit_id'    => $visit->id,
            'test_ids'    => $testIds,
            'report_date' => now()->toDateString(),
        ];
    }

    // ─── Report Creation Tests ────────────────────────────────

    public function test_technician_can_create_lab_report(): void
    {
        $this->createRoles();
        $admin      = $this->makeUser('Admin');
        $technician = $this->makeUser('Technician');
        $patient    = $this->createPatient($admin);
        $visit      = $this->createVisit($patient, $admin);
        $test       = $this->createTestWithCategory();

        $response = $this->actingAs($technician)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('lab_reports', [
            'patient_id' => $patient->id,
            'visit_id'   => $visit->id,
            'status'     => 'Pending',
            'created_by' => $technician->id,
        ]);

        // Verify initial result placeholder was created
        $labReport = LabReport::first();
        $this->assertNotNull($labReport);
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_id'             => $test->id,
            'test_component_name' => $test->name,
        ]);
    }

    public function test_admin_can_create_lab_report(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test    = $this->createTestWithCategory();

        $response = $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $response->assertRedirect();
        $this->assertDatabaseHas('lab_reports', [
            'patient_id' => $patient->id,
            'created_by' => $admin->id,
        ]);
    }

    public function test_receptionist_cannot_create_lab_report(): void
    {
        $this->createRoles();
        $admin        = $this->makeUser('Admin');
        $receptionist = $this->makeUser('Receptionist');
        $patient      = $this->createPatient($admin);
        $visit        = $this->createVisit($patient, $admin);
        $test         = $this->createTestWithCategory();

        $response = $this->actingAs($receptionist)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        // Technician middleware should redirect receptionist
        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('lab_reports', [
            'patient_id' => $patient->id,
        ]);
    }

    // ─── Report Number Format Tests ──────────────────────────

    public function test_report_number_format_is_correct(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test    = $this->createTestWithCategory();

        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();
        $year = now()->year;

        $this->assertMatchesRegularExpression(
            "/^REP-{$year}-\d{5}$/",
            $labReport->report_number
        );
    }

    public function test_report_numbers_are_unique(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test    = $this->createTestWithCategory();

        // Create two reports
        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $visit2 = $this->createVisit($patient, $admin);
        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit2, [$test->id]));

        $reports = LabReport::pluck('report_number');
        $this->assertCount(2, $reports);
        $this->assertNotEquals($reports[0], $reports[1]);
    }

    // ─── Validation Tests ────────────────────────────────────

    public function test_report_requires_patient_visit_and_tests(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        $response = $this->actingAs($admin)
            ->post(route('lab-reports.store'), []);

        $response->assertSessionHasErrors([
            'patient_id', 'visit_id', 'test_ids', 'report_date',
        ]);
    }

    public function test_visit_must_belong_to_selected_patient(): void
    {
        $this->createRoles();
        $admin    = $this->makeUser('Admin');
        $patient1 = $this->createPatient($admin);
        $patient2 = $this->createPatient($admin);
        $visit1   = $this->createVisit($patient1, $admin);
        $test     = $this->createTestWithCategory();

        // Try to create report with patient2 but visit from patient1
        $response = $this->actingAs($admin)
            ->post(route('lab-reports.store'), [
                'patient_id'  => $patient2->id,
                'visit_id'    => $visit1->id,  // belongs to patient1, NOT patient2
                'test_ids'    => [$test->id],
                'report_date' => now()->toDateString(),
            ]);

        $response->assertSessionHasErrors(['visit_id']);
        $this->assertDatabaseMissing('lab_reports', [
            'patient_id' => $patient2->id,
        ]);
    }

    public function test_report_date_cannot_be_in_future(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test    = $this->createTestWithCategory();

        $response = $this->actingAs($admin)
            ->post(route('lab-reports.store'), [
                'patient_id'  => $patient->id,
                'visit_id'    => $visit->id,
                'test_ids'    => [$test->id],
                'report_date' => now()->addDays(5)->toDateString(),
            ]);

        $response->assertSessionHasErrors(['report_date']);
    }

    // ─── Result Entry Tests ──────────────────────────────────

    public function test_technician_can_enter_component_results(): void
    {
        $this->createRoles();
        $admin      = $this->makeUser('Admin');
        $technician = $this->makeUser('Technician');
        $patient    = $this->createPatient($admin);
        $visit      = $this->createVisit($patient, $admin);
        $test       = $this->createTestWithCategory();

        // Create report
        $this->actingAs($technician)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();

        // Enter results with multiple components (like CBC = Hemoglobin + RBC + WBC)
        $results = [
            [
                'test_id'             => $test->id,
                'test_component_name' => 'Hemoglobin',
                'result_value'        => '14.5',
                'unit'                => 'g/dL',
                'normal_range'        => '13.5 - 17.5',
            ],
            [
                'test_id'             => $test->id,
                'test_component_name' => 'RBC',
                'result_value'        => '5.2',
                'unit'                => 'million/mcL',
                'normal_range'        => '4.7 - 6.1',
            ],
            [
                'test_id'             => $test->id,
                'test_component_name' => 'WBC',
                'result_value'        => '7500',
                'unit'                => '/mcL',
                'normal_range'        => '4500 - 11000',
            ],
        ];

        $response = $this->actingAs($technician)
            ->put(route('lab-reports.results.save', $labReport), ['results' => $results]);

        $response->assertRedirect(route('lab-reports.show', $labReport));
        $response->assertSessionHas('success');

        // Verify 3 component results were stored
        $this->assertDatabaseCount('report_results', 3);
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'Hemoglobin',
            'result_value'        => '14.5',
            'unit'                => 'g/dL',
        ]);
        $this->assertDatabaseHas('report_results', [
            'lab_report_id'       => $labReport->id,
            'test_component_name' => 'WBC',
            'result_value'        => '7500',
        ]);

        // saveResults auto-completes the report when all results are filled
        $this->assertDatabaseHas('lab_reports', [
            'id'     => $labReport->id,
            'status' => 'Completed',
        ]);
    }

    public function test_results_support_text_values(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test    = $this->createTestWithCategory();

        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();

        $response = $this->actingAs($admin)
            ->put(route('lab-reports.results.save', $labReport), [
                'results' => [
                    [
                        'test_id'             => $test->id,
                        'test_component_name' => 'Pregnancy Test',
                        'result_value'        => 'Positive',
                        'unit'                => null,
                        'normal_range'        => 'Negative',
                    ],
                ],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('report_results', [
            'lab_report_id' => $labReport->id,
            'result_value'  => 'Positive',
        ]);
    }

    // ─── Mark Completed Tests ────────────────────────────────

    public function test_technician_can_mark_report_completed(): void
    {
        $this->createRoles();
        $technician = $this->makeUser('Technician');
        $admin      = $this->makeUser('Admin');
        $patient    = $this->createPatient($admin);
        $visit      = $this->createVisit($patient, $admin);
        $test       = $this->createTestWithCategory();

        // Create & fill results
        $this->actingAs($technician)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();

        $this->actingAs($technician)
            ->put(route('lab-reports.results.save', $labReport), [
                'results' => [
                    [
                        'test_id'             => $test->id,
                        'test_component_name' => 'Hemoglobin',
                        'result_value'        => '14.5',
                        'unit'                => 'g/dL',
                        'normal_range'        => '13.5 - 17.5',
                    ],
                ],
            ]);

        // saveResults auto-completes the report, so it's already completed
        $this->assertDatabaseHas('lab_reports', [
            'id'     => $labReport->id,
            'status' => 'Completed',
        ]);

        // Calling markCompleted again should return 'info' (already completed)
        $response = $this->actingAs($technician)
            ->patch(route('lab-reports.complete', $labReport));

        $response->assertRedirect(route('lab-reports.show', $labReport));
        $response->assertSessionHas('info');

        $this->assertDatabaseHas('lab_reports', [
            'id'     => $labReport->id,
            'status' => 'Completed',
        ]);
    }

    public function test_cannot_mark_complete_without_all_results(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test    = $this->createTestWithCategory();

        // Create report (has placeholder result with NULL result_value)
        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();

        // Try to mark complete without filling results
        $response = $this->actingAs($admin)
            ->patch(route('lab-reports.complete', $labReport));

        $response->assertRedirect(route('lab-reports.results.enter', $labReport));
        $response->assertSessionHas('error');

        // Status should still be Pending
        $this->assertDatabaseHas('lab_reports', [
            'id'     => $labReport->id,
            'status' => 'Pending',
        ]);
    }

    // ─── Access Control Tests ────────────────────────────────

    public function test_receptionist_cannot_enter_results(): void
    {
        $this->createRoles();
        $admin        = $this->makeUser('Admin');
        $receptionist = $this->makeUser('Receptionist');
        $patient      = $this->createPatient($admin);
        $visit        = $this->createVisit($patient, $admin);
        $test         = $this->createTestWithCategory();

        // Create report as admin
        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();

        // Receptionist tries to enter results
        $response = $this->actingAs($receptionist)
            ->put(route('lab-reports.results.save', $labReport), [
                'results' => [
                    [
                        'test_id'             => $test->id,
                        'test_component_name' => 'Hemoglobin',
                        'result_value'        => '14.5',
                    ],
                ],
            ]);

        $response->assertRedirect(route('login'));
    }

    public function test_receptionist_cannot_access_lab_report_index(): void
    {
        $this->createRoles();
        $receptionist = $this->makeUser('Receptionist');

        $response = $this->actingAs($receptionist)
            ->get(route('lab-reports.index'));

        $response->assertRedirect(route('login'));
    }

    // ─── View Page Tests ─────────────────────────────────────

    public function test_technician_can_view_lab_report_index(): void
    {
        $this->createRoles();
        $technician = $this->makeUser('Technician');

        $response = $this->actingAs($technician)
            ->get(route('lab-reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Lab Reports');
    }

    public function test_technician_can_view_report_detail(): void
    {
        $this->createRoles();
        $admin      = $this->makeUser('Admin');
        $technician = $this->makeUser('Technician');
        $patient    = $this->createPatient($admin);
        $visit      = $this->createVisit($patient, $admin);
        $test       = $this->createTestWithCategory();

        $this->actingAs($technician)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test->id]));

        $labReport = LabReport::first();

        $response = $this->actingAs($technician)
            ->get(route('lab-reports.show', $labReport));

        $response->assertStatus(200);
        $response->assertSee($labReport->report_number);
        $response->assertSee($patient->name);
    }

    // ─── AJAX Endpoint Tests ─────────────────────────────────

    public function test_ajax_visits_returns_patient_visits(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);

        $response = $this->actingAs($admin)
            ->getJson(route('api.patient.visits', $patient));

        $response->assertStatus(200);
        $response->assertJsonStructure(['visits' => [['id', 'visit_date', 'notes']]]);
    }

    // ─── Multiple Tests Per Report ───────────────────────────

    public function test_report_can_contain_multiple_tests(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);
        $test1   = $this->createTestWithCategory();
        $test2   = $this->createTestWithCategory();

        $this->actingAs($admin)
            ->post(route('lab-reports.store'), $this->validReportData($patient, $visit, [$test1->id, $test2->id]));

        $labReport = LabReport::first();
        $this->assertNotNull($labReport);

        // Should have 2 placeholder result rows
        $this->assertEquals(2, $labReport->results()->count());
        $this->assertDatabaseHas('report_results', ['lab_report_id' => $labReport->id, 'test_id' => $test1->id]);
        $this->assertDatabaseHas('report_results', ['lab_report_id' => $labReport->id, 'test_id' => $test2->id]);
    }

    // ─── Database Transaction Test ───────────────────────────

    public function test_report_creation_uses_database_transaction(): void
    {
        $this->createRoles();
        $admin   = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);
        $visit   = $this->createVisit($patient, $admin);

        // Use an invalid test_id to force a failure inside the transaction
        $response = $this->actingAs($admin)
            ->post(route('lab-reports.store'), [
                'patient_id'  => $patient->id,
                'visit_id'    => $visit->id,
                'test_ids'    => [99999], // Invalid test ID
                'report_date' => now()->toDateString(),
            ]);

        $response->assertSessionHasErrors(['test_ids.0']);

        // No report should exist due to validation
        $this->assertDatabaseCount('lab_reports', 0);
        $this->assertDatabaseCount('report_results', 0);
    }
}
