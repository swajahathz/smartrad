(function ($) {
    'use strict';

    var map = null;
    var marker = null;
    var mapInitialized = false;
    var pinDropActive = false;

    var DEFAULT_LAT = 30.3753;
    var DEFAULT_LNG = 69.3451;
    var DEFAULT_ZOOM = 6;
    var PIN_ZOOM = 16;

    function getConfig() {
        var $cfg = $('#geo_location_config');
        return {
            subscriberId: $cfg.data('subscriber-id') || $('#subscriber_id').val(),
            onlineStatus: String($cfg.data('online-status') || (typeof onlineCheck !== 'undefined' ? onlineCheck : '0')),
            baseUrl: $cfg.data('base-url') || (typeof baseUrl !== 'undefined' ? baseUrl : ''),
            token: $('#token').val() || (typeof encrypt !== 'undefined' ? encrypt : '')
        };
    }

    function getMarkerColor(onlineStatus) {
        return String(onlineStatus) === '1' ? '#28a745' : '#dc3545';
    }

    function createMarkerIcon(color) {
        return L.divIcon({
            className: 'subscriber-geo-marker-wrap',
            html: '<div class="subscriber-geo-pin" style="background:' + color + ';"></div>',
            iconSize: [28, 28],
            iconAnchor: [14, 28]
        });
    }

    function parseCoords() {
        var lat = parseFloat($('#geo_latitude').val());
        var lng = parseFloat($('#geo_longitude').val());
        if (isNaN(lat) || isNaN(lng)) {
            return null;
        }
        return { lat: lat, lng: lng };
    }

    function setCoords(lat, lng, moveMap) {
        $('#geo_latitude').val(Number(lat).toFixed(6));
        $('#geo_longitude').val(Number(lng).toFixed(6));
        updateMarker(lat, lng, getConfig().onlineStatus);

        if (map && moveMap !== false) {
            map.setView([lat, lng], map.getZoom() < PIN_ZOOM ? PIN_ZOOM : map.getZoom());
        }
    }

    function updateMarker(lat, lng, onlineStatus) {
        if (!map) {
            return;
        }

        var color = getMarkerColor(onlineStatus);
        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([lat, lng], {
            icon: createMarkerIcon(color),
            draggable: true,
            autoPan: true
        }).addTo(map);

        marker.on('dragend', function (e) {
            var pos = e.target.getLatLng();
            setCoords(pos.lat, pos.lng, false);
        });
    }

    function setPinDropMode(active) {
        pinDropActive = !!active;
        var $wrap = $('#subscriber_geo_map_wrap');
        var $btn = $('#geo_drop_pin_btn');

        if (pinDropActive) {
            $wrap.addClass('geo-pin-drop-active');
            $btn.addClass('active').html('<i class="ri-map-pin-line me-1"></i> Pin Drop ON');
            $('#geo_drop_hint').text('Pin drop mode is ON. Click on the map to place the pin accurately. Drag the pin to fine-tune.');
        } else {
            $wrap.removeClass('geo-pin-drop-active');
            $btn.removeClass('active').html('<i class="ri-map-pin-line me-1"></i> Drop Pin');
            $('#geo_drop_hint').text('Click Drop Pin, then click on the map for accurate location. You can also drag the pin.');
        }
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
        }, 450);
    }

    function initMap() {
        if (mapInitialized || typeof L === 'undefined') {
            return !!map;
        }

        var mapEl = document.getElementById('subscriber_geo_map');
        if (!mapEl) {
            return false;
        }

        var cfg = getConfig();
        var coords = parseCoords();
        var hasCoords = coords !== null;
        var centerLat = hasCoords ? coords.lat : DEFAULT_LAT;
        var centerLng = hasCoords ? coords.lng : DEFAULT_LNG;
        var zoom = hasCoords ? PIN_ZOOM : DEFAULT_ZOOM;

        map = L.map(mapEl).setView([centerLat, centerLng], zoom);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        if (hasCoords) {
            updateMarker(coords.lat, coords.lng, cfg.onlineStatus);
        }

        map.on('click', function (e) {
            if (!pinDropActive) {
                return;
            }

            setCoords(e.latlng.lat, e.latlng.lng, false);
        });

        mapInitialized = true;
        refreshMapSize();

        return true;
    }

    function bindInputEvents() {
        $('#geo_latitude, #geo_longitude').on('change input', function () {
            var coords = parseCoords();
            if (!map || !coords) {
                return;
            }

            updateMarker(coords.lat, coords.lng, getConfig().onlineStatus);
            map.setView([coords.lat, coords.lng], PIN_ZOOM);
        });
    }

    function useMyLocation() {
        if (!navigator.geolocation) {
            if (typeof showToast === 'function') {
                showToast('bg-danger', 'Location Error', 'Geolocation is not supported in this browser.');
            }
            return;
        }

        var $btn = $('#geo_my_location_btn');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Locating...');

        navigator.geolocation.getCurrentPosition(function (position) {
            if (!initMap()) {
                if (typeof showToast === 'function') {
                    showToast('bg-danger', 'Map Error', 'Map is not ready.');
                }
                return;
            }

            setPinDropMode(true);
            setCoords(position.coords.latitude, position.coords.longitude, true);

            if (typeof showToast === 'function') {
                showToast('bg-success', 'Location Found', 'Current location pin dropped on map.');
            }
        }, function () {
            if (typeof showToast === 'function') {
                showToast('bg-danger', 'Location Error', 'Could not get your current location.');
            }
        }, {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        });

        $btn.prop('disabled', false).html('<i class="ri-crosshair-line me-1"></i> My Location');
    }

    function saveLocation() {
        var cfg = getConfig();
        var lat = $('#geo_latitude').val();
        var lng = $('#geo_longitude').val();

        if (!lat || !lng) {
            if (typeof showToast === 'function') {
                showToast('bg-danger', 'Location Required', 'Please drop a pin on the map first.');
            }
            setPinDropMode(true);
            return;
        }

        var $btn = $('#geo_location_save');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: String(cfg.baseUrl || '').replace(/\/$/, '') + '/subscriberlocationupdate/' + cfg.subscriberId,
            type: 'POST',
            data: JSON.stringify({
                latitude: lat,
                longitude: lng
            }),
            contentType: 'application/json',
            headers: {
                'Authorization': 'Bearer ' + cfg.token,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (response.status === 1) {
                    if (typeof showToast === 'function') {
                        showToast('bg-success', 'Location Saved', response.message || 'Location saved successfully.');
                    }

                    var savedCoords = parseCoords();
                    if (map && savedCoords) {
                        updateMarker(savedCoords.lat, savedCoords.lng, cfg.onlineStatus);
                        map.setView([savedCoords.lat, savedCoords.lng], PIN_ZOOM);
                    }
                } else if (typeof showToast === 'function') {
                    showToast('bg-danger', 'Save Failed', response.message || 'Could not save location.');
                }
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not save location.';
                if (typeof showToast === 'function') {
                    showToast('bg-danger', 'Save Failed', msg);
                }
            },
            complete: function () {
                $btn.prop('disabled', false).text('Save Location');
            }
        });
    }

    function bindControls() {
        $('#geo_drop_pin_btn').on('click', function () {
            if (!initMap()) {
                if (typeof showToast === 'function') {
                    showToast('bg-danger', 'Map Error', 'Map is not ready.');
                }
                return;
            }

            setPinDropMode(!pinDropActive);
        });

        $('#geo_my_location_btn').on('click', useMyLocation);
        $('#geo_location_save').on('click', saveLocation);
    }

    $(document).ready(function () {
        if (!$('#subscriber_geo_map').length) {
            return;
        }

        bindInputEvents();
        bindControls();

        $('a[data-bs-toggle="tab"][href="#geo_location"]').on('shown.bs.tab', function () {
            initMap();
            refreshMapSize();
        });
    });
})(jQuery);
