/* Responsive presentation only: preserve table nodes, controls, data, and handlers. */
(() => {
    'use strict';
    const root = document.querySelector('#admin-content, #member-content');
    if (!root || !document.body.matches('.dcx-admin, .dcx-ui-member')) return;
    const $ = window.jQuery;
    const isDataTable = table => !!$?.fn.dataTable?.isDataTable(table);
    const regions = new WeakMap();
    const states = new WeakMap();
    const updateLayout = table => {
        const state = states.get(table);
        if (!state || !table.isConnected) return;
        const threshold = state.columns >= 8 ? 1100 : state.columns >= 5 ? 850 : 640;
        table.classList.toggle('dcx-table-cards', state.region.clientWidth <= threshold);
    };
    const observer = typeof ResizeObserver === 'function' ? new ResizeObserver(entries => {
        entries.forEach(entry => regions.get(entry.target)?.forEach(updateLayout));
    }) : null;

    const labelRows = (table, headers) => {
        const explicitPrimary = headers.findIndex(header => header.hasAttribute('data-table-primary'));
        const primary = explicitPrimary >= 0 ? explicitPrimary : (headers[0]?.classList.contains('dcx-table-key-column') ? 1 : 0);
        for (const body of table.tBodies) {
            for (const row of body.rows) {
                const cells = Array.from(row.cells);
                if (cells.length === 1 && cells[0].colSpan > 1) {
                    row.classList.add('dcx-table-full-row');
                    continue;
                }
                cells.forEach((cell, index) => {
                    if (!cell.dataset.label) cell.dataset.label = headers[index]?.textContent.trim() || `Column ${index + 1}`;
                    cell.classList.toggle('dcx-table-key-cell', headers[index]?.classList.contains('dcx-table-key-column') || false);
                    cell.classList.toggle('dcx-table-actions-cell', headers[index]?.classList.contains('dcx-table-actions-column') || false);
                    cell.classList.toggle('dcx-table-primary-cell', index === primary);
                });
            }
        }
    };

    const fitTable = table => {
        if (!table || !root.contains(table) || !table.tHead || table.closest('.d-none, [hidden]')) return;
        // These tables already have dedicated responsive layouts.
        if (table.matches('.appointments-table, .adm-permission-table')) return;
        if (table.matches('#dataTable, .dataTable') && $?.fn.dataTable && !isDataTable(table)) return;
        const headers = Array.from(table.tHead.rows[table.tHead.rows.length - 1]?.cells || []);
        if (!headers.length) return;
        const region = table.closest('.dataTables_wrapper') || table.parentElement;
        region.classList.add('dcx-table-region');
        for (let parent = table.parentElement; parent && parent !== root; parent = parent.parentElement) {
            if (parent.matches('.table-responsive, .member-table-scroll, .va-history-table-wrap')) parent.classList.add('dcx-fit-scroll');
        }
        table.classList.add('dcx-fit-table');
        table.classList.toggle('dcx-table-wide', headers.length >= 8);
        table.classList.toggle('dcx-table-medium', headers.length >= 5 && headers.length < 8);
        table.classList.toggle('dcx-table-simple', headers.length < 5);
        table.classList.toggle('dcx-table-sortable', isDataTable(table));
        table.tHead.dataset.tableHeading = isDataTable(table)
            ? (document.documentElement.lang.startsWith('km') ? 'តម្រៀបតាម' : 'Sort by')
            : (document.documentElement.lang.startsWith('km') ? 'ការគ្រប់គ្រងតារាង' : 'Table controls');
        table.classList.toggle('dcx-table-header-controls', !!table.tHead.querySelector('input, select, button'));
        headers.forEach((header, index) => {
            const text = header.textContent.trim();
            header.classList.toggle('dcx-table-key-column', index === 0 && /^(#|No\.?)$/i.test(text));
            header.classList.toggle('dcx-table-actions-column', /^(actions?|សកម្មភាព)$/i.test(text));
            header.classList.toggle('dcx-table-header-control', !!header.querySelector('input, select, button'));
        });
        labelRows(table, headers);
        states.set(table, {region, columns: headers.length});
        if (!regions.has(region)) {
            regions.set(region, new Set());
            observer?.observe(region);
        }
        regions.get(region).add(table);
        updateLayout(table);
    };

    if ($?.fn.dataTable) {
        $(document).on('init.dt.dcxFit draw.dt.dcxFit column-visibility.dt.dcxFit', (event, settings) => fitTable(settings.nTable));
        $(document).on('destroy.dt.dcxFit', (event, settings) => {
            const table = settings.nTable;
            const state = states.get(table);
            const tables = state && regions.get(state.region);
            tables?.delete(table);
            if (tables && !tables.size) {
                observer?.unobserve(state.region);
                regions.delete(state.region);
            }
            states.delete(table);
        });
    }
    if (!observer) window.addEventListener('resize', () => root.querySelectorAll('table.dcx-fit-table').forEach(updateLayout));
    const initialise = () => root.querySelectorAll('table').forEach(fitTable);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialise);
    else initialise();
})();
