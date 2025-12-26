@extends('layouts.app')

@section('content')
<div class="py-4 px-4 sm:px-6 lg:px-8">     {{-- bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800  --}}
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Image Upload</h1>
            <p class="text-gray-600 dark:text-gray-400">Upload high-quality images with ease</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <form id="imageForm" enctype="multipart/form-data">
                @csrf

                <!-- Main Content Area -->
                <div class="p-8">
                    <div class="flex gap-6 items-start">
                        <!-- Drag & Drop Area -->
                        <div class="flex-1">
                            <div id="dropZone" class="relative border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-12 text-center hover:border-green-500 dark:hover:border-green-500 transition-all duration-300 cursor-pointer group h-[400px] flex items-center justify-center">
                                <input type="file" name="image" id="imageFile" required accept="image/*" class="hidden">

                                <div id="uploadPrompt" class="w-full border border-gray-300 rounded-xl">
                                    <div class="w-20 h-20 mx-auto mb-4 bg-green-50 dark:bg-green-900/20 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Drop your image here</h3>
                                    <p class="text-gray-600 dark:text-gray-400 mb-4">or click to browse</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-500">Supports: JPG, PNG, GIF, WebP up to 10MB</p>
                                </div>

                                <div id="imagePreview" class="hidden w-full h-full flex flex-col items-center justify-center">
                                    <div class="relative w-full h-full flex items-center justify-center" style="width: 33%">
                                        <img id="previewImg" src="" alt="Preview" class="max-w-full max-h-full object-contain rounded-xl shadow-lg">
                                        <button type="button" id="removeImage" class="absolute top-2 right-2 w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg transition-colors" style="background: #ff000040">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="mt-4 text-center">
                                        <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1" id="fileName"></h3>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm" id="fileSize"></p>
                                        <p class="text-gray-500 dark:text-gray-500 text-sm mt-1" id="fileDimensions"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Loading Progress -->
                            <div id="loadingProgress" class="hidden w-full mt-4">
                                <div class="text-center">
                                    <div class="w-20 h-20 mx-auto mb-4 bg-green-50 dark:bg-green-900/20 rounded-full flex items-center justify-center">
                                        <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading" class="w-10 h-10">
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Generating Preview</h3>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Tips -->
                        <div class="w-80 space-y-4">
                            <div class="mt-3 bg-green-50 dark:bg-green-900/20 rounded-xl p-4 border border-green-100 dark:border-green-800">
                                <div class="flex items-start py-3">
                                    <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="text-sm">
                                        <p class="font-semibold text-green-800 dark:text-green-200 mb-1">Best Quality</p>
                                        <p class="text-green-700 dark:text-green-300">Upload high-resolution images for best results</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4 border border-blue-100 dark:border-blue-800">
                                <div class="flex items-start py-3">
                                    <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <div class="text-sm">
                                        <p class="font-semibold text-blue-800 dark:text-blue-200 mb-1">Fast Processing</p>
                                        <p class="text-blue-700 dark:text-blue-300">Optimized compression & quick uploads</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 dark:bg-gray-900/50 px-8 py-5 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between max-w-7xl mx-auto p-4">
                        <a href="{{ route('dashboard') }}"
                            class="btn btn-danger inline-flex items-center px-4 py-2 bg-red-600 text-white hover:bg-red-700 dark:bg-red-600 dark:hover:bg-red-700 font-medium transition-colors rounded-lg shadow-sm hover:shadow-md">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Cancel
                        </a>

                        <button id="submitBtn"
                                disabled
                                class="bg-green-600 hover:bg-green-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 disabled:cursor-not-allowed text-white px-4 py-2 rounded-lg font-semibold shadow-sm hover:shadow-md disabled:shadow-none transform hover:-translate-y-0.5 disabled:transform-none transition-all duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Upload Image</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="mt-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-green-800 dark:text-green-200 font-medium">{{ session('success') }}</p>
            </div>
        </div>
        @endif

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

