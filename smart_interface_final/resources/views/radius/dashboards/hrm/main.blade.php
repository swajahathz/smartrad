<script>
window.__hrmUserId = @json($hrmUserId ?? '');
</script>

{!! view('radius.dashboards.admin.main', [
    'isHrm' => $isHrm ?? true,
    'hrmUserId' => $hrmUserId ?? '',
    'total_recharge' => $total_recharge ?? 0,
    'token' => $token ?? '',
    'user_id' => $user_id ?? '',
    'user_name' => $user_name ?? '',
    'user_balance' => $user_balance ?? 0,
    'firstname' => $firstname ?? '',
    'lastname' => $lastname ?? '',
    'roles_id' => $roles_id ?? '',
])->render() !!}

<script>
document.addEventListener('DOMContentLoaded', function () {
    var leftColumn = document.querySelector('.col-xxl-9.col-xl-9 .row .col-xl-4');
    var rightColumn = document.querySelector('.col-xxl-9.col-xl-9 .row .col-xl-8');

    if (leftColumn) {
        leftColumn.style.display = 'none';
    }

    if (rightColumn) {
        rightColumn.classList.remove('col-xl-8');
        rightColumn.classList.add('col-xl-12');
    }

    var topupSendEl = document.getElementById('thismonthtopup');
    if (topupSendEl) {
        var topupSendCard = topupSendEl.closest('.col-xxl-6');
        if (topupSendCard) {
            topupSendCard.style.display = 'none';
        }
    }

    var topupChartEl = document.getElementById('topup-monthly-chart');
    if (topupChartEl) {
        var topupChartCard = topupChartEl.closest('.col-xl-12');
        if (topupChartCard) {
            topupChartCard.style.display = 'none';
        }
    }
});
</script>
