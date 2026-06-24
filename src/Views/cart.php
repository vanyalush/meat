<div class="container cart-page">
    <h1 class="page-title">Корзина</h1>

    <?php if (empty($items)): ?>
        <p class="empty-state">Корзина пуста. <a href="/catalog">Перейти в каталог</a></p>
    <?php else: ?>

    <div class="cart-layout">
        <div class="cart-items" id="cartItems">
            <?php foreach ($items as $item): ?>
            <div class="cart-item" data-cart-id="<?= $item['id'] ?>">
                <div class="cart-item-img">
                    <?php if ($item['image'] && file_exists(__DIR__ . '/../../public/uploads/' . $item['image'])): ?>
                        <img src="/uploads/<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>">
                    <?php else: ?>
                        <div class="img-placeholder small"><?= mb_substr($item['name'], 0, 1) ?></div>
                    <?php endif; ?>
                </div>
                <div class="cart-item-info">
                    <p class="cart-item-name"><?= e($item['name']) ?></p>
                    <p class="cart-item-price"><?= formatPrice($item['price']) ?></p>
                </div>
                <div class="cart-item-qty">
                    <button class="qty-btn" data-action="decrease" data-id="<?= $item['id'] ?>">−</button>
                    <span class="qty-val"><?= (int)$item['quantity'] ?></span>
                    <button class="qty-btn" data-action="increase" data-id="<?= $item['id'] ?>">+</button>
                </div>
                <p class="cart-item-subtotal"><?= formatPrice($item['price'] * $item['quantity']) ?></p>
                <button class="cart-item-remove" data-action="remove" data-id="<?= $item['id'] ?>">Удалить</button>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-sidebar">
            <div class="cart-total-block">
                <span>Итого</span>
                <span class="cart-total" id="cartTotal"><?= formatPrice($total) ?></span>
            </div>
        </div>
    </div>

    <form class="order-form" id="orderForm" method="POST" action="/order">
        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
        <h2 class="section-title">Оформление заказа</h2>

        <div class="form-section">
            <h3>Отправитель</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Телефон *</label>
                    <input type="tel" name="sender_phone" value="<?= e(($old ?? [])['sender_phone'] ?? '') ?>">
                    <span class="field-error" data-field="sender_phone"><?= e(($errors ?? [])['sender_phone'] ?? '') ?></span>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="sender_email" value="<?= e(($old ?? [])['sender_email'] ?? $user['email'] ?? '') ?>">
                    <span class="field-error" data-field="sender_email"><?= e(($errors ?? [])['sender_email'] ?? '') ?></span>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3>Получатель</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Имя *</label>
                    <input type="text" name="recipient_name" value="<?= e(($old ?? [])['recipient_name'] ?? '') ?>">
                    <span class="field-error" data-field="recipient_name"><?= e(($errors ?? [])['recipient_name'] ?? '') ?></span>
                </div>
                <div class="form-group">
                    <label>Телефон *</label>
                    <input type="tel" name="recipient_phone" value="<?= e(($old ?? [])['recipient_phone'] ?? '') ?>">
                    <span class="field-error" data-field="recipient_phone"><?= e(($errors ?? [])['recipient_phone'] ?? '') ?></span>
                </div>
            </div>
            <div class="form-group">
                <label>Адрес доставки *</label>
                <input type="text" name="recipient_address" value="<?= e(($old ?? [])['recipient_address'] ?? '') ?>">
                <span class="field-error" data-field="recipient_address"><?= e(($errors ?? [])['recipient_address'] ?? '') ?></span>
            </div>
        </div>

        <div class="form-section">
            <h3>Доставка</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Дата *</label>
                    <input type="date" name="delivery_date" value="<?= e(($old ?? [])['delivery_date'] ?? '') ?>" min="<?= date('Y-m-d') ?>">
                    <span class="field-error" data-field="delivery_date"><?= e(($errors ?? [])['delivery_date'] ?? '') ?></span>
                </div>
                <div class="form-group">
                    <label>Время *</label>
                    <input type="time" name="delivery_time" value="<?= e(($old ?? [])['delivery_time'] ?? '') ?>">
                    <span class="field-error" data-field="delivery_time"><?= e(($errors ?? [])['delivery_time'] ?? '') ?></span>
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-group form-check">
                <label>
                    <input type="checkbox" name="has_card" id="hasCard" <?= !empty(($old ?? [])['has_card']) ? 'checked' : '' ?>>
                    Добавить открытку
                </label>
            </div>
            <div class="form-group" id="cardTextGroup" style="display: <?= !empty(($old ?? [])['has_card']) ? 'block' : 'none' ?>">
                <label>Текст открытки *</label>
                <textarea name="card_text" rows="3"><?= e(($old ?? [])['card_text'] ?? '') ?></textarea>
                <span class="field-error" data-field="card_text"><?= e(($errors ?? [])['card_text'] ?? '') ?></span>
            </div>
        </div>

        <div class="form-section">
            <h3>Подтверждение</h3>
            <div class="form-group">
                <label>Введите ваш пароль *</label>
                <input type="password" name="confirm_password" autocomplete="current-password">
                <span class="field-error" data-field="confirm_password"><?= e(($errors ?? [])['confirm_password'] ?? '') ?></span>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Сформировать заказ</button>
    </form>

    <?php endif; ?>
</div>

<div class="toast" id="toast"></div>
