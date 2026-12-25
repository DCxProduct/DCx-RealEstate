(() => {
    'use strict';
    if (!window.fetch || !window.FormData) return;
    const pending = new Set();
    let feedbackTimer;
    const formsFor = action => [...document.querySelectorAll('form.wishlist-save-form')].filter(form => form.action === action);
    const notify = (message, kind = 'success') => {
        const feedback = document.getElementById('wishlist-feedback');
        clearTimeout(feedbackTimer);
        if (typeof window.toastr?.[kind] === 'function') {
            window.toastr[kind](message, undefined, {escapeHtml: true});
            if (feedback) feedback.hidden = true;
            return;
        }
        if (!feedback) return;
        feedback.textContent = message;
        feedback.dataset.kind = kind;
        feedback.hidden = false;
        feedbackTimer = setTimeout(() => { feedback.hidden = true; }, 5000);
    };
    const busy = (action, value) => {
        formsFor(action).forEach(form => {
            const button = form.querySelector('button[type="submit"]');
            button.disabled = value;
            button.setAttribute('aria-busy', String(value));
        });
    };
    const update = (action, saved) => {
        formsFor(action).forEach(form => {
            const button = form.querySelector('button[type="submit"]');
            const label = saved ? form.dataset.removeLabel : form.dataset.addLabel;
            form.querySelector('[name="saved"]').value = saved ? '0' : '1';
            button.classList.toggle('is-saved', saved);
            button.setAttribute('aria-pressed', String(saved));
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
            button.querySelector('.wishlist-heart').setAttribute('fill', saved ? 'currentColor' : 'none');
        });
    };
    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!form.matches('form.wishlist-save-form')) return;
        event.preventDefault();
        const action = form.action;
        if (pending.has(action)) return;
        pending.add(action);
        busy(action, true);
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 15000);
        try {
            const response = await window.fetch(action, {
                method: 'POST', body: new window.FormData(form), credentials: 'same-origin', redirect: 'error',
                headers: {Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, signal: controller.signal,
            });
            if (!response.ok) {
                const message = response.status === 401 ? form.dataset.loginRequired
                    : response.status === 419 ? form.dataset.expired
                    : response.status === 404 ? form.dataset.unavailable : form.dataset.error;
                notify(message, 'error');
                if (response.status === 401) {
                    const modal = document.getElementById('loginModal');
                    if (modal && window.bootstrap?.Modal) window.bootstrap.Modal.getOrCreateInstance(modal).show();
                }
                return;
            }
            const data = await response.json();
            if (typeof data.saved !== 'boolean' || typeof data.message !== 'string') throw new Error('Invalid wishlist response');
            update(action, data.saved);
            notify(data.message);
        } catch (_) {
            notify(form.dataset.error, 'error');
        } finally {
            clearTimeout(timeout);
            pending.delete(action);
            busy(action, false);
        }
    });
})();
