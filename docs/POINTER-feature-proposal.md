# DCx Real Estate: proposed upgrades using POINTER as a reference

## Recommendation for approval

Extend the existing Laravel website and admin dashboard. First complete launch readiness: approved property types and location data, real listings, working visitor actions, and consistent listing labels. Then prioritize valuation data management, property discovery, and inquiry follow-up. Reuse the current listings, map, favorites, appointments, memberships, payments, utilities fields, and permissions. Approve sales and developer-project features separately because they expand the current rental workflow.

This document is a proposal, not an implementation. No application code or database records were changed for this review.

## What was reviewed

- POINTER's public App Store description and preview screenshots.
- POINTER's public website: interactive search/filter/sort/map/pagination, a property detail gallery, agent filtering/profile navigation, Khmer language switching, a project-to-unit journey, a loan calculation input change, and a mobile web menu/contact layout.
- DCx's running public homepage, property listings, valuation map/filtering, authenticated admin dashboard, rental management/create entry, appointments, and permission form, without saving records.
- The current DCx routes, models, templates, valuation-map documentation, and permission catalog.

The native app was not installed or tested through authenticated flows. Access to iPhone Mirroring was not approved by the computer-use system, so the interactive POINTER tests covered its public website, including a mobile-size web layout. POINTER's private admin dashboard was not inspected. All backend modules below are recommendations for DCx, not claims about POINTER's internal system. DCx CRUD writes and permission enforcement were not executed in this review. See the [Khmer test and gap report](POINTER-testing-and-gap-review-km.md) for the distinction between tested, observed, blocked and unverified items.

## Launch-readiness findings from the running project

The follow-up session was recorded on 20 December 2026 (UTC). At that time:

- `/properties` displayed nine demo cards. Clicking the first View Details did not navigate. The source confirms a fallback whenever the result collection is empty and `javascript:void(0)` actions on demo cards. This also affects a search with no matches; a production empty state should explain that no records match instead of offering demo results.
- Admin Manage Rentals showed no properties. Add Rental had no selectable property type and Next was disabled. Populate approved master data through the existing tools before validating a real listing journey; do not invent client inventory.
- The rental card template hardcodes For Sale even for its real-record branch, whereas the detail template hardcodes FOR RENT. Correct the current rental labels; a genuine sale/rent capability is a separate scope decision.
- Homepage tabs display Buy/Rent/Sell, but the reviewed search implementation does not use `listing_mode` as a transaction-purpose filter. The presence of the tabs is not proof of sale support.
- The homepage/page titles still expose Laravel metadata, footer branding differs, app download buttons point to generic stores, and footer legal links point to `#`. Connect existing approved content/routes and company details before launch. Replace sample statistics and offers with approved facts.
- The public valuation map loaded 21,702 records and 4,201 reference boundaries. Selecting 2026 returned 418 records; Reset restored the full dataset. Reuse this functioning module.
- Electricity/water/parking/management fields already exist in the source. Improve their presentation and data completeness; do not fund a duplicate utilities module.

These are findings for approval, not fixes applied during this review. Existing working record-detail routes and workflows should be retained.

## Reference features and evidence

