<div class="container bouquet-page">
    <a href="/catalog" class="back-link">← Каталог</a>

    <div class="bouquet-detail">
        <div class="bouquet-detail-img">
            <?php if ($bouquet['image'] && file_exists(__DIR__ . '/../../public/uploads/' . $bouquet['image'])): ?>
                <img src="/uploads/<?= e($bouquet['image']) ?>" alt="<?= e($bouquet['name']) ?>">
            <?php else: ?>
                <div class="img-placeholder large"><?= mb_substr($bouquet['name'], 0, 1) ?></div>
            <?php endif; ?>
        </div>
        <div class="bouquet-detail-info">
            <h1 class="bouquet-detail-name"><?= e($bouquet['name']) ?></h1>
            <p class="bouquet-detail-price"><?= formatPrice($bouquet['price']) ?></p>

            <?php if ($bouquet['description']): ?>
                <p class="bouquet-detail-desc"><?= nl2br(e($bouquet['description'])) ?></p>
            <?php endif; ?>

            <table class="bouquet-specs">
                <?php if ($bouquet['size']): ?>
                <tr>
                    <td>Размер</td>
                    <td><?= e($bouquet['size']) ?></td>
                </tr>
                <?php endif; ?>
                <?php if ($bouquet['packaging']): ?>
                <tr>
                    <td>Упаковка</td>
                    <td><?= e($bouquet['packaging']) ?></td>
                </tr>
                <?php endif; ?>
                <?php if (!empty($bouquetFlowers)): ?>
                <tr>
                    <td>Состав</td>
                    <td><?= e(implode(', ', array_column($bouquetFlowers, 'name'))) ?></td>
                </tr>
                <?php endif; ?>
                <?php if ($bouquet['rating'] > 0): ?>
                <tr>
                    <td>Рейтинг</td>
                    <td><?= number_format($bouquet['rating'], 1) ?> / 5</td>
                </tr>
                <?php endif; ?>
            </table>

            <?php if (!$bouquet['is_available']): ?>
                <p class="unavailable-text">Нет в наличии</p>
            <?php elseif (isset($user) && $user && $user['role'] !== 'admin'): ?>
                <button class="btn btn-primary btn-add-cart" data-id="<?= $bouquet['id'] ?>">
                    В корзину
                </button>
            <?php elseif (!isset($user) || !$user): ?>
                <p class="auth-hint"><a href="/login">Войдите</a>, чтобы добавить в корзину</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>
