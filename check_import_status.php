<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\ImportJob;

$job = ImportJob::find(24);
if ($job) {
    echo "Import Job Status:\n";
    echo "- ID: {$job->id}\n";
    echo "- Status: {$job->status}\n";
    echo "- File: {$job->file_name}\n";
    echo "- Total rows: {$job->total_rows}\n";
    echo "- Processed: {$job->processed_rows}\n";
    echo "- Failed: {$job->failed_rows}\n";
    echo "- Progress: {$job->getProgressPercentage()}%\n";
    echo "- Error: {$job->error_message}\n";
} else {
    echo "Job not found\n";
}
