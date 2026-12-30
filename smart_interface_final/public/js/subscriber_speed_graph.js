(function () {
    'use strict';

    var HISTORY_LEN = 30;
    var SPLINE_HISTORY_LEN = 10;
    var graphType = 'meter';
    var graphReady = false;
    var dlHistory = [];
    var ulHistory = [];
    var timeLabels = [];
    var myChart = null;
    var myChart2 = null;
    var seriesChart = null;
    var pollTimer = null;

    function historyLimit() {
        return graphType === 'spline' ? SPLINE_HISTORY_LEN : HISTORY_LEN;
    }

    function currentGraphType() {
        var t = (typeof window.realtimeGraphType !== 'undefined' && window.realtimeGraphType)
            ? String(window.realtimeGraphType)
            : 'meter';
        if (t !== 'meter' && t !== 'wave' && t !== 'bar' && t !== 'spline') {
            return 'meter';
        }
        return t;
    }

    function resolveGraphTypeFromApi() {
        return new Promise(function (resolve) {
            if (typeof window.realtimeGraphType !== 'undefined' && window.realtimeGraphType) {
                resolve(currentGraphType());
                return;
            }
            if (typeof baseUrl === 'undefined' || !baseUrl) {
                resolve('meter');
                return;
            }
            var headers = { Accept: 'application/json' };
            if (typeof encrypt !== 'undefined' && encrypt) {
                headers.Authorization = 'Bearer ' + encrypt;
            }
            $.ajax({
                url: String(baseUrl).replace(/\/+$/, '') + '/settingconfig',
                type: 'GET',
                headers: headers,
                dataType: 'json',
                success: function (data) {
                    var type = 'meter';
                    try {
                        if (data && data.setting && data.setting[0] && data.setting[0].realtime_graph_type) {
                            type = data.setting[0].realtime_graph_type;
                        }
                    } catch (e) { /* ignore */ }
                    window.realtimeGraphType = type;
                    resolve(currentGraphType());
                },
                error: function () {
                    resolve('meter');
                }
            });
        });
    }

    function seriesOption(kind) {
        var isSpline = kind === 'spline';
        var chartKind = kind === 'bar' ? 'bar' : 'line';
        var dlName = isSpline ? 'Tx/Down' : 'Download';
        var ulName = isSpline ? 'Rx/Up' : 'Upload';
        var gridLine = '#d9d9d9';
        var yAxisOpt = {
            type: 'value',
            axisLine: { show: true, lineStyle: { color: '#999' } },
            splitLine: { lineStyle: { color: 'rgba(142, 156, 173,0.15)' } }
        };
        if (isSpline) {
            yAxisOpt.min = 0;
            yAxisOpt.scale = false;
            yAxisOpt.splitNumber = 10;
            yAxisOpt.minInterval = 0.2;
            yAxisOpt.axisTick = { show: true, inside: false, length: 3, lineStyle: { color: '#999' } };
            yAxisOpt.splitLine = {
                show: true,
                lineStyle: { color: gridLine, width: 1, type: 'solid' }
            };
            yAxisOpt.axisLabel = {
                color: '#666',
                formatter: function (v) {
                    return Number(v).toFixed(1) + ' MB';
                }
            };
        } else {
            yAxisOpt.name = 'MB';
        }
        return {
            backgroundColor: isSpline ? '#ffffff' : 'transparent',
            tooltip: { trigger: 'axis' },
            legend: {
                data: [dlName, ulName],
                top: 4,
                left: 'center',
                icon: 'rect',
                itemWidth: 14,
                itemHeight: 10
            },
            grid: isSpline
                ? {
                    left: 8,
                    right: 16,
                    bottom: 8,
                    top: 36,
                    containLabel: true,
                    show: true,
                    backgroundColor: '#ffffff',
                    borderColor: '#bfbfbf',
                    borderWidth: 1
                }
                : {
                    left: '3%',
                    right: '4%',
                    bottom: '3%',
                    top: 40,
                    containLabel: true
                },
            xAxis: {
                type: 'category',
                // false = points sit exactly on vertical grid lines (boxes)
                boundaryGap: chartKind === 'bar',
                data: timeLabels.slice(),
                axisLabel: isSpline
                    ? { rotate: 45, fontSize: 10, margin: 10, color: '#666' }
                    : undefined,
                axisLine: { show: true, lineStyle: { color: '#999' } },
                axisTick: isSpline
                    ? { show: true, alignWithLabel: true, length: 3, lineStyle: { color: '#999' } }
                    : undefined,
                splitLine: isSpline
                    ? {
                        show: true,
                        interval: 0,
                        lineStyle: { color: gridLine, width: 1, type: 'solid' }
                    }
                    : { show: false }
            },
            yAxis: yAxisOpt,
            series: [
                {
                    name: dlName,
                    type: chartKind,
                    smooth: chartKind === 'line',
                    showSymbol: isSpline,
                    symbol: 'circle',
                    symbolSize: isSpline ? 6 : 4,
                    data: dlHistory.slice(),
                    itemStyle: { color: isSpline ? '#5B9BD5' : '#E6533C' },
                    lineStyle: isSpline ? { width: 2, color: '#5B9BD5' } : undefined,
                    areaStyle: chartKind === 'line'
                        ? {
                            opacity: isSpline ? 0.4 : 0.12,
                            color: isSpline ? 'rgba(91, 155, 213, 0.35)' : undefined
                        }
                        : undefined,
                    z: 3
                },
                {
                    name: ulName,
                    type: chartKind,
                    smooth: chartKind === 'line',
                    showSymbol: isSpline,
                    symbol: 'circle',
                    symbolSize: isSpline ? 6 : 4,
                    data: ulHistory.slice(),
                    itemStyle: { color: isSpline ? '#ED7B7B' : '#26BF94' },
                    lineStyle: isSpline ? { width: 2, color: '#ED7B7B' } : undefined,
                    areaStyle: chartKind === 'line'
                        ? {
                            opacity: isSpline ? 0.25 : 0.12,
                            color: isSpline ? 'rgba(237, 123, 123, 0.25)' : undefined
                        }
                        : undefined,
                    z: 3
                }
            ]
        };
    }

    function disposeCharts() {
        try {
            if (myChart) { myChart.dispose(); myChart = null; }
            if (myChart2) { myChart2.dispose(); myChart2 = null; }
            if (seriesChart) { seriesChart.dispose(); seriesChart = null; }
        } catch (e) { /* ignore */ }
    }

    function applyLayoutForType(type) {
        var meterWrap = document.getElementById('realtime-meter-wrap');
        var seriesWrap = document.getElementById('realtime-series-wrap');
        var statsRow = document.getElementById('realtime-stats-row');

        if (type === 'meter') {
            if (meterWrap) meterWrap.style.display = '';
            if (seriesWrap) seriesWrap.style.display = 'none';
            if (statsRow) statsRow.style.top = '-340px';
        } else {
            if (meterWrap) meterWrap.style.display = 'none';
            if (seriesWrap) seriesWrap.style.display = 'block';
            if (statsRow) statsRow.style.top = '0';
        }
    }

    function initChartsForType(type) {
        graphType = type;
        dlHistory = [];
        ulHistory = [];
        timeLabels = [];
        disposeCharts();
        applyLayoutForType(type);

        if (type === 'meter') {
            var dom = document.getElementById('echart-gauge-basic');
            myChart = dom ? echarts.init(dom, null, { renderer: 'canvas', useDirtyRect: false }) : null;
            if (myChart) {
                myChart.setOption({
                    tooltip: { formatter: '{a} <br/>{b} : {c}%' },
                    series: [{
                        name: 'Pressure',
                        type: 'gauge',
                        progress: { show: true },
                        detail: { valueAnimation: true, formatter: '{value}' },
                        data: [{ value: 0, name: 'Download' }]
                    }],
                    color: ['#845adf']
                });
            }

            var dom2 = document.getElementById('echart-gauge-basic2');
            myChart2 = dom2 ? echarts.init(dom2, null, { renderer: 'canvas', useDirtyRect: false }) : null;
            if (myChart2) {
                myChart2.setOption({
                    series: [{
                        type: 'gauge',
                        progress: { show: true },
                        detail: { valueAnimation: true, formatter: '{value}' },
                        data: [{ value: 0 }]
                    }],
                    color: ['#845adf']
                });
            }
        } else {
            ensureFullscreenModal();
            ensureSeriesHost();
            var seriesDom = document.getElementById('echart-realtime-series');
            seriesChart = seriesDom
                ? echarts.init(seriesDom, null, { renderer: 'canvas', useDirtyRect: false })
                : null;
            if (seriesChart) {
                seriesChart.setOption(seriesOption(
                    type === 'bar' ? 'bar' : (type === 'spline' ? 'spline' : 'line')
                ));
            }
        }

        graphReady = true;
        resizeCharts();
    }

    function pushHistory(dl, ul) {
        var now = new Date();
        var label = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        dlHistory.push(Number(parseFloat(dl).toFixed(2)));
        ulHistory.push(Number(parseFloat(ul).toFixed(2)));
        timeLabels.push(label);
        if (dlHistory.length > historyLimit()) {
            dlHistory.shift();
            ulHistory.shift();
            timeLabels.shift();
        }
    }

    function resizeCharts() {
        try {
            if (myChart) myChart.resize();
            if (myChart2) myChart2.resize();
            if (seriesChart) seriesChart.resize();
        } catch (e) { /* ignore */ }
    }

    function ensureSeriesHost() {
        var wrap = document.getElementById('realtime-series-wrap');
        var chartEl = document.getElementById('echart-realtime-series');
        if (!wrap || !chartEl) return null;

        var host = document.getElementById('echart-realtime-series-host');
        if (!host) {
            host = document.createElement('div');
            host.id = 'echart-realtime-series-host';
            wrap.insertBefore(host, chartEl);
            host.appendChild(chartEl);
        }

        if (!document.getElementById('realtime-graph-fullscreen')) {
            var bar = document.createElement('div');
            bar.className = 'd-flex justify-content-end align-items-center mb-1';
            bar.innerHTML =
                '<button type="button" id="realtime-graph-fullscreen" class="btn btn-sm btn-light border" title="Fullscreen">' +
                '<i class="bx bx-fullscreen fs-16"></i></button>';
            wrap.insertBefore(bar, host);
        }

        return host;
    }

    var graphFullscreenOpen = false;

    function ensureFullscreenModal() {
        if (document.getElementById('realtimeGraphFullscreenModal')) return;
        var modal = document.createElement('div');
        modal.id = 'realtimeGraphFullscreenModal';
        modal.className = 'modal fade';
        modal.tabIndex = -1;
        modal.setAttribute('aria-hidden', 'true');
        modal.style.zIndex = '2000';
        modal.innerHTML =
            '<div class="modal-dialog modal-fullscreen">' +
            '  <div class="modal-content">' +
            '    <div class="modal-header py-2">' +
            '      <h5 class="modal-title">Realtime Graph</h5>' +
            '      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' +
            '    </div>' +
            '    <div class="modal-body p-3">' +
            '      <div id="echart-realtime-series-fs-host" style="width:100%;height:calc(100vh - 110px);"></div>' +
            '    </div>' +
            '  </div>' +
            '</div>';
        document.body.appendChild(modal);
    }

    function hideOffcanvasForFullscreen() {
        var offcanvasEl = document.getElementById('offcanvasRight');
        if (!offcanvasEl) return;
        if (window.bootstrap && bootstrap.Offcanvas) {
            var inst = bootstrap.Offcanvas.getInstance(offcanvasEl)
                || bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
            if (inst) inst.hide();
        } else {
            $(offcanvasEl).offcanvas('hide');
        }
        // Remove leftover offcanvas backdrop that causes overlap
        setTimeout(function () {
            document.querySelectorAll('.offcanvas-backdrop').forEach(function (el) {
                el.remove();
            });
            document.body.classList.remove('offcanvas-backdrop', 'overflow-hidden');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        }, 50);
    }

    function showOffcanvasAgain() {
        var offcanvasEl = document.getElementById('offcanvasRight');
        if (!offcanvasEl) return;
        if (window.bootstrap && bootstrap.Offcanvas) {
            bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl).show();
        } else {
            $(offcanvasEl).offcanvas('show');
        }
    }

    function showFullscreenModal() {
        var modalEl = document.getElementById('realtimeGraphFullscreenModal');
        if (!modalEl) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl, {
                backdrop: true,
                keyboard: true,
                focus: true
            }).show();
        } else {
            $(modalEl).modal('show');
        }
        setTimeout(function () {
            document.querySelectorAll('.modal-backdrop').forEach(function (el) {
                el.style.zIndex = '1990';
            });
            resizeCharts();
        }, 50);
        setTimeout(resizeCharts, 300);
    }

    function openGraphFullscreen() {
        ensureFullscreenModal();
        ensureSeriesHost();
        var chartEl = document.getElementById('echart-realtime-series');
        var fsHost = document.getElementById('echart-realtime-series-fs-host');
        if (!chartEl || !fsHost) return;

        graphFullscreenOpen = true;
        fsHost.appendChild(chartEl);
        chartEl.style.height = 'calc(100vh - 110px)';
        chartEl.style.width = '100%';

        // Close offcanvas first so it does not overlap the modal
        hideOffcanvasForFullscreen();
        setTimeout(showFullscreenModal, 200);
    }

    function closeGraphFullscreen() {
        var chartEl = document.getElementById('echart-realtime-series');
        var host = document.getElementById('echart-realtime-series-host');
        if (chartEl && host && chartEl.parentElement !== host) {
            host.appendChild(chartEl);
            chartEl.style.height = '260px';
            chartEl.style.width = '100%';
        }
        var wasFullscreen = graphFullscreenOpen;
        graphFullscreenOpen = false;
        if (wasFullscreen) {
            showOffcanvasAgain();
            setTimeout(resizeCharts, 50);
            setTimeout(resizeCharts, 300);
        }
    }

    function stopPoller() {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    function fetchData(nas, username) {
        $.ajax({
            url: '/graph/' + nas + '/' + username,
            type: 'GET',
            data: {
                nas: nas,
                id: username,
                host: typeof host !== 'undefined' ? host : undefined
            },
            dataType: 'json',
            success: function (response) {
                var downloadValue = (parseFloat(response.upload) / (1024 * 1024)).toFixed(2) || 0;
                var uploadValue = (parseFloat(response.download) / (1024 * 1024)).toFixed(2) || 0;

                var dlEl = document.getElementById('realtime_download');
                var ulEl = document.getElementById('realtime_upload');
                if (dlEl) dlEl.innerText = downloadValue + ' MB';
                if (ulEl) ulEl.innerText = uploadValue + ' MB';

                if (!graphReady) return;

                if (graphType === 'meter') {
                    if (myChart) {
                        myChart.setOption({
                            series: [{
                                min: 0,
                                max: 50,
                                data: [{ value: downloadValue, name: 'Download' }],
                                detail: { formatter: '{value} MB', fontSize: 16 }
                            }],
                            color: ['#E6533C']
                        });
                    }
                    if (myChart2) {
                        myChart2.setOption({
                            series: [{
                                min: 0,
                                max: 10,
                                data: [{ value: uploadValue }],
                                axisLabel: { color: '#000', fontSize: 9 },
                                detail: { formatter: '{value}', fontSize: 15 }
                            }],
                            color: ['#26BF94']
                        });
                    }
                    return;
                }

                pushHistory(downloadValue, uploadValue);
                if (seriesChart) {
                    seriesChart.setOption(seriesOption(
                        graphType === 'bar' ? 'bar' : (graphType === 'spline' ? 'spline' : 'line')
                    ));
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error: ', status, error);
            }
        });
    }

    function prepareAndStart() {
        resolveGraphTypeFromApi().then(function (type) {
            initChartsForType(type);
            fetchData(nas, username);
            stopPoller();
            pollTimer = setInterval(function () {
                fetchData(nas, username);
            }, 1000);
        });
    }

    $('#realtime').on('click', function () {
        prepareAndStart();
    });

    $(document).on('click', '#realtime-graph-fullscreen', function (e) {
        e.preventDefault();
        e.stopPropagation();
        openGraphFullscreen();
    });

    $(document).on('shown.bs.modal', '#realtimeGraphFullscreenModal', function () {
        setTimeout(resizeCharts, 50);
        setTimeout(resizeCharts, 300);
    });

    $(document).on('hidden.bs.modal', '#realtimeGraphFullscreenModal', function () {
        closeGraphFullscreen();
    });

    $(document).on('shown.bs.offcanvas', '#offcanvasRight', function () {
        setTimeout(resizeCharts, 50);
        setTimeout(resizeCharts, 300);
    });

    $(document).on('hidden.bs.offcanvas', '#offcanvasRight', function () {
        // Fullscreen flow closes offcanvas on purpose — keep polling / modal
        if (graphFullscreenOpen) {
            document.querySelectorAll('.offcanvas-backdrop').forEach(function (el) {
                el.remove();
            });
            return;
        }
        var modalEl = document.getElementById('realtimeGraphFullscreenModal');
        if (modalEl && window.bootstrap && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(modalEl);
            if (inst) inst.hide();
        }
        closeGraphFullscreen();
        stopPoller();
    });
})();
