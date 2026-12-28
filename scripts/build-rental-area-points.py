"""Build code-indexed geographic reference points from extracted government gazetteer text."""
import argparse
from pathlib import Path
import hashlib
import json
import re

parser = argparse.ArgumentParser()
parser.add_argument('text', type=Path)
parser.add_argument('--source-pdf', type=Path, required=True)
args = parser.parse_args()
text = args.text.read_text()
rows = list(re.finditer(r'(?m)^(\d{1,8})(?=\s)', text))
points = {}

def coordinate(axis, segment):
    match = re.search(axis + r"\s*(\d{1,3})[°º]\s*(\d{1,2})['’]\s*(\d{1,2}(?:\.\d+)?)", segment)
    if not match:
        return None
    degrees, minutes, seconds = map(float, match.groups())
    if minutes >= 60 or seconds >= 60:
        return None
    return degrees + minutes / 60 + seconds / 3600

for index, row in enumerate(rows):
    segment = text[row.end():rows[index + 1].start() if index + 1 < len(rows) else len(text)]
    longitude, latitude = coordinate('E', segment), coordinate('N', segment)
    if longitude is None or latitude is None:
        continue
    if not (9 < latitude < 15 and 102 < longitude < 108):
        raise ValueError('Invalid geographic coordinates at ' + row[1])
    prefix = re.split(r'E\s*\d{1,3}[°º]', segment, maxsplit=1)[0]
    names = []
    for line in prefix.splitlines():
        match = re.search(r'''[A-Za-z][A-Za-z0-9 ,."'()/-]*$''', line.strip())
        if match:
            names.append(match[0])
    if not names:
        continue
    width = ((len(row[1]) + 1) // 2) * 2
    code = row[1].zfill(width)
    value = [round(latitude, 7), round(longitude, 7), ' '.join(names)]
    if code in points and points[code] != value:
        raise ValueError('Ambiguous geographic source code ' + code)
    points[code] = value

output = Path(__file__).resolve().parents[1] / 'resources/data/rental-area-points.json'
output.write_text(json.dumps({
    'source': 'MLMUPC Gazetteer of Cambodia, October 2023',
    'url': 'https://asset.cambodia.gov.kh/mlmupc/wp-content/uploads/2023/10/Gazetteer-of-Cambodia-2.pdf',
    'sha256': hashlib.sha256(args.source_pdf.read_bytes()).hexdigest(),
    'points': dict(sorted(points.items())),
}, ensure_ascii=False, separators=(',', ':')) + '\n')
print(json.dumps({str(width): sum(len(code) == width for code in points) for width in (2, 4, 6, 8)}))
