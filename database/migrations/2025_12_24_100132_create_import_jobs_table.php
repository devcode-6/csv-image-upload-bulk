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
        Schema::create('import_jobs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Original CSV filename
            $table->string('file_name');

            // CSV storage path
            $table->string('file_path');

            // Total rows in CSV
            $table->integer('total_rows')->default(0);

            // Successfully imported rows
            $table->integer('processed_rows')->default(0);

            // Failed rows
            $table->integer('failed_rows')->default(0);

            // Job status
            $table->enum('status', [
                'pending',
                'processing',
                'completed',
                'failed'
            ])->default('pending');

            // Error message (if failed)
            $table->text('error_message')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_jobs');
    }
};
