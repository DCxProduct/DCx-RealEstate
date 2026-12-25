(function () {
    'use strict';

    window.DCxRentalMap = {
        attach(map, root, {onFocus = () => {}} = {}) {
            const labels = JSON.parse(document.getElementById('vm-rental-labels').textContent);
            const toggle = document.getElementById('vm-show-rentals');
            const refresh = document.getElementById('vm-refresh-rentals');
            const status = document.getElementById('vm-rentals-status');
            const layer = L.layerGroup().addTo(map);
            const escape = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
            const text = (key, count) => labels[key].replace(':count', Number(count).toLocaleString());
            let controller;
            let debounce;
            let requestId = 0;
            let popup;
            let popupIds = [];
            const searchForm = document.getElementById('vm-rental-search-form');
            const searchInput = document.getElementById('vm-rental-search');
            const searchStatus = document.getElementById('vm-rental-search-status');
            const searchResults = document.getElementById('vm-rental-search-results');
            let searchController, searchId = 0, searchRows = [], focusId = 0;

            function card(listing) {
                return `<article class="vm-rental-card"><span>${escape(labels[listing.kind])}${listing.category ? ' · ' + escape(listing.category) : ''}</span>
                    <h3>${escape(listing.title)}</h3><small>${escape(labels.asking_price)}</small><strong>${escape(listing.price_label)}</strong>
                    ${listing.address ? `<p>${escape(listing.address)}</p>` : ''}<p>${escape(labels.terms)}</p>
                    <a href="${escape(listing.url)}">${escape(labels.view)} ↗</a></article>`;
            }

            function render(listings) {
                layer.clearLayers();
                if (popup && map.hasLayer(popup)) {
                    const current = listings.filter(listing => popupIds.includes(listing.id));
                    if (current.length) popup.setContent(`<div class="vm-rental-cards">${current.map(card).join('')}</div>`);
                    else map.closePopup(popup);
                }
                const groups = new Map();
                const cells = new Map();
                const parents = listings.map((_, index) => index);
                const points = listings.map(listing => map.project([listing.latitude, listing.longitude], map.getZoom()));
                const find = index => {
                    while (parents[index] !== index) {
                        parents[index] = parents[parents[index]];
                        index = parents[index];
                    }
                    return index;
                };
                // Check adjacent cells too: pins near a grid edge can otherwise overlap.
                points.forEach((point, index) => {
                    const x = Math.floor(point.x / 48), y = Math.floor(point.y / 48);
                    for (let dx = -1; dx <= 1; dx++) {
                        for (let dy = -1; dy <= 1; dy++) {
                            (cells.get(`${x + dx}:${y + dy}`) || []).forEach(other => {
                                if (Math.hypot(point.x - points[other].x, point.y - points[other].y) < 48) parents[find(index)] = find(other);
                            });
                        }
                    }
                    const key = `${x}:${y}`;
                    if (!cells.has(key)) cells.set(key, []);
                    cells.get(key).push(index);
                });
                listings.forEach((listing, index) => {
                    const key = find(index);
                    if (!groups.has(key)) groups.set(key, []);
                    groups.get(key).push(listing);
                });
                groups.forEach(group => {
                    const latitude = group.reduce((sum, item) => sum + item.latitude, 0) / group.length;
                    const longitude = group.reduce((sum, item) => sum + item.longitude, 0) / group.length;
                    const kind = group.every(item => item.kind === group[0].kind) ? group[0].kind : 'mixed';
                    const title = group.length > 1 ? text('cluster', group.length) : `${group[0].title} · ${group[0].price_label}`;
                    const glyph = kind === 'other'
                        ? '<rect x="4" y="7" width="16" height="13" rx="2"/><path d="M8 7V4h8v3m-4 4v5m-3-2h6"/>'
                        : '<path d="m3 11 9-8 9 8M5 10v11h14V10m-10 11v-7h6v7"/>';
                    const marker = L.marker([latitude, longitude], {
                        title, alt: title,
                        icon: L.divIcon({className: `vm-rental-marker vm-rental-marker-${kind}`, iconSize: [34, 40], iconAnchor: [17, 40], popupAnchor: [0, -38],
                            html: `<span><svg viewBox="0 0 24 24" aria-hidden="true">${glyph}</svg></span>${group.length > 1 ? `<b>${group.length}</b>` : ''}`}),
                    });
                    marker.bindTooltip(escape(title), {direction: 'top', offset: [0, -36]});
                    marker.on('click', () => {
                        const bounds = L.latLngBounds(group.map(item => [item.latitude, item.longitude]));
                        if (group.length > 1 && map.getZoom() < 19 && !bounds.getSouthWest().equals(bounds.getNorthEast())) {
                            map.fitBounds(bounds, {padding: [65, 65], maxZoom: Math.min(19, map.getZoom() + 3)});
                            return;
                        }
                        popupIds = group.map(listing => listing.id);
                        popup = L.popup({maxWidth: 300, className: 'vm-rentals-popup'}).setLatLng([latitude, longitude])
                            .setContent(`<div class="vm-rental-cards">${group.map(card).join('')}</div>`).openOn(map);
                    });
                    layer.addLayer(marker);
                });
            }

            async function load() {
                clearTimeout(debounce);
                controller?.abort();
                const id = ++requestId;
                if (!toggle.checked) return;
                controller = new AbortController();
                const bounds = map.getBounds();
                const url = new URL(root.dataset.rentalsUrl, window.location.href);
                Object.entries({south: Math.max(-90, bounds.getSouth()), north: Math.min(90, bounds.getNorth()),
                    west: Math.min(180, Math.max(-180, bounds.getWest())), east: Math.max(-180, Math.min(180, bounds.getEast()))})
                    .forEach(([key, value]) => url.searchParams.set(key, value));
                status.textContent = labels.loading;
                refresh.setAttribute('aria-busy', 'true');
                try {
                    const response = await fetch(url, {cache: 'no-store', signal: controller.signal, headers: {Accept: 'application/json'}});
                    if (!response.ok) throw new Error('Rental feed unavailable');
                    const data = await response.json();
                    if (!Array.isArray(data.listings)) throw new Error('Invalid rental feed');
                    if (id !== requestId || !toggle.checked) return;
                    render(data.listings);
                    status.textContent = data.limited ? text('limited', data.listings.length) : data.listings.length ? text('count', data.listings.length) : labels.empty;
                    return data.listings;
                } catch (error) {
                    if (error.name !== 'AbortError' && id === requestId) {
                        layer.clearLayers();
                        if (popup) map.closePopup(popup);
                        status.textContent = labels.error;
                    }
                } finally {
                    if (id === requestId) refresh.removeAttribute('aria-busy');
                }
            }

            async function search(event) {
                event.preventDefault();
                searchController?.abort();
                const id = ++searchId;
                const query = searchInput.value.trim();
                searchRows = [];
                searchResults.replaceChildren();
                searchStatus.textContent = '';
                if (!query) return;
                searchController = new AbortController();
                searchForm.setAttribute('aria-busy', 'true');
                searchStatus.textContent = labels.search_loading;
                try {
                    const url = new URL(root.dataset.rentalSearchUrl, window.location.href);
                    url.searchParams.set('q', query);
                    const response = await fetch(url, {cache: 'no-store', signal: searchController.signal, headers: {Accept: 'application/json'}});
                    if (!response.ok) throw new Error('Rental search unavailable');
                    const data = await response.json();
                    if (id !== searchId) return;
                    if (!Array.isArray(data.listings)) throw new Error('Invalid rental search');
                    searchRows = data.listings;
                    searchStatus.textContent = searchRows.length ? text(data.limited ? 'search_limited' : 'search_count', searchRows.length) : labels.search_empty;
                    searchResults.innerHTML = searchRows.map((listing, index) => `<button type="button" data-rental-result="${index}"><strong>${escape(listing.title)}</strong><span>${escape(listing.price_label)}</span><small>${escape(listing.address || '')}</small></button>`).join('');
                } catch (error) {
                    if (id === searchId && error.name !== 'AbortError') searchStatus.textContent = labels.search_error;
                } finally {
                    if (id === searchId) searchForm.removeAttribute('aria-busy');
                }
            }

            searchForm.addEventListener('submit', search);
            function clearSearch() {
                ++searchId; ++focusId;
                searchController?.abort();
                searchRows = [];
                searchResults.replaceChildren();
                searchStatus.textContent = '';
                searchForm.removeAttribute('aria-busy');
            }
            searchInput.addEventListener('input', clearSearch);
            searchForm.addEventListener('reset', clearSearch);
            searchResults.addEventListener('click', async event => {
                const button = event.target.closest('[data-rental-result]');
                const listing = button && searchRows[Number(button.dataset.rentalResult)];
                if (!listing) return;
                const id = ++focusId;
                toggle.checked = true;
                map.setView([listing.latitude, listing.longitude], 17, {animate: false});
                const current = (await load())?.find(row => row.id === listing.id);
                if (id !== focusId) return;
                if (!current) { searchStatus.textContent = labels.search_changed; return; }
                popupIds = [current.id];
                popup = L.popup({maxWidth: 300, className: 'vm-rentals-popup'}).setLatLng([current.latitude, current.longitude])
                    .setContent(`<div class="vm-rental-cards">${card(current)}</div>`).openOn(map);
                onFocus();
            });

            map.on('moveend', () => { clearTimeout(debounce); debounce = setTimeout(load, 250); });
            refresh.addEventListener('click', load);
            toggle.addEventListener('change', () => {
                if (toggle.checked) load();
                else {
                    ++requestId;
                    controller?.abort();
                    layer.clearLayers();
                    if (popup) map.closePopup(popup);
                    refresh.removeAttribute('aria-busy');
                    status.textContent = labels.hidden;
                }
            });
            // Re-read published listings after edits, approvals or deletions, without a page reload.
            const interval = setInterval(() => { if (!document.hidden) load(); }, 60000);
            document.addEventListener('visibilitychange', () => { if (!document.hidden) load(); });
            window.addEventListener('pagehide', () => { clearInterval(interval); clearTimeout(debounce); controller?.abort(); searchController?.abort(); }, {once: true});
            load();
        },
    };
}());
