(function (root, factory) {
    'use strict';
    if (typeof module === 'object' && module.exports) module.exports = factory();
    else root.DCxValuationEngine = factory();
}(typeof window !== 'undefined' ? window : globalThis, function () {
    'use strict';

    function median(values) {
        if (!values.length) return null;
        const sorted = [...values].sort((a, b) => a - b);
        const middle = Math.floor(sorted.length / 2);
        return sorted.length % 2 ? sorted[middle] : (sorted[middle - 1] + sorted[middle]) / 2;
    }

    function distanceKm(lat1, lng1, lat2, lng2) {
        const radians = Math.PI / 180;
        const a = Math.sin((lat2 - lat1) * radians / 2) ** 2
            + Math.cos(lat1 * radians) * Math.cos(lat2 * radians)
            * Math.sin((lng2 - lng1) * radians / 2) ** 2;
        return 6371 * 2 * Math.atan2(Math.sqrt(Math.min(1, a)), Math.sqrt(Math.max(0, 1 - a)));
    }

    function filterRows(rows, types, filters) {
        const terms = String(filters.search || '').trim().toLocaleLowerCase().split(/\s+/).filter(Boolean);
        return rows.filter(row => {
            if (filters.year !== '' && filters.year != null && row[3] !== Number(filters.year)) return false;
            if (filters.type !== '' && filters.type != null && row[4] !== Number(filters.type)) return false;
            if (filters.min != null && row[2] < Number(filters.min)) return false;
            if (filters.max != null && row[2] > Number(filters.max)) return false;
            if (!terms.length) return true;
            const text = `${row[5] || ''} ${row[6] || ''} ${types[row[4]] || ''}`.toLocaleLowerCase();
            return terms.every(term => text.includes(term));
        });
    }

    function filterOptions(rows, types, filters) {
        const yearRows = filterRows(rows, types, {...filters, year: ''});
        const typeRows = filterRows(rows, types, {...filters, type: ''});
        const rateRows = filterRows(rows, types, {...filters, min: null, max: null});
        const years = new Map(), categories = new Map();
        yearRows.forEach(row => years.set(row[3], (years.get(row[3]) || 0) + 1));
        typeRows.forEach(row => categories.set(row[4], (categories.get(row[4]) || 0) + 1));
        let minimum = null, maximum = null;
        rateRows.forEach(row => {
            if (!Number.isFinite(row[2])) return;
            minimum = minimum === null ? row[2] : Math.min(minimum, row[2]);
            maximum = maximum === null ? row[2] : Math.max(maximum, row[2]);
        });
        return {
            years: [...years].sort((a,b) => b[0] - a[0]).map(([value,count]) => ({value:String(value),count})),
            types: [...categories].filter(([value]) => types[value] != null)
                .sort((a,b) => types[a[0]].localeCompare(types[b[0]]))
                .map(([value,count]) => ({value:String(value),label:types[value],count})),
            yearTotal: yearRows.length, typeTotal: typeRows.length,
            minimum, maximum, rateCount: rateRows.length,
        };
    }

    function estimate(rows, latitude, longitude) {
        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)
            || Math.abs(latitude) > 90 || Math.abs(longitude) > 180) return null;
        const candidates = rows.map(row => ({row, distanceKm: distanceKm(latitude, longitude, row[0], row[1])}))
            .filter(item => item.distanceKm <= 10 && Number.isFinite(item.row[2]) && item.row[2] > 0)
            .sort((a, b) => a.distanceKm - b.distanceKm);
        if (!candidates.length) return null;
        const radiusKm = [0.5, 1, 2, 5, 10].find(radius => candidates.filter(item => item.distanceKm <= radius).length >= 10) || 10;
        const nearby = candidates.filter(item => item.distanceKm <= radiusKm);
        const weighted = nearby.map(item => [item.row[2], 1 / (0.1 + item.distanceKm)]).sort((a, b) => a[0] - b[0]);
        const halfWeight = weighted.reduce((total, item) => total + item[1], 0) / 2;
        let weight = 0;
        let suggestedRate = weighted[weighted.length - 1][0];
        for (const item of weighted) {
            weight += item[1];
            if (weight >= halfWeight) { suggestedRate = item[0]; break; }
        }
        const rates = nearby.map(item => item.row[2]).sort((a, b) => a - b);
        const history = new Map();
        nearby.forEach(item => {
            if (!item.row[3]) return;
            if (!history.has(item.row[3])) history.set(item.row[3], []);
            history.get(item.row[3]).push(item.row[2]);
        });
        return {
            suggestedRate,
            low: rates[Math.floor((rates.length - 1) * 0.25)],
            high: rates[Math.ceil((rates.length - 1) * 0.75)],
            count: nearby.length,
            radiusKm,
            coverage: nearby.length >= 10 && radiusKm <= 2 ? 'Strong' : nearby.length >= 5 ? 'Moderate' : 'Limited',
            comparables: nearby.slice(0, 10),
            history: [...history.entries()].sort((a, b) => a[0] - b[0]).map(([year, values]) => ({year, median: median(values), count: values.length})),
        };
    }

    return Object.freeze({median, distanceKm, filterRows, filterOptions, estimate});
}));