<!-- Processing Modal -->
<div id="processingModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-y-auto flex mt-8">

    <div class="bg-white w-[500px] max-h-[80vh] overflow-y-auto p-6 rounded-lg shadow-xl my-8">
        <h2 class="text-xl font-bold mb-3">Processing Image</h2>

        <p id="processStatus" class="text-gray-600 mb-4">
            Uploading...
        </p>

        <!-- Resume indicator -->
        <div id="resumeIndicator" class="hidden mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span class="text-blue-700 font-medium">Resuming previous upload...</span>
            </div>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-4 mb-4">
            <div id="progressBar"
                 class="bg-gradient-to-r from-green-500 to-green-600 h-4 rounded-full w-0 transition-all duration-300 flex items-center justify-end pr-2">
                <span id="progressText" class="text-xs text-white font-medium"></span>
            </div>
        </div>

        {{-- <img id="previewImage"
             class="hidden mt-4 rounded-lg border max-w-full h-auto" /> --}}
        <span id="previewImage"></span>

        <!-- Statistics will be inserted here -->

        <p id="errorText" class="hidden text-red-600 text-sm mt-3 p-3 bg-red-50 border border-red-200 rounded"></p>

        <div class="flex justify-center items-center mt-6">
            <button id="closeModal" onclick="closeModalAndReload()"
                    class="hidden bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                Close & Continue
            </button>

            <button id="retryBtn"
                    onclick="retryImage()"
                    class="hidden bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                Retry Processing
            </button>
        </div>
    </div>
</div>


<script>
let pollingInterval;

// Modal Functions
function openModal() {
    document.getElementById('processingModal').classList.remove('hidden');
    document.getElementById('processingModal').classList.add('flex');
    document.getElementById('processStatus').textContent = 'Uploading...';
    document.getElementById('progressBar').style.width = '0%';
    // document.getElementById('previewImage').classList.add('hidden');
    document.getElementById('errorText').classList.add('hidden');
    document.getElementById('retryBtn').classList.add('hidden');
    document.getElementById('resumeIndicator').classList.add('hidden');
}

function closeModal() {
    document.getElementById('processingModal').classList.add('hidden');
    document.getElementById('processingModal').classList.remove('flex');
    if (pollingInterval) {
        clearInterval(pollingInterval);
    }
    // Remove any existing statistics
    const existingStats = document.getElementById('processingStats');
    if (existingStats) {
        existingStats.remove();
    }
}

function closeModalAndReload() {
    closeModal();
    window.location.reload();
}

async function startPolling(imageId) {
    let progress = 0;
    let lastStatus = '';
    let statisticsShown = false; // Flag to prevent duplicate statistics

    pollingInterval = setInterval(async () => {
        try {
            const res = await fetch(`/image-status/${imageId}`);
            const data = await res.json();

            // Update progress
            if (data.progress !== undefined) {
                progress = data.progress;
                const progressBar = document.getElementById('progressBar');
                const progressText = document.getElementById('progressText');
                progressBar.style.width = progress + '%';
                progressText.textContent = progress > 10 ? progress + '%' : '';
            }

            // Update status message with more detailed info
            let statusMessage = '';
            if (data.status === 'processing') {
                if (progress < 15) {
                    statusMessage = 'Initializing image processing...';
                } else if (progress < 40) {
                    statusMessage = 'Creating thumbnail...';
                } else if (progress < 70) {
                    statusMessage = 'Generating medium size...';
                } else if (progress < 95) {
                    statusMessage = 'Creating large variant...';
                } else {
                    statusMessage = 'Finalizing...';
                }
                statusMessage += ` (${progress}%)`;
            } else {
                statusMessage = data.status || 'Processing...';
            }

            document.getElementById('processStatus').textContent = statusMessage;

            // Check if completed
            if (data.status === 'completed') {
                clearInterval(pollingInterval);
                document.getElementById('progressBar').style.width = '100%';
                document.getElementById('progressText').textContent = '100%';
                document.getElementById('processStatus').textContent = 'Processing Complete!';

                // Show preview if available
                if (data.image_url) {
                    // const previewImage = document.getElementById('previewImage');
                    // previewImage.src = data.image_url;
                    // previewImage.classList.remove('hidden');
                }

                // Show statistics if available and not already shown
                if (data.statistics && !statisticsShown) {
                    showProcessingStatistics(data.statistics);
                    statisticsShown = true;
                }

                // No auto-hide - user must click close button to continue
            }

            // Check if failed
            if (data.status === 'failed') {
                clearInterval(pollingInterval);
                document.getElementById('processStatus').textContent = 'Processing Failed';
                document.getElementById('errorText').textContent = data.error || 'An error occurred';
                document.getElementById('errorText').classList.remove('hidden');
                document.getElementById('retryBtn').classList.remove('hidden');
            }
        } catch (error) {
            console.error('Polling error:', error);
        }
    }, 500); // Poll every 500ms for more responsive updates
}

