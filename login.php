<?php
require __DIR__ . '/includes/header.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $candidate = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($candidate && password_verify($password, $candidate['password_hash'])) {
        $_SESSION['user_id'] = $candidate['id'];
        header('Location: /village.php');
        exit;
    }

    $error = 'Giriş bilgileri hatalı.';
}
?>
<section class="panel form-panel">
    <h1>Giriş Yap</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post">
        <label>E-posta <input name="email" type="email" required></label>
        <label>Şifre <input name="password" type="password" required></label>
        <button type="submit">Giriş</button>
    </form>
    <p><a href="/register.php">Kayıt Ol</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
