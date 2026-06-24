<div class="container orders-page">
    <h1 class="page-title">Мои заказы</h1>

    <?php if (empty($orders)): ?>
        <p class="empty-state">У вас пока нет заказов. <a href="/catalog">Перейти в каталог</a></p>
    <?php else: ?>
    <div class="orders-list">
        <?php foreach ($orders as $o): ?>
        <div class="order-card status-<?= e($o['status']) ?>">
            <div class="order-card-head">
                <span class="order-id">Заказ #<?= $o['id'] ?></span>
                <span class="order-status"><?= statusLabel($o['status']) ?></span>
                <span class="order-date"><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></span>
            </div>
            <div class="order-card-body">
                <div class="order-detail">
                    <span>Получатель</span>
                    <span><?= e($o['recipient_name']) ?></span>
                </div>
                <div class="order-detail">
                    <span>Телефон получателя</span>
                    <span><?= e($o['recipient_phone']) ?></span>
                </div>
                <div class="order-detail">
                    <span>Адрес</span>
                    <span><?= e($o['recipient_address']) ?></span>
                </div>
                <div class="order-detail">
                    <span>Доставка</span>
                    <span><?= date('d.m.Y', strtotime($o['delivery_date'])) ?> в <?= substr($o['delivery_time'], 0, 5) ?></span>
                </div>
                <div class="order-detail">
                    <span>Сумма</span>
                    <span><?= formatPrice($o['total_price']) ?></span>
                </div>
                <?php if ($o['status'] === 'cancelled' && $o['cancel_reason']): ?>
                <div class="order-detail">
                    <span>Причина отмены</span>
                    <span><?= e($o['cancel_reason']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($o['status'] === 'new'): ?>
            <div class="order-card-foot">
                <form method="POST" action="/orders/<?= $o['id'] ?>/delete" onsubmit="return confirm('Удалить заказ?')">
                    <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit" class="btn btn-danger-sm">Удалить</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
