<?php
require __DIR__ . '/includes/header.php';

$error = null;
$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (strlen($username) < 3 || strlen($password) < 6) {
        $error = 'Kullanıcı adı min. 3, şifre min. 6 karakter olmalı.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $success = 'Kayıt başarılı. Şimdi giriş yapabilirsiniz.';
        } catch (Throwable $e) {
            $error = 'Bu kullanıcı adı veya e-posta zaten kullanılıyor.';
        }
    }
}
?>
<section class="panel form-panel">
    <h1>Kayıt Ol</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error); ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?= htmlspecialchars($success); ?></p><?php endif; ?>
    <form method="post">
        <label>Kullanıcı Adı <input name="username" required></label>
        <label>E-posta <input name="email" type="email" required></label>
        <label>Şifre <input name="password" type="password" required></label>
        <button type="submit">Hesap Oluştur</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
