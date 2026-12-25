# Geo Locations

`/admin/geo-locations` combines the four geographic directories into one searchable, paginated hierarchy. Type and province/district/commune/village filters read the existing tables. Per-level View, Create and Update permissions control the list and forms. Create New opens one Candidate-style form with English/Khmer names, code, type and a searchable immediate-parent selector. Districts require a province; communes require a district; villages require a commune. New codes use 2/4/6/8 digits, are left-padded when needed, and must begin with the parent code. Province images remain optional. Existing record IDs, codes and parents stay fixed on edit; names and province images can be updated without rewriting rental or valuation references.

No schema migration or existing location-code/ID rewrite is required. The unified directory queries `provinces`, `districts`, `communes` and `villages`; the posting forms continue using their original cascading endpoints.

Candidate's `geo_locations` data was exported through a read-only connection to its existing database. The geographic-only snapshot is `resources/data/candidate-geolocations.json`. Import results and its checksum are in `docs/candidate-geo-import-report.json`.

The merge matched locations by code, copied English and Khmer names, and added missing active locations with their existing parent hierarchy. Existing province images, rental references and legacy locations were retained. Seven inactive Candidate entries were excluded. Resulting counts:

| Level | Count | Added | Legacy entries retained |
| --- | ---: | ---: | ---: |
| Provinces | 25 | 0 | 0 |
| Districts | 211 | 8 | 1 |
| Communes | 1,706 | 60 | 52 |
| Villages | 15,185 | 815 | 646 |

The snapshot and merge report above are retained as migration history. Candidate is not queried at runtime. Routine changes use the create/edit forms. Excel template downloads, upload endpoints and import pages have been removed; their GET/POST URLs return 404. Old per-level directory links redirect to the unified filtered list, and the old province-edit URL opens the new form.

The separate Google Maps `REQUEST_DENIED` error is an API authorization/configuration problem. Geographic data imports do not grant access to Google's geocoding service.

The parent selector searches names, Khmer names and codes with paginated results (50 per page). All new entries immediately become available through the existing `/get-districts/{code}`, `/get-communes/{code}` and `/get-villages/{code}` endpoints. Tests use transaction fixtures and isolated upload directories; no real geography is changed during verification.
