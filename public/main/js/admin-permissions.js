/* Presentation for permission selection and the existing DataTables controls. */
(() => {
    'use strict';
    const t = window.dcxT || (key => key);
    const initialiseMatrix = editor => {
        const rows = [...editor.querySelectorAll('[data-permission-module]')];
        const setRow = (row, checked) => row.querySelectorAll('[data-permission-action], [data-permission-scope]').forEach(box => { box.checked = checked; });
        const refresh = () => {
            rows.forEach(row => {
                const boxes = [...row.querySelectorAll('[data-permission-action]')];
                if (row.hasAttribute('data-permission-combined')) {
                    boxes.forEach(box => {
                        const scopes = [...row.querySelectorAll('[data-permission-scope]')].filter(scope => scope.dataset.permissionScope === box.dataset.permissionAction);
                        const selected = scopes.filter(scope => scope.checked).length;
                        box.checked = selected === scopes.length;
                        box.indeterminate = selected > 0 && selected < scopes.length;
                    });
                    row.querySelector('[data-permission-scope-note]').hidden = !boxes.some(box => box.indeterminate);
                }
                const toggle = row.querySelector('.adm-permission-row-toggle');
                const count = boxes.filter(box => box.checked || box.indeterminate).length;
                const partial = boxes.some(box => box.indeterminate);
                toggle.checked = count === boxes.length && !partial;
                toggle.indeterminate = count > 0 && !toggle.checked;
                const summary = row.querySelector('[data-permission-module-count]');
                if (summary) summary.textContent = `${count} / ${boxes.length} ${t('selected')}${partial ? ' · ' + t('partial access') : ''}`;
            });
            editor.querySelector('[data-permission-count]').textContent = [...editor.querySelectorAll('[data-permission-action]')].filter(box => box.checked || box.indeterminate).length;
        };
        rows.forEach(row => {
            const view = row.querySelector('[data-permission-action="view"]');
            row.addEventListener('change', event => {
                if (event.target.classList.contains('adm-permission-row-toggle')) {
                    setRow(row, event.target.checked);
                } else if (event.target.matches('[data-permission-action]')) {
                    if (row.hasAttribute('data-permission-combined')) {
                        const action = event.target.dataset.permissionAction;
                        const scopes = [...row.querySelectorAll('[data-permission-scope]')];
                        const members = new Set(scopes.filter(scope => scope.dataset.permissionScope === action).map(scope => scope.value.split('.')[0]));
                        scopes.forEach(scope => {
                            if (scope.dataset.permissionScope === action) scope.checked = event.target.checked;
                            if (event.target.checked && scope.dataset.permissionScope === 'view' && members.has(scope.value.split('.')[0])) scope.checked = true;
                        });
                        if (action === 'view' && !event.target.checked) setRow(row, false);
                    } else {
                        if (event.target === view && !view.checked) setRow(row, false);
                        else if (event.target.checked) view.checked = true;
                    }
                }
                refresh();
            });
        });
        editor.querySelectorAll('[data-permissions-select]').forEach(button => button.addEventListener('click', () => {
            rows.forEach(row => setRow(row, button.dataset.permissionsSelect === 'all'));
            refresh();
        }));
        refresh();
    };
    const cleanToolbar = wrapper => {
        if (!wrapper || wrapper.dataset.toolbarReady) return;
        wrapper.dataset.toolbarReady = 'true';
        const toolbar = wrapper.querySelector(':scope > .row:first-child');
        if (!toolbar) return;
        toolbar.classList.add('adm-table-toolbar');
        const search = toolbar.querySelector('.dataTables_filter');
        if (search) {
            search.parentElement.classList.add('adm-table-search');
            const label = search.querySelector('label');
            const input = search.querySelector('input');
            if (label && input) {
                [...label.childNodes].filter(node => node.nodeType === Node.TEXT_NODE).forEach(node => { node.textContent = ''; });
                const icon = document.createElement('i');
                icon.className = 'fa-regular fa-magnifying-glass';
                icon.setAttribute('aria-hidden', 'true');
                label.prepend(icon);
                input.placeholder = t('Search records…');
                input.setAttribute('aria-label', t('Search records'));
                const $ = window.jQuery;
                const table = wrapper.querySelector('table');
                if ($?.fn.dataTable?.isDataTable(table)) {
                    const api = $(table).DataTable();
                    let pending;
                    let composing = false;
                    const applySearch = () => {
                        clearTimeout(pending);
                        if (!composing && api.search() !== input.value) api.search(input.value).draw();
                    };
                    // Keep the table's existing search rules and pagination;
                    // replace only its input timing, not the page's save handlers.
                    $(input).off('.DT')
                        .on('input.admAutoFilter', event => {
                            clearTimeout(pending);
                            if (!composing && !event.originalEvent?.isComposing) pending = setTimeout(applySearch, 700);
                        })
                        .on('change.admAutoFilter search.admAutoFilter', applySearch)
                        .on('keydown.admAutoFilter', event => {
                            if (event.key === 'Enter' && !composing && !event.originalEvent?.isComposing) {
                                event.preventDefault();
                                applySearch();
                            }
                        })
                        .on('compositionstart.admAutoFilter', () => { composing = true; clearTimeout(pending); })
                        .on('compositionend.admAutoFilter', () => { composing = false; pending = setTimeout(applySearch, 700); });
                }
            }
        }
        const length = toolbar.querySelector('.dataTables_length');
        if (length) length.parentElement.classList.add('adm-table-length');
        const buttons = toolbar.querySelector('.dt-buttons');
        if (buttons && buttons.children.length) {
            const column = buttons.parentElement;
            column.classList.add('adm-table-export');
            const dropdown = document.createElement('div');
            dropdown.className = 'dropdown adm-export-dropdown';
            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'adm-export-toggle dropdown-toggle';
            toggle.dataset.bsToggle = 'dropdown';
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', t('Export table'));
            const icon = document.createElement('i');
            icon.className = 'fa-regular fa-arrow-down-to-bracket';
            icon.setAttribute('aria-hidden', 'true');
            const text = document.createElement('span');
            text.textContent = t('Export');
            toggle.append(icon, text);
            buttons.classList.add('dropdown-menu', 'dropdown-menu-end', 'adm-export-menu');
            [...buttons.children].forEach(button => button.classList.add('dropdown-item'));
            column.append(dropdown);
            dropdown.append(toggle, buttons);
        }
        document.querySelectorAll('.action-dots').forEach(actions => {
            if (!actions.querySelector('.dropdown-menu a, .dropdown-menu button')) actions.hidden = true;
        });
    };
    const init = () => {
        document.querySelectorAll('.adm-permission-editor').forEach(initialiseMatrix);
        document.querySelectorAll('.dataTables_wrapper').forEach(cleanToolbar);
        if (window.jQuery) window.jQuery(document).on('init.dt', (event, settings) => cleanToolbar(settings.nTableWrapper));
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
