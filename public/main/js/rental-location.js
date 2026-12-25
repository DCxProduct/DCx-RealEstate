(function () {
    'use strict';
    const element = document.getElementById('map');
    const configElement = document.getElementById('rental-location-config');
    if (!element || !configElement) return;
    const config = JSON.parse(configElement.textContent);
    const engine = window.DCxRentalLocationEngine;
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const address = document.getElementById('address');
    const form = element.closest('form');
    const status = document.createElement('div');
    status.className = 'rental-location-status';
    status.id = 'rental-location-status';
    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');
    element.before(status);
    element.classList.add('rental-location-map');
    element.style.display = 'block';
    element.setAttribute('aria-label', config.labels.pin);

    const readPoint = () => engine.valid(latitude.value, longitude.value) ? [Number(latitude.value), Number(longitude.value)] : null;
    let selected = readPoint(), areaPoint = null;
    let mode = 'loading', map, marker, geocoder, boundaryPromise, fallbackPromise, pinIcon;
    let googleTimer, lookupTimer, lookupTimeout, pendingAddress = '', sequence = 0, manuallySelected = false;
    let areaRequest = 0, areaController, loadedArea = null;
    const areaKey = () => ['province', 'district', 'commune', 'village'].map(id => document.getElementById(id)?.value || '').join('|');
    let lastArea = areaKey();

    function inform(key, state = 'ready') {
        status.textContent = config.labels[key].replace(':coordinates', selected ? selected.map(value => value.toFixed(6)).join(', ') : '');
        status.dataset.state = state;
    }
    function boundaries() {
        if (!boundaryPromise) {
            boundaryPromise = fetch(config.boundaries, {cache: 'force-cache'}).then(response => {
                if (!response.ok) throw new Error('Boundary unavailable');
                return response.json();
            }).then(data => {
                if (!Array.isArray(data.features) || data.features.length !== 25) throw new Error('Invalid boundary');
                return data;
            }).catch(error => { boundaryPromise = null; throw error; });
        }
        return boundaryPromise;
    }
    function keepAddress() {
        if (address.value.trim()) return;
        const parts = ['home', 'street'].map(id => document.getElementById(id)?.value.trim()).filter(Boolean);
        ['village', 'commune', 'district', 'province'].forEach(id => {
            const select = document.getElementById(id);
            if (select?.value.trim() && /^\d+$/.test(select.value.trim())) parts.push(select.options[select.selectedIndex].text.trim());
        });
        address.value = parts.join(', ');
    }
    function paintPin() {
        const point = selected || areaPoint;
        if (!point || !map) return;
        if (mode === 'fallback') {
            if (!marker) {
                marker = L.marker(point, {icon: pinIcon, draggable: true, title: config.labels.pin, alt: config.labels.pin}).addTo(map);
                marker.on('dragend', () => { const point = marker.getLatLng(); selectPoint(point.lat, point.lng); });
            } else marker.setLatLng(point);
            marker.setOpacity?.(selected ? 1 : 0.8);
        } else if (mode === 'google') {
            if (!marker) {
                marker = new google.maps.Marker({position: {lat: selected[0], lng: selected[1]}, map, draggable: true, title: config.labels.pin});
                marker.addListener('dragend', () => { const point = marker.getPosition(); selectPoint(point.lat(), point.lng()); });
            } else marker.setPosition({lat: selected[0], lng: selected[1]});
        }
    }
    function removePin() {
        if (!marker) return;
        if (mode === 'fallback') map.removeLayer(marker);
        else marker.setMap(null);
        marker = null;
    }
    async function showArea() {
        if (mode !== 'fallback' || selected) return;
        const key = areaKey();
        if (key === loadedArea) return;
        const province = document.getElementById('province')?.value.trim();
        if (!province) return;
        const request = ++areaRequest;
        loadedArea = key;
        areaController?.abort();
        areaController = new AbortController();
        status.textContent = config.labels.locating;
        status.dataset.state = 'ready';
        try {
            const data = await boundaries();
            let location = null;
            if (config.areaUrl) {
                const url = new URL(config.areaUrl, window.location.href);
                ['province', 'district', 'commune', 'village'].forEach(id => {
                    const value = document.getElementById(id)?.value.trim();
                    if (value) url.searchParams.set(id, value);
                });
                const response = await fetch(url, {cache: 'no-store', signal: areaController.signal, headers: {Accept: 'application/json'}});
                if (!response.ok) throw new Error('Area lookup unavailable');
                location = (await response.json()).location;
            }
            if (request !== areaRequest || key !== areaKey() || mode !== 'fallback' || selected) return;
            if (location && engine.contains(data, location.latitude, location.longitude)) {
                areaPoint = [Number(location.latitude), Number(location.longitude)];
                map.stop();
                if (location.type !== 'province') map.setView(areaPoint, location.zoom, {animate: false});
                else {
                    const bounds = engine.provinceBounds(data, province);
                    if (bounds) map.fitBounds(bounds, {padding: [22, 22], maxZoom: 12, animate: false});
                }
                paintPin();
                const label = location.precision === 'selected_area' ? 'area_reference' : 'parent_reference';
                status.textContent = config.labels[label].replace(':area', location.label);
                status.dataset.state = 'reference';
                return;
            }
            const bounds = engine.provinceBounds(data, province);
            if (bounds) map.fitBounds(bounds, {padding: [22, 22], maxZoom: 12});
            inform('fallback');
        } catch (error) {
            if (request !== areaRequest || error.name === 'AbortError' || selected) return;
            loadedArea = null;
            inform('fallback');
        }
    }
    async function useFallback() {
        clearTimeout(googleTimer); clearTimeout(lookupTimer); clearTimeout(lookupTimeout);
        ++sequence;
        if (mode === 'fallback') return fallbackPromise;
        mode = 'fallback';
        fallbackPromise = (async () => {
            selected = readPoint();
            if (marker?.setMap) marker.setMap(null);
            marker = null;
            element.replaceChildren();
            if (!window.L) { inform('unavailable', 'error'); return; }
            // An explicit icon avoids Leaflet's path heuristic with the bundled data-URI CSS.
            pinIcon = L.icon({iconUrl: config.pinIcon || config.images + '/marker-icon.png', iconSize: [32, 44], iconAnchor: [16, 43], popupAnchor: [0, -40], className: 'rental-location-marker'});
            map = L.map(element, {minZoom: 6, maxZoom: 19}).setView(selected || [12.4, 104.8], selected ? 16 : 7);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> · <a href="https://www.geoboundaries.org/">geoBoundaries</a>',
            }).addTo(map);
            map.on('click', event => selectPoint(event.latlng.lat, event.latlng.lng));
            paintPin(); keepAddress();
            inform(selected ? 'selected' : 'fallback', selected ? 'selected' : 'ready');
            await showArea();
        })();
        return fallbackPromise;
    }
    async function selectPoint(lat, lng) {
        const id = ++sequence;
        ++areaRequest; areaController?.abort();
        clearTimeout(lookupTimer); clearTimeout(lookupTimeout);
        try {
            if (!engine.contains(await boundaries(), lat, lng)) {
                if (id !== sequence) return;
                if (selected || areaPoint) paintPin(); else removePin();
                inform('invalid', 'error');
                return false;
            }
            if (id !== sequence) return false;
            selected = [Number(lat), Number(lng)];
            manuallySelected = true;
            latitude.value = selected[0]; longitude.value = selected[1];
            keepAddress(); paintPin(); inform('selected', 'selected');
            if (mode === 'google') reverseGeocodeToAddress(lat, lng);
            return true;
        } catch (_) { inform('boundary_unavailable', 'error'); return false; }
    }
    function googleCountry(result) {
        return result?.address_components?.some(component => component.types.includes('country') && component.short_name === 'KH');
    }
    function reverseGeocodeToAddress(lat, lng) {
        if (mode !== 'google') return;
        const id = sequence;
        geocoder.geocode({location: {lat: Number(lat), lng: Number(lng)}}, (results, code) => {
            if (id !== sequence || mode !== 'google') return;
            if (code === 'REQUEST_DENIED' || code === 'OVER_QUERY_LIMIT') { useFallback(); return; }
            if (code === 'OK' && googleCountry(results?.[0])) address.value = results[0].formatted_address;
        });
    }
    function geocodeIfCambodia(value) {
        pendingAddress = String(value || '').trim();
        clearTimeout(lookupTimer);
        if (manuallySelected) { keepAddress(); return; }
        if (mode === 'fallback') { keepAddress(); showArea(); return; }
        if (mode !== 'google' || !pendingAddress) return;
        lookupTimer = setTimeout(() => {
            const id = ++sequence;
            clearTimeout(lookupTimeout);
            lookupTimeout = setTimeout(() => { if (id === sequence) useFallback(); }, 8000);
            geocoder.geocode({address: pendingAddress, componentRestrictions: {country: 'KH'}}, (results, code) => {
                if (id !== sequence || mode !== 'google') return;
                clearTimeout(lookupTimeout);
                if (code === 'OK' && results?.length) {
                    if (!googleCountry(results[0])) { inform('invalid', 'error'); return; }
                    const point = results[0].geometry.location;
                    selected = [point.lat(), point.lng()];
                    latitude.value = selected[0]; longitude.value = selected[1];
                    map.setCenter({lat: selected[0], lng: selected[1]}); map.setZoom(18);
                    paintPin(); address.value = results[0].formatted_address; inform('selected', 'selected');
                } else if (code === 'ZERO_RESULTS') {
                    keepAddress(); inform('no_result');
                } else useFallback();
            });
        }, 250);
    }
    function initMap() {
        if (mode === 'fallback') return;
        clearTimeout(googleTimer);
        try {
            mode = 'google';
            geocoder = new google.maps.Geocoder();
            map = new google.maps.Map(element, {zoom: selected ? 16 : 7, center: {lat: selected?.[0] || 12.4, lng: selected?.[1] || 104.8}});
            map.addListener('click', event => selectPoint(event.latLng.lat(), event.latLng.lng()));
            paintPin(); inform(selected ? 'selected' : 'ready', selected ? 'selected' : 'ready');
            if (pendingAddress) geocodeIfCambodia(pendingAddress);
        } catch (_) { useFallback(); }
    }

    // Preserve the names used by the existing address and village handlers.
    window.initMap = initMap;
    window.geocodeIfCambodia = geocodeIfCambodia;
    window.reverseGeocodeToAddress = reverseGeocodeToAddress;
    window.setRentalLocation = selectPoint;
    window.gm_authFailure = useFallback;

    const regionChanged = () => queueMicrotask(() => {
        const current = areaKey();
        if (current === lastArea) return;
        lastArea = current;
        ++sequence; ++areaRequest; areaController?.abort(); loadedArea = null;
        selected = null; areaPoint = null; manuallySelected = false;
        latitude.value = ''; longitude.value = ''; removePin();
        keepAddress();
        if (mode === 'fallback') { inform('fallback'); showArea(); }
    });
    if (window.jQuery) jQuery('#province, #district, #commune, #village').on('change.rentalLocation', regionChanged);
    else ['province', 'district', 'commune', 'village'].forEach(id => document.getElementById(id)?.addEventListener('change', regionChanged));

    function requirePoint(event) {
        if (readPoint()) return;
        event.preventDefault(); event.stopImmediatePropagation();
        inform('required', 'error'); element.scrollIntoView({behavior: 'smooth', block: 'center'});
    }
    form?.addEventListener('click', event => {
        const next = event.target.closest('.next-step');
        if (next && next.closest('.form-step')?.contains(element)) requirePoint(event);
    }, true);
    form?.addEventListener('submit', requirePoint, true);
    if (window.ResizeObserver) new ResizeObserver(() => { if (mode === 'fallback' && map) map.invalidateSize(); }).observe(element);
    inform('loading');
    if (!/^AIza[\w-]{35}$/.test(config.key)) useFallback();
    else if (window.google?.maps?.Geocoder) initMap();
    else {
        const script = document.createElement('script');
        script.src = 'https://maps.googleapis.com/maps/api/js?' + new URLSearchParams({key: config.key, callback: 'initMap', loading: 'async'});
        script.async = true; script.onerror = useFallback;
        googleTimer = setTimeout(useFallback, 10000);
        document.head.append(script);
    }
}());
