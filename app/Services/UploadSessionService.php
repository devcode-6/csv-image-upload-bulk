<?php

namespace App\Services;

use App\Models\UploadSession;
use Illuminate\Support\Facades\Storage;

class UploadSessionService
{
    /**
     * Merge all uploaded chunks into one file
     */
    public function mergeChunks(UploadSession $session): string
    {
        $finalPath = 'uploads/' . uniqid() . '_' . $session->file_name;

        $finalFile = Storage::disk('local')->path($finalPath);
        $output = fopen($finalFile, 'ab');

        foreach ($session->chunks()->orderBy('chunk_index')->get() as $chunk) {
            $chunkFile = Storage::disk('local')->path($chunk->chunk_path);
            fwrite($output, file_get_contents($chunkFile));
        }

        fclose($output);

        return $finalPath;
    }
}
