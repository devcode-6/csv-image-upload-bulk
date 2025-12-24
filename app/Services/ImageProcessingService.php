<?php

namespace App\Services;

use App\Models\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

class ImageProcessingService
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function process(Image $image): void
    {
        try {
            $image->markProcessing();
            $image->updateProgress(10);

            $originalPath = Storage::disk('local')->path($image->original_path);

            // Check if file exists
            if (!file_exists($originalPath)) {
                throw new \Exception("Original image file not found: {$originalPath}");
            }

            $img = $this->manager->read($originalPath);

            // Ensure images directory exists
            Storage::disk('local')->makeDirectory('public/images');

            // Step 1: Thumbnail (30%)
            $image->updateProgress(30);
            $thumbnail = $this->resizeAndSave($img, 150, 'thumb_');

            // Step 2: Medium (60%)
            $image->updateProgress(60);
            $medium = $this->resizeAndSave($img, 500, 'medium_');

            // Step 3: Large (90%)
            $image->updateProgress(90);
            $large = $this->resizeAndSave($img, 1000, 'large_');

            $image->update([
                'thumbnail_path' => $thumbnail,
                'medium_path' => $medium,
                'large_path' => $large,
            ]);

            $image->updateProgress(100);
            $image->markCompleted();

        } catch (\Throwable $e) {
            $image->markFailed($e->getMessage());
            throw $e;
        }
    }

    private function resizeAndSave($img, int $width, string $prefix): string
    {
        $resized = clone $img;
        $resized->scaleDown(width: $width);

        $path = 'public/images/' . $prefix . uniqid() . '.jpg';
        $encoded = $resized->toJpeg(90);

        Storage::disk('local')->put($path, (string) $encoded);

        return str_replace('public/', '', $path); // Return path without 'public/' prefix
    }
}
