<!-- Import Sync Modal -->
<div class="modal fade" id="importSyncModal" tabindex="-1" aria-labelledby="importSyncModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importSyncModalLabel">Syncing to RADIUS Server</h5>
                <button type="button" class="btn-close" id="importSyncModalClose" data-bs-dismiss="modal" aria-label="Close" style="display:none;"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2">Subscribers are being synced to RADIUS in batches.</p>
                <div class="d-flex justify-content-between mb-2">
                    <span><strong>Total:</strong> <span id="syncTotal">0</span></span>
                    <span><strong>Done:</strong> <span id="syncDone" class="text-success">0</span></span>
                    <span><strong>Remaining:</strong> <span id="syncRemaining">0</span></span>
                    <span><strong>Failed:</strong> <span id="syncFailed" class="text-danger">0</span></span>
                </div>
                <div class="progress mb-3" style="height: 22px;">
                    <div id="syncProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;">0%</div>
                </div>
                <div id="syncStatusText" class="mb-2 text-primary">Starting sync...</div>
                <div id="syncLogSection" style="display:none;">
                    <h6 class="text-danger mb-2">Failed Logs</h6>
                    <div id="syncLogBox"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="importSyncCloseBtn" data-bs-dismiss="modal" style="display:none;">Close</button>
            </div>
        </div>
    </div>
</div>
