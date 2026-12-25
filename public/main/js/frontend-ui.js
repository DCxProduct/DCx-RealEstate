/* Decorative enhancements only: no navigation, form, data or workflow handlers. */
(function () {
    'use strict';

    function enhancePresentation() {
        if (!document.body.classList.contains('dcx-ui')) return;

        document.querySelectorAll('.custom-nav-links > .nav-item > .nav-link').forEach(link => {
            const url = new URL(link.href, window.location.href);
            if (url.origin === window.location.origin && url.pathname.replace(/\/$/, '') === window.location.pathname.replace(/\/$/, '')) {
                link.classList.add('dcx-current-page');
                link.setAttribute('aria-current', 'page');
            }
        });

        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches
            || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        document.querySelectorAll('.custom-post-btn, .btn-one, .btn-two, .btn-nine, .property-rental-search-submit, .other-rental-search-submit').forEach(button => {
            button.classList.add('dcx-pointer-glow');
            button.addEventListener('pointermove', event => {
                const bounds = button.getBoundingClientRect();
                button.style.setProperty('--dcx-pointer-x', `${event.clientX - bounds.left}px`);
                button.style.setProperty('--dcx-pointer-y', `${event.clientY - bounds.top}px`);
            }, {passive: true});
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', enhancePresentation, {once: true});
    else enhancePresentation();
}());
