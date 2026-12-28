# Valuation map: adding and publishing data

The map now reads PostgreSQL through the existing public endpoints. Its design, routes and calculation engine are retained. The original 21,702 valuation rows (including duplicate source entries and original text) and 4,201 usable reference boundaries were transferred, retaining their existing public visibility. Rental listings and their workflow remain separate.

Admin sidebar: **Land Price Map** is the single entry for all five valuation tools. The administrator workspace shows **Valuations**, **Boundaries**, and **Imports**, without a Review & publish dropdown. Submit, approve, and publish buttons are directly on each eligible table row, so ordinary records can complete the existing workflow without switching pages. Staff who cannot access both record lists retain direct tabs for their permitted review/publication queues. Unpublish and **Delete** are under **More actions**. Delete moves an item to **Trash**; **Restore** returns it as a private draft. Return for correction is no longer displayed in the UI. Each action still requires its original permission. Roles with access only to imports, boundaries, review, or publication enter their first permitted screen automatically; no additional access is granted.

## បន្ថែមកំណត់ត្រាមួយ

1. ចូល Admin → **Valuation Records** → **Create valuation**។
2. បញ្ចូល Property Type, Latitude, Longitude និងតម្លៃ USD/m²។ បញ្ចូលលេខករណី អាសយដ្ឋាន ឆ្នាំ ទំហំ m² និងតម្លៃវាយតម្លៃសរុប USD តាមទិន្នន័យដែលមាន។ ឆ្នាំមិនដឹង អាចទុកទទេ ឬ 0។ Form បង្កើត/កែ Valuation និង Boundary មិនតម្រូវឱ្យបញ្ចូល Source ទេ៖ កំណត់ត្រាថ្មីប្រើ `Admin entry` ដោយស្វ័យប្រវត្តិ ហើយការកែរក្សា Source ចាស់ដដែល។ Import នៅប្រើ Source name ដើម្បីរក្សាប្រភពឯកសារ។
3. ចុច **Save draft** ដើម្បីរក្សាទុកការងារ ឬ **Save & submit for review** ដើម្បីផ្ញើទៅអ្នកពិនិត្យ។
4. នៅតារាង **Valuations** ពិនិត្យកំណត់ត្រាដែលមាន Status = Pending Review រួចចុច **Approve review**។ បើខុស សូមកែតាម **Edit** ហើយ Submit ម្ដងទៀតមុន Approve។
5. នៅតារាងដដែល ចុច **Publish** លើកំណត់ត្រាដែលមាន Status = Reviewed។ ផែនទីនឹងប្រើទិន្នន័យថ្មីនៅពេលបើក ឬ Refresh។

