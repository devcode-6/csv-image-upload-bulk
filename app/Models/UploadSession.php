<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'file_name',
        'file_size',
        'checksum',
        'total_chunks',
        'uploaded_chunks',
        'status'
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

    public function chunks()
    {
        return $this->hasMany(UploadChunk::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Business Logic
    |--------------------------------------------------------------------------
    */

    public function incrementUploadedChunks(): void
    {
        // Recalculate uploaded chunks count to ensure accuracy
        $actualUploadedCount = $this->chunks()->count();
        $this->update(['uploaded_chunks' => $actualUploadedCount]);

        if ($actualUploadedCount >= $this->total_chunks) {
            $this->markCompleted();
        }
    }

    public function markUploading(): void
    {
        $this->update(['status' => 'uploading']);
    }

    public function markCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    public function markFailed(): void
    {
        $this->update(['status' => 'failed']);
    }

    public function isComplete(): bool
    {
        return $this->uploaded_chunks === $this->total_chunks;
    }
}
