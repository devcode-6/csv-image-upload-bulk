<?php

require_once 'vendor/autoload.php';

use App\Models\ImportJob;
use App\Services\CsvImportService;

// Create a test import job
$importJob = new ImportJob([
    'user_id' => 1,
    'file_name' => 'test-import.csv',
    'file_path' => 'test-import.csv',
    'status' => 'pending',
    'total_rows' => 0,
    'processed_rows' => 0,
    'failed_rows' => 0,
]);

echo "Testing CSV Import Progress Tracking\n";
echo "===================================\n\n";

// Test the service
$service = new CsvImportService();

echo "1. Testing row counting...\n";
$reflection = new ReflectionClass($service);
$method = $reflection->getMethod('countCsvRows');
$method->setAccessible(true);

$rowCount = $method->invoke($service, 'test-import.csv');
echo "   Found {$rowCount} rows in CSV\n\n";

echo "2. Testing progress calculation...\n";
$importJob->total_rows = 5;
$importJob->processed_rows = 2;
echo "   Progress: {$importJob->getProgressPercentage()}%\n\n";

echo "3. Testing status helpers...\n";
$importJob->markProcessing();
echo "   Status: {$importJob->status}\n";
$importJob->incrementProcessed(3);
echo "   Processed rows: {$importJob->processed_rows}\n";
echo "   Final progress: {$importJob->getProgressPercentage()}%\n";

echo "\nTest completed successfully!\n";
