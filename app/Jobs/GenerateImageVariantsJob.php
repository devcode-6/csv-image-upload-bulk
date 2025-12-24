<?php

namespace App\Jobs;

use App\Models\Image;
use App\Services\ImageProcessingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class GenerateImageVariantsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 60;
    public int $tries = 2;

    public function __construct(
        public Image $image
    ) {}

    public function handle(ImageProcessingService $service): void
    {
        $service->process($this->image);
    }

    public function failed(Throwable $exception): void
    {
        $this->image->markFailed($exception->getMessage());
    }
}
