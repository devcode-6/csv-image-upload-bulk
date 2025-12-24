<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('upload_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Original file name
            $table->string('file_name');

            // Total file size (bytes)
            $table->bigInteger('file_size');

            // SHA-256 checksum (integrity)
            $table->string('checksum')->nullable();

            // Total chunks expected
            $table->integer('total_chunks');

            // Uploaded chunks count
            $table->integer('uploaded_chunks')->default(0);

            // Upload status
            $table->enum('status', [
                'initiated',
                'uploading',
                'completed',
                'failed'
            ])->default('initiated');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upload_sessions');
    }
};
