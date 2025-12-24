<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadChunk extends Model
{
    use HasFactory;

    protected $fillable = [
        'upload_session_id',
        'chunk_index',
        'chunk_path'
    ];

    public function session()
    {
        return $this->belongsTo(UploadSession::class, 'upload_session_id');
    }
}
