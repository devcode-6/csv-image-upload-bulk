<?php

// Move the existing CSV file to the correct location and test processing
// Run this with: php fix_existing_file.php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;
use App\Services\CsvImportService;

echo "Fix Existing CSV File\n";
echo "====================\n\n";

// Find the most recent failed import
$importJob = ImportJob::where('status', 'failed')
    ->orderBy('created_at', 'desc')
    ->first();

if (!$importJob) {
    echo "No failed import jobs found.\n";
    exit;
}

echo "Found failed import job:\n";
echo "- ID: {$importJob->id}\n";
echo "- File: {$importJob->file_name}\n";
echo "- Stored path: {$importJob->file_path}\n";
echo "- Status: {$importJob->status}\n\n";

// Check if file exists in private directory
$privateFile = storage_path('app/private/' . $importJob->file_path);
$correctFile = storage_path('app/' . $importJob->file_path);

echo "Checking file locations:\n";
echo "- Private location: {$privateFile}\n";
echo "- Private exists: " . (file_exists($privateFile) ? 'Yes' : 'No') . "\n";
echo "- Correct location: {$correctFile}\n";
echo "- Correct exists: " . (file_exists($correctFile) ? 'Yes' : 'No') . "\n\n";

if (file_exists($privateFile) && !file_exists($correctFile)) {
    echo "Moving file from private to correct location...\n";

    // Ensure directory exists
    $correctDir = dirname($correctFile);
    if (!is_dir($correctDir)) {
        mkdir($correctDir, 0755, true);
        echo "Created directory: {$correctDir}\n";
    }

    // Copy file
    if (copy($privateFile, $correctFile)) {
        echo "✓ File copied successfully\n";
        echo "- From: {$privateFile}\n";
        echo "- To: {$correctFile}\n\n";

        // Reset import job status
        $importJob->update([
            'status' => 'pending',
            'total_rows' => 0,
            'processed_rows' => 0,
            'failed_rows' => 0,
            'error_message' => null
        ]);

        echo "✓ Reset import job status to pending\n\n";

        // Test processing
        echo "Testing CSV processing...\n";
        try {
            $service = new CsvImportService();
            $service->process($importJob);

            echo "✓ Processing completed successfully!\n";
            echo "- Status: {$importJob->status}\n";
            echo "- Total rows: {$importJob->total_rows}\n";
            echo "- Processed: {$importJob->processed_rows}\n";
            echo "- Failed: {$importJob->failed_rows}\n";
            echo "- Progress: {$importJob->getProgressPercentage()}%\n";

        } catch (Exception $e) {
            echo "✗ Processing failed: " . $e->getMessage() . "\n";
        }

    } else {
        echo "✗ Failed to copy file\n";
    }
} else if (file_exists($correctFile)) {
    echo "File already exists in correct location, testing processing...\n";

    // Reset and test
    $importJob->update([
        'status' => 'pending',
        'total_rows' => 0,
        'processed_rows' => 0,
        'failed_rows' => 0,
        'error_message' => null
    ]);

    try {
        $service = new CsvImportService();
        $service->process($importJob);

        echo "✓ Processing completed successfully!\n";
        echo "- Status: {$importJob->status}\n";
        echo "- Total rows: {$importJob->total_rows}\n";
        echo "- Processed: {$importJob->processed_rows}\n";
        echo "- Failed: {$importJob->failed_rows}\n";
        echo "- Progress: {$importJob->getProgressPercentage()}%\n";

    } catch (Exception $e) {
        echo "✗ Processing failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ File not found in either location\n";
}

echo "\nDone!\n";
