-- Jalankan sekali di database lokal (usaha_sim) dan di database hosting
-- Kolom gambar sekarang menyimpan link foto, jadi perlu lebih panjang.
ALTER TABLE produk MODIFY gambar VARCHAR(500) NULL;
