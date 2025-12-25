<!-- Simple Working Progress Bar -->
<div id="globalProgressContainer" style="position: fixed; bottom: 20px; right: 20px; z-index: 99999; display: none; width: 320px; background: white; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 16px; font-family: system-ui, -apple-system, sans-serif;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <div style="width: 12px; height: 12px; background: #3b82f6; border-radius: 50%; animation: pulse 2s infinite;"></div>
            <span style="font-size: 14px; font-weight: 600; color: #1f2937;">Importing CSV</span>
        </div>
        <button id="closeProgress" style="background: none; border: none; color: #6b7280; cursor: pointer; font-size: 18px; padding: 4px;">&times;</button>
    </div>

    <div style="margin-bottom: 12px;">
        <div style="display: flex; justify-content: space-between; font-size: 12px; color: #6b7280; margin-bottom: 4px;">
            <span id="progressFileName">filename.csv</span>
            <span id="progressPercentage">0%</span>
        </div>
        <div style="width: 100%; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
            <div id="progressBar" style="height: 100%; background: #3b82f6; border-radius: 4px; transition: width 0.3s ease; width: 0%;"></div>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; font-size: 12px; color: #6b7280; margin-bottom: 12px;">
        <span id="progressStatus">Processing...</span>
        <span id="progressRows">0 / 0 rows</span>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <span id="currentRowInfo" style="font-size: 11px; color: #9ca3af;">Row: -</span>
        <div id="progressActions" style="display: flex; gap: 8px;">
            <button id="cancelImport" style="background: #ef4444; color: white; border: none; padding: 4px 12px; border-radius: 4px; font-size: 11px; cursor: pointer;">Cancel</button>
        </div>
    </div>

    <!-- Success State -->
    <div id="progressSuccess" style="display: none; margin-top: 12px; padding: 8px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 4px; color: #166534; font-size: 12px;">
        ✓ Import completed successfully!
        <div id="importStats" style="margin-top: 6px; font-size: 11px;">
            <div>📊 Total: <span id="statsTotalRows">0</span> | ✅ Success: <span id="statsProcessedRows">0</span> | ❌ Failed: <span id="statsFailedRows">0</span></div>
            <div>⏱️ Duration: <span id="statsDuration">0s</span> | ⚡ Speed: <span id="statsSpeed">0</span> rows/sec</div>
        </div>
    </div>

    <!-- Error State -->
    <div id="progressError" style="display: none; margin-top: 12px; padding: 8px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 4px; color: #dc2626; font-size: 12px;">
        <span id="progressErrorMessage">Import failed</span>
    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
</style>

<script>
class GlobalProgressTracker {
    constructor() {
        this.container = document.getElementById('globalProgressContainer');
        this.progressBar = document.getElementById('progressBar');
        this.progressPercentage = document.getElementById('progressPercentage');
        this.progressFileName = document.getElementById('progressFileName');
        this.progressStatus = document.getElementById('progressStatus');
        this.progressRows = document.getElementById('progressRows');
        this.currentRowInfo = document.getElementById('currentRowInfo');
        this.progressSuccess = document.getElementById('progressSuccess');
        this.progressError = document.getElementById('progressError');
        this.progressErrorMessage = document.getElementById('progressErrorMessage');
        this.closeBtn = document.getElementById('closeProgress');
        this.cancelBtn = document.getElementById('cancelImport');
        this.progressActions = document.getElementById('progressActions');

        this.pollInterval = null;
        this.currentImportId = null;
        this.importStartTime = null;

        this.init();
    }

    init() {
        console.log('GlobalProgressTracker initialized');

        this.checkActiveImports();

        this.closeBtn?.addEventListener('click', () => {
            this.hide();
            this.stopPolling();
            localStorage.removeItem('activeImportId');
        });

        this.cancelBtn?.addEventListener('click', async () => {
            if (this.currentImportId) {
                await this.cancelImport(this.currentImportId);
            }
        });

        const storedImportId = localStorage.getItem('activeImportId');
        if (storedImportId) {
            this.trackImport(storedImportId);
        }
    }

