# Admin permissions

Add Role and Edit Role use one permission card for each configurable sidebar menu. Cards show only supported actions, their count, an All actions toggle and a selected count. The 17 menu cards follow the sidebar's Workspace, Property Settings and Settings order, without visible group headings or menu descriptions. Dashboard, My Profile and notifications need no separate permission.

`config/admin_navigation.php` supplies the display order to both the sidebar and the shared Add/Edit Role editor, so menu order changes apply to both together. Sidebar access guards and permission storage remain unchanged.

| Menu / feature | Supported business actions |
| --- | --- |
| Land Price Map | View, Create, Update, Delete (archive), Submit for review, Restore, Download CSV template, Import data, Approve, Reject, Approve batch, Publish, Unpublish, Publish batch |
| Manage User | View, Block, Unblock, Change password |
| Manage Admin | View, Create, Block, Unblock, Change password |
| Subscriptions | View, Activate, Deactivate, Mark expired, Mark failed |
| Payments | View, Approve, Reject |
| Plans | View, Create, Update, Activate, Deactivate, Delete |
| Property rentals, Other Rentals | View, Create, Update, Remove listing file, Feature, Unfeature, Verify, Reject, Delete |
| Amenities, Rental Types, Other Rental Types, Contract Type, Testimonials, Roles | View, Create, Update, Delete |
| Settings | View, Update |
| Geo Locations (all four location levels) | View, Create, Update |
| Appointments | View (including messages) |

The existing DataTables additionally expose separate Export Excel, Export CSV, Export PDF, Print and Copy permissions; Payments has no CSV export button. Menus without an export feature do not display export permissions. These actions control the existing client-side export controls; View still supplies the table's row data. Member table exports retain their existing behavior.

Import data uses the existing CSV, JSON, KML and GeoJSON importer. XLS/XLSX import does not exist and is not advertised as a permission. No new import/export business operation is introduced.

`config/admin_permissions.php` maps existing named routes to individual actions and identifies client-side export actions. `App\Support\AdminAccess` is shared by middleware, sidebar, button controls and the editor. View is required for the module's other actions. Protected routes must be mapped; an unmapped route is denied. Table search, sorting and pagination continue to use View. Dashboard statistics and revenue use their existing module View permissions.

Checked actions remain stored in `roles.permissions` as `module.action`. The editor sends `permission_schema=2`, and saving adds the internal `@actions:v2` marker. This makes each selected button independent. It does not change database schema or automatically save any existing role.

Old roles without this marker keep their original coarse CRUD access, including special buttons previously covered by Update and table exports previously covered by View. `legacy_actions` records those mappings. Existing `Manage …` values retain full access to the supported module actions; the old Manage Provinces grant still covers all four location levels. Opening an old role expands its effective permissions into the checkboxes. Saving through the new editor stores that explicit selection and the marker, so unchecking a special button then removes only that action. Existing API requests without the editor schema retain their old storage behavior.

Geo Locations has one card and three visible actions, rather than four separate cards. Each action controls the corresponding province, district, commune and village permissions. Hidden checked inputs retain the existing per-level storage keys and route checks. Partially granted actions show an indeterminate checkbox and explanation; leaving them unchanged preserves the exact level access when saving. Selecting an action explicitly applies it to all four levels. The combined card, View dependency, All actions and Clear all were verified on desktop and 390px. The follow-up permission and Geo Locations suite passed 28 tests with 3,600 assertions.

Land Price Map likewise has one card rather than separate Valuations, Boundaries, Imports, Review and Publication cards. Its 14 visible actions map to the 24 existing feature permissions. Partial selections keep their precise feature access when saved unchanged. Selecting an action adds View only for the features that support that action: Approve, for example, adds review access without granting publication or boundary access. A two-way label comparison verifies that every card corresponds to a sidebar menu and vice versa (excluding the always-available Dashboard). The sidebar-only follow-up passed 37 tests with 3,786 assertions, plus desktop/mobile checks for scoped action selection, Select all and Clear all. No business routes or workflows were removed.

Admin rental gallery controls use the existing admin file endpoints and hide saved-file removal without its permission. The Other Rentals file handler initializes its gallery before checking membership. No gallery file was deleted during verification.

Validation: 55 regression tests passed with 4,135 assertions. In addition, 1,750 combinations of old CRUD grants and protected routes retained their original access. Browser checks covered Add/Edit Role at desktop and 390px, All actions, Select all, Clear all, View dependencies, Excel-only export and read-only tables. All 19 admin export configurations retain their original button options and ordering. Real roles were not saved during preview; temporary test records are rolled back. Run the permission, sidebar, Geo Locations, valuation, membership and rental feature tests for regression coverage.

The document Downloads feature has been retired: admin management and member viewing routes, pages, menus, permissions and membership options are removed. Existing document records/files and the legacy database column are retained; existing plan prices and rental limits are not modified.

Affiliate Services has also been retired: management/viewing pages and routes, permission options, controller/model code, homepage queries and membership controls are removed. Existing affiliate records, logo files and the legacy plan column are retained without schema or price changes.

Manage Pages has been retired. Public About, Contact, Terms and Privacy use code templates; the admin page editor, management routes and permission options are removed. Historical page rows remain untouched. See `docs/static-pages.md`.
