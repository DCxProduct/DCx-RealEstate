/* Layout only: keep original tables, forms, controls, and event handlers. */
(() => {
    'use strict';
    const root = document.querySelector('#admin-content, #member-content');
    if (!root || !document.body.matches('.dcx-admin, .dcx-ui-member')) return;
    const panels = [...root.querySelectorAll('.dcx-list-panel, .dcx-form-panel')];
    if (!panels.length) return;
    const connectTable = panel => {
        if (!panel.classList.contains('dcx-list-panel')) return;
        panel.querySelectorAll('.dataTables_wrapper').forEach(wrapper => {
            for (let node = wrapper; node && node !== panel; node = node.parentElement) {
                node.classList.add('dcx-list-body');
            }
        });
    };
    const measure = () => {
        const body = root.closest('.dashboard-body');
        const bottom = body ? parseFloat(getComputedStyle(body).paddingBottom) || 0 : 0;
        panels.forEach(panel => {
            const offset = Math.ceil(panel.getBoundingClientRect().top + window.scrollY + bottom);
            panel.style.setProperty('--dcx-list-offset', `${offset}px`);
        });
    };
    let pending = false;
    const schedule = () => {
        if (pending) return;
        pending = true;
        requestAnimationFrame(() => { pending = false; measure(); });
    };
    const initialise = () => {
        panels.forEach(panel => {
            for (let node = panel.parentElement; node && node !== root; node = node.parentElement) {
                if (node.matches('.row, [class*="col-md-"]')) node.classList.add('dcx-list-shell');
            }
            connectTable(panel);
        });
        measure();
        window.addEventListener('resize', schedule);
        root.addEventListener('transitionend', schedule);
    };
    const $ = window.jQuery;
    if ($?.fn.dataTable) {
        $(document).on('init.dt.dcxPanel', (event, settings) => {
            const panel = settings.nTable.closest('.dcx-list-panel');
            if (panel) { connectTable(panel); schedule(); }
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialise);
    else initialise();
})();
