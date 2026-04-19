<?php

$dir = new RecursiveDirectoryIterator('c:/Laboratory-Management-System-main/Laboratory-Management-System-main/Laboratory-Management-System/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/\.blade\.php$/', RegexIterator::GET_MATCH);

foreach ($ite as $fileInfo) {
    if ($fileInfo->isDir()) continue;
    $filePath = $fileInfo->getPathname();
    if (pathinfo($filePath, PATHINFO_EXTENSION) !== 'php') continue;
    if (strpos($filePath, '.blade.php') === false) continue;
    
    $content = file_get_contents($filePath);
    
    // Simple check: if <form exists, @csrf should exist (unless GET or special)
    if (strpos($content, '<form') !== false) {
        $hasMethodGet = stripos($content, 'method="GET"') !== false;
        $hasCsrf = strpos($content, '@csrf') !== false || strpos($content, 'csrf_field()') !== false;
        
        if (!$hasMethodGet && !$hasCsrf) {
            echo "Missing @csrf in: $filePath\n";
        }
    }
}
