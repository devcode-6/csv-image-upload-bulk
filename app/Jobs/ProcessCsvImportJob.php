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
        \Log::info('ProcessCsvImportJob started', ['import_job_id' => $this->importJob->id]);

        try {
            $service->process($this->importJob);
            \Log::info('ProcessCsvImportJob completed successfully', ['import_job_id' => $this->importJob->id]);
        } catch (\Throwable $e) {
            \Log::error('ProcessCsvImportJob failed', [
                'import_job_id' => $this->importJob->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function failed(Throwable $exception): void
    {
        $this->importJob->markFailed($exception->getMessage());
    }
}
