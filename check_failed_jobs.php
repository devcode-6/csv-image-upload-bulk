<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;

echo "Failed Jobs Analysis\n";
echo "===================\n\n";

$failedJobs = ImportJob::where('status', 'failed')
    ->orderBy('created_at', 'desc')
    ->take(5)
    ->get();

foreach ($failedJobs as $job) {
    echo "Job ID: {$job->id}\n";
    echo "File: {$job->file_name}\n";
    echo "Created: {$job->created_at}\n";
    echo "Error: " . ($job->error_message ?: 'No error message') . "\n";
    echo "File path: {$job->file_path}\n";

    // Check if file exists
    $fullPath = storage_path('app/' . $job->file_path);
    echo "File exists: " . (file_exists($fullPath) ? 'Yes' : 'No') . "\n";

    if (!file_exists($fullPath)) {
        // Check private location
        $privatePath = storage_path('app/private/' . $job->file_path);
        echo "Private path exists: " . (file_exists($privatePath) ? 'Yes' : 'No') . "\n";
    }

    echo "---\n";
}

// Check current queue jobs
echo "\nQueue Status:\n";
try {
    $queueJobs = DB::table('jobs')->count();
    echo "Pending queue jobs: {$queueJobs}\n";

    if ($queueJobs > 0) {
        echo "Queue jobs:\n";
        $jobs = DB::table('jobs')->select('id', 'queue', 'created_at')->take(5)->get();
        foreach ($jobs as $job) {
            echo "- Job {$job->id} in queue '{$job->queue}' created at {$job->created_at}\n";
        }
    }
} catch (Exception $e) {
    echo "Error checking queue: " . $e->getMessage() . "\n";
}

echo "\nRecommendations:\n";
echo "1. Clear failed queue jobs: php artisan queue:clear\n";
echo "2. Restart queue worker: php artisan queue:restart\n";
echo "3. Process manually: php simple_csv_test.php\n";
