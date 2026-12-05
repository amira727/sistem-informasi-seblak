<?php
require_once 'includes/auth.php';
if (is_login()) pindah('/index.php');

$err = [];
$v = ['nama' => '', 'no_hp' => '', 'alamat' => '', 'username' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if ($v['nama'] === '') $err[] = 'Nama wajib diisi.';
    if (!preg_match('/^[0-9]{9,15}$/', $v['no_hp'])) $err[] = 'Nomor HP harus berisi 9 sampai 15 angka.';
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $v['username'])) $err[] = 'Username 4 sampai 20 karakter: huruf, angka, atau garis bawah.';
    if (strlen($pass) < 6) $err[] = 'Password minimal 6 karakter.';
    if ($pass !== $pass2) $err[] = 'Konfirmasi password tidak sama.';

    if (!$err) {
        $cek = $pdo->prepare('SELECT 1 FROM users WHERE username = ?');
        $cek->execute([$v['username']]);
        if ($cek->fetch()) $err[] = 'Username sudah dipakai. Pilih username lain.';
    }

    if (!$err) {
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)')
            ->execute([$v['nama'], $v['no_hp'], $v['alamat']]);
        $idp = $pdo->lastInsertId();
        $pdo->prepare('INSERT INTO users (username, password, role, id_pelanggan) VALUES (?, ?, ?, ?)')
            ->execute([$v['username'], password_hash($pass, PASSWORD_DEFAULT), 'pelanggan', $idp]);
        $pdo->commit();
        flash('success', 'Pendaftaran berhasil. Silakan masuk.');
        pindah('/login.php');
    }
}

$judul = 'Daftar';
require 'includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-promo">
    <div class="emoji" aria-hidden="true">🌶️⭐</div>
    <h2 class="h3 fw-bold mt-3">Gabung dan pesan lebih mudah</h2>
    <p class="mb-0">Pilih level pedasmu, bayar Tunai, Transfer, atau QRIS, dan kumpulkan poin di setiap pesanan.</p>
  </div>
  <div class="auth-form">
    <h1 class="h4 fw-bold mb-3">Daftar akun pelanggan</h1>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" novalidate>
      <div class="mb-3"><label class="form-label">Nama lengkap</label>
        <input class="form-control" name="nama" value="<?= e($v['nama']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Nomor HP</label>
        <input class="form-control" name="no_hp" value="<?= e($v['no_hp']) ?>" required></div>
      <div class="mb-3"><label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat" rows="2"><?= e($v['alamat']) ?></textarea></div>
      <div class="mb-3"><label class="form-label">Username</label>
        <input class="form-control" name="username" value="<?= e($v['username']) ?>" required></div>
      <div class="row">
        <div class="col mb-3"><label class="form-label">Password</label>
          <input class="form-control" type="password" name="password" required></div>
        <div class="col mb-3"><label class="form-label">Ulangi password</label>
          <input class="form-control" type="password" name="password2" required></div>
      </div>
      <button class="btn btn-cabai w-100">Daftar</button>
    </form>
    <p class="mt-3 mb-0 small">Sudah punya akun? <a href="<?= BASE_URL ?>/login.php">Masuk</a></p>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