function retryImage() {
    closeModal();
    document.getElementById('imageForm').requestSubmit();
}

// Show processing statistics
function showProcessingStatistics(stats) {
    // Remove any existing statistics to prevent duplicates
    const existingStats = document.getElementById('processingStats');
    if (existingStats) {
        existingStats.remove();
    }

    const statisticsHtml = `
        <div id="processingStats" class="mt-4bg-gradient-to-r from-green-50 to-emerald-50 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold text-green-800">🎉 Processing Complete!</h3>
            </div>

            <!-- File Information -->
            <div class="mb-4 p-3 bg-white rounded-lg border border-green-100">
                <h4 class="font-semibold text-gray-800 mb-2">📁 File Information</h4>
                <div class="grid grid-cols-2 gap-3 text-sm space-y-2">
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">File Name:</span>
                        <span class="text-gray-600 block truncate">${stats.file_name}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-gray-700">Original Size:</span>
                        <span class="text-gray-600">${formatFileSize(stats.original_size)}</span>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <!-- Processing Results -->
                <div class="flex-1 mb-4 p-3 bg-white rounded-lg border border-green-100">
                    <h4 class="font-semibold text-gray-800 mb-2">⚡ Processing Results</h4>
                    <div class="grid grid-cols-2 gap-3 text-sm space-y-2" style="line-height: 1rem;">
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Processing Time:</span>
                            <span class="text-gray-600">${stats.processing_time}s</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Variants Created:</span>
                            <span class="text-gray-600">${stats.variants_count}/3</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Success Rate:</span>
                            <span class="text-green-600 font-semibold">${stats.success_rate}%</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-gray-700">Completed At:</span>
                            <span class="text-gray-600">${new Date(stats.completed_at).toLocaleTimeString()}</span>
                        </div>
                    </div>
                </div>

                <!-- File Sizes Breakdown -->
                <div class="flex-1 mb-4 p-3 bg-white rounded-lg border border-green-100">
                    <h4 class="font-semibold text-gray-800 mb-2">📊 File Sizes</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-700">Original:</span>
                            <span class="text-gray-600 font-medium">${formatFileSize(stats.file_sizes.original)}</span>
                        </div>
                        ${stats.variants_created.thumbnail ? `
                        <div class="flex justify-between">
                            <span class="text-gray-700">Thumbnail:</span>
                            <span class="text-gray-600">${formatFileSize(stats.file_sizes.thumbnail)}</span>
                        </div>` : ''}
                        ${stats.variants_created.medium ? `
                        <div class="flex justify-between">
                            <span class="text-gray-700">Medium:</span>
                            <span class="text-gray-600">${formatFileSize(stats.file_sizes.medium)}</span>
                        </div>` : ''}
                        ${stats.variants_created.large ? `
                        <div class="flex justify-between">
                            <span class="text-gray-700">Large:</span>
                            <span class="text-gray-600">${formatFileSize(stats.file_sizes.large)}</span>
                        </div>` : ''}
                        <hr class="border-gray-200">
                        <div class="flex justify-between font-medium">
                            <span class="text-gray-700">Total Variants:</span>
                            <span class="text-gray-800">${formatFileSize(stats.file_sizes.total_variants)}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Optimization Results -->
            <div class="mb-4 p-3 bg-white rounded-lg border border-green-100">
                <h4 class="font-semibold text-gray-800 mb-2">🎯 Optimization Results</h4>
                <div class="text-sm flex gap-8">
                    <div>
                        <span class="font-medium text-gray-700">Space Saved:</span>
                        <span class="text-green-600 font-semibold">${stats.space_saved > 0 ? formatFileSize(stats.space_saved) : 'N/A'}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Compression:</span>
                        <span class="text-green-600 font-semibold">${stats.compression_ratio > 0 ? stats.compression_ratio + '%' : 'N/A'}</span>
                    </div>
                </div>
            </div>

            <!-- Generated Variants -->
            <div class="p-3 bg-white rounded-lg border border-green-100">
                <h4 class="font-semibold text-gray-800 mb-2">✨ Generated Variants</h4>
                <div class="flex flex-wrap gap-2">
                    ${stats.variants_created.thumbnail ? '<span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">📱 Thumbnail (150px)</span>' : ''}
                    ${stats.variants_created.medium ? '<span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">🖥️ Medium (500px)</span>' : ''}
                    ${stats.variants_created.large ? '<span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">🖼️ Large (1000px)</span>' : ''}
                </div>
            </div>
        </div>
    `;

    // Insert statistics after the preview image
    const previewImage = document.getElementById('previewImage');
    previewImage.insertAdjacentHTML('afterend', statisticsHtml);
    document.querySelector('#processingModal h2').style.display = 'none';
    document.getElementById('processStatus').style.display = 'none';
    document.getElementById('progressBar').parentElement.style.display = 'none';
    document.getElementById('closeModal').classList.remove('hidden');
}

