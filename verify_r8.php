<?php

use App\Models\Package;
use App\Models\Patient;
use App\Models\Report;
use App\Models\Test;
use App\Models\TestCategory;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

echo "--- STARTING R8 VERIFICATION ---\n";

// Ensure roles exist
$adminRole = Role::firstOrCreate(['name' => 'Admin']);
$techRole = Role::firstOrCreate(['name' => 'Technician']);
$recepRole = Role::firstOrCreate(['name' => 'Receptionist']);

// Ensure we have a category
$category = TestCategory::firstOrCreate(['name' => 'Testing Verify'], ['description' => 'Test']);

// Ensure we have active tests with clean prices
$test1 = Test::updateOrCreate(['name' => 'Verify Test 1'], [
    'category_id' => $category->id,
    'price' => 50.00,
    'is_active' => true
]);

$test2 = Test::updateOrCreate(['name' => 'Verify Test 2'], [
    'category_id' => $category->id,
    'price' => 100.00,
    'is_active' => true
]);

// Ensure we have a user
$adminUser = User::firstOrCreate(['email' => 'admin_verify@example.com'], [
    'name' => 'Admin Verify',
    'username' => 'admin_v_' . time(),
    'password' => bcrypt('password'),
    'role_id' => $adminRole->id,
    'is_active' => true
]);

$patient = Patient::firstOrCreate(['mr_number' => 'MR-V-02'], [
    'name' => 'Patient Verify',
    'age' => 30,
    'gender' => 'Male',
    'date_of_birth' => '1990-01-01',
    'phone' => '1234567890',
    'address' => 'Verify Address',
    'referring_doctor' => 'Verify Doctor',
    'created_by' => $adminUser->id
]);

echo "[1] Testing Package Calculation Logic (BCMath)...\n";
$package = new Package([
    'name' => 'Verification Package ' . time(),
    'discount_type' => 'fixed',
    'discount_value' => 20.00,
    'is_active' => true
]);

$tests = collect([$test1, $test2]); // Sum = 150
$calculatedTotal = $package->calculateTotalPrice($tests);
echo "Sum of tests: 150.00 | Discount: 20.00 (Fixed) | Expected: 130.00 | Calculated: " . $calculatedTotal . "\n";

if ($calculatedTotal == '130.00') {
    echo "SUCCESS: BCMath calculation correct.\n";
} else {
    echo "FAIL: BCMath calculation incorrect.\n";
}

$package->total_price = $calculatedTotal;
$package->save();
$package->tests()->attach([$test1->id, $test2->id]);

echo "[2] Testing Report Creation & Snapshot (Historical Integrity)...\n";
$reportNumber = 'RPT-V-' . time();
$report = Report::create([
    'patient_id' => $patient->id,
    'package_id' => $package->id,
    'report_number' => $reportNumber,
    'report_date' => now(),
    'created_by' => $adminUser->id,
]);

foreach ($tests as $t) {
    $report->reportTests()->create([
        'test_id' => $t->id,
        'price_snapshot' => $t->price,
        'unit_snapshot' => $t->unit
    ]);
}

$snapshotPriceBefore = $report->reportTests()->where('test_id', $test1->id)->value('price_snapshot');
echo "Initial Snapshot Price: " . $snapshotPriceBefore . " (Expected 50.00)\n";

// Change actual test price
$test1->update(['price' => 500.00]);
echo "Test price updated to 500.00\n";

$snapshotPriceAfter = $report->fresh()->reportTests()->where('test_id', $test1->id)->value('price_snapshot');
echo "Snapshot Price After Update: " . $snapshotPriceAfter . " (Expected 50.00)\n";

if ($snapshotPriceBefore == '50.00' && $snapshotPriceAfter == '50.00') {
    echo "SUCCESS: Financial integrity preserved via snapshotting.\n";
} else {
    echo "FAIL: Snapshot failed to preserve original price.\n";
}

echo "[3] Testing DB CHECK Constraints...\n";
try {
    DB::statement("UPDATE packages SET total_price = -1 WHERE id = ?", [$package->id]);
    echo "FAIL: DB allowed negative total_price. (CHECK constraint ignored)\n";
} catch (\Exception $e) {
    echo "SUCCESS: DB rejected negative total_price via CHECK constraint.\n";
}

try {
    DB::statement("UPDATE report_tests SET price_snapshot = -5 WHERE report_id = ?", [$report->id]);
    echo "FAIL: DB allowed negative price_snapshot. (CHECK constraint ignored)\n";
} catch (\Exception $e) {
    echo "SUCCESS: DB rejected negative price_snapshot via CHECK constraint.\n";
}

echo "[4] Testing Manual Price Override (Auto-Fixed Discount)...\n";
$manualPrice = '120.00'; // Sum is 150.00
$testIds = [$test1->id, $test2->id];

// We simulate the controller logic here for manual override
$sum = '150.00';
$discountType = null;
$discountValue = null;

if (!$discountType && bccomp($manualPrice, $sum, 2) === -1) {
    $discountType = Package::DISCOUNT_FIXED;
    $discountValue = bcsub($sum, $manualPrice, 2);
}

$overriddenPackage = Package::create([
    'name' => 'Override Package ' . time(),
    'total_price' => $manualPrice,
    'discount_type' => $discountType,
    'discount_value' => $discountValue,
    'is_active' => true
]);

if ($overriddenPackage->discount_type === Package::DISCOUNT_FIXED && (string)$overriddenPackage->discount_value === '30.00') {
    echo "SUCCESS: Manual override (120 for 150) correctly set fixed discount of 30.00\n";
} else {
    echo "FAILED: Manual override logic incorrect. Type: {$overriddenPackage->discount_type}, Value: {$overriddenPackage->discount_value}\n";
    exit(1);
}

echo "--- VERIFICATION COMPLETE ---\n";
