<div class="admin-back">
    <a href="/admin/bouquets">← Назад к списку</a>
</div>

<?php if (!empty($errors ?? [])): ?>
<div class="form-error-box">Проверьте заполнение формы.</div>
<?php endif; ?>

<form method="POST" action="/admin/bouquets/<?= $bouquet['id'] ?>/edit" enctype="multipart/form-data" class="admin-form">
    <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
    <?php include __DIR__ . '/bouquet_form.php'; ?>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="/admin/bouquets" class="btn">Отмена</a>
    </div>
</form>
