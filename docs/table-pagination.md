# Dashboard table pagination

Both dashboard layouts load `public/main/js/table-pagination.js` and `public/main/css/table-pagination.css`.

The shared enhancement moves each existing DataTable's results, entry selector, and pagination into a footer. Desktop footers show the results on the left, the selector in the center, and pagination on the right. Narrow footers stack the controls without clipping them.

The script moves the original controls, preserving their handlers. It does not initialize tables, change their default page lengths, alter their order or filters, or change backend queries. It adds an `All` option (`-1`) if missing, using DataTables' existing length-change handler. Existing appointment footers are reused. Reinitializing a table recreates one footer and one selector.

This applies to the 23 existing admin and user view templates that initialize DataTables, including list tables embedded in edit pages. Separate server-paginated views such as Geo Locations, valuation lists, and Wishlist retain their existing pagination controls.
