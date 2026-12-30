    function formatUsageMB(mb) {
        if (!mb) return '0.00 GB';
        return (mb / 1024).toFixed(2) + ' GB';
    }

    function renderLimitStatus(status) {
        if (status == 0) return '<button class="btn btn-warning-light btn-sm">Limit Available</button>';
        if (status == 1) return '<button class="btn btn-danger-light btn-sm">Limit Full</button>';
        return '<button class="btn btn-secondary-light btn-sm">-</button>';
    }

    function renderPerDayAllow(allow) {
        if (!allow || allow == 0) return '<button class="btn btn-warning-light btn-sm">No Limit</button>';
        let gb = (allow / 1024).toFixed(2);
        return '<button class="btn btn-success-light btn-sm">' + gb + ' GB</button>';
    }

    function renderLimitApplied(apply, allow) {
        if (!allow || allow == 0) return '<button class="btn btn-warning-light btn-sm">Not Enabled</button>';
        if (apply == 1) return '<button class="btn btn-danger-light btn-sm">Limit Applied</button>';
        return '<button class="btn btn-success-light btn-sm">Not Applied</button>';
    }

    function formatUpdatedAt(dateStr) {
        if (!dateStr) return '-';
        let d = new Date(dateStr);
        let day = String(d.getDate()).padStart(2, '0');
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let year = d.getFullYear();
        let hours = d.getHours();
        let minutes = String(d.getMinutes()).padStart(2, '0');
        let ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        return day + '-' + month + '-' + year + ' ' + hours + ':' + minutes + ' ' + ampm;
    }

    let usagePeriodChart = null;
    let usageLimitGauge = null;

    function mbToGb(mb) {
        return parseFloat(((mb || 0) / 1024).toFixed(2));
    }

    function renderUsageCharts(response) {
        const categories = ['Today', 'Yesterday', 'This Week', 'This Month', 'Last Month'];
        const values = [
            mbToGb(response.today),
            mbToGb(response.yesterday),
            mbToGb(response.thisweak),
            mbToGb(response.thismonth),
            mbToGb(response.lastmonth)
        ];

        const chartEl = document.getElementById('usage_period_chart');
        if (!chartEl || typeof echarts === 'undefined') return;

        if (!usagePeriodChart) {
            usagePeriodChart = echarts.init(chartEl);
        }

        usagePeriodChart.setOption({
            tooltip: {
                trigger: 'axis',
                backgroundColor: 'rgba(255,255,255,0.96)',
                borderColor: '#e9edf4',
                textStyle: { color: '#536485' },
                formatter: function (params) {
                    return params[0].name + '<br/>' + params[0].marker + '<b>' + params[0].value + ' GB</b>';
                }
            },
            grid: { left: '2%', right: '3%', bottom: '2%', top: '12%', containLabel: true },
            xAxis: {
                type: 'category',
                data: categories,
                axisLabel: { color: '#8c9097', fontSize: 11, interval: 0 },
                axisLine: { lineStyle: { color: '#e9edf4' } },
                axisTick: { show: false }
            },
            yAxis: {
                type: 'value',
                name: 'GB',
                nameTextStyle: { color: '#8c9097', padding: [0, 0, 0, -10] },
                axisLabel: { color: '#8c9097' },
                splitLine: { lineStyle: { color: '#eef1f6', type: 'dashed' } }
            },
            series: [{
                type: 'bar',
                data: values,
                barWidth: '42%',
                itemStyle: {
                    borderRadius: [10, 10, 0, 0],
                    color: function (params) {
                        const colors = [
                            ['#845adf', '#b89cf7'],
                            ['#49b6f5', '#8fd0fa'],
                            ['#26bf94', '#6ed9b8'],
                            ['#f5b849', '#fad27a'],
                            ['#e6533c', '#f09588']
                        ];
                        const c = colors[params.dataIndex] || colors[0];
                        return new echarts.graphic.LinearGradient(0, 0, 0, 1, [
                            { offset: 0, color: c[0] },
                            { offset: 1, color: c[1] }
                        ]);
                    }
                },
                emphasis: {
                    itemStyle: { shadowBlur: 12, shadowColor: 'rgba(132, 90, 223, 0.35)' }
                },
                label: {
                    show: true,
                    position: 'top',
                    formatter: '{c} GB',
                    fontSize: 11,
                    fontWeight: 600,
                    color: '#536485'
                }
            }]
        });

        const allowGb = mbToGb(response.allow);
        const todayGb = mbToGb(response.today);

        if (!response.allow || response.allow == 0) {
            $('#usage_gauge_col').hide();
            if (usageLimitGauge) {
                usageLimitGauge.dispose();
                usageLimitGauge = null;
            }
        } else {
            $('#usage_gauge_col').show();
            const gaugeEl = document.getElementById('usage_limit_gauge');
            if (!usageLimitGauge) {
                usageLimitGauge = echarts.init(gaugeEl);
            }

            const percent = allowGb > 0 ? Math.min(100, Math.round((todayGb / allowGb) * 100)) : 0;
            const gaugeColor = percent >= 100 ? '#e6533c' : (percent >= 80 ? '#f5b849' : '#845adf');

            usageLimitGauge.setOption({
                series: [{
                    type: 'gauge',
                    startAngle: 210,
                    endAngle: -30,
                    min: 0,
                    max: 100,
                    radius: '88%',
                    progress: {
                        show: true,
                        width: 16,
                        roundCap: true,
                        itemStyle: { color: gaugeColor }
                    },
                    axisLine: {
                        roundCap: true,
                        lineStyle: { width: 16, color: [[1, '#eef1f6']] }
                    },
                    axisTick: { show: false },
                    splitLine: { show: false },
                    axisLabel: { show: false },
                    pointer: { show: false },
                    title: {
                        offsetCenter: [0, '78%'],
                        fontSize: 13,
                        color: '#8c9097'
                    },
                    detail: {
                        valueAnimation: true,
                        offsetCenter: [0, '8%'],
                        fontSize: 26,
                        fontWeight: 'bold',
                        color: gaugeColor,
                        formatter: percent + '%'
                    },
                    data: [{ value: percent, name: todayGb + ' / ' + allowGb + ' GB' }]
                }]
            });
        }

        setTimeout(function () {
            usagePeriodChart && usagePeriodChart.resize();
            usageLimitGauge && usageLimitGauge.resize();
        }, 150);
    }

    function loadUsageStats() {
        $.ajax({
            url: baseUrl + '/datausage-single/' + usage_u,
            type: 'GET',
            headers: {
                'Authorization': 'Bearer ' + encrypt,
                'Accept': 'application/json'
            },
            success: function (response) {
                $('#usage_status').html(renderLimitStatus(response.status));
                $('#usage_allow').html(renderPerDayAllow(response.allow));
                $('#usage_apply').html(renderLimitApplied(response.apply, response.allow));
                $('#usage_updated').text(formatUpdatedAt(response.updated_at));

                $('#usage_today').text(formatUsageMB(response.today));
                $('#usage_yesterday').text(formatUsageMB(response.yesterday));
                $('#usage_thisweak').text(formatUsageMB(response.thisweak));
                $('#usage_thismonth').text(formatUsageMB(response.thismonth));
                $('#usage_lastmonth').text(formatUsageMB(response.lastmonth));

                renderUsageCharts(response);
            },
            error: function () {
                $('#usage_limit_section span, #usage_limit_section h6').text('N/A');
                $('#usage_stats_section h5').text('N/A');
                if (usagePeriodChart) {
                    usagePeriodChart.clear();
                }
            }
        });
    }

    $('#data_usage_btn').on('shown.bs.tab', function () {
        loadUsageStats();
    });

    $(window).on('resize', function () {
        usagePeriodChart && usagePeriodChart.resize();
        usageLimitGauge && usageLimitGauge.resize();
    });
