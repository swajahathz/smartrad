@php
    $section = $section ?? '';
@endphp

@if ($section === 'nav')
    <a class="nav-link" data-bs-toggle="tab" role="tab" aria-current="page" href="#radiussync"
        aria-selected="false"><i class="ri-refresh-line me-2 align-middle d-inline-block"></i>Sync</a>
@elseif ($section === 'content')
    <div class="tab-pane text-muted" id="radiussync" role="tabpanel" style="padding:5px;">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h6 class="mb-1 fw-semibold text-dark">Radius Sync</h6>
                <p class="small text-muted mb-0">Sync one entity or all. Jobs run in the background — you can leave this page.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-primary" id="radiusSyncCheckBtn">
                    <i class="ri-search-eye-line me-1 align-middle"></i>Check Status
                </button>
                <button type="button" class="btn btn-primary" id="radiusSyncNowBtn">
                    <i class="ri-refresh-line me-1 align-middle"></i>Sync All
                </button>
            </div>
        </div>

        <div id="radiusSyncAlert" class="alert alert-secondary border-0 mb-3 py-2 d-none" role="alert"></div>

        <div id="radiusSyncProgressWrap" class="mb-3 d-none">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-semibold text-dark" id="radiusSyncProgressLabel">Ready</span>
                <span class="small text-muted" id="radiusSyncProgressPct">0%</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div id="radiusSyncProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                    role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <ul class="list-unstyled mb-0 mt-2 small" id="radiusSyncStepList">
                <li data-step="nas"><span class="radius-sync-step-icon text-muted">○</span> NAS</li>
                <li data-step="policy"><span class="radius-sync-step-icon text-muted">○</span> Policy / Grouplist</li>
                <li data-step="services"><span class="radius-sync-step-icon text-muted">○</span> Services</li>
                <li data-step="scheduler"><span class="radius-sync-step-icon text-muted">○</span> Service Scheduler</li>
                <li data-step="manager_vlan"><span class="radius-sync-step-icon text-muted">○</span> Manager VLAN</li>
                <li data-step="manager_mac_lock"><span class="radius-sync-step-icon text-muted">○</span> Manager MAC Lock</li>
                <li data-step="subscribers"><span class="radius-sync-step-icon text-muted">○</span> Subscribers</li>
                <li data-step="radreply"><span class="radius-sync-step-icon text-muted">○</span> Radreply (Static IP)</li>
            </ul>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered text-nowrap w-100 mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Entity</th>
                        <th scope="col" class="text-center">API</th>
                        <th scope="col" class="text-center">Radius</th>
                        <th scope="col" class="text-center">Missing</th>
                        <th scope="col" class="text-center">Mismatch</th>
                        <th scope="col" class="text-center">Status</th>
                        <th scope="col" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="radiusSyncStatusTbody">
                    <tr data-entity="nas">
                        <td class="text-dark fw-semibold">NAS</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="policy">
                        <td class="text-dark fw-semibold">Policy / Grouplist</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="services">
                        <td class="text-dark fw-semibold">Services</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="scheduler">
                        <td class="text-dark fw-semibold">Service Scheduler</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="manager_vlan">
                        <td class="text-dark fw-semibold">Manager VLAN</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="manager_mac_lock">
                        <td class="text-dark fw-semibold">Manager MAC Lock</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="subscribers">
                        <td class="text-dark fw-semibold">Subscribers</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                    <tr data-entity="radreply">
                        <td class="text-dark fw-semibold">Radreply (Static IP)</td>
                        <td class="text-center radius-sync-api">—</td>
                        <td class="text-center radius-sync-radius">—</td>
                        <td class="text-center radius-sync-missing">—</td>
                        <td class="text-center radius-sync-mismatch">—</td>
                        <td class="text-center radius-sync-status"><span class="badge bg-secondary-transparent">Pending</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-primary radius-sync-row-btn">
                                <i class="ri-refresh-line me-1 align-middle"></i>Sync
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card border mb-0">
            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-dark small mb-0">Sync Logs</span>
                <button type="button" class="btn btn-sm btn-light" id="radiusSyncClearLogsBtn">Clear</button>
            </div>
            <div class="card-body p-0">
                <pre id="radiusSyncLogs" class="mb-0 radius-sync-logs">Waiting for Check Status / Sync…</pre>
            </div>
        </div>

        <div class="modal fade" id="radiusSyncMismatchModal" tabindex="-1" aria-labelledby="radiusSyncMismatchModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-warning">
                        <h6 class="modal-title text-dark mb-0" id="radiusSyncMismatchModalLabel">Mismatch list</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-2" id="radiusSyncMismatchModalHint"></p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 56px;">#</th>
                                        <th>Item</th>
                                        <th>Field</th>
                                        <th>API</th>
                                        <th>Radius</th>
                                    </tr>
                                </thead>
                                <tbody id="radiusSyncMismatchModalTbody">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No mismatches.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .radius-sync-mismatch-link {
                color: #d63384;
                font-weight: 600;
                text-decoration: underline;
                cursor: pointer;
            }
            .radius-sync-mismatch-link:hover {
                color: #a61e4d;
            }
            .radius-sync-logs {
                max-height: 260px;
                overflow: auto;
                background: #0f172a;
                color: #e2e8f0;
                font-size: 12px;
                padding: 12px;
                white-space: pre-wrap;
                word-break: break-word;
            }
            #radiusSyncStepList li {
                padding: 2px 0;
            }
            #radiusSyncStepList li.is-running {
                color: #0d6efd;
                font-weight: 600;
            }
            #radiusSyncStepList li.is-done {
                color: #198754;
            }
            #radiusSyncStepList li.is-error {
                color: #dc3545;
            }
            .radius-sync-row-btn {
                min-width: 78px;
            }
        </style>
    </div>
@endif
