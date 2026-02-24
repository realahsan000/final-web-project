<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\Role;
use App\Models\User;
use App\Services\MrNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientModuleTest extends TestCase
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

    private function validPatientData(): array
    {
        return [
            'name'             => 'John Doe',
            'age'              => 45,
            'gender'           => 'Male',
            'phone'            => '03001234567',
            'address'          => '123 Main Street',
            'referring_doctor' => 'Dr. Smith',
        ];
    }

    // ─── Patient Registration Tests ───────────────────────────

    public function test_admin_can_register_patient(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        $response = $this->actingAs($admin)
            ->post(route('patients.store'), $this->validPatientData());

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('patients', ['name' => 'John Doe']);

        // Verify auto-created first visit
        $patient = Patient::where('name', 'John Doe')->first();
        $this->assertNotNull($patient);
        $this->assertDatabaseHas('patient_visits', [
            'patient_id' => $patient->id,
            'notes'      => 'Initial registration visit.',
        ]);
    }

    public function test_receptionist_can_register_patient(): void
    {
        $this->createRoles();
        $receptionist = $this->makeUser('Receptionist');

        $response = $this->actingAs($receptionist)
            ->post(route('patients.store'), $this->validPatientData());

        $response->assertRedirect(route('patients.index'));
        $this->assertDatabaseHas('patients', ['name' => 'John Doe']);
    }

    public function test_technician_cannot_register_patient(): void
    {
        $this->createRoles();
        $technician = $this->makeUser('Technician');

        // Technician cannot access the receptionist route to store
        $response = $this->actingAs($technician)
            ->post(route('patients.store'), $this->validPatientData());

        // Receptionist middleware should redirect to login
        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('patients', ['name' => 'John Doe']);
    }

    // ─── MR Number Tests ──────────────────────────────────────

    public function test_mr_number_is_unique_per_patient(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        $this->actingAs($admin)
            ->post(route('patients.store'), $this->validPatientData());

        $this->actingAs($admin)
            ->post(route('patients.store'), array_merge($this->validPatientData(), [
                'name'  => 'Jane Doe',
                'phone' => '03009876543',
            ]));

        $patients = Patient::all();
        $this->assertCount(2, $patients);

        // MR numbers must be different
        $this->assertNotEquals(
            $patients->first()->mr_number,
            $patients->last()->mr_number
        );
    }

    public function test_mr_number_format_is_correct(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        $year = now()->year;
        $this->assertMatchesRegularExpression(
            "/^LAB-{$year}-\d{5}$/",
            $patient->mr_number
        );
    }

    // ─── Patient Edit Tests ───────────────────────────────────

    public function test_admin_can_edit_patient(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($admin)
            ->put(route('patients.update', $patient), array_merge(
                $this->validPatientData(),
                ['name' => 'Updated Name']
            ));

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'name' => 'Updated Name']);
    }

    public function test_receptionist_can_edit_patient(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $receptionist = $this->makeUser('Receptionist');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($receptionist)
            ->put(route('patients.update', $patient), array_merge(
                $this->validPatientData(),
                ['name' => 'Receptionist Edit']
            ));

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'name' => 'Receptionist Edit']);
    }

    public function test_technician_cannot_edit_patient(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $technician = $this->makeUser('Technician');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($technician)
            ->put(route('patients.update', $patient), array_merge(
                $this->validPatientData(),
                ['name' => 'Hacker Edit']
            ));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'name' => 'Test Patient']);
    }

    // ─── Visit Recording Tests ────────────────────────────────

    public function test_admin_can_record_visit(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($admin)
            ->post(route('patients.visits.store', $patient), [
                'visit_date' => now()->toDateString(),
                'notes'      => 'Follow-up checkup',
            ]);

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertDatabaseHas('patient_visits', [
            'patient_id' => $patient->id,
            'notes'      => 'Follow-up checkup',
        ]);
    }

    public function test_receptionist_can_record_visit(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $receptionist = $this->makeUser('Receptionist');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($receptionist)
            ->post(route('patients.visits.store', $patient), [
                'visit_date' => now()->toDateString(),
                'notes'      => 'New visit',
            ]);

        $response->assertRedirect(route('patients.show', $patient));
        $this->assertDatabaseHas('patient_visits', [
            'patient_id' => $patient->id,
            'notes'      => 'New visit',
        ]);
    }

    public function test_technician_cannot_record_visit(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $technician = $this->makeUser('Technician');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($technician)
            ->post(route('patients.visits.store', $patient), [
                'visit_date' => now()->toDateString(),
                'notes'      => 'Unauthorized visit',
            ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('patient_visits', [
            'patient_id' => $patient->id,
            'notes'      => 'Unauthorized visit',
        ]);
    }

    // ─── Multiple Visits Under Same MR ────────────────────────

    public function test_multiple_visits_are_maintained_under_same_mr(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        // Record 3 visits
        for ($i = 1; $i <= 3; $i++) {
            PatientVisit::create([
                'patient_id' => $patient->id,
                'visit_date' => now()->subDays($i)->toDateString(),
                'notes'      => "Visit #$i",
                'created_by' => $admin->id,
            ]);
        }

        $this->assertCount(3, $patient->fresh()->visits);

        // MR number unchanged
        $this->assertEquals($patient->mr_number, $patient->fresh()->mr_number);
    }

    // ─── Technician Read-Only Access ──────────────────────────

    public function test_technician_can_view_patient_record_readonly(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $technician = $this->makeUser('Technician');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($technician)
            ->get(route('patients.readonly.show', $patient));

        $response->assertStatus(200);
        $response->assertSee($patient->mr_number);
        $response->assertSee($patient->name);
    }

    // ─── Soft Delete Tests ────────────────────────────────────

    public function test_admin_can_soft_delete_patient_without_visits(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        // Ensure no visits
        $this->assertTrue($patient->isDeletable());

        $response = $this->actingAs($admin)
            ->delete(route('patients.destroy', $patient));

        $response->assertRedirect(route('patients.index'));

        // Should be soft-deleted — not visible normally
        $this->assertSoftDeleted('patients', ['id' => $patient->id]);
    }

    public function test_patient_cannot_be_deleted_if_visits_exist(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        // Add a visit
        PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now()->toDateString(),
            'notes'      => 'Has a visit',
            'created_by' => $admin->id,
        ]);

        $this->assertFalse($patient->fresh()->isDeletable());

        $response = $this->actingAs($admin)
            ->delete(route('patients.destroy', $patient));

        $response->assertRedirect(route('patients.show', $patient));
        $response->assertSessionHas('error');

        // Patient should NOT be deleted
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'deleted_at' => null]);
    }

    // ─── Validation Tests ─────────────────────────────────────

    public function test_patient_registration_requires_mandatory_fields(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        $response = $this->actingAs($admin)
            ->post(route('patients.store'), []);

        $response->assertSessionHasErrors([
            'name', 'age', 'gender', 'phone', 'referring_doctor',
        ]);
    }

    public function test_visit_date_cannot_be_in_future(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        $response = $this->actingAs($admin)
            ->post(route('patients.visits.store', $patient), [
                'visit_date' => now()->addDays(5)->toDateString(),
                'notes'      => 'Future visit',
            ]);

        $response->assertSessionHasErrors(['visit_date']);
    }

    // ─── View Page Tests ──────────────────────────────────────

    public function test_patient_show_page_displays_visit_history(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');
        $patient = $this->createPatient($admin);

        PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now()->toDateString(),
            'notes'      => 'Blood test results',
            'created_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('patients.show', $patient));

        $response->assertStatus(200);
        $response->assertSee('Blood test results');
        $response->assertSee('Visit History');
    }

    public function test_patient_index_page_loads_for_admin(): void
    {
        $this->createRoles();
        $admin = $this->makeUser('Admin');

        $response = $this->actingAs($admin)
            ->get(route('patients.index'));

        $response->assertStatus(200);
        $response->assertSee('Patients');
    }
}
