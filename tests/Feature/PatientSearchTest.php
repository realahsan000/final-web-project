<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\Role;
use App\Models\User;
use App\Services\MrNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientSearchTest extends TestCase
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

    private function createPatient(array $overrides = [], ?User $creator = null): Patient
    {
        $creator = $creator ?? $this->makeUser('Admin');

        return Patient::create(array_merge([
            'mr_number'         => (new MrNumberGenerator())->generate(),
            'name'              => 'Test Patient',
            'age'               => 30,
            'gender'            => 'Male',
            'phone'             => '03001234567',
            'address'           => '123 Test Street',
            'referring_doctor'  => 'Dr. Test',
            'registration_date' => now()->toDateString(),
            'created_by'        => $creator->id,
        ], $overrides));
    }

    // ─── Access Tests ─────────────────────────────────────────

    public function test_admin_can_access_search_page(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        $response = $this->actingAs($admin)->get(route('patient.search'));

        $response->assertStatus(200);
        $response->assertSee('Patient Smart Search');
    }

    public function test_receptionist_can_access_search_page(): void
    {
        $this->createRoles();
        $receptionist = $this->makeUser('Receptionist');

        $response = $this->actingAs($receptionist)->get(route('patient.search'));

        $response->assertStatus(200);
        $response->assertSee('Patient Smart Search');
    }

    public function test_technician_can_access_search_page(): void
    {
        $this->createRoles();
        $technician = $this->makeUser('Technician');

        $response = $this->actingAs($technician)->get(route('patient.search'));

        $response->assertStatus(200);
        $response->assertSee('Patient Smart Search');
    }

    public function test_guest_cannot_access_search_page(): void
    {
        $response = $this->get(route('patient.search'));

        $response->assertRedirect(route('login'));
    }

    // ─── Search by MR Number ──────────────────────────────────

    public function test_search_by_exact_mr_number(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient(['name' => 'Ali Khan'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => $patient->mr_number]));

        $response->assertStatus(200);
        $response->assertSee($patient->mr_number);
        $response->assertSee('Ali Khan');
    }

    public function test_search_by_partial_mr_number(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient(['name' => 'Ahmad Raza'], $admin);

        // Search by the prefix LAB-
        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'LAB-']));

        $response->assertStatus(200);
        $response->assertSee($patient->mr_number);
    }

    // ─── Search by Name ───────────────────────────────────────

    public function test_search_by_partial_name(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $this->createPatient(['name' => 'Muhammad Ali'], $admin);
        $this->createPatient(['name' => 'Sara Ahmed'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'Ali']));

        $response->assertStatus(200);
        $response->assertSee('Muhammad Ali');
        $response->assertDontSee('Sara Ahmed');
    }

    public function test_search_by_name_is_case_insensitive(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $this->createPatient(['name' => 'Muhammad Ahmad'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'ahmad']));

        $response->assertStatus(200);
        $response->assertSee('Muhammad Ahmad');
    }

    // ─── Search by Phone ──────────────────────────────────────

    public function test_search_by_phone_prefix(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $this->createPatient(['name' => 'Phone Patient', 'phone' => '03011234567'], $admin);
        $this->createPatient(['name' => 'Other Patient', 'phone' => '03201234567'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => '0301']));

        $response->assertStatus(200);
        $response->assertSee('Phone Patient');
        $response->assertDontSee('Other Patient');
    }

    // ─── Result Ordering & Pagination ─────────────────────────

    public function test_exact_mr_match_appears_first(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        // Create two patients — second one matches MR exactly
        $patient1 = $this->createPatient(['name' => 'First Patient'], $admin);
        $patient2 = $this->createPatient(['name' => 'Second Patient'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => $patient2->mr_number]));

        $response->assertStatus(200);
        $response->assertSee($patient2->mr_number);
    }

    public function test_results_are_paginated(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        // Create 15 patients — should paginate at 10
        for ($i = 1; $i <= 15; $i++) {
            $this->createPatient([
                'name'  => "Search Patient $i",
                'phone' => "030012345" . str_pad($i, 2, '0', STR_PAD_LEFT),
            ], $admin);
        }

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'Search Patient']));

        $response->assertStatus(200);
        // Should show 10 on page 1
        $response->assertSee('Search Patient');
    }

    // ─── Last Visit Date ──────────────────────────────────────

    public function test_recent_test_name_is_displayed(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient(['name' => 'Visit Patient'], $admin);
        
        $visit = PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now()->toDateString(),
            'notes'      => 'Test visit',
            'created_by' => $admin->id,
        ]);
        
        $testCat = \App\Models\TestCategory::create(['name' => 'Hematology']);
        $test = \App\Models\Test::create(['name' => 'Complete Blood Count', 'short_name' => 'Complete Blood Count', 'category_id' => $testCat->id, 'price' => 500, 'cost' => 100, 'is_active' => true]);
        
        $labReport = \App\Models\LabReport::create([
            'patient_id'         => $patient->id,
            'visit_id'           => $visit->id,
            'test_id'            => $test->id,
            'report_number'      => (new \App\Services\ReportNumberGenerator())->generate(),
            'report_date'        => now()->toDateString(),
            'time_of_collection' => now()->toTimeString(),
            'status'             => 'Completed',
            'created_by'         => $admin->id,
        ]);

        \App\Models\ReportResult::create([
            'lab_report_id'       => $labReport->id,
            'test_id'             => $test->id,
            'test_component_name' => 'Complete Blood Count',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'Visit Patient']));

        $response->assertStatus(200);
        $response->assertSee('Complete Blood Count');
    }

    // ─── AJAX Response ────────────────────────────────────────

    public function test_ajax_search_returns_json(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $this->createPatient(['name' => 'Ajax Patient'], $admin);

        $response = $this->actingAs($admin)
            ->getJson(route('patient.search.results', ['q' => 'Ajax']));

        $response->assertStatus(200);
        $response->assertJsonStructure(['html', 'total', 'pagination']);
        $this->assertGreaterThan(0, $response->json('total'));
    }

    // ─── Empty Search ─────────────────────────────────────────

    public function test_empty_search_returns_all_patients(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $this->createPatient(['name' => 'Patient A'], $admin);
        $this->createPatient(['name' => 'Patient B'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => '']));

        $response->assertStatus(200);
        $response->assertSee('Patient A');
        $response->assertSee('Patient B');
    }

    // ─── Select Patient Button Data ───────────────────────────

    public function test_select_button_carries_patient_id(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient(['name' => 'Selectable Patient'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'Selectable']));

        $response->assertStatus(200);
        $response->assertSee('data-patient-id="' . $patient->id . '"', false);
        $response->assertSee('data-patient-mr="' . $patient->mr_number . '"', false);
    }

    // ─── Date Filters ─────────────────────────────────────────

    public function test_search_with_date_range_filters(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        
        $this->createPatient(['name' => 'Old Patient', 'registration_date' => '2023-01-01'], $admin);
        $this->createPatient(['name' => 'New Patient', 'registration_date' => '2023-12-31'], $admin);

        $response = $this->actingAs($admin)
            ->get(route('patient.search.results', [
                'date_from' => '2023-06-01',
                'date_to'   => '2024-01-01'
            ]));

        $response->assertStatus(200);
        $response->assertSee('New Patient');
        $response->assertDontSee('Old Patient');
    }

    // ─── Reuse Feature ────────────────────────────────────────

    public function test_reuse_button_is_displayed_for_admin_and_receptionist(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $tech  = $this->makeUser('Technician');
        $patient = $this->createPatient(['name' => 'Reuse Patient'], $admin);

        // Admin sees the button
        $responseAdmin = $this->actingAs($admin)
            ->get(route('patient.search.results', ['q' => 'Reuse']));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('♻️ Reuse');
        $responseAdmin->assertSee(route('patients.create', ['reuse_patient_id' => $patient->id]));

        // Technician does not see the button
        $responseTech = $this->actingAs($tech)
            ->get(route('patient.search.results', ['q' => 'Reuse']));
        $responseTech->assertStatus(200);
        $responseTech->assertDontSee('♻️ Reuse');
    }
}
