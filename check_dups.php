<?php
$lines = file('CSV/test1.csv');
$ids = [];
$dups = [];
foreach(array_slice($lines, 1) as $l) {
    if(trim($l) === '') continue;
    $row = str_getcsv($l);
    if(count($row)>1) {
        $tid = $row[1];
        if(empty($tid)) continue;
        if(isset($ids[$tid])) {
            $dups[] = $tid;
        } else {
            $ids[$tid] = true;
        }
    }
}
print_r(array_unique($dups));
