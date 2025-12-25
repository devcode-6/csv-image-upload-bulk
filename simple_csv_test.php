<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;
use Illuminate\Support\Facades\DB;

echo "Simple CSV Test\n";
echo "===============\n\n";

// Find any CSV file
$importsDir = storage_path('app/imports');
$csvFile = null;

if (is_dir($importsDir)) {
    $files = scandir($importsDir);
    foreach ($files as $file) {
        if (pathinfo($file, PATHINFO_EXTENSION) === 'csv') {
            $csvFile = $importsDir . DIRECTORY_SEPARATOR . $file;
            break;
        }
    }
}

if (!$csvFile || !file_exists($csvFile)) {
    echo "No CSV file found in imports directory\n";
    exit(1);
}

echo "Found CSV: " . basename($csvFile) . "\n";
echo "File size: " . filesize($csvFile) . " bytes\n\n";

// Read and count rows
$file = fopen($csvFile, 'r');
$header = fgetcsv($file);
echo "Header: " . implode(', ', $header) . "\n";

$totalRows = 0;
while (fgetcsv($file) !== false) {
    $totalRows++;
}
fclose($file);

echo "Total data rows: {$totalRows}\n\n";

// Update job 24 with correct info
$job = ImportJob::find(24);
if ($job) {
    $job->update([
        'status' => 'processing',
        'total_rows' => $totalRows,
        'processed_rows' => 0,
        'failed_rows' => 0,
        'error_message' => null
    ]);

    echo "Updated job 24 with total_rows = {$totalRows}\n";
    echo "Job status: {$job->status}\n\n";

    // Process rows one by one with progress updates
    $file = fopen($csvFile, 'r');
    fgetcsv($file); // skip header

    $processed = 0;
    while (($row = fgetcsv($file)) !== false && $processed < 5) {
        try {
            if (count($row) >= 2 && !empty($row[0]) && !empty($row[1])) {
                DB::table('users')->insert([
                    'name' => $row[0],
                    'email' => 'import_' . time() . '_' . $processed . '@example.com',
                    'password' => bcrypt('password'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $job->increment('processed_rows');
                $processed++;

                echo "Processed row {$processed}: {$row[0]}, {$row[1]}\n";

                // Small delay to simulate real processing
                usleep(500000); // 0.5 second
            }
        } catch (Exception $e) {
            echo "Error processing row: " . $e->getMessage() . "\n";
            $job->increment('failed_rows');
        }
    }

    fclose($file);

    // Mark as completed
    $job->update(['status' => 'completed']);

    echo "\nProcessing completed!\n";
    echo "Final status: {$job->status}\n";
    echo "Processed: {$job->processed_rows}\n";
    echo "Failed: {$job->failed_rows}\n";
    echo "Progress: {$job->getProgressPercentage()}%\n";

} else {
    echo "Job 24 not found\n";
}

echo "\nDone! Refresh the progress bar to see updates.\n";
