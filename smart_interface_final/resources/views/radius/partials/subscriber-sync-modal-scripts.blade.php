<script>
const SYNC_BATCH_SIZE = 100;
let importSyncModalInstance = null;

function subscriberSyncAuthHeaders() {
    const headers = {
        "Authorization": "Bearer " + encrypt,
        "Accept": "application/json"
    };
    @if(Session::get('login_type') === 'HRM')
    headers["X-HRM-USER-ID"] = "{{ Session::get('hrm_user_id') }}";
    @endif
    return headers;
}

function getImportSyncModal() {
    if (!importSyncModalInstance) {
        importSyncModalInstance = new bootstrap.Modal(document.getElementById('importSyncModal'));
    }
    return importSyncModalInstance;
}

function resetSyncModal(total) {
    $("#syncTotal").text(total);
    $("#syncDone").text(0);
    $("#syncRemaining").text(total);
    $("#syncFailed").text(0);
    $("#syncProgressBar").css("width", "0%").text("0%").addClass("progress-bar-animated");
    $("#syncStatusText").text("Starting sync...");
    $("#syncLogBox").empty();
    $("#syncLogSection").hide();
    $("#importSyncCloseBtn, #importSyncModalClose").hide();
    getImportSyncModal().show();
}

function updateSyncProgress(processed, total, synced, failedCount) {
    const percent = total > 0 ? Math.round((processed / total) * 100) : 0;
    $("#syncDone").text(synced);
    $("#syncRemaining").text(Math.max(total - processed, 0));
    $("#syncFailed").text(failedCount);
    $("#syncProgressBar").css("width", percent + "%").text(percent + "%");
}

function appendSyncLog(username, reason) {
    $("#syncLogSection").show();
    $("#syncLogBox").append(
        '<div class="log-fail"><strong>' + username + '</strong> — ' + reason + '</div>'
    );
    $("#syncLogBox").scrollTop($("#syncLogBox")[0].scrollHeight);
}

async function startImportRadiusSync(ownerId, usernames) {
    if (!ownerId || !usernames || usernames.length === 0) {
        return;
    }

    const total = usernames.length;
    let processed = 0;
    let synced = 0;
    let failedCount = 0;

    resetSyncModal(total);

    for (let i = 0; i < usernames.length; i += SYNC_BATCH_SIZE) {
        const batch = usernames.slice(i, i + SYNC_BATCH_SIZE);
        $("#syncStatusText").text("Syncing batch " + (Math.floor(i / SYNC_BATCH_SIZE) + 1) + "...");

        try {
            const response = await $.ajax({
                url: baseUrl + "/import-subscriber-sync-batch/" + ownerId,
                type: "POST",
                headers: subscriberSyncAuthHeaders(),
                contentType: "application/json",
                data: JSON.stringify({ usernames: batch }),
            });

            synced += response.synced || 0;

            if (response.failed && response.failed.length) {
                response.failed.forEach(function(item) {
                    failedCount++;
                    appendSyncLog(item.username, item.reason || item.error || "Sync failed");
                });
            }
        } catch (xhr) {
            batch.forEach(function(username) {
                failedCount++;
                appendSyncLog(username, "Request failed — server not responding");
            });
        }

        processed += batch.length;
        updateSyncProgress(processed, total, synced, failedCount);
    }

    $("#syncProgressBar").removeClass("progress-bar-animated");
    if (failedCount > 0) {
        $("#syncStatusText").text("Sync completed with " + failedCount + " failure(s).");
    } else {
        $("#syncStatusText").text("All " + synced + " subscriber(s) synced successfully!");
    }
    $("#importSyncCloseBtn, #importSyncModalClose").show();

    if (typeof loadManagerSyncStatus === 'function') {
        loadManagerSyncStatus(ownerId);
    }
}

async function startManagerSyncAll(ownerId) {
    $(".sync_loading").show();

    try {
        const response = await $.ajax({
            url: baseUrl + "/subscribersync-usernames/" + ownerId,
            type: "GET",
            headers: subscriberSyncAuthHeaders(),
        });

        $(".sync_loading").hide();

        if (response.status !== 1 || !response.usernames || response.usernames.length === 0) {
            showToast("bg-danger", "Subscriber not found!", response.message || "No subscribers to sync.");
            return;
        }

        startImportRadiusSync(ownerId, response.usernames);
    } catch (xhr) {
        $(".sync_loading").hide();
        showToast("bg-danger", "Sync failed", "Could not load subscriber list.");
    }
}
</script>
