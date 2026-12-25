# Admin UI and frontend data audit

The 24 current admin sidebar destinations render successfully with the shared admin layout. The five valuation entries are consolidated into one **Land Price Map** entry, with the existing tools accessible inside the workspace. The regression test follows those workspace links and linked create pages, and checks that buttons have names and action links have visible labels. Table menus display **Actions** or **More actions**. Modal dismissal and dynamic unit/bot removal controls display **Close**, **Cancel**, or **Remove**. Existing routes, form actions, input names and permission checks are retained.

## Verification

- After consolidating valuation navigation: `AdminSidebarUiTest`, `AdminPermissionsTest`, and `ValuationManagementTest`: **16 tests, 2,819 assertions passed**. Navigation also works for roles restricted to one valuation module. Direct row buttons retain the separate submit, review and publication actions; there is no automatic approval or publication.
- `FrontendDataBindingTest`, the homepage smoke test, `AdminSidebarUiTest`, `AdminPermissionsTest`, `ValuationManagementTest`, and `ValuationMapTest`: **26 tests, 2,828 assertions passed**. PHPUnit reports one existing configuration deprecation.
- Blade view compilation and whitespace checks pass.
- Shared button components were visually checked, including readable colours and the Actions dropdown. The normal admin browser session had expired, so the full sidebar audit used authenticated application test requests rather than browser clicks through each page.
- The public map loaded **21,702 valuations** and **4,201 reference boundaries** from the published dataset.
- Test records are rolled back; no client records are edited by this UI audit.

## Frontend connections using the existing backend

The frontend now uses the existing records, Settings, and Localization Settings. No backend menu, route, named production function, or database table was added for this work.

| Existing admin control | Frontend connection |
| --- | --- |
| Manage Rentals / Other Rentals | Real listings, search results, prices, media and details. Empty results show zero and an empty-state message; demo listings were removed. Listing features read the existing lowercase `info` column. |
| Property Types / Other Rental Types / Amenities / Contract Types | Existing categories, filters and listing details continue to use their database records. |
| Provinces / Districts / Communes / Villages | Existing location data continues to drive search and listing addresses. The Other Rental menu's location entries now use provinces from the database. |
| Settings: Header Image and Banner Image | Homepage banner images. Existing design artwork remains the default when no images are configured. |
| Settings: Ad Image | Homepage promotional background. |
| Settings: Header Logo, Footer Logo, Footer Image, App Image | Corresponding frontend media. Existing decorative defaults are retained where needed. |
| Settings: Support Email, Business Address, WhatsApp | Contact page, contact map and footer details. Enquiries use the configured support email through the existing mail handler; missing configuration does not show invented contact details or pretend to send a message. |
| Settings: Number of Properties per Page | Property and other-rental pagination, including searches. |
| Settings: Verified Property Settings | Existing visibility rule. The checkbox now submits its existing setting name correctly. |
| Localization Settings: `frontend_offer_*`, `frontend_app_*`, `frontend_service_*`, other `frontend_*` rows | Homepage and promotional copy, empty-state text and optional app URLs. App URLs require HTTPS; empty URLs hide download buttons rather than sending visitors to generic store pages. Enter the real app links for each language to display them. |
| Manage Testimonials | Real names, titles, images and feedback appear in the existing homepage feedback area. No fabricated star rating or sample review is shown. |
| Existing Pages | Published `/pages/{slug}` renders stored page content instead of debug output. Terms/privacy footer links use their existing routes. No hidden sidebar menu was enabled. |
| Valuation Records / Boundaries / Imports / Review / Publication | Existing PostgreSQL publication workflow is preserved. Only published snapshots are public. |

Homepage statistics use real counts: visible admin property listings, registered members, visible admin other-rental listings and active plans. Zero stays zero. Claims about years of experience, discounts and round-the-clock support were replaced with editable neutral copy.

The previous newsletter prototype had no subscription backend. Its existing strip now points to the existing Contact page; no newsletter system was added.

Map calculations and exports continue to use published records in the browser. Visitors' personal drawn shapes remain in browser storage, as in the existing workflow; account-synced map projects were not introduced.

## Data-binding verification

`FrontendDataBindingTest` verifies empty results, listing updates, real feature values, visibility filtering, configured pagination, media/settings, testimonials, localized copy, real counts, optional app links, mocked contact mail, published page content and legal links. Together with the existing admin/valuation checks and homepage smoke test: **26 tests, 2,828 assertions passed**. Test changes are rolled back and no real email is sent.

## Property creation verification

The creation regression submits five real JPEG uploads through the existing `admin.submit-rental` endpoint, selects the third image as cover, and verifies `TEST Card Verification` at 1,234.56. The admin row and frontend card reference the exact same saved cover file, and the name and price match. The test exposed rounding to whole currency units on frontend property prices; property price views now retain two decimal places. This is a display-format correction only.

The test uses a database transaction and an isolated upload directory, with file cleanup in `finally`. It does not leave a test listing, role, account, category, location, or image in the live application. This verification uses authenticated application test requests, not a signed-in browser wizard session.
