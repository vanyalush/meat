<?php
// Run this script once to set up the database:
// php setup.php

$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with(trim($line), '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
        putenv(trim($k) . '=' . trim($v));
    }
}

$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '5433';
$name = $_ENV['DB_NAME'] ?? 'myata';
$user = $_ENV['DB_USER'] ?? 'postgres';
$pass = $_ENV['DB_PASS'] ?? '';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$name", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $schema = file_get_contents(__DIR__ . '/migrations/schema.sql');
    $pdo->exec($schema);
    echo "Tables created.\n";

    // Admin user
    $adminExists = $pdo->query("SELECT id FROM users WHERE login = 'admin'")->fetch();
    if (!$adminExists) {
        $hash = password_hash('admin11', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, surname, login, email, password, role) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute(['Admin', 'Admin', 'admin', 'admin@myata.ru', $hash, 'admin']);
        echo "Admin created (login: admin, password: admin11).\n";
    } else {
        echo "Admin already exists.\n";
    }

    // Default flowers
    $flowersExist = $pdo->query("SELECT COUNT(*) FROM flowers")->fetchColumn();
    if ($flowersExist == 0) {
        $flowers = ['Розы', 'Хризантемы', 'Тюльпаны', 'Лилии', 'Пионы', 'Разные'];
        $stmt = $pdo->prepare("INSERT INTO flowers (name) VALUES (?)");
        foreach ($flowers as $f) {
            $stmt->execute([$f]);
        }
        echo "Default flowers inserted.\n";
    }

    // Sample bouquets
    $bouquetsExist = $pdo->query("SELECT COUNT(*) FROM bouquets")->fetchColumn();
    if ($bouquetsExist == 0) {
        $bouquets = [
            ['Весеннее утро', 'Нежный букет из свежих роз и лилий — идеален для романтического подарка.', 2900, 'Средний', 'Крафтовая бумага'],
            ['Мятный бриз', 'Сочетание пионов и хризантем в пастельных тонах.', 3500, 'Большой', 'Атласная лента'],
            ['Розовый закат', 'Букет из нежно-розовых роз с эвкалиптом.', 2200, 'Маленький', 'Флористическая сетка'],
            ['Белое облако', 'Монобукет из белых хризантем — строгость и элегантность.', 1800, 'Средний', 'Крафтовая бумага'],
            ['Тюльпановый рай', 'Яркие тюльпаны нескольких сортов.', 2400, 'Средний', 'Атласная лента'],
            ['Летняя история', 'Смешанный букет из лилий и пионов с зеленью.', 3200, 'Большой', 'Флористическая сетка'],
        ];
        $stmt = $pdo->prepare("INSERT INTO bouquets (name, description, price, size, packaging) VALUES (?, ?, ?, ?, ?) RETURNING id");

        $flowerIds = $pdo->query("SELECT id, name FROM flowers")->fetchAll(PDO::FETCH_KEY_PAIR);
        $flowerByName = array_flip($flowerIds);

        $bfStmt = $pdo->prepare("INSERT INTO bouquet_flowers (bouquet_id, flower_id) VALUES (?, ?) ON CONFLICT DO NOTHING");

        $assignments = [
            [['Розы', 'Лилии']],
            [['Пионы', 'Хризантемы']],
            [['Розы']],
            [['Хризантемы']],
            [['Тюльпаны']],
            [['Лилии', 'Пионы']],
        ];

        foreach ($bouquets as $i => $b) {
            $stmt->execute([$b[0], $b[1], $b[2], $b[3], $b[4]]);
            $bouquetId = $pdo->lastInsertId('bouquets_id_seq');
            foreach ($assignments[$i][0] as $flName) {
                if (isset($flowerByName[$flName])) {
                    $bfStmt->execute([$bouquetId, $flowerByName[$flName]]);
                }
            }
        }
        echo "Sample bouquets inserted.\n";
    }

    echo "Setup complete.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
