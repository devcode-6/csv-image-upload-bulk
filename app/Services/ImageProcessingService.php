<?php

namespace App\Services;

use App\Models\Image;
use Intervention\Image\Facades\Image as ImageFacade;
use Illuminate\Support\Facades\Storage;

class ImageProcessingService
{
    public function process(Image $image): void
    {
        $image->markProcessing();

        try {
            $originalPath = storage_path('app/' . $image->original_path);
            $img = ImageFacade::make($originalPath);

            $paths = [];

            $paths['thumbnail_path'] = $this->resizeAndSave($img, 150, 'thumb_');
            $paths['medium_path']    = $this->resizeAndSave($img, 500, 'medium_');
            $paths['large_path']     = $this->resizeAndSave($img, 1000, 'large_');

            $image->update($paths);
            $image->markCompleted();

        } catch (\Throwable $e) {
            $image->markFailed();
            throw $e;
        }
    }

    private function resizeAndSave($img, int $width, string $prefix): string
    {
        $resized = clone $img;
        $resized->resize($width, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $path = 'images/' . $prefix . uniqid() . '.jpg';
        Storage::disk('local')->put($path, (string) $resized->encode());

        return $path;
    }
}
