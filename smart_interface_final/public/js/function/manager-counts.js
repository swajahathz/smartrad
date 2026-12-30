function loadManagerDropdownCounts(options) {
    options = options || {};
    const select = options.select || '#manager';
    const baseUrl = options.baseUrl;
    const token = options.token;
    const hrmUserId = options.hrmUserId || '';

    if (!baseUrl || !token || !window.jQuery) {
        return;
    }

    const headers = {
        'Authorization': 'Bearer ' + token,
        'Accept': 'application/json',
    };

    if (hrmUserId) {
        headers['X-HRM-USER-ID'] = hrmUserId;
    }

    $.ajax({
        url: baseUrl + '/manager/hierarchy/counts',
        method: 'GET',
        headers: headers,
        success: function (counts) {
            if (!counts || typeof counts !== 'object') {
                return;
            }

            $(select).find('option').each(function () {
                const val = $(this).val();
                if (val === '2' || val === '') {
                    return;
                }

                const label = $(this).data('label') || String($(this).text()).replace(/\s*\|\s*\d+\s*Subscriber\s*$/i, '').trim();
                const count = counts[val] ?? counts[String(val)] ?? 0;
                $(this).text(label + ' | ' + count + ' Subscriber');
            });

            if ($.fn.select2 && $(select).hasClass('select2-hidden-accessible')) {
                $(select).trigger('change.select2');
            }
        },
    });
}
