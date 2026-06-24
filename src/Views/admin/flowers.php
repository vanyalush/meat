<div class="admin-actions-bar">
    <form method="POST" action="/admin/flowers/create" class="inline-form">
        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
        <input type="text" name="name" placeholder="Название цветка" required>
        <button type="submit" class="btn btn-primary">Добавить</button>
    </form>
</div>

<?php if (empty($flowers)): ?>
    <p class="empty-state">Цветков не добавлено.</p>
<?php else: ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Название</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($flowers as $f): ?>
        <tr>
            <td><?= $f['id'] ?></td>
            <td><?= e($f['name']) ?></td>
            <td>
                <form method="POST" action="/admin/flowers/<?= $f['id'] ?>/delete" style="display:inline"
                      onsubmit="return confirm('Удалить цветок?')">
                    <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit" class="btn-sm btn-danger">Удалить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
