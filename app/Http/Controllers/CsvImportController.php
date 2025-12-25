<?php

namespace App\Http\Controllers;

use App\Models\ImportJob;
use App\Jobs\ProcessCsvImportJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CsvImportController extends Controller
{
    /**
     * Show CSV upload page
     */
    public function index()
    {
        return view('csv-import');
    }

    /**
     * Handle CSV upload
     */
    public function store(Request $request) {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:50240',
        ]);

        // Ensure imports directory exists
        $importsDir = storage_path('app\imports\\');
        if (!is_dir($importsDir)) {
            mkdir($importsDir, 0755, true);
        }

        $size = $request->file('csv_file')->getSize();

        // Generate unique filename
        $fileName = time() . '_' . $request->file('csv_file')->getClientOriginalName();
        $destinationPath = $importsDir . DIRECTORY_SEPARATOR . $fileName;

        // Move file directly to avoid Laravel's private directory behavior
        if ($request->file('csv_file')->move($importsDir, $fileName)) {
            $stored = 'imports\\' . $fileName;
            $success = true;
        } else {
            // Fallback to Laravel's storage method
            $stored = Storage::disk('local')->putFileAs('imports', $request->file('csv_file'), $fileName);
            $success = (bool) $stored;
        }

        if (!$success) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to store CSV file'
            ], 500);
        }

        $fullPath = storage_path('app\\' . $stored);

        // Log file storage details
        \Log::info('CSV file stored', [
            'original_name' => $request->file('csv_file')->getClientOriginalName(),
            'stored_name' => $fileName,
            'stored_path' => $stored,
            'full_path' => $fullPath,
            'file_exists' => file_exists($fullPath),
            'file_size' => $size
        ]);

        $importJob = ImportJob::create([
            'user_id' => Auth::id(),
            'file_name' => $request->file('csv_file')->getClientOriginalName(),
            'file_path' => $stored,
            'status' => 'pending',
        ]);

        ProcessCsvImportJob::dispatch($importJob);

        return response()->json([
            'success' => true,
            'message' => 'CSV uploaded. Import is running in background.',
            'import_job_id' => $importJob->id
        ]);
    }

    /**
     * Get import progress
     */
    public function progress($id)
    {
        $importJob = ImportJob::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$importJob) {
            return response()->json(['error' => 'Import job not found'], 404);
        }

        return response()->json([
            'id' => $importJob->id,
            'status' => $importJob->status,
            'file_name' => $importJob->file_name,
            'total_rows' => $importJob->total_rows ?? 0,
            'processed_rows' => $importJob->processed_rows ?? 0,
            'failed_rows' => $importJob->failed_rows ?? 0,
            'progress_percentage' => $importJob->getProgressPercentage(),
            'error_message' => $importJob->error_message,
        ]);
    }

    /**
     * Get active imports for current user
     */
    public function activeImports()
    {
        $activeImports = ImportJob::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'processing'])
            ->get()
            ->map(function ($job) {
                return [
                    'id' => $job->id,
                    'status' => $job->status,
                    'file_name' => $job->file_name,
                    'total_rows' => $job->total_rows ?? 0,
                    'processed_rows' => $job->processed_rows ?? 0,
                    'failed_rows' => $job->failed_rows ?? 0,
                    'progress_percentage' => $job->getProgressPercentage(),
                ];
            });

        return response()->json($activeImports);
    }

    /**
     * Cancel an import job
     */
    public function cancel($id)
    {
        $importJob = ImportJob::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'processing'])
            ->first();

        if (!$importJob) {
            return response()->json(['error' => 'Import job not found or cannot be cancelled'], 404);
        }

        $importJob->markFailed('Cancelled by user');

        return response()->json([
            'success' => true,
            'message' => 'Import cancelled successfully'
        ]);
    }
}
