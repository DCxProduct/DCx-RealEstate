(function () {
    'use strict';
    const configElement = document.getElementById('rental-detail-map-config');
    if (!configElement) return;
    const config = JSON.parse(configElement.textContent);
    const initialized = new WeakSet();

    // Retain the existing initializer name used by rental detail pages.
    function gMapHome() {
        document.querySelectorAll('[data-rental-detail-map]').forEach(element => {
            if (initialized.has(element)) return;
            const message = element.nextElementSibling;
            function unavailable(label) {
                message.textContent = config.labels[label];
                message.hidden = false;
            }
            const rawLat = element.dataset.mapLat?.trim();
            const rawLng = element.dataset.mapLng?.trim();
            const lat = Number(rawLat), lng = Number(rawLng);
            if (!rawLat || !rawLng || !Number.isFinite(lat) || !Number.isFinite(lng) ||
                Math.abs(lat) > 90 || Math.abs(lng) > 180 || (lat === 0 && lng === 0)) {
                unavailable('missing');
                return;
            }
            if (!window.L) { unavailable('unavailable'); return; }
            try {
                const zoom = Math.min(19, Math.max(6, Number(element.dataset.mapZoom) || 17));
                const map = L.map(element, {scrollWheelZoom: false, maxZoom: 19}).setView([lat, lng], zoom);
                initialized.add(element);
                message.hidden = true;
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                }).addTo(map);
                const icon = L.icon({iconUrl: config.pinIcon, iconSize: [32, 44], iconAnchor: [16, 43], popupAnchor: [0, -40]});
                const marker = L.marker([lat, lng], {icon, draggable: false, title: element.dataset.mapTitle || config.labels.location, alt: config.labels.location}).addTo(map);
                const popup = document.createElement('div');
                const title = document.createElement('p');
                title.className = 'rental-detail-map-title';
                title.textContent = element.dataset.mapTitle || config.labels.location;
                popup.append(title);
                if (element.dataset.mapAddress) {
                    const address = document.createElement('p');
                    address.className = 'rental-detail-map-address';
                    address.textContent = element.dataset.mapAddress;
                    popup.append(address);
                }
                marker.bindPopup(popup);
                if (window.ResizeObserver) new ResizeObserver(() => map.invalidateSize()).observe(element);
            } catch (_) { unavailable('unavailable'); }
        });
    }
    window.gMapHome = gMapHome;
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', gMapHome, {once: true});
    else gMapHome();
}());
