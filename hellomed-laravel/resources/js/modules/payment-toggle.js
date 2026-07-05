/**
 * payment-toggle.js
 *
 * Handles showing/hiding mobile payment details (bKash / Nagad)
 * based on the selected payment method.
 *
 * Usage: call initPaymentToggle() with the IDs of the relevant elements.
 *
 * @param {string} selectId    - ID of the <select> payment method element
 * @param {string} detailsId   - ID of the <div> containing mobile payment instructions
 * @param {string} [providerSpanId] - Optional ID of a <span> showing the provider name
 */
export function initPaymentToggle(selectId, detailsId, providerSpanId = null) {
    const select = document.getElementById(selectId);
    const details = document.getElementById(detailsId);

    if (!select || !details) return;

    const providerSpan = providerSpanId ? document.getElementById(providerSpanId) : null;
    const mobileProviders = ['bkash', 'nagad'];

    function updateVisibility() {
        const isMobile = mobileProviders.includes(select.value);
        details.style.display = isMobile ? 'block' : 'none';

        if (providerSpan && isMobile) {
            providerSpan.innerText = select.value === 'bkash' ? 'bKash' : 'Nagad';
        }
    }

    select.addEventListener('change', updateVisibility);

    // Run once on load to handle old() values after a validation error
    updateVisibility();
}
