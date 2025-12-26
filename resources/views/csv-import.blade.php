@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">CSV Import</h1>
            <p class="text-gray-600 dark:text-gray-400">Upload your CSV file to import data in bulk</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <form method="POST" action="{{ route('csv.import') }}" enctype="multipart/form-data" id="csvForm">
                @csrf

                <!-- Main Content Area -->
                <div class="p-8">
                    <div class="flex gap-6 items-start">
                        <!-- Drag & Drop Area -->
                        <div class="flex-1 border-r border-gray-200 dark:border-gray-700 pr-6">
                            <div id="dropZone" class="relative border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-12 text-center hover:border-blue-500 dark:hover:border-blue-500 transition-all duration-300 cursor-pointer group h-[400px] flex items-center justify-center">
                                <input type="file" name="csv_file" id="csvFile" required accept=".csv" class="hidden">

                                <div id="uploadPrompt" class="w-full">
                                    <div class="w-20 h-20 mx-auto mb-4 bg-blue-50 dark:bg-blue-900/20 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Drop your CSV file here</h3>
                                    <p class="text-gray-600 dark:text-gray-400 mb-4">or click to browse</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500">Supports: .csv files up to 50MB</p>
                                </div>

                                <div id="fileInfo" class="hidden w-full">
                                    <div class="w-20 h-20 mx-auto mb-4 bg-green-50 dark:bg-green-900/20 rounded-full flex items-center justify-center">
                                        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2" id="fileName"></h3>
                                    <p class="text-gray-600 dark:text-gray-400 mb-2" id="fileSize"></p>
                                    <button type="button" id="changeFile" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                                        Choose a different file
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- File Requirements -->
                        <div class="w-80 space-y-4">
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4 border border-blue-100 dark:border-blue-800">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-sm">
                                        <p class="font-semibold text-blue-800 dark:text-blue-200 mb-1">CSV Requirements</p>
                                        <ul class="list-disc list-inside space-y-1 text-blue-700 dark:text-blue-300">
                                            <li>First row: column headers</li>
                                            <li>Use comma (,) delimiter</li>
                                            <li>UTF-8 encoding</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4 border border-green-100 dark:border-green-800">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <div class="text-sm">
                                        <p class="font-semibold text-green-800 dark:text-green-200 mb-1">Fast Processing</p>
                                        <p class="text-green-700 dark:text-green-300">Bulk import with progress tracking</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 dark:bg-gray-900/50 px-8 py-5 border-t border-gray-200 dark:border-gray-700">
                    <div class="p-4 flex items-center justify-between max-w-7xl mx-auto">
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 bg-red-600 text-white hover:bg-red-700 dark:bg-red-600 dark:hover:bg-red-700 font-medium transition-colors rounded-lg shadow-sm hover:shadow-md">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Cancel
                        </a>

                        <button type="submit" id="submitBtn"
                                disabled
                                class="bg-green-600 hover:bg-green-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 disabled:cursor-not-allowed text-white px-4 py-2 rounded-lg font-semibold shadow-sm hover:shadow-md disabled:shadow-none transform hover:-translate-y-0.5 disabled:transform-none transition-all duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Upload & Import</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Debug Section (remove in production) -->
        <div class="mt-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl">
            <h3 class="text-sm font-semibold text-yellow-800 dark:text-yellow-200 mb-2">Debug Controls</h3>
            <div class="flex flex-wrap gap-2">
                <button type="button" id="testProgressBar" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">
                    Test Progress Bar
                </button>
                <button type="button" id="checkActiveImports" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">
                    Check Active Imports
                </button>
                <button type="button" id="clearStorage" class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                    Clear Storage
                </button>
                <button type="button" onclick="window.testShowProgress?.()" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">
                    Force Show
                </button>
                <button type="button" onclick="window.testHideProgress?.()" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">
                    Force Hide
                </button>
                <button type="button" id="cancelCurrentImport" class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                    Cancel Current Import
                </button>
                <button type="button" id="directShow" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">
                    Direct Show
                </button>
                <button type="button" id="showTestProgress" class="bg-gray-500 text-white px-3 py-1 rounded text-sm">
                    Show Test Progress
                </button>
            </div>
            <div class="mt-2 text-xs text-yellow-700 dark:text-yellow-300">
                Open browser console (F12) to see debug messages. Try "Show Test Progress" to test visibility.
            </div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
        <div class="mt-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="text-red-800 dark:text-red-200 font-medium mb-2">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-red-700 dark:text-red-300">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('csvFile');
    const uploadPrompt = document.getElementById('uploadPrompt');
    const fileInfo = document.getElementById('fileInfo');
    const submitBtn = document.getElementById('submitBtn');
    const changeFileBtn = document.getElementById('changeFile');
    const csvForm = document.getElementById('csvForm');

    // Click to upload
    dropZone.addEventListener('click', () => fileInput.click());

    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Highlight drop zone when dragging over it
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/20');
        });
    });

    // Handle dropped files
    dropZone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files.length) {
            fileInput.files = files;
            handleFile(files[0]);
        }
    });

    // Handle selected files
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            handleFile(e.target.files[0]);
        }
    });

    // Change file button
    changeFileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.value = '';
        uploadPrompt.classList.remove('hidden');
        fileInfo.classList.add('hidden');
        submitBtn.disabled = true;
    });

    // Handle form submission with AJAX
    csvForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(csvForm);
        const fileName = fileInput.files[0]?.name;

        // Disable submit button and show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            <span>Uploading...</span>
        `;

        try {
            const response = await fetch(csvForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (result.success) {
                console.log('Upload successful, import job ID:', result.import_job_id);

                // Start tracking progress
                if (window.globalProgressTracker) {
                    console.log('Global progress tracker found, starting tracking...');
                    window.globalProgressTracker.trackImport(result.import_job_id, fileName);
                } else {
                    console.error('Global progress tracker not found!');
                }

                // Show success message
                showMessage(result.message, 'success');

                // Reset form
                resetForm();

            } else {
                showMessage(result.message || 'Upload failed', 'error');
            }

        } catch (error) {
            console.error('Upload error:', error);
            showMessage('Upload failed. Please try again.', 'error');
        } finally {
            // Reset submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Upload & Import</span>
            `;
        }
    });

    function handleFile(file) {
        const fileName = file.name;
        const fileSize = (file.size / 1024 / 1024).toFixed(2);

        document.getElementById('fileName').textContent = fileName;
        document.getElementById('fileSize').textContent = `Size: ${fileSize} MB`;

        uploadPrompt.classList.add('hidden');
        fileInfo.classList.remove('hidden');
        submitBtn.disabled = false;
    }

    function resetForm() {
        fileInput.value = '';
        uploadPrompt.classList.remove('hidden');
        fileInfo.classList.add('hidden');
        submitBtn.disabled = true;
    }

    function showMessage(message, type) {
        // Remove existing messages
        const existingMessages = document.querySelectorAll('.upload-message');
        existingMessages.forEach(msg => msg.remove());

        // Create new message
        const messageDiv = document.createElement('div');
        messageDiv.className = `upload-message mt-6 p-4 rounded-xl border ${
            type === 'success'
                ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-800 dark:text-green-200'
                : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-800 dark:text-red-200'
        }`;

        messageDiv.innerHTML = `
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${type === 'success'
                        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'
                    }
                </svg>
                <p class="font-medium">${message}</p>
            </div>
        `;

        // Insert after the main card
        const mainCard = document.querySelector('.bg-white.dark\\:bg-gray-800.rounded-2xl');
        mainCard.parentNode.insertBefore(messageDiv, mainCard.nextSibling);

        // Auto-remove success messages after 5 seconds
        if (type === 'success') {
            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }
    }

    // Debug button handlers
    document.getElementById('testProgressBar')?.addEventListener('click', () => {
        console.log('Test progress bar button clicked');
        if (window.globalProgressTracker) {
            console.log('Manually showing progress bar');
            window.globalProgressTracker.show();

            // Simulate progress updates
            let progress = 0;
            const interval = setInterval(() => {
                progress += 10;
                if (window.globalProgressTracker.progressBar) {
                    window.globalProgressTracker.progressBar.style.width = `${progress}%`;
                    window.globalProgressTracker.progressPercentage.textContent = `${progress}%`;
                    window.globalProgressTracker.progressRows.textContent = `${progress} / 100 rows`;
                }

                if (progress >= 100) {
                    clearInterval(interval);
                }
            }, 500);
        } else {
            console.error('Global progress tracker not available');
        }
    });

    document.getElementById('checkActiveImports')?.addEventListener('click', async () => {
        console.log('Check active imports button clicked');
        if (window.globalProgressTracker) {
            await window.globalProgressTracker.checkActiveImports();
        }
    });

    document.getElementById('clearStorage')?.addEventListener('click', () => {
        console.log('Clear storage button clicked');
        localStorage.removeItem('activeImportId');
        console.log('Storage cleared');
    });

    document.getElementById('cancelCurrentImport')?.addEventListener('click', async () => {
        console.log('Cancel current import button clicked');
        if (window.globalProgressTracker && window.globalProgressTracker.currentImportId) {
            await window.globalProgressTracker.cancelImport(window.globalProgressTracker.currentImportId);
        } else {
            console.log('No active import to cancel');
        }
    });

    // Direct show button - bypasses all logic
    document.getElementById('directShow')?.addEventListener('click', () => {
        console.log('Direct show button clicked');
        const container = document.getElementById('globalProgressContainer');
        if (container) {
            console.log('Found container, forcing visibility...');

            // Remove hidden class
            container.classList.remove('hidden');

            // Force display with inline styles
            container.style.display = 'block';
            container.style.visibility = 'visible';
            container.style.opacity = '1';
            container.style.position = 'fixed';
            container.style.bottom = '16px';
            container.style.right = '16px';
            container.style.zIndex = '9999';

            console.log('Container should now be visible');
            console.log('Container classes:', container.className);
            console.log('Container style:', container.style.cssText);

            // Update content for testing
            const fileName = container.querySelector('#progressFileName');
            const percentage = container.querySelector('#progressPercentage');
            const progressBar = container.querySelector('#progressBar');
            const status = container.querySelector('#progressStatus');
            const rows = container.querySelector('#progressRows');

            if (fileName) fileName.textContent = 'test-file.csv';
            if (percentage) percentage.textContent = '75%';
            if (progressBar) progressBar.style.width = '75%';
            if (status) status.textContent = 'Testing...';
            if (rows) rows.textContent = '75 / 100 rows';

            console.log('Updated progress bar content for testing');
        } else {
            console.error('Progress container not found!');
        }
    });

    // Show test progress button
    document.getElementById('showTestProgress')?.addEventListener('click', () => {
        console.log('Show test progress button clicked');
        const container = document.getElementById('globalProgressContainer');
        if (container) {
            // Force show the container
            container.style.display = 'block';

            // Update all elements with test data
            const fileName = container.querySelector('#progressFileName');
            const percentage = container.querySelector('#progressPercentage');
            const progressBar = container.querySelector('#progressBar');
            const status = container.querySelector('#progressStatus');
            const rows = container.querySelector('#progressRows');
            const currentRow = container.querySelector('#currentRowInfo');

            if (fileName) fileName.textContent = 'test-data.csv';
            if (percentage) percentage.textContent = '45%';
            if (progressBar) progressBar.style.width = '45%';
            if (status) status.textContent = 'Processing...';
            if (rows) rows.textContent = '45 / 100 rows';
            if (currentRow) currentRow.textContent = 'Row: 45';

            console.log('Test progress bar should now be visible with 45% progress');

            // Simulate progress updates
            let progress = 45;
            const interval = setInterval(() => {
                progress += 5;
                if (progress > 100) progress = 100;

                if (percentage) percentage.textContent = `${progress}%`;
                if (progressBar) progressBar.style.width = `${progress}%`;
                if (rows) rows.textContent = `${progress} / 100 rows`;
                if (currentRow) currentRow.textContent = `Row: ${progress}`;

                if (progress >= 100) {
                    clearInterval(interval);
                    if (status) status.textContent = 'Completed';
                    // Show success message
                    const success = container.querySelector('#progressSuccess');
                    if (success) success.style.display = 'block';
                }
            }, 500);
        } else {
            console.error('Progress container not found!');
        }
    });
</script>
@endsection
