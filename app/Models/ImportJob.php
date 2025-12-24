<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'file_name',
        'file_path',
        'total_rows',
        'processed_rows',
        'failed_rows',
        'status',
        'error_message'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers (Enterprise Pattern)
    |--------------------------------------------------------------------------
    */

    public function markProcessing(): void
    {
        $this->update(['status' => 'processing']);
    }

    public function markCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    public function markFailed(string $message): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $message
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Progress Helpers
    |--------------------------------------------------------------------------
    */

    public function incrementProcessed(int $count = 1): void
    {
        $this->increment('processed_rows', $count);
    }

    public function incrementFailed(int $count = 1): void
    {
        $this->increment('failed_rows', $count);
    }

    public function getProgressPercentage(): int
    {
        if ($this->total_rows === 0) {
            return 0;
        }

        return (int) (($this->processed_rows / $this->total_rows) * 100);
    }
}
