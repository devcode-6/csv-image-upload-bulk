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
    public function store(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $path = $request->file('csv_file')->store('imports');

        $importJob = ImportJob::create([
            'user_id' => Auth::id(),
            'file_name' => $request->file('csv_file')->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'pending',
        ]);

        ProcessCsvImportJob::dispatch($importJob);

        return redirect()
            ->back()
            ->with('success', 'CSV uploaded. Import is running in background.');
    }
}
