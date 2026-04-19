<?php

namespace Database\Seeders;

use App\Models\Test;
use App\Models\TestCategory;
use App\Models\TestComponent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CsvTestDataSeeder extends Seeder
{
    /**
     * Import ~685 tests from CSV files into the database.
     *
     * Priority: test1.csv for prices (per user instruction).
     * TestNo from CSV = id in tests table.
     * Existing temporary data (IDs 1-9) will be removed first.
     *
     * ROLLBACK: php artisan db:seed --class=CsvTestDataRollbackSeeder
     */
    public function run(): void
    {
        $csvDir = database_path('../CSV');

        // Verify CSV files exist
        $files = ['test1.csv', 'TestParticulars.csv'];
        foreach ($files as $file) {
            if (!file_exists("{$csvDir}/{$file}")) {
                $this->command->error("❌ Missing CSV file: {$csvDir}/{$file}");
                return;
            }
        }

        DB::beginTransaction();

        try {
            // ═══════════════════════════════════════════════════════════
            // STEP 0: Remove existing temporary data
            // ═══════════════════════════════════════════════════════════
            $this->command->info('🧹 Removing existing temporary test data...');

            // Disable FK checks to safely delete all related data
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // Clear all tables that reference tests (use DELETE to stay in transaction)
            DB::table('report_results')->delete();
            DB::table('report_tests')->delete();
            DB::table('package_test')->delete();
            DB::table('test_normal_ranges')->delete();
            DB::table('test_components')->delete();
            DB::table('tests')->delete();

            // Re-enable FK checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            // Delete categories that have no tests
            TestCategory::whereDoesntHave('tests')->delete();

            $this->command->info('  ✓ Cleared existing tests, components, and orphan categories');

            // ═══════════════════════════════════════════════════════════
            // STEP 1: Parse test1.csv (PRIMARY price source)
            // ═══════════════════════════════════════════════════════════
            $this->command->info('📄 Parsing test1.csv...');

            $testRows = $this->parseCsv("{$csvDir}/test1.csv");
            $this->command->info("  → Found " . count($testRows) . " rows in test1.csv");

            // Build tests keyed by TestNo
            $testDataByTestNo = [];
            foreach ($testRows as $row) {
                $testNo = intval(trim($row['TestNo'] ?? ''));
                if ($testNo <= 0) continue;

                // Skip TestNo=1 (dummy data)
                if ($testNo === 1) continue;

                $testDataByTestNo[$testNo] = $row;
            }

            $this->command->info("  → " . count($testDataByTestNo) . " valid tests (after skipping TestNo=1)");

            // ═══════════════════════════════════════════════════════════
            // STEP 2: Create categories
            // ═══════════════════════════════════════════════════════════
            $this->command->info('📁 Creating test categories...');

            $categoryNames = [];
            foreach ($testDataByTestNo as $row) {
                $cat = trim($row['Category'] ?? '');
                if ($cat !== '') {
                    $categoryNames[$cat] = true;
                }
            }

            $categoryMap = []; // name => id
            foreach (array_keys($categoryNames) as $catName) {
                $category = TestCategory::firstOrCreate(
                    ['name' => $catName],
                    ['description' => "{$catName} laboratory tests"]
                );
                $categoryMap[$catName] = $category->id;
            }

            // Fallback category for tests without category
            $uncategorized = TestCategory::firstOrCreate(
                ['name' => 'Uncategorized'],
                ['description' => 'Tests without a category assignment']
            );
            $categoryMap[''] = $uncategorized->id;

            $this->command->info("  ✓ Created/found " . count($categoryMap) . " categories");

            // ═══════════════════════════════════════════════════════════
            // STEP 3: Insert tests
            // ═══════════════════════════════════════════════════════════
            $this->command->info('🧪 Inserting tests...');

            $testsInserted = 0;
            $skippedDuplicates = 0;
            $testNoToDbId = []; // Map: CSV TestNo => DB test id

            foreach ($testDataByTestNo as $testNo => $row) {
                $testName = trim($row['Test Description'] ?? '');
                if ($testName === '' || $testName === '--' || $testName === 'l') {
                    // Skip empty or garbage test names
                    continue;
                }

                // Clean price: "Rs1,600.00 " → 1600.00
                $price = $this->cleanPrice($row['Charges'] ?? '');

                // Category
                $catName = trim($row['Category'] ?? '');
                $categoryId = $categoryMap[$catName] ?? $categoryMap[''];

                // Test code (TestID from CSV, e.g. 100, 101, etc.)
                $testCode = trim($row['TestID'] ?? '');

                // Sample required
                $sampleRequired = trim($row['Sample Require'] ?? '');

                // Report turnaround
                $reportTurnaround = trim($row['Report'] ?? '');

                // After Days
                $afterDays = intval(trim($row['After Days'] ?? '0'));

                // Report heading
                $reportHeading = trim($row['ReportHead'] ?? '');

                // Check for duplicate test name (some CSV rows have same name)
                $existing = Test::withTrashed()->where('name', $testName)->first();
                if ($existing) {
                    $skippedDuplicates++;
                    $testNoToDbId[$testNo] = $existing->id;
                    continue;
                }

                // Insert with explicit id = TestNo from CSV
                try {
                    $test = new Test();
                    $insertId = $testCode !== '' ? intval($testCode) : $testNo;
                    $test->id = $insertId;
                    $test->category_id = $categoryId;
                    $test->name = $testName;
                    $test->short_name = null;
                    $test->price = $price;
                    $test->unit = null;
                    $test->is_active = true;
                    $test->test_code = $testNo; // Swapped: Test Code now stores TestNo for legacy reference if needed
                    $test->sample_required = $sampleRequired ?: null;
                    $test->test_frequency = null;
                    $test->report_turnaround = $reportTurnaround ?: null;
                    $test->after_days = $afterDays;
                    $test->report_heading = $reportHeading ?: null;
                    $test->save();

                    $testNoToDbId[$testNo] = $test->id;
                    $testsInserted++;
                } catch (\Exception $e) {
                    // If ID conflict, try without explicit ID
                    Log::warning("CSV Import: Could not insert TestNo={$testNo} with explicit ID. Trying auto-increment. Error: " . $e->getMessage());

                    try {
                        $test = Test::create([
                            'category_id' => $categoryId,
                            'name' => $testName,
                            'price' => $price,
                            'is_active' => true,
                            'test_code' => $testNo,
                            'sample_required' => $sampleRequired ?: null,
                            'report_turnaround' => $reportTurnaround ?: null,
                            'after_days' => $afterDays,
                            'report_heading' => $reportHeading ?: null,
                        ]);

                        $testNoToDbId[$testNo] = $test->id;
                        $testsInserted++;
                    } catch (\Exception $e2) {
                        Log::error("CSV Import: Failed to insert test '{$testName}' (TestNo={$testNo}): " . $e2->getMessage());
                    }
                }
            }

            $this->command->info("  ✓ Inserted {$testsInserted} tests ({$skippedDuplicates} duplicate names skipped)");

            // ═══════════════════════════════════════════════════════════
            // STEP 4: Parse TestParticulars.csv for components
            // ═══════════════════════════════════════════════════════════
            $this->command->info('🔬 Parsing TestParticulars.csv for components...');

            $particularRows = $this->parseCsv("{$csvDir}/TestParticulars.csv");
            $this->command->info("  → Found " . count($particularRows) . " rows in TestParticulars.csv");

            $componentsInserted = 0;
            $componentsSkipped = 0;
            $sortOrderByTest = []; // test_id => current sort_order counter
            $seenComponentsPerTest = []; // test_id => array of lowercase component names

            // Dummy component names to skip (TestNo=1 placeholder data)
            $dummyNames = ['a', 'aa', 'aaa', 'aaaa', 'aaaaa', 'aaaaaa', 'aaaaaaa', 'aaaaaaaa'];

            foreach ($particularRows as $row) {
                $testNo = intval(trim($row['TestNo'] ?? ''));

                // Skip TestNo=1 (dummy data)
                if ($testNo === 1) {
                    $componentsSkipped++;
                    continue;
                }

                // Skip if no matching test in our mapping
                if (!isset($testNoToDbId[$testNo])) {
                    $componentsSkipped++;
                    continue;
                }

                $testId = $testNoToDbId[$testNo];

                $componentName = trim($row['PARTICULARS'] ?? '');
                if ($componentName === '' || $componentName === '-' || $componentName === '.') {
                    $componentsSkipped++;
                    continue;
                }

                // Skip known dummy component names
                if (in_array(strtolower($componentName), $dummyNames)) {
                    $componentsSkipped++;
                    continue;
                }

                // Deduplicate component names within the same test
                if (!isset($seenComponentsPerTest[$testId])) {
                    $seenComponentsPerTest[$testId] = [];
                }
                
                $originalName = $componentName;
                $counter = 2;
                while (in_array(strtolower($componentName), $seenComponentsPerTest[$testId])) {
                    $componentName = $originalName . " (" . $counter . ")";
                    $counter++;
                }
                $seenComponentsPerTest[$testId][] = strtolower($componentName);

                // Unit
                $unit = trim($row['UNITS'] ?? '') ?: null;

                // Results → default_result
                $defaultResult = trim($row['Results'] ?? '') ?: null;

                // Parse male reference range
                $rawMale = trim($row['MALE'] ?? '');
                $maleRange = $this->parseRange($rawMale);

                // Parse female reference range
                $rawFemale = trim($row['FEMALE'] ?? '');
                $femaleRange = $this->parseRange($rawFemale);

                // Build normal_range text from male range if present
                $normalRangeText = null;
                if ($maleRange['min'] !== null && $maleRange['max'] !== null) {
                    $normalRangeText = $maleRange['min'] . ' - ' . $maleRange['max'];
                } elseif ($maleRange['text'] ?? null) {
                    $normalRangeText = $maleRange['text'];
                }

                // Sort order
                if (!isset($sortOrderByTest[$testId])) {
                    $sortOrderByTest[$testId] = 0;
                }
                $sortOrderByTest[$testId]++;

                // Map categorical options if available
                $options = $this->getOptionsForComponent($componentName, $defaultResult);

                try {
                    TestComponent::create([
                        'test_id'          => $testId,
                        'component_name'   => $componentName,
                        'unit'             => $unit,
                        'normal_range'     => $normalRangeText,
                        'default_result'   => $defaultResult,
                        'normal_range_min' => $maleRange['min'],
                        'normal_range_max' => $maleRange['max'],
                        'male_min'         => $maleRange['min'],
                        'male_max'         => $maleRange['max'],
                        'male_range'       => $rawMale !== '' ? $rawMale : null,
                        'female_min'       => $femaleRange['min'],
                        'female_max'       => $femaleRange['max'],
                        'female_range'     => $rawFemale !== '' ? $rawFemale : null,
                        'sort_order'       => $sortOrderByTest[$testId],
                        'options'          => $options,
                    ]);
                    $componentsInserted++;
                } catch (\Exception $e) {
                    Log::warning("CSV Import: Failed to insert component '{$componentName}' for TestNo={$testNo}: " . $e->getMessage());
                    $componentsSkipped++;
                }
            }

            $this->command->info("  ✓ Inserted {$componentsInserted} components ({$componentsSkipped} skipped)");

            // ═══════════════════════════════════════════════════════════
            // FINAL: Commit
            // ═══════════════════════════════════════════════════════════
            DB::commit();

            $this->command->newLine();
            $this->command->info('═══════════════════════════════════════════════');
            $this->command->info('✅ CSV DATA IMPORT COMPLETE');
            $this->command->info('═══════════════════════════════════════════════');
            $this->command->info("  Tests:      " . Test::count());
            $this->command->info("  Components: " . TestComponent::count());
            $this->command->info("  Categories: " . TestCategory::count());
            $this->command->newLine();
            $this->command->info('🔄 To rollback: php artisan db:seed --class=CsvTestDataRollbackSeeder');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("❌ Import failed! Transaction rolled back.");
            $this->command->error("   Error: " . $e->getMessage());
            $this->command->error("   File: " . $e->getFile() . ":" . $e->getLine());
            Log::error("CSV Import failed: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }
    }

    /**
     * Map component name to a predefined list of options for dropdown.
     */
    private function getOptionsForComponent(string $componentName, ?string $defaultResult): ?array
    {
        $comp = strtolower(trim($componentName));
        $val = strtolower(trim((string)$defaultResult));

        // specific name rules
        if (in_array($comp, ['colour', 'color'])) {
            return ['Pale Yellow', 'Yellow', 'Straw/Clear', 'Clear/Straw', 'Amber', 'Red', 'Brown', 'Creamy White', 'White'];
        }
        
        if (str_ends_with($comp, 'turbidity') || str_ends_with($comp, 'deposit') || str_ends_with($comp, 'clotting')) {
            return ['Nil', 'Present', 'Trace', '+', '++'];
        }

        if (in_array($comp, ['blood group', 'cross match'])) {
            return ['A Positive', 'A Negative', 'B Positive', 'B Negative', 'AB Positive', 'AB Negative', 'O Positive', 'O Negative'];
        }

        // Generic catch-all for positive/negative based on typical naming.
        $serologyTests = [
            '- test', 'r.a. factor', 'anti dna', 'typhidot', 'hbsag', 'hcv', 'anti nuclear antibody', 'monospot test'
        ];
        if (in_array($comp, $serologyTests)) {
            return ['Negative', 'Positive', 'Equivocal'];
        }

        // If the default result itself strongly implies positive/negative, use that
        if (in_array($val, ['negative', 'positive', 'reactive', 'non-reactive', 'non reactive'])) {
            if (in_array($val, ['reactive', 'non-reactive', 'non reactive'])) {
                return ['Non Reactive', 'Reactive', 'Equivocal'];
            }
            return ['Negative', 'Positive'];
        }

        if (in_array($val, ['nil'])) {
            // common for microscopic tests where "Nil" is the default. Let's provide some generic microscopy amounts
            // but carefully - some might just be Nil/Present
            return ['Nil', 'Present', '0-1', '1-2', '2-3', '3-4', 'Plenty'];
        }

        return null;
    }

    /**
     * Parse a CSV file and return array of associative rows.
     */
    private function parseCsv(string $path): array
    {
        $rows = [];
        $handle = fopen($path, 'r');
        if (!$handle) return $rows;

        // Read header
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return $rows;
        }

        // Clean BOM from first header element
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map('trim', $header);

        while (($data = fgetcsv($handle)) !== false) {
            // Handle rows with fewer columns than header
            if (count($data) < count($header)) {
                $data = array_pad($data, count($header), '');
            }
            // Handle rows with more columns than header (truncate)
            if (count($data) > count($header)) {
                $data = array_slice($data, 0, count($header));
            }

            $rows[] = array_combine($header, $data);
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Clean a price string: "Rs1,600.00 " → 1600.00
     */
    private function cleanPrice(string $raw): float
    {
        // Remove "Rs", commas, spaces, and trailing ".00" noise
        $cleaned = preg_replace('/[Rrs\s,]/', '', $raw);
        $value = floatval($cleaned);
        return $value >= 0 ? $value : 0;
    }

    /**
     * Parse a reference range string into min/max values.
     *
     * Supported formats:
     *   "1-2"         → min=1, max=2
     *   "0.6 - 1.4"   → min=0.6, max=1.4
     *   "Upto 196"    → min=0, max=196
     *   "Upto - 196"  → min=0, max=196
     *   "Upto: 140"   → min=0, max=140
     *   "Up to 480.0"  → min=0, max=480.0
     *   "Less Than: 5" → min=0, max=5
     *   "< 35.0"       → min=0, max=35.0
     *   "Positive"     → stored as text, min/max=null
     *   ""            → null
     */
    private function parseRange(string $raw): array
    {
        $raw = trim($raw);

        if ($raw === '') {
            return ['min' => null, 'max' => null, 'text' => null];
        }

        // Handle "Upto" / "Up to" / "Upto:" / "Upto -" patterns
        if (preg_match('/^[Uu]p\s*to[\s:\-]*(\d+\.?\d*)/i', $raw, $m)) {
            return ['min' => 0, 'max' => floatval($m[1]), 'text' => $raw];
        }

        // Handle "Less Than:" / "Less than" patterns
        if (preg_match('/^[Ll]ess\s+[Tt]han[\s:]*(\d+\.?\d*)/i', $raw, $m)) {
            return ['min' => 0, 'max' => floatval($m[1]), 'text' => $raw];
        }

        // Handle "< value" patterns
        if (preg_match('/^<\s*(\d+\.?\d*)/', $raw, $m)) {
            return ['min' => 0, 'max' => floatval($m[1]), 'text' => $raw];
        }

        // Handle "> value" patterns
        if (preg_match('/^>\s*(\d+\.?\d*)/', $raw, $m)) {
            return ['min' => floatval($m[1]), 'max' => null, 'text' => $raw];
        }

        // Handle standard "min - max" range (e.g., "0.6 - 1.4", "1-2", "0  -  25")
        if (preg_match('/^(\d+\.?\d*)\s*-\s*(\d+\.?\d*)$/', $raw, $m)) {
            return ['min' => floatval($m[1]), 'max' => floatval($m[2]), 'text' => $raw];
        }

        // Handle single numeric value
        if (preg_match('/^(\d+\.?\d*)$/', $raw, $m)) {
            return ['min' => null, 'max' => null, 'text' => $raw];
        }

        // Everything else (complex text like "Smoker: <5.0", multi-line, etc.)
        // Store as text only, don't extract numeric ranges
        return ['min' => null, 'max' => null, 'text' => $raw];
    }
}
