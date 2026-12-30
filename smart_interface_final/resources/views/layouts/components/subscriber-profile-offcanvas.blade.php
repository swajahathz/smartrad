<div class="offcanvas offcanvas-end" tabindex="-1" id="subscriberProfileOffcanvas" aria-labelledby="subscriberProfileOffcanvasLabel" style="width: min(480px, 100vw);">
    <div class="offcanvas-header border-bottom border-block-end-dashed">
        <h5 class="offcanvas-title" id="subscriberProfileOffcanvasLabel">Subscriber Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0" id="subscriberProfileOffcanvasBody">
        <div class="text-center py-5" id="subscriberProfileOffcanvasLoading">
            <span class="spinner-border text-primary" role="status" aria-hidden="true"></span>
            <p class="text-muted mt-2 mb-0">Loading profile...</p>
        </div>
        <div id="subscriberProfileOffcanvasContent" style="display:none;"></div>
        <div class="text-center py-5 px-3" id="offcanvas-recharge-processing" style="display:none;">
            <div class="mb-3">
                <span class="avatar avatar-md avatar-rounded bg-warning" style="width: 5rem;height: 5rem;">
                    <i class="bx bx-loader bx-spin" style="color:#fff;font-size:30px;"></i>
                </span>
            </div>
            <h5 class="mb-0">Transaction Processing...</h5>
        </div>
        <div class="text-center py-5 px-3" id="offcanvas-recharge-success" style="display:none;" data-username="">
            <div class="mb-3">
                <span class="avatar avatar-md avatar-rounded bg-success" style="width: 5rem;height: 5rem;">
                    <i class="bx bx-check" style="color:#fff;font-size:30px;"></i>
                </span>
            </div>
            <div id="offcanvas-recharge-refresh" style="cursor:pointer;">
                <h5 class="mb-2">Transaction Successful.</h5>
                <p class="text-muted mb-0"><i class="bx bx-refresh"></i> Click to Refresh profile.</p>
            </div>
        </div>
        <div class="text-center py-5 px-3" id="subscriberProfileOffcanvasError" style="display:none;">
            <p class="text-danger mb-0" id="subscriberProfileOffcanvasErrorText"></p>
        </div>
    </div>
</div>

