<?php
// Kerangka halaman admin: sidebar di kiri, isi halaman di kanan.
$skrip = basename($_SERVER['SCRIPT_NAME'], '.php');
$aktif_admin = preg_replace('/_form$/', '', $skrip);
$n_baru = (int)$pdo->query("SELECT COUNT(*) FROM pesanan WHERE status_pesanan = 'Menunggu'")->fetchColumn();
$n_tipis = (int)$pdo->query('SELECT COUNT(*) FROM bahan_baku WHERE stok < stok_minimum')->fetchColumn();
$menu_admin = [
    ['index', 'index.php', '📊', 'Dashboard', 0],
    ['produk', 'produk.php', '🍜', 'Produk', 0],
    ['kategori', 'kategori.php', '🏷️', 'Kategori', 0],
    ['pesanan', 'pesanan.php', '🧾', 'Pesanan', $n_baru],
    ['bahan', 'bahan.php', '📦', 'Stok Bahan', $n_tipis],
    ['pemasok', 'pemasok.php', '🚚', 'Pemasok', 0],
    ['laporan', 'laporan.php', '📈', 'Laporan', 0],
];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Admin') ?> | Admin <?= e(NAMA_USAHA) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/tema.css?v=<?= @filemtime(__DIR__ . '/../assets/tema.css') ?>">
</head>
<body class="app-bg">
<div class="app-shell">
  <div class="side-backdrop"></div>
  <aside class="app-side">
    <a class="merek" href="<?= BASE_URL ?>/admin/index.php">🌶️ <?= e(NAMA_USAHA) ?><small class="d-block text-muted fw-normal" style="font-size:.75rem">Panel admin</small></a>
    <?php foreach ($menu_admin as [$kode, $file, $ikon, $label, $jml]): ?>
      <a class="navi <?= $aktif_admin === $kode ? 'aktif' : '' ?>" href="<?= BASE_URL ?>/admin/<?= $file ?>"><?= $ikon ?> <?= $label ?><?php if ($jml): ?><span class="lencana"><?= $jml ?></span><?php endif; ?></a>
    <?php endforeach; ?>
    <div class="side-bawah">
      <div class="kartu-poin mb-2"><small class="text-muted">Masuk sebagai</small><div class="fw-bold"><?= e($_SESSION['user']['username']) ?></div></div>
      <a class="navi" href="<?= BASE_URL ?>/index.php">🏠 Lihat toko</a>
      <a class="navi" href="<?= BASE_URL ?>/logout.php">↩️ Keluar</a>
    </div>
  </aside>
  <div class="app-main">
    <div class="app-topbar">
      <button type="button" class="btn-side" id="toggleSide" aria-label="Tampilkan atau sembunyikan menu" aria-expanded="false">☰</button>
      <span class="topbar-judul">🌶️ Panel admin</span>
      <div class="topbar-nama"><span class="nm">Halo, <?= e($_SESSION['user']['username']) ?></span></div>
    </div>
<?php if (!empty($_SESSION['flash'])): [$tipe, $pesan] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($tipe) ?>"><?= e($pesan) ?></div>
<?php endif; ?>
