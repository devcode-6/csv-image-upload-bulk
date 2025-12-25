<?php

// Diagnose file path issues on Windows
// Run this with: php diagnose_file_path.php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;

echo "File Path Diagnosis\n";
echo "==================\n\n";

// Get the most recent import job
$importJob = ImportJob::orderBy('created_at', 'desc')->first();

if (!$importJob) {
    echo "No import jobs found. Upload a CSV file first.\n";
    exit;
}

echo "Most recent import job:\n";
echo "- ID: {$importJob->id}\n";
echo "- File name: {$importJob->file_name}\n";
echo "- Stored path: {$importJob->file_path}\n";
echo "- Status: {$importJob->status}\n\n";

// Test different path combinations
$paths = [
    'Original' => storage_path('app/' . $importJob->file_path),
    'Normalized' => storage_path('app' . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $importJob->file_path)),
    'Windows style' => storage_path('app\\' . str_replace('/', '\\', $importJob->file_path)),
    'Unix style' => storage_path('app/' . str_replace('\\', '/', $importJob->file_path)),
];

echo "Testing different path formats:\n";
foreach ($paths as $label => $path) {
    $exists = file_exists($path);
    $readable = $exists ? is_readable($path) : false;
    $size = $exists ? filesize($path) : 0;

    echo "- {$label}:\n";
    echo "  Path: {$path}\n";
    echo "  Exists: " . ($exists ? 'Yes' : 'No') . "\n";
    echo "  Readable: " . ($readable ? 'Yes' : 'No') . "\n";
    echo "  Size: {$size} bytes\n\n";
}

// Check imports directory
$importsDir = storage_path('app' . DIRECTORY_SEPARATOR . 'imports');
echo "Imports directory: {$importsDir}\n";
echo "Directory exists: " . (is_dir($importsDir) ? 'Yes' : 'No') . "\n";

if (is_dir($importsDir)) {
    echo "Directory contents:\n";
    $files = scandir($importsDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $fullPath = $importsDir . DIRECTORY_SEPARATOR . $file;
            $size = is_file($fullPath) ? filesize($fullPath) : 0;
            echo "  - {$file} ({$size} bytes)\n";
        }
    }
} else {
    echo "Creating imports directory...\n";
    if (mkdir($importsDir, 0755, true)) {
        echo "✓ Directory created successfully\n";
    } else {
        echo "✗ Failed to create directory\n";
    }
}

echo "\nSystem info:\n";
echo "- OS: " . PHP_OS . "\n";
echo "- Directory separator: '" . DIRECTORY_SEPARATOR . "'\n";
echo "- Storage path: " . storage_path() . "\n";
echo "- App path: " . storage_path('app') . "\n";

echo "\nDiagnosis complete!\n";
