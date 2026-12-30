@extends('layouts.master')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.bootstrap5.min.css">
<style>
    .cf-filters {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.65rem;
        width: 100%;
    }

    .cf-filters > div {
        width: 100%;
        min-width: 0;
    }

    .cf-filters .form-label {
        font-size: 0.72rem;
        margin-bottom: 0.2rem;
        color: var(--text-muted);
    }

    .cf-filters .form-control,
    .cf-filters .btn {
        width: 100%;
        font-size: 0.82rem;
        padding: 0.35rem 0.55rem;
    }

    @media (max-width: 576px) {
        .cf-filters {
            grid-template-columns: 1fr;
        }
    }

    .cf-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.75rem;
    }

    .cf-breadcrumb .btn {
        font-size: 0.72rem;
        padding: 0.2rem 0.55rem;
    }

    .cf-tree-wrap {
        padding: 0.25rem 0 0.5rem;
    }

    .cf-selected {
        border: 1px solid var(--default-border);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.75rem;
        background: var(--custom-white);
    }

    .cf-selected-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.55rem 0.75rem;
        background: var(--primary-color);
        color: #fff;
    }

    .cf-selected-name {
        font-size: 0.88rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .cf-role-badge {
        font-size: 0.65rem;
        font-weight: 600;
        padding: 0.12rem 0.45rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        white-space: nowrap;
    }

    .cf-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 0.45rem;
        padding: 0.55rem 0.65rem;
    }

    .cf-flow {
        padding: 0.5rem 0.75rem 0.55rem;
    }

    .cf-flow-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.28rem 0;
        font-size: 0.78rem;
    }

    .cf-flow-row .cf-flow-label {
        color: var(--default-text-color);
        font-weight: 500;
    }

    .cf-flow-row .cf-flow-value {
        font-weight: 700;
        white-space: nowrap;
    }

    .cf-flow-row.cf-flow-opening .cf-flow-value {
        color: var(--primary-color);
    }

    .cf-flow-row.cf-flow-plus .cf-flow-label {
        color: rgb(var(--success-rgb));
    }

    .cf-flow-row.cf-flow-plus .cf-flow-value {
        color: rgb(var(--success-rgb));
    }

    .cf-flow-row.cf-flow-minus .cf-flow-label {
        color: rgb(var(--danger-rgb));
    }

    .cf-flow-row.cf-flow-minus .cf-flow-value {
        color: rgb(var(--danger-rgb));
    }

    .cf-ledger-click {
        cursor: pointer;
        text-decoration: underline dotted;
        text-underline-offset: 2px;
    }

    .cf-ledger-click:hover {
        opacity: 0.85;
    }

    #cfLedgerModal .table {
        font-size: 0.78rem;
        margin-bottom: 0;
    }

    #cfLedgerModal .modal-header {
        background: var(--primary-color);
        color: #fff;
        border-bottom: none;
        padding: 0.6rem 0.85rem;
    }

    #cfLedgerModal .modal-title {
        color: #fff;
        font-weight: 700;
    }

    #cfLedgerModal .btn-close {
        filter: brightness(0) invert(1);
    }

    #cfLedgerModal .dt-buttons {
        margin-bottom: 0.5rem;
    }

    #cfLedgerModal .dt-buttons .btn {
        font-size: 0.75rem;
        padding: 0.25rem 0.6rem;
    }

    .cf-flow-row.cf-flow-total {
        border-top: 1px dashed var(--default-border);
        margin-top: 0.15rem;
        padding-top: 0.4rem;
        font-weight: 700;
    }

    .cf-flow-row.cf-flow-total .cf-flow-label,
    .cf-flow-row.cf-flow-total .cf-flow-value {
        color: var(--primary-color);
        font-weight: 700;
    }

    .cf-flow-row.cf-flow-closing {
        border-top: 2px solid var(--primary02);
        margin-top: 0.2rem;
        padding-top: 0.45rem;
    }

    .cf-flow-row.cf-flow-closing .cf-flow-label,
    .cf-flow-row.cf-flow-closing .cf-flow-value {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 0.82rem;
    }

    .cf-flow-row.cf-flow-wallet {
        background: var(--primary005);
        border-radius: 6px;
        padding: 0.35rem 0.5rem;
        margin-top: 0.35rem;
    }

    .cf-flow-row.cf-flow-wallet .cf-flow-label,
    .cf-flow-row.cf-flow-wallet .cf-flow-value {
        color: var(--primary-color);
        font-weight: 700;
    }

    .cf-child-flow {
        font-size: 0.62rem;
        line-height: 1.45;
    }

    .cf-child-flow .cf-cf-plus { color: rgb(var(--success-rgb)); }
    .cf-child-flow .cf-cf-minus { color: rgb(var(--danger-rgb)); }
    .cf-child-flow .cf-cf-total { color: var(--primary-color); font-weight: 700; }

    .cf-stat-box {
        background: var(--primary005);
        border: 1px solid var(--primary01);
        border-radius: 8px;
        padding: 0.35rem 0.45rem;
        min-width: 0;
    }

    .cf-stat-box.cf-stat-highlight {
        background: var(--primary01);
        border-color: var(--primary02);
    }

    .cf-stat-label {
        display: block;
        font-size: 0.62rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.02em;
        margin-bottom: 0.1rem;
    }

    .cf-stat-value {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--default-text-color);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cf-stat-highlight .cf-stat-value {
        color: var(--primary-color);
    }

    .cf-accurate {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        margin: 0 0.65rem 0.55rem;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
        font-size: 0.65rem;
        font-weight: 700;
        background: rgba(var(--success-rgb), 0.12);
        color: rgb(var(--success-rgb));
    }

    .cf-section-title {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin: 0 0 0.45rem;
    }

    .cf-children-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
        gap: 0.5rem;
    }

    .cf-child {
        border: 1px solid var(--default-border);
        border-left: 3px solid var(--primary-color);
        border-radius: 8px;
        padding: 0.45rem 0.55rem;
        background: var(--custom-white);
        transition: box-shadow 0.15s ease, border-color 0.15s ease;
    }

    .cf-child.cf-clickable {
        cursor: pointer;
    }

    .cf-child.cf-clickable:hover {
        border-color: var(--primary03);
        box-shadow: 0 4px 12px var(--primary01);
    }

    .cf-child-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.35rem;
        margin-bottom: 0.35rem;
    }

    .cf-child-name {
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--default-text-color);
        line-height: 1.25;
        word-break: break-word;
    }

    .cf-child-role {
        font-size: 0.6rem;
        font-weight: 600;
        color: var(--primary-color);
        background: var(--primary01);
        padding: 0.08rem 0.35rem;
        border-radius: 999px;
        white-space: nowrap;
    }

    .cf-child-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.25rem 0.4rem;
    }

    .cf-child-stat {
        font-size: 0.65rem;
        color: var(--text-muted);
    }

    .cf-child-stat strong {
        display: block;
        font-size: 0.72rem;
        color: var(--default-text-color);
        font-weight: 700;
    }

    .cf-empty, .cf-loader {
        text-align: center;
        color: var(--text-muted);
        padding: 1.25rem;
        font-size: 0.82rem;
    }

    @media (max-width: 576px) {
        .cf-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .cf-children-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-3 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-16 mb-0">Cash Flow Tree</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Cash Flow</li>
                </ol>
            </nav>
        </div>
    </div>

    @php
        use Carbon\Carbon;
        $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = Carbon::now()->format('Y-m-d');
    @endphp

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header py-2">
                    <div class="cf-filters w-100">
                        <div>
                            <label class="form-label">Start</label>
                            <input type="date" id="sd" class="form-control" value="{{ $startDate }}" />
                        </div>
                        <div>
                            <label class="form-label">End</label>
                            <input type="date" id="ed" class="form-control" value="{{ $endDate }}" />
                        </div>
                        <div>
                        <label class="form-label">Action</label>
                            <button id="searchBtn" class="btn btn-primary btn-sm w-100">Load</button>
                        </div>
                    </div>
                </div>
                <div class="card-body py-2">
                    <div id="cfBreadcrumb" class="cf-breadcrumb"></div>
                    <div id="cfTree" class="cf-tree-wrap">
                        <div class="cf-empty">Select dates and click Load.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cfLedgerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title mb-0" id="cfLedgerModalTitle">Ledger List</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-2">
                <div id="cfLedgerModalLoader" class="cf-loader"><span class="spinner-border spinner-border-sm text-primary"></span> Loading...</div>
                <div id="cfLedgerModalContent" style="display:none;">
                    <div class="table-responsive">
                        <table id="cfLedgerTable" class="table table-bordered table-sm text-nowrap w-100">
                            <thead id="cfLedgerModalHead"></thead>
                            <tbody id="cfLedgerModalBody"></tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td id="cfLedgerModalTotalLabel" colspan="5" class="text-end">Total</td>
                                    <td id="cfLedgerModalTotal">0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div id="cfLedgerModalEmpty" class="cf-empty" style="display:none;">No records found.</div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script>
let encrypt = "{{ $token }}";
let baseUrl = "{{ config('app.api_base_url') }}";
let rootManagerId = {{ (int) $user_id }};
let hrmUserId = "{{ $hrm_user_id ?? '' }}";

let treePath = [];
let currentChildrenParentId = null;
let cfLedgerDataTable = null;

function destroyLedgerDataTable() {
    if (cfLedgerDataTable) {
        cfLedgerDataTable.destroy();
        cfLedgerDataTable = null;
    }
}

function initLedgerDataTable(title) {
    destroyLedgerDataTable();

    cfLedgerDataTable = $('#cfLedgerTable').DataTable({
        dom: '<"d-flex justify-content-end mb-2"B>frtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: title,
                footer: true,
                exportOptions: { columns: ':visible' }
            },
            {
                extend: 'pdfHtml5',
                title: title,
                footer: true,
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: { columns: ':visible' }
            }
        ],
        paging: true,
        pageLength: 25,
        lengthChange: false,
        ordering: true,
        searching: true,
        info: true,
        autoWidth: false
    });
}