<style>
    #subscriberProfileOffcanvas .profile-offcanvas-header {
        position: relative;
        overflow: hidden;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.08), rgba(var(--primary-rgb), 0.02));
        border-bottom: 1px solid var(--default-border);
    }
    #subscriberProfileOffcanvas .offcanvas-status-ribbon {
        position: absolute;
        z-index: 2;
        top: 17px;
        right: -38px;
        width: 140px;
        padding: 0.3rem 0;
        color: #fff;
        background: linear-gradient(135deg, #f06548, #d93636);
        box-shadow: 0 3px 10px rgba(217, 54, 54, 0.3);
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-align: center;
        text-transform: uppercase;
        transform: rotate(45deg);
    }
    #subscriberProfileOffcanvas .offcanvas-status-ribbon.is-active {
        background: linear-gradient(135deg, #20b486, #12825f);
        box-shadow: 0 3px 10px rgba(32, 180, 134, 0.3);
    }
    #subscriberProfileOffcanvas .offcanvas-status-ribbon::before,
    #subscriberProfileOffcanvas .offcanvas-status-ribbon::after {
        content: "";
        position: absolute;
        bottom: -3px;
        border-top: 3px solid #9f2424;
    }
    #subscriberProfileOffcanvas .offcanvas-status-ribbon::before {
        left: 0;
        border-left: 3px solid transparent;
    }
    #subscriberProfileOffcanvas .offcanvas-status-ribbon::after {
        right: 0;
        border-right: 3px solid transparent;
    }
    #subscriberProfileOffcanvas .offcanvas-status-ribbon.is-active::before,
    #subscriberProfileOffcanvas .offcanvas-status-ribbon.is-active::after {
        border-top-color: #0d674b;
    }
    #subscriberProfileOffcanvas .profile-offcanvas-header .profile-header-content {
        flex: 1;
        min-width: 0;
    }
    #subscriberProfileOffcanvas .profile-avatar-wrap {
        position: relative;
        flex: 0 0 76px;
        width: 76px;
        height: 76px;
        border: 2px solid;
        border-radius: 50%;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    #subscriberProfileOffcanvas .profile-avatar-wrap.is-enabled {
        border-color: #20b486;
        box-shadow: 0 0 0 4px rgba(32, 180, 134, 0.12), 0 0 18px rgba(32, 180, 134, 0.35);
    }
    #subscriberProfileOffcanvas .profile-avatar-wrap.is-disabled {
        border-color: #e6533c;
        box-shadow: 0 0 0 4px rgba(230, 83, 60, 0.1), 0 0 16px rgba(230, 83, 60, 0.28);
    }
    #subscriberProfileOffcanvas .profile-offcanvas-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
    }
    #subscriberProfileOffcanvas #offcanvas-enable-badge {
        position: absolute;
        z-index: 3;
        left: 50%;
        bottom: -9px;
        transform: translateX(-50%);
    }
    #subscriberProfileOffcanvas .profile-avatar-state {
        display: inline-flex;
        align-items: center;
        gap: 0.18rem;
        padding: 0.2rem 0.42rem;
        color: #fff;
        border: 2px solid #fff;
        border-radius: 1rem;
        box-shadow: 0 2px 7px rgba(0, 0, 0, 0.16);
        font-size: 0.56rem;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
    }
    #subscriberProfileOffcanvas .profile-avatar-state.is-enabled {
        background: #20b486;
    }
    #subscriberProfileOffcanvas .profile-avatar-state.is-disabled {
        background: #e6533c;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-action {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-height: 34px;
        padding: 0.25rem 0.45rem 0.25rem 0.3rem;
        overflow: hidden;
        color: #fff;
        background: linear-gradient(135deg, #20b486 0%, #15946e 100%);
        border: 0;
        border-radius: 0.65rem;
        box-shadow: 0 4px 12px rgba(32, 180, 134, 0.25);
        text-align: left;
        text-decoration: none;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-action::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.2) 45%, transparent 65%);
        transform: translateX(-120%);
        transition: transform 0.45s ease;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-action:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(32, 180, 134, 0.35);
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-action:hover::before {
        transform: translateX(120%);
    }
    #subscriberProfileOffcanvas .offcanvas-profile-action {
        background: linear-gradient(135deg, rgb(var(--primary-rgb)) 0%, #6548c7 100%);
        box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
    }
    #subscriberProfileOffcanvas .offcanvas-profile-action:hover {
        box-shadow: 0 6px 16px rgba(var(--primary-rgb), 0.35);
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-action:disabled {
        opacity: 0.7;
        transform: none;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        border-radius: 0.5rem;
        background: rgba(255, 255, 255, 0.18);
        font-size: 1rem;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-copy {
        display: flex;
        flex-direction: column;
        min-width: 70px;
        line-height: 1.05;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.01em;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-amount {
        margin-top: 0.18rem;
        color: rgba(255, 255, 255, 0.78);
        font-size: 0.58rem;
        white-space: nowrap;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-arrow {
        margin-left: 0.1rem;
        font-size: 1rem;
        opacity: 0.8;
    }
    #subscriberProfileOffcanvas .offcanvas-recharge-action .spinner-border {
        width: 0.85rem;
        height: 0.85rem;
        margin-left: 0.1rem;
    }
    #subscriberProfileOffcanvas .profile-detail-section {
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid var(--default-border);
    }
    #subscriberProfileOffcanvas .profile-detail-section:last-child {
        border-bottom: none;
    }
    #subscriberProfileOffcanvas .profile-detail-title {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 0.65rem;
        letter-spacing: 0.03em;
    }
    #subscriberProfileOffcanvas .profile-detail-row {
        display: flex;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.35rem 0;
        font-size: 0.875rem;
    }
    #subscriberProfileOffcanvas .profile-detail-label {
        color: var(--text-muted);
        flex-shrink: 0;
    }
    #subscriberProfileOffcanvas .profile-detail-value {
        text-align: right;
        word-break: break-word;
        font-weight: 500;
    }
    #subscriberProfileOffcanvas .offcanvas-session-overview {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }
    #subscriberProfileOffcanvas .offcanvas-session-status {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.7rem 0.75rem;
        border: 1px solid rgba(32, 180, 134, 0.2);
        border-radius: 0.75rem;
        background: linear-gradient(135deg, rgba(32, 180, 134, 0.1), rgba(32, 180, 134, 0.025));
    }
    #subscriberProfileOffcanvas .offcanvas-session-status.is-offline {
        border-color: rgba(230, 83, 60, 0.2);
        background: linear-gradient(135deg, rgba(230, 83, 60, 0.09), rgba(230, 83, 60, 0.02));
    }
    #subscriberProfileOffcanvas .offcanvas-session-status:not(.is-offline) {
        display: block;
    }
    #subscriberProfileOffcanvas .offcanvas-session-status-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    #subscriberProfileOffcanvas .offcanvas-session-eyebrow {
        display: block;
        margin-bottom: 0.12rem;
        color: var(--text-muted);
        font-size: 0.58rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        line-height: 1.1;
        text-transform: uppercase;
    }
    #subscriberProfileOffcanvas .offcanvas-live-indicator {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: rgba(32, 180, 134, 0.13);
    }
    #subscriberProfileOffcanvas .offcanvas-live-indicator span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #20b486;
        box-shadow: 0 0 0 0 rgba(32, 180, 134, 0.45);
        animation: offcanvas-session-pulse 1.8s infinite;
    }
    #subscriberProfileOffcanvas .offcanvas-live-indicator.is-offline {
        background: rgba(230, 83, 60, 0.12);
    }
    #subscriberProfileOffcanvas .offcanvas-live-indicator.is-offline span {
        background: #e6533c;
        box-shadow: none;
        animation: none;
    }
    @keyframes offcanvas-session-pulse {
        70% { box-shadow: 0 0 0 8px rgba(32, 180, 134, 0); }
        100% { box-shadow: 0 0 0 0 rgba(32, 180, 134, 0); }
    }
    #subscriberProfileOffcanvas .offcanvas-kick-action {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.3rem 0.5rem;
        color: #e6533c;
        background: #fff;
        border: 1px solid rgba(230, 83, 60, 0.28);
        border-radius: 0.5rem;
        font-size: 0.65rem;
        font-weight: 700;
        transition: color 0.18s ease, background 0.18s ease, transform 0.18s ease;
    }
    #subscriberProfileOffcanvas .offcanvas-kick-action:hover {
        color: #fff;
        background: #e6533c;
        transform: translateY(-1px);
    }
    #subscriberProfileOffcanvas .offcanvas-session-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        min-width: 0;
        padding: 0.6rem;
        border: 1px solid var(--default-border);
        border-radius: 0.65rem;
        background: #fff;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item.is-wide {
        grid-column: 1 / -1;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item > div {
        min-width: 0;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item > div > span {
        display: block;
        color: var(--text-muted);
        font-size: 0.6rem;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item strong {
        display: block;
        overflow: hidden;
        font-size: 0.68rem;
        line-height: 1.25;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        border-radius: 0.55rem;
        font-size: 0.95rem;
    }
    #subscriberProfileOffcanvas .offcanvas-session-item-icon.is-blue { color: #3b82f6; background: rgba(59, 130, 246, 0.11); }
    #subscriberProfileOffcanvas .offcanvas-session-item-icon.is-purple { color: #845adf; background: rgba(132, 90, 223, 0.11); }
    #subscriberProfileOffcanvas .offcanvas-session-item-icon.is-orange { color: #f59e0b; background: rgba(245, 158, 11, 0.12); }
    #subscriberProfileOffcanvas .offcanvas-session-item-icon.is-cyan { color: #06b6d4; background: rgba(6, 182, 212, 0.11); }
    #subscriberProfileOffcanvas .offcanvas-session-item-icon.is-green { color: #20b486; background: rgba(32, 180, 134, 0.11); }
    #subscriberProfileOffcanvas .offcanvas-session-traffic {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        overflow: hidden;
        border: 1px solid var(--default-border);
        border-radius: 0.7rem;
        background: #fff;
    }
    #subscriberProfileOffcanvas .offcanvas-session-traffic > div {
        position: relative;
        padding: 0.65rem 0.7rem 0.65rem 2.55rem;
    }
    #subscriberProfileOffcanvas .offcanvas-session-traffic > div + div {
        border-left: 1px solid var(--default-border);
    }
    #subscriberProfileOffcanvas .offcanvas-session-traffic strong {
        display: block;
        font-size: 0.72rem;
    }
    #subscriberProfileOffcanvas .traffic-icon {
        position: absolute;
        top: 50%;
        left: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        transform: translateY(-50%);
    }
    #subscriberProfileOffcanvas .traffic-icon.download {
        color: #e6533c;
        background: rgba(230, 83, 60, 0.1);
    }
    #subscriberProfileOffcanvas .traffic-icon.upload {
        color: #20b486;
        background: rgba(32, 180, 134, 0.1);
    }
    #subscriberProfileOffcanvas .offcanvas-usage-circle {
        width: 82px;
        height: 82px;
        margin: 0 auto;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background:
            radial-gradient(farthest-side, #fff 68%, transparent 70%),
            conic-gradient(var(--ring-color, rgb(var(--primary-rgb))) calc(var(--ring-pct, 0) * 1%), #eef0f7 0);
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        color: var(--default-text-color);
    }
    #subscriberProfileOffcanvas .offcanvas-usage-item {
        min-width: 90px;
        text-align: center;
    }
    #subscriberProfileOffcanvas .offcanvas-profile-tabs {
        padding: 0 1rem;
    }
    #subscriberProfileOffcanvas .offcanvas-tab-content {
        min-height: 120px;
    }
    #subscriberProfileOffcanvas .offcanvas-logs-list {
        max-height: 240px;
        overflow-y: auto;
    }
    #subscriberProfileOffcanvas .offcanvas-log-item {
        border: 1px solid var(--default-border);
        border-radius: 0.35rem;
        padding: 0.5rem 0.6rem;
        margin-bottom: 0.45rem;
        background: #fafafa;
        font-size: 0.75rem;
    }
    #subscriberProfileOffcanvas .offcanvas-log-item:last-child {
        margin-bottom: 0;
    }
    #subscriberProfileOffcanvas .offcanvas-log-meta {
        color: var(--text-muted);
        font-size: 0.68rem;
    }
    #subscriberProfileOffcanvas .offcanvas-sessions-table-wrap {
        max-height: 280px;
        overflow: auto;
        margin: 0 -0.15rem;
    }
    #subscriberProfileOffcanvas .offcanvas-sessions-table {
        font-size: 0.68rem;
    }
    #subscriberProfileOffcanvas .offcanvas-sessions-table thead th {
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        color: var(--text-muted);
        background: #f8f9fa;
        white-space: nowrap;
        vertical-align: middle;
    }
    #subscriberProfileOffcanvas .offcanvas-sessions-table tbody td {
        vertical-align: middle;
        padding: 0.35rem 0.45rem;
    }
    #subscriberProfileOffcanvas .offcanvas-sessions-table .table-success-transparent {
        background: rgba(var(--success-rgb), 0.08);
    }
</style>