// Format file size helper
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Resumable Chunked Upload Implementation
class ChunkedUploader {
    constructor(file, chunkSize = 1024 * 1024) { // 1MB chunks
        this.file = file;
        this.chunkSize = chunkSize;
        this.totalChunks = Math.ceil(file.size / chunkSize);
        this.uploadedChunks = 0;
        this.sessionId = null;
        this.uploadedChunkIndexes = [];
        this.fileHash = null;
        this.isResume = false;
    }

    // Generate file hash for resumable uploads
    async generateFileHash() {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = async (e) => {
                const arrayBuffer = e.target.result;
                const hashBuffer = await crypto.subtle.digest('SHA-256', arrayBuffer);
                const hashArray = Array.from(new Uint8Array(hashBuffer));
                const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
                resolve(hashHex);
            };
            reader.readAsArrayBuffer(this.file);
        });
    }

    async startUpload() {
        try {
            // Generate file hash for resumable uploads
            this.fileHash = await this.generateFileHash();

            // Start upload session
            const sessionResponse = await fetch('/upload/start', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    file_name: this.file.name,
                    file_size: this.file.size,
                    total_chunks: this.totalChunks,
                    file_hash: this.fileHash
                })
            });

            if (!sessionResponse.ok) {
                throw new Error('Failed to start upload session');
            }

            const sessionData = await sessionResponse.json();
            this.sessionId = sessionData.session_id;
            this.uploadedChunks = sessionData.uploaded_chunks;
            this.uploadedChunkIndexes = sessionData.uploaded_chunk_indexes || [];
            this.isResume = sessionData.is_resume;

            if (this.isResume) {
                // Show resume indicator
                document.getElementById('resumeIndicator').classList.remove('hidden');
                this.updateProgress(
                    Math.round((this.uploadedChunks / this.totalChunks) * 100),
                    `Resuming upload... ${this.uploadedChunks}/${this.totalChunks} chunks already uploaded`
                );
            }

            // Upload remaining chunks
            await this.uploadChunks();

            // Finish upload and return result
            return await this.finishUpload();

        } catch (error) {
            console.error('Upload error:', error);
            throw error;
        }
    }

    async uploadChunks() {
        for (let i = 0; i < this.totalChunks; i++) {
            // Skip already uploaded chunks (for resume functionality)
            if (this.uploadedChunkIndexes.includes(i)) {
                continue;
            }

            const start = i * this.chunkSize;
            const end = Math.min(start + this.chunkSize, this.file.size);
            const chunk = this.file.slice(start, end);

            const formData = new FormData();
            formData.append('session_id', this.sessionId);
            formData.append('chunk_index', i);
            formData.append('chunk', chunk);

            const response = await fetch('/upload/chunk', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            if (!response.ok) {
                throw new Error(`Failed to upload chunk ${i + 1}`);
            }

            const data = await response.json();
            this.uploadedChunks = data.uploaded_chunks;

            // Update progress
            const progress = Math.round((this.uploadedChunks / this.totalChunks) * 100);
            const message = data.message === 'Chunk already uploaded (resumed)'
                ? `Resuming... chunk ${i + 1}/${this.totalChunks} (already uploaded)`
                : `Uploading chunk ${this.uploadedChunks}/${this.totalChunks}`;

            this.updateProgress(progress, message);
        }
    }

    async finishUpload() {
        const response = await fetch('/upload/finish', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                session_id: this.sessionId
            })
        });

        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.message || 'Failed to finish upload');
        }

        return await response.json();
    }

    updateProgress(percentage, message) {
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        progressBar.style.width = percentage + '%';
        progressText.textContent = percentage > 10 ? percentage + '%' : '';
        document.getElementById('processStatus').textContent = message;
    }
}

