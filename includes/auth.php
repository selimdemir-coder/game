<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

function requireAuth(): array
{
    $user = currentUser();
    if (!$user) {
        header('Location: /login.php');
        exit;
    }

    return $user;
}

function requireAdmin(): array
{
    $user = requireAuth();
    if ((int) $user['is_admin'] !== 1) {
        http_response_code(403);
        exit('Bu alan yalnızca admin içindir.');
    }

    return $user;
}
