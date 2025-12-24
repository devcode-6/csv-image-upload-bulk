<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$image = App\Models\Image::latest()->first();

if ($image) {
    echo "Latest Image Status:\n";
    echo "ID: " . $image->id . "\n";
    echo "Status: " . $image->status . "\n";
    echo "Progress: " . $image->progress . "\n";
    echo "Error: " . ($image->error_message ?? 'none') . "\n";
    echo "Original Path: " . $image->original_path . "\n";
    echo "Thumbnail: " . ($image->thumbnail_path ?? 'none') . "\n";
    echo "Medium: " . ($image->medium_path ?? 'none') . "\n";
    echo "Large: " . ($image->large_path ?? 'none') . "\n";
} else {
    echo "No images found\n";
}
