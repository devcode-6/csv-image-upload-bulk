<?php

use App\Http\Controllers\ProfileController;
use App\Models\Image;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $response = [
            'status' => $image->status,
            'progress' => $image->progress,
            'error' => $image->error_message,
            'thumbnail' => $image->thumbnail_path
                ? asset('storage/' . $image->thumbnail_path)
                : null,
            'image_url' => $image->thumbnail_path
                ? asset('storage/' . $image->thumbnail_path)
                : null,
        ];

        // Add processing statistics when completed
        if ($image->status === 'completed') {
            // Calculate file sizes for all variants
            $originalSize = 0;
            $thumbnailSize = 0;
            $mediumSize = 0;
            $largeSize = 0;
            $totalVariantSize = 0;

            // Check original file in private/uploads
            if ($image->original_path && file_exists(storage_path('app/private/' . $image->original_path))) {
                $originalSize = filesize(storage_path('app/private/' . $image->original_path));
            }

            // Check variant files in private/public/images
            if ($image->thumbnail_path && file_exists(storage_path('app/private/public/' . $image->thumbnail_path))) {
                $thumbnailSize = filesize(storage_path('app/private/public/' . $image->thumbnail_path));
                $totalVariantSize += $thumbnailSize;
            }

            if ($image->medium_path && file_exists(storage_path('app/private/public/' . $image->medium_path))) {
                $mediumSize = filesize(storage_path('app/private/public/' . $image->medium_path));
                $totalVariantSize += $mediumSize;
            }

            if ($image->large_path && file_exists(storage_path('app/private/public/' . $image->large_path))) {
                $largeSize = filesize(storage_path('app/private/public/' . $image->large_path));
                $totalVariantSize += $largeSize;
            }

            $variantsCreated = collect([
                'thumbnail' => $image->thumbnail_path ? true : false,
                'medium' => $image->medium_path ? true : false,
                'large' => $image->large_path ? true : false,
            ]);

            $response['statistics'] = [
                'original_size' => $originalSize,
                'file_sizes' => [
                    'original' => $originalSize,
                    'thumbnail' => $thumbnailSize,
                    'medium' => $mediumSize,
                    'large' => $largeSize,
                    'total_variants' => $totalVariantSize,
                ],
                'variants_created' => $variantsCreated->toArray(),
                'variants_count' => $variantsCreated->filter()->count(),
                'processing_time' => $image->updated_at->diffInSeconds($image->created_at),
                'compression_ratio' => $originalSize > 0 ? round((($originalSize - $totalVariantSize) / $originalSize) * 100, 1) : 0,
                'space_saved' => $originalSize - $totalVariantSize,
                'created_at' => $image->created_at->format('Y-m-d H:i:s'),
                'completed_at' => $image->updated_at->format('Y-m-d H:i:s'),
                'file_name' => basename($image->original_path),
                'success_rate' => 100, // Since we're in completed status
            ];
        }

        return response()->json($response);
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

    // Processing Statistics Dashboard
    Route::get('/processing-stats', function () {
        $stats = [
            'queue' => [
                'pending' => DB::table('jobs')->count(),
                'failed' => DB::table('failed_jobs')->count(),
            ],
            'images' => [
                'total' => Image::count(),
                'pending' => Image::where('status', 'pending')->count(),
                'processing' => Image::where('status', 'processing')->count(),
                'completed' => Image::where('status', 'completed')->count(),
                'failed' => Image::where('status', 'failed')->count(),
            ],
            'recent' => Image::orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'status' => $image->status,
                        'progress' => $image->progress,
                        'created_at' => $image->created_at->format('Y-m-d H:i:s'),
                        'processing_time' => $image->status === 'completed'
                            ? $image->updated_at->diffInSeconds($image->created_at)
                            : null,
                    ];
                }),
        ];

        return response()->json($stats);
    })->middleware('auth');
});

require __DIR__.'/auth.php';
