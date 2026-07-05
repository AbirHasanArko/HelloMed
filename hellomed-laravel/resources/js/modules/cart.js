/**
 * cart.js
 *
 * AJAX-driven medicine cart operations.
 *
 * Intercepts the existing cart update/remove form submissions
 * and replaces them with Axios API calls for a smoother UX
 * (no full page reload). Falls back gracefully if the API
 * call fails by submitting the form the traditional way.
 *
 * Expects the cart table rows to have:
 *   - data-medicine-id on the <tr>
 *   - a quantity <input> named "quantity" within update forms
 *   - buttons with class "btn-cart-update" and "btn-cart-remove"
 *
 * This is a progressive enhancement — the underlying forms still
 * work without JavaScript.
 */
export function initAjaxCart() {
    const cartTable = document.getElementById('cart-table');
    if (!cartTable) return;

    const totalEl     = document.getElementById('cart-total');
    const countBadge  = document.getElementById('cart-item-count');

    // ── Helper: update totals displayed on page ───────────────────────────────

    function refreshCartDisplay(data) {
        // Reload the page to reflect server-side cart state accurately.
        // A full re-fetch is safest here to avoid stale UI edge cases.
        // For an optimistic update the caller can modify the DOM before calling this.
        if (data.item_count === 0) {
            window.location.reload();
            return;
        }

        if (totalEl && data.total !== undefined) {
            totalEl.innerText = 'BDT ' + parseFloat(data.total).toFixed(2);
        }
        if (countBadge && data.item_count !== undefined) {
            countBadge.innerText = data.item_count;
        }
    }

    // ── Update quantity ───────────────────────────────────────────────────────

    cartTable.querySelectorAll('.cart-update-form').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const medicineId = this.dataset.medicineId;
            const qty        = parseInt(this.querySelector('input[name="quantity"]').value, 10);

            try {
                const { data } = await window.axios.patch(
                    `/api/cart/${medicineId}`,
                    { quantity: qty }
                );

                // Optimistically remove the row if qty is 0
                if (qty <= 0) {
                    this.closest('tr')?.remove();
                }

                refreshCartDisplay(data);
            } catch (err) {
                console.error('[Cart] update failed, falling back to form submit:', err);
                // Remove the event listener guard and re-submit
                this.removeEventListener('submit', arguments.callee);
                this.submit();
            }
        });
    });

    // ── Remove item ───────────────────────────────────────────────────────────

    cartTable.querySelectorAll('.cart-remove-form').forEach(form => {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const medicineId = this.dataset.medicineId;
            const row        = this.closest('tr');

            try {
                const { data } = await window.axios.delete(`/api/cart/${medicineId}`);

                // Optimistically remove the row
                row?.remove();

                refreshCartDisplay(data);
            } catch (err) {
                console.error('[Cart] remove failed, falling back to form submit:', err);
                this.removeEventListener('submit', arguments.callee);
                this.submit();
            }
        });
    });
}
