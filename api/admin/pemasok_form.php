<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/fungsi.php';
wajib_admin();

$id = (int)($_GET['id'] ?? 0);
$v = ['nama_pemasok' => '', 'no_hp' => '', 'alamat' => ''];

if ($id) {
    $q = $pdo->prepare('SELECT * FROM pemasok WHERE id_pemasok = ?');
    $q->execute([$id]);
    $row = $q->fetch();
    if (!$row) { flash('danger', 'Pemasok tidak ditemukan.'); pindah('/admin/pemasok.php'); }
    $v = array_intersect_key($row, $v);
}

$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    if ($v['nama_pemasok'] === '') $err[] = 'Nama pemasok wajib diisi.';
    if (!preg_match('/^[0-9]{9,15}$/', $v['no_hp'])) $err[] = 'Nomor HP harus berisi 9 sampai 15 angka.';

    if (!$err) {
        if ($id) {
            $pdo->prepare('UPDATE pemasok SET nama_pemasok=?, no_hp=?, alamat=? WHERE id_pemasok=?')
                ->execute([$v['nama_pemasok'], $v['no_hp'], $v['alamat'], $id]);
            flash('success', 'Pemasok berhasil diubah.');
        } else {
            $pdo->prepare('INSERT INTO pemasok (nama_pemasok, no_hp, alamat) VALUES (?,?,?)')
                ->execute([$v['nama_pemasok'], $v['no_hp'], $v['alamat']]);
            flash('success', 'Pemasok berhasil ditambahkan.');
        }
        pindah('/admin/pemasok.php');
    }
}

$judul = $id ? 'Ubah Pemasok' : 'Tambah Pemasok';
require __DIR__ . '/../includes/header.php';
admin_menu('pemasok.php');
?>
<div class="row"><div class="col-md-6 col-lg-5">
  <div class="card p-4">
    <h1 class="h4 mb-3"><?= e($judul) ?></h1>
    <?php foreach ($err as $x): ?><div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
    <form method="post" novalidate>
      <div class="mb-3"><label class="form-label">Nama pemasok</label>
        <input class="form-control" name="nama_pemasok" value="<?= e($v['nama_pemasok']) ?>"></div>
      <div class="mb-3"><label class="form-label">Nomor HP</label>
        <input class="form-control" name="no_hp" inputmode="numeric" value="<?= e($v['no_hp']) ?>"></div>
      <div class="mb-3"><label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat" rows="2"><?= e($v['alamat']) ?></textarea></div>
      <button class="btn btn-cabai">Simpan pemasok</button>
      <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/admin/pemasok.php">Batal</a>
    </form>
  </div>
</div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
