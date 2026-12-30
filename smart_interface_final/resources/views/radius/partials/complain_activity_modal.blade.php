<div class="modal fade" id="activityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Ticket Activity — <span id="activity_ticket_number">-</span></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="activity_summary" class="small text-muted mb-3"></div>
                <div id="activity_timeline" class="complain-activity-timeline">
                    <div class="text-center text-muted py-3">Loading activity...</div>
                </div>
                <hr>
                <form id="activity_remark_form">
                    <input type="hidden" id="activity_complain_id" value="">
                    <label class="form-label fw-semibold">Add Remark</label>
                    <textarea class="form-control form-control-sm mb-2" id="activity_remark_text" rows="3" placeholder="Write progress update or remark..." required></textarea>
                    <button type="submit" class="btn btn-primary btn-sm" id="activity_remark_submit">
                        <i class="bx bx-message-add"></i> Add Remark
                    </button>
                    <button class="btn btn-primary-light btn-sm" id="activity_remark_loading" type="button" style="display:none;" disabled>
                        <span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span>
                        Saving...
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.complain-activity-timeline { max-height: 360px; overflow-y: auto; }
.complain-activity-item {
    position: relative;
    padding: 0 0 1rem 1.25rem;
    border-left: 2px solid #e9ecef;
    margin-left: 0.35rem;
}
.complain-activity-item:last-child { padding-bottom: 0; }
.complain-activity-item::before {
    content: '';
    position: absolute;
    left: -6px;
    top: 4px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgb(var(--primary-rgb));
}
.complain-activity-item.type-registered::before { background: #ffc107; }
.complain-activity-item.type-status_change::before { background: #0d6efd; }
.complain-activity-item.type-remark::before { background: #198754; }
.complain-activity-meta { font-size: 0.75rem; color: #6c757d; }
.complain-activity-title { font-weight: 600; font-size: 0.875rem; }
.complain-activity-remark { font-size: 0.875rem; margin-top: 0.25rem; white-space: pre-wrap; }
</style>
