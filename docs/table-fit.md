# Dashboard table layout

The admin and member layouts load `public/main/css/table-fit.css` and
`public/main/js/table-fit.js`. These assets change table presentation only.

- Tables use the available container width and wrap long content.
- Narrow containers show each record as a labeled card. All fields, images,
  forms, links, and action menus remain in the original DOM.
- DataTables headers remain available as sorting controls in card layouts.
- DataTables draws refresh field labels without reinitializing the table.
- Existing search, exports, ordering, page sizes, and pagination are retained.
- Appointment tables and the permissions matrix retain their dedicated
  responsive layouts. Wishlist tables use the shared layout to cover tablet
  widths as well as phones.
- No controllers, models, queries, routes, or database fields are changed.

Card breakpoints use the table container, rather than the browser width:
1–4 columns at 640px, 5–7 columns at 850px, and 8 or more columns at 1100px.
This accommodates an expanded or collapsed dashboard sidebar.

## Validation

- Browser checks at 390px across the admin and member list pages, including
  Geo Locations, valuation lists, Wishlist, appointments, and permissions.
- Desktop checks at 1280px, plus the dense subscriptions table at 1920px.
- Rental and valuation action menus stay within the viewport.
- DataTables All, search, and keyboard sorting retain labels after redraw.
- Existing regression suite: 60 tests, 3521 assertions, no failures.
- JavaScript syntax checked with `node --check`.

Browser review used an isolated temporary preview with transactions rolled
back after each request. No existing accounts or records were edited.
