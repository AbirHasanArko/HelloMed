import './bootstrap';

// ── Modules ───────────────────────────────────────────────────────────────────
import { initNotifications }  from './modules/notifications';
import { initPaymentToggle }  from './modules/payment-toggle';
import { initAjaxCart }       from './modules/cart';

// ── Axios CSRF Setup ──────────────────────────────────────────────────────────
// Read the CSRF token from the <meta name="csrf-token"> tag injected by
// the Blade layout, and attach it to every Axios request automatically.
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}

// ── Init on DOM Ready ─────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {

    // Notifications — only for authenticated users.
    // The Blade layout sets data-authenticated="1" on <body> when @auth.
    const isAuthenticated = document.body.dataset.authenticated === '1';
    if (isAuthenticated) {
        initNotifications({ pollIntervalMs: 60000 });
    }

    // Payment method toggle — appointment booking page
    initPaymentToggle(
        'payment-method-select',
        'mobile-payment-details',
        'payment-provider-name'
    );

    // Payment method toggle — medicine shop cart
    initPaymentToggle(
        'cart-payment-method-select',
        'cart-mobile-payment-details',
        'cart-payment-provider-name'
    );

    // AJAX cart operations — medicine shop cart page
    initAjaxCart();
});
