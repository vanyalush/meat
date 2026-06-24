<?php

function e(string $val): string
{
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function isAjax(): bool
{
    return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
        || ($_SERVER['CONTENT_TYPE'] ?? '') === 'application/json';
}

function json(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) return null;
    static $user = null;
    if ($user === null) {
        $user = Database::fetch('SELECT * FROM users WHERE id = ?', [$_SESSION['user_id']]);
    }
    return $user;
}

function requireAuth(): void
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }
}

function requireAdmin(): void
{
    $user = currentUser();
    if (!$user || $user['role'] !== 'admin') {
        http_response_code(403);
        render('error', ['message' => 'Доступ запрещен', 'title' => 'Ошибка']);
        exit;
    }
}

function render(string $view, array $data = []): void
{
    extract($data);
    $title = $title ?? 'Мята';
    $user = currentUser();

    ob_start();
    require __DIR__ . '/Views/' . $view . '.php';
    $content = ob_get_clean();

    require __DIR__ . '/Views/_layout.php';
}

function renderAdmin(string $view, array $data = []): void
{
    requireAdmin();
    extract($data);
    $title = ($title ?? 'Панель управления') . ' — Мята';
    $user = currentUser();

    ob_start();
    require __DIR__ . '/Views/admin/' . $view . '.php';
    $content = ob_get_clean();

    require __DIR__ . '/Views/admin/_layout.php';
}

function cartCount(): int
{
    if (!isset($_SESSION['user_id'])) return 0;
    $count = Database::fetchColumn(
        'SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?',
        [$_SESSION['user_id']]
    );
    return (int)$count;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid CSRF token');
    }
}

function bouquetImageUrl(?string $image): string
{
    if ($image && file_exists(__DIR__ . '/../public/uploads/' . $image)) {
        return '/uploads/' . $image;
    }
    return '/img/no-image.svg';
}

function formatPrice(string|float $price): string
{
    return number_format((float)$price, 0, ',', ' ') . ' руб.';
}

function statusLabel(string $status): string
{
    return match ($status) {
        'new'       => 'Новый',
        'confirmed' => 'Подтвержден',
        'cancelled' => 'Отменен',
        default     => $status,
    };
}
