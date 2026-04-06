<?php
$lines = file('CSV/test1.csv');
$empty = 0;
foreach(array_slice($lines, 1) as $l) {
    if(trim($l)==='') continue;
    $row = str_getcsv($l);
    if(count($row)>1 && empty($row[1])) {
        $empty++;
    }
}
echo 'Empty TestIDs: ' . $empty . PHP_EOL;
