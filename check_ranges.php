<?php
$lines = file('CSV/TestParticulars.csv');
$tests = []; // testNo => [males vs females]
foreach(array_slice($lines, 1) as $l) {
    if(trim($l) === '') continue;
    $r = str_getcsv($l);
    if(count($r) > 10) {
        $testNo = trim($r[1]);
        $name = trim($r[2]);
        $m = trim($r[9]);
        $f = trim($r[10]);
        if($m && $f && $m !== $f) {
            $tests[] = "TestNo $testNo: $name | M: $m | F: $f";
        }
    }
}
file_put_contents('diff_ranges.txt', implode("\n", $tests));
