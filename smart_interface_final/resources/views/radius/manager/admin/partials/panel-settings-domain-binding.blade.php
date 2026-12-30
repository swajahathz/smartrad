@php
    $section = $section ?? '';
@endphp

@if ($section === 'nav')
    <a class="nav-link" data-bs-toggle="tab" role="tab" aria-current="page" href="#domainbinding"
        aria-selected="false"><i class="ri-global-line me-2 align-middle d-inline-block"></i>Domain Binding</a>
@elseif ($section === 'content')
    <div class="tab-pane text-muted" id="domainbinding" role="tabpanel" style="padding:5px;">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h6 class="mb-0 fw-semibold">Bound domains</h6>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDomainModal">
                <i class="ri-add-line me-1 align-middle"></i>Add Domain
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered text-nowrap w-100 mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 64px;">#</th>
                        <th scope="col">Domain name</th>
                        <th scope="col" style="width: 210px;">Action</th>
                    </tr>
                </thead>
                <tbody id="adminDomainBindingTbody">
                    <tr id="adminDomainBindingLoadingRow">
                        <td colspan="3" class="text-muted text-center py-3">Switch to this tab to load domains…</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="addDomainModal" tabindex="-1" aria-labelledby="addDomainModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="addDomainModalLabel">Add domain</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="domainNameInput" class="form-label">Domain name</label>
                        <input type="text" class="form-control" id="domainNameInput" name="domain_name"
                            placeholder="e.g. portal.yourisp.com" autocomplete="off">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="adminDomainModalAddBtn">Add</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="assignDomainManagerModal" tabindex="-1" aria-labelledby="assignDomainManagerModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-primary text-white">
                        <h6 class="modal-title" id="assignDomainManagerModalLabel" style="color: #fff;">Assign Managers</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="domainManagerDomainId" value="">
                        <div class="mb-3">
                            <span class="text-muted">Domain:</span>
                            <span class="fw-semibold" id="domainManagerDomainName">-</span>
                        </div>
                        <div class="row align-items-start">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="fw-bold">Available Managers</label>
                                    <span class="badge bg-secondary">Unassigned</span>
                                </div>
                                <div class="border rounded p-2 domain-manager-list">
                                    <div id="domainAvailableManagers"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="fw-bold">Assigned Managers</label>
                                    <span class="badge bg-success">Assigned</span>
                                </div>
                                <div class="border rounded p-2 domain-manager-list">
                                    <div id="domainAssignedManagers"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="restrictDomainManagerModal" tabindex="-1" aria-labelledby="restrictDomainManagerModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-danger text-white">
                        <h6 class="modal-title" id="restrictDomainManagerModalLabel" style="color: #fff;">Restricted Managers</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="restrictedDomainManagerDomainId" value="">
                        <div class="mb-3">
                            <span class="text-muted">Domain:</span>
                            <span class="fw-semibold" id="restrictedDomainManagerDomainName">-</span>
                        </div>
                        <div class="row align-items-start">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="fw-bold">Available Managers</label>
                                    <span class="badge bg-secondary">Not restricted</span>
                                </div>
                                <div class="border rounded p-2 domain-manager-list">
                                    <div id="restrictedDomainAvailableManagers"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="fw-bold">Restricted Managers</label>
                                    <span class="badge bg-danger">Restricted</span>
                                </div>
                                <div class="border rounded p-2 domain-manager-list">
                                    <div id="restrictedDomainManagers"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .domain-manager-list {
                height: 420px;
                overflow-y: auto;
                background: #fafafa;
            }

            .domain-manager-item {
                padding: 10px;
                border-radius: 8px;
                transition: 0.2s;
                border: 1px solid #8080800f;
            }

            .domain-manager-item:hover {
                background: #f1f1f1;
            }
        </style>
    </div>
@endif
