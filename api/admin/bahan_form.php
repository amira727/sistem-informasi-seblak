<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

$id = (int)($_GET['id'] ?? 0);
$pemasok = $pdo->query('SELECT * FROM pemasok ORDER BY nama_pemasok')->fetchAll();
$v = ['nama_bahan' => '', 'id_pemasok' => '', 'satuan' => '', 'stok' => '', 'stok_minimum' => '', 'harga_beli' => ''];

if ($id) {
    $q = $pdo->prepare('SELECT * FROM bahan_baku WHERE id_bahan = ?');
    $q->execute([$id]);
    $row = $q->fetch();
    if (!$row) { flash('danger', 'Bahan tidak ditemukan.'); pindah('/admin/bahan.php'); }
    $v = array_intersect_key($row, $v);
    $v['stok'] = angka($v['stok']);
    $v['stok_minimum'] = angka($v['stok_minimum']);
}

$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $v['stok'] = str_replace(',', '.', $v['stok']);
    $v['stok_minimum'] = str_replace(',', '.', $v['stok_minimum']);

    if ($v['nama_bahan'] === '') $err[] = 'Nama bahan wajib diisi.';
    $ada = $pdo->prepare('SELECT 1 FROM pemasok WHERE id_pemasok = ?');
    $ada->execute([(int)$v['id_pemasok']]);
    if (!$ada->fetch()) $err[] = 'Pilih pemasok.';
    if ($v['satuan'] === '') $err[] = 'Satuan wajib diisi (misalnya kg atau pack).';
    if (!is_numeric($v['stok']) || $v['stok'] < 0) $err[] = 'Stok harus berupa angka 0 atau lebih.';
    if (!is_numeric($v['stok_minimum']) || $v['stok_minimum'] < 0) $err[] = 'Stok minimum harus berupa angka 0 atau lebih.';
    if (!ctype_digit($v['harga_beli']) || (int)$v['harga_beli'] <= 0) $err[] = 'Harga beli harus berupa angka lebih dari 0.';

    if (!$err) {
        $data = [(int)$v['id_pemasok'], $v['nama_bahan'], $v['satuan'], $v['stok'], $v['stok_minimum'], $v['harga_beli']];
        if ($id) {
            $pdo->prepare('UPDATE bahan_baku SET id_pemasok=?, nama_bahan=?, satuan=?, stok=?, stok_minimum=?, harga_beli=? WHERE id_bahan=?')
                ->execute([...$data, $id]);
            flash('success', 'Bahan berhasil diubah.');
        } else {
            $pdo->prepare('INSERT INTO bahan_baku (id_pemasok, nama_bahan, satuan, stok, stok_minimum, harga_beli) VALUES (?,?,?,?,?,?)')
                ->execute($data);
            flash('success', 'Bahan berhasil ditambahkan.');
        }
        pindah('/admin/bahan.php');
    }
}

$judul = $id ? 'Ubah Bahan' : 'Tambah Bahan';
require __DIR__ . '/../includes/header.php';
admin_menu('bahan.php');
?>
<div class="row"><div class="col-md-6 col-lg-5">
  <div class="card p-4">
    <h1 class="h4 mb-3"><?= e($judul) ?></h1>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" novalidate>
      <div class="mb-3"><label class="form-label">Nama bahan</label>
        <input class="form-control" name="nama_bahan" value="<?= e($v['nama_bahan']) ?>"></div>
      <div class="mb-3"><label class="form-label">Pemasok</label>
        <select class="form-select" name="id_pemasok">
          <option value="">Pilih pemasok</option>
          <?php foreach ($pemasok as $p): ?>
            <option value="<?= (int)$p['id_pemasok'] ?>" <?= (int)$v['id_pemasok'] === (int)$p['id_pemasok'] ? 'selected' : '' ?>><?= e($p['nama_pemasok']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="mb-3"><label class="form-label">Satuan</label>
        <input class="form-control" name="satuan" placeholder="kg, pack, liter" value="<?= e($v['satuan']) ?>"></div>
      <div class="row">
        <div class="col mb-3"><label class="form-label">Stok</label>
          <input class="form-control" name="stok" inputmode="decimal" value="<?= e($v['stok']) ?>"></div>
        <div class="col mb-3"><label class="form-label">Stok minimum</label>
          <input class="form-control" name="stok_minimum" inputmode="decimal" value="<?= e($v['stok_minimum']) ?>"></div>
      </div>
      <div class="mb-3"><label class="form-label">Harga beli per satuan (Rp)</label>
        <input class="form-control" name="harga_beli" inputmode="numeric" value="<?= e($v['harga_beli']) ?>"></div>
      <button class="btn btn-cabai">Simpan bahan</button>
      <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/admin/bahan.php">Batal</a>
    </form>
  </div>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
