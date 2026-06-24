<div class="form-group">
    <label>Название *</label>
    <input type="text" name="name" value="<?= e(($bouquet ?? $old ?? [])['name'] ?? '') ?>">
    <span class="field-error"><?= e(($errors ?? [])['name'] ?? '') ?></span>
</div>
<div class="form-group">
    <label>Описание</label>
    <textarea name="description" rows="3"><?= e(($bouquet ?? $old ?? [])['description'] ?? '') ?></textarea>
</div>
<div class="form-row">
    <div class="form-group">
        <label>Цена (руб.) *</label>
        <input type="number" name="price" step="0.01" min="0" value="<?= e(($bouquet ?? $old ?? [])['price'] ?? '') ?>">
        <span class="field-error"><?= e(($errors ?? [])['price'] ?? '') ?></span>
    </div>
    <div class="form-group">
        <label>Рейтинг (0–5)</label>
        <input type="number" name="rating" step="0.1" min="0" max="5" value="<?= e(($bouquet ?? $old ?? [])['rating'] ?? '0') ?>">
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label>Размер</label>
        <input type="text" name="size" value="<?= e(($bouquet ?? $old ?? [])['size'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label>Упаковка</label>
        <input type="text" name="packaging" value="<?= e(($bouquet ?? $old ?? [])['packaging'] ?? '') ?>">
    </div>
</div>
<div class="form-group">
    <label>Фото</label>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
</div>
<div class="form-group">
    <label>Состав (цветы)</label>
    <div class="checkbox-group">
        <?php foreach ($flowers as $fl): ?>
        <label class="check-label">
            <input type="checkbox" name="flowers[]" value="<?= $fl['id'] ?>"
                <?= in_array($fl['id'], $selectedFlowers ?? []) ? 'checked' : '' ?>>
            <?= e($fl['name']) ?>
        </label>
        <?php endforeach; ?>
    </div>
</div>
<div class="form-row">
    <div class="form-group form-check">
        <label>
            <input type="checkbox" name="is_available" value="1"
                <?= (!isset($bouquet) || ($bouquet['is_available'] ?? true)) ? 'checked' : '' ?>>
            В наличии
        </label>
    </div>
    <div class="form-group form-check">
        <label>
            <input type="checkbox" name="is_published" value="1"
                <?= (!isset($bouquet) || ($bouquet['is_published'] ?? true)) ? 'checked' : '' ?>>
            Опубликован
        </label>
    </div>
</div>
