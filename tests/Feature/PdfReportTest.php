<?php

namespace Tests\Feature;

use App\Models\LabReport;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfReportTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $roleName, string $username): User
    {
        $role = Role::where('name', $roleName)->first();

        return User::factory()->create([
            'role_id'              => $role->id,
            'username'             => $username,
            'is_active'            => true,
            'must_change_password' => false,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->createRoles();

        $this->admin = $this->makeUser('Admin', 'admin_user');
        $this->receptionist = $this->makeUser('Receptionist', 'reception_user');
        $this->technician = $this->makeUser('Technician', 'tech_user');
    }

    private function createRoles()
    {
        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Receptionist']);
        Role::firstOrCreate(['name' => 'Technician']);
    }

    private function createReport($status = 'Completed')
    {
        $patient = Patient::create([
            'mr_number' => 'MR-001-' . uniqid(),
            'name' => 'Test Patient',
            'age' => 30,
            'gender' => 'Male',
            'phone' => '1234567890',
            'referring_doctor' => 'Dr. Smith',
            'created_by' => $this->admin->id
        ]);

        $visit = \App\Models\PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now(),
            'visit_type' => 'OPD',
            'created_by' => $this->admin->id
        ]);

        $report = LabReport::create([
            'patient_id' => $patient->id,
            'visit_id' => $visit->id,
            'report_number' => 'REP-001',
            'report_date' => now(),
            'status' => $status,
            'created_by' => $this->admin->id
        ]);

        $this->admin->load('role');
        $this->receptionist->load('role');
        $this->technician->load('role');

        return $report;
    }

    public function test_technician_cannot_access_pdf_preview()
    {
        $report = $this->createReport();

        $response = $this->actingAs($this->technician)->get(route('lab-reports.preview', $report));

        $response->assertRedirect();
    }

    public function test_admin_can_access_pdf_preview()
    {
        $report = $this->createReport();

        $response = $this->actingAs($this->admin)->get(route('lab-reports.preview', $report));

        $response->assertStatus(200);
        $response->assertViewIs('pdf.lab-report-preview');
    }

    public function test_receptionist_can_access_pdf_preview()
    {
        $report = $this->createReport();

        $response = $this->actingAs($this->receptionist)->get(route('lab-reports.preview', $report));

        $response->assertStatus(200);
        $response->assertViewIs('pdf.lab-report-preview');
    }

    public function test_cannot_preview_pending_report()
    {
        $report = $this->createReport('Pending');

        $response = $this->actingAs($this->admin)->get(route('lab-reports.preview', $report));

        $response->assertStatus(403);
    }

    public function test_pdf_generation_saves_path_to_database()
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $report = $this->createReport();

        $response = $this->actingAs($this->admin)->post(route('lab-reports.generate-pdf', $report));

        $response->assertRedirect(route('lab-reports.show', $report));

        $this->assertDatabaseHas('lab_reports', [
            'id' => $report->id,
            'generated_by' => $this->admin->id,
        ]);
        
        $report->refresh();
        $this->assertNotNull($report->pdf_file_path);
        
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($report->pdf_file_path);
    }
}
