<?php
require_once 'includes/auth.php';
require_once 'includes/fungsi.php';
wajib_login();
if (is_admin()) { flash('warning', 'Akun admin tidak dapat memesan. Gunakan akun pelanggan.'); pindah('/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $id = (int)($_POST['id_produk'] ?? 0);
        $jml = (int)($_POST['jumlah'] ?? 0);
        $level = $_POST['level'] ?? '-';
        $q = $pdo->prepare("SELECT 1 FROM produk WHERE id_produk = ? AND status_produk = 'Tersedia'");
        $q->execute([$id]);
        if (!$q->fetch()) flash('danger', 'Produk tidak tersedia.');
        elseif ($jml < 1 || $jml > 20) flash('danger', 'Jumlah harus antara 1 dan 20.');
        elseif ($level !== '-' && !in_array($level, LEVEL_PEDAS, true)) flash('danger', 'Level pedas tidak valid.');
        else {
            $key = $id . '|' . $level;
            $lama = $_SESSION['keranjang'][$key]['jumlah'] ?? 0;
            $_SESSION['keranjang'][$key] = ['id_produk' => $id, 'level' => $level, 'jumlah' => min(20, $lama + $jml)];
            flash('success', 'Produk ditambahkan ke keranjang.');
        }
        pindah('/index.php');   // tetap di Menu agar bisa menambah produk lain
    }
    if ($aksi === 'ubah') {
        foreach (($_POST['jumlah'] ?? []) as $key => $j) {
            if (!isset($_SESSION['keranjang'][$key])) continue;
            $j = (int)$j;
            if ($j < 1) unset($_SESSION['keranjang'][$key]);
            else $_SESSION['keranjang'][$key]['jumlah'] = min(20, $j);
        }
    }
    pindah('/keranjang.php');
}

[$item, $total] = isi_keranjang($pdo);
$poin_didapat = intdiv((int)$total, 10000);
$judul = 'Keranjang';
$aktif = 'keranjang';
require 'includes/app_atas.php';
?>
<style>
.kr-grid { display:grid; grid-template-columns:1fr 340px; gap:18px; align-items:start; }
.kr-item { display:grid; grid-template-columns:72px 1fr auto 110px auto; gap:12px; align-items:center; padding:12px 0; border-bottom:1px solid #e3e6ea; }
.kr-item:last-of-type { border-bottom:0; }
.kr-item .ci-foto { width:72px; }
.kr-sub { font-weight:800; text-align:right; }
.kr-hapus { border:0; background:none; font-size:1.1rem; opacity:.65; padding:4px; cursor:pointer; }
.kr-hapus:hover { opacity:1; }
@media (max-width:1100px) { .kr-grid { grid-template-columns:1fr; } }
@media (max-width:600px) { .kr-item { grid-template-columns:60px 1fr auto; } .kr-item .ci-foto { width:60px; } }
</style>
<h1 class="judul-menu">Keranjang</h1>
<?php if (!$item): ?>
  <div class="kartu p-4 text-center">
    <div class="fs-1">🛒</div>
    <p class="mb-3">Keranjangmu masih kosong.</p>
    <div><a class="btn-tambah d-inline-block px-4" href="<?= BASE_URL ?>/index.php">Pilih menu</a></div>
  </div>
<?php else: ?>
<div class="kr-grid">
  <section class="kartu p-3">
    <?php foreach ($item as $key => $it): ?>
      <div class="kr-item">
        <div class="ci-foto"><?= gambar_produk_html(['gambar' => $it['gambar'], 'nama_produk' => $it['nama'], 'nama_kategori' => $it['nama_kategori']]) ?></div>
        <div>
          <div class="nama"><?= e($it['nama']) ?></div>
          <small class="text-muted"><?= $it['level'] !== '-' ? e($it['level']) . ' &middot; ' : '' ?><?= rupiah($it['harga']) ?></small>
        </div>
        <form method="post" action="<?= BASE_URL ?>/keranjang.php" class="stepper">
          <input type="hidden" name="aksi" value="ubah">
          <button name="jumlah[<?= e($key) ?>]" value="<?= (int)$it['jumlah'] - 1 ?>" aria-label="Kurangi">&minus;</button>
          <span><?= (int)$it['jumlah'] ?></span>
          <button name="jumlah[<?= e($key) ?>]" value="<?= (int)$it['jumlah'] + 1 ?>" aria-label="Tambah">+</button>
        </form>
        <div class="kr-sub"><?= rupiah($it['subtotal']) ?></div>
        <form method="post" action="<?= BASE_URL ?>/keranjang.php">
          <input type="hidden" name="aksi" value="ubah">
          <button class="kr-hapus" name="jumlah[<?= e($key) ?>]" value="0" aria-label="Hapus <?= e($it['nama']) ?>">🗑️</button>
        </form>
      </div>
    <?php endforeach; ?>
    <div class="pt-3"><a href="<?= BASE_URL ?>/index.php">&larr; Lanjut belanja</a></div>
  </section>

  <aside class="panel">
    <h2>Ringkasan pesanan</h2>
    <form method="post" action="<?= BASE_URL ?>/checkout.php">
      <div class="fw-bold small mt-3">Metode pembayaran</div>
      <div class="ubin-grup">
        <?php foreach (METODE_BAYAR as $m): ?>
          <label class="ubin"><input type="radio" name="metode_bayar" value="<?= $m ?>"><span><?= $m ?></span></label>
        <?php endforeach; ?>
      </div>
      <div class="ringkas">
        <div><span>Harga</span><span><?= rupiah($total) ?></span></div>
        <div><span>Poin yang didapat</span><span>+<?= $poin_didapat ?></span></div>
        <div class="total"><span>Total</span><span><?= rupiah($total) ?></span></div>
      </div>
      <button class="btn-pesan">Buat pesanan</button>
    </form>
  </aside>
</div>
<?php endif; ?>
<?php require 'includes/app_bawah.php'; ?>
