<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

session_start();

// Load .env
$envPath = dirname(__DIR__) . '/.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
        putenv(trim($k) . '=' . trim($v));
    }
}

$srcDir = dirname(__DIR__) . '/src';

require $srcDir . '/Database.php';
require $srcDir . '/helpers.php';
require $srcDir . '/Router.php';
require $srcDir . '/Controllers/HomeController.php';
require $srcDir . '/Controllers/CatalogController.php';
require $srcDir . '/Controllers/AuthController.php';
require $srcDir . '/Controllers/CartController.php';
require $srcDir . '/Controllers/OrderController.php';
require $srcDir . '/Controllers/AdminController.php';

$router = new Router();

// Public routes
$router->get('/',           [HomeController::class, 'index']);
$router->get('/contacts',   [HomeController::class, 'contacts']);

$router->get('/catalog',        [CatalogController::class, 'index']);
$router->get('/catalog/{id}',   [CatalogController::class, 'show']);

$router->get('/login',    [AuthController::class, 'loginForm']);
$router->post('/login',   [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register',[AuthController::class, 'register']);
$router->get('/logout',   [AuthController::class, 'logout']);

// Client routes
$router->get('/cart',             [CartController::class, 'index']);
$router->post('/cart/add',        [CartController::class, 'add']);
$router->post('/cart/update',     [CartController::class, 'update']);

$router->post('/order',                    [OrderController::class, 'create']);
$router->get('/orders',                    [OrderController::class, 'index']);
$router->post('/orders/{id}/delete',       [OrderController::class, 'delete']);

// Admin routes
$router->get('/admin',              [AdminController::class, 'dashboard']);
$router->get('/admin/orders',       [AdminController::class, 'orders']);
$router->post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus']);

$router->get('/admin/bouquets',             [AdminController::class, 'bouquets']);
$router->post('/admin/bouquets/create',     [AdminController::class, 'createBouquet']);
$router->get('/admin/bouquets/{id}/edit',   [AdminController::class, 'editBouquetForm']);
$router->post('/admin/bouquets/{id}/edit',  [AdminController::class, 'editBouquet']);
$router->post('/admin/bouquets/{id}/delete',[AdminController::class, 'deleteBouquet']);

$router->get('/admin/flowers',              [AdminController::class, 'flowers']);
$router->post('/admin/flowers/create',      [AdminController::class, 'createFlower']);
$router->post('/admin/flowers/{id}/delete', [AdminController::class, 'deleteFlower']);

$router->dispatch();
