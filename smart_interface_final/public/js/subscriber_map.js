(function () {
    'use strict';

    var map = null;
    var markerGroup = null;
    var isLoading = false;

    var DEFAULT_LAT = 30.3753;
    var DEFAULT_LNG = 69.3451;
    var DEFAULT_ZOOM = 6;
    var PIN_ZOOM = 15;

    function getConfig() {
        return window.subscriberMapConfig || {};
    }

    function setText(id, value) {
        var el = document.getElementById(id);
        if (el) {
            el.textContent = value;
        }
    }

    function isValidCoord(lat, lng) {
        return !isNaN(lat) && !isNaN(lng) &&
            lat >= -90 && lat <= 90 &&
            lng >= -180 && lng <= 180;
    }

    function getMarkerColor(onlineStatus) {
        return String(onlineStatus) === '1' ? '#28a745' : '#dc3545';
    }

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getProfileUrl(username) {
        return '/subscriber_info/' + encodeURIComponent(username);
    }

    function buildTooltip(markerData) {
        var username = escapeHtml(markerData.username);
        var name = escapeHtml(((markerData.firstname || '') + ' ' + (markerData.lastname || '')).trim());
        var address = escapeHtml(markerData.address);
        var mobile = escapeHtml(markerData.mobile);
        var profileUrl = getProfileUrl(markerData.username);
        var html = '<div class="subscriber-map-tooltip-body" style="min-width:170px;">';

        html += '<div><strong>Username:</strong> <a href="' + profileUrl + '" class="subscriber-map-profile-link">' + (username || '-') + '</a></div>';
        html += '<div><strong>Name:</strong> ' + (name || '-') + '</div>';

        if (address) {
            html += '<div><strong>Address:</strong> ' + address + '</div>';
        }

        if (mobile) {
            html += '<div><strong>Mobile:</strong> ' + mobile + '</div>';
        }

        html += '<div class="mt-1"><a href="' + profileUrl + '" class="subscriber-map-profile-link">Open Profile</a></div>';
        html += '</div>';
        return html;
    }

    function buildPopup(markerData) {
        var name = ((markerData.firstname || '') + ' ' + (markerData.lastname || '')).trim();
        var statusLabel = String(markerData.onlinestatus) === '1' ? 'Online' : 'Offline';
        var statusClass = String(markerData.onlinestatus) === '1' ? 'text-success' : 'text-danger';
        var profileUrl = getProfileUrl(markerData.username);
        var html = '<div style="min-width:180px;">';

        html += '<strong>' + escapeHtml(name || markerData.username) + '</strong><br>';
        html += 'Username: ' + escapeHtml(markerData.username) + '<br>';

        if (markerData.address) {
            html += 'Address: ' + escapeHtml(markerData.address) + '<br>';
        }

        if (markerData.mobile) {
            html += 'Mobile: ' + escapeHtml(markerData.mobile) + '<br>';
        }

        html += '<span class="' + statusClass + '">' + statusLabel + '</span><br>';
        html += '<a href="' + profileUrl + '">View Profile</a>';
        html += '</div>';

        return html;
    }

    function setRefreshLoading(loading) {
        var btn = document.getElementById('map_refresh_btn');
        if (!btn) {
            return;
        }

        btn.disabled = loading;
        btn.innerHTML = loading
            ? '<span class="spinner-border spinner-border-sm me-1"></span> Refreshing...'
            : '<i class="ri-refresh-line me-1"></i> Refresh';
    }

    function refreshMapSize() {
        if (!map) {
            return;
        }

        setTimeout(function () {
            map.invalidateSize(true);
        }, 150);

        setTimeout(function () {
            map.invalidateSize(true);
        }, 500);
    }

    function initMap() {
        if (map) {
            return true;
        }

        if (typeof L === 'undefined') {
            return false;
        }

        var mapEl = document.getElementById('subscriber_map');
        if (!mapEl) {
            return false;
        }

        map = L.map(mapEl).setView([DEFAULT_LAT, DEFAULT_LNG], DEFAULT_ZOOM);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        markerGroup = L.featureGroup().addTo(map);
        refreshMapSize();

        return true;
    }

    function fitMapToMarkers(refreshOnly) {
        if (!map || !markerGroup) {
            return;
        }

        if (refreshOnly) {
            refreshMapSize();
            return;
        }

        var layers = markerGroup.getLayers();
        if (!layers.length) {
            map.setView([DEFAULT_LAT, DEFAULT_LNG], DEFAULT_ZOOM);
            refreshMapSize();
            return;
        }

        if (layers.length === 1) {
            map.setView(layers[0].getLatLng(), PIN_ZOOM);
            refreshMapSize();
            return;
        }

        try {
            map.fitBounds(markerGroup.getBounds().pad(0.15));
        } catch (e) {
            map.setView(layers[0].getLatLng(), PIN_ZOOM);
        }

        refreshMapSize();
    }

    function renderMarkers(markers, refreshOnly) {
        if (!initMap()) {
            if (typeof showToast === 'function') {
                showToast('bg-danger', 'Map Error', 'Leaflet map library failed to load.');
            }
            return;
        }

        markerGroup.clearLayers();

        (markers || []).forEach(function (item) {
            var lat = parseFloat(item.latitude);
            var lng = parseFloat(item.longitude);
            if (!isValidCoord(lat, lng)) {
                return;
            }

            var marker = L.circleMarker([lat, lng], {
                radius: 10,
                color: '#ffffff',
                weight: 2,
                fillColor: getMarkerColor(item.onlinestatus),
                fillOpacity: 0.95
            });

            marker.bindTooltip(buildTooltip(item), {
                sticky: true,
                direction: 'top',
                offset: [0, -8],
                className: 'subscriber-map-tooltip',
                interactive: true
            });

            marker.bindPopup(buildPopup(item));

            marker.on('click', function () {
                window.location.href = getProfileUrl(item.username);
            });

            markerGroup.addLayer(marker);
        });

        fitMapToMarkers(refreshOnly);
    }

    function loadMapData(refreshOnly) {
        if (isLoading) {
            return;
        }

        isLoading = true;
        setRefreshLoading(true);

        var cfg = getConfig();
        var apiUrl = String(cfg.baseUrl || '').replace(/\/$/, '') + '/subscriber-map-locations';

        fetch(apiUrl, {
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + cfg.token,
                'Accept': 'application/json'
            }
        })
            .then(function (response) {
                return response.json().then(function (data) {
                    return { ok: response.ok, data: data };
                });
            })
            .then(function (result) {
                var response = result.data;

                if (!result.ok || String(response.status) !== '1') {
                    if (typeof showToast === 'function') {
                        showToast('bg-danger', 'Map Error', response.message || 'Could not load map data.');
                    }
                    renderMarkers([], refreshOnly);
                    return;
                }

                setText('map_total_count', response.total || 0);
                setText('map_online_count', response.online_count || 0);
                setText('map_offline_count', response.offline_count || 0);
                renderMarkers(response.markers || [], refreshOnly);

                if (refreshOnly && typeof showToast === 'function') {
                    showToast('bg-success', 'Map Refreshed', 'Subscriber locations updated.');
                }
            })
            .catch(function () {
                if (typeof showToast === 'function') {
                    showToast('bg-danger', 'Map Error', 'Could not load map data.');
                }
                renderMarkers([], refreshOnly);
            })
            .finally(function () {
                isLoading = false;
                setRefreshLoading(false);
            });
    }

    function boot() {
        if (!document.getElementById('subscriber_map')) {
            return;
        }

        initMap();
        loadMapData(false);

        var refreshBtn = document.getElementById('map_refresh_btn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function () {
                loadMapData(true);
            });
        }
    }

    if (document.readyState === 'complete') {
        boot();
    } else {
        window.addEventListener('load', boot);
    }
})();
