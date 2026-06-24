<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Панель управления') ?> — Мята</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-logo">Мята — Панель</div>
        <nav class="admin-nav">
            <a href="/admin/orders" class="<?= str_contains($_SERVER['REQUEST_URI'], '/admin/orders') ? 'active' : '' ?>">Заказы</a>
            <a href="/admin/bouquets" class="<?= str_contains($_SERVER['REQUEST_URI'], '/admin/bouquets') ? 'active' : '' ?>">Букеты</a>
            <a href="/admin/flowers" class="<?= str_contains($_SERVER['REQUEST_URI'], '/admin/flowers') ? 'active' : '' ?>">Цветы</a>
        </nav>
        <a href="/logout" class="admin-logout">Выйти</a>
    </aside>
    <div class="admin-content">
        <header class="admin-header">
            <h1 class="admin-page-title"><?= e($title ?? '') ?></h1>
        </header>
        <main class="admin-main">
            <?= $content ?>
        </main>
    </div>
</div>
<script src="/js/admin.js"></script>
</body>
</html>
