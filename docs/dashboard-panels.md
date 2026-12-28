# Shared dashboard list panels

Admin and member list pages use the Roles layout through
`public/main/css/dashboard-panels.css` and
`public/main/js/dashboard-panels.js`, loaded by both dashboard layouts.

The primary panel has `dcx-list-panel`, its heading and existing page actions
have `dcx-list-heading`, and server-rendered pagination has `dcx-list-footer`.
Headings and actions are placed inside the existing panel in the Blade view;
the JavaScript does not reconstruct them or change their handlers.

The panel fills the available workspace width and its height follows its
content. Short and empty tables do not stretch to the viewport height.
Existing DataTables controls remain in their original wrapper, with the shared
footer directly below the rows and a consistent 20px gap. Longer tables expand
naturally. The table bottom border is retained, and the extra border above the
DataTables pagination footer is removed so there is only one separator. Bootstrap
grid shells and extra table wrapper padding are normalized only around these
explicitly marked primary list panels.

Coverage includes the admin management lists, appointments, Geo Locations,
valuation records, boundaries, imports, review and publication queues, and
member rentals, subscriptions, appointments, valuations and Wishlist.
Create/edit forms, dashboard statistics, permissions, data queries, filters,
submission flows, and row actions retain their existing implementation.

Validation:

- Browser checks on all 26 list URLs at 390px; no horizontal table overflow.
- Desktop checks at 1600px, including the reference Testimonials page.
- Search, sorting, All entries, footer placement, and action menu checks.
- Original table markup and page scripts compared against backups in all 24
  changed list views (some views serve multiple URLs).
- 60 regression tests passed with 3521 assertions.

Content-height follow-up: browser checks on Testimonials, Roles and an empty
member appointments table confirmed a zero panel minimum height, a 20px footer
gap, and one footer separator. Testimonials filtering also shrank the panel
when no records matched. At 390px the checked admin/member pages retained their
responsive layouts without horizontal overflow. This follow-up changes CSS
only; page scripts and business operations are unchanged.

Preview requests used isolated sessions and rolled back database transactions;
no existing accounts or records were changed during the visual review.

Global compact-table follow-up: all 26 admin/member list URLs were checked at
1600px and 390px. Primary list panels use content height, table borders provide
the upper separator, and both DataTables and native pagination footer borders
are zero. The checked pages had no horizontal overflow. Mixed edit pages with
embedded tables also use content height. Form submissions, sorting, filtering,
page sizes and pagination handlers were not changed by the styling update.
