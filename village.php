<?php
require __DIR__ . '/includes/header.php';
$player = requireAuth();

$field = db()->prepare('SELECT * FROM fields WHERE user_id = ? ORDER BY id ASC LIMIT 1');
$field->execute([$player['id']]);
$fieldData = $field->fetch(PDO::FETCH_ASSOC);

$animal = db()->prepare('SELECT * FROM animals WHERE user_id = ? ORDER BY id ASC LIMIT 1');
$animal->execute([$player['id']]);
$animalData = $animal->fetch(PDO::FETCH_ASSOC);

$hive = db()->prepare('SELECT * FROM hives WHERE user_id = ? ORDER BY id ASC LIMIT 1');
$hive->execute([$player['id']]);
$hiveData = $hive->fetch(PDO::FETCH_ASSOC);
?>
<section class="village-map panel">
    <h1>Animasyonlu Köy Haritası</h1>
    <p>Tarla, Ahır ve Kovan alanlarına tıklayarak modal açın.</p>
    <div class="map-grid">
        <button class="map-tile" data-modal="fieldModal">🌽 <?= htmlspecialchars($fieldData['name'] ?? 'Tarla'); ?><br><small>Kalan: <span class="countdown" data-seconds="<?= (int) ($fieldData['remaining_seconds'] ?? 0); ?>">00:00:00</span></small></button>
        <button class="map-tile" data-modal="barnModal">🐄 <?= htmlspecialchars($animalData['name'] ?? 'Ahır'); ?><br><small>Seviye: <?= (int) ($animalData['level'] ?? 1); ?></small></button>
        <button class="map-tile" data-modal="hiveModal">🍯 <?= htmlspecialchars($hiveData['name'] ?? 'Kovan'); ?><br><small>Seviye: <?= (int) ($hiveData['level'] ?? 1); ?></small></button>
    </div>
</section>

<section class="panel">
    <h2>Hızlı Erişim</h2>
    <div class="quick-links">
        <span>💎 Elmas Mağazası</span><span>🎁 Günlük Ödüller</span><span>👑 Krallık</span>
        <span>🛒 Market</span><span>🛡️ Klanlar</span><span>🎡 Şans Çarkı</span>
    </div>
</section>

<section id="chat" class="panel">
    <h2>Global Sohbet (Canlı Akış)</h2>
    <div class="chat-box" data-live-chat>
        <p><strong>Sistem</strong>: Hoş geldin, <?= htmlspecialchars($player['username']); ?> 👋</p>
    </div>
</section>

<div id="fieldModal" class="modal"><div class="modal-content"><h3>Tarla Yükseltme</h3><p>Seviye: <?= (int) ($fieldData['level'] ?? 1); ?> • Süre: Canlı sayaç aktif</p><button class="close-modal">Kapat</button></div></div>
<div id="barnModal" class="modal"><div class="modal-content"><h3>Ahır Detayı</h3><p>Seviye: <?= (int) ($animalData['level'] ?? 1); ?> • Oto Toplama: Aktif</p><button class="close-modal">Kapat</button></div></div>
<div id="hiveModal" class="modal"><div class="modal-content"><h3>Kovan Yükseltme</h3><p>Seviye: <?= (int) ($hiveData['level'] ?? 1); ?> • Coin Oranı: +%9</p><button class="close-modal">Kapat</button></div></div>

<audio id="tapSound" preload="auto">
    <source src="data:audio/wav;base64,UklGRiQAAABXQVZFZm10IBAAAAABAAEAIlYAAESsAAACABAAZGF0YQAAAAA=" type="audio/wav">
</audio>

<?php require __DIR__ . '/includes/footer.php'; ?>
