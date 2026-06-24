<?php

class AdminController
{
    public function dashboard(): void
    {
        redirect('/admin/orders');
    }

    // Orders

    public function orders(): void
    {
        $status = $_GET['status'] ?? '';
        $params = [];
        $where  = '';

        if (in_array($status, ['new', 'confirmed', 'cancelled'])) {
            $where  = 'WHERE o.status = ?';
            $params = [$status];
        }

        $orders = Database::fetchAll(
            "SELECT o.*, u.name, u.surname, u.patronymic
             FROM orders o LEFT JOIN users u ON u.id = o.user_id
             $where
             ORDER BY o.created_at DESC",
            $params
        );

        renderAdmin('orders', [
            'title'   => 'Заказы',
            'orders'  => $orders,
            'status'  => $status,
        ]);
    }

    public function orderDetail(string $id): void
    {
        $order = Database::fetch(
            'SELECT o.*, u.name, u.surname, u.patronymic FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE o.id = ?',
            [(int)$id]
        );
        if (!$order) { redirect('/admin/orders'); }

        $items = Database::fetchAll(
            'SELECT * FROM order_items WHERE order_id = ?',
            [(int)$id]
        );

        renderAdmin('order_detail', ['title' => 'Заказ #' . $id, 'order' => $order, 'items' => $items]);
    }

    public function updateOrderStatus(string $id): void
    {
        requireAdmin();
        $orderId = (int)$id;
        $newStatus = $_POST['status'] ?? '';
        $cancelReason = trim($_POST['cancel_reason'] ?? '');

        if (!in_array($newStatus, ['confirmed', 'cancelled'])) {
            redirect('/admin/orders');
        }

        if ($newStatus === 'cancelled') {
            Database::query(
                'UPDATE orders SET status = ?, cancel_reason = ? WHERE id = ?',
                ['cancelled', $cancelReason ?: null, $orderId]
            );
        } else {
            Database::query(
                'UPDATE orders SET status = ?, cancel_reason = NULL WHERE id = ?',
                ['confirmed', $orderId]
            );
        }

        redirect('/admin/orders');
    }

    // Bouquets

    public function bouquets(): void
    {
        $bouquets = Database::fetchAll('SELECT * FROM bouquets ORDER BY created_at DESC');
        $flowers  = Database::fetchAll('SELECT * FROM flowers ORDER BY name');

        renderAdmin('bouquets', [
            'title'    => 'Букеты',
            'bouquets' => $bouquets,
            'flowers'  => $flowers,
        ]);
    }

