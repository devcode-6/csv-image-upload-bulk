<?php

// Test CSV processing directly without queue
// Run this with: php test_csv_processing_direct.php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;
use App\Services\CsvImportService;

echo "Direct CSV Processing Test\n";
echo "=========================\n\n";

// Create test CSV file
$testCsvPath = storage_path('app/imports/test-direct.csv');
$testCsvContent = "name,email\nJohn Doe,john@example.com\nJane Smith,jane@example.com\nBob Johnson,bob@example.com";

// Ensure directory exists
$importsDir = storage_path('app/imports');
if (!is_dir($importsDir)) {
    mkdir($importsDir, 0755, true);
    echo "Created imports directory\n";
}

// Write test CSV
if (file_put_contents($testCsvPath, $testCsvContent)) {
    echo "✓ Created test CSV file: {$testCsvPath}\n";
} else {
    echo "✗ Failed to create test CSV file\n";
    exit(1);
}

// Create import job
$importJob = new ImportJob([
    'user_id' => 1,
    'file_name' => 'test-direct.csv',
    'file_path' => 'imports/test-direct.csv',
    'status' => 'pending',
    'total_rows' => 0,
    'processed_rows' => 0,
    'failed_rows' => 0,
]);

// Save to database (if you have the table)
try {
    $importJob->save();
    echo "✓ Created import job with ID: {$importJob->id}\n";
} catch (Exception $e) {
    echo "⚠ Could not save to database (table may not exist): {$e->getMessage()}\n";
    echo "Continuing with in-memory job...\n";
}

echo "\nStarting CSV processing...\n";
echo "File path: {$importJob->file_path}\n";
echo "Full path: " . storage_path('app/' . $importJob->file_path) . "\n";
echo "File exists: " . (file_exists(storage_path('app/' . $importJob->file_path)) ? 'Yes' : 'No') . "\n\n";

try {
    $service = new CsvImportService();

    // Process the CSV
    $service->process($importJob);

    echo "\n✓ Processing completed successfully!\n";
    echo "Final status: {$importJob->status}\n";
    echo "Total rows: {$importJob->total_rows}\n";
    echo "Processed: {$importJob->processed_rows}\n";
    echo "Failed: {$importJob->failed_rows}\n";
    echo "Progress: {$importJob->getProgressPercentage()}%\n";

} catch (Exception $e) {
    echo "\n✗ Processing failed: " . $e->getMessage() . "\n";
    echo "Check the Laravel logs for more details.\n";
}

// Clean up
if (file_exists($testCsvPath)) {
    unlink($testCsvPath);
    echo "\nCleaned up test file.\n";
}

echo "\nTest completed!\n";
