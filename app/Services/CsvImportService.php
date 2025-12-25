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
        Log::info('Starting CSV import processing', ['import_job_id' => $importJob->id]);

        $importJob->markProcessing();

        try {
            $filePath = storage_path('app/' . $importJob->file_path);
            Log::info('Looking for CSV file', ['file_path' => $filePath, 'exists' => file_exists($filePath)]);

            if (!file_exists($filePath)) {
                // Try alternative path
                $alternativePath = storage_path('app/public/' . $importJob->file_path);
                Log::info('Trying alternative path', ['alternative_path' => $alternativePath, 'exists' => file_exists($alternativePath)]);

                if (file_exists($alternativePath)) {
                    $filePath = $alternativePath;
                } else {
                    // List directory contents for debugging
                    $importDir = storage_path('app/imports');
                    if (is_dir($importDir)) {
                        $files = scandir($importDir);
                        Log::info('Files in imports directory', ['files' => $files]);
                    } else {
                        Log::error('Imports directory does not exist', ['directory' => $importDir]);
                    }

                    throw new \Exception("CSV file not found: {$filePath}");
                }
            }

            $file = fopen($filePath, 'r');
            if (!$file) {
                throw new \Exception("Could not open CSV file: {$filePath}");
            }

            // Count total rows first
            $totalRows = $this->countCsvRows($importJob->file_path);
            Log::info('Counted CSV rows', ['total_rows' => $totalRows]);
            $importJob->update(['total_rows' => $totalRows]);

            $header = fgetcsv($file); // skip header
            Log::info('CSV header', ['header' => $header]);

            $processedCount = 0;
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
                    $processedCount++;

                    Log::info('Processed CSV row', ['row_number' => $processedCount, 'name' => $row[0], 'email' => $row[1]]);

                    // Add small delay to make progress visible (remove in production)
                    usleep(200000); // 0.2 second

                } catch (\Throwable $e) {
                    $importJob->incrementFailed();
                    Log::error('CSV row failed', [
                        'row_number' => $processedCount + 1,
                        'row' => $row,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            fclose($file);

            $importJob->markCompleted();
            Log::info('CSV import completed', ['import_job_id' => $importJob->id, 'processed_rows' => $processedCount]);

        } catch (\Throwable $e) {
            $importJob->markFailed($e->getMessage());
            Log::error('CSV import failed', ['import_job_id' => $importJob->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Count total rows in CSV file
     */
    private function countCsvRows(string $filePath): int
    {
        $fullPath = storage_path('app/' . $filePath);

        // Try alternative path if main path doesn't exist
        if (!file_exists($fullPath)) {
            $alternativePath = storage_path('app/public/' . $filePath);
            if (file_exists($alternativePath)) {
                $fullPath = $alternativePath;
            }
        }

        if (!file_exists($fullPath)) {
            Log::error('Cannot count rows - file not found', ['path' => $fullPath]);
            return 0;
        }

        $file = fopen($fullPath, 'r');
        if (!$file) {
            Log::error('Cannot open file for counting', ['path' => $fullPath]);
            return 0;
        }

        $rowCount = 0;

        // Skip header
        fgetcsv($file);

        while (fgetcsv($file) !== false) {
            $rowCount++;
        }

        fclose($file);
        Log::info('Row count completed', ['rows' => $rowCount]);
        return $rowCount;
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
