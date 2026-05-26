<?php
// Simulate the bin-packing with the new dynamic height values to verify
// two graphical tests in different departments fit on one page in browser print mode.

$HT = [
    'dept_title'=>12, 'border_box'=>9, 'sample_type'=>4, 'table_header'=>14,
    'section_hdr'=>7, 'result_row'=>5, 'separator'=>3, 'graphical'=>53,
    'graphical_sep'=>10, 'glucose_bar'=>80, 'safety'=>5,
];

function simulate($modeName, $pageHeight, $HT) {
    echo "=== Pagination Simulation for {$modeName} (Height: {$pageHeight}mm) ===\n";
    echo "Graphical test height: {$HT['graphical']}mm\n";
    echo "Safety margin: {$HT['safety']}mm\n\n";

    // Scenario: Two graphical tests in DIFFERENT departments (RA Factor QN + Urea)
    echo "--- Scenario: RA Factor QN + Urea (DIFFERENT depts) ---\n";
    
    // First department block: Title + Box + Test
    $first = $HT['dept_title'] + $HT['border_box'] + $HT['graphical'];
    echo "First department (Immunology & Serology - RA Factor QN):\n";
    echo "  dept_title({$HT['dept_title']}) + border_box({$HT['border_box']}) + graphical({$HT['graphical']}) = {$first}mm\n";
    
    // Second department block: Title + Box + Test
    $second = $HT['dept_title'] + $HT['border_box'] + $HT['graphical'];
    echo "Second department (Chemical Pathology & Biochemistry - Urea):\n";
    echo "  dept_title({$HT['dept_title']}) + border_box({$HT['border_box']}) + graphical({$HT['graphical']}) = {$second}mm\n";
    
    $total = $first + $second;
    $available = $pageHeight - $HT['safety'];
    
    echo "Total height needed: {$total}mm\n";
    echo "Available space (page - safety): {$available}mm\n";
    echo "Fits on one page: " . ($total <= $available ? "YES ✅" : "NO ❌") . "\n";
    echo "Remaining space: " . ($available - $total) . "mm\n\n";
}

// 1) DomPDF Mode
simulate("DomPDF Mode", 170, $HT);

// 2) Browser Print Mode
simulate("Browser Print Mode", 195, $HT);