// Form Submission with Chunked Upload
document.getElementById('imageForm').addEventListener('submit', async e => {
    e.preventDefault();

    const fileInput = document.getElementById('imageFile');
    const file = fileInput.files[0];

    if (!file) {
        alert('Please select a file');
        return;
    }

    openModal();

    try {
        const uploader = new ChunkedUploader(file);

        // Start chunked upload
        const result = await uploader.startUpload();

        // Upload completed successfully
        document.getElementById('progressBar').style.width = '100%';
        document.getElementById('processStatus').textContent = 'Upload Complete! Processing image...';

        // Start polling for image processing status if image_id is returned
        if (result.image_id) {
            startPolling(result.image_id);
        } else {
            // Close modal after 2 seconds if no processing needed
            setTimeout(() => {
                closeModal();
                window.location.reload();
            }, 2000);
        }

    } catch (error) {
        console.error('Upload failed:', error);
        document.getElementById('processStatus').textContent = 'Upload Failed';
        document.getElementById('errorText').textContent = error.message;
        document.getElementById('errorText').classList.remove('hidden');
        document.getElementById('retryBtn').classList.remove('hidden');
    }
});

// Drag & Drop Elements
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('imageFile');
const uploadPrompt = document.getElementById('uploadPrompt');
const imagePreview = document.getElementById('imagePreview');
const previewImg = document.getElementById('previewImg');
    const submitBtn = document.getElementById('submitBtn');
    const removeImageBtn = document.getElementById('removeImage');

    // Click to upload
    dropZone.addEventListener('click', (e) => {
        if (!e.target.closest('#removeImage')) {
            fileInput.click();
        }
    });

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
            dropZone.classList.add('border-green-500', 'bg-green-50', 'dark:bg-green-900/20');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener('eventName', () => {
            dropZone.classList.remove('border-green-500', 'bg-green-50', 'dark:bg-green-900/20');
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

    // Remove image button
    removeImageBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.value = '';
        uploadPrompt.classList.remove('hidden');
        imagePreview.classList.add('hidden');
        document.getElementById('loadingProgress').classList.add('hidden');
        submitBtn.disabled = true;
        previewImg.src = '';
    });

    // Handle File Preview
    function handleFile(file) {
        // Check if file is an image
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file');
            return;
        }

        const fileName = file.name;
        const fileSize = (file.size / 1024 / 1024).toFixed(2);

        // Show loading state
        uploadPrompt.classList.add('hidden');
        imagePreview.classList.add('hidden');
        document.getElementById('loadingProgress').classList.remove('hidden');

        // Create image preview with real progress tracking
        const reader = new FileReader();

        reader.onload = (e) => {
            previewImg.src = e.target.result;

            // Get image dimensions
            const img = new Image();
            img.onload = function() {
                document.getElementById('fileDimensions').textContent = `Dimensions: ${this.width} × ${this.height}px`;

                // Show preview after image is fully loaded
                setTimeout(() => {
                    document.getElementById('loadingProgress').classList.add('hidden');
                    imagePreview.classList.remove('hidden');
                    submitBtn.disabled = false;
                }, 300);
            };
            img.src = e.target.result;
        };

        reader.onerror = () => {
            alert('Error reading file');
            document.getElementById('loadingProgress').classList.add('hidden');
            uploadPrompt.classList.remove('hidden');
        };

        reader.readAsDataURL(file);

        document.getElementById('fileName').textContent = fileName;
        document.getElementById('fileSize').textContent = `Size: ${fileSize} MB`;
    }
</script>
@endsection
