import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

// POST JSON helper — attaches CSRF token from the meta tag.
window.api = async function (url, data) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token ?? '',
        },
        body: JSON.stringify(data ?? {}),
    });
    const json = await response.json().catch(() => ({}));
    return { ok: response.ok, status: response.status, ...json };
};

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();
