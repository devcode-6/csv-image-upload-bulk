<?php

// Process CSV import directly without queue
// Run this with: php process_csv_now.php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;
use App\Services\CsvImportService;

echo "Direct CSV Processing\n";
echo "====================\n\n";

// Check recent jobs
echo "Recent import jobs:\n";
$jobs = ImportJob::orderBy('created_at', 'desc')->take(5)->get();
foreach($jobs as $job) {
    echo "- ID: {$job->id}, Status: {$job->status}, File: {$job->file_name}\n";
}
echo "\n";

// Find a job to process (pending or failed)
$jobToProcess = ImportJob::whereIn('status', ['pending', 'failed'])
    ->orderBy('created_at', 'desc')
    ->first();

if (!$jobToProcess) {
    echo "No jobs to process. Creating a test job...\n";

    // Check if test CSV exists
    $testCsvPath = storage_path('app/imports/1766659961_leads-50.csv');
    if (file_exists($testCsvPath)) {
        $jobToProcess = ImportJob::create([
            'user_id' => 1,
            'file_name' => 'leads-50.csv',
            'file_path' => 'imports/1766659961_leads-50.csv',
            'status' => 'pending',
        ]);
        echo "✓ Created test job with ID: {$jobToProcess->id}\n";
    } else {
        echo "✗ Test CSV file not found: {$testCsvPath}\n";
        exit(1);
    }
}

echo "Processing job ID: {$jobToProcess->id}\n";
echo "File: {$jobToProcess->file_name}\n";
echo "Path: {$jobToProcess->file_path}\n\n";

// Reset job status
$jobToProcess->update([
    'status' => 'pending',
    'total_rows' => 0,
    'processed_rows' => 0,
    'failed_rows' => 0,
    'error_message' => null
]);

echo "Starting processing...\n";

try {
    $service = new CsvImportService();

    // Process with progress updates
    echo "Processing CSV rows:\n";
    $service->process($jobToProcess);

    // Refresh to get final status
    $jobToProcess->refresh();

    echo "\n✓ Processing completed!\n";
    echo "Final status:\n";
    echo "- Status: {$jobToProcess->status}\n";
    echo "- Total rows: {$jobToProcess->total_rows}\n";
    echo "- Processed: {$jobToProcess->processed_rows}\n";
    echo "- Failed: {$jobToProcess->failed_rows}\n";
    echo "- Progress: {$jobToProcess->getProgressPercentage()}%\n";

    if ($jobToProcess->error_message) {
        echo "- Error: {$jobToProcess->error_message}\n";
    }

} catch (Exception $e) {
    echo "\n✗ Processing failed: " . $e->getMessage() . "\n";
    echo "Check the Laravel logs for more details.\n";
}

echo "\nDone! You can now refresh the progress bar to see the completed status.\n";
