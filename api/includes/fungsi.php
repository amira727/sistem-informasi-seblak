<?php
const LEVEL_PEDAS    = ['Level 1', 'Level 2', 'Level 3', 'Level 4', 'Level 5'];
const STATUS_PESANAN = ['Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
const METODE_BAYAR   = ['Tunai', 'Transfer', 'QRIS'];

function rupiah($n) {
    return 'Rp' . number_format((float)$n, 0, ',', '.');
}

// Menu admin sekarang berupa sidebar (includes/admin_atas.php). Fungsi ini dibiarkan agar halaman lama tetap berjalan.
function admin_menu($aktif) {}

function badge_status($s) {
    $w = ['Menunggu' => 'secondary', 'Diproses' => 'warning', 'Dikirim' => 'info', 'Selesai' => 'success',
          'Dibatalkan' => 'danger', 'Lunas' => 'success', 'Belum Lunas' => 'secondary'];
    return '<span class="badge text-bg-' . ($w[$s] ?? 'secondary') . '">' . e($s) . '</span>';
}

// Mengambil isi keranjang (harga selalu dari database) dan menghitung total.
function isi_keranjang($pdo) {
    $out = []; $total = 0;
    foreach (($_SESSION['keranjang'] ?? []) as $key => $it) {
        $q = $pdo->prepare("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id_produk = ? AND p.status_produk = 'Tersedia'");
        $q->execute([$it['id_produk']]);
        $p = $q->fetch();
        if (!$p) { unset($_SESSION['keranjang'][$key]); continue; }
        $sub = $p['harga'] * $it['jumlah'];
        $total += $sub;
        $out[$key] = ['id_produk' => $p['id_produk'], 'nama' => $p['nama_produk'], 'harga' => $p['harga'],
                      'gambar' => $p['gambar'] ?? null, 'nama_kategori' => $p['nama_kategori'],
                      'level' => $it['level'], 'jumlah' => $it['jumlah'], 'subtotal' => $sub];
    }
    return [$out, $total];
}

// Menampilkan angka desimal tanpa nol di belakang koma (4,0 menjadi 4)
function angka($n) {
    return rtrim(rtrim(number_format((float)$n, 1, ',', '.'), '0'), ',');
}

// ---------- Tampilan toko ----------
// Kontak yang tampil di footer. Ganti sesuai usaha.
const KONTAK_WA     = '6281234567890';               // format 62..., tanpa tanda + atau spasi
const KONTAK_ALAMAT = 'Jl. Contoh No. 1, Semarang';
const JAM_BUKA      = 'Setiap hari, 10.00 - 20.00';

function ikon_kategori($nama) {
    $peta = [
        'Seblak'     => ['🍜', '#b71c1c', '#ef6c00'],
        'Mie Jebew'  => ['🍝', '#e65100', '#fbc02d'],
        'Pentol'     => ['🍢', '#6d4c41', '#d84315'],
        'Es Kemasan' => ['🧋', '#00838f', '#4dd0e1'],
        'Camilan'    => ['🍡', '#ad1457', '#f48fb1'],
    ];
    return $peta[$nama] ?? ['🍽️', '#455a64', '#90a4ae'];
}

// Foto produk: dari link (http/https) atau file unggahan lama. Kalau tidak ada
// atau link gagal dimuat, yang tampil gambar ikon sesuai kategori.
function gambar_produk_html($p) {
    [$emoji, $a, $b] = ikon_kategori($p['nama_kategori'] ?? '');
    $g = trim((string)($p['gambar'] ?? ''));
    $src = '';
    if (preg_match('#^https?://#i', $g)) {
        $src = $g;
    } elseif ($g !== '' && is_file(__DIR__ . '/../uploads/produk/' . $g)) {
        $src = BASE_URL . '/uploads/produk/' . $g;
    }
    $img = $src === '' ? '' :
        '<img class="foto-img" src="' . e($src) . '" alt="' . e($p['nama_produk']) . '" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">';
    return '<div class="foto-produk" style="background:linear-gradient(135deg,' . $a . ',' . $b . ')" role="img" aria-label="' . e($p['nama_produk']) . '">'
         . '<span class="foto-emoji">' . $emoji . '</span>' . $img . '</div>';
}
