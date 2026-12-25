# LK valuation map data

`valuations.json` preserves the 21,702 records embedded in the supplied `DCxAnalytics_LK_Price_Map.html`. Each row contains latitude, longitude, USD/m² rate, year (0 means unknown), property-type index, case number, address, market value in USD, and land area in m².

`parcels.geojson` contains 4,201 usable polygon boundaries extracted from the supplied `LK Valuation.kmz.kml`. Two source polygons did not have enough coordinates to form a closed ring. These are reference geometries, not verified cadastral boundaries. Source filenames and SHA-256 hashes are recorded in the valuation metadata.

Rebuild the data and bundled map libraries from the original supplied files:

```sh
python3 scripts/build-valuation-map-data.py "/path/to/DCxAnalytics_LK_Price_Map.html" "/path/to/LK Valuation.kmz.kml"
```

The `/land-price-map` page and its existing JSON endpoints remain public. Live valuation records and boundaries are now stored in PostgreSQL and administered at `/admin/valuations/records`. The files in this directory are retained as original migration inputs, not the live public feed. Updating or rebuilding these files alone does not update the database; use **Valuation Imports**, review, and publish approved changes.

Only published snapshots are returned publicly. A draft amendment leaves the previous published snapshot visible until the amendment is reviewed and published. Publishing, unpublishing and archiving advance a shared database revision used by both endpoints for HTTP cache validation.

Indicative rates retain the original distance-weighted median calculation over filtered nearby valuations within an adaptive 0.5–10 km radius. Drawn shapes retain the original browser-only storage workflow and GeoJSON export.

On a new PostgreSQL installation, run the valuation migration, then `php artisan valuations:bootstrap` to transfer the previously public input files once. Optional `--grant-role=ID --actor=ID` grants valuation module access only to the chosen existing role. This command does not reset existing imports or publish subsequent edits. New web imports always require review and publication.

See [the admin guide](../../../docs/valuation-map-admin-guide.md) for adding more data, supported formats and permissions.

The supplied Leaflet 1.9.4 and Leaflet.draw 1.0.4 libraries retain their original copyright notices. Basemap tiles are requested from OpenStreetMap or Esri; the application does not prefetch tiles.
