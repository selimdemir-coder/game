<?php require __DIR__ . '/bootstrap.php'; ?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($config['site']['title']); ?></title>
    <meta name="description" content="<?= htmlspecialchars($config['site']['description']); ?>">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="logo-wrap"><span class="logo"><?= $config['site']['logo']; ?></span><strong>Farm Kingdom</strong></div>
    <nav class="top-nav">
        <a href="/index.php">🏠 Anasayfa</a>
        <?php if ($user): ?>
            <a href="/village.php">🌾 Köyüm</a>
            <a href="/profile.php">👤 <?= htmlspecialchars($user['username']); ?></a>
            <?php if ((int) $user['is_admin'] === 1): ?>
                <a href="/admin/index.php">🛠 Admin</a>
            <?php endif; ?>
            <a href="/logout.php">🚪 Çıkış</a>
        <?php else: ?>
            <a href="/login.php">🔐 Giriş</a>
            <a href="/register.php">📝 Kayıt</a>
        <?php endif; ?>
        <a href="#blog">📰 Blog</a>
    </nav>
    <form class="lang-select" method="get">
        <select name="lang" onchange="this.form.submit()">
            <?php foreach ($config['site']['languages'] as $code => $name): ?>
                <option value="<?= $code; ?>" <?= $lang === $code ? 'selected' : ''; ?>><?= $name; ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</header>
<main>
