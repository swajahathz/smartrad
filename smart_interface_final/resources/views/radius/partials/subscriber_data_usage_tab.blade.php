<div class="tab-pane text-muted" id="data_usage_stats"
    role="tabpanel" style="padding:0;">
    <div class="card-body" style="padding:10px;">
        <h6 class="mb-3 fw-semibold">Data Usage Statistics</h6>

        <div class="row gy-3 mb-4" id="usage_limit_section">
            <div class="col-md-3 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-1 fs-12">Limit Status</p>
                        <span id="usage_status">-</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-1 fs-12">Per Day Allow</p>
                        <span id="usage_allow">-</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-1 fs-12">Limit Applied</p>
                        <span id="usage_apply">-</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-1 fs-12">Last Update</p>
                        <h6 class="mb-0 fw-semibold fs-13" id="usage_updated">-</h6>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-3 mb-3">
            <div class="col-xl-8">
                <div class="card custom-card mb-0">
                    <div class="card-header border-0 pb-0">
                        <div class="card-title mb-0 fs-14 fw-semibold">Usage Overview</div>
                    </div>
                    <div class="card-body pt-2">
                        <div id="usage_period_chart" style="height:340px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4" id="usage_gauge_col">
                <div class="card custom-card mb-0 h-100">
                    <div class="card-header border-0 pb-0">
                        <div class="card-title mb-0 fs-14 fw-semibold">Today's Limit</div>
                    </div>
                    <div class="card-body pt-2">
                        <div id="usage_limit_gauge" style="height:340px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-3" id="usage_stats_section">
            <div class="col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-0 fs-12">Today</p>
                        <h5 class="mb-0 fw-semibold" id="usage_today">-</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-0 fs-12">Yesterday</p>
                        <h5 class="mb-0 fw-semibold" id="usage_yesterday">-</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-0 fs-12">This Week</p>
                        <h5 class="mb-0 fw-semibold" id="usage_thisweak">-</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-0 fs-12">This Month</p>
                        <h5 class="mb-0 fw-semibold" id="usage_thismonth">-</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card custom-card overflow-hidden mb-0">
                    <div class="card-body p-2 text-center">
                        <p class="text-muted mb-0 fs-12">Last Month</p>
                        <h5 class="mb-0 fw-semibold" id="usage_lastmonth">-</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
