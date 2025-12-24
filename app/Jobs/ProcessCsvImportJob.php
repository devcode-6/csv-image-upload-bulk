<?php

namespace App\Jobs;

use App\Models\ImportJob;
use App\Services\CsvImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ProcessCsvImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries = 3;

    public function __construct(
        public ImportJob $importJob
    ) {}

    public function handle(CsvImportService $service): void
    {
        $service->process($this->importJob);
    }

    public function failed(Throwable $exception): void
    {
        $this->importJob->markFailed($exception->getMessage());
    }
}
