@php
    $section = $section ?? '';
    $apiBase = rtrim((string) config('app.api_base_url'), '/');
@endphp

@if ($section === 'nav')
    <a class="nav-link" data-bs-toggle="tab" role="tab" aria-current="page" href="#clientapi"
        aria-selected="false"><i class="ri-key-2-line me-2 align-middle d-inline-block"></i>API</a>
@elseif ($section === 'content')
    <div class="tab-pane text-muted" id="clientapi" role="tabpanel" style="padding:5px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h6 class="mb-1 fw-semibold text-dark">Client APIs</h6>
                <p class="small text-muted mb-0">Manage keys in the modal, then test the APIs below.</p>
            </div>
            <button type="button" class="btn btn-primary" id="clientApiKeysModalBtn"
                data-bs-toggle="modal" data-bs-target="#clientApiKeysModal">
                <i class="ri-key-2-line me-1 align-middle"></i>API Keys
            </button>
        </div>

        <div class="mb-4">
            <label class="form-label small mb-1">Key for testing / examples</label>
            <select class="form-select" id="clientApiActiveKey" style="max-width: 420px;">
                <option value="">No enabled key</option>
            </select>
        </div>

        <div class="modal fade" id="clientApiKeysModal" tabindex="-1" aria-labelledby="clientApiKeysModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <div>
                            <h6 class="modal-title text-dark mb-1" id="clientApiKeysModalLabel">API Keys</h6>
                            <p class="small text-muted mb-0">Ek admin multiple keys bana sakta hai. Har key ka name alag hoga. Disable key se access band ho jata hai; purani keys delete ke baghair kaam karti rehti hain.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                            <input type="text" class="form-control" id="clientApiNewName"
                                placeholder="Key name (e.g. Client App)" style="max-width: 280px;">
                            <button type="button" class="btn btn-primary" id="clientApiGenerateBtn">Generate API</button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>API Key</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 180px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="clientApiKeysTbody">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Loading…</td>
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

        <div class="accordion" id="clientApiAccordion">
            <div class="accordion-item border mb-2">
                <h2 class="accordion-header" id="clientApiSubHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiSubCollapse" aria-expanded="false" aria-controls="clientApiSubCollapse">
                        <span class="fw-semibold text-dark me-2">Subscriber List</span>
                        <span class="badge bg-success">GET</span>
                    </button>
                </h2>
                <div id="clientApiSubCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiSubHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiSubscriberUrl" readonly
                                value="{{ $apiBase }}/public/v1/subscribers"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiSubscriberUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> GET</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Optional query: <code>page</code>, <code>per_page</code> (max 200), <code>search</code>, <code>status</code> (all, active, expired), <code>enable</code> (all, enabled, disabled), <code>manager</code> (managername or user_id), <code>hierarchy</code> (all, own).</p>
                        <p class="small mb-2"><code>manager</code> + <code>hierarchy=all</code> (default): the manager's users and those of every manager under it (franchise → dealers → sub dealers → junior dealers). <code>hierarchy=own</code>: only the users the manager owns itself.</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small client-api-example" data-url-input="#clientApiSubscriberUrl" style="white-space: pre-wrap;"></pre>

                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small mb-1">page</label>
                                <input type="number" min="1" class="form-control" id="clientApiPage" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">per_page</label>
                                <input type="number" min="1" max="200" class="form-control" id="clientApiPerPage" value="10">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">search</label>
                                <input type="text" class="form-control" id="clientApiSearch" placeholder="username, mobile, name">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">status</label>
                                <select class="form-select" id="clientApiStatus">
                                    <option value="all">all</option>
                                    <option value="active">active</option>
                                    <option value="expired">expired</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">enable</label>
                                <select class="form-select" id="clientApiEnable">
                                    <option value="all">all</option>
                                    <option value="enabled">enabled</option>
                                    <option value="disabled">disabled</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">manager</label>
                                <select class="form-select client-api-manager-select" id="clientApiSubscriberManager" data-all-label="All subscribers (admin)">
                                    <option value="">All subscribers (admin)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">hierarchy</label>
                                <select class="form-select" id="clientApiSubscriberHierarchy">
                                    <option value="all">all: manager + all managers under it</option>
                                    <option value="own">own: only the manager's own users</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-2">
                <h2 class="accordion-header" id="clientApiServiceHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiServiceCollapse" aria-expanded="false" aria-controls="clientApiServiceCollapse">
                        <span class="fw-semibold text-dark me-2">Service List</span>
                        <span class="badge bg-success">GET</span>
                    </button>
                </h2>
                <div id="clientApiServiceCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiServiceHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiServiceUrl" readonly
                                value="{{ $apiBase }}/public/v1/services"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiServiceUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> GET</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Optional query: <code>page</code>, <code>per_page</code> (max 200), <code>search</code> (name, description), <code>enable</code> (all, enabled, disabled), <code>manager</code> (managername or user_id).</p>
                        <p class="small mb-2"><code>manager</code>: only the packages assigned to that manager (franchise, dealer, sub dealer, junior dealer), with <code>price</code> = that manager's price and <code>commission</code> = its commission. Empty or the admin = all packages.</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small client-api-example" data-url-input="#clientApiServiceUrl" style="white-space: pre-wrap;"></pre>

                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small mb-1">page</label>
                                <input type="number" min="1" class="form-control" id="clientApiServicePage" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">per_page</label>
                                <input type="number" min="1" max="200" class="form-control" id="clientApiServicePerPage" value="10">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small mb-1">search</label>
                                <input type="text" class="form-control" id="clientApiServiceSearch" placeholder="service name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small mb-1">enable</label>
                                <select class="form-select" id="clientApiServiceEnable">
                                    <option value="all">all</option>
                                    <option value="enabled">enabled</option>
                                    <option value="disabled">disabled</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">manager</label>
                                <select class="form-select client-api-manager-select" id="clientApiServiceManager" data-all-label="All packages (admin)">
                                    <option value="">All packages (admin)</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiServiceTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiServiceReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-2">
                <h2 class="accordion-header" id="clientApiManagerHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiManagerCollapse" aria-expanded="false" aria-controls="clientApiManagerCollapse">
                        <span class="fw-semibold text-dark me-2">Manager List</span>
                        <span class="badge bg-success">GET</span>
                    </button>
                </h2>
                <div id="clientApiManagerCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiManagerHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiManagerUrl" readonly
                                value="{{ $apiBase }}/public/v1/managers"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiManagerUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> GET</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Optional query: <code>page</code>, <code>per_page</code> (max 200), <code>search</code>, <code>role</code> (all, franchise, dealer, subdealer, juniordealer, hrm, admin), <code>enable</code> (all, enabled, disabled).</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small client-api-example" data-url-input="#clientApiManagerUrl" style="white-space: pre-wrap;"></pre>

                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small mb-1">page</label>
                                <input type="number" min="1" class="form-control" id="clientApiManagerPage" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">per_page</label>
                                <input type="number" min="1" max="200" class="form-control" id="clientApiManagerPerPage" value="10">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">search</label>
                                <input type="text" class="form-control" id="clientApiManagerSearch" placeholder="manager name, mobile">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">role</label>
                                <select class="form-select" id="clientApiManagerRole">
                                    <option value="all">all</option>
                                    <option value="admin">admin</option>
                                    <option value="franchise">franchise</option>
                                    <option value="dealer">dealer</option>
                                    <option value="subdealer">subdealer</option>
                                    <option value="juniordealer">juniordealer</option>
                                    <option value="hrm">hrm</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">enable</label>
                                <select class="form-select" id="clientApiManagerEnable">
                                    <option value="all">all</option>
                                    <option value="enabled">enabled</option>
                                    <option value="disabled">disabled</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiManagerTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiManagerReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-2">
                <h2 class="accordion-header" id="clientApiTopupHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiTopupCollapse" aria-expanded="false" aria-controls="clientApiTopupCollapse">
                        <span class="fw-semibold text-dark me-2">Topup Invoice</span>
                        <span class="badge bg-success">GET</span>
                    </button>
                </h2>
                <div id="clientApiTopupCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiTopupHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiTopupUrl" readonly
                                value="{{ $apiBase }}/public/v1/topup-invoices"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiTopupUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> GET</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Optional query: <code>period</code> (this_month, last_month, custom), <code>from</code>, <code>to</code> (for custom), <code>page</code>, <code>per_page</code>, <code>search</code>, <code>type</code> (all, sent, received). Reply includes <code>sum.amount</code> and <code>sum.count</code>.</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small client-api-example" data-url-input="#clientApiTopupUrl" style="white-space: pre-wrap;"></pre>

                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small mb-1">period</label>
                                <select class="form-select" id="clientApiTopupPeriod">
                                    <option value="this_month">this_month</option>
                                    <option value="last_month">last_month</option>
                                    <option value="custom">custom</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">from</label>
                                <input type="date" class="form-control" id="clientApiTopupFrom">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">to</label>
                                <input type="date" class="form-control" id="clientApiTopupTo">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">type</label>
                                <select class="form-select" id="clientApiTopupType">
                                    <option value="all">all</option>
                                    <option value="sent">sent</option>
                                    <option value="received">received</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">page</label>
                                <input type="number" min="1" class="form-control" id="clientApiTopupPage" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">per_page</label>
                                <input type="number" min="1" max="200" class="form-control" id="clientApiTopupPerPage" value="10">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small mb-1">search</label>
                                <input type="text" class="form-control" id="clientApiTopupSearch" placeholder="tran id, manager, payment">
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiTopupTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiTopupReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-2">
                <h2 class="accordion-header" id="clientApiRechargeHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiRechargeCollapse" aria-expanded="false" aria-controls="clientApiRechargeCollapse">
                        <span class="fw-semibold text-dark me-2">Card Recharge Invoice</span>
                        <span class="badge bg-success">GET</span>
                    </button>
                </h2>
                <div id="clientApiRechargeCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiRechargeHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiRechargeUrl" readonly
                                value="{{ $apiBase }}/public/v1/recharge-invoices"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiRechargeUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> GET</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Optional query: <code>period</code> (this_month, last_month, custom), <code>from</code>, <code>to</code>, <code>page</code>, <code>per_page</code>, <code>search</code>. Reply includes <code>sum.owner_price</code>, <code>sum.admin_price</code>, <code>sum.admin_commission</code>, <code>sum.count</code>.</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small client-api-example" data-url-input="#clientApiRechargeUrl" style="white-space: pre-wrap;"></pre>

                        <div class="row g-2 mb-3">
                            <div class="col-md-2">
                                <label class="form-label small mb-1">period</label>
                                <select class="form-select" id="clientApiRechargePeriod">
                                    <option value="this_month">this_month</option>
                                    <option value="last_month">last_month</option>
                                    <option value="custom">custom</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">from</label>
                                <input type="date" class="form-control" id="clientApiRechargeFrom">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">to</label>
                                <input type="date" class="form-control" id="clientApiRechargeTo">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">page</label>
                                <input type="number" min="1" class="form-control" id="clientApiRechargePage" value="1">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">per_page</label>
                                <input type="number" min="1" max="200" class="form-control" id="clientApiRechargePerPage" value="10">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">search</label>
                                <input type="text" class="form-control" id="clientApiRechargeSearch" placeholder="username, tran id">
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiRechargeTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiRechargeReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-2">
                <h2 class="accordion-header" id="clientApiCardChargeHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiCardChargeCollapse" aria-expanded="false" aria-controls="clientApiCardChargeCollapse">
                        <span class="fw-semibold text-dark me-2">Card Recharge</span>
                        <span class="badge bg-warning text-dark">POST</span>
                    </button>
                </h2>
                <div id="clientApiCardChargeCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiCardChargeHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiCardChargeUrl" readonly
                                value="{{ $apiBase }}/public/v1/card-recharge"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiCardChargeUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> POST</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Body (form or JSON): <code>username</code> (required), <code>tranId</code> (required, unique, max 50), <code>skip_balance</code> (<code>1</code> = do not charge the owner's wallet, <code>0</code> = charge the wallet; default 0).</p>
                        <p class="small mb-2">Reply <code>code</code>: <code>00</code> charged successfully, <code>02</code> duplicate tranId, <code>03</code> owner wallet balance not enough, <code>04</code> invalid username or other error (see <code>message</code>).</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small" id="clientApiCardChargeExample" style="white-space: pre-wrap;"></pre>

                        <div class="alert alert-warning small py-2 mb-3">Test reply really recharges the subscriber.</div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <label class="form-label small mb-1">username</label>
                                <input type="text" class="form-control" id="clientApiCardChargeUsername" placeholder="subscriber username">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small mb-1">tranId</label>
                                <input type="text" class="form-control" id="clientApiCardChargeTranId" maxlength="50" placeholder="unique transaction id">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small mb-1">skip_balance</label>
                                <select class="form-select" id="clientApiCardChargeSkip">
                                    <option value="0">0 — charge owner wallet</option>
                                    <option value="1">1 — skip owner wallet</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiCardChargeTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiCardChargeReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>

            <div class="accordion-item border mb-0">
                <h2 class="accordion-header" id="clientApiTopupPostHeading">
                    <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                        data-bs-target="#clientApiTopupPostCollapse" aria-expanded="false" aria-controls="clientApiTopupPostCollapse">
                        <span class="fw-semibold text-dark me-2">Topup</span>
                        <span class="badge bg-warning text-dark">POST</span>
                    </button>
                </h2>
                <div id="clientApiTopupPostCollapse" class="accordion-collapse collapse"
                    aria-labelledby="clientApiTopupPostHeading" data-bs-parent="#clientApiAccordion">
                    <div class="accordion-body">
                        <label class="form-label small mb-1">URL</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="clientApiTopupPostUrl" readonly
                                value="{{ $apiBase }}/public/v1/topup"
                                style="font-family: monospace;">
                            <button type="button" class="btn btn-outline-secondary client-api-copy-url-btn"
                                data-target="#clientApiTopupPostUrl">Copy</button>
                        </div>

                        <p class="small text-dark mb-2"><strong>Method:</strong> POST</p>
                        <p class="small text-dark mb-2"><strong>Header:</strong> <code>X-Api-Key: YOUR_KEY</code> and <code>Accept: application/json</code></p>
                        <p class="small mb-2">Body (form or JSON): <code>managername</code> (receiver, required), <code>amount</code> (required, min 1), <code>tranId</code> (required, unique, max 50), <code>payment_type</code> (required, e.g. Cash, Online Transfer, Cheque), <code>remarks</code> (optional). The sender is always the admin who owns the key.</p>
                        <p class="small mb-2">Reply <code>code</code>: <code>00</code> topup successful, <code>01</code> invalid managername, <code>02</code> duplicate tranId, <code>03</code> balance not available in admin account, <code>04</code> other error (see <code>message</code>).</p>

                        <label class="form-label small mb-1">Example for the client</label>
                        <pre class="mb-3 p-2 border rounded bg-light small" id="clientApiTopupPostExample" style="white-space: pre-wrap;"></pre>

                        <div class="alert alert-warning small py-2 mb-3">Test reply really sends the topup.</div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-3">
                                <label class="form-label small mb-1">managername</label>
                                <input type="text" class="form-control" id="clientApiTopupPostManager" placeholder="receiver manager">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">amount</label>
                                <input type="number" min="1" step="0.01" class="form-control" id="clientApiTopupPostAmount">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">tranId</label>
                                <input type="text" class="form-control" id="clientApiTopupPostTranId" maxlength="50" placeholder="unique transaction id">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small mb-1">payment_type</label>
                                <select class="form-select" id="clientApiTopupPostPayment">
                                    <option value="Cash">Cash</option>
                                    <option value="Online Transfer">Online Transfer</option>
                                    <option value="Cheque">Cheque</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small mb-1">remarks</label>
                                <input type="text" class="form-control" id="clientApiTopupPostRemarks" placeholder="optional">
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary mb-3" id="clientApiTopupPostTestBtn">Test reply</button>
                        <label class="form-label small mb-1">Reply</label>
                        <pre id="clientApiTopupPostReply" class="mb-0 p-2 border rounded" style="max-height: 360px; overflow: auto; background: #0f172a; color: #e2e8f0; white-space: pre-wrap;">Generate a key, then test.</pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
@elseif ($section === 'script')
    <script>
        (function () {
            var clientApiKeysCache = [];
            var clientApiKeysLoading = false;

            function clientApiKeyValue() {
                return ($('#clientApiActiveKey').val() || '').trim();
            }

            function renderClientApiExamples() {
                var key = clientApiKeyValue() || 'YOUR_KEY';
                $('.client-api-example').each(function () {
                    var url = ($($(this).data('url-input')).val() || '').trim();
                    $(this).text(
                        'curl -X GET "' + url + '?page=1&per_page=50" \\\n' +
                        '  -H "Accept: application/json" \\\n' +
                        '  -H "X-Api-Key: ' + key + '"'
                    );
                });
                var cardUrl = ($('#clientApiCardChargeUrl').val() || '').trim();
                $('#clientApiCardChargeExample').text(
                    'curl -X POST "' + cardUrl + '" \\\n' +
                    '  -H "Accept: application/json" \\\n' +
                    '  -H "X-Api-Key: ' + key + '" \\\n' +
                    '  -d "username=SUBSCRIBER" \\\n' +
                    '  -d "tranId=TXN123456" \\\n' +
                    '  -d "skip_balance=0"'
                );
                var topupUrl = ($('#clientApiTopupPostUrl').val() || '').trim();
                $('#clientApiTopupPostExample').text(
                    'curl -X POST "' + topupUrl + '" \\\n' +
                    '  -H "Accept: application/json" \\\n' +
                    '  -H "X-Api-Key: ' + key + '" \\\n' +
                    '  -d "managername=MANAGER" \\\n' +
                    '  -d "amount=1000" \\\n' +
                    '  -d "tranId=TXN123456" \\\n' +
                    '  -d "payment_type=Cash" \\\n' +
                    '  -d "remarks=Topup via API"'
                );
            }

            function copyText(value, label) {
                if (!value) {
                    showToast('bg-warning', 'API', 'Nothing to copy.');
                    return;
                }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(value).then(function () {
                        showToast('bg-success', 'API', label + ' copied.');
                    }).catch(function () {
                        showToast('bg-danger', 'API', 'Could not copy.');
                    });
                    return;
                }
                showToast('bg-danger', 'API', 'Could not copy.');
            }

            function renderClientApiKeys(keys, preferredKey) {
                clientApiKeysCache = Array.isArray(keys) ? keys : [];
                var $tbody = $('#clientApiKeysTbody');
                var $select = $('#clientApiActiveKey');
                var selected = preferredKey || $select.val() || '';

                if (!clientApiKeysCache.length) {
                    $tbody.html('<tr><td colspan="4" class="text-center text-muted py-3">No API keys yet.</td></tr>');
                    $select.html('<option value="">No enabled key</option>');
                    renderClientApiExamples();
                    return;
                }

                var rows = '';
                var options = '';
                clientApiKeysCache.forEach(function (item) {
                    var enabled = !!item.enabled;
                    rows += '<tr>' +
                        '<td class="text-dark fw-semibold">' + $('<div>').text(item.name || '-').html() +
                        '<div class="small text-muted">' + $('<div>').text(item.created_at || '').html() + '</div></td>' +
                        '<td><code style="word-break: break-all;">' + $('<div>').text(item.api_key || '').html() + '</code></td>' +
                        '<td>' + (enabled
                            ? '<span class="badge bg-success">Enabled</span>'
                            : '<span class="badge bg-secondary">Disabled</span>') + '</td>' +
                        '<td class="text-nowrap">' +
                            '<button type="button" class="btn btn-sm btn-outline-secondary me-1 client-api-copy-key-btn" data-key="' + $('<div>').text(item.api_key || '').html() + '">Copy</button>' +
                            '<button type="button" class="btn btn-sm ' + (enabled ? 'btn-outline-warning' : 'btn-outline-success') + ' me-1 client-api-toggle-btn" data-id="' + item.id + '">' +
                                (enabled ? 'Disable' : 'Enable') +
                            '</button>' +
                            '<button type="button" class="btn btn-sm btn-outline-danger client-api-delete-btn" data-id="' + item.id + '">Delete</button>' +
                        '</td></tr>';
                    if (enabled) {
                        options += '<option value="' + $('<div>').text(item.api_key || '').html() + '">' +
                            $('<div>').text((item.name || 'Key') + ' — ' + (item.api_key || '')).html() +
                            '</option>';
                    }
                });
                $tbody.html(rows);

                if (!options) {
                    $select.html('<option value="">No enabled key</option>');
                } else {
                    $select.html(options);
                    if (selected && $select.find('option[value="' + selected.replace(/"/g, '\\"') + '"]').length) {
                        $select.val(selected);
                    }
                }
                renderClientApiExamples();
            }

            function loadClientApiKeys(preferredKey) {
                if (clientApiKeysLoading) {
                    return;
                }
                clientApiKeysLoading = true;
                $('#clientApiKeysTbody').html('<tr><td colspan="4" class="text-center text-muted py-3">Loading…</td></tr>');
                $.ajax({
                    url: baseUrl + '/client-api/keys',
                    type: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (res) {
                        renderClientApiKeys(res && res.keys ? res.keys : [], preferredKey);
                    },
                    error: function () {
                        $('#clientApiKeysTbody').html('<tr><td colspan="4" class="text-center text-danger py-3">Could not load keys.</td></tr>');
                        showToast('bg-danger', 'API', 'Could not load API keys.');
                    },
                    complete: function () {
                        clientApiKeysLoading = false;
                    }
                });
            }

            function runClientApiTest(options) {
                var key = clientApiKeyValue();
                if (!key) {
                    showToast('bg-warning', 'API', 'Select or generate an enabled API key first.');
                    return;
                }
                $(options.button).prop('disabled', true);
                $(options.reply).text('Loading…');
                $.ajax({
                    url: options.url,
                    type: options.type || 'GET',
                    headers: {
                        'X-Api-Key': key,
                        'Accept': 'application/json'
                    },
                    data: options.data || {},
                    success: function (res, _text, xhr) {
                        $(options.reply).text('HTTP ' + xhr.status + '\n' + JSON.stringify(res, null, 2));
                    },
                    error: function (xhr) {
                        var body = xhr.responseText || '';
                        try {
                            body = JSON.stringify(xhr.responseJSON, null, 2);
                        } catch (e) {}
                        $(options.reply).text('HTTP ' + (xhr.status || 0) + '\n' + body);
                    },
                    complete: function () {
                        $(options.button).prop('disabled', false);
                    }
                });
            }

            $('a[data-bs-toggle="tab"][href="#clientapi"]').on('shown.bs.tab', function () {
                loadClientApiKeys();
            });

            $('#clientApiKeysModal').on('shown.bs.modal', function () {
                loadClientApiKeys(clientApiKeyValue());
                setTimeout(function () {
                    $('#clientApiNewName').trigger('focus');
                }, 100);
            });

            $('#clientApiGenerateBtn').on('click', function () {
                var name = ($('#clientApiNewName').val() || '').trim();
                if (!name) {
                    showToast('bg-warning', 'API', 'Enter a key name first.');
                    return;
                }
                $('#clientApiGenerateBtn').prop('disabled', true);
                $.ajax({
                    url: baseUrl + '/client-api/keys',
                    type: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    data: { name: name },
                    success: function (res) {
                        if (res && res.success && res.key) {
                            $('#clientApiNewName').val('');
                            showToast('bg-success', 'API', res.message || 'API key generated.');
                            loadClientApiKeys(res.key.api_key);
                        } else {
                            showToast('bg-danger', 'API', (res && res.message) || 'Could not generate the API key.');
                        }
                    },
                    error: function (xhr) {
                        var msg = 'Could not generate the API key.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        showToast('bg-danger', 'API', msg);
                    },
                    complete: function () {
                        $('#clientApiGenerateBtn').prop('disabled', false);
                    }
                });
            });

            $(document).on('click', '.client-api-copy-key-btn', function () {
                copyText($(this).attr('data-key') || '', 'API key');
            });

            $(document).on('click', '.client-api-toggle-btn', function () {
                var id = $(this).data('id');
                $.ajax({
                    url: baseUrl + '/client-api/keys/' + id + '/toggle',
                    type: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (res) {
                        showToast(res && res.success ? 'bg-success' : 'bg-danger', 'API', (res && res.message) || 'Updated');
                        loadClientApiKeys(clientApiKeyValue());
                    },
                    error: function (xhr) {
                        var msg = 'Could not update the API key.';
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        showToast('bg-danger', 'API', msg);
                    }
                });
            });

            $(document).on('click', '.client-api-delete-btn', function () {
                var id = $(this).data('id');
                if (!window.confirm('Delete this API key? Clients using it will lose access.')) {
                    return;
                }
                $.ajax({
                    url: baseUrl + '/client-api/keys/' + id + '/delete',
                    type: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + encrypt,
                        'Accept': 'application/json'
                    },
                    success: function (res) {
                        showToast(res && res.success ? 'bg-success' : 'bg-danger', 'API', (res && res.message) || 'Deleted');
                        loadClientApiKeys();
                    },
                    error: function (xhr) {
                        var msg = 'Could not delete the API key.';
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        showToast('bg-danger', 'API', msg);
                    }
                });
            });

            $('#clientApiActiveKey').on('change', function () {
                renderClientApiExamples();
            });

            $(document).on('click', '.client-api-copy-url-btn', function () {
                var target = $(this).data('target');
                copyText(($(target).val() || '').trim(), 'URL');
            });

            $('#clientApiTestBtn').on('click', function () {
                runClientApiTest({
                    button: '#clientApiTestBtn',
                    reply: '#clientApiReply',
                    url: ($('#clientApiSubscriberUrl').val() || '').trim(),
                    data: {
                        page: $('#clientApiPage').val() || 1,
                        per_page: $('#clientApiPerPage').val() || 10,
                        search: $('#clientApiSearch').val() || '',
                        status: $('#clientApiStatus').val() || 'all',
                        enable: $('#clientApiEnable').val() || 'all',
                        manager: $('#clientApiSubscriberManager').val() || '',
                        hierarchy: $('#clientApiSubscriberHierarchy').val() || 'all'
                    }
                });
            });

            $('#clientApiServiceTestBtn').on('click', function () {
                runClientApiTest({
                    button: '#clientApiServiceTestBtn',
                    reply: '#clientApiServiceReply',
                    url: ($('#clientApiServiceUrl').val() || '').trim(),
                    data: {
                        page: $('#clientApiServicePage').val() || 1,
                        per_page: $('#clientApiServicePerPage').val() || 10,
                        search: $('#clientApiServiceSearch').val() || '',
                        enable: $('#clientApiServiceEnable').val() || 'all',
                        manager: $('#clientApiServiceManager').val() || ''
                    }
                });
            });

            // Manager drop-downs of the Subscriber List and Service List tests: filled from the Manager List API with the selected key.
            var clientApiManagersKey = null;
            var clientApiRoleNames = { admin: 'Admin', franchise: 'Franchise', dealer: 'Dealer', subdealer: 'Sub Dealer', juniordealer: 'Junior Dealer' };
            function loadClientApiManagerSelects() {
                var key = clientApiKeyValue();
                if (!key || key === clientApiManagersKey) {
                    return;
                }
                clientApiManagersKey = key;
                $.ajax({
                    url: ($('#clientApiManagerUrl').val() || '').trim(),
                    type: 'GET',
                    headers: { 'X-Api-Key': key, 'Accept': 'application/json' },
                    data: { per_page: 200, enable: 'all' },
                    success: function (res) {
                        var groups = {};
                        (res.data || []).forEach(function (m) {
                            if (!clientApiRoleNames[m.role]) {
                                return;
                            }
                            (groups[m.role] = groups[m.role] || []).push(m);
                        });
                        $('.client-api-manager-select').each(function () {
                            var $select = $(this);
                            var current = $select.val() || '';
                            $select.empty().append($('<option>').val('').text($select.data('all-label') || 'All'));
                            Object.keys(clientApiRoleNames).forEach(function (role) {
                                if (!groups[role]) {
                                    return;
                                }
                                var $group = $('<optgroup>').attr('label', clientApiRoleNames[role]);
                                groups[role].forEach(function (m) {
                                    $group.append($('<option>').val(m.managername).text(m.managername + (m.enabled ? '' : ' (disabled)')));
                                });
                                $select.append($group);
                            });
                            $select.val(current);
                        });
                    },
                    error: function () {
                        clientApiManagersKey = null;
                    }
                });
            }
            $('#clientApiSubCollapse, #clientApiServiceCollapse').on('shown.bs.collapse', loadClientApiManagerSelects);
            $('#clientApiActiveKey').on('change', function () {
                if ($('#clientApiSubCollapse, #clientApiServiceCollapse').hasClass('show')) {
                    loadClientApiManagerSelects();
                }
            });

            $('#clientApiManagerTestBtn').on('click', function () {
                runClientApiTest({
                    button: '#clientApiManagerTestBtn',
                    reply: '#clientApiManagerReply',
                    url: ($('#clientApiManagerUrl').val() || '').trim(),
                    data: {
                        page: $('#clientApiManagerPage').val() || 1,
                        per_page: $('#clientApiManagerPerPage').val() || 10,
                        search: $('#clientApiManagerSearch').val() || '',
                        role: $('#clientApiManagerRole').val() || 'all',
                        enable: $('#clientApiManagerEnable').val() || 'all'
                    }
                });
            });

            $('#clientApiTopupTestBtn').on('click', function () {
                runClientApiTest({
                    button: '#clientApiTopupTestBtn',
                    reply: '#clientApiTopupReply',
                    url: ($('#clientApiTopupUrl').val() || '').trim(),
                    data: {
                        period: $('#clientApiTopupPeriod').val() || 'this_month',
                        from: $('#clientApiTopupFrom').val() || '',
                        to: $('#clientApiTopupTo').val() || '',
                        type: $('#clientApiTopupType').val() || 'all',
                        page: $('#clientApiTopupPage').val() || 1,
                        per_page: $('#clientApiTopupPerPage').val() || 10,
                        search: $('#clientApiTopupSearch').val() || ''
                    }
                });
            });

            $('#clientApiRechargeTestBtn').on('click', function () {
                runClientApiTest({
                    button: '#clientApiRechargeTestBtn',
                    reply: '#clientApiRechargeReply',
                    url: ($('#clientApiRechargeUrl').val() || '').trim(),
                    data: {
                        period: $('#clientApiRechargePeriod').val() || 'this_month',
                        from: $('#clientApiRechargeFrom').val() || '',
                        to: $('#clientApiRechargeTo').val() || '',
                        page: $('#clientApiRechargePage').val() || 1,
                        per_page: $('#clientApiRechargePerPage').val() || 10,
                        search: $('#clientApiRechargeSearch').val() || ''
                    }
                });
            });

            $('#clientApiCardChargeTestBtn').on('click', function () {
                var username = ($('#clientApiCardChargeUsername').val() || '').trim();
                var tranId = ($('#clientApiCardChargeTranId').val() || '').trim();
                if (!username || !tranId) {
                    showToast('bg-warning', 'API', 'Enter username and tranId first.');
                    return;
                }
                if (!window.confirm('This will really recharge ' + username + '. Continue?')) {
                    return;
                }
                runClientApiTest({
                    button: '#clientApiCardChargeTestBtn',
                    reply: '#clientApiCardChargeReply',
                    url: ($('#clientApiCardChargeUrl').val() || '').trim(),
                    type: 'POST',
                    data: {
                        username: username,
                        tranId: tranId,
                        skip_balance: $('#clientApiCardChargeSkip').val() || '0'
                    }
                });
            });

            $('#clientApiTopupPostTestBtn').on('click', function () {
                var manager = ($('#clientApiTopupPostManager').val() || '').trim();
                var amount = ($('#clientApiTopupPostAmount').val() || '').trim();
                var tranId = ($('#clientApiTopupPostTranId').val() || '').trim();
                if (!manager || !amount || !tranId) {
                    showToast('bg-warning', 'API', 'Enter managername, amount and tranId first.');
                    return;
                }
                if (!window.confirm('This will really send ' + amount + ' to ' + manager + '. Continue?')) {
                    return;
                }
                runClientApiTest({
                    button: '#clientApiTopupPostTestBtn',
                    reply: '#clientApiTopupPostReply',
                    url: ($('#clientApiTopupPostUrl').val() || '').trim(),
                    type: 'POST',
                    data: {
                        managername: manager,
                        amount: amount,
                        tranId: tranId,
                        payment_type: $('#clientApiTopupPostPayment').val() || 'Cash',
                        remarks: ($('#clientApiTopupPostRemarks').val() || '').trim()
                    }
                });
            });

            renderClientApiExamples();
        })();
    </script>
@endif
