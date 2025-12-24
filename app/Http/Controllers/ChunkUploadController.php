<?php

namespace App\Http\Controllers;

use App\Models\UploadSession;
use App\Models\UploadChunk;
use App\Models\Image;
use App\Services\UploadSessionService;
use App\Jobs\GenerateImageVariantsJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChunkUploadController extends Controller
{
    /**
     * Start upload session - supports resumable uploads
     */
    public function start(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string',
            'file_size' => 'required|integer',
            'total_chunks' => 'required|integer',
            'file_hash' => 'required|string', // File hash for resumable uploads
        ]);

        // Check if there's an existing session for this file
        $existingSession = UploadSession::where([
            'user_id' => Auth::id(),
            'checksum' => $request->file_hash,
            'file_size' => $request->file_size,
        ])->whereIn('status', ['initiated', 'uploading'])->first();

        if ($existingSession) {
            // Resume existing session
            $uploadedChunkIndexes = $existingSession->chunks()->pluck('chunk_index')->toArray();

            return response()->json([
                'success' => true,
                'session_id' => $existingSession->id,
                'message' => 'Resuming existing upload session',
                'uploaded_chunks' => $existingSession->uploaded_chunks,
                'total_chunks' => $existingSession->total_chunks,
                'uploaded_chunk_indexes' => $uploadedChunkIndexes,
                'is_resume' => true
            ]);
        }

        // Create new session
        $session = UploadSession::create([
            'user_id' => Auth::id(),
            'file_name' => $request->file_name,
            'file_size' => $request->file_size,
            'checksum' => $request->file_hash,
            'total_chunks' => $request->total_chunks,
            'status' => 'initiated',
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $session->id,
            'message' => 'New upload session started',
            'uploaded_chunks' => 0,
            'total_chunks' => $session->total_chunks,
            'uploaded_chunk_indexes' => [],
            'is_resume' => false
        ]);
    }

    /**
     * Upload single chunk - supports resumable uploads
     */
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'session_id' => 'required|exists:upload_sessions,id',
                'chunk_index' => 'required|integer',
                'chunk' => 'required|file',
            ]);

            $session = UploadSession::findOrFail($request->session_id);

            // Verify session belongs to current user
            if ($session->user_id !== Auth::id()) {
                return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
            }

            // Check if this chunk already exists (for resume functionality)
            $existingChunk = UploadChunk::where([
                'upload_session_id' => $session->id,
                'chunk_index' => $request->chunk_index,
            ])->first();

            if ($existingChunk) {
                // Chunk already uploaded, return current progress
                return response()->json([
                    'success' => true,
                    'uploaded_chunks' => $session->uploaded_chunks,
                    'total_chunks' => $session->total_chunks,
                    'progress' => round(($session->uploaded_chunks / $session->total_chunks) * 100),
                    'message' => 'Chunk already uploaded (resumed)',
                    'chunk_index' => $request->chunk_index
                ]);
            }

            $session->markUploading();

            $path = $request->file('chunk')->store('chunks');

            UploadChunk::create([
                'upload_session_id' => $session->id,
                'chunk_index' => $request->chunk_index,
                'chunk_path' => $path,
            ]);

            $session->incrementUploadedChunks();

            return response()->json([
                'success' => true,
                'uploaded_chunks' => $session->uploaded_chunks,
                'total_chunks' => $session->total_chunks,
                'progress' => round(($session->uploaded_chunks / $session->total_chunks) * 100),
                'message' => 'Chunk uploaded successfully',
                'chunk_index' => $request->chunk_index
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Chunk upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Finish upload & merge
     */
    public function finish(
        Request $request,
        UploadSessionService $service
    ) {
        $request->validate([
            'session_id' => 'required|exists:upload_sessions,id',
        ]);

        $session = UploadSession::findOrFail($request->session_id);

        // Verify session belongs to current user
        if ($session->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (! $session->isComplete()) {
            return response()->json([
                'success' => false,
                'message' => 'Upload incomplete',
                'uploaded_chunks' => $session->uploaded_chunks,
                'total_chunks' => $session->total_chunks
            ], 400);
        }

        try {
            // Merge chunks into final file
            $finalPath = $service->mergeChunks($session);

            // Create Image record
            $image = Image::create([
                'user_id' => Auth::id(),
                'original_path' => $finalPath,
                'status' => 'processing',
            ]);

            // Dispatch job to generate variants
            GenerateImageVariantsJob::dispatch($image);

            // Clean up chunks
            foreach ($session->chunks as $chunk) {
                Storage::delete($chunk->chunk_path);
                $chunk->delete();
            }

            // Mark session as completed
            $session->markCompleted();

            return response()->json([
                'success' => true,
                'message' => 'Upload completed successfully',
                'image_id' => $image->id,
                'file_path' => $finalPath
            ]);

        } catch (\Exception $e) {
            $session->markFailed();

            return response()->json([
                'success' => false,
                'message' => 'Failed to process upload: ' . $e->getMessage()
            ], 500);
        }
    }
}
