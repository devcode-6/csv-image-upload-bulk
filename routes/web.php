<?php

use App\Http\Controllers\ProfileController;
use App\Models\Image;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CsvImportController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\ChunkUploadController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CSV Import
    Route::get('/csv-import', [CsvImportController::class, 'index'])->name('csv.import');
    Route::post('/csv-import', [CsvImportController::class, 'store'])->name('csv.import');
    Route::get('/csv-import/progress/{id}', [CsvImportController::class, 'progress'])->name('csv.progress');
    Route::get('/csv-import/active', [CsvImportController::class, 'activeImports'])->name('csv.active');
    Route::post('/csv-import/cancel/{id}', [CsvImportController::class, 'cancel'])->name('csv.cancel');

    // Image Upload
    Route::get('/image-upload', [ImageUploadController::class, 'index'])->name('image.upload');
    Route::post('/image-upload', [ImageUploadController::class, 'store'])->name('image.upload');

    // Chunk Upload APIs
    Route::post('/upload/start', [ChunkUploadController::class, 'start'])->name('upload.start');
    Route::post('/upload/chunk', [ChunkUploadController::class, 'upload'])->name('upload.chunk');
    Route::post('/upload/finish', [ChunkUploadController::class, 'finish'])->name('upload.finish');

    // Upload session status (for debugging)
    Route::get('/upload/sessions', function () {
        $sessions = Auth::user()->uploadSessions()
            ->with('chunks')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'file_name' => $session->file_name,
                    'status' => $session->status,
                    'progress' => $session->uploaded_chunks . '/' . $session->total_chunks,
                    'created_at' => $session->created_at->diffForHumans(),
                    'chunks_count' => $session->chunks->count(),
                ];
            });

        return response()->json($sessions);
    })->name('upload.sessions');

    Route::get('/image-status/{image}', function (Image $image) {
        return response()->json([
            'status' => $image->status,
            'progress' => $image->progress,
            'error' => $image->error_message,
            'thumbnail' => $image->thumbnail_path
                ? asset('storage/' . $image->thumbnail_path)
                : null,
            'image_url' => $image->thumbnail_path
                ? asset('storage/' . $image->thumbnail_path)
                : null,
        ]);
    })->middleware('auth');

    Route::post('/image-retry/{image}', function (Image $image) {
        $image->update([
            'status' => 'pending',
            'progress' => 0,
            'error_message' => null,
        ]);

        \App\Jobs\GenerateImageVariantsJob::dispatch($image);

        return response()->json(['message' => 'Retry started']);
    })->middleware('auth');
});

require __DIR__.'/auth.php';
