<?php

class CatalogController
{
    public function index(): void
    {
        $sort = $_GET['sort'] ?? 'new';
        $flowerId = isset($_GET['flower']) ? (int)$_GET['flower'] : 0;

        $orderBy = match ($sort) {
            'rating' => 'b.rating DESC',
            'name'   => 'b.name ASC',
            'price'  => 'b.price ASC',
            default  => 'b.created_at DESC',
        };

        if ($flowerId > 0) {
            $sql = "SELECT b.* FROM bouquets b
                    JOIN bouquet_flowers bf ON bf.bouquet_id = b.id
                    WHERE b.is_published = TRUE AND bf.flower_id = ?
                    ORDER BY $orderBy";
            $bouquets = Database::fetchAll($sql, [$flowerId]);
        } else {
            $sql = "SELECT * FROM bouquets b WHERE b.is_published = TRUE ORDER BY $orderBy";
            $bouquets = Database::fetchAll($sql);
        }

        $flowers = Database::fetchAll('SELECT * FROM flowers ORDER BY name');

        render('catalog', [
            'title'    => 'Каталог — Мята',
            'bouquets' => $bouquets,
            'flowers'  => $flowers,
            'sort'     => $sort,
            'flowerId' => $flowerId,
        ]);
    }

    public function show(string $id): void
    {
        $bouquet = Database::fetch('SELECT * FROM bouquets WHERE id = ? AND is_published = TRUE', [(int)$id]);
        if (!$bouquet) {
            http_response_code(404);
            render('error', ['message' => 'Букет не найден', 'title' => '404']);
            return;
        }

        $bouquetFlowers = Database::fetchAll(
            'SELECT f.name FROM flowers f JOIN bouquet_flowers bf ON bf.flower_id = f.id WHERE bf.bouquet_id = ?',
            [(int)$id]
        );

        render('bouquet', [
            'title'          => e($bouquet['name']) . ' — Мята',
            'bouquet'        => $bouquet,
            'bouquetFlowers' => $bouquetFlowers,
        ]);
    }
}
