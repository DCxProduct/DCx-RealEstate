#!/usr/bin/env python3
"""Extract the supplied LK map data and KML boundaries without changing listings."""

import argparse
import base64
import hashlib
import json
import re
import xml.etree.ElementTree as ET
from pathlib import Path


def build(html_path, kml_path):
    project = Path(__file__).resolve().parents[1]
    output = project / 'resources/data/valuation-map'
    vendor = project / 'public/main/vendor/valuation-map'
    output.mkdir(parents=True, exist_ok=True)
    (vendor / 'images').mkdir(parents=True, exist_ok=True)

    html = html_path.read_text(encoding='utf-8-sig')
    scripts = re.findall(r'<script\b[^>]*>(.*?)</script>', html, re.S)
    styles = re.findall(r'<style\b[^>]*>(.*?)</style>', html, re.S)
    application = next(script for script in scripts if 'const DATA = ' in script)
    offset = application.index('const DATA = ') + len('const DATA = ')
    data, _ = json.JSONDecoder().raw_decode(application[offset:])
    if not data.get('rows') or not data.get('types'):
        raise ValueError('The supplied HTML does not contain the expected valuation dataset.')

    for row in data['rows']:
        if len(row) != 9 or not (-90 <= row[0] <= 90 and -180 <= row[1] <= 180):
            raise ValueError('An unexpected valuation record was found; the source was not imported.')

    ns = {'k': 'http://www.opengis.net/kml/2.2'}
    root = ET.parse(kml_path).getroot()
    features = []
    for placemark in root.findall('.//k:Placemark', ns):
        for polygon in placemark.findall('.//k:Polygon', ns):
            rings = []
            for boundary in ['outerBoundaryIs', 'innerBoundaryIs']:
                for coordinates in polygon.findall(f'k:{boundary}/k:LinearRing/k:coordinates', ns):
                    ring = []
                    for coordinate in (coordinates.text or '').split():
                        lng, lat, *_ = coordinate.split(',')
                        ring.append([round(float(lng), 7), round(float(lat), 7)])
                    if ring and ring[0] != ring[-1]:
                        ring.append(ring[0])
                    if len(ring) >= 4:
                        rings.append(ring)
            if rings:
                features.append({
                    'type': 'Feature',
                    'properties': {'name': placemark.findtext('k:name', 'Reference parcel', ns)},
                    'geometry': {'type': 'Polygon', 'coordinates': rings},
                })

    years = sorted({row[3] for row in data['rows'] if row[3]})
    data['meta'] = {
        'recordCount': len(data['rows']),
        'boundaryCount': len(features),
        'firstYear': years[0],
        'lastYear': years[-1],
        'sources': [html_path.name, kml_path.name],
        'sourceHashes': {
            html_path.name: hashlib.sha256(html_path.read_bytes()).hexdigest(),
            kml_path.name: hashlib.sha256(kml_path.read_bytes()).hexdigest(),
        },
    }
    (output / 'valuations.json').write_text(json.dumps(data, ensure_ascii=False, separators=(',', ':')), encoding='utf-8')
    (output / 'parcels.geojson').write_text(json.dumps({'type': 'FeatureCollection', 'features': features}, ensure_ascii=False, separators=(',', ':')), encoding='utf-8')

    for index, name in enumerate(['leaflet', 'leaflet-draw']):
        (vendor / f'{name}.css').write_text(styles[index], encoding='utf-8')
        script = re.sub(r'//# sourceMappingURL=.*', '', scripts[index])
        (vendor / f'{name}.js').write_text(script, encoding='utf-8')
    icons = {'iconUrl': 'marker-icon.png', 'iconRetinaUrl': 'marker-icon-2x.png', 'shadowUrl': 'marker-shadow.png'}
    for key, encoded in re.findall(r"(iconUrl|iconRetinaUrl|shadowUrl):'data:image/png;base64,([^']+)'", application):
        (vendor / 'images' / icons[key]).write_bytes(base64.b64decode(encoded))

    print(f"Prepared {len(data['rows']):,} valuations and {len(features):,} reference boundaries.")


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('html', type=Path)
    parser.add_argument('kml', type=Path)
    args = parser.parse_args()
    build(args.html, args.kml)
