import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/*
 * CSRF handling for every axios call (all admin modules import this same instance).
 *
 * - Always send the token from <meta name="csrf-token">, instead of relying only on
 *   the XSRF-TOKEN cookie (which some hosts/proxies strip or which goes stale).
 * - If Laravel answers 419 (token mismatch, e.g. the tab sat open for hours or the
 *   session was regenerated in another tab), fetch a fresh token once and retry.
 */
const csrfMeta = () => document.querySelector('meta[name="csrf-token"]');
const refreshUrl = () => document.querySelector('meta[name="csrf-refresh"]')?.content;

let refreshing = null;

async function refreshCsrfToken() {
    const url = refreshUrl();
    if (!url) return null;

    refreshing ??= fetch(url, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin',
        cache: 'no-store',
    })
        .then((response) => (response.ok ? response.json() : null))
        .then((data) => {
            if (data?.token) csrfMeta()?.setAttribute('content', data.token);
            return data?.token ?? null;
        })
        .catch(() => null)
        .finally(() => {
            refreshing = null;
        });

    return refreshing;
}

window.refreshCsrfToken = refreshCsrfToken;

axios.interceptors.request.use((config) => {
    const token = csrfMeta()?.content;
    if (token) config.headers['X-CSRF-TOKEN'] = token;
    return config;
});

axios.interceptors.response.use(
    (response) => response,
    async (error) => {
        const { config, response } = error;

        if (response?.status === 419 && config && !config.__csrfRetried) {
            config.__csrfRetried = true;
            const token = await refreshCsrfToken();

            if (token) {
                config.headers['X-CSRF-TOKEN'] = token;
                return axios(config);
            }

            response.data = {
                ...(typeof response.data === 'object' ? response.data : {}),
                message: 'Your session has expired. Please refresh the page and sign in again.',
            };
        }

        return Promise.reject(error);
    },
);
