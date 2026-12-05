<?php
// Tampilan menu untuk pelanggan: pencarian, kategori, dan kartu produk.
// Keranjang ada di halaman sendiri (keranjang.php).
$judul = 'Menu';
$aktif = 'menu';
require __DIR__ . '/app_atas.php';
?>
<section>
  <form method="get" class="cari" action="<?= BASE_URL ?>/index.php">
    <?php if ($idk): ?><input type="hidden" name="kategori" value="<?= (int)$idk ?>"><?php endif; ?>
    <input name="q" value="<?= e($cari) ?>" placeholder="Cari menu..." aria-label="Cari menu">
    <button>Cari</button>
  </form>
  <h1 class="judul-menu">Menu</h1>
  <div class="chips">
    <a class="chip <?= $idk ? '' : 'on' ?>" href="<?= BASE_URL ?>/index.php">Semua</a>
    <?php foreach ($kategori as $k): ?>
      <a class="chip <?= $idk === (int)$k['id_kategori'] ? 'on' : '' ?>" href="<?= BASE_URL ?>/index.php?kategori=<?= (int)$k['id_kategori'] ?>"><?= e($k['nama_kategori']) ?></a>
    <?php endforeach; ?>
  </div>

  <?php if (!$produk): ?>
    <div class="kartu p-4">Menu tidak ditemukan. Coba kata kunci atau kategori lain.</div>
  <?php else: ?>
  <div class="grid-produk">
    <?php foreach ($produk as $p): $pedas = in_array($p['nama_kategori'], ['Seblak', 'Mie Jebew']); ?>
      <div class="kartu">
        <?= gambar_produk_html($p) ?>
        <div class="baris"><span class="nama"><?= e($p['nama_produk']) ?></span><span class="harga"><?= rupiah($p['harga']) ?></span></div>
        <div class="ket"><?= e($p['nama_kategori']) ?></div>
        <form method="post" action="<?= BASE_URL ?>/keranjang.php" class="d-flex flex-column flex-grow-1">
          <input type="hidden" name="aksi" value="tambah">
          <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
          <?php if ($pedas): ?>
            <div class="grup-pil" role="radiogroup" aria-label="Level pedas">
              <?php foreach (LEVEL_PEDAS as $l): ?>
                <label class="pil"><input type="radio" name="level" value="<?= $l ?>" <?= $l === 'Level 2' ? 'checked' : '' ?>><span><?= e(str_replace('Level ', 'Lv ', $l)) ?></span></label>
              <?php endforeach; ?>
            </div>
          <?php else: ?><input type="hidden" name="level" value="-"><?php endif; ?>
          <div class="aksi">
            <div class="stepper"><button type="button" class="kurang" aria-label="Kurangi">&minus;</button><input name="jumlah" value="1" readonly aria-label="Jumlah"><button type="button" class="tambah" aria-label="Tambah">+</button></div>
            <button class="btn-tambah">Tambah</button>
          </div>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
<script>
document.querySelectorAll('.kartu .stepper').forEach(function (s) {
  var i = s.querySelector('input');
  s.querySelector('.kurang').onclick = function () { i.value = Math.max(1, +i.value - 1); };
  s.querySelector('.tambah').onclick = function () { i.value = Math.min(20, +i.value + 1); };
});
// Jaga posisi gulir setelah menambah ke keranjang
document.querySelectorAll('form[action$="keranjang.php"]').forEach(function (f) {
  f.addEventListener('submit', function () { sessionStorage.setItem('y', window.scrollY); });
});
var y = sessionStorage.getItem('y');
if (y !== null) { window.scrollTo(0, +y); sessionStorage.removeItem('y'); }
</script>
<?php require __DIR__ . '/app_bawah.php'; ?>