    async checkActiveImports() {
        try {
            const response = await fetch('/csv-import/active', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            if (response.ok) {
                const imports = await response.json();
                if (imports.length > 0) {
                    const latestImport = imports[0];
                    this.trackImport(latestImport.id);
                }
            }
        } catch (error) {
            console.error('Error checking active imports:', error);
        }
    }

    trackImport(importId, fileName = null) {
        console.log('Tracking import:', importId);
        this.currentImportId = importId;
        this.importStartTime = new Date();
        localStorage.setItem('activeImportId', importId);

        if (fileName) {
            this.progressFileName.textContent = fileName;
        }

        this.show();
        this.startPolling(importId);
    }

    async startPolling(importId) {
        this.stopPolling();

        let pollCount = 0;
        let stuckCount = 0;
        const maxPolls = 150;
        const maxStuckPolls = 10;

        this.pollInterval = setInterval(async () => {
            pollCount++;

            try {
                const response = await fetch(`/csv-import/progress/${importId}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    console.log('Progress update:', data);

                    if (data.status === 'pending' && data.total_rows === 0) {
                        stuckCount++;
                        if (stuckCount >= maxStuckPolls) {
                            this.showStuckJobWarning();
                            return;
                        }
                    } else {
                        stuckCount = 0;
                    }

                    this.updateProgress(data);

                    if (data.status === 'completed' || data.status === 'failed') {
                        this.stopPolling();
                        localStorage.removeItem('activeImportId');
                        this.currentImportId = null;

                        if (data.status === 'completed') {
                            setTimeout(() => this.hide(), 100000); // Hide after 10 seconds
                        }
                    }
                } else if (response.status === 404) {
                    this.stopPolling();
                    localStorage.removeItem('activeImportId');
                    this.currentImportId = null;
                    this.hide();
                }
            } catch (error) {
                console.error('Error polling progress:', error);
            }

            if (pollCount > maxPolls) {
                this.stopPolling();
                localStorage.removeItem('activeImportId');
                this.currentImportId = null;
                this.showTimeoutError();
            }
        }, 2000);
    }

    updateProgress(data) {
        this.progressFileName.textContent = data.file_name;

        const percentage = data.progress_percentage || 0;
        this.progressBar.style.width = `${percentage}%`;
        this.progressPercentage.textContent = `${percentage}%`;

        this.progressRows.textContent = `${data.processed_rows} / ${data.total_rows} rows`;

        if (data.processed_rows > 0) {
            this.currentRowInfo.textContent = `Row: ${data.processed_rows}`;
        } else {
            this.currentRowInfo.textContent = 'Row: -';
        }

        let statusText = '';
        switch (data.status) {
            case 'pending':
                statusText = 'Preparing...';
                break;
            case 'processing':
                statusText = 'Processing...';
                break;
            case 'completed':
                statusText = 'Completed';
                this.showCompletionStats(data);
                break;
            case 'failed':
                statusText = 'Failed';
                break;
            default:
                statusText = data.status;
        }
        this.progressStatus.textContent = statusText;

        if (data.status === 'pending' || data.status === 'processing') {
            this.progressActions.style.display = 'flex';
        } else {
            this.progressActions.style.display = 'none';
        }

        this.progressSuccess.style.display = 'none';
        this.progressError.style.display = 'none';

        if (data.status === 'completed') {
            this.progressSuccess.style.display = 'block';
        } else if (data.status === 'failed') {
            this.progressError.style.display = 'block';
            this.progressErrorMessage.textContent = data.error_message || 'Import failed';
        }
    }

    showCompletionStats(data) {
        const duration = this.importStartTime ?
            Math.round((new Date() - this.importStartTime) / 1000) : 0;
        const speed = duration > 0 ?
            Math.round(data.processed_rows / duration * 10) / 10 : 0;

        document.getElementById('statsTotalRows').textContent = data.total_rows;
        document.getElementById('statsProcessedRows').textContent = data.processed_rows;
        document.getElementById('statsFailedRows').textContent = data.failed_rows;
        document.getElementById('statsDuration').textContent = duration + 's';
        document.getElementById('statsSpeed').textContent = speed;
    }

    showStuckJobWarning() {
        this.progressStatus.textContent = 'Job appears stuck';
        this.progressError.style.display = 'block';
        this.progressErrorMessage.textContent = 'Import seems stuck. Queue worker may not be running. Click Cancel to stop.';
    }

    showTimeoutError() {
        this.progressError.style.display = 'block';
        this.progressErrorMessage.textContent = 'Import timeout - job may be stuck. Please check if queue worker is running.';
    }

    async cancelImport(importId) {
        try {
            this.cancelBtn.disabled = true;
            this.cancelBtn.textContent = 'Cancelling...';

            const response = await fetch(`/csv-import/cancel/${importId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'Content-Type': 'application/json'
                }
            });

            const result = await response.json();

            if (result.success) {
                this.stopPolling();
                localStorage.removeItem('activeImportId');
                this.currentImportId = null;
                this.progressError.style.display = 'block';
                this.progressErrorMessage.textContent = 'Import cancelled by user';
            }
        } catch (error) {
            console.error('Error cancelling import:', error);
        } finally {
            this.cancelBtn.disabled = false;
            this.cancelBtn.textContent = 'Cancel';
        }
    }

    stopPolling() {
        if (this.pollInterval) {
            clearInterval(this.pollInterval);
            this.pollInterval = null;
        }
    }

    show() {
        console.log('Showing progress container');
        this.container.style.display = 'block';
    }

    hide() {
        console.log('Hiding progress container');
        this.container.style.display = 'none';
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing progress tracker...');

    const container = document.getElementById('globalProgressContainer');
    if (container) {
        console.log('Progress container found');

        window.testShowProgress = () => {
            console.log('Test show progress called');
            container.style.display = 'block';
        };

        window.testHideProgress = () => {
            console.log('Test hide progress called');
            container.style.display = 'none';
        };
    } else {
        console.error('Progress container not found!');
    }

    window.globalProgressTracker = new GlobalProgressTracker();
    console.log('Global progress tracker initialized');
});
</script>
