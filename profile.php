<?php
require __DIR__ . '/includes/header.php';
$profile = requireAuth();
?>
<section class="panel">
    <h1>Profil</h1>
    <p><strong>Kullanıcı:</strong> <?= htmlspecialchars($profile['username']); ?></p>
    <p><strong>E-posta:</strong> <?= htmlspecialchars($profile['email']); ?></p>
    <p><strong>Toplam Coin:</strong> <?= number_format((int) $profile['coin']); ?></p>
    <p><strong>Toplam Elmas:</strong> <?= number_format((int) $profile['diamond']); ?></p>
    <p><strong>VIP Bitiş:</strong> <?= $profile['vip_until'] ? htmlspecialchars($profile['vip_until']) : 'Yok'; ?></p>
    <ul>
        <li>Profil resmi yükleme (yakında)</li>
        <li>Şifre değiştirme (yakında)</li>
        <li>Arkadaş listesi ve özel mesaj (yakında)</li>
    </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
