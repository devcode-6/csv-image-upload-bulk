<?php

// Test file access for the uploaded CSV
// Run this with: php test_file_access.php

echo "File Access Test\n";
echo "===============\n\n";

// The file path from your error message
$fileName = 'QGolwhxAWPdB70ItIGNyk5AhvvgkBQNLXpWaz7Lw.csv';
$basePath = 'D:\\xampp8\\htdocs\\csv-image-upload\\storage\\app';

$testPaths = [
    $basePath . '\\imports\\' . $fileName,
    $basePath . '/imports/' . $fileName,
    $basePath . DIRECTORY_SEPARATOR . 'imports' . DIRECTORY_SEPARATOR . $fileName,
];

echo "Testing file access for: {$fileName}\n\n";

foreach ($testPaths as $i => $path) {
    echo "Test " . ($i + 1) . ": {$path}\n";

    if (file_exists($path)) {
        echo "  ✓ File exists\n";
        echo "  Size: " . filesize($path) . " bytes\n";
        echo "  Readable: " . (is_readable($path) ? 'Yes' : 'No') . "\n";

        // Try to read first few lines
        if (is_readable($path)) {
            $handle = fopen($path, 'r');
            if ($handle) {
                echo "  First line: " . trim(fgets($handle)) . "\n";
                echo "  Second line: " . trim(fgets($handle)) . "\n";
                fclose($handle);
            }
        }
    } else {
        echo "  ✗ File not found\n";
    }
    echo "\n";
}

// Check if imports directory exists
$importsDir = $basePath . DIRECTORY_SEPARATOR . 'imports';
echo "Imports directory: {$importsDir}\n";

if (is_dir($importsDir)) {
    echo "✓ Directory exists\n";
    echo "Contents:\n";

    $files = scandir($importsDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $fullPath = $importsDir . DIRECTORY_SEPARATOR . $file;
            $size = is_file($fullPath) ? filesize($fullPath) : 'directory';
            echo "  - {$file} ({$size})\n";
        }
    }
} else {
    echo "✗ Directory does not exist\n";
    echo "Attempting to create...\n";

    if (mkdir($importsDir, 0755, true)) {
        echo "✓ Directory created\n";
    } else {
        echo "✗ Failed to create directory\n";
    }
}

echo "\nTest completed!\n";
