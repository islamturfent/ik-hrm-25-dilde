/**
 * HR Management System — Global JavaScript
 * app.js
 */

'use strict';

/* -----------------------------------------------
   Theme Toggle Helper
------------------------------------------------ */
window.toggleDarkMode = function() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    return isDark;
};

/* -----------------------------------------------
   Live Clock
------------------------------------------------ */
(function initClock() {
    const el = document.getElementById('live-clock');
    if (!el) return;

    function tick() {
        const now  = new Date();
        const hh   = String(now.getHours()).padStart(2, '0');
        const mm   = String(now.getMinutes()).padStart(2, '0');
        const ss   = String(now.getSeconds()).padStart(2, '0');
        el.textContent = `${hh}:${mm}:${ss}`;
    }

    tick();
    setInterval(tick, 1000);
})();

/* -----------------------------------------------
   Flash message auto-dismiss after 5s
   (Alpine handles the x-show, but also remove DOM)
------------------------------------------------ */
(function initFlashDismiss() {
    setTimeout(function () {
        document.querySelectorAll('[role="alert"]').forEach(function (el) {
            el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            el.style.opacity    = '0';
            el.style.transform  = 'translateY(-8px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 5000);
})();

/* -----------------------------------------------
   Confirm Delete Dialog
   Usage: <button onclick="confirmDelete('/employees/delete/5', 'this employee')">
------------------------------------------------ */
window.confirmDelete = function (url, itemName, formId) {
    itemName = itemName || 'this item';
    const confirmed = window.confirm(
        `Are you sure you want to delete ${itemName}?\n\nThis action cannot be undone.`
    );
    if (!confirmed) return false;

    if (formId) {
        const form = document.getElementById(formId);
        if (form) { form.submit(); return true; }
    }

    // Build and submit a form with CSRF
    const csrfMeta  = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.content : (window._csrf || '');

    const form  = document.createElement('form');
    form.method = 'POST';
    form.action = url;

    const csrf  = document.createElement('input');
    csrf.type   = 'hidden';
    csrf.name   = '_csrf';
    csrf.value  = csrfToken;
    form.appendChild(csrf);

    const method  = document.createElement('input');
    method.type   = 'hidden';
    method.name   = '_method';
    method.value  = 'DELETE';
    form.appendChild(method);

    document.body.appendChild(form);
    form.submit();
    return true;
};

/* -----------------------------------------------
   Generic Confirm Dialog (non-delete)
   Usage: confirmAction('Are you sure?', callback)
------------------------------------------------ */
window.confirmAction = function (message, callback) {
    if (window.confirm(message || 'Are you sure?')) {
        if (typeof callback === 'function') callback();
    }
};

/* -----------------------------------------------
   Toast Notification (programmatic)
   Usage: showToast('Saved!', 'success')
   Types: success | error | warning | info
------------------------------------------------ */
window.showToast = function (message, type) {
    type = type || 'info';

    const configs = {
        success: { bg: 'bg-emerald-50', border: 'border-emerald-300', text: 'text-emerald-800', icon: '✓' },
        error:   { bg: 'bg-red-50',     border: 'border-red-300',     text: 'text-red-800',     icon: '✕' },
        warning: { bg: 'bg-amber-50',   border: 'border-amber-300',   text: 'text-amber-800',   icon: '⚠' },
        info:    { bg: 'bg-blue-50',    border: 'border-blue-300',    text: 'text-blue-800',    icon: 'ℹ' },
    };

    const cfg = configs[type] || configs.info;

    const toast = document.createElement('div');
    toast.className = [
        'fixed top-4 right-4 z-50 flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg max-w-sm',
        cfg.bg, cfg.border, cfg.text,
        'transition-all duration-300 translate-x-0 opacity-100'
    ].join(' ');

    toast.innerHTML = `
        <span class="text-base font-bold flex-shrink-0">${cfg.icon}</span>
        <p class="text-sm font-medium flex-1">${escapeHtml(message)}</p>
        <button onclick="this.parentElement.remove()" class="ml-2 opacity-60 hover:opacity-100 text-lg leading-none">&times;</button>
    `;

    document.body.appendChild(toast);

    // Slide in
    requestAnimationFrame(() => {
        toast.style.opacity   = '1';
        toast.style.transform = 'translateX(0)';
    });

    // Auto-remove after 5s
    setTimeout(() => {
        toast.style.opacity   = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
};

/* -----------------------------------------------
   HTML Escape utility
------------------------------------------------ */
function escapeHtml(str) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

/* -----------------------------------------------
   Debounce utility
   Usage: const fn = debounce(() => {...}, 300)
------------------------------------------------ */
window.debounce = function (func, wait) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
};

/* -----------------------------------------------
   Search Input Auto-submit
   Attaches to inputs with data-auto-search attribute
   Usage: <input data-auto-search data-form="search-form" ...>
------------------------------------------------ */
(function initAutoSearch() {
    document.querySelectorAll('[data-auto-search]').forEach(function (input) {
        const formId  = input.dataset.form;
        const form    = formId ? document.getElementById(formId) : input.closest('form');
        if (!form) return;

        const submit = debounce(() => form.submit(), 500);
        input.addEventListener('input', submit);
    });
})();

/* -----------------------------------------------
   Print helper
   Usage: printArea('payslip-content')
------------------------------------------------ */
window.printArea = function (areaId) {
    const el = document.getElementById(areaId);
    if (!el) { window.print(); return; }

    el.classList.add('print-area');
    window.print();
    el.classList.remove('print-area');
};

/* -----------------------------------------------
   Currency format helper (client-side)
   Usage: formatCurrency(1234.56, 'USD')
------------------------------------------------ */
window.formatCurrency = function (amount, currency) {
    currency = currency || 'USD';
    try {
        return new Intl.NumberFormat(document.documentElement.lang || 'en', {
            style:    'currency',
            currency: currency,
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(amount);
    } catch (e) {
        return currency + ' ' + parseFloat(amount).toFixed(2);
    }
};

/* -----------------------------------------------
   Date format helper (client-side)
   Usage: formatDate('2024-01-15')
------------------------------------------------ */
window.formatDate = function (dateStr) {
    try {
        const d = new Date(dateStr);
        return d.toLocaleDateString(document.documentElement.lang || 'en', {
            year: 'numeric', month: 'short', day: 'numeric'
        });
    } catch (e) {
        return dateStr;
    }
};

/* -----------------------------------------------
   File input preview
   Usage: <input type="file" data-preview="preview-img">
          <img id="preview-img" src="">
------------------------------------------------ */
(function initFilePreview() {
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            const previewId = input.dataset.preview;
            const preview   = document.getElementById(previewId);
            if (!preview || !this.files || !this.files[0]) return;

            const reader = new FileReader();
            reader.onload = (e) => { preview.src = e.target.result; };
            reader.readAsDataURL(this.files[0]);
        });
    });
})();

/* -----------------------------------------------
   Character counter for textarea
   Usage: <textarea data-max-length="500" data-counter="counter-id">
          <span id="counter-id">0/500</span>
------------------------------------------------ */
(function initCharCounters() {
    document.querySelectorAll('textarea[data-max-length]').forEach(function (textarea) {
        const counterId = textarea.dataset.counter;
        const maxLen    = parseInt(textarea.dataset.maxLength, 10);
        const counter   = counterId ? document.getElementById(counterId) : null;
        if (!counter) return;

        function update() {
            const len = textarea.value.length;
            counter.textContent = `${len}/${maxLen}`;
            counter.classList.toggle('text-red-600', len > maxLen * 0.9);
        }

        textarea.addEventListener('input', update);
        update();
    });
})();

/* -----------------------------------------------
   Tooltip initialization for [data-tooltip] 
   (CSS handles display, this just ensures accessibility)
------------------------------------------------ */
(function initTooltips() {
    document.querySelectorAll('[data-tooltip]').forEach(function (el) {
        if (!el.hasAttribute('aria-label')) {
            el.setAttribute('aria-label', el.dataset.tooltip);
        }
    });
})();

/* -----------------------------------------------
   Expose CSRF token from cookie for AJAX
------------------------------------------------ */
(function exposeCsrf() {
    const match = document.cookie.match(/(?:^|;\s*)csrf_token=([^;]+)/);
    window._csrf = match ? decodeURIComponent(match[1]) : '';

    // Also set a meta tag for easy access
    let meta = document.querySelector('meta[name="csrf-token"]');
    if (!meta && window._csrf) {
        meta = document.createElement('meta');
        meta.name    = 'csrf-token';
        meta.content = window._csrf;
        document.head.appendChild(meta);
    }
})();

/* -----------------------------------------------
   AJAX helper with CSRF header
   Usage: hrFetch('/api/endpoint', { method: 'POST', body: {...} })
------------------------------------------------ */
window.hrFetch = function (url, options) {
    options = options || {};
    options.headers = Object.assign({
        'Content-Type':    'application/json',
        'X-CSRF-Token':    window._csrf || '',
        'X-Requested-With':'XMLHttpRequest',
    }, options.headers || {});

    if (options.body && typeof options.body === 'object') {
        options.body = JSON.stringify(options.body);
    }

    return fetch(url, options).then(function (res) {
        if (!res.ok) {
            return res.json().catch(() => ({})).then(data => {
                throw Object.assign(new Error(data.message || 'Request failed'), { status: res.status, data });
            });
        }
        const ct = res.headers.get('content-type') || '';
        return ct.includes('application/json') ? res.json() : res.text();
    });
};

/* -----------------------------------------------
   Page load progress indicator
------------------------------------------------ */
(function initPageProgress() {
    const bar = document.createElement('div');
    bar.id    = 'page-progress';
    bar.style.cssText = [
        'position:fixed', 'top:0', 'left:0', 'height:2px', 'z-index:9999',
        'background:linear-gradient(90deg,#2563eb,#3b82f6)',
        'transition:width 0.3s ease,opacity 0.5s ease',
        'width:0', 'opacity:0',
    ].join(';');
    document.body.prepend(bar);

    window.addEventListener('beforeunload', function () {
        bar.style.opacity = '1';
        bar.style.width   = '85%';
    });

    window.addEventListener('load', function () {
        bar.style.width   = '100%';
        setTimeout(() => { bar.style.opacity = '0'; }, 400);
    });
})();
