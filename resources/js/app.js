import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('flash', () => ({
    show: false,
    type: 'success',
    message: '',
    init() {
        window.addEventListener('flash', (e) => {
            this.type = e.detail.type;
            this.message = e.detail.message;
            this.show = true;
            setTimeout(() => { this.show = false; }, 5000);
        });
    },
    dismiss() { this.show = false; },
}));

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    function showFlash(type, message) {
        window.dispatchEvent(new CustomEvent('flash', { detail: { type, message } }));
    }

    function showFieldError(form, field, msg) {
        const input = form.querySelector(`[name="${field}"]`);
        if (!input) return;
        let errEl = input.parentElement.querySelector('.field-error');
        if (!errEl) {
            errEl = document.createElement('p');
            errEl.className = 'field-error text-sm text-red-600 mt-1';
            input.parentElement.appendChild(errEl);
        }
        errEl.textContent = msg;
        input.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
    }

    function clearFieldErrors(form) {
        form.querySelectorAll('.field-error').forEach(el => el.remove());
        form.querySelectorAll('.border-red-500').forEach(el => {
            el.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        });
    }

    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('[data-ajax]');
        if (!form) return;
        e.preventDefault();

        const btn = form.querySelector('[type="submit"]');
        const originalText = btn?.innerHTML;
        if (btn) { btn.disabled = true; btn.innerHTML = '<svg class="animate-spin h-5 w-5 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>'; }

        clearFieldErrors(form);

        const method = (form.querySelector('input[name="_method"]')?.value || form.method).toUpperCase();
        const url = form.action;
        const isMultiPart = form.enctype === 'multipart/form-data';
        const body = isMultiPart ? new FormData(form) : new URLSearchParams(new FormData(form));

        const headers = { 'X-Requested-With': 'XMLHttpRequest' };
        if (!isMultiPart) headers['Content-Type'] = 'application/x-www-form-urlencoded';
        if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;

        try {
            const res = await fetch(url, { method, headers, body });
            const data = res.headers.get('content-type')?.includes('application/json')
                ? await res.json() : null;

            if (!res.ok) {
                if (res.status === 422 && data?.errors) {
                    for (const [field, msgs] of Object.entries(data.errors)) {
                        showFieldError(form, field, msgs[0]);
                    }
                    if (data.message) showFlash('error', data.message);
                } else if (res.status === 419) {
                    showFlash('error', 'Session expired. Please refresh the page.');
                } else if (res.status === 403) {
                    showFlash('error', data?.message || 'Unauthorized.');
                } else {
                    showFlash('error', data?.message || 'An error occurred.');
                }
                return;
            }

            if (data?.redirect) {
                if (data.message) showFlash(data.success !== false ? 'success' : 'error', data.message);
                setTimeout(() => { window.location.href = data.redirect; }, data.message ? 600 : 0);
                return;
            }

            if (data?.message) {
                showFlash(data.success !== false ? 'success' : 'error', data.message);
            }

            if (data?.resetForm !== false) {
                form.reset();
            }

            form.dispatchEvent(new CustomEvent('ajax-success', { detail: data }));
        } catch (err) {
            showFlash('error', 'Network error. Please try again.');
        } finally {
            if (btn) { btn.disabled = false; btn.innerHTML = originalText; }
        }
    });
});
