(function () {
    'use strict';
    const t = window.dcxT || (key => key);

    const root = document.getElementById('valuation-page');
    if (!root) return;
    const el = id => document.getElementById(`vm-${id}`);
    const icon = name => `<svg class="vm-icon" aria-hidden="true"><use href="#vm-i-${name}"/></svg>`;
    const escape = value => String(value ?? '').replace(/[&<>"']/g, character => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character]));
    const money = value => value == null ? '—' : '$' + Number(value).toLocaleString('en-US', {maximumFractionDigits: 2});
    const number = value => Number(value).toLocaleString('en-US', {maximumFractionDigits: 0});
    const distance = km => km < 1 ? `${Math.round(km * 1000)} m` : `${km.toFixed(1)} km`;
    const storageKey = 'dcx.valuation-map.shapes.v1';
    let messageTimer;

    function message(text, persistent = false) {
        clearTimeout(messageTimer);
        el('map-message').textContent = text;
        el('map-message').hidden = !text;
        if (!persistent) messageTimer = setTimeout(() => { el('map-message').hidden = true; }, 6500);
    }

    async function initialize() {
        if (!window.L || !L.Control.Draw || !window.DCxValuationEngine) throw new Error(t('The map libraries could not be loaded.'));
        const engine = window.DCxValuationEngine;
        const filterLabels = JSON.parse(document.getElementById('vm-rental-labels').textContent);
        const state = {rows: [], filtered: [], types: [], sourceByRow: new Map(), selected: null, ready: false, revision: null};
        const assets = root.dataset.assetsUrl + '/images/';
        L.Icon.Default.mergeOptions({iconUrl: assets + 'marker-icon.png', iconRetinaUrl: assets + 'marker-icon-2x.png', shadowUrl: assets + 'marker-shadow.png'});
        const street = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        });
        const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19, attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics &amp; the GIS User Community',
        });
        const map = L.map('vm-map', {preferCanvas: true, zoomControl: false, minZoom: 5, maxZoom: 19, layers: [street]})
            .setView([12.4, 104.8], 7);
        L.control.zoom({position: 'bottomright'}).addTo(map);
        L.control.scale({position: 'bottomright', imperial: false, maxWidth: 90}).addTo(map);
        const renderer = L.canvas({padding: 0.3});
        window.DCxRentalMap.attach(map, root, {
            onFocus() {
                el('no-results').hidden = true;
                closeSidebar();
            },
        });
        const points = L.layerGroup().addTo(map);
        const drawn = L.featureGroup().addTo(map);
        let selectionPin = null;
        let currentDrawing = null;
        let drawing = false;
        let parcels = null;
        let parcelsPromise = null;
        let visibleComparables = [];
        let renderFrame;
        const color = rate => rate < 10 ? '#3e9bb3' : rate < 50 ? '#65ad89' : rate < 200 ? '#d6b250' : rate < 700 ? '#d8884e' : '#b9564e';

        let tileErrors = 0;
        [street, satellite].forEach(layer => layer.on('tileerror', () => {
            tileErrors += 1;
            if (tileErrors === 5) message(t('The basemap is unavailable. Try the other map layer; valuation data and tools still work.'));
        }));

        function recordPopup(row) {
            return `<div class="vm-record-popup"><span>${escape((state.sourceByRow.get(row) || t('Valuation evidence')).toUpperCase())} ${row[3] ? '· ' + row[3] : '· ' + t('YEAR NOT RECORDED')}</span>
                <strong>${money(row[2])}<small> / m²</small></strong><p>${escape(state.types[row[4]])}</p>
                <dl>${row[8] ? `<dt>${escape(t("Land area"))}</dt><dd>${number(row[8])} m²</dd>` : ''}
                ${row[7] ? `<dt>${escape(t("Market valuation"))}</dt><dd>${money(row[7])}</dd>` : ''}
                ${row[5] ? `<dt>${escape(t("Case number"))}</dt><dd>${escape(row[5])}</dd>` : ''}</dl>
                ${row[6] ? `<p>${escape(row[6])}</p>` : ''}
                <a href="https://www.google.com/maps/search/?api=1&amp;query=${row[0]},${row[1]}" target="_blank" rel="noopener noreferrer">${escape(t("View location in Google Maps ↗"))}</a></div>`;
        }

        function showRecord(row) {
            inspect(row[0], row[1]);
            L.popup({maxWidth: 290, autoPan: true}).setLatLng([row[0], row[1]]).setContent(recordPopup(row)).openOn(map);
        }

        function renderPoints() {
            cancelAnimationFrame(renderFrame);
            renderFrame = requestAnimationFrame(() => {
                points.clearLayers();
                const bounds = map.getBounds().pad(0.15);
                const visible = state.filtered.filter(row => bounds.contains([row[0], row[1]]));
                if (map.getZoom() < 11) {
                    const groups = new Map();
                    visible.forEach(row => {
                        const point = map.project([row[0], row[1]], map.getZoom());
                        const key = `${Math.floor(point.x / 38)}:${Math.floor(point.y / 38)}`;
                        if (!groups.has(key)) groups.set(key, []);
                        groups.get(key).push(row);
                    });
                    groups.forEach(group => {
                        const latitude = group.reduce((sum, row) => sum + row[0], 0) / group.length;
                        const longitude = group.reduce((sum, row) => sum + row[1], 0) / group.length;
                        const rate = engine.median(group.map(row => row[2]));
                        const marker = L.circleMarker([latitude, longitude], {
                            renderer, radius: group.length === 1 ? 4 : Math.min(18, 6 + Math.log2(group.length) * 1.5),
                            color: '#fff', weight: 1.5, fillColor: color(rate), fillOpacity: 0.88, bubblingMouseEvents: false,
                        });
                        marker.bindTooltip(`${t(':count valuations',{count:number(group.length)})} · ${money(rate)}/m² ${escape(t('median'))}`, {direction: 'top'});
                        marker.on('click', () => {
                            if (group.length === 1) showRecord(group[0]);
                            else map.fitBounds(L.latLngBounds(group.map(row => [row[0], row[1]])), {padding: [70, 70], maxZoom: Math.min(15, map.getZoom() + 3)});
                        });
                        points.addLayer(marker);
                    });
                } else {
                    visible.forEach(row => {
                        const marker = L.circleMarker([row[0], row[1]], {renderer, radius: 4.5, weight: 1, color: '#fff', fillColor: color(row[2]), fillOpacity: 0.9, bubblingMouseEvents: false});
                        marker.on('click', () => showRecord(row));
                        marker.bindTooltip(`${money(row[2])}/m²${row[3] ? ' · ' + row[3] : ''}`, {direction: 'top'});
                        points.addLayer(marker);
                    });
                }
            });
        }

        function historyChart(history) {
            if (!history.length) return '';
            if (history.length === 1) return `<div class="vm-history"><strong>${escape(t("Nearby valuation history"))}</strong><small>${history[0].year}: ${money(history[0].median)}/m² ${escape(t('median'))} · ${number(history[0].count)} ${escape(t('records'))}</small></div>`;
            const width = 250, height = 70, pad = 12;
            const values = history.map(item => item.median);
            const low = Math.min(...values), high = Math.max(...values);
            const x = index => pad + index * (width - 2 * pad) / (history.length - 1);
            const y = value => high === low ? height / 2 : height - pad - (value - low) / (high - low) * (height - 2 * pad);
            const coordinates = history.map((item, index) => `${x(index)},${y(item.median)}`).join(' ');
            return `<div class="vm-history"><strong>${escape(t("Nearby valuation history"))}</strong><small>${escape(t("Median USD / m² · reflects current filters"))}</small>
                <svg viewBox="0 0 ${width} ${height + 22}" role="img" aria-label="${escape(t('Nearby median land rates by year'))}: ${history.map(item => `${item.year}: ${money(item.median)}`).join(', ')}">
                    <path d="M${pad} ${height}H${width - pad}" fill="none" stroke="#e5edf0"/>
                    <polyline points="${coordinates}" fill="none" stroke="#248b8c" stroke-width="2"/>
                    ${history.map((item, index) => `<circle cx="${x(index)}" cy="${y(item.median)}" r="3" fill="#fff" stroke="#248b8c" stroke-width="1.8"/><text x="${x(index)}" y="${height + 15}" text-anchor="middle" fill="#91a4af" font-size="8">${item.year}</text>`).join('')}
                </svg></div>`;
        }

        function updateInspector() {
            if (!state.selected) return;
            const [latitude, longitude] = state.selected;
            const estimate = engine.estimate(state.filtered, latitude, longitude);
            el('empty-inspector').hidden = true;
            el('location-details').hidden = false;
            let html = `<div class="vm-selection-heading"><span>${escape(t("Location insights"))}</span><button type="button" data-clear-selection aria-label="${escape(t('Clear selected location'))}">${icon('close')}</button></div>`;
            if (!estimate) {
                visibleComparables = [];
                html += `<div class="vm-detail-empty"><strong>${escape(t("No nearby evidence"))}</strong><p>${escape(t("No matching valuations within 10 km. Widen the filters or select another location."))}</p></div>`;
            } else {
                visibleComparables = estimate.comparables;
                html += `<div class="vm-estimate-card"><span>${escape(t('INDICATIVE LAND RATE'))}</span><div class="vm-estimate-price">${money(estimate.suggestedRate)}<small>/ m²</small></div>
                    <div class="vm-estimate-range">${escape(t('Nearby middle 50%'))}: ${money(estimate.low)} – ${money(estimate.high)}/m²</div>
                    <div class="vm-evidence"><span class="vm-evidence-badge">${escape(t(estimate.coverage))} ${escape(t('coverage'))}</span><span>${number(estimate.count)} ${escape(t('records'))} · ${distance(estimate.radiusKm)}</span></div></div>`;
            }
            html += `<div class="vm-coordinate-label">${latitude.toFixed(5)}, ${longitude.toFixed(5)}</div>`;
            if (estimate) {
                html += historyChart(estimate.history);
                html += `<div class="vm-comps-heading">${escape(t('Nearest comparables'))} <span>${escape(t("USD / m²"))}</span></div>`;
                html += estimate.comparables.map((item, index) => `<button type="button" class="vm-comparable" data-comparable="${index}" title="${escape(item.row[6])}"><div class="vm-comparable-top">${money(item.row[2])}<span>${distance(item.distanceKm)} · ${item.row[3] || t('No year')}</span></div><small>${escape(state.types[item.row[4]])}</small></button>`).join('');
            }
            el('location-details').innerHTML = html;
        }

        function updateSidebarAccessibility() {
            const hidden = window.matchMedia('(max-width: 900px)').matches && !el('workspace').classList.contains('vm-sidebar-open');
            el('sidebar').inert = hidden;
            el('sidebar').setAttribute('aria-hidden', String(hidden));
        }

        function openSidebar() {
            el('workspace').classList.add('vm-sidebar-open');
            el('mobile-filters').setAttribute('aria-expanded', 'true');
            updateSidebarAccessibility();
        }

        function closeSidebar() {
            const restoreFocus = window.matchMedia('(max-width: 900px)').matches && el('sidebar').contains(document.activeElement);
            el('workspace').classList.remove('vm-sidebar-open');
            el('mobile-filters').setAttribute('aria-expanded', 'false');
            updateSidebarAccessibility();
            if (restoreFocus) el('mobile-filters').focus({preventScroll: true});
        }

        function inspect(latitude, longitude, pan = false) {
            if (!state.ready) { message(t('The valuation records are still loading.')); return; }
            state.selected = [latitude, longitude];
            if (selectionPin) map.removeLayer(selectionPin);
            selectionPin = L.marker([latitude, longitude], {interactive: false, zIndexOffset: 1000,
                icon: L.divIcon({className: 'vm-location-marker', html: '<span></span>', iconSize: [20, 20], iconAnchor: [10, 10]}),
            }).addTo(map);
            updateInspector();
            if (pan) map.setView([latitude, longitude], 14);
            if (window.innerWidth <= 900) {
                openSidebar();
                requestAnimationFrame(() => { el('sidebar').scrollTop = el('inspector').offsetTop - 12; });
            }
        }

        function clearSelection() {
            state.selected = null;
            visibleComparables = [];
            if (selectionPin) map.removeLayer(selectionPin);
            selectionPin = null;
            el('empty-inspector').hidden = false;
            el('location-details').hidden = true;
        }

        function fitRecords() {
            if (!state.filtered.length) return;
            map.fitBounds(L.latLngBounds(state.filtered.map(row => [row[0], row[1]])), {padding: [45, 45], maxZoom: 15});
        }

        function currentFilters() {
            return {search: el('search').value, year: el('year').value, type: el('type').value,
                min: el('min').value === '' ? null : Number(el('min').value),
                max: el('max').value === '' ? null : Number(el('max').value)};
        }

        function updateFilterOptions(filters) {
            const options = engine.filterOptions(state.rows, state.types, filters);
            function populate(select, choices, current, allLabel, total, labelFor) {
                const values = [new Option(`${allLabel} (${number(total)})`, '', true, current === '')];
                choices.forEach(choice => values.push(new Option(`${labelFor(choice)} (${number(choice.count)})`, choice.value, false, choice.value === current)));
                // Keep an explicit selection when another constraint gives it zero matches.
                if (current !== '' && !choices.some(choice => choice.value === current)) {
                    values.push(new Option(`${labelFor({value:current})} (0)`, current, false, true));
                }
                select.replaceChildren(...values);
            }
            populate(el('year'), options.years, String(filters.year ?? ''), filterLabels.all_years, options.yearTotal,
                choice => choice.value === '0' ? filterLabels.unknown_year : choice.value);
            populate(el('type'), options.types, String(filters.type ?? ''), filterLabels.all_types, options.typeTotal,
                choice => state.types[Number(choice.value)] || choice.label);
            el('rate-range').textContent = options.rateCount ? filterLabels.available_rates
                .replace(':min', money(options.minimum)).replace(':max', money(options.maximum)).replace(':count', number(options.rateCount)) : filterLabels.no_available_rates;
        }

        function applyFilters(shouldFit = false, suppliedFilters = null) {
            const minimum = el('min').value === '' ? null : Number(el('min').value);
            const maximum = el('max').value === '' ? null : Number(el('max').value);
            el('max').setCustomValidity(minimum != null && maximum != null && minimum > maximum ? 'The maximum must be greater than or equal to the minimum.' : '');
            if (!el('filter-form').reportValidity()) return;
            const filters = suppliedFilters || currentFilters();
            state.filtered = engine.filterRows(state.rows, state.types, filters);
            updateFilterOptions(filters);
            el('total-records').textContent = number(state.filtered.length);
            el('median-rate').textContent = money(engine.median(state.filtered.map(row => row[2])));
            el('map-records').textContent = t(':count valuations', {count:number(state.filtered.length)});
            el('filter-summary').textContent = t(':count of :total records match your view', {count:number(state.filtered.length),total:number(state.rows.length)});
            el('no-results').hidden = state.filtered.length > 0;
            renderPoints();
            updateInspector();
            drawn.eachLayer(describeShape);
            if (shouldFit) fitRecords();
        }

        function resetFilters() {
            el('filter-form').reset();
            el('max').setCustomValidity('');
            applyFilters(true);
        }

        function setTools(open) {
            el('tools-panel').hidden = !open;
            el('saved-shapes').setAttribute('aria-expanded', String(open));
        }

        function describeShape(layer) {
            if (layer instanceof L.Polygon) {
                const rings = layer.getLatLngs();
                const area = Math.max(0, L.GeometryUtil.geodesicArea(rings[0]) - rings.slice(1).reduce((sum, ring) => sum + L.GeometryUtil.geodesicArea(ring), 0));
                const center = layer.getBounds().getCenter();
                const estimate = engine.estimate(state.filtered, center.lat, center.lng);
                layer.valuation = {area_sqm: Math.round(area * 100) / 100};
                let html = `<div class="vm-record-popup"><span>${escape(t("YOUR DRAWN PARCEL"))}</span><strong>${number(area)}<small> m²</small></strong><p>${(area / 10000).toFixed(3)} ${escape(t('hectares'))}</p>`;
                if (estimate) {
                    layer.valuation.indicative_rate_usd_sqm = estimate.suggestedRate;
                    layer.valuation.indicative_value_usd = Math.round(estimate.suggestedRate * area);
                    html += `<dl><dt>${escape(t("Nearby indicative rate"))}</dt><dd>${money(estimate.suggestedRate)}/m²</dd><dt>${escape(t("Indicative parcel value"))}</dt><dd>${money(estimate.suggestedRate * area)}</dd></dl><p>${escape(t('Based on :count nearby records. Indicative only; not a property appraisal.', {count:number(estimate.count)}))}</p>`;
                } else html += `<p>${escape(t("No nearby valuation evidence under the current filters."))}</p>`;
                layer.bindPopup(html + '</div>', {maxWidth: 300});
            } else if (layer instanceof L.Polyline) {
                const coordinates = layer.getLatLngs();
                let length = 0;
                for (let index = 1; index < coordinates.length; index++) length += map.distance(coordinates[index - 1], coordinates[index]);
                layer.valuation = {length_m: Math.round(length * 100) / 100};
                layer.bindPopup(`<div class="vm-record-popup"><span>${escape(t("MEASURED DISTANCE"))}</span><strong>${distance(length / 1000)}</strong><p>${escape(t("Distance along your drawn path."))}</p></div>`);
            } else if (layer instanceof L.Marker) {
                const point = layer.getLatLng();
                layer.bindPopup(`<div class="vm-record-popup"><span>${escape(t("SAVED LOCATION"))}</span><p>${point.lat.toFixed(6)}, ${point.lng.toFixed(6)}</p></div>`);
            }
        }

        function shapesGeoJSON() {
            const features = [];
            drawn.eachLayer(layer => {
                const feature = layer.toGeoJSON();
                feature.properties = layer.valuation || {};
                features.push(feature);
            });
            return {type: 'FeatureCollection', features};
        }

        function updateShapeCount() {
            const count = drawn.getLayers().length;
            el('shape-count').textContent = count;
            el('saved-count').textContent = t(':count saved shapes · on this device', {count});
        }

        function saveShapes() {
            updateShapeCount();
            try { localStorage.setItem(storageKey, JSON.stringify(shapesGeoJSON())); }
            catch (error) { message(t('Your browser could not save these shapes. Export them to keep a copy.')); }
        }

        function validateShapes(value) {
            if (!value || value.type !== 'FeatureCollection' || !Array.isArray(value.features) || value.features.length > 200) throw new Error(t('Please choose a GeoJSON FeatureCollection with up to 200 shapes.'));
            let vertices = 0;
            function coordinatesValid(coordinates) {
                if (!Array.isArray(coordinates) || !coordinates.length) return false;
                if (typeof coordinates[0] === 'number') {
                    vertices++;
                    return coordinates.length >= 2 && Number.isFinite(coordinates[0]) && Number.isFinite(coordinates[1]) && Math.abs(coordinates[0]) <= 180 && Math.abs(coordinates[1]) <= 90;
                }
                return coordinates.every(coordinatesValid);
            }
            for (const feature of value.features) {
                const geometry = feature && feature.geometry;
                if (!geometry || !['Point', 'LineString', 'Polygon'].includes(geometry.type) || !coordinatesValid(geometry.coordinates)) throw new Error(t('Only valid point, line and polygon shapes can be imported.'));
                if (geometry.type === 'LineString' && geometry.coordinates.length < 2) throw new Error(t('A line needs at least two points.'));
                if (geometry.type === 'Polygon' && geometry.coordinates.some(ring => ring.length < 4 || ring[0][0] !== ring[ring.length - 1][0] || ring[0][1] !== ring[ring.length - 1][1])) throw new Error(t('Polygon rings must contain at least four coordinates and be closed.'));
            }
            if (vertices > 10000) throw new Error(t('Please use a file with fewer than 10,000 vertices.'));
            return value;
        }

        function addShapes(value) {
            const valid = validateShapes(value);
            if (drawn.getLayers().length + valid.features.length > 200) throw new Error(t('Your workspace can hold up to 200 shapes.'));
            L.geoJSON(valid, {style: {color: '#177f83', weight: 2, fillOpacity: 0.12}}).eachLayer(layer => { describeShape(layer); drawn.addLayer(layer); });
            updateShapeCount();
        }

        function download(filename, value) {
            const url = URL.createObjectURL(new Blob([JSON.stringify(value)], {type: 'application/geo+json'}));
            const anchor = document.createElement('a');
            anchor.href = url;
            anchor.download = filename;
            document.body.appendChild(anchor);
            anchor.click();
            anchor.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        function startDrawing(type) {
            if (!state.ready) return;
            if (currentDrawing) currentDrawing.disable();
            closeSidebar();
            setTools(false);
            currentDrawing = type === 'polygon'
                ? new L.Draw.Polygon(map, {allowIntersection: false, showArea: true, shapeOptions: {color: '#177f83', weight: 2, fillOpacity: 0.12}})
                : new L.Draw.Polyline(map, {shapeOptions: {color: '#177f83', weight: 3}});
            currentDrawing.enable();
            message(type === 'polygon' ? t('Click to trace your parcel. Click the first point to finish, or press Escape to cancel.') : t('Click along your route. Click the last point again to finish.'));
        }

        map.addControl(new L.Control.Draw({position: 'topleft', draw: false, edit: {featureGroup: drawn}}));
        map.on('draw:drawstart draw:editstart draw:deletestart', () => { drawing = true; });
        map.on('draw:drawstop draw:editstop draw:deletestop', () => { setTimeout(() => { drawing = false; }, 100); });
        map.on(L.Draw.Event.CREATED, event => {
            if (drawn.getLayers().length >= 200) { message(t('Your workspace can hold up to 200 shapes.')); return; }
            drawn.addLayer(event.layer);
            describeShape(event.layer);
            event.layer.openPopup();
            saveShapes();
        });
        map.on(L.Draw.Event.EDITED, event => { event.layers.eachLayer(describeShape); saveShapes(); });
        map.on(L.Draw.Event.DELETED, saveShapes);
        map.on('click', event => { if (!drawing) inspect(event.latlng.lat, event.latlng.lng); });
        map.on('moveend', renderPoints);

        root.querySelectorAll('[data-basemap]').forEach(button => button.addEventListener('click', () => {
            [street, satellite].forEach(layer => map.removeLayer(layer));
            (button.dataset.basemap === 'satellite' ? satellite : street).addTo(map);
            root.querySelectorAll('[data-basemap]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            tileErrors = 0;
        }));
        el('filter-form').addEventListener('submit', event => { event.preventDefault(); if (state.ready) applyFilters(true); });
        ['year', 'type', 'min', 'max'].forEach(id => el(id).addEventListener('change', () => { if (state.ready) applyFilters(); }));
        el('max').addEventListener('input', () => el('max').setCustomValidity(''));
        el('min').addEventListener('input', () => el('max').setCustomValidity(''));
        el('reset').addEventListener('click', resetFilters);
        el('empty-reset').addEventListener('click', resetFilters);
        el('fit').addEventListener('click', fitRecords);
        el('mobile-filters').setAttribute('aria-expanded', 'false');
        el('mobile-filters').addEventListener('click', () => { if (el('workspace').classList.contains('vm-sidebar-open')) closeSidebar(); else { openSidebar(); el('sidebar').scrollTop = 0; el('sidebar-close').focus({preventScroll: true}); } });
        el('sidebar-close').addEventListener('click', closeSidebar);
        root.querySelectorAll('[data-location]').forEach(button => button.addEventListener('click', () => inspect(...button.dataset.location.split(',').map(Number), true)));
        el('location-details').addEventListener('click', event => {
            if (event.target.closest('[data-clear-selection]')) clearSelection();
            const button = event.target.closest('[data-comparable]');
            if (!button) return;
            const item = visibleComparables[Number(button.dataset.comparable)];
            if (item) {
                closeSidebar();
                map.setView([item.row[0], item.row[1]], 16);
                L.popup({maxWidth: 290}).setLatLng([item.row[0], item.row[1]]).setContent(recordPopup(item.row)).openOn(map);
            }
        });
        el('draw-parcel').addEventListener('click', () => startDrawing('polygon'));
        el('measure').addEventListener('click', () => startDrawing('line'));
        el('saved-shapes').addEventListener('click', () => setTools(el('tools-panel').hidden));
        el('tools-close').addEventListener('click', () => setTools(false));
        el('export-shapes').addEventListener('click', () => {
            if (!drawn.getLayers().length) { message(t('Draw or import a shape first, then export your workspace.')); return; }
            download('dcx-my-shapes.geojson', shapesGeoJSON());
        });
        el('export-points').addEventListener('click', () => {
            if (!state.filtered.length) { message(t('There are no matching valuations to export.')); return; }
            download('dcx-lk-valuations.geojson', {type: 'FeatureCollection', features: state.filtered.map(row => ({type: 'Feature', geometry: {type: 'Point', coordinates: [row[1], row[0]]}, properties: {rate_usd_sqm: row[2], year: row[3] || null, property_type: state.types[row[4]], case_number: row[5] || null, address: row[6] || null, market_value_usd: row[7] || null, land_area_sqm: row[8] || null}}))});
        });
        el('import-shapes').addEventListener('click', () => el('import-file').click());
        el('import-file').addEventListener('change', async event => {
            const file = event.target.files[0];
            if (!file) return;
            try {
                if (file.size > 2 * 1024 * 1024) throw new Error(t('Please choose a GeoJSON file smaller than 2 MB.'));
                addShapes(JSON.parse(await file.text()));
                saveShapes();
                if (drawn.getLayers().length) map.fitBounds(drawn.getBounds(), {padding: [60, 60], maxZoom: 17});
                message(t('Your shapes have been added to this device’s workspace.'));
                setTools(false);
            } catch (error) { message(error instanceof SyntaxError ? t('The file is not valid GeoJSON.') : error.message); }
            event.target.value = '';
        });
        el('clear-shapes').addEventListener('click', () => {
            if (!drawn.getLayers().length) { message(t('There are no saved shapes to clear.')); return; }
            if (!window.confirm('Remove all shapes saved in this browser?')) return;
            drawn.clearLayers();
            saveShapes();
            message(t('Your saved shapes have been cleared.'));
        });

        el('show-parcels').addEventListener('change', async event => {
            const input = event.target;
            if (!input.checked) { if (parcels) map.removeLayer(parcels); return; }
            el('parcels-state').textContent = t('Loading…');
            try {
                if (!parcelsPromise) parcelsPromise = fetch(root.dataset.parcelsUrl, {cache: 'no-cache'}).then(response => { if (!response.ok) throw new Error('Unavailable'); return response.json(); }).then(data => {
                    parcels = L.geoJSON(data, {renderer, style: {color: '#366f89', weight: 1.5, fillColor: '#74a9b5', fillOpacity: 0.08, bubblingMouseEvents: false}, onEachFeature: (feature, layer) => {
                        layer.bindPopup(`<div class="vm-record-popup"><span>${escape(t("KML REFERENCE BOUNDARY"))}</span><p>${escape(feature.properties.name)}</p><p>${escape(t("Reference geometry from LK Valuation. Not a verified cadastral survey."))}</p></div>`);
                        layer.on('click', event => { if (!drawing) inspect(event.latlng.lat, event.latlng.lng); });
                    }});
                    return parcels;
                }).catch(error => { parcelsPromise = null; throw error; });
                await parcelsPromise;
                if (input.checked) parcels.addTo(map);
                el('parcels-state').textContent = 'KML';
            } catch (error) { input.checked = false; el('parcels-state').textContent = 'KML'; message(t('Reference boundaries could not load. Please try again.')); }
        });

        el('locate').addEventListener('click', () => {
            if (!navigator.geolocation) { message(t('Location services are unavailable in this browser.')); return; }
            message(t('Finding your location…'));
            navigator.geolocation.getCurrentPosition(position => {
                inspect(position.coords.latitude, position.coords.longitude, true);
                message(t('Location found. Nearby valuations respect your current filters.'));
            }, () => message(t('Location access was unavailable. You can search an address or click the map instead.')), {enableHighAccuracy: true, timeout: 10000});
        });
        function expandMap(expanded) {
            el('workspace').classList.toggle('vm-is-fullscreen', expanded);
            el('fullscreen').setAttribute('aria-pressed', String(expanded));
            el('fullscreen').setAttribute('aria-label', expanded ? t('Exit expanded map') : t('Expand map'));
            el('fullscreen').title = expanded ? t('Exit expanded map') : t('Expand map');
            setTimeout(() => map.invalidateSize(), 100);
        }
        el('fullscreen').addEventListener('click', () => expandMap(!el('workspace').classList.contains('vm-is-fullscreen')));
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            closeSidebar();
            setTools(false);
            expandMap(false);
        });
        window.matchMedia('(max-width: 900px)').addEventListener('change', updateSidebarAccessibility);
        updateSidebarAccessibility();
        if (window.ResizeObserver) new ResizeObserver(() => map.invalidateSize()).observe(el('workspace'));

        function applyDataset(payload, preserveFilters = false) {
            if (!Array.isArray(payload.rows) || !Array.isArray(payload.types) || !payload.meta) throw new Error(t('The valuation dataset is incomplete.'));
            const filters = currentFilters();
            const previousType = preserveFilters && filters.type !== '' ? state.types[Number(filters.type)] : null;
            state.rows = payload.rows;
            state.types = payload.types;
            state.revision = payload.meta.revision;
            if (previousType != null) {
                const index = state.types.indexOf(previousType);
                filters.type = index < 0 ? '' : String(index);
                if (index < 0) message(filterLabels.type_removed);
            }
            const sources = payload.meta.sources || [];
            state.sourceByRow = new Map(state.rows.map((row, index) => [row, sources[payload.meta.sourceIndices?.[index] ?? 0] || t('Valuation evidence')]));
            el('source-name').textContent = sources.length === 1 && sources[0].length <= 28 ? sources[0] : (sources.length ? t('Multiple sources') : t('Valuation data'));
            el('source-name').title = sources.join(', ');
            el('source-footer').textContent = sources.length ? sources.slice(0, 3).join(', ') + (sources.length > 3 ? ` +${sources.length - 3} more` : '') : t('No published data');
            el('boundary-count').textContent = number(payload.meta.boundaryCount);
            el('coverage').textContent = payload.meta.firstYear && payload.meta.lastYear
                ? `${payload.meta.firstYear}–${payload.meta.lastYear} ${t('coverage')}` : t('No dated valuations');
            state.ready = true;
            el('apply').disabled = false;
            applyFilters(false, filters);
        }

        // Revalidate cached data while retaining its existing public response contract.
        const response = await fetch(root.dataset.recordsUrl, {cache: 'no-cache'});
        if (!response.ok) throw new Error(t('The valuation records could not be loaded.'));
        applyDataset(await response.json());
        let refreshing = false;
        async function refreshDataset() {
            if (refreshing || document.hidden) return;
            refreshing = true;
            try {
                const response = await fetch(root.dataset.recordsUrl, {cache: 'no-cache'});
                if (!response.ok) throw new Error(t('Valuation refresh unavailable'));
                const payload = await response.json();
                if (payload.meta?.revision !== state.revision) applyDataset(payload, true);
            } catch (_) { message(filterLabels.refresh_error); }
            finally { refreshing = false; }
        }
        const datasetInterval = setInterval(refreshDataset, 60000);
        const onVisible = () => { if (!document.hidden) refreshDataset(); };
        document.addEventListener('visibilitychange', onVisible);
        window.addEventListener('focus', refreshDataset);
        el('refresh-rentals').addEventListener('click', refreshDataset);
        window.addEventListener('pagehide', () => {
            clearInterval(datasetInterval);
            document.removeEventListener('visibilitychange', onVisible);
            window.removeEventListener('focus', refreshDataset);
        }, {once:true});
        try {
            const saved = localStorage.getItem(storageKey);
            if (saved) addShapes(JSON.parse(saved));
        } catch (error) { message(t('Previously saved shapes could not be restored. You can import a GeoJSON copy.')); }
        el('loading').hidden = true;
        map.invalidateSize();
    }

    initialize().catch(error => {
        console.error('Valuation map:', error.message);
        el('loading').innerHTML = `<strong>${escape(t("The valuation map could not load"))}</strong><span>${escape(t("Please check your connection and try again."))}</span><button type="button" id="vm-retry">${escape(t("Try again"))}</button>`;
        el('retry').addEventListener('click', () => window.location.reload());
        el('filter-summary').textContent = t('Valuation data is unavailable.');
    });
}());
