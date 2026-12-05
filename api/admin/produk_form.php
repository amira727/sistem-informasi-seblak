<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

$id = (int)($_GET['id'] ?? 0);
$kategori = $pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
$v = ['nama_produk' => '', 'harga' => '', 'id_kategori' => '', 'status_produk' => 'Tersedia'];
$gambar_lama = null;
$link = '';
$sumber = 'link';
$folder = __DIR__ . '/../uploads/produk/';
$adalink = fn($g) => (bool)preg_match('#^https?://#i', (string)$g);

if ($id) {
    $q = $pdo->prepare('SELECT * FROM produk WHERE id_produk = ?');
    $q->execute([$id]);
    $row = $q->fetch();
    if (!$row) { flash('danger', 'Produk tidak ditemukan.'); pindah('/admin/produk.php'); }
    $gambar_lama = $row['gambar'] ?? null;
    if ($adalink($gambar_lama)) $link = $gambar_lama;
    elseif ($gambar_lama) $sumber = 'file';
    $v = array_intersect_key($row, $v);
}

$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['nama_produk']   = trim($_POST['nama_produk'] ?? '');
    $v['harga']         = trim($_POST['harga'] ?? '');
    $v['id_kategori']   = (int)($_POST['id_kategori'] ?? 0);
    $v['status_produk'] = $_POST['status_produk'] ?? '';
    $sumber             = ($_POST['sumber'] ?? 'link') === 'file' ? 'file' : 'link';
    $link               = trim($_POST['gambar'] ?? '');

    if ($v['nama_produk'] === '') $err[] = 'Nama produk wajib diisi.';
    if (!ctype_digit($v['harga']) || (int)$v['harga'] <= 0) $err[] = 'Harga harus berupa angka lebih dari 0.';
    $ada = $pdo->prepare('SELECT 1 FROM kategori WHERE id_kategori = ?');
    $ada->execute([$v['id_kategori']]);
    if (!$ada->fetch()) $err[] = 'Pilih kategori produk.';
    if (!in_array($v['status_produk'], ['Tersedia', 'Habis'], true)) $err[] = 'Status tidak valid.';

    $gambar = $gambar_lama;
    $foto = null;
    if ($sumber === 'link' && $link !== '') {
        if (!filter_var($link, FILTER_VALIDATE_URL) || !$adalink($link) || strlen($link) > 500) {
            $err[] = 'Link foto harus diawali http:// atau https:// dan maksimal 500 karakter.';
        } else {
            $gambar = $link;
        }
    } elseif ($sumber === 'file' && !empty($_FILES['gambar_file']['name'])) {
        $f = $_FILES['gambar_file'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $err[] = 'Foto gagal diunggah. Coba lagi.';
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $err[] = 'Ukuran foto maksimal 2 MB.';
        } else {
            $info = @getimagesize($f['tmp_name']);
            $ekstensi = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
            if (!$ekstensi) $err[] = 'Foto harus berformat JPG, PNG, atau WEBP.';
            else $foto = [$f['tmp_name'], $ekstensi];
        }
    }
    if (!$err && !empty($_POST['hapus_foto']) && !$foto && !($sumber === 'link' && $link !== '')) $gambar = null;

    if (!$err) {
        if ($foto) {
            if (!is_dir($folder)) mkdir($folder, 0755, true);
            $gambar = bin2hex(random_bytes(8)) . '.' . $foto[1];
            move_uploaded_file($foto[0], $folder . $gambar);
        }
        // Hapus file unggahan lama jika sudah tidak dipakai
        if ($gambar_lama && $gambar !== $gambar_lama && !$adalink($gambar_lama) && is_file($folder . $gambar_lama)) {
            unlink($folder . $gambar_lama);
        }
        $data = [$v['id_kategori'], $v['nama_produk'], $v['harga'], $v['status_produk'], $gambar];
        if ($id) {
            $pdo->prepare('UPDATE produk SET id_kategori=?, nama_produk=?, harga=?, status_produk=?, gambar=? WHERE id_produk=?')
                ->execute([...$data, $id]);
            flash('success', 'Produk berhasil diubah.');
        } else {
            $pdo->prepare('INSERT INTO produk (id_kategori, nama_produk, harga, status_produk, gambar) VALUES (?,?,?,?,?)')
                ->execute($data);
            flash('success', 'Produk berhasil ditambahkan.');
        }
        pindah('/admin/produk.php');
    }
}

$judul = $id ? 'Ubah Produk' : 'Tambah Produk';
require __DIR__ . '/../includes/header.php';
admin_menu('produk.php');
?>
<div class="row"><div class="col-md-6 col-lg-5">
  <div class="card p-4">
    <h1 class="h4 mb-3"><?= e($judul) ?></h1>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data" novalidate>
      <div class="mb-3"><label class="form-label">Nama produk</label>
        <input class="form-control" name="nama_produk" value="<?= e($v['nama_produk']) ?>"></div>
      <div class="mb-3"><label class="form-label">Kategori</label>
        <select class="form-select" name="id_kategori">
          <option value="">Pilih kategori</option>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= (int)$k['id_kategori'] ?>" <?= (int)$v['id_kategori'] === (int)$k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="mb-3"><label class="form-label">Harga (Rp)</label>
        <input class="form-control" name="harga" inputmode="numeric" value="<?= e($v['harga']) ?>"></div>
      <div class="mb-3"><label class="form-label">Status</label>
        <select class="form-select" name="status_produk">
          <?php foreach (['Tersedia', 'Habis'] as $s): ?>
            <option <?= $v['status_produk'] === $s ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select></div>

      <div class="mb-3"><label class="form-label d-block">Foto produk (opsional)</label>
        <?php if ($gambar_lama): ?>
          <div class="mb-2" style="max-width:200px;border-radius:10px;overflow:hidden"><?= gambar_produk_html(['gambar' => $gambar_lama, 'nama_produk' => $v['nama_produk'], 'nama_kategori' => '']) ?></div>
          <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hf"><label class="form-check-label" for="hf">Hapus foto ini</label></div>
        <?php endif; ?>
        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="sumber" value="link" id="s1" <?= $sumber === 'link' ? 'checked' : '' ?>><label class="form-check-label" for="s1">Pakai link</label></div>
        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="sumber" value="file" id="s2" <?= $sumber === 'file' ? 'checked' : '' ?>><label class="form-check-label" for="s2">Unggah file</label></div>
        <div id="blok-link" class="mt-2">
          <input class="form-control" name="gambar" placeholder="https://contoh.com/foto-seblak.jpg" value="<?= e($link) ?>">
          <div class="form-text">Link langsung ke gambar (biasanya berakhiran .jpg, .png, atau .webp).</div>
        </div>
        <div id="blok-file" class="mt-2">
          <input class="form-control" type="file" name="gambar_file" accept="image/jpeg,image/png,image/webp">
          <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>
        </div>
        <div class="form-text">Kalau kosong atau link gagal dimuat, tampil gambar ikon sesuai kategori.</div>
      </div>
      <button class="btn btn-cabai">Simpan produk</button>
      <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/admin/produk.php">Batal</a>
    </form>
  </div>
</div></div>
<script>
function tampilSumber() {
  var file = document.getElementById('s2').checked;
  document.getElementById('blok-link').style.display = file ? 'none' : '';
  document.getElementById('blok-file').style.display = file ? '' : 'none';
}
document.getElementById('s1').onchange = tampilSumber;
document.getElementById('s2').onchange = tampilSumber;
tampilSumber();
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
