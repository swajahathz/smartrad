{{--
    Bulk Charge for subscriber lists (same API as Upcoming Expire page).
    Page needs: global `encrypt` + `baseUrl`, optional `hrmUserId`,
    a DataTable on #datatable-basic whose rows render
    <input type="checkbox" class="bulk-charge-check" value="username">,
    a #bulkChargeAll checkbox in the header, a #bulkChargeBtn button
    and a #bulkChargeResult div.
--}}
<style>
    #datatable-basic .bulk-charge-check,
    #bulkChargeAll {
        width: 1.35rem;
        height: 1.35rem;
        margin: 0;
        cursor: pointer;
        border: 2px solid rgba(var(--primary-rgb, 13, 110, 253), .45);
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 13, 110, 253), .08);
        vertical-align: middle;
    }
    #datatable-basic .bulk-charge-check:checked,
    #bulkChargeAll:checked,
    #bulkChargeAll:indeterminate {
        background-color: rgba(var(--primary-rgb, 13, 110, 253), .65);
        border-color: rgba(var(--primary-rgb, 13, 110, 253), .65);
    }
    #datatable-basic .bulk-charge-check:hover,
    #bulkChargeAll:hover {
        box-shadow: 0 0 0 4px rgba(var(--primary-rgb, 13, 110, 253), .15);
    }
    #datatable-basic tr:has(.bulk-charge-check:checked) > td {
        background-color: rgba(var(--primary-rgb, 13, 110, 253), .04);
    }
</style>
<script>
(function () {
    function escHtml(v) {
        return String(v ?? '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function bulkChargeHeaders() {
        const headers = { 'Authorization': 'Bearer ' + encrypt, 'Accept': 'application/json' };
        if (typeof hrmUserId !== 'undefined' && hrmUserId) {
            headers['X-HRM-USER-ID'] = hrmUserId;
        }
        return headers;
    }

    function resultTable(title, color, bg, list) {
        if (!list.length) return '';
        let rows = list.map(function (e) {
            return `<tr><td>${escHtml(e.username)}</td><td>${escHtml(e.reason)}</td></tr>`;
        }).join('');
        return `<h5 style="color: ${color};">${title} (${list.length})</h5>
            <table class="table table-bordered table-sm mb-3">
                <thead><tr style="background-color: ${bg};"><th>Username</th><th>Reason</th></tr></thead>
                <tbody>${rows}</tbody>
            </table>`;
    }

    function setBtnLoading(loading) {
        const btn = $('#bulkChargeBtn');
        btn.prop('disabled', loading);
        btn.html(loading
            ? '<span class="spinner-border spinner-border-sm align-middle" role="status" aria-hidden="true"></span> Charging...'
            : '<i class="ri-wallet-3-line me-1"></i>Bulk Charge');
    }

    function runBulkCharge(usernames) {
        setBtnLoading(true);
        $.ajax({
            url: baseUrl + '/bulk-charge-subscriber-add',
            type: 'POST',
            headers: bulkChargeHeaders(),
            contentType: 'application/json',
            data: JSON.stringify({ usernames: usernames }),
            success: function (response) {
                const success = Array.isArray(response.success) ? response.success : [];
                const failed = Array.isArray(response.failed) ? response.failed : [];
                $('#bulkChargeResult').html(
                    `<h4>${escHtml(response.message || 'Bulk operation completed')}</h4>` +
                    resultTable('Transaction Successful', 'green', '#e0ffe0', success) +
                    resultTable('Transaction Failed', 'red', '#ffe0e0', failed)
                );
                if ($.fn.dataTable.isDataTable('#datatable-basic')) {
                    $('#datatable-basic').DataTable().ajax.reload(null, false);
                }
            },
            error: function (xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Bulk charge failed.'));
            },
            complete: function () {
                setBtnLoading(false);
            }
        });
    }

    // Select all (current page only)
    $(document).on('change', '#bulkChargeAll', function () {
        $('#datatable-basic .bulk-charge-check').prop('checked', this.checked);
    });

    // Reset header checkbox when table redraws (page change, reload, search)
    $(document).on('draw.dt', '#datatable-basic', function () {
        $('#bulkChargeAll').prop('checked', false);
    });

    $(document).on('click', '#bulkChargeBtn', function () {
        const usernames = $('#datatable-basic .bulk-charge-check:checked').map(function () {
            return $(this).val();
        }).get();

        if (!usernames.length) {
            alert('No user selected.');
            return;
        }

        const confirmText = `Are you sure you want to bulk charge ${usernames.length} subscriber(s)?`;

        if (typeof Swal === 'undefined') {
            if (confirm(confirmText)) runBulkCharge(usernames);
            return;
        }

        Swal.fire({
            title: 'Confirm Bulk Charge',
            text: confirmText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then(function (result) {
            if (result.isConfirmed) runBulkCharge(usernames);
        });
    });
})();
</script>
