<div class="container catalog-page">
    <h1 class="page-title">Каталог</h1>

    <div class="catalog-controls">
        <div class="filter-group">
            <span class="filter-label">Сортировка:</span>
            <a href="?sort=new<?= $flowerId ? '&flower='.$flowerId : '' ?>" class="filter-tag <?= $sort === 'new' ? 'active' : '' ?>">Новые</a>
            <a href="?sort=rating<?= $flowerId ? '&flower='.$flowerId : '' ?>" class="filter-tag <?= $sort === 'rating' ? 'active' : '' ?>">По рейтингу</a>
            <a href="?sort=name<?= $flowerId ? '&flower='.$flowerId : '' ?>" class="filter-tag <?= $sort === 'name' ? 'active' : '' ?>">По названию</a>
            <a href="?sort=price<?= $flowerId ? '&flower='.$flowerId : '' ?>" class="filter-tag <?= $sort === 'price' ? 'active' : '' ?>">По цене</a>
        </div>
        <div class="filter-group">
            <span class="filter-label">Состав:</span>
            <a href="?sort=<?= e($sort) ?>" class="filter-tag <?= $flowerId === 0 ? 'active' : '' ?>">Все</a>
            <?php foreach ($flowers as $fl): ?>
                <a href="?sort=<?= e($sort) ?>&flower=<?= $fl['id'] ?>" class="filter-tag <?= $flowerId === (int)$fl['id'] ? 'active' : '' ?>">
                    с <?= e(mb_strtolower($fl['name'])) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($bouquets)): ?>
        <p class="empty-state">По выбранному фильтру ничего не найдено.</p>
    <?php else: ?>
    <div class="catalog-grid">
        <?php foreach ($bouquets as $b): ?>
        <div class="bouquet-card">
            <a href="/catalog/<?= $b['id'] ?>" class="bouquet-card-link">
                <div class="bouquet-card-img">
                    <?php if ($b['image'] && file_exists(__DIR__ . '/../../public/uploads/' . $b['image'])): ?>
                        <img src="/uploads/<?= e($b['image']) ?>" alt="<?= e($b['name']) ?>">
                    <?php else: ?>
                        <div class="img-placeholder"><?= mb_substr($b['name'], 0, 1) ?></div>
                    <?php endif; ?>
                    <?php if (!$b['is_available']): ?>
                        <span class="unavailable-badge">Нет в наличии</span>
                    <?php endif; ?>
                </div>
                <div class="bouquet-card-info">
                    <p class="bouquet-card-name"><?= e($b['name']) ?></p>
                    <p class="bouquet-card-price"><?= formatPrice($b['price']) ?></p>
                </div>
            </a>
            <?php if (isset($user) && $user && $user['role'] !== 'admin'): ?>
                <button class="btn btn-add-cart" data-id="<?= $b['id'] ?>"
                    <?= !$b['is_available'] ? 'disabled' : '' ?>>
                    В корзину
                </button>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<div class="toast" id="toast"></div>
