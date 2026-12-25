(function (root, factory) {
    const engine = factory();
    if (typeof module === 'object' && module.exports) module.exports = engine;
    else root.DCxRentalLocationEngine = engine;
}(typeof window === 'undefined' ? globalThis : window, function () {
    'use strict';
    function inRing(ring, latitude, longitude) {
        let inside = false;
        for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
            const [x, y] = ring[i], [previousX, previousY] = ring[j];
            if ((y > latitude) !== (previousY > latitude) && longitude < (previousX - x) * (latitude - y) / (previousY - y) + x) inside = !inside;
        }
        return inside;
    }
    function inPolygon(polygon, latitude, longitude) {
        return polygon.length > 0 && inRing(polygon[0], latitude, longitude)
            && !polygon.slice(1).some(hole => inRing(hole, latitude, longitude));
    }
    function valid(latitude, longitude) {
        return latitude !== '' && longitude !== '' && latitude != null && longitude != null
            && Number.isFinite(Number(latitude)) && Number.isFinite(Number(longitude))
            && Number(latitude) >= -90 && Number(latitude) <= 90 && Number(longitude) >= -180 && Number(longitude) <= 180;
    }
    function contains(data, latitude, longitude) {
        if (!valid(latitude, longitude)) return false;
        return data.features.some(feature => {
            const geometry = feature.geometry;
            const polygons = geometry.type === 'Polygon' ? [geometry.coordinates] : geometry.type === 'MultiPolygon' ? geometry.coordinates : [];
            return polygons.some(polygon => inPolygon(polygon, Number(latitude), Number(longitude)));
        });
    }
    function provinceBounds(data, code) {
        const feature = data.features.find(item => Number(item.properties.shapeISO?.split('-').pop()) === Number(code));
        if (!feature) return null;
        let south = Infinity, north = -Infinity, west = Infinity, east = -Infinity;
        function visit(coordinates) {
            if (typeof coordinates[0] === 'number') {
                west = Math.min(west, coordinates[0]); east = Math.max(east, coordinates[0]);
                south = Math.min(south, coordinates[1]); north = Math.max(north, coordinates[1]);
            } else coordinates.forEach(visit);
        }
        visit(feature.geometry.coordinates);
        return [[south, west], [north, east]];
    }
    return {valid, contains, provinceBounds};
}));
