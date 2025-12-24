<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_path',
        'thumbnail_path',
        'medium_path',
        'large_path',
        'status',
        'progress',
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
    | Status Helpers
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

    /* public function markFailed(): void
    {
        $this->update(['status' => 'failed']);
    } */

    public function updateProgress(int $percent): void
    {
        $this->update(['progress' => $percent]);
    }

    public function markFailed(string $message): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $message
        ]);
    }

}
