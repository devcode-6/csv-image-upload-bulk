<?php

namespace App\Console\Commands;

use App\Models\UploadSession;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupUploadSessions extends Command
{
    protected $signature = 'upload:cleanup {--days=7 : Number of days to keep incomplete sessions}';
    protected $description = 'Clean up old incomplete upload sessions and their chunks';

    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Cleaning up upload sessions older than {$days} days...");

        // Find old incomplete sessions
        $oldSessions = UploadSession::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['initiated', 'uploading', 'failed'])
            ->with('chunks')
            ->get();

        $sessionCount = 0;
        $chunkCount = 0;
        $filesDeleted = 0;

        foreach ($oldSessions as $session) {
            // Delete chunk files
            foreach ($session->chunks as $chunk) {
                if (Storage::exists($chunk->chunk_path)) {
                    Storage::delete($chunk->chunk_path);
                    $filesDeleted++;
                }
                $chunk->delete();
                $chunkCount++;
            }

            // Delete session
            $session->delete();
            $sessionCount++;
        }

        $this->info("Cleanup completed:");
        $this->line("- Sessions deleted: {$sessionCount}");
        $this->line("- Chunks deleted: {$chunkCount}");
        $this->line("- Files deleted: {$filesDeleted}");

        return 0;
    }
}
