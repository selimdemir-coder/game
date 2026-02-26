<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dbPath = __DIR__ . '/../data/game.sqlite';
    $isNew = !file_exists($dbPath);

    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($isNew) {
        $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
        $pdo->exec($schema);
        seedDatabase($pdo);
    }

    return $pdo;
}

function seedDatabase(PDO $pdo): void
{
    $adminHash = password_hash('Admin1234!', PASSWORD_DEFAULT);
    $playerHash = password_hash('Player1234!', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, is_admin, coin, diamond, vip_until) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute(['admin', 'admin@farm.test', $adminHash, 1, 100000, 2000, null]);
    $stmt->execute(['oyuncu1', 'oyuncu1@farm.test', $playerHash, 0, 25000, 320, date('Y-m-d H:i:s', strtotime('+14 days'))]);

    $playerId = (int) $pdo->lastInsertId();

    $pdo->prepare('INSERT INTO fields (user_id, name, level, remaining_seconds) VALUES (?, ?, ?, ?)')
        ->execute([$playerId, 'Tarla #12', 5, 5400]);
    $pdo->prepare('INSERT INTO animals (user_id, name, level, remaining_seconds) VALUES (?, ?, ?, ?)')
        ->execute([$playerId, 'Ahır #3', 3, 2400]);
    $pdo->prepare('INSERT INTO hives (user_id, name, level, remaining_seconds) VALUES (?, ?, ?, ?)')
        ->execute([$playerId, 'Kovan #7', 4, 1800]);

    $pdo->exec("INSERT INTO announcements (title, content) VALUES
        ('Haftalık savaş ödülleri güncellendi', 'Klan savaşlarında bu hafta +%15 coin bonusu aktif.'),
        ('Yeni VIP paketleri eklendi', 'Aylık VIP alanlara bonus elmas kampanyası başladı.')");

    $pdo->exec("INSERT INTO blog_posts (title, excerpt) VALUES
        ('Yeni başlayanlar için ilk 24 saat rehberi', 'Tarla, hayvan ve kovan dengesini kurmanın püf noktaları.'),
        ('VIP ile üretim hızlandırma stratejileri', 'Haftalık ve aylık paketlerin avantajları.')");
}
