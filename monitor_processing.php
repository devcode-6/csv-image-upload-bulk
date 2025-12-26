<?php

/**
 * Image Processing Monitor
 *
 * This script provides real-time monitoring of image processing status,
 * queue jobs, and system statistics.
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Image;

function clearScreen() {
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        system('cls');
    } else {
        system('clear');
    }
}

function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

function displayStatus() {
    clearScreen();

    echo "🖼️  IMAGE PROCESSING MONITOR\n";
    echo "============================\n";
    echo "Updated: " . date('Y-m-d H:i:s') . "\n\n";

    // Queue Status
    echo "📋 QUEUE STATUS\n";
    echo "---------------\n";
    try {
        $pendingJobs = DB::table('jobs')->count();
        $failedJobs = DB::table('failed_jobs')->count();

        echo "Pending Jobs: {$pendingJobs}\n";
        echo "Failed Jobs: {$failedJobs}\n";

        if ($pendingJobs > 0) {
            echo "\nPending Jobs:\n";
            $jobs = DB::table('jobs')->select('id', 'queue', 'payload', 'created_at')->get();
            foreach ($jobs as $job) {
                $payload = json_decode($job->payload, true);
                $jobClass = $payload['displayName'] ?? 'Unknown';
                echo "  • Job #{$job->id}: {$jobClass} (Queue: {$job->queue})\n";
            }
        }
    } catch (Exception $e) {
        echo "Error checking queue: " . $e->getMessage() . "\n";
    }

    echo "\n";

    // Image Processing Status
    echo "🖼️  IMAGE PROCESSING STATUS\n";
    echo "---------------------------\n";
    try {
        $images = Image::orderBy('created_at', 'desc')->take(10)->get();

        $statusCounts = [
            'pending' => 0,
            'processing' => 0,
            'completed' => 0,
            'failed' => 0
        ];

        foreach ($images as $image) {
            $statusCounts[$image->status] = ($statusCounts[$image->status] ?? 0) + 1;
        }

        echo "Status Summary:\n";
        echo "  • Pending: {$statusCounts['pending']}\n";
        echo "  • Processing: {$statusCounts['processing']}\n";
        echo "  • Completed: {$statusCounts['completed']}\n";
        echo "  • Failed: {$statusCounts['failed']}\n\n";

        echo "Recent Images:\n";
        foreach ($images as $image) {
            $statusIcon = match($image->status) {
                'pending' => '⏳',
                'processing' => '🔄',
                'completed' => '✅',
                'failed' => '❌',
                default => '❓'
            };

            $progress = $image->progress ? " ({$image->progress}%)" : '';
            $error = $image->error_message ? " - Error: {$image->error_message}" : '';

            echo "  {$statusIcon} #{$image->id}: {$image->status}{$progress} - {$image->created_at->format('H:i:s')}{$error}\n";
        }

    } catch (Exception $e) {
        echo "Error checking images: " . $e->getMessage() . "\n";
    }

    echo "\n";

    // System Statistics
    echo "📊 SYSTEM STATISTICS\n";
    echo "--------------------\n";
    try {
        $totalImages = Image::count();
        $completedImages = Image::where('status', 'completed')->count();
        $failedImages = Image::where('status', 'failed')->count();
        $processingImages = Image::where('status', 'processing')->count();

        $successRate = $totalImages > 0 ? round(($completedImages / $totalImages) * 100, 1) : 0;

        echo "Total Images: {$totalImages}\n";
        echo "Success Rate: {$successRate}%\n";
        echo "Currently Processing: {$processingImages}\n";

        // Storage usage
        $storageUsed = 0;
        $completedImagesWithPaths = Image::where('status', 'completed')
            ->whereNotNull('original_path')
            ->get();

        foreach ($completedImagesWithPaths as $image) {
            $originalPath = storage_path('app/' . $image->original_path);
            if (file_exists($originalPath)) {
                $storageUsed += filesize($originalPath);
            }
        }

        echo "Storage Used: " . formatFileSize($storageUsed) . "\n";

    } catch (Exception $e) {
        echo "Error getting statistics: " . $e->getMessage() . "\n";
    }

    echo "\n";
    echo "Commands:\n";
    echo "  • Process pending jobs: php start_queue_worker.php\n";
    echo "  • Start queue worker: php artisan queue:work\n";
    echo "  • Check single image: php check_image_status.php\n";
    echo "  • Press Ctrl+C to exit\n";
}

// Main monitoring loop
echo "Starting Image Processing Monitor...\n";
echo "Press Ctrl+C to stop.\n\n";

while (true) {
    displayStatus();
    sleep(3); // Update every 3 seconds
}