    public function createBouquet(): void
    {
        requireAdmin();
        $data = $this->bouquetData();
        $errors = $this->validateBouquet($data);

        if (!$errors) {
            $image = $this->uploadImage();
            $pdo = Database::get();
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO bouquets (name, description, price, size, packaging, image, rating, is_available, is_published)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) RETURNING id'
                );
                $stmt->execute([
                    $data['name'], $data['description'], $data['price'],
                    $data['size'], $data['packaging'],
                    $image,
                    $data['rating'], $data['is_available'], $data['is_published'],
                ]);
                $bouquetId = $stmt->fetchColumn();
                $this->saveFlowers($pdo, $bouquetId, $_POST['flowers'] ?? []);
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
            redirect('/admin/bouquets');
        }

        $bouquets = Database::fetchAll('SELECT * FROM bouquets ORDER BY created_at DESC');
        $flowers  = Database::fetchAll('SELECT * FROM flowers ORDER BY name');
        renderAdmin('bouquets', ['title' => 'Букеты', 'bouquets' => $bouquets, 'flowers' => $flowers, 'errors' => $errors, 'old' => $data]);
    }

    public function editBouquetForm(string $id): void
    {
        $bouquet = Database::fetch('SELECT * FROM bouquets WHERE id = ?', [(int)$id]);
        if (!$bouquet) redirect('/admin/bouquets');

        $flowers        = Database::fetchAll('SELECT * FROM flowers ORDER BY name');
        $bouquetFlowers = Database::fetchAll('SELECT flower_id FROM bouquet_flowers WHERE bouquet_id = ?', [(int)$id]);
        $selectedFlowers = array_column($bouquetFlowers, 'flower_id');

        renderAdmin('bouquet_edit', [
            'title'          => 'Редактировать букет',
            'bouquet'        => $bouquet,
            'flowers'        => $flowers,
            'selectedFlowers'=> $selectedFlowers,
        ]);
    }

    public function editBouquet(string $id): void
    {
        requireAdmin();
        $bouquetId = (int)$id;
        $bouquet = Database::fetch('SELECT * FROM bouquets WHERE id = ?', [$bouquetId]);
        if (!$bouquet) redirect('/admin/bouquets');

        $data   = $this->bouquetData();
        $errors = $this->validateBouquet($data);

        if (!$errors) {
            $image = $this->uploadImage() ?? $bouquet['image'];
            $pdo = Database::get();
            $pdo->beginTransaction();
            try {
                $pdo->prepare(
                    'UPDATE bouquets SET name=?, description=?, price=?, size=?, packaging=?, image=?, rating=?, is_available=?, is_published=? WHERE id=?'
                )->execute([
                    $data['name'], $data['description'], $data['price'],
                    $data['size'], $data['packaging'], $image,
                    $data['rating'], $data['is_available'], $data['is_published'],
                    $bouquetId,
                ]);
                $pdo->prepare('DELETE FROM bouquet_flowers WHERE bouquet_id = ?')->execute([$bouquetId]);
                $this->saveFlowers($pdo, $bouquetId, $_POST['flowers'] ?? []);
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
            redirect('/admin/bouquets');
        }

        $flowers = Database::fetchAll('SELECT * FROM flowers ORDER BY name');
        $selectedFlowers = $_POST['flowers'] ?? [];
        renderAdmin('bouquet_edit', [
            'title' => 'Редактировать букет',
            'bouquet' => array_merge($bouquet, $data),
            'flowers' => $flowers,
            'selectedFlowers' => $selectedFlowers,
            'errors' => $errors,
        ]);
    }

    public function deleteBouquet(string $id): void
    {
        requireAdmin();
        Database::query('DELETE FROM bouquets WHERE id = ?', [(int)$id]);
        redirect('/admin/bouquets');
    }

    // Flowers

    public function flowers(): void
    {
        $flowers = Database::fetchAll('SELECT * FROM flowers ORDER BY name');
        renderAdmin('flowers', ['title' => 'Цветы', 'flowers' => $flowers]);
    }

    public function createFlower(): void
    {
        requireAdmin();
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            Database::query('INSERT INTO flowers (name) VALUES (?)', [$name]);
        }
        redirect('/admin/flowers');
    }

    public function deleteFlower(string $id): void
    {
        requireAdmin();
        Database::query('DELETE FROM flowers WHERE id = ?', [(int)$id]);
        redirect('/admin/flowers');
    }

    // Helpers

    private function bouquetData(): array
    {
        return [
            'name'         => trim($_POST['name'] ?? ''),
            'description'  => trim($_POST['description'] ?? ''),
            'price'        => (float)($_POST['price'] ?? 0),
            'size'         => trim($_POST['size'] ?? ''),
            'packaging'    => trim($_POST['packaging'] ?? ''),
            'rating'       => min(5, max(0, (float)($_POST['rating'] ?? 0))),
            'is_available' => !empty($_POST['is_available']) ? 'true' : 'false',
            'is_published' => !empty($_POST['is_published']) ? 'true' : 'false',
        ];
    }

    private function validateBouquet(array $d): array
    {
        $errors = [];
        if (!$d['name']) $errors['name'] = 'Введите название';
        if ($d['price'] <= 0) $errors['price'] = 'Укажите цену';
        return $errors;
    }

    private function uploadImage(): ?string
    {
        if (empty($_FILES['image']['name'])) return null;

        $file    = $_FILES['image'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($file['type'], $allowed)) return null;
        if ($file['size'] > 5 * 1024 * 1024) return null;

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_', true) . '.' . $ext;
        $dest     = __DIR__ . '/../../public/uploads/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $filename;
        }
        return null;
    }

    private function saveFlowers(PDO $pdo, int $bouquetId, array $flowerIds): void
    {
        $stmt = $pdo->prepare('INSERT INTO bouquet_flowers (bouquet_id, flower_id) VALUES (?, ?) ON CONFLICT DO NOTHING');
        foreach ($flowerIds as $fId) {
            $stmt->execute([$bouquetId, (int)$fId]);
        }
    }
}