| Evidence | Observed or advertised feature | Implication for DCx |
| --- | --- | --- |
| [App Store description and previews](https://apps.apple.com/kh/app/pointer-cambodia-real-estate/id1475436202) | Advertises buying, selling, renting, AI estimates, and loan/affordability tools. Preview screens show property specifications, project details, filters, map switching, favorites, and a prominent Contact action. | Prioritize clear discovery and contact. Valuation quality needs its own data work; a visual redesign cannot provide an AI valuation service. |
| [Public search](https://www.pointerasia.com/en/property-for-sale) | Location, type, price, bedroom/bathroom and verification filters; sorting and grid/map switching. | Improve the existing DCx search experience rather than rebuilding filters that already exist. |
| [Public rental detail](https://www.pointerasia.com/en/property/condo-phnom-penh-mean-chey-5212) | Gallery thumbnail selection worked; utilities/service charges and a contact form were visible. | Reuse DCx's existing detail and utilities fields. Inquiries were not submitted. Share export was attempted but a completed PDF was not confirmed. |
| [Agent directory](https://www.pointerasia.com/en/agent) | Agents can be discovered by location, language and expertise. | Extend existing user/agent contacts into a searchable directory if the business has an agent team. |
| [Project and unit details](https://www.pointerasia.com/en/projects/phnom-penh/borey-courtyard-PB-000963/Landed-Property-PB-000963-132223) | Navigating from project to unit worked. Changing the calculator interest input changed its monthly result. A mobile web layout exposed a bottom contact bar. | Project/unit management and an optional sales calculator are concrete feature references. Calculator behavior was sampled, not exhaustively validated. |

POINTER's advertised valuation accuracy was not independently assessed. Saved-search alerts, property comparison, and the CRM design below are our recommendations; their availability in POINTER's native app was not confirmed.

## Existing DCx features to reuse

- Property listings, filters, grid/list/map modes, galleries, contact information, and favorites.
- Appointments, member accounts, subscriptions, payment administration, notifications, and English/Khmer support.
- Admin listing verification actions, categories, locations, CMS pages, roles, and action permissions.
- Dashboard totals, revenue reporting, listing views, and impression counters.
- The public land-price map, filters, comparable-record estimates, polygon drawing, and GeoJSON export.

Relevant source: [routes](../routes/web.php), [property detail](../resources/views/main/property.blade.php), [property model](../app/Models/Property.php), [permissions](../config/admin_permissions.php), and [valuation documentation](../resources/data/valuation-map/README.md).

The valuation map currently serves files containing 21,702 supplied records and 4,201 reference polygons. Records are separate from rental listings and are not managed through the application database. Its estimates use nearby records and distance-weighted medians; this is not a trained AI model. Counts do not establish unique verified transactions, and the polygons are not verified cadastral boundaries.

## Proposed module roadmap

P0 means readiness before adding modules; P1 means the first module release; P2 means a later release after P1 is used. Effort is relative, not a quotation or delivery commitment.

| Module | Current position | Frontend work | Admin/backend work | Priority / effort |
| --- | --- | --- | --- | --- |
| Launch readiness and real inventory | Current public results are demo fallback; Add Rental lacks selectable types. | Clear empty states, genuine listing links, rental labels/price units, company metadata, working legal links and approved app links/content. | Configure approved types/locations/amenities; load actual inventory using existing tools; verify publication, detail, favorite and appointment journeys. | P0 / Medium, depending on supplied data |
| Valuation data management | Public file-backed map exists; no database editor/import workflow found. | Keep public access. Show source date, comparable records, coverage, and estimate basis clearly. Add optional saved reports later. | Stage imports, validate coordinates/types/units, flag duplicates, record source/version, review and publish datasets, retain change history, and update the public feed. | P1 / Large |
| Search and map discovery | Basic filters and view switching exist. | Mobile filter drawer; filters retained in shareable URLs; synchronized results and map; landmark search and optional location/radius search. | Improve coordinate quality; curate landmarks; validate search fields and indexes; monitor slow queries. | P1 / Medium–large |
| Leads and viewings | Contact email and appointments exist; no tracked inquiry pipeline found. | Reuse Contact and Request Viewing actions. Give clear submission confirmation and, where appropriate, request status. | Inquiry inbox, assigned staff, notes, follow-up dates, viewing status, and stages such as New, Contacted, Viewing, Negotiation, Won/Lost. Keep existing submissions working. | P1 / Medium–large |
| Listing verification and freshness | Verify/reject actions already exist. | Explain verified status; show availability and last-confirmed dates consistently. | Extend the existing review with reviewer/date/reason and private evidence. Add reminders to reconfirm stale listings. A badge must reflect a real review. | P1 / Medium |
| Sale/rent listing purpose | Property detail currently displays FOR RENT; no dedicated transaction-purpose field found. | If sales are approved, distinguish Sale, Rent and relevant Lease options; show total, monthly and per-area units correctly. | Extend existing listing fields, forms and search; map existing rental records safely. Do not reinterpret contract-type fields or rename original functions. | P1 foundation **only if sales are in scope** / Large |
| Agent directory and profiles | Agent/owner accounts and listing contact cards exist. | Search agents by service area, language and specialty; show their listings and contact options. | Extend existing users with profile review, service areas, specialties, languages and listing/lead assignment. | P2 / Medium |
| Projects, developers and units | Some unit/variation fields exist; no dedicated project/developer module found. | Project pages, floor plans, construction/completion information, brochures and available units. | Developer/project CRUD; link existing listings and units; manage availability, media and publication. | P2, if selling developer inventory / Large |
| Budget tools | No mortgage/affordability tool found; an area calculator is a different feature. | Loan/payment estimates for sales, or rent/deposit budgeting for a rental-only site. Explain assumptions and allow inputs. | Manage dated assumptions and explanatory content. A calculated estimate must not imply bank approval. | P2, optional small addition / Small–medium |
| Saved searches and alerts | Favorites already exist. | Save filter conditions and opt into relevant new-listing or price-change alerts; retain existing favorites. | Persist subscriptions; notification preferences, scheduled delivery, unsubscribe and delivery visibility. | P2 / Medium |
| Analytics and comparison | Basic counters and revenue reporting exist. | Optional side-by-side listing comparison; curated area insights when data supports them. | Extend reporting with lead conversion, response times, listing freshness, agent performance and valuation coverage. Keep asking prices, valuations and completed transactions distinct. | P2 / Medium–large |

## UI direction

Keep the client's branding and English/Khmer support. Make mobile search and the map prominent; use consistent property cards, visible price units, readable specifications, good galleries, clear empty/loading states, and a sticky Contact/Request Viewing action on property details. Hover effects should also work through keyboard focus and touch controls.

For admin pages, retain the table-first layout with separate Create pages. Use consistent filters, status badges, row actions, validation, and responsive content width. New modules should use the existing permission system and appear only for authorized staff.

Suggested sidebar additions are **Leads & Viewings** and **Valuation Data** first, followed by **Agents**, **Projects & Units**, and enhanced **Reports** when their scope is approved. Keep existing payments, subscriptions, settings and roles.

## Permissions for proposed modules

| Area | Recommended access |
| --- | --- |
| Leads/viewings | View assigned records or team records as appropriate; create/update follow-ups; restrict deletion or use archive. |
| Valuation data | View, create/import, update/review, and archive. Publishing/importing deserve explicit authorization if the role system is extended beyond baseline CRUD. |
| Agent profiles | View, create/update, approve or deactivate; reuse existing account rules. |
| Projects/units | View/create/update/archive; prevent deleting records referenced by listings or inquiries. |
| Reports | View; decide separately whether sensitive exports require additional permission. |
| Calculator/alert settings | View/update; no artificial Create/Delete buttons for settings that do not need those operations. |

Enforce permissions on server routes and record access as well as visible buttons. The existing catalog supports View/Create/Update/Delete where business operations exist. New publish, assignment-scope or export-specific controls would be additional work, not functionality already provided by the current matrix.

## Delivery sequence and acceptance

1. **Agree the business scope.** Decide rental-only versus sale/rent, primary cities, valuation-data ownership and update responsibility. Establish current inquiry and listing metrics.
2. **Complete P0.** Configure approved master data and real inventory. A published listing must open its actual detail, show the correct purpose and units, and use working contact/favorite actions. A no-match search must show a truthful empty state. Fix placeholder metadata/links without replacing business functions.
3. **Deliver P1.** Valuation import/review/publication, search/map improvements, tracked inquiries/viewings, and verification/freshness. Include transaction purpose only if sales are approved.
4. **Validate with staff and visitors.** Existing rental submissions, favorites, appointments, memberships and payments still work. Staff can assign and track a new inquiry. An approved valuation import updates the public map and exposes its source/date; rejected data is not published. Permissions prevent unauthorized operations.
5. **Choose P2 using evidence.** Add agents, developer projects, alerts and analytics based on actual inventory and staff needs. Add budget tools when useful to the chosen audience.
6. **Evaluate advanced valuation separately.** A calibrated model or licensed provider requires an agreed source, coverage, independent validation and operating budget. Do not assume access to POINTER's model, API or proprietary records. Native mobile apps can be a later decision after the web workflow is proven.

New backend modules require additive application/data changes. They cannot be delivered purely through CSS. Preserve the client's existing function names and behavior; make workflow extensions explicit and reviewable. No replacement of the application or unapproved import of another service's listings is proposed.

## Decisions to take to the boss

- Are we a rental platform, a sale-and-rental platform, a valuation service, or a combination? Which is the first-release priority?
- Who owns the valuation records, confirms their meaning and accuracy, and approves updates?
- Which cities, property categories and agent teams will be supported first?
- Does the company have developer inventory to justify Projects & Units?
- Who handles incoming leads, what response time is expected, and which staff may see each record?
- What budget is available for development, hosting, maps/geocoding, notification delivery and any licensed data?

## Copy-ready proposal

> We propose upgrading our existing DCx platform using POINTER's public property-discovery experience as a reference. First, complete real inventory and working visitor actions so the site is ready for actual use. Then improve search/maps, provide an admin workflow for our valuation data, and track customer inquiries and viewings. We will reuse our current listings, utilities fields, favorites, memberships, payments and permissions. Agent profiles, developer projects and saved-search alerts can follow according to business priorities. Sales support and AI valuation require separate scope and data decisions. Existing function names and working client workflows will be preserved while agreed new capabilities are added.
