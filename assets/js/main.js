document.addEventListener('DOMContentLoaded', function () {

    // Hamburger nav toggle
    var navToggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.site-header__nav');
    if (navToggle && nav) {
        navToggle.addEventListener('click', function () {
            navToggle.classList.toggle('is-open');
            nav.classList.toggle('is-open');
        });
        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!navToggle.contains(e.target) && !nav.contains(e.target)) {
                navToggle.classList.remove('is-open');
                nav.classList.remove('is-open');
            }
        });
    }

    // Quantity +/- buttons
    function initQuantityButtons() {
        document.querySelectorAll('.quantity').forEach(function (wrapper) {
            if (wrapper.querySelector('.qty-btn')) return;

            var input = wrapper.querySelector('input.qty');
            if (!input) return;

            var minus = document.createElement('button');
            minus.type = 'button';
            minus.className = 'qty-btn qty-btn--minus';
            minus.textContent = '−';

            var plus = document.createElement('button');
            plus.type = 'button';
            plus.className = 'qty-btn qty-btn--plus';
            plus.textContent = '+';

            wrapper.insertBefore(minus, input);
            wrapper.appendChild(plus);

            minus.addEventListener('click', function () {
                var val = parseInt(input.value) || 1;
                var min = parseInt(input.min) || 1;
                if (val > min) {
                    input.value = val - 1;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            plus.addEventListener('click', function () {
                var val = parseInt(input.value) || 1;
                var max = parseInt(input.max);
                if (!max || val < max) {
                    input.value = val + 1;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        });
    }

    initQuantityButtons();

    // Re-init after WooCommerce updates fragments (cart page AJAX)
    document.body.addEventListener('updated_cart_totals', initQuantityButtons);
    document.body.addEventListener('wc_fragments_refreshed', initQuantityButtons);

    // Live subtotal on single product page
    function initSubtotal() {
        var form = document.querySelector('form.cart');
        if (!form) return;

        var subtotalEl = form.querySelector('.product-subtotal');
        if (!subtotalEl) {
            subtotalEl = document.createElement('p');
            subtotalEl.className = 'product-subtotal';
            var btn = form.querySelector('.single_add_to_cart_button');
            if (btn) btn.parentNode.insertBefore(subtotalEl, btn);
        }

        function getUnitPrice() {
            var priceEl = document.querySelector('.woocommerce-variation-price .woocommerce-Price-amount bdi')
                       || document.querySelector('.summary p.price .woocommerce-Price-amount bdi')
                       || document.querySelector('.summary span.price .woocommerce-Price-amount bdi');
            if (!priceEl) return null;
            var raw = priceEl.textContent.replace(/[^\d]/g, '');
            return parseInt(raw, 10);
        }

        function updateSubtotal() {
            var qty = parseInt(form.querySelector('input.qty')?.value) || 1;
            var unit = getUnitPrice();
            if (!unit || qty <= 1) { subtotalEl.textContent = ''; return; }
            var total = (unit * qty).toLocaleString();
            var currency = document.querySelector('.woocommerce-Price-currencySymbol')?.textContent || '';
            subtotalEl.innerHTML = 'Subtotal: <span>' + total + ' ' + currency + '</span>';
        }

        form.addEventListener('change', updateSubtotal);
        document.body.addEventListener('show_variation', updateSubtotal);
        document.body.addEventListener('hide_variation', function () { subtotalEl.textContent = ''; });
        updateSubtotal();
    }

    initSubtotal();

    // Auto-trigger "Update cart" when quantity changes on cart page
    var cartForm = document.querySelector('form.woocommerce-cart-form');
    if (cartForm) {
        cartForm.addEventListener('change', function (e) {
            if (e.target.classList.contains('qty')) {
                var updateBtn = cartForm.querySelector('[name="update_cart"]');
                if (updateBtn) {
                    updateBtn.disabled = false;
                    updateBtn.click();
                }
            }
        });
    }

});
