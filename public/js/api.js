/**
 * Utilidades compartidas de cliente HTTP, formato y seguridad DOM.
 */
const AppApi = (() => {
    const CURRENCY_FORMATTER = new Intl.NumberFormat('es-HN', {
        style: 'currency',
        currency: 'HNL',
        minimumFractionDigits: 2,
    });

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatCurrency(amount) {
        const num = Number(amount);
        return CURRENCY_FORMATTER.format(Number.isFinite(num) ? num : 0);
    }

    function badgeClass(estado) {
        const normalized = String(estado ?? '').trim().toLowerCase();
        return `badge badge-${normalized || 'pendiente'}`;
    }

    function showAlert(elementId, message, type = 'info') {
        const box = document.getElementById(elementId);
        if (!box) return;
        box.textContent = message;
        box.className = `alert alert-${type}`;
    }

    function hideAlert(elementId) {
        const box = document.getElementById(elementId);
        if (!box) return;
        box.className = 'alert hidden';
        box.textContent = '';
    }

    async function request(endpoint, params = {}, options = {}) {
        const method = (options.method || 'GET').toUpperCase();
        const url = new URL('index.php', window.location.href);
        url.searchParams.set('api', endpoint);

        if (method === 'GET') {
            Object.entries(params).forEach(([key, val]) => {
                if (val !== null && val !== undefined && String(val).trim() !== '') {
                    url.searchParams.set(key, String(val));
                }
            });
        }

        const fetchOptions = {
            method,
            headers: {
                Accept: 'application/json',
            },
        };

        if (method === 'POST') {
            fetchOptions.headers['Content-Type'] = 'application/json';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (csrfToken) {
                fetchOptions.headers['X-CSRF-Token'] = csrfToken;
            }
            fetchOptions.body = JSON.stringify(params);
        }

        const response = await fetch(url.toString(), fetchOptions);
        const payload = await response.json().catch(() => null);

        if (!response.ok || !payload || payload.ok === false) {
            const msg = payload?.mensaje || `Error HTTP ${response.status}`;
            throw new Error(msg);
        }

        return payload;
    }

    return {
        escapeHtml,
        formatCurrency,
        badgeClass,
        showAlert,
        hideAlert,
        request,
    };
})();
