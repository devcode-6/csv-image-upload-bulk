<?php

// Fix file permissions and directory issues for CSV import
// Run this with: php fix_file_permissions.php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "CSV Import File System Fix\n";
echo "==========================\n\n";

// Check and create directories
$directories = [
    storage_path('app'),
    storage_path('app/imports'),
    storage_path('app/public'),
    storage_path('logs')
];

foreach ($directories as $dir) {
    echo "Checking directory: {$dir}\n";

    if (!is_dir($dir)) {
        echo "  - Creating directory...\n";
        if (mkdir($dir, 0755, true)) {
            echo "  - ✓ Created successfully\n";
        } else {
            echo "  - ✗ Failed to create\n";
        }
    } else {
        echo "  - ✓ Already exists\n";
    }

    // Check permissions
    $perms = substr(sprintf('%o', fileperms($dir)), -4);
    echo "  - Permissions: {$perms}\n";

    if (!is_writable($dir)) {
        echo "  - ⚠ Directory is not writable\n";
        echo "  - Attempting to fix permissions...\n";
        if (chmod($dir, 0755)) {
            echo "  - ✓ Permissions fixed\n";
        } else {
            echo "  - ✗ Could not fix permissions\n";
        }
    } else {
        echo "  - ✓ Directory is writable\n";
    }

    echo "\n";
}

// Check for existing CSV files
$importsDir = storage_path('app/imports');
if (is_dir($importsDir)) {
    $files = scandir($importsDir);
    $csvFiles = array_filter($files, function($file) {
        return pathinfo($file, PATHINFO_EXTENSION) === 'csv';
    });

    echo "CSV files in imports directory:\n";
    if (empty($csvFiles)) {
        echo "  - No CSV files found\n";
    } else {
        foreach ($csvFiles as $file) {
            $fullPath = $importsDir . '/' . $file;
            $size = filesize($fullPath);
            echo "  - {$file} ({$size} bytes)\n";
        }
    }
    echo "\n";
}

// Test file creation
echo "Testing file creation...\n";
$testFile = storage_path('app/imports/test.txt');
if (file_put_contents($testFile, 'test content')) {
    echo "  - ✓ Can create files in imports directory\n";
    unlink($testFile);
    echo "  - ✓ Can delete files from imports directory\n";
} else {
    echo "  - ✗ Cannot create files in imports directory\n";
}

echo "\nFile system check completed!\n";
echo "\nNext steps:\n";
echo "1. Make sure queue worker is running: php artisan queue:work\n";
echo "2. Try uploading a CSV file again\n";
echo "3. Check Laravel logs: storage/logs/laravel.log\n";
