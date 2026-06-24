<div class="admin-actions-bar">
    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='flex'">
        Добавить букет
    </button>
</div>

<?php if (!empty($errors ?? [])): ?>
<div class="form-error-box">Проверьте заполнение формы.</div>
<?php endif; ?>

<?php if (empty($bouquets)): ?>
    <p class="empty-state">Букетов пока нет.</p>
<?php else: ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Фото</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Рейтинг</th>
            <th>В наличии</th>
            <th>Опубликован</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($bouquets as $b): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td>
                <?php if ($b['image'] && file_exists(__DIR__ . '/../../../public/uploads/' . $b['image'])): ?>
                    <img src="/uploads/<?= e($b['image']) ?>" style="width:50px;height:50px;object-fit:cover;">
                <?php else: ?>
                    <div class="img-placeholder" style="width:50px;height:50px;font-size:1rem"><?= mb_substr($b['name'],0,1) ?></div>
                <?php endif; ?>
            </td>
            <td><?= e($b['name']) ?></td>
            <td><?= formatPrice($b['price']) ?></td>
            <td><?= number_format($b['rating'],1) ?></td>
            <td><?= $b['is_available'] ? 'Да' : 'Нет' ?></td>
            <td><?= $b['is_published'] ? 'Да' : 'Нет' ?></td>
            <td>
                <div class="table-actions">
                    <a href="/admin/bouquets/<?= $b['id'] ?>/edit" class="btn-sm">Редактировать</a>
                    <form method="POST" action="/admin/bouquets/<?= $b['id'] ?>/delete" style="display:inline"
                          onsubmit="return confirm('Удалить букет?')">
                        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                        <button type="submit" class="btn-sm btn-danger">Удалить</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="modal" id="addModal" style="display:none">
    <div class="modal-box modal-box-lg">
        <h2>Новый букет</h2>
        <form method="POST" action="/admin/bouquets/create" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
            <?php include __DIR__ . '/bouquet_form.php'; ?>
            <div class="modal-actions">
                <button type="submit" class="btn btn-primary">Создать</button>
                <button type="button" class="btn" onclick="document.getElementById('addModal').style.display='none'">Отмена</button>
            </div>
        </form>
    </div>
</div>
