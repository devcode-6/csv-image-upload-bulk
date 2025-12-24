<?php

namespace App\Http\Controllers;

use App\Models\UploadSession;
use App\Models\UploadChunk;
use App\Services\UploadSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChunkUploadController extends Controller
{
    /**
     * Start upload session
     */
    public function start(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string',
            'file_size' => 'required|integer',
            'total_chunks' => 'required|integer',
        ]);

        $session = UploadSession::create([
            'user_id' => Auth::id(),
            'file_name' => $request->file_name,
            'file_size' => $request->file_size,
            'total_chunks' => $request->total_chunks,
            'status' => 'initiated',
        ]);

        return response()->json([
            'session_id' => $session->id
        ]);
    }

    /**
     * Upload single chunk
     */
    public function upload(Request $request)
    {
        $request->validate([
            'session_id' => 'required|exists:upload_sessions,id',
            'chunk_index' => 'required|integer',
            'chunk' => 'required|file',
        ]);

        $session = UploadSession::findOrFail($request->session_id);
        $session->markUploading();

        $path = $request->file('chunk')->store('chunks');

        UploadChunk::updateOrCreate(
            [
                'upload_session_id' => $session->id,
                'chunk_index' => $request->chunk_index,
            ],
            [
                'chunk_path' => $path,
            ]
        );

        $session->incrementUploadedChunks();

        return response()->json([
            'uploaded_chunks' => $session->uploaded_chunks,
            'total_chunks' => $session->total_chunks
        ]);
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

        if (! $session->isComplete()) {
            return response()->json([
                'message' => 'Upload incomplete'
            ], 400);
        }

        $finalPath = $service->mergeChunks($session);

        return response()->json([
            'message' => 'Upload completed',
            'file_path' => $finalPath
        ]);
    }
}
