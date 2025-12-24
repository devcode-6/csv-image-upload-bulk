<?php

// Simple test script to verify chunked upload endpoints
// Run this with: php test_chunked_upload.php

// Create a test image file
$testImageData = base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwA/8A8A');
$testFile = 'test_image.jpg';
file_put_contents($testFile, $testImageData);

echo "Testing Chunked Upload Endpoints\n";
echo "================================\n\n";

// Test 1: Start upload session
echo "1. Testing /upload/start endpoint...\n";

$startData = [
    'file_name' => 'test_image.jpg',
    'file_size' => strlen($testImageData),
    'total_chunks' => 1
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/upload/start');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($startData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);
    if (isset($data['session_id'])) {
        $sessionId = $data['session_id'];
        echo "✓ Session created successfully: $sessionId\n\n";

        // Test 2: Upload chunk
        echo "2. Testing /upload/chunk endpoint...\n";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/upload/chunk');
        curl_setopt($ch, CURLOPT_POST, true);

        // Create multipart form data
        $postFields = [
            'session_id' => $sessionId,
            'chunk_index' => 0,
            'chunk' => new CURLFile($testFile, 'image/jpeg', 'test_image.jpg')
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        echo "HTTP Code: $httpCode\n";
        echo "Response: $response\n\n";

        if ($httpCode === 200) {
            echo "✓ Chunk uploaded successfully\n\n";

            // Test 3: Finish upload
            echo "3. Testing /upload/finish endpoint...\n";

            $finishData = ['session_id' => $sessionId];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/upload/finish');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($finishData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json'
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            echo "HTTP Code: $httpCode\n";
            echo "Response: $response\n\n";

            if ($httpCode === 200) {
                echo "✓ Upload finished successfully\n";
            } else {
                echo "✗ Upload finish failed\n";
            }
        } else {
            echo "✗ Chunk upload failed\n";
        }
    } else {
        echo "✗ No session_id in response\n";
    }
} else {
    echo "✗ Start upload failed\n";
}

// Cleanup
unlink($testFile);

echo "\nTest completed!\n";
