<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Test;

$tests = Test::has('components')->with(['components' => function($q) { $q->orderBy('sort_order'); }])->orderBy('name')->get();

$md = "Here is the comprehensive list of tests with their components, headers (Report Heading), and Male/Female reference ranges:\n\n";

foreach ($tests as $test) {
    $heading = $test->report_heading ?: '*(No Header)*';
    $md .= "**{$test->name}** | Header: {$heading}\n";
    foreach ($test->components as $c) {
        $male = ($c->male_min || $c->male_max) ? "{$c->male_min}-{$c->male_max}" : '-';
        $female = ($c->female_min || $c->female_max) ? "{$c->female_min}-{$c->female_max}" : '-';
        
        $name = trim($c->component_name);
        $name = str_replace(["\r", "\n", "*"], [" ", " ", ""], $name);
        
        $unit = $c->unit ? " ({$c->unit})" : "";
        
        $md .= "- {$name}{$unit} | M: {$male} | F: {$female}\n";
    }
    $md .= "\n";
}

file_put_contents('compact_list.txt', $md);
echo "Lines: " . count(explode("\n", $md));
