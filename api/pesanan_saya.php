<?php
require_once 'includes/auth.php';
require_once 'includes/fungsi.php';
wajib_login();
if (is_admin()) pindah('/admin/pesanan.php');

$tab = (($_GET['tab'] ?? '') === 'riwayat') ? 'riwayat' : 'aktif';
$status = $tab === 'riwayat' ? ['Selesai', 'Dibatalkan'] : ['Menunggu', 'Diproses', 'Dikirim'];
$in = implode(',', array_fill(0, count($status), '?'));
$idp = (int)$_SESSION['user']['id_pelanggan'];

$q = $pdo->prepare("SELECT * FROM pesanan WHERE id_pelanggan = ? AND status_pesanan IN ($in) ORDER BY id_pesanan DESC");
$q->execute(array_merge([$idp], $status));
$pesanan = $q->fetchAll();
$d = $pdo->prepare('SELECT d.*, pr.nama_produk FROM detail_pesanan d JOIN produk pr ON d.id_produk = pr.id_produk WHERE d.id_pesanan = ?');

$judul = $tab === 'riwayat' ? 'Riwayat' : 'Pesanan Saya';
$aktif = $tab === 'riwayat' ? 'riwayat' : 'pesanan';
require 'includes/app_atas.php';
?>
<h1 class="judul-menu"><?= e($judul) ?></h1>
<div class="chips">
  <a class="chip <?= $tab === 'aktif' ? 'on' : '' ?>" href="<?= BASE_URL ?>/pesanan_saya.php">Sedang berjalan</a>
  <a class="chip <?= $tab === 'riwayat' ? 'on' : '' ?>" href="<?= BASE_URL ?>/pesanan_saya.php?tab=riwayat">Selesai atau dibatalkan</a>
</div>
<?php if (!$pesanan): ?>
  <div class="kartu p-4"><?= $tab === 'riwayat' ? 'Belum ada riwayat pesanan.' : 'Tidak ada pesanan yang sedang berjalan.' ?> <a href="<?= BASE_URL ?>/index.php">Pilih menu</a></div>
<?php endif; ?>
<?php foreach ($pesanan as $ps): $d->execute([$ps['id_pesanan']]); $baris = $d->fetchAll(); ?>
  <div class="kartu mb-3 p-3">
    <div class="d-flex flex-wrap justify-content-between gap-2">
      <div><strong>Pesanan #<?= (int)$ps['id_pesanan'] ?></strong> <span class="text-muted small"><?= e($ps['tanggal']) ?> &middot; <?= e($ps['metode_bayar']) ?></span></div>
      <div><?= badge_status($ps['status_pesanan']) ?> <?= badge_status($ps['status_bayar']) ?></div>
    </div>
    <ul class="mb-2 mt-2">
      <?php foreach ($baris as $b): ?>
        <li><?= e($b['nama_produk']) ?> x<?= (int)$b['jumlah'] ?><?= $b['level_pedas'] !== '-' ? ' (' . e($b['level_pedas']) . ')' : '' ?> &mdash; <?= rupiah($b['subtotal']) ?></li>
      <?php endforeach; ?>
    </ul>
    <div class="fw-bold">Total: <?= rupiah($ps['total']) ?></div>
  </div>
<?php endforeach; ?>
<?php require 'includes/app_bawah.php'; ?>
