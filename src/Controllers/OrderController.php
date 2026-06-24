<?php

class OrderController
{
    public function create(): void
    {
        requireAuth();
        $userId = $_SESSION['user_id'];

        $items = Database::fetchAll(
            'SELECT c.id, c.quantity, b.id AS bouquet_id, b.name, b.price, b.is_available
             FROM cart c JOIN bouquets b ON b.id = c.bouquet_id
             WHERE c.user_id = ?',
            [$userId]
        );

        if (empty($items)) {
            redirect('/cart');
        }

        $data = [
            'sender_phone'      => trim($_POST['sender_phone'] ?? ''),
            'sender_email'      => trim($_POST['sender_email'] ?? ''),
            'recipient_name'    => trim($_POST['recipient_name'] ?? ''),
            'recipient_phone'   => trim($_POST['recipient_phone'] ?? ''),
            'recipient_address' => trim($_POST['recipient_address'] ?? ''),
            'delivery_date'     => trim($_POST['delivery_date'] ?? ''),
            'delivery_time'     => trim($_POST['delivery_time'] ?? ''),
            'has_card'          => !empty($_POST['has_card']),
            'card_text'         => trim($_POST['card_text'] ?? ''),
            'password'          => $_POST['confirm_password'] ?? '',
        ];

        $errors = [];

        if (!$data['sender_phone']) $errors['sender_phone'] = 'Укажите телефон';
        if (!$data['sender_email'] || !filter_var($data['sender_email'], FILTER_VALIDATE_EMAIL))
            $errors['sender_email'] = 'Укажите корректный email';
        if (!$data['recipient_name']) $errors['recipient_name'] = 'Укажите имя получателя';
        if (!$data['recipient_phone']) $errors['recipient_phone'] = 'Укажите телефон получателя';
        if (!$data['recipient_address']) $errors['recipient_address'] = 'Укажите адрес доставки';
        if (!$data['delivery_date']) $errors['delivery_date'] = 'Укажите дату доставки';
        if (!$data['delivery_time']) $errors['delivery_time'] = 'Укажите время доставки';
        if ($data['has_card'] && !$data['card_text']) $errors['card_text'] = 'Введите текст открытки';

        $user = currentUser();
        if (!password_verify($data['password'], $user['password'])) {
            $errors['confirm_password'] = 'Неверный пароль';
        }

        if (isAjax()) {
            if ($errors) json(['success' => false, 'errors' => $errors]);
            $this->saveOrder($userId, $items, $data);
            json(['success' => true, 'redirect' => '/orders']);
        }

        if (!$errors) {
            $this->saveOrder($userId, $items, $data);
            redirect('/orders');
        }

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
        render('cart', [
            'title'  => 'Корзина — Мята',
            'items'  => $items,
            'total'  => $total,
            'errors' => $errors,
            'old'    => $data,
        ]);
    }

    private function saveOrder(int $userId, array $items, array $data): void
    {
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));

        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO orders (user_id, sender_phone, sender_email, recipient_name, recipient_phone,
                 recipient_address, delivery_date, delivery_time, has_card, card_text, total_price)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) RETURNING id'
            );
            $stmt->execute([
                $userId,
                $data['sender_phone'],
                $data['sender_email'],
                $data['recipient_name'],
                $data['recipient_phone'],
                $data['recipient_address'],
                $data['delivery_date'],
                $data['delivery_time'],
                $data['has_card'] ? 'true' : 'false',
                $data['has_card'] ? $data['card_text'] : null,
                $total,
            ]);
            $orderId = $stmt->fetchColumn();

            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, bouquet_id, bouquet_name, quantity, price) VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $itemStmt->execute([$orderId, $item['bouquet_id'], $item['name'], $item['quantity'], $item['price']]);
            }

            $pdo->exec("DELETE FROM cart WHERE user_id = $userId");
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function index(): void
    {
        requireAuth();
        $userId = $_SESSION['user_id'];

        $orders = Database::fetchAll(
            'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC',
            [$userId]
        );

        render('orders', ['title' => 'Мои заказы — Мята', 'orders' => $orders]);
    }

    public function delete(string $id): void
    {
        requireAuth();
        $userId  = $_SESSION['user_id'];
        $orderId = (int)$id;

        $order = Database::fetch(
            'SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = ?',
            [$orderId, $userId, 'new']
        );

        if ($order) {
            Database::query('DELETE FROM orders WHERE id = ?', [$orderId]);
        }

        redirect('/orders');
    }
}
