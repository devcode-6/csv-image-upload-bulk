<?php

/**
 * Queue Worker Starter Script
 *
 * This script ensures the Laravel queue worker is running.
 * Run this script to start processing queued jobs automatically.
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Laravel Queue Worker Starter\n";
echo "===========================\n\n";

// Check current queue status
try {
    $pendingJobs = DB::table('jobs')->count();
    echo "Pending jobs in queue: {$pendingJobs}\n";

    if ($pendingJobs > 0) {
        echo "Processing jobs...\n\n";

        // Process all pending jobs
        $processed = 0;
        while (DB::table('jobs')->count() > 0 && $processed < 50) { // Safety limit
            echo "Processing job " . ($processed + 1) . "...\n";

            // Run one job
            $exitCode = 0;
            $output = [];
            exec('php artisan queue:work --once --timeout=60 2>&1', $output, $exitCode);

            if ($exitCode === 0) {
                echo "✓ Job processed successfully\n";
                $processed++;
            } else {
                echo "✗ Job failed: " . implode("\n", $output) . "\n";
                break;
            }

            // Small delay to prevent overwhelming the system
            usleep(100000); // 0.1 second
        }

        echo "\nProcessed {$processed} jobs.\n";

        $remainingJobs = DB::table('jobs')->count();
        if ($remainingJobs > 0) {
            echo "Warning: {$remainingJobs} jobs still pending.\n";
        } else {
            echo "✓ All jobs processed successfully!\n";
        }
    } else {
        echo "No pending jobs to process.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nQueue Worker Commands:\n";
echo "- Start continuous worker: php artisan queue:work\n";
echo "- Process one job: php artisan queue:work --once\n";
echo "- Run this script again: php start_queue_worker.php\n";
