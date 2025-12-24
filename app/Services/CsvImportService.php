<?php

namespace App\Services;

use App\Models\ImportJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CsvImportService
{
    /**
     * Process CSV file row by row
     */
    public function process(ImportJob $importJob): void
    {
        $importJob->markProcessing();

        DB::beginTransaction();

        try {
            $file = fopen(storage_path('app/' . $importJob->file_path), 'r');

            $header = fgetcsv($file); // skip header

            while (($row = fgetcsv($file)) !== false) {
                try {
                    $this->validateRow($row);

                    // Example insert logic (replace with real table)
                    DB::table('users')->insert([
                        'name' => $row[0],
                        'email' => $row[1],
                        'password' => bcrypt('password'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $importJob->incrementProcessed();

                } catch (\Throwable $e) {
                    $importJob->incrementFailed();
                    Log::error('CSV row failed', [
                        'row' => $row,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            fclose($file);

            DB::commit();
            $importJob->markCompleted();

        } catch (\Throwable $e) {
            DB::rollBack();
            $importJob->markFailed($e->getMessage());
            throw $e;
        }
    }

    /**
     * Validate single CSV row
     */
    private function validateRow(array $row): void
    {
        if (empty($row[0]) || empty($row[1])) {
            throw new \Exception('Invalid CSV row data');
        }
    }
}
