/* Member navigation and presentation only. Listing, payment and form handlers stay in their views. */
(() => {
    'use strict';
    const t = window.dcxT || (key => key);
    const init = () => {
        const body = document.body;
        if (!body.classList.contains('dcx-ui-member')) return;
        const sidebar = document.getElementById('member-sidebar');
        const content = document.getElementById('member-content');
        const header = document.querySelector('.dashboard-header');
        const filter = document.getElementById('member-nav-filter');
        const toggle = document.querySelector('.adm-sidebar-toggle');
        const mobileToggle = document.querySelector('.dash-mobile-nav-toggler');
        const close = sidebar.querySelector('.close-btn');
        const menu = sidebar.querySelector('nav');
        const links = [...menu.querySelectorAll('li>a')];
        links.forEach(link => {
            link.title = link.textContent.trim();
            link.setAttribute('aria-label', link.title);
            if (link.classList.contains('active')) link.setAttribute('aria-current', 'page');
        });
        toggle.addEventListener('click', () => {
            toggle.setAttribute('aria-expanded', String(!body.classList.toggle('adm-sidebar-compact')));
        });
        const tablet = matchMedia('(min-width:768px) and (max-width:1099px)');
        const adapt = () => {
            body.classList.toggle('adm-sidebar-compact', tablet.matches);
            toggle.setAttribute('aria-expanded', String(!tablet.matches));
        };
        tablet.addEventListener('change', adapt);
        adapt();
        filter.addEventListener('input', () => {
            const query = filter.value.trim().toLocaleLowerCase();
            let count = 0;
            links.forEach(link => {
                const visible = link.title.toLocaleLowerCase().includes(query);
                link.parentElement.hidden = !visible;
                if (visible) count++;
            });
            menu.querySelectorAll('li:not(:has(a))').forEach(item => { item.hidden = !!query; });
            sidebar.querySelector('.adm-nav-empty').hidden = count > 0;
        });
        const backdrop = document.createElement('button');
        backdrop.type = 'button';
        backdrop.className = 'adm-mobile-backdrop';
        backdrop.tabIndex = -1;
        backdrop.setAttribute('aria-label', close.getAttribute('aria-label'));
        sidebar.after(backdrop);
        backdrop.addEventListener('click', () => { close.click(); mobileToggle.focus(); });
        const mobile = matchMedia('(max-width:767px)');
        const sync = () => {
            const expanded = sidebar.classList.contains('show');
            const opening = mobile.matches && expanded && !body.classList.contains('adm-nav-open');
            body.classList.toggle('adm-nav-open', mobile.matches && expanded);
            header.inert = mobile.matches && expanded;
            content.inert = mobile.matches && expanded;
            sidebar.inert = mobile.matches && !expanded;
            mobileToggle.setAttribute('aria-expanded', String(expanded));
            if (opening) setTimeout(() => { if (sidebar.classList.contains('show')) filter.focus(); }, 250);
        };
        new MutationObserver(sync).observe(sidebar, {attributes:true, attributeFilter:['class']});
        mobile.addEventListener('change', sync);
        sync();
        document.addEventListener('keydown', event => {
            const editing = event.target.closest('input,textarea,select,[contenteditable]:not([contenteditable="false"]),[role="textbox"]');
            if (event.key === '/' && !editing && !event.ctrlKey && !event.metaKey && !event.altKey) {
                event.preventDefault();
                if (body.classList.contains('adm-sidebar-compact')) toggle.click();
                if (mobile.matches && !sidebar.classList.contains('show')) mobileToggle.click();
                filter.focus();
            }
            if (event.key === 'Escape' && sidebar.classList.contains('show')) {
                close.click();
                mobileToggle.focus();
            } else if (event.key === 'Escape' && event.target === filter) {
                filter.value = '';
                filter.dispatchEvent(new Event('input'));
            }
            if (event.key === 'Tab' && body.classList.contains('adm-nav-open')) {
                const items = [...sidebar.querySelectorAll('a[href],button,input')].filter(item => item.getClientRects().length && !item.closest('[hidden]') && !item.disabled);
                const first = items[0], last = items[items.length-1];
                if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
                else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
            }
        });
        document.querySelectorAll('a[data-bs-toggle="modal"]:not([href])').forEach(trigger => {
            trigger.tabIndex = 0;
            trigger.setAttribute('role', 'button');
            trigger.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); trigger.click(); }
            });
        });
        // Keep wide tables inside their panels without changing DataTables options.
        document.querySelectorAll('#member-content table').forEach(table => table.parentElement.classList.add('member-table-scroll'));
        document.querySelectorAll('.action-btn[data-bs-toggle="dropdown"]').forEach(trigger => {
            trigger.setAttribute('aria-label', t('Actions'));
            if (window.bootstrap) bootstrap.Dropdown.getOrCreateInstance(trigger, {popperConfig:{strategy:'fixed'}});
        });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
