<?php

namespace Tests\Feature;

use App\Models\LabReport;
use App\Models\Patient;
use App\Models\PatientVisit;
use App\Models\Role;
use App\Models\Test;
use App\Models\TestCategory;
use App\Models\User;
use App\Services\MrNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabReportHeaderTest extends TestCase
{
    use RefreshDatabase;

    private function createRoles(): void
    {
        Role::firstOrCreate(['name' => 'Admin']);
    }

    private function makeUser(): User
    {
        $role = Role::where('name', 'Admin')->first();
        return User::factory()->create([
            'role_id' => $role->id,
            'username' => 'admin_test',
        ]);
    }

    public function test_lab_report_header_fields_are_populated(): void
    {
        $this->createRoles();
        $admin = $this->makeUser();
        
        $patient = Patient::create([
            'mr_number' => (new MrNumberGenerator())->generate(),
            'name' => 'John Doe',
            'age' => 45,
            'gender' => 'Male',
            'phone' => '03001234567',
            'referring_doctor' => 'Dr. Self',
            'registration_date' => now()->toDateString(),
            'created_by' => $admin->id,
        ]);

        $visit = PatientVisit::create([
            'patient_id' => $patient->id,
            'visit_date' => now()->toDateString(),
            'created_by' => $admin->id,
        ]);

        $category = TestCategory::create([
            'name' => 'Hematology',
        ]);

        $test = Test::create([
            'category_id' => $category->id,
            'name' => 'Blood Sugar',
            'price' => 100,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('lab-reports.store'), [
            'patient_id' => $patient->id,
            'visit_id' => $visit->id,
            'test_ids' => [$test->id],
            'report_date' => now()->toDateString(),
            'location' => 'MAIN BRANCH',
            'account_number' => 'ACC-12345',
            'clinical_info' => 'Patient has high blood pressure.',
        ]);

        $response->assertRedirect();
        
        $report = LabReport::first();
        $this->assertNotNull($report->specimen_id);
        $this->assertStringContainsString(now()->format('dmY'), $report->specimen_id);
        $this->assertEquals('MAIN BRANCH', $report->location);
        $this->assertEquals('ACC-12345', $report->account_number);
        $this->assertEquals('Patient has high blood pressure.', $report->clinical_info);
        $this->assertNotNull($report->requested_on);
        $this->assertNotNull($report->collected_on);
        $this->assertNull($report->reported_on);

        // Enter results
        $this->actingAs($admin)->put(route('lab-reports.results.save', $report), [
            'results' => [
                [
                    'test_id' => $test->id,
                    'test_component_name' => $test->name,
                    'result_value' => '120',
                    'unit' => 'mg/dL',
                    'normal_range' => '70-100',
                ],
            ],
        ]);

        // Mark completed
        $response = $this->actingAs($admin)->patch(route('lab-reports.complete', $report));
        
        $report->refresh();
        $this->assertEquals('Completed', $report->status);
        $this->assertNotNull($report->reported_on);
    }
}
