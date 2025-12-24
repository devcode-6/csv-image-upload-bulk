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

        // Ensure the uploads directory exists
        Storage::disk('local')->makeDirectory('uploads');

        $finalFile = Storage::disk('local')->path($finalPath);

        // Create directory if it doesn't exist
        $directory = dirname($finalFile);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $output = fopen($finalFile, 'wb'); // Use 'wb' instead of 'ab' for new file

        if (!$output) {
            throw new \Exception("Could not create output file: {$finalFile}");
        }

        foreach ($session->chunks()->orderBy('chunk_index')->get() as $chunk) {
            $chunkFile = Storage::disk('local')->path($chunk->chunk_path);

            if (!file_exists($chunkFile)) {
                fclose($output);
                throw new \Exception("Chunk file not found: {$chunkFile}");
            }

            $chunkContent = file_get_contents($chunkFile);
            if ($chunkContent === false) {
                fclose($output);
                throw new \Exception("Could not read chunk file: {$chunkFile}");
            }

            fwrite($output, $chunkContent);
        }

        fclose($output);

        return $finalPath;
    }
}
