/* Reuse each DataTable's existing controls and event handlers. */
(() => {
    'use strict';
    const t = window.dcxT || (key => key);
    const $ = window.jQuery;
    if (!$?.fn.dataTable || !document.body.matches('.dcx-admin, .dcx-ui-member')) return;

    const removeEmptyLayout = (node, wrapper, footer) => {
        while (node && node !== wrapper && node !== footer && !footer.contains(node)
            && node.childElementCount === 0 && node.textContent.trim() === '') {
            const parent = node.parentElement;
            node.remove();
            node = parent;
        }
    };

    const arrangeFooter = wrapper => {
        if (!wrapper) return;
        const table = wrapper.querySelector('table');
        if (!table || !$.fn.dataTable.isDataTable(table)) return;
        const api = $(table).DataTable();
        const length = wrapper.querySelector('.dataTables_length');
        const info = wrapper.querySelector('.dataTables_info');
        const pagination = wrapper.querySelector('.dataTables_paginate');

        const select = length?.querySelector('select');
        if (select && !Array.from(select.options).some(option => option.value === '-1')) {
            select.add(new Option(t('All'), '-1'));
            select.value = String(api.page.len());
            if ($.fn.niceSelect && $(select).next('.nice-select').length) {
                $(select).niceSelect('update');
            }
        }
        const allOption = select && Array.from(select.options).find(option => option.value === '-1');
        if (allOption && allOption.textContent !== t('All')) {
            allOption.textContent = t('All');
            if ($.fn.niceSelect && $(select).next('.nice-select').length) $(select).niceSelect('update');
        }
        if (wrapper.dataset.dcxFooterReady || (!length && !info && !pagination)) return;

        const footer = wrapper.querySelector(':scope > .appointments-table-footer, :scope > .dcx-table-footer')
            || document.createElement('div');
        footer.classList.add('dcx-table-footer');
        const previousParents = new Set();
        for (const [name, control] of [['info', info], ['length', length], ['pagination', pagination]]) {
            if (!control) continue;
            const oldSlot = control.parentElement;
            const slot = footer.contains(control) && oldSlot !== footer
                ? oldSlot : document.createElement('div');
            previousParents.add(oldSlot);
            slot.classList.add('dcx-table-' + name);
            slot.append(control);
            footer.append(slot);
        }
        wrapper.append(footer);
        previousParents.forEach(parent => removeEmptyLayout(parent, wrapper, footer));
        wrapper.classList.add('dcx-table-wrapper');
        wrapper.dataset.dcxFooterReady = 'true';
    };

    $(document).on('init.dt.dcxFooter', (event, settings) => arrangeFooter(settings.nTableWrapper));
    const initialise = () => document.querySelectorAll('.dataTables_wrapper').forEach(arrangeFooter);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialise);
    else initialise();
})();
