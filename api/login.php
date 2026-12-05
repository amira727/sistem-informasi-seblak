<?php
require_once 'includes/auth.php';
if (is_login()) pindah('/index.php');

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $q->execute([$username]);
    $u = $q->fetch();

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $u['id_user'],
            'username' => $u['username'],
            'role' => $u['role'],
            'id_pelanggan' => $u['id_pelanggan'],
        ];
        pindah($u['role'] === 'admin' ? '/admin/index.php' : '/index.php');
    }
    $err = 'Username atau password salah.';
}

$judul = 'Masuk';
require 'includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-promo">
    <div class="emoji" aria-hidden="true">🍜🧋🍢</div>
    <h2 class="h3 fw-bold mt-3">Selamat datang kembali</h2>
    <p class="mb-0">Masuk untuk memesan, memantau pesanan, dan mengumpulkan poin loyalitas.</p>
  </div>
  <div class="auth-form">
    <h1 class="h4 fw-bold mb-3">Masuk</h1>
    <?php if ($err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Username</label>
        <input class="form-control" name="username" required autofocus></div>
      <div class="mb-3"><label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required></div>
      <button class="btn btn-cabai w-100">Masuk</button>
    </form>
    <p class="mt-3 mb-0 small">Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Daftar</a></p>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
