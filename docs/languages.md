# English and Khmer interface

The existing session language selector uses `en` and `km`. UI labels are translated through Laravel `__()`, with matching English/Khmer JSON catalogs and the existing namespaced language files. The Khmer contents catalog now includes every English contents key. Page headings, navigation, buttons, filters, table controls, permission labels, form labels, validation messages, and confirmation prompts use the selected language.

`shared.ui-language` sends only the client strings needed by presentation scripts through `window.dcxT`. `shared.table-language` supplies DataTables language defaults before each page initializes its table. Keep the client key list synchronized when adding JavaScript messages.

Saved listing names, addresses, imported source names, review notes, account names, and other user content are displayed as entered. Brands and technical identifiers can remain in Latin text. Translation does not change database records, route names, form field names or values, status codes, permission keys, GeoJSON types, or saved drawing/export formats. Existing English-language pages retain their labels.

Use `__('Visible text')` for new static labels, or a namespaced key in both language files. Escape translated text in HTML and use `@js(__('Visible text'))` in inline scripts. In external scripts, use `window.dcxT` and HTML-escape strings inserted into markup. Do not translate selectors, submitted values, geometry types, or other program identifiers.

Verification includes catalog key parity, Khmer dashboard/menu headings, both valuation list/form variants, permission/editor rendering and checks that status option values remain unchanged when switching languages. Read-only browser previews check the Khmer sidebar, valuation controls, permission counts, table search/export/pagination and public map labels.
