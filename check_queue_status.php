<?php

// Check Laravel queue status and jobs
// Run this with: php check_queue_status.php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\ImportJob;

echo "Laravel Queue Status Check\n";
echo "=========================\n\n";

// Check if jobs table exists and has pending jobs
try {
    $pendingJobs = DB::table('jobs')->count();
    echo "Pending jobs in queue: {$pendingJobs}\n";

    if ($pendingJobs > 0) {
        echo "\nQueue jobs:\n";
        $jobs = DB::table('jobs')->select('id', 'queue', 'payload', 'created_at')->get();
        foreach ($jobs as $job) {
            $payload = json_decode($job->payload, true);
            $jobClass = $payload['displayName'] ?? 'Unknown';
            echo "- Job ID: {$job->id}, Class: {$jobClass}, Queue: {$job->queue}, Created: {$job->created_at}\n";
        }
    }

} catch (Exception $e) {
    echo "Error checking jobs table: " . $e->getMessage() . "\n";
    echo "The jobs table might not exist. Run: php artisan queue:table && php artisan migrate\n";
}

echo "\n";

// Check import jobs status
try {
    $importJobs = ImportJob::orderBy('created_at', 'desc')->take(5)->get();
    echo "Recent Import Jobs:\n";
    foreach ($importJobs as $job) {
        echo "- ID: {$job->id}, Status: {$job->status}, File: {$job->file_name}, Created: {$job->created_at}\n";
    }
} catch (Exception $e) {
    echo "Error checking import jobs: " . $e->getMessage() . "\n";
}

echo "\n";
echo "Queue Configuration:\n";
echo "- Default Queue Driver: " . config('queue.default') . "\n";
echo "- Queue Connection: " . config('queue.connections.' . config('queue.default') . '.driver') . "\n";

echo "\nTo process jobs manually:\n";
echo "1. Run: php artisan queue:work\n";
echo "2. Or run: php test_manual_processing.php\n";
echo "3. Or run: php artisan queue:work --once\n";
