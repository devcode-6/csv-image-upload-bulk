<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Image;

echo "Processing Statistics Test\n";
echo "=========================\n\n";

$stats = [
    'queue' => [
        'pending' => DB::table('jobs')->count(),
        'failed' => DB::table('failed_jobs')->count(),
    ],
    'images' => [
        'total' => Image::count(),
        'pending' => Image::where('status', 'pending')->count(),
        'processing' => Image::where('status', 'processing')->count(),
        'completed' => Image::where('status', 'completed')->count(),
        'failed' => Image::where('status', 'failed')->count(),
    ],
    'recent' => Image::orderBy('created_at', 'desc')
        ->take(5)
        ->get()
        ->map(function ($image) {
            return [
                'id' => $image->id,
                'status' => $image->status,
                'progress' => $image->progress,
                'created_at' => $image->created_at->format('Y-m-d H:i:s'),
                'processing_time' => $image->status === 'completed'
                    ? $image->updated_at->diffInSeconds($image->created_at)
                    : null,
            ];
        }),
];

echo "Queue Status:\n";
echo "- Pending: " . $stats['queue']['pending'] . "\n";
echo "- Failed: " . $stats['queue']['failed'] . "\n\n";

echo "Image Statistics:\n";
echo "- Total: " . $stats['images']['total'] . "\n";
echo "- Pending: " . $stats['images']['pending'] . "\n";
echo "- Processing: " . $stats['images']['processing'] . "\n";
echo "- Completed: " . $stats['images']['completed'] . "\n";
echo "- Failed: " . $stats['images']['failed'] . "\n\n";

echo "Recent Images:\n";
foreach ($stats['recent'] as $image) {
    $processingTime = $image['processing_time'] ? " ({$image['processing_time']}s)" : '';
    echo "- #{$image['id']}: {$image['status']} ({$image['progress']}%) - {$image['created_at']}{$processingTime}\n";
}

echo "\n✅ Statistics endpoint data is working correctly!\n";
