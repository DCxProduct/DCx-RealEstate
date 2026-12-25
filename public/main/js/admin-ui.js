/* Presentation enhancements only; existing application event handlers remain in place. */
(() => {
    'use strict';
    const t = window.dcxT || (key => key);
    const init = () => {
        const body = document.body;
        if (!body.classList.contains('dcx-admin')) return;
        document.querySelectorAll('#admin-content form[data-auto-filter]').forEach(form => {
            // Only read-only list filters may submit automatically.
            if (form.method.toLowerCase() !== 'get') return;
            let pending;
            let composing = false;
            let submitting = false;
            const applyFilters = () => {
                clearTimeout(pending);
                if (!composing && !submitting && form.checkValidity()) form.requestSubmit();
            };
            form.addEventListener('submit', () => {
                clearTimeout(pending);
                submitting = true;
            });
            window.addEventListener('pageshow', () => { submitting = false; });
            form.addEventListener('change', applyFilters);
            form.addEventListener('input', event => {
                clearTimeout(pending);
                if (event.target.matches('input') && !composing && !event.isComposing) {
                    pending = setTimeout(applyFilters, 700);
                }
            });
            form.addEventListener('compositionstart', () => { composing = true; clearTimeout(pending); });
            form.addEventListener('compositionend', () => { composing = false; pending = setTimeout(applyFilters, 700); });
        });
        const sidebar = document.getElementById('admin-sidebar');
        const filter = document.getElementById('admin-nav-filter');
        const toggle = document.querySelector('.adm-sidebar-toggle');
        const mobileToggle = document.querySelector('.dash-mobile-nav-toggler');
        const close = sidebar.querySelector('.close-btn');
        const menu = sidebar.querySelector('.dasboard-main-nav');
        const links = [...menu.querySelectorAll('li > a')];
        links.forEach(link => {
            link.title = link.querySelector('span')?.textContent.trim() || link.textContent.trim();
            link.setAttribute('aria-label', link.title);
            if (link.classList.contains('active')) link.setAttribute('aria-current', 'page');
        });
        const logout = sidebar.querySelector('.logout-btn');
        logout.setAttribute('aria-label', logout.textContent.trim());
        document.querySelectorAll('a[role="button"][data-bs-toggle="modal"]').forEach(trigger => {
            trigger.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); trigger.click(); }
            });
        });
        toggle.addEventListener('click', () => {
            const compact = body.classList.toggle('adm-sidebar-compact');
            toggle.setAttribute('aria-expanded', String(!compact));
            toggle.setAttribute('aria-label', compact ? t('Expand navigation') : t('Collapse navigation'));
        });
        // Leave room for tables on tablet-sized workspaces. The same existing
        // toggle still lets the user expand the complete navigation at any time.
        const tabletWorkspace = window.matchMedia('(min-width: 768px) and (max-width: 1099px)');
        const adaptNavigation = () => {
            const compact = tabletWorkspace.matches;
            body.classList.toggle('adm-sidebar-compact', compact);
            toggle.setAttribute('aria-expanded', String(!compact));
            toggle.setAttribute('aria-label', compact ? t('Expand navigation') : t('Collapse navigation'));
        };
        tabletWorkspace.addEventListener('change', adaptNavigation);
        adaptNavigation();
        filter.addEventListener('input', () => {
            const query = filter.value.trim().toLocaleLowerCase();
            let matches = 0;
            links.forEach(link => {
                const matched = link.title.toLocaleLowerCase().includes(query);
                link.parentElement.hidden = !matched;
                if (matched) matches++;
            });
            [...menu.querySelectorAll('li')].filter(li => !li.querySelector('a')).forEach(li => { li.hidden = !!query; });
            sidebar.querySelector('.adm-nav-empty').hidden = matches > 0;
        });
        document.addEventListener('keydown', event => {
            const editing = event.target.closest('input, textarea, select, [contenteditable]:not([contenteditable="false"]), .ck-editor, .note-editor, [role="textbox"]');
            if (event.key === '/' && !editing && !event.ctrlKey && !event.metaKey && !event.altKey) {
                event.preventDefault();
                event.stopImmediatePropagation();
                if (body.classList.contains('adm-sidebar-compact')) toggle.click();
                if (window.matchMedia('(max-width: 767px)').matches && !sidebar.classList.contains('show')) mobileToggle.click();
                filter.focus();
            }
            if (event.key === 'Tab' && body.classList.contains('adm-nav-open')) {
                const focusable = [...sidebar.querySelectorAll('a[href],button,input')].filter(element => element.getClientRects().length && !element.closest('[hidden]') && !element.disabled);
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
                else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
            }
            if (event.key === 'Escape' && event.target === filter) {
                filter.value = '';
                filter.dispatchEvent(new Event('input'));
            }
            if (event.key === 'Escape' && sidebar.classList.contains('show')) {
                close.click();
                requestAnimationFrame(() => mobileToggle.focus());
            }
        }, true);
        const backdrop = document.createElement('button');
        backdrop.type = 'button';
        backdrop.className = 'adm-mobile-backdrop';
        backdrop.tabIndex = -1;
        backdrop.setAttribute('aria-label', t('Close navigation'));
        sidebar.after(backdrop);
        backdrop.addEventListener('click', () => { close.click(); requestAnimationFrame(() => mobileToggle.focus()); });
        const syncMobile = () => {
            const mobile = window.matchMedia('(max-width: 767px)').matches;
            const expanded = sidebar.classList.contains('show');
            const wasOpen = body.classList.contains('adm-nav-open');
            body.classList.toggle('adm-nav-open', mobile && expanded);
            document.querySelector('.dashboard-header').inert = mobile && expanded;
            document.getElementById('admin-content').inert = mobile && expanded;
            sidebar.inert = mobile && !expanded;
            mobileToggle.setAttribute('aria-expanded', String(expanded));
            if (mobile && expanded && !wasOpen) {
                // The original drawer animates visibility; focus after that transition.
                setTimeout(() => { if (sidebar.classList.contains('show')) filter.focus(); }, 250);
            }
        };
        new MutationObserver(syncMobile).observe(sidebar, {attributes:true, attributeFilter:['class']});
        window.matchMedia('(max-width: 767px)').addEventListener('change', () => {
            adaptNavigation();
            syncMobile();
        });
        syncMobile();
        const quickLinks = document.getElementById('admin-quick-links');
        if (quickLinks) {
            const preferred = ['manage-rentals', 'manage-users', 'manage-subscriptions', 'edit-settings'];
            const selected = preferred.map(slug => links.find(link => new URL(link.href).pathname.endsWith('/' + slug))).filter(Boolean);
            if (!selected.length) selected.push(...links.filter(link => !link.classList.contains('active')).slice(0,4));
            selected.forEach(source => {
                const link = document.createElement('a');
                link.href = source.href;
                link.className = 'adm-quick-link';
                const icon = document.createElement('span');
                icon.className = 'adm-quick-icon';
                const sourceIcon = source.querySelector('i, img');
                if (sourceIcon) {
                    const copy = sourceIcon.cloneNode(true);
                    copy.classList.remove('text-white');
                    if (copy.tagName === 'IMG' && copy.dataset.src) copy.src = copy.dataset.src;
                    copy.setAttribute('aria-hidden', 'true');
                    icon.append(copy);
                }
                const text = document.createElement('span');
                text.textContent = source.title;
                const arrow = document.createElement('i');
                arrow.className = 'fa-regular fa-arrow-up-right';
                arrow.setAttribute('aria-hidden', 'true');
                link.append(icon, text, arrow);
                quickLinks.append(link);
            });
        }
        document.querySelectorAll('.action-btn:not([aria-label])').forEach(button => button.setAttribute('aria-label', t('Open row actions')));
        // Fixed positioning keeps valuation menus outside the table's scroll clip.
        document.querySelectorAll('.va-more-actions > [data-bs-toggle="dropdown"]').forEach(trigger => {
            bootstrap.Dropdown.getOrCreateInstance(trigger, {popperConfig: {strategy: 'fixed'}});
        });
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