URLs: [Records](http://127.0.0.1:8000/admin/valuations/records), [Create](http://127.0.0.1:8000/admin/valuations/records/create), [Review](http://127.0.0.1:8000/admin/valuation-review), [Publication](http://127.0.0.1:8000/admin/valuation-publication), [Public map](http://127.0.0.1:8000/land-price-map).

## បន្ថែមតាមឯកសារ

1. ចូល **Valuation Imports** → **Import data**។
2. ទាញយក **CSV template** ហើយបំពេញទិន្នន័យពិត។ ជ្រើស Valuation records ឬ Reference boundaries និងបញ្ចូល Source name។
3. Upload → **Validate & preview**។ បើមានកំហុស ប្រព័ន្ធរាយលេខជួរ និងមូលហេតុ; គ្មានកំណត់ត្រាពីឯកសារខុសត្រូវបាន Import ទេ។ កែឯកសាររួច Upload ម្ដងទៀត។
4. ពិនិត្យ Preview និងចំនួន received/accepted/duplicate។ ចុច **Import … as drafts**។ ការនាំចូលនេះមិន Publish ដោយស្វ័យប្រវត្តិទេ។
5. ចុច **Submit eligible drafts for review** → **Review this batch** → Filter បាច់នោះ → **Approve eligible items in batch**។
6. ចូល **Publish approved items** → Filter បាច់នោះ → **Publish eligible items in batch**។ អាចពិនិត្យ/Publish ម្ដងមួយកំណត់ត្រាបានដែរ។

URL: [Imports](http://127.0.0.1:8000/admin/valuation-imports).

### Formats

- Valuations: UTF-8 CSV; JSON array of named record objects; `{"records":[...]}`; or the existing `types` / `rows` JSON dataset format.
- Boundaries: `.kml`, `.geojson`, or `.json` containing a GeoJSON `FeatureCollection` of closed Polygon/MultiPolygon geometries. Coordinates use longitude, latitude order. Uploaded XML cannot load external entities or DTDs.
- Limit: 20 MB and 50,000 entries per file, also subject to PHP/web-server upload limits. Split larger files into batches. Bulk parsing uses a temporary per-request memory allowance, without editing the server's saved PHP configuration.
- The original `.html` and `.kmz` archive are not direct upload formats. Use the already extracted JSON/GeoJSON, CSV, or uncompressed KML. The supplied file named `.kmz.kml` is KML.

CSV header:

```csv
latitude,longitude,rate_usd_sqm,year,property_type,case_number,address,market_value_usd,land_area_sqm
```

Latitude, longitude, rate and property type are required; source is supplied in the upload form. Optional numeric values may be blank. Types can be added by entering a new approved property-type name; the public filter derives its options from published records. No source file edit is needed.

Exact duplicates in an import or already imported data are skipped by default, including previously archived matches. **Keep exact duplicate entries** deliberately retains them when preserving original source rows. Re-uploading an identical completed file is rejected. Case numbers alone never overwrite a record; use Edit to correct an existing valuation. Import batches retain source name, filename, SHA-256, creator, counts and timestamps.

## កែ លុបពីផែនទី និង Restore

- **Edit → Save draft:** កែតែ Amendment។ Public snapshot ចាស់នៅដដែលរហូតដល់ Review និង Publish កំណែថ្មី។ ការកែម្ដងទៀតនឹងដកការអនុម័តចាស់ចេញពី Amendment។
- **Unpublish:** ដកពីផែនទី ហើយត្រឡប់ទៅ Draft។ ត្រូវ Review ម្ដងទៀតមុន Publish។
- **Delete:** ជា Soft Delete ដែលដកពីបញ្ជីសកម្ម និងផែនទី ដោយរក្សាទិន្នន័យ និងប្រវត្តិក្នុង Database។ ចុច **Trash** ឬជ្រើស **Status = Deleted (Trash)** ដើម្បីមើល រួចចុច **Restore**។ ទិន្នន័យត្រឡប់មកជា Draft ដោយរក្សាព័ត៌មានដើម ហើយមិន Publish ដោយស្វ័យប្រវត្តិទេ។ គ្មានប៊ូតុងលុបអចិន្ត្រៃយ៍ ឬ Empty Trash ទេ។
- បើមានអ្នកកែ Record ដូចគ្នារួច ប្រព័ន្ធនឹងបដិសេធការរក្សាទុកពីទំព័រចាស់។ Reload ហើយពិនិត្យកំណែចុងក្រោយមុនកែបន្ត។
- នៅទំព័រ View មាន **Change history** បង្ហាញសកម្មភាព កាលបរិច្ឆេទ អ្នកធ្វើ Status កំណែ និងតារាងព័ត៌មានដែលបានផ្លាស់ប្ដូរ ជំនួស JSON។ ប្រវត្តិក្នុង Database និង Public snapshot សម្រាប់ Frontend Map រក្សាដដែល។

## សិទ្ធិបុគ្គលិក

Use the existing **Roles & Permissions** page:

| Module | Permissions |
| --- | --- |
| Valuation records / Valuation boundaries | View, Create, Update, Delete. Delete moves an item to Trash with soft deletion; Update includes submit and restore. |
| Valuation imports | View lists/previews/template; Create stages and commits drafts; Update submits batches. |
| Valuation review | View the queue; Update approves submitted records. The existing correction endpoint remains for compatibility, but is not displayed in the UI. |
| Valuation publication | View the queue; Update publishes approved versions or unpublishes public records. |

View is required for the module's other actions. Permissions are checked on server routes and hidden in the UI when unavailable. The initial existing Local Administrator role received all five valuation modules; other roles were not automatically expanded. A person can hold both review and publish permissions, or the company can assign them separately.

## Technical notes and scope

- Existing `ValuationMapController::index`, `data`, `parcels`, and private `dataset` names and public route names remain. The JSON response contract still uses `types`, nine-column `rows`, `meta`, and a separate GeoJSON FeatureCollection, so the map's original calculation and drawing workflow are retained.
- Sources are read from published data, including the source attribution in each valuation popup. Additional metadata maps each row to its source without changing the original nine-column row format.
- Database tables: `valuation_records`, `valuation_boundaries`, `valuation_imports`, `valuation_state`, `valuation_events`. Draft and published snapshots are stored separately. A shared revision drives ETags; clients must revalidate rather than use the old one-hour cache policy.
- Data updates appear on the next map load/refresh. The module does not subscribe to an external market-price feed. It uses the records staff import and publish.
- **My shapes** remains saved in the visitor's browser, as before; account-based saved reports/PDF export is a separate possible extension. Reference geometries remain labeled as reference boundaries, not verified cadastral ownership.
- No trained AI model or changed estimation algorithm was introduced.

Fresh-install transfer (PostgreSQL configured):

```sh
php artisan migrate --path=database/migrations/2026_12_20_000000_create_valuation_management_tables.php
php artisan valuations:bootstrap --grant-role=EXISTING_ROLE_ID --actor=EXISTING_ADMIN_ID
```

The transfer is for the previously public bundled files only. It retains original duplicates and visibility; it does not reset an existing import or publish subsequent web imports. Permission options apply only to the explicitly named role. Routine additions use Admin, not this command.

Validation:

```sh
php -d memory_limit=512M vendor/bin/phpunit tests/Feature/ValuationMapTest.php tests/Feature/ValuationManagementTest.php tests/Feature/AdminPermissionsTest.php
node --test tests/valuation-map-engine.test.cjs
```

Database-backed fixture writes are wrapped in transactions and rolled back. Do not run `migrate:fresh` against client data.

## Dynamic public map filters

Year and property-type choices are derived from the current published valuation tuples. Each option shows its matching record count. Year choices respect search, type and rate constraints; type choices respect search, year and rate constraints. Each dropdown excludes its own selection when computing alternatives. Unknown year appears only when matching year-zero records exist. A selected option with no matches remains visible with a zero count so another constraint does not silently erase the user's selection.

The displayed available rate range follows search, year and type, while the entered minimum/maximum continue to filter records using the existing rules. Rental pins retain their separate visibility and asking-price behavior.

The published valuation feed revalidates every 60 seconds, when the page regains focus/visibility, and when Refresh is clicked. Changed revisions rebuild filter choices and counts. Selected property types are preserved by name when indices shift; a removed type resets to All types with a notice. Refresh retains the map viewport and saved shapes. Reset clears constraints and restores all published choices. Publication/review rules, stored rates and valuation calculations remain unchanged.
