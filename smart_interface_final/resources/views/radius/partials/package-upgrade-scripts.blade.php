            function resetUpgradePreview() {
                $('#upgradePreviewErr').hide().text('');
                $('#upgradePreviewBody').hide();
                $('#upgradeSubmitWrap').hide();
                $('#upgradeRemDays').text('—');
                $('#upgradeInvSum').text('—');
                $('#upgradeInvDays').text('—');
                $('#upgradeOldRem').text('—');
                $('#upgradeNewRem').text('—');
                $('#upgradeExtraPay').text('—');
            }

            function applyUpgradePreview(resp) {
                if (!resp || typeof resp !== 'object') {
                    $('#upgradePreviewErr').show().text('Invalid response.');
                    $('#upgradeSubmitWrap').hide();
                    return;
                }
                $('#upgradePreviewErr').hide().text('');
                if (resp.message) {
                    $('#upgradePreviewErr').show().text(resp.message);
                }
                if (!resp.eligible) {
                    $('#upgradePreviewBody').hide();
                    $('#upgradeSubmitWrap').hide();
                    return;
                }
                $('#upgradeRemDays').text(resp.remaining_days);
                $('#upgradeInvSum').text(Number(resp.sum_owner_price).toFixed(2));
                $('#upgradeInvDays').text(resp.sum_qty);
                if (resp.old_remaining_value != null && resp.old_remaining_value !== '') {
                    $('#upgradeOldRem').text(Number(resp.old_remaining_value).toFixed(2));
                } else {
                    $('#upgradeOldRem').text('—');
                }
                var canSubmit = false;
                if (resp.upgrade_srvid && resp.extra_payment != null && resp.extra_payment !== '' && !resp.message) {
                    $('#upgradeNewRem').text(Number(resp.new_remaining_value).toFixed(2));
                    $('#upgradeExtraPay').text(Number(resp.extra_payment).toFixed(2));
                    canSubmit = Number(resp.extra_payment) >= 0;
                } else {
                    $('#upgradeNewRem').text('—');
                    $('#upgradeExtraPay').text('—');
                }
                $('#upgradePreviewBody').show();
                if (canSubmit && $('#upgradeServiceSelect').val()) {
                    $('#upgradeSubmitWrap').show();
                } else {
                    $('#upgradeSubmitWrap').hide();
                }
            }

            function fetchUpgradePreview(srvid) {
                var url = baseUrl + '/subscriber-upgrade-preview/' + encodeURIComponent(u);
                if (srvid) {
                    url += '?srvid=' + encodeURIComponent(srvid);
                }
                $('#upgradePreviewLoading').show();
                $.ajax({
                    url: url,
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (resp) {
                        $('#upgradePreviewLoading').hide();
                        applyUpgradePreview(resp);
                    },
                    error: function () {
                        $('#upgradePreviewLoading').hide();
                        resetUpgradePreview();
                        $('#upgradePreviewErr').show().text('Could not load upgrade preview.');
                    }
                });
            }

            $('#upgradeServiceModal').on('shown.bs.modal', function () {
                $('#upgradeServiceSelect').val('');
                resetUpgradePreview();
                fetchUpgradePreview('');
            });

            $('#upgradeServiceSelect').on('change', function () {
                var v = $(this).val();
                if (!v) {
                    fetchUpgradePreview('');
                    return;
                }
                fetchUpgradePreview(v);
            });

            $('#upgradeSubmitBtn').on('click', function (e) {
                e.preventDefault();
                var srvid = $('#upgradeServiceSelect').val();
                if (!srvid) {
                    showToast('bg-warning', 'Select package', 'Please select a package to upgrade.');
                    return;
                }

                $('#upgradeSubmitBtn').hide();
                $('#upgradeSubmitLoading').show();

                $.ajax({
                    url: baseUrl + '/subscriber-upgrade/' + encodeURIComponent(u),
                    type: 'POST',
                    data: JSON.stringify({ srvid: String(srvid) }),
                    contentType: 'application/json',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (response) {
                        if (response.status === 1) {
                            if (typeof kick === 'function') {
                                kick();
                            }
                            if (response.srvname) {
                                $('#srvname').val(response.srvname);
                            }
                            $('#upgradeServiceModal').modal('hide');
                            showToast('bg-success', 'Package Upgraded', response.message || 'Upgrade completed.');
                        } else if (response.status === 501) {
                            showToast('bg-danger', 'Server error', response.message || 'Server not responding.');
                        } else {
                            showToast('bg-warning', 'Upgrade failed', response.message || response.error || 'Could not complete upgrade.');
                        }
                    },
                    error: function () {
                        if (typeof showAlert === 'function') {
                            showAlert('Something went wrong!', 'danger');
                        } else {
                            showToast('bg-danger', 'Upgrade failed', 'Something went wrong!');
                        }
                    },
                    complete: function () {
                        $('#upgradeSubmitLoading').hide();
                        $('#upgradeSubmitBtn').show();
                    }
                });
            });
