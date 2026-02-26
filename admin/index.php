<?php
require __DIR__ . '/../includes/header.php';
requireAdmin();

$userCount = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$postCount = (int) db()->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn();
$announcementCount = (int) db()->query('SELECT COUNT(*) FROM announcements')->fetchColumn();
?>
<section class="panel">
    <h1>Admin Paneli</h1>
    <p>Tüm özellikleri yönetmek için modüler ayar ekranları.</p>
    <div class="admin-grid">
        <article><h3>⚙️ Site Ayarları</h3><p>Logo, title, dil, bakım modu, SMTP.</p></article>
        <article><h3>🐄 Hayvan/Tarla/Kovan</h3><p>Resim, süre, kazanç, fiyat, level oranları.</p></article>
        <article><h3>💳 Ödeme & VIP</h3><p>PayTR, Shopier, Paywant, Havale EFT ayarları.</p></article>
        <article><h3>🛡️ Klan & Savaş</h3><p>Savaş süreleri, ödüller, otomatik dağıtım.</p></article>
        <article><h3>💬 Sohbet & Destek</h3><p>Loglar, moderasyon, destek talepleri.</p></article>
        <article><h3>💸 Çekim Talepleri</h3><p>Onay, red, geçmiş işlemler.</p></article>
    </div>
    <hr>
    <p><strong>İstatistik:</strong> <?= $userCount; ?> kullanıcı • <?= $postCount; ?> blog yazısı • <?= $announcementCount; ?> duyuru</p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
