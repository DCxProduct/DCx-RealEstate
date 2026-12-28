# Shared create and edit UI

Both dashboard layouts load `public/main/css/dashboard-forms.css`. The
existing `dashboard-panels.js` also measures the viewport space for explicitly
marked `dcx-form-panel` sections.

The shared frame matches the Roles list panel: workspace width, rounded white
panel, consistent heading, navigation link, spacing, field borders, and button
sizes. Short forms fill the remaining viewport; long forms expand normally.
Existing field groups and rental wizard steps remain inside the frame.

Classes:

- `dcx-form-panel`: the outer create/edit panel.
- `dcx-form-heading`: the existing title/introduction and navigation link.
- `dcx-form-content`: the original page body and forms.
- `dcx-form-section`: existing section cards, visually integrated into the frame.

Coverage: 34 active Blade views for admin creation, category settings, roles,
plans, profiles, Geo Locations, valuations, imports, settings, and admin/member
rental category selection and create/edit forms. Old unused rental templates,
authentication pages, and checkout pages are unchanged.

Only presentation markup and styles change. Original form/input/select/
textarea/button tags were compared against backups for all 34 views. Form
actions, methods, enctype, names, IDs, values, required/disabled/readonly flags,
CSRF/version fields, validation, permissions, and page scripts are preserved.
No controllers, routes, models, schemas, or save handlers change.

Validation:

- 61 regression tests passed, with 3499 assertions, covering form rendering,
  rental location forms, profile updates, permissions, membership, Geo Locations,
  and valuations.
- 43 existing create/edit/selection URLs checked at 390px; no horizontal overflow.
- Desktop review of create/edit pages, rental wizard layouts, both profiles,
  and valuation forms at 1280px/1600px.
- Parent selector opened and returned its existing 25 province options.
- Rental wizard step visibility and map containers remain intact.
- JavaScript syntax check passed for the shared panel script.

Visual review used isolated preview sessions and rolled back transactions;
no forms were submitted and no existing accounts or listings were edited.
