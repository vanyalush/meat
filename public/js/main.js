// Slider
(function () {
    const track = document.getElementById('sliderTrack');
    const dots  = document.querySelectorAll('.dot');
    if (!track) return;

    const items = track.querySelectorAll('.slider-item');
    let current = 0;
    const total = items.length;
    const itemWidth = 224; // 200px + 24px gap

    function goTo(index) {
        current = (index + total) % total;
        track.style.transform = `translateX(-${current * itemWidth}px)`;
        dots.forEach((d, i) => d.classList.toggle('active', i === current));
    }

    document.getElementById('sliderPrev')?.addEventListener('click', () => goTo(current - 1));
    document.getElementById('sliderNext')?.addEventListener('click', () => goTo(current + 1));
    dots.forEach((d, i) => d.addEventListener('click', () => goTo(i)));

    setInterval(() => goTo(current + 1), 4000);
})();

// Toast
function showToast(msg, isError = false) {
    let t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.className = 'toast' + (isError ? ' error' : '');
    t.classList.add('show');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.remove('show'), 3000);
}

// Cart counter update
function updateCartBadge(count) {
    let badge = document.querySelector('.cart-badge');
    const link = document.querySelector('.cart-link');
    if (!link) return;
    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            link.appendChild(badge);
        }
        badge.textContent = count;
    } else if (badge) {
        badge.remove();
    }
}

// Add to cart buttons
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btn-add-cart');
    if (!btn) return;

    const id = btn.dataset.id;
    btn.disabled = true;

    fetch('/cart/add', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: new URLSearchParams({ bouquet_id: id, _token: getCsrfToken() }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Добавлено в корзину');
            updateCartBadge(data.cartCount);
        } else {
            showToast(data.message || 'Ошибка', true);
        }
    })
    .catch(() => showToast('Ошибка соединения', true))
    .finally(() => { btn.disabled = false; });
});

function getCsrfToken() {
    const el = document.querySelector('input[name="_token"]');
    return el ? el.value : '';
}

// Cart page operations
(function () {
    const cartItems = document.getElementById('cartItems');
    if (!cartItems) return;

    cartItems.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-action]');
        if (!btn) return;

        const action = btn.dataset.action;
        const id = btn.dataset.id || btn.closest('[data-cart-id]')?.dataset.cartId;
        if (!id) return;

        fetch('/cart/update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: new URLSearchParams({ cart_id: id, action, _token: getCsrfToken() }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            updateCartBadge(data.cartCount);

            const itemEl = cartItems.querySelector(`[data-cart-id="${id}"]`);
            if (action === 'remove' || (action === 'decrease' && !data.items.find(i => String(i.id) === String(id)))) {
                if (itemEl) itemEl.remove();
            } else {
                const found = data.items.find(i => String(i.id) === String(id));
                if (found && itemEl) {
                    const qtyEl = itemEl.querySelector('.qty-val');
                    if (qtyEl) qtyEl.textContent = found.quantity;
                    const subEl = itemEl.querySelector('.cart-item-subtotal');
                    if (subEl) subEl.textContent = formatPrice(found.price * found.quantity);
                }
            }

            const totalEl = document.getElementById('cartTotal');
            if (totalEl) totalEl.textContent = formatPrice(data.total);
        });
    });

    function formatPrice(n) {
        return new Intl.NumberFormat('ru-RU').format(Math.round(n)) + ' руб.';
    }
})();

// Card text toggle
(function () {
    const cb = document.getElementById('hasCard');
    const group = document.getElementById('cardTextGroup');
    if (!cb || !group) return;

    cb.addEventListener('change', () => {
        group.style.display = cb.checked ? 'block' : 'none';
    });
})();

// Registration form - AJAX validation
(function () {
    const form = document.getElementById('registerForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const data = new FormData(form);
        // checkbox fix
        if (!form.querySelector('[name="rules"]').checked) {
            data.set('rules', '');
        } else {
            data.set('rules', '1');
        }

        fetch('/register', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: new URLSearchParams(data),
        })
        .then(r => r.json())
        .then(resp => {
            if (resp.success) {
                window.location.href = resp.redirect;
            } else {
                showFieldErrors(resp.errors || {});
            }
        })
        .catch(() => showToast('Ошибка соединения', true));
    });

    function clearErrors() {
        form.querySelectorAll('.field-error').forEach(el => el.textContent = '');
    }

    function showFieldErrors(errors) {
        Object.entries(errors).forEach(([field, msg]) => {
            const el = form.querySelector(`[data-field="${field}"]`);
            if (el) el.textContent = msg;
        });
    }
})();

// Order form - validate before submit
(function () {
    const form = document.getElementById('orderForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        const hasCard = form.querySelector('#hasCard')?.checked;
        const cardText = form.querySelector('[name="card_text"]')?.value?.trim();

        if (hasCard && !cardText) {
            e.preventDefault();
            const el = form.querySelector('[data-field="card_text"]');
            if (el) el.textContent = 'Введите текст открытки';
            showToast('Введите текст открытки', true);
        }
    });
})();
