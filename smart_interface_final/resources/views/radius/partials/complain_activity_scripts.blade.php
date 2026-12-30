<script>
let activeActivityComplainId = null;

function activityTypeBadge(type) {
    const map = {
        registered: '<span class="badge bg-warning-transparent text-warning">Registered</span>',
        status_change: '<span class="badge bg-primary-transparent text-primary">Status</span>',
        remark: '<span class="badge bg-success-transparent text-success">Remark</span>'
    };
    return map[type] || '';
}

function renderActivityTimeline(activities) {
    if (!activities || !activities.length) {
        $('#activity_timeline').html('<div class="text-center text-muted py-3">No activity yet.</div>');
        return;
    }

    let html = '';
    activities.forEach(function (item) {
        let statusLine = '';
        if (item.activity_type === 'status_change' && item.old_status_label && item.new_status_label) {
            statusLine = `<div class="small text-primary">${item.old_status_label} → ${item.new_status_label}</div>`;
        }

        html += `
            <div class="complain-activity-item type-${item.activity_type}">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="complain-activity-title">${item.title}</div>
                    ${activityTypeBadge(item.activity_type)}
                </div>
                ${statusLine}
                <div class="complain-activity-remark">${item.remark || '-'}</div>
                <div class="complain-activity-meta mt-1">
                    ${item.created_by_name || 'Unknown'} · ${item.created_at || '-'}
                </div>
            </div>`;
    });

    $('#activity_timeline').html(html);
}

function loadActivity(complainId) {
    activeActivityComplainId = complainId;
    $('#activity_complain_id').val(complainId);
    $('#activity_timeline').html('<div class="text-center text-muted py-3">Loading activity...</div>');

    $.ajax({
        url: baseUrl + '/complain-center/activity/' + complainId,
        type: 'GET',
        headers: apiHeaders(),
        success: function (response) {
            const complain = response.complain || {};
            $('#activity_ticket_number').text(complain.ticket_number || '-');
            $('#activity_summary').html(
                `<strong>${complain.username || '-'}</strong> · ${complain.type_name || '-'} · ${complain.mobile || '-'}<br>` +
                `Current Status: ${statusBadge(complain.status || 'open')}`
            );
            renderActivityTimeline(response.activities || []);
        },
        error: function () {
            $('#activity_timeline').html('<div class="text-center text-danger py-3">Unable to load activity.</div>');
        }
    });
}

function openActivityModal(complainId, ticketNumber) {
    $('#activity_ticket_number').text(ticketNumber || '-');
    $('#activity_remark_text').val('');
    $('#activityModal').modal('show');
    loadActivity(complainId);
}

$(document).on('click', '.view-activity-btn', function () {
    openActivityModal($(this).data('id'), $(this).data('ticket'));
});

$('#activity_remark_form').on('submit', function (e) {
    e.preventDefault();

    const complainId = $('#activity_complain_id').val();
    const remark = $('#activity_remark_text').val().trim();

    if (!complainId || !remark) {
        Swal.fire('Required', 'Please enter a remark.', 'warning');
        return;
    }

    $('#activity_remark_submit').hide();
    $('#activity_remark_loading').show();

    $.ajax({
        url: baseUrl + '/complain-center/remark/' + complainId,
        type: 'POST',
        data: JSON.stringify({ remark: remark }),
        contentType: 'application/json',
        headers: apiHeaders(),
        success: function (response) {
            if (response.status === 1) {
                $('#activity_remark_text').val('');
                loadActivity(complainId);
                if (typeof onActivityUpdated === 'function') {
                    onActivityUpdated();
                }
                Swal.fire('Success', response.message, 'success');
            } else {
                Swal.fire('Error', response.message || 'Unable to add remark.', 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
        },
        complete: function () {
            $('#activity_remark_loading').hide();
            $('#activity_remark_submit').show();
        }
    });
});

function promptStatusUpdate(id, status, onSuccess) {
    const label = status === 'in_process' ? 'Mark as In Process' : 'Close Complain';

    Swal.fire({
        title: label,
        input: 'textarea',
        inputLabel: 'Remark (optional)',
        inputPlaceholder: 'Add progress note with status change...',
        inputAttributes: { maxlength: 2000 },
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Confirm'
    }).then(function (result) {
        if (!result.isConfirmed) return;

        const payload = { status: status };
        if (result.value && result.value.trim()) {
            payload.remark = result.value.trim();
        }

        $.ajax({
            url: baseUrl + '/complain-center/status/' + id,
            type: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            headers: apiHeaders(),
            success: function (response) {
                if (response.status === 1) {
                    if (typeof onSuccess === 'function') onSuccess();
                    Swal.fire('Updated', response.message, 'success');
                } else {
                    Swal.fire('Error', response.message || 'Unable to update status.', 'error');
                }
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
            }
        });
    });
}
</script>
