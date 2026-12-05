-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2026 at 01:51 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `usaha_sim`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan` int NOT NULL,
  `id_pemasok` int NOT NULL,
  `nama_bahan` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `stok` decimal(8,1) NOT NULL DEFAULT '0.0',
  `stok_minimum` decimal(8,1) NOT NULL DEFAULT '0.0',
  `harga_beli` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan`, `id_pemasok`, `nama_bahan`, `satuan`, `stok`, `stok_minimum`, `harga_beli`) VALUES
(1, 1, 'Kerupuk seblak', 'kg', '8.0', '5.0', '25000'),
(2, 1, 'Mie telur', 'kg', '4.0', '5.0', '18000'),
(3, 2, 'Cabai rawit', 'kg', '2.5', '3.0', '60000'),
(5, 3, 'Telur ayam', 'kg', '6.0', '3.0', '28000'),
(6, 4, 'Pentol', 'kg', '7.0', '4.0', '45000'),
(7, 4, 'Ceker ayam', 'kg', '3.0', '2.0', '30000'),
(8, 5, 'Gelas plastik', 'pack', '10.0', '4.0', '12000'),
(13, 4, 'Sosis', 'kg', '5.0', '1.0', '25000'),
(14, 2, 'Bawang Putih', 'kg', '5.0', '2.0', '35000');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `id_produk` int NOT NULL,
  `jumlah` int NOT NULL,
  `level_pedas` varchar(20) NOT NULL DEFAULT '-',
  `subtotal` decimal(12,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_produk`, `jumlah`, `level_pedas`, `subtotal`) VALUES
(1, 1, 3, 1, 'Level 3', '20000'),
(2, 1, 7, 1, '-', '3000'),
(3, 2, 4, 2, 'Level 4', '24000'),
(4, 2, 8, 2, '-', '10000'),
(5, 3, 2, 1, 'Level 2', '15000'),
(6, 3, 5, 1, '-', '10000'),
(7, 4, 1, 2, 'Level 1', '24000'),
(8, 4, 9, 1, '-', '8000'),
(9, 5, 3, 2, 'Level 5', '40000'),
(10, 5, 7, 2, '-', '6000'),
(11, 6, 6, 2, '-', '24000'),
(12, 6, 8, 1, '-', '5000'),
(13, 7, 4, 1, 'Level 3', '12000'),
(14, 7, 1, 1, 'Level 2', '12000'),
(15, 8, 2, 2, 'Level 3', '30000'),
(16, 8, 7, 2, '-', '6000'),
(17, 8, 9, 1, '-', '8000'),
(18, 9, 3, 2, 'Level 3', '40000');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Seblak'),
(2, 'Mie Jebew'),
(3, 'Pentol'),
(4, 'Es Kemasan'),
(5, 'Camilan');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text,
  `poin` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `no_hp`, `alamat`, `poin`) VALUES
(1, 'Rani Aprilia', '081200000001', 'Jl. Melati No. 5', 5),
(2, 'Dimas Prakoso', '081200000002', 'Jl. Kenanga No. 12', 8),
(3, 'Putri Maharani', '081200000003', 'Jl. Mawar No. 3', 2),
(4, 'Fajar Nugroho', '081200000004', 'Jl. Anggrek No. 7', 4),
(5, 'Nadia Safitri', '081200000005', 'Jl. Cempaka No. 9', 3),
(6, 'Bagas Setiawan', '081200000006', 'Jl. Dahlia No. 1', 6),
(7, 'zahra', '085231621242', 'jayapura', 4),
(8, 'nissa', '084523568751', 'jayapura', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pemasok`
--

CREATE TABLE `pemasok` (
  `id_pemasok` int NOT NULL,
  `nama_pemasok` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pemasok`
--

INSERT INTO `pemasok` (`id_pemasok`, `nama_pemasok`, `no_hp`, `alamat`) VALUES
(1, 'UD Sumber Pangan', '081300000001', 'Pasar Induk'),
(2, 'Toko Bumbu Makmur', '081300000002', 'Pasar Lama'),
(3, 'Agen Telur Barokah', '081300000003', 'Jl. Peternakan No. 4'),
(4, 'CV Frozen Jaya', '081300000004', 'Jl. Industri No. 8'),
(5, 'Toko Kemasan Sejahtera', '081300000005', 'Jl. Pertokoan No. 2'),
(7, 'Agen mie', '085231621242', 'Jayapura');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `id_pelanggan` int NOT NULL,
  `tanggal` date NOT NULL,
  `status_pesanan` varchar(20) NOT NULL DEFAULT 'Menunggu',
  `metode_bayar` varchar(20) NOT NULL,
  `status_bayar` varchar(20) NOT NULL DEFAULT 'Belum Lunas',
  `total` decimal(12,0) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_pelanggan`, `tanggal`, `status_pesanan`, `metode_bayar`, `status_bayar`, `total`) VALUES
(1, 1, '2026-11-01', 'Selesai', 'Tunai', 'Lunas', '23000'),
(2, 2, '2026-11-01', 'Selesai', 'Transfer', 'Lunas', '34000'),
(3, 3, '2026-11-02', 'Selesai', 'QRIS', 'Lunas', '25000'),
(4, 1, '2026-11-02', 'Selesai', 'Tunai', 'Lunas', '32000'),
(5, 4, '2026-11-03', 'Dikirim', 'Transfer', 'Lunas', '46000'),
(6, 5, '2026-11-03', 'Diproses', 'QRIS', 'Lunas', '29000'),
(7, 6, '2026-11-04', 'Selesai', 'Tunai', 'Lunas', '24000'),
(8, 2, '2026-11-04', 'Menunggu', 'Transfer', 'Lunas', '44000'),
(9, 7, '2026-11-26', 'Diproses', 'QRIS', 'Lunas', '40000');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,0) NOT NULL,
  `status_produk` varchar(15) NOT NULL DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `nama_produk`, `harga`, `status_produk`) VALUES
(1, 1, 'Seblak Original', '12000', 'Tersedia'),
(2, 1, 'Seblak Ceker', '15000', 'Tersedia'),
(3, 1, 'Seblak Komplit', '20000', 'Tersedia'),
(4, 2, 'Mie Jebew', '12000', 'Tersedia'),
(5, 3, 'Pentol Goreng', '10000', 'Tersedia'),
(6, 3, 'Pentol Kuah', '12000', 'Tersedia'),
(7, 4, 'Es Teh Kemasan', '3000', 'Tersedia'),
(8, 4, 'Es Jeruk Kemasan', '5000', 'Tersedia'),
(9, 5, 'Cilok', '8000', 'Tersedia'),
(10, 4, 'Nutrisari cincau', '4000', 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `id_pelanggan` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `id_pelanggan`) VALUES
(1, 'admin', '$2y$10$O7DHf8tVA6gtc/B44dnyMuBsP1weLDt.O7mdKHpkcZ9hcf..4kOTK', 'admin', NULL),
(2, 'zahra', '$2y$10$G1ww/gqkB2saMFrvrYDlJeVVS43TB.e18URbdjp72//NPlFMRr.J.', 'pelanggan', 7),
(3, 'nissa', '$2y$10$GTtkKyv2egYrIfvmQ.Gc5.iYGzSQUF/1qy49276LOREYnfJ5regxS', 'pelanggan', 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan`),
  ADD KEY `id_pemasok` (`id_pemasok`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id_bahan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pemasok`
--
ALTER TABLE `pemasok`
  MODIFY `id_pemasok` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD CONSTRAINT `bahan_baku_ibfk_1` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`);

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`),
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
