<?php

// Debug CSV processing step by step
// Run this with: php debug_csv_step_by_step.php

require_once 'vendor/autoload.php';
$app = require_once 'bop';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;
use Illuminate\Support\Facades\DB;

echo "CSV Processing Debug\n";
echo "===================\n\n";

// Find the CSV file
$csvFile = storage_path('app/imports/1766674432_leads-50.csv');
echo "Looking for CSV file: {$csvFile}\n";
echo "File exists: " . (file_exists($csvFile) ? 'Yes' : 'No') . "\n";

if (!file_exists($csvFile)) {
    // Try to find any CSV file in imports
    $importsDir = storage_path('app/imports');
    if (is_dir($importsDir)) {
        $files = scandir($importsDir);
        echo "\nFiles in imports directory:\n";
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                echo "- {$file}\n";
                if (pathinfo($file, PATHINFO_EXTENSION) === 'csv') {
                    $csvFile = $importsDir . DIRECTORY_SEPARATOR . $file;
                    echo "  Using this CSV file: {$csvFile}\n";
                    break;
                }
            }
        }
    }
}

if (!file_exists($csvFile)) {
    echo "No CSV file found to process.\n";
    exit(1);
}

echo "\nFile size: " . filesize($csvFile) . " bytes\n";
echo "File readable: " . (is_readable($csvFile) ? 'Yes' : 'No') . "\n\n";

// Try to read the CSV
echo "Reading CSV content:\n";
$file = fopen($csvFile, 'r');
if (!$file) {
    echo "✗ Cannot open CSV file\n";
    exit(1);
}

echo "✓ CSV file opened successfully\n";

// Read header
$header = fgetcsv($file);
echo "Header: " . implode(', ', $header) . "\n";

// Count rows
$rowCount = 0;
$sampleRows = [];
while (($row = fgetcsv($file)) !== false && $rowCount < 5) {
    $sampleRows[] = $row;
    $rowCount++;
}

// Count total rows
rewind($file);
fgetcsv($file); // skip header
$totalRows = 0;
while (fgetcsv($file) !== false) {
    $totalRows++;
}

fclose($file);

echo "Total rows (excluding header): {$totalRows}\n";
echo "Sample rows:\n";
foreach ($sampleRows as $i => $row) {
    echo "  Row " . ($i + 1) . ": " . implode(', ', $row) . "\n";
}

// Test database connection
echo "\nTesting database connection...\n";
try {
    $users = DB::table('users')->count();
    echo "✓ Database connected. Current users count: {$users}\n";
} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}

// Create or update import job
echo "\nCreating/updating import job...\n";
$importJob = ImportJob::updateOrCreate(
    ['id' => 24],
    [
        'user_id' => 1,
        'file_name' => basename($csvFile),
        'file_path' => 'imports/' . basename($csvFile),
        'status' => 'pending',
        'total_rows' => $totalRows,
        'processed_rows' => 0,
        'failed_rows' => 0,
        'error_message' => null
    ]
);

echo "✓ Import job ready (ID: {$importJob->id})\n";

// Test processing one row
echo "\nTesting single row processing...\n";
$file = fopen($csvFile, 'r');
fgetcsv($file); // skip header
$testRow = fgetcsv($file);
fclose($file);

if ($testRow && count($testRow) >= 2) {
    echo "Test row: " . implode(', ', $testRow) . "\n";

    try {
        // Test insert
        DB::table('users')->insert([
            'name' => $testRow[0],
            'email' => 'test_' . time() . '@example.com', // Make email unique
            'password' => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        echo "✓ Test row inserted successfully\n";

        // Update job
        $importJob->increment('processed_rows');
        echo "✓ Job progress updated\n";

    } catch (Exception $e) {
        echo "✗ Insert failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ No valid test row found\n";
}

echo "\nDebug completed. Import job is ready for processing.\n";
echo "Current job status:\n";
echo "- ID: {$importJob->id}\n";
echo "- Status: {$importJob->status}\n";
echo "- Total rows: {$importJob->total_rows}\n";
echo "- Processed: {$importJob->processed_rows}\n";
echo "- Progress: {$importJob->getProgressPercentage()}%\n";
otstrap/ap
