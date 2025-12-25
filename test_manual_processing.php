<?php

// Simple test to manually process a CSV import job
// Run this with: php test_manual_processing.php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;
use App\Services\CsvImportService;

echo "Manual CSV Import Processing Test\n";
echo "================================\n\n";

// Find the most recent pending import job
$importJob = ImportJob::where('status', 'pending')
    ->orderBy('created_at', 'desc')
    ->first();

if (!$importJob) {
    echo "No pending import jobs found.\n";
    echo "Upload a CSV file first, then run this script.\n";
    exit;
}

echo "Found import job:\n";
echo "- ID: {$importJob->id}\n";
echo "- File: {$importJob->file_name}\n";
echo "- Status: {$importJob->status}\n";
echo "- Created: {$importJob->created_at}\n\n";

echo "Processing manually...\n";

try {
    $service = new CsvImportService();
    $service->process($importJob);

    // Refresh the model to get updated data
    $importJob->refresh();

    echo "\nProcessing completed!\n";
    echo "- Final Status: {$importJob->status}\n";
    echo "- Total Rows: {$importJob->total_rows}\n";
    echo "- Processed: {$importJob->processed_rows}\n";
    echo "- Failed: {$importJob->failed_rows}\n";
    echo "- Progress: {$importJob->getProgressPercentage()}%\n";

} catch (Exception $e) {
    echo "\nError occurred: " . $e->getMessage() . "\n";
    echo "Check the logs for more details.\n";
}
