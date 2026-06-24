<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Мята') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="/" class="logo">Мята</a>
        <nav class="site-nav">
            <a href="/" class="<?= ($_SERVER['REQUEST_URI'] === '/' ? 'active' : '') ?>">О нас</a>
            <a href="/catalog" class="<?= (str_starts_with($_SERVER['REQUEST_URI'], '/catalog') ? 'active' : '') ?>">Каталог</a>
            <a href="/contacts" class="<?= (str_starts_with($_SERVER['REQUEST_URI'], '/contacts') ? 'active' : '') ?>">Где нас найти?</a>
        </nav>
        <div class="header-auth">
            <?php if ($user): ?>
                <?php if ($user['role'] !== 'admin'): ?>
                    <a href="/cart" class="cart-link">
                        Корзина
                        <?php $cc = cartCount(); if ($cc > 0): ?>
                            <span class="cart-badge"><?= $cc ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="/orders">Заказы</a>
                <?php else: ?>
                    <a href="/admin/orders">Панель</a>
                <?php endif; ?>
                <a href="/logout">Выйти</a>
            <?php else: ?>
                <a href="/login">Вход</a>
                <a href="/register" class="btn-accent">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="site-main">
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <span>Букетная мастерская «Мята»</span>
    </div>
</footer>

<script src="/js/main.js"></script>
</body>
</html>
