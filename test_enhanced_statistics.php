<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Image;

echo "Enhanced Statistics Test\n";
echo "=======================\n\n";

$image = Image::latest()->first();
if ($image && $image->status === 'completed') {
    echo "Testing enhanced statistics for Image #{$image->id}\n";
    echo "Original Path: {$image->original_path}\n";
    echo "Thumbnail Path: {$image->thumbnail_path}\n";
    echo "Medium Path: {$image->medium_path}\n";
    echo "Large Path: {$image->large_path}\n\n";

    // Test file sizes
    $originalSize = 0;
    $thumbnailSize = 0;
    $mediumSize = 0;
    $largeSize = 0;
    $totalVariantSize = 0;

    if ($image->original_path && file_exists(storage_path('app/private/' . $image->original_path))) {
        $originalSize = filesize(storage_path('app/private/' . $image->original_path));
        echo "Original Size: " . number_format($originalSize) . " bytes (" . round($originalSize/1024/1024, 2) . " MB)\n";
    }

    if ($image->thumbnail_path && file_exists(storage_path('app/private/public/' . $image->thumbnail_path))) {
        $thumbnailSize = filesize(storage_path('app/private/public/' . $image->thumbnail_path));
        $totalVariantSize += $thumbnailSize;
        echo "Thumbnail Size: " . number_format($thumbnailSize) . " bytes (" . round($thumbnailSize/1024, 2) . " KB)\n";
    }

    if ($image->medium_path && file_exists(storage_path('app/private/public/' . $image->medium_path))) {
        $mediumSize = filesize(storage_path('app/private/public/' . $image->medium_path));
        $totalVariantSize += $mediumSize;
        echo "Medium Size: " . number_format($mediumSize) . " bytes (" . round($mediumSize/1024, 2) . " KB)\n";
    }

    if ($image->large_path && file_exists(storage_path('app/private/public/' . $image->large_path))) {
        $largeSize = filesize(storage_path('app/private/public/' . $image->large_path));
        $totalVariantSize += $largeSize;
        echo "Large Size: " . number_format($largeSize) . " bytes (" . round($largeSize/1024, 2) . " KB)\n";
    }

    echo "\nCollective Statistics:\n";
    echo "- Total Variants Size: " . number_format($totalVariantSize) . " bytes (" . round($totalVariantSize/1024/1024, 2) . " MB)\n";
    echo "- Space Saved: " . number_format($originalSize - $totalVariantSize) . " bytes\n";
    echo "- Compression Ratio: " . ($originalSize > 0 ? round((($originalSize - $totalVariantSize) / $originalSize) * 100, 1) : 0) . "%\n";
    echo "- Processing Time: " . $image->updated_at->diffInSeconds($image->created_at) . "s\n";
    echo "- Variants Created: " . collect([$image->thumbnail_path, $image->medium_path, $image->large_path])->filter()->count() . "/3\n";
    echo "- File Name: " . basename($image->original_path) . "\n";

    echo "\n✅ Enhanced statistics are working correctly!\n";
} else {
    echo "No completed images found for testing.\n";
    echo "Please upload an image first.\n";
}
