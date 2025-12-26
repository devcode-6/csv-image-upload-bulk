<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Image;

echo "File Path Investigation\n";
echo "======================\n\n";

$image = Image::latest()->first();
if ($image) {
    echo "Image #{$image->id} paths:\n";
    echo "- Original: {$image->original_path}\n";
    echo "- Thumbnail: {$image->thumbnail_path}\n";
    echo "- Medium: {$image->medium_path}\n";
    echo "- Large: {$image->large_path}\n\n";

    // Check different possible locations
    $possiblePaths = [
        'storage/app/' . $image->thumbnail_path,
        'storage/app/public/' . $image->thumbnail_path,
        'storage/app/public/images/' . basename($image->thumbnail_path),
        'public/storage/' . $image->thumbnail_path,
    ];

    echo "Checking possible file locations:\n";
    foreach ($possiblePaths as $path) {
        $exists = file_exists($path) ? '✅ EXISTS' : '❌ NOT FOUND';
        $size = file_exists($path) ? ' (' . filesize($path) . ' bytes)' : '';
        echo "- {$path}: {$exists}{$size}\n";
    }

    // Also check the Laravel storage paths
    echo "\nLaravel storage paths:\n";
    $laravelPaths = [
        storage_path('app/' . $image->thumbnail_path),
        storage_path('app/public/' . $image->thumbnail_path),
        public_path('storage/' . $image->thumbnail_path),
    ];

    foreach ($laravelPaths as $path) {
        $exists = file_exists($path) ? '✅ EXISTS' : '❌ NOT FOUND';
        $size = file_exists($path) ? ' (' . filesize($path) . ' bytes)' : '';
        echo "- {$path}: {$exists}{$size}\n";
    }

} else {
    echo "No images found.\n";
}
