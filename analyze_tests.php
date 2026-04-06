<?php
$lines = file('CSV/TestParticulars.csv');
$categorical_tests = [];
foreach ($lines as $line) {
    $data = str_getcsv($line);
    if (count($data) > 6) {
        $test_id = $data[1];
        $component = $data[2];
        $default_result = $data[6];
        $male_range = $data[9] ?? null;
        $female_range = $data[10] ?? null;
        
        $val = strtolower(trim($default_result));
        if ($val !== '' && !is_numeric($val) && !preg_match('/^[0-9.-]+$/', $val)) {
            $categorical_tests[] = ['test_id' => $test_id, 'component' => $component, 'value' => $default_result];
        }
    }
}

$grouped = [];
foreach($categorical_tests as $item) {
    $grouped[$item['component']][] = $item['value'];
}

foreach($grouped as $comp => $vals) {
    if (count($vals) > 0) {
        $c = array_count_values($vals);
        arsort($c);
        echo str_pad($comp, 30) . " | ";
        $summaries = [];
        foreach(array_slice($c, 0, 5) as $k => $v) {
            $summaries[] = "$k ($v)";
        }
        echo implode(", ", $summaries) . "\n";
    }
}
