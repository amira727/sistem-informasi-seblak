<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/fungsi.php";
wajib_admin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["tambah"])) {
        $nama = trim($_POST["nama_kategori"] ?? "");
        if ($nama === "") {
            flash("danger", "Nama kategori wajib diisi.");
        } else {
            $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (?)")->execute([$nama]);
            flash("success", "Kategori berhasil ditambahkan.");
        }
    } elseif (isset($_POST["hapus"])) {
        $id = (int)$_POST["hapus"];
        $pakai = $pdo->prepare("SELECT COUNT(*) FROM produk WHERE id_kategori = ?");
        $pakai->execute([$id]);
        if ($pakai->fetchColumn() > 0) {
            flash("warning", "Kategori tidak bisa dihapus karena masih dipakai produk.");
        } else {
            $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?")->execute([$id]);
            flash("success", "Kategori berhasil dihapus.");
        }
    }
    pindah("/admin/kategori.php");
}

$daftar = $pdo->query("SELECT k.*, COUNT(p.id_produk) AS jumlah_produk
                       FROM kategori k LEFT JOIN produk p ON p.id_kategori = k.id_kategori
                       GROUP BY k.id_kategori, k.nama_kategori ORDER BY k.id_kategori")->fetchAll();

$judul = "Kelola Kategori";
require __DIR__ . "/../includes/header.php";
admin_menu("kategori.php");
?>
<h1 class="h4 mb-3">Kelola Kategori</h1>
<form method="post" class="row g-2 mb-3">
  <div class="col-sm-6 col-md-4"><input class="form-control" name="nama_kategori" placeholder="Nama kategori baru"></div>
  <div class="col-auto"><button class="btn btn-cabai" name="tambah" value="1">Tambah kategori</button></div>
</form>
<div class="card"><div class="table-responsive">
  <table class="table align-middle mb-0">
    <thead><tr><th>No</th><th>Nama kategori</th><th>Jumlah produk</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $i => $k): ?>
      <tr>
        <td><?= $i + 1 ?></td><td><?= e($k["nama_kategori"]) ?></td><td><?= (int)$k["jumlah_produk"] ?></td>
        <td class="text-end">
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
            <button class="btn btn-sm btn-outline-danger" name="hapus" value="<?= (int)$k["id_kategori"] ?>">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