function formatMoney(value) {
    return Number(value || 0).toLocaleString('en-PK', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

function apiHeaders() {
    const headers = {
        'Authorization': 'Bearer ' + encrypt,
        'Accept': 'application/json'
    };
    if (hrmUserId) {
        headers['X-HRM-USER-ID'] = hrmUserId;
    }
    return headers;
}

function ledgerClickAttrs(type, managerId, managerName, count) {
    if (Number(count) <= 0) {
        return { clickClass: '', dataAttrs: '' };
    }
    const safeName = String(managerName || '').replace(/"/g, '&quot;');
    return {
        clickClass: 'cf-ledger-click',
        dataAttrs: `data-ledger-type="${type}" data-manager-id="${managerId}" data-manager-name="${safeName}"`
    };
}

function renderSelectedNode(node) {
    const opening = Number(node.opening_balance || 0);
    const topupIn = Number(node.topup_received || 0);
    const topupInCount = Number(node.topup_received_count || 0);
    const commission = Number(node.commission || 0);
    const commissionCount = Number(node.commission_count || 0);
    const recharge = Number(node.recharge_used || 0);
    const rechargeCount = Number(node.recharge_count || 0);
    const topupOut = Number(node.topup_sent || 0);
    const topupOutCount = Number(node.topup_sent_count || 0);
    const creditTotal = opening + topupIn + commission;
    const closing = Number(node.closing_balance || 0);
    const wallet = Number(node.current_wallet_balance || 0);

    const accurateBadge = node.is_accurate
        ? '<div class="cf-accurate"><i class="ri-check-line"></i> Accurate</div>'
        : '';

    const topupInClick = ledgerClickAttrs('topup_in', node.manager_id, node.name, topupInCount);
    const commissionClick = ledgerClickAttrs('commission', node.manager_id, node.name, commissionCount);
    const rechargeClick = ledgerClickAttrs('recharge', node.manager_id, node.name, rechargeCount);
    const topupOutClick = ledgerClickAttrs('topup_out', node.manager_id, node.name, topupOutCount);

    return `
        <div class="cf-selected">
            <div class="cf-selected-head">
                <div class="cf-selected-name">${node.name}</div>
                <span class="cf-role-badge">${node.role}</span>
            </div>
            <div class="cf-flow">
                <div class="cf-flow-row cf-flow-opening">
                    <span class="cf-flow-label">Opening Balance</span>
                    <span class="cf-flow-value">${formatMoney(opening)}</span>
                </div>
                <div class="cf-flow-row cf-flow-plus ${topupInClick.clickClass}" ${topupInClick.dataAttrs}>
                    <span class="cf-flow-label">+ Topup In (${topupInCount})</span>
                    <span class="cf-flow-value">${formatMoney(topupIn)}</span>
                </div>
                <div class="cf-flow-row cf-flow-plus ${commissionClick.clickClass}" ${commissionClick.dataAttrs}>
                    <span class="cf-flow-label">+ Commission (${commissionCount})</span>
                    <span class="cf-flow-value">${formatMoney(commission)}</span>
                </div>
                <div class="cf-flow-row cf-flow-total">
                    <span class="cf-flow-label">Total</span>
                    <span class="cf-flow-value">${formatMoney(creditTotal)}</span>
                </div>
                <div class="cf-flow-row cf-flow-minus ${rechargeClick.clickClass}" ${rechargeClick.dataAttrs}>
                    <span class="cf-flow-label">− Recharge (${rechargeCount})</span>
                    <span class="cf-flow-value">${formatMoney(recharge)}</span>
                </div>
                <div class="cf-flow-row cf-flow-minus ${topupOutClick.clickClass}" ${topupOutClick.dataAttrs}>
                    <span class="cf-flow-label">− Topup Out (${topupOutCount})</span>
                    <span class="cf-flow-value">${formatMoney(topupOut)}</span>
                </div>
                <div class="cf-flow-row cf-flow-closing">
                    <span class="cf-flow-label">Closing</span>
                    <span class="cf-flow-value">${formatMoney(closing)}</span>
                </div>
                <div class="cf-flow-row cf-flow-wallet">
                    <span class="cf-flow-label">Current Wallet</span>
                    <span class="cf-flow-value">${formatMoney(wallet)}</span>
                </div>
            </div>
            ${accurateBadge}
        </div>
    `;
}

function renderChildNode(node) {
    const opening = Number(node.opening_balance || 0);
    const topupIn = Number(node.topup_received || 0);
    const topupInCount = Number(node.topup_received_count || 0);
    const commission = Number(node.commission || 0);
    const commissionCount = Number(node.commission_count || 0);
    const recharge = Number(node.recharge_used || 0);
    const rechargeCount = Number(node.recharge_count || 0);
    const topupOut = Number(node.topup_sent || 0);
    const topupOutCount = Number(node.topup_sent_count || 0);
    const creditTotal = opening + topupIn + commission;
    const closing = Number(node.closing_balance || 0);
    const wallet = Number(node.current_wallet_balance || 0);
    const clickableClass = node.has_children ? 'cf-clickable' : '';
    const clickable = node.has_children ? 'data-clickable="1"' : '';

    const topupInClick = ledgerClickAttrs('topup_in', node.manager_id, node.name, topupInCount);
    const commissionClick = ledgerClickAttrs('commission', node.manager_id, node.name, commissionCount);
    const rechargeClick = ledgerClickAttrs('recharge', node.manager_id, node.name, rechargeCount);
    const topupOutClick = ledgerClickAttrs('topup_out', node.manager_id, node.name, topupOutCount);

    return `
        <div class="cf-child ${clickableClass}" data-id="${node.manager_id}" ${clickable}>
            <div class="cf-child-head">
                <div class="cf-child-name">${node.name}</div>
                <span class="cf-child-role">${node.role}</span>
            </div>
            <div class="cf-child-flow">
                <div>Opening <strong>${formatMoney(opening)}</strong></div>
                <div class="cf-cf-plus">
                    <span class="${topupInClick.clickClass}" ${topupInClick.dataAttrs}>+ Topup (${topupInCount}) ${formatMoney(topupIn)}</span>
                    · <span class="${commissionClick.clickClass}" ${commissionClick.dataAttrs}>+ Comm (${commissionCount}) ${formatMoney(commission)}</span>
                </div>
                <div class="cf-cf-total">Total ${formatMoney(creditTotal)}</div>
                <div class="cf-cf-minus">
                    <span class="${rechargeClick.clickClass}" ${rechargeClick.dataAttrs}>− Rch (${rechargeCount}) ${formatMoney(recharge)}</span>
                    · <span class="${topupOutClick.clickClass}" ${topupOutClick.dataAttrs}>− Out (${topupOutCount}) ${formatMoney(topupOut)}</span>
                </div>
                <div class="cf-cf-total">Closing ${formatMoney(closing)} · Wallet ${formatMoney(wallet)}</div>
            </div>
        </div>
    `;
}

function renderBreadcrumb() {
    if (!treePath.length) {
        $('#cfBreadcrumb').html('');
        return;
    }

    let html = `<button class="btn btn-sm btn-outline-secondary" data-bc-index="-1">Root</button>`;
    treePath.forEach((item, index) => {
        const activeClass = index === treePath.length - 1 ? 'btn-primary' : 'btn-outline-primary';
        html += `<button class="btn btn-sm ${activeClass}" data-bc-index="${index}">${item.name}</button>`;
    });
    $('#cfBreadcrumb').html(html);
}

function renderTree() {
    if (!treePath.length) {
        $('#cfTree').html('<div class="cf-empty">No data found.</div>');
        return;
    }

    const current = treePath[treePath.length - 1];
    let html = renderSelectedNode(current.node);

    if (currentChildrenParentId !== null) {
        html += `<div class="cf-section-title">Downline — click to expand</div>`;
        html += `<div id="cfChildrenLevel" class="cf-children-grid"><div class="cf-loader"><span class="spinner-border spinner-border-sm text-primary"></span></div></div>`;
    }

    $('#cfTree').html(html);
    renderBreadcrumb();
}

function fetchNode(managerId) {
    return $.ajax({
        url: baseUrl + '/report/cashflow/node',
        type: 'POST',
        headers: apiHeaders(),
        data: {
            start_date: $('#sd').val(),
            end_date: $('#ed').val(),
            manager_id: managerId
        }
    });
}

function fetchChildren(parentId) {
    return $.ajax({
        url: baseUrl + '/report/cashflow/children',
        type: 'POST',
        headers: apiHeaders(),
        data: {
            start_date: $('#sd').val(),
            end_date: $('#ed').val(),
            parent_id: parentId
        }
    });
}

function openLedgerModal(type, managerId, managerName) {
    const titles = {
        recharge: 'Recharges',
        topup_in: 'Topup In',
        topup_out: 'Topup Out',
        commission: 'Commission'
    };

    const modalEl = document.getElementById('cfLedgerModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const modalTitle = (titles[type] || 'Ledger') + ' — ' + managerName;

    destroyLedgerDataTable();
    $('#cfLedgerModalTitle').text(modalTitle);
    $('#cfLedgerModalLoader').show();
    $('#cfLedgerModalContent').hide();
    $('#cfLedgerModalEmpty').hide().text('No records found.');
    $('#cfLedgerModalBody').html('');
    modal.show();

    if (type === 'recharge') {
        $('#cfLedgerModalHead').html(`
            <tr>
                <th>#</th><th>Date</th><th>Tran ID</th><th>Username</th><th>Service</th><th>Amount</th><th>Balance</th>
            </tr>
        `);
        $('#cfLedgerModalTotalLabel').attr('colspan', 5);
    } else if (type === 'commission') {
        $('#cfLedgerModalHead').html(`
            <tr>
                <th>#</th><th>Date</th><th>Tran ID</th><th>Type</th><th>Detail</th><th>Amount</th><th>Balance</th>
            </tr>
        `);
        $('#cfLedgerModalTotalLabel').attr('colspan', 5);
    } else {
        $('#cfLedgerModalHead').html(`
            <tr>
                <th>#</th><th>Date</th><th>Tran ID</th><th>Manager</th><th>Payment</th><th>Amount</th><th>Balance</th>
            </tr>
        `);
        $('#cfLedgerModalTotalLabel').attr('colspan', 5);
    }

    $.ajax({
        url: baseUrl + '/report/cashflow/ledger',
        type: 'POST',
        headers: apiHeaders(),
        data: {
            start_date: $('#sd').val(),
            end_date: $('#ed').val(),
            manager_id: managerId,
            type: type
        }
    }).done(function(res) {
        $('#cfLedgerModalLoader').hide();

        if (!res.status || !res.data || !res.data.length) {
            $('#cfLedgerModalEmpty').show();
            return;
        }

        let total = 0;
        let rows = '';

        res.data.forEach(function(item, index) {
            total += Number(item.amount || 0);
            const col4 = item.party;
            const col5 = type === 'recharge' ? item.detail : (type === 'commission' ? item.detail : item.payment_type);
            rows += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.datetime}</td>
                    <td>${item.tran_id || '-'}</td>
                    <td>${col4}</td>
                    <td>${col5}</td>
                    <td>${formatMoney(item.amount)}</td>
                    <td>${formatMoney(item.balance)}</td>
                </tr>
            `;
        });

        $('#cfLedgerModalBody').html(rows);
        $('#cfLedgerModalTotal').text(formatMoney(total));
        $('#cfLedgerModalContent').show();
        initLedgerDataTable(modalTitle);
    }).fail(function() {
        destroyLedgerDataTable();
        $('#cfLedgerModalLoader').hide();
        $('#cfLedgerModalEmpty').text('Failed to load records.').show();
    });
}

function loadRoot() {
    $('#cfTree').html('<div class="cf-loader"><span class="spinner-border spinner-border-sm text-primary"></span> Loading...</div>');
    treePath = [];
    currentChildrenParentId = null;

    fetchNode(rootManagerId).done(function(res) {
        if (!res.status || !res.data) {
            $('#cfTree').html('<div class="cf-empty">Unable to load cash flow.</div>');
            return;
        }

        treePath = [{ id: res.data.manager_id, name: res.data.name, node: res.data }];
        currentChildrenParentId = res.data.has_children ? res.data.manager_id : null;
        renderTree();

        if (currentChildrenParentId) {
            loadChildren(currentChildrenParentId);
        }
    }).fail(function() {
        $('#cfTree').html('<div class="cf-empty">Failed to load cash flow.</div>');
    });
}

function loadChildren(parentId) {
    fetchChildren(parentId).done(function(res) {
        const children = (res && res.data) ? res.data : [];
        let html = '';

        if (!children.length) {
            html = '<div class="cf-empty">No child managers found.</div>';
        } else {
            children.forEach(function(child) {
                html += renderChildNode(child);
            });
        }

        $('#cfChildrenLevel').html(html);
    }).fail(function() {
        $('#cfChildrenLevel').html('<div class="cf-empty">Failed to load children.</div>');
    });
}

function drillTo(index) {
    treePath = treePath.slice(0, index + 1);
    const current = treePath[treePath.length - 1];
    currentChildrenParentId = current.node.has_children ? current.id : null;
    renderTree();

    if (currentChildrenParentId) {
        loadChildren(currentChildrenParentId);
    }
}

$('#searchBtn').on('click', function() {
    loadRoot();
});

$('#cfLedgerModal').on('hidden.bs.modal', function() {
    destroyLedgerDataTable();
});

$('#cfBreadcrumb').on('click', 'button[data-bc-index]', function() {
    const index = parseInt($(this).data('bc-index'), 10);
    if (index === -1) {
        loadRoot();
        return;
    }
    drillTo(index);
});

$('#cfTree').on('click', '.cf-ledger-click', function(e) {
    e.stopPropagation();
    const type = $(this).data('ledger-type');
    const managerId = parseInt($(this).data('manager-id'), 10);
    const managerName = $(this).data('manager-name') || 'Manager';
    if (type && managerId > 0) {
        openLedgerModal(type, managerId, managerName);
    }
});

$('#cfTree').on('click', '#cfChildrenLevel .cf-child[data-clickable="1"]', function(e) {
    if ($(e.target).closest('.cf-ledger-click').length) {
        return;
    }

    const managerId = parseInt($(this).data('id'), 10);
    const lastInPath = treePath.length ? treePath[treePath.length - 1].id : null;

    if (managerId === lastInPath) {
        return;
    }

    fetchNode(managerId).done(function(res) {
        if (!res.status || !res.data) return;

        treePath.push({ id: res.data.manager_id, name: res.data.name, node: res.data });
        currentChildrenParentId = res.data.has_children ? res.data.manager_id : null;
        renderTree();

        if (currentChildrenParentId) {
            loadChildren(currentChildrenParentId);
        } else {
            $('#cfChildrenLevel').replaceWith('<div class="cf-empty">No further levels.</div>');
        }
    });
});
</script>
@endsection
