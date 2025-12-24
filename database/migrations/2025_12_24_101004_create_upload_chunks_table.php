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
        Schema::create('upload_chunks', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('upload_session_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Chunk index (0,1,2...)
            $table->integer('chunk_index');

            // Chunk file path
            $table->string('chunk_path');

            $table->timestamps();

            // Prevent duplicate chunk
            $table->unique(['upload_session_id', 'chunk_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upload_chunks');
    }
};
