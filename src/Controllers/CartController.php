<?php

class CartController
{
    public function index(): void
    {
        requireAuth();
        $userId = $_SESSION['user_id'];

        $items = Database::fetchAll(
            'SELECT c.id, c.quantity, b.id AS bouquet_id, b.name, b.price, b.image, b.is_available
             FROM cart c JOIN bouquets b ON b.id = c.bouquet_id
             WHERE c.user_id = ?
             ORDER BY c.id',
            [$userId]
        );

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));

        render('cart', [
            'title' => 'Корзина — Мята',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add(): void
    {
        requireAuth();
        $bouquetId = (int)($_POST['bouquet_id'] ?? 0);

        $bouquet = Database::fetch(
            'SELECT * FROM bouquets WHERE id = ? AND is_published = TRUE',
            [$bouquetId]
        );

        if (!$bouquet) {
            json(['success' => false, 'message' => 'Букет не найден']);
        }

        if (!$bouquet['is_available']) {
            json(['success' => false, 'message' => 'Этот букет сейчас недоступен']);
        }

        $userId = $_SESSION['user_id'];
        $existing = Database::fetch(
            'SELECT id, quantity FROM cart WHERE user_id = ? AND bouquet_id = ?',
            [$userId, $bouquetId]
        );

        if ($existing) {
            Database::query(
                'UPDATE cart SET quantity = quantity + 1 WHERE id = ?',
                [$existing['id']]
            );
        } else {
            Database::query(
                'INSERT INTO cart (user_id, bouquet_id, quantity) VALUES (?, ?, 1)',
                [$userId, $bouquetId]
            );
        }

        $count = (int)Database::fetchColumn(
            'SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?',
            [$userId]
        );

        json(['success' => true, 'cartCount' => $count]);
    }

    public function update(): void
    {
        requireAuth();
        $cartId  = (int)($_POST['cart_id'] ?? 0);
        $action  = $_POST['action'] ?? '';
        $userId  = $_SESSION['user_id'];

        $item = Database::fetch(
            'SELECT * FROM cart WHERE id = ? AND user_id = ?',
            [$cartId, $userId]
        );

        if (!$item) {
            json(['success' => false, 'message' => 'Не найдено']);
        }

        if ($action === 'increase') {
            Database::query('UPDATE cart SET quantity = quantity + 1 WHERE id = ?', [$cartId]);
        } elseif ($action === 'decrease') {
            if ($item['quantity'] <= 1) {
                Database::query('DELETE FROM cart WHERE id = ?', [$cartId]);
            } else {
                Database::query('UPDATE cart SET quantity = quantity - 1 WHERE id = ?', [$cartId]);
            }
        } elseif ($action === 'remove') {
            Database::query('DELETE FROM cart WHERE id = ?', [$cartId]);
        }

        $this->returnCartState($userId);
    }

    private function returnCartState(int $userId): never
    {
        $items = Database::fetchAll(
            'SELECT c.id, c.quantity, b.id AS bouquet_id, b.name, b.price
             FROM cart c JOIN bouquets b ON b.id = c.bouquet_id
             WHERE c.user_id = ?',
            [$userId]
        );
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        $count = array_sum(array_column($items, 'quantity'));

        json(['success' => true, 'items' => $items, 'total' => $total, 'cartCount' => $count]);
    }
}
