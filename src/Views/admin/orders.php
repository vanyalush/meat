<div class="admin-filters">
    <a href="/admin/orders" class="filter-tag <?= $status === '' ? 'active' : '' ?>">Все</a>
    <a href="/admin/orders?status=new" class="filter-tag <?= $status === 'new' ? 'active' : '' ?>">Новые</a>
    <a href="/admin/orders?status=confirmed" class="filter-tag <?= $status === 'confirmed' ? 'active' : '' ?>">Подтвержденные</a>
    <a href="/admin/orders?status=cancelled" class="filter-tag <?= $status === 'cancelled' ? 'active' : '' ?>">Отмененные</a>
</div>

<?php if (empty($orders)): ?>
    <p class="empty-state">Заказов не найдено.</p>
<?php else: ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Дата</th>
            <th>Клиент</th>
            <th>Адрес доставки</th>
            <th>Сумма</th>
            <th>Статус</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
            <td>
                <?= e(trim(($o['surname'] ?? '') . ' ' . ($o['name'] ?? ''))) ?>
            </td>
            <td><?= e($o['recipient_address']) ?></td>
            <td><?= formatPrice($o['total_price']) ?></td>
            <td><span class="status-badge status-<?= e($o['status']) ?>"><?= statusLabel($o['status']) ?></span></td>
            <td>
                <?php if ($o['status'] === 'new'): ?>
                <div class="table-actions">
                    <form method="POST" action="/admin/orders/<?= $o['id'] ?>/status" style="display:inline">
                        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="btn-sm btn-success">Подтвердить</button>
                    </form>
                    <button class="btn-sm btn-danger" onclick="openCancelModal(<?= $o['id'] ?>)">Отменить</button>
                </div>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="modal" id="cancelModal" style="display:none">
    <div class="modal-box">
        <h2>Отмена заказа</h2>
        <form method="POST" id="cancelForm">
            <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="status" value="cancelled">
            <div class="form-group">
                <label>Причина отмены</label>
                <textarea name="cancel_reason" rows="3" style="width:100%"></textarea>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Отменить заказ</button>
                <button type="button" class="btn" onclick="closeCancelModal()">Назад</button>
            </div>
        </form>
    </div>
</div>
