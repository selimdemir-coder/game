<?php
require __DIR__ . '/includes/header.php';
$announcements = db()->query('SELECT title, content FROM announcements ORDER BY id DESC LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);
$posts = db()->query('SELECT title, excerpt FROM blog_posts ORDER BY id DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="slider" aria-label="Kayar slider">
    <?php foreach ($config['homepage']['slider'] as $i => $slide): ?>
        <a class="slide <?= $i === 0 ? 'active' : ''; ?>" href="<?= htmlspecialchars($slide['link']); ?>">
            <?= htmlspecialchars($slide['title']); ?>
        </a>
    <?php endforeach; ?>
</section>

<section class="online-box">
    <h2>Online Oyuncular</h2>
    <div class="avatars">
        <span>👩</span><span>🧑</span><span>👨</span><span>🧑‍🌾</span><span>👩‍🌾</span>
    </div>
    <p><strong><?= $config['homepage']['online_players']; ?></strong> oyuncu çevrimiçi • <strong><?= $config['homepage']['guest_count']; ?></strong> misafir</p>
</section>

<section class="triple-grid">
    <article><h3>👑 Ayın Kralı</h3><p>Kral: LordHasat (+Kral Rozeti)</p></article>
    <article>
        <h3>📢 Duyurular</h3>
        <?php foreach ($announcements as $item): ?>
            <p><strong><?= htmlspecialchars($item['title']); ?></strong> — <?= htmlspecialchars($item['content']); ?></p>
        <?php endforeach; ?>
    </article>
    <article><h3>🏰 En Zengin 10 Klan</h3><p>1. AnadoluFarmers • 2. KovanBirliği • 3. TarlaLordları</p></article>
</section>

<section class="gallery-info">
    <div class="gallery-flow">
        <h3>🎮 Oyun İçi Görseller</h3>
        <div class="gallery-cards"><span>🐄 Ahır</span><span>🌽 Tarla</span><span>🍯 Kovan</span><span>⚔️ Klan Savaşı</span></div>
    </div>
    <aside class="game-info">
        <h3>ℹ️ Oyun Bilgisi</h3>
        <p><?= htmlspecialchars($config['homepage']['game_info']); ?></p>
    </aside>
</section>

<section id="blog" class="blog-list">
    <h2>Blog Gönderileri</h2>
    <?php foreach ($posts as $post): ?>
        <article><h4><?= htmlspecialchars($post['title']); ?></h4><p><?= htmlspecialchars($post['excerpt']); ?></p></article>
    <?php endforeach; ?>
</section>

<nav class="mobile-tabbar">
    <a href="/index.php">🏠<small>Ana</small></a>
    <a href="/village.php">🌾<small>Köy</small></a>
    <a href="#chat">💬<small>Sohbet</small></a>
    <a href="/profile.php">👤<small>Profil</small></a>
</nav>

<?php require __DIR__ . '/includes/footer.php'; ?>
