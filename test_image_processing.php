<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$image = App\Models\Image::latest()->first();

if ($image) {
    echo "Testing image processing for ID: " . $image->id . "\n";
    echo "Original status: " . $image->status . "\n";
    echo "Original progress: " . $image->progress . "\n";

    try {
        $service = new App\Services\ImageProcessingService();
        echo "Starting processing...\n";
        $service->process($image);
        echo "Processing completed!\n";

        // Refresh the model
        $image->refresh();
        echo "New status: " . $image->status . "\n";
        echo "New progress: " . $image->progress . "\n";
        echo "Thumbnail: " . ($image->thumbnail_path ?? 'none') . "\n";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    }
} else {
    echo "No images found\n";
}
