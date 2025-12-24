import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();



async function uploadLargeFile(file) {
    const chunkSize = 2 * 1024 * 1024; // 2MB
    const totalChunks = Math.ceil(file.size / chunkSize);

    // Start session
    const startRes = await fetch('/upload/start', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            file_name: file.name,
            file_size: file.size,
            total_chunks: totalChunks
        })
    });

    const { session_id } = await startRes.json();

    for (let i = 0; i < totalChunks; i++) {
        const chunk = file.slice(
            i * chunkSize,
            (i + 1) * chunkSize
        );

        const formData = new FormData();
        formData.append('session_id', session_id);
        formData.append('chunk_index', i);
        formData.append('chunk', chunk);

        await fetch('/upload/chunk', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        console.log(`Uploaded chunk ${i + 1}/${totalChunks}`);
    }

    await fetch('/upload/finish', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ session_id })
    });

    alert('Upload completed');
}


let pollInterval = null;

function openModal() {
    document.getElementById('processingModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('processingModal').classList.add('hidden');
    clearInterval(pollInterval);
}

/* function startPolling(imageId) {
    pollInterval = setInterval(async () => {
        const res = await fetch(`/image-status/${imageId}`);
        const data = await res.json();

        const statusText = document.getElementById('processStatus');
        const progressBar = document.getElementById('progressBar');

        if (data.status === 'pending') {
            statusText.innerText = 'Queued...';
            progressBar.style.width = '20%';
        }

        if (data.status === 'processing') {
            statusText.innerText = 'Processing image variants...';
            progressBar.style.width = '60%';
        }

        if (data.status === 'completed') {
            statusText.innerText = 'Completed 🎉';
            progressBar.style.width = '100%';

            if (data.thumbnail) {
                const img = document.getElementById('previewImage');
                img.src = data.thumbnail;
                img.classList.remove('hidden');
            }

            clearInterval(pollInterval);
        }
    }, 2000);
} */



let currentImageId = null;

function startPolling(imageId) {
    currentImageId = imageId;

    pollInterval = setInterval(async () => {
        const res = await fetch(`/image-status/${imageId}`);
        const data = await res.json();

        document.getElementById('processStatus').innerText =
            data.status.toUpperCase();

        document.getElementById('progressBar').style.width =
            data.progress + '%';

        // SUCCESS
        if (data.status === 'completed') {
            clearInterval(pollInterval);
            if (data.thumbnail) {
                const img = document.getElementById('previewImage');
                img.src = data.thumbnail;
                img.classList.remove('hidden');
            }
        }

        // FAILURE
        if (data.status === 'failed') {
            clearInterval(pollInterval);

            document.getElementById('errorText').innerText =
                data.error ?? 'Processing failed';

            document.getElementById('errorText').classList.remove('hidden');
            document.getElementById('retryBtn').classList.remove('hidden');
        }

    }, 2000);
}

async function retryImage() {
    document.getElementById('retryBtn').classList.add('hidden');
    document.getElementById('errorText').classList.add('hidden');

    await fetch(`/image-retry/${currentImageId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]').content
        }
    });

    startPolling(currentImageId);
}