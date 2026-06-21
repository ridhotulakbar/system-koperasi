-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 06:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `koperasi_merah_putih`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `no_anggota` varchar(20) NOT NULL,
  `nik` char(16) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `tanggal_bergabung` date NOT NULL,
  `status_keanggotaan` enum('aktif','pasif','keluar') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id`, `user_id`, `no_anggota`, `nik`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `no_hp`, `tanggal_bergabung`, `status_keanggotaan`, `created_at`, `updated_at`) VALUES
(1, NULL, 'NO1', '1219061803980004', 'Mhd Ridho Tul Akbar', 'asahan', '2026-05-13', 'L', 'jln.istana', '086543', '2026-05-20', 'aktif', '2026-05-25 14:35:20', '2026-06-03 05:43:54'),
(2, NULL, 'NO2', '029749284681', 'Mhd syukri nst', 'batu bara', '2026-05-20', 'L', 'jln. istana', '0865527', '2026-05-26', 'aktif', '2026-05-26 08:45:51', '2026-06-03 05:44:16'),
(3, NULL, 'NO3', '772749626726', 'Nadila Fitrilia', 'asahan', '2026-05-07', 'P', 'kisaran', '089999', '2026-05-27', 'aktif', '2026-05-27 09:58:06', '2026-05-27 09:58:06'),
(6, NULL, 'NO4', '18783181686', 'Miftahul Octia Ramadhani', 'asahan', '2026-05-07', 'P', 'kisaran', '0898765', '2026-05-27', 'aktif', '2026-05-27 10:05:50', '2026-05-27 10:05:50');

-- --------------------------------------------------------

--
-- Table structure for table `angsuran`
--

CREATE TABLE `angsuran` (
  `id` bigint(20) NOT NULL,
  `pinjaman_id` bigint(20) NOT NULL,
  `no_angsuran` varchar(20) NOT NULL,
  `angsuran_ke` int(11) NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `denda` decimal(15,2) DEFAULT 0.00,
  `penerima_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `angsuran`
--

INSERT INTO `angsuran` (`id`, `pinjaman_id`, `no_angsuran`, `angsuran_ke`, `jumlah_bayar`, `tanggal_bayar`, `denda`, `penerima_id`, `created_at`) VALUES
(2, 1, 'AGS-20260526121754', 1, 500000.00, '2026-05-26', 0.00, 1, '2026-05-26 10:17:54');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) NOT NULL,
  `record_id` bigint(20) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'INSERT', 'produk', 1, NULL, '{\"kode_produk\":\"PRD-001\",\"nama_produk\":\"beras 30kg\",\"kategori\":\"barang\",\"harga_jual\":\"400000\",\"stok\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-05-27 06:48:38'),
(2, 1, 'Memperbarui konfigurasi parameter sistem', 'pengaturan', NULL, NULL, NULL, NULL, NULL, '2026-06-01 09:23:34'),
(3, 1, 'Memperbarui konfigurasi parameter sistem', 'pengaturan', NULL, NULL, NULL, NULL, NULL, '2026-06-01 09:23:45'),
(4, 1, 'Memperbarui konfigurasi parameter sistem', 'pengaturan', NULL, NULL, NULL, NULL, NULL, '2026-06-01 09:27:37'),
(5, 1, 'Memperbarui konfigurasi parameter sistem', 'pengaturan', NULL, NULL, NULL, NULL, NULL, '2026-06-01 09:40:51'),
(6, 1, 'Mengubah password akun', 'users', NULL, NULL, NULL, NULL, NULL, '2026-06-01 09:58:39'),
(7, 1, 'Mengubah password akun', 'users', NULL, NULL, NULL, NULL, NULL, '2026-06-01 10:05:15'),
(8, 1, 'INSERT', 'produk', 2, NULL, '{\"kode_produk\":\"PRD-002\",\"nama_produk\":\"minyak goreng\",\"kategori\":\"barang\",\"harga_jual\":\"12000\",\"stok\":\"600\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:44:11'),
(9, 1, 'INSERT', 'produk', 3, NULL, '{\"kode_produk\":\"PRD-003\",\"nama_produk\":\"gula\",\"kategori\":\"barang\",\"harga_jual\":\"14000\",\"stok\":\"300\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-08 14:44:52');

-- --------------------------------------------------------

--
-- Table structure for table `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` bigint(20) NOT NULL,
  `anggota_id` bigint(20) NOT NULL,
  `no_pinjaman` varchar(20) NOT NULL,
  `jumlah_pinjaman` decimal(15,2) NOT NULL,
  `bunga_persen` decimal(5,2) NOT NULL,
  `durasi_bulan` int(11) NOT NULL,
  `total_harus_dibayar` decimal(15,2) NOT NULL,
  `status_pengajuan` enum('pending','verified','approved','rejected','disbursed','lunas') DEFAULT 'pending',
  `tanggal_pengajuan` date NOT NULL,
  `tanggal_pencairan` date DEFAULT NULL,
  `approved_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'belum_lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `anggota_id`, `no_pinjaman`, `jumlah_pinjaman`, `bunga_persen`, `durasi_bulan`, `total_harus_dibayar`, `status_pengajuan`, `tanggal_pengajuan`, `tanggal_pencairan`, `approved_by`, `created_at`, `status`) VALUES
(1, 2, 'PJ-20260526110452', 2000000.00, 1.20, 12, 2288000.00, 'pending', '2026-05-26', NULL, NULL, '2026-05-26 09:10:29', 'belum_lunas'),
(2, 1, 'PJ-20260526111745', 3000000.00, 1.20, 12, 3432000.00, 'pending', '2026-05-26', NULL, NULL, '2026-05-26 09:18:12', 'lunas');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `kategori` enum('barang','jasa','paket') NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kode_produk`, `nama_produk`, `kategori`, `harga_jual`, `stok`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'PRD-001', 'beras ', 'barang', 20000.00, 400, ' Ukuran, berat, warna, bahan', '2026-05-27 06:48:38', '2026-05-27 15:56:00'),
(2, 'PRD-002', 'minyak goreng', 'barang', 12000.00, 600, '', '2026-06-08 14:44:11', '2026-06-08 14:44:11'),
(3, 'PRD-003', 'gula', 'barang', 14000.00, 300, '', '2026-06-08 14:44:52', '2026-06-08 14:44:52');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Administrator dengan akses penuh ke seluruh sistem koperasi', '2026-05-24 12:32:36', '2026-05-24 12:32:36'),
(2, 'bendahara', 'Petugas yang bertanggung jawab mengelola simpanan, pinjaman, dan angsuran', '2026-05-24 12:32:36', '2026-05-24 12:32:36'),
(3, 'anggota', 'Anggota koperasi yang hanya memiliki akses melihat tabungan dan pinjaman sendiri', '2026-05-24 12:32:36', '2026-05-24 12:32:36');

-- --------------------------------------------------------

--
-- Table structure for table `simpanan`
--

CREATE TABLE `simpanan` (
  `id` bigint(20) NOT NULL,
  `anggota_id` bigint(20) NOT NULL,
  `jenis_simpanan` enum('pokok','wajib','sukarela') NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `simpanan`
--

INSERT INTO `simpanan` (`id`, `anggota_id`, `jenis_simpanan`, `jumlah`, `tanggal_transaksi`, `keterangan`, `created_by`, `created_at`) VALUES
(1, 2, 'pokok', 90000.00, '2026-05-26', 'pemula', 1, '2026-05-26 09:42:40'),
(2, 1, 'wajib', 200000.00, '2026-05-27', '', 1, '2026-05-27 10:10:22'),
(3, 6, 'sukarela', 50000.00, '2026-05-27', '', 1, '2026-05-27 10:11:59'),
(4, 3, 'sukarela', 100000.00, '2026-05-27', '', 1, '2026-05-27 10:19:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `role_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `username`, `email`, `password`, `status`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 'admin@koperasimerahputih.com', 'rahasia123', 'active', '2026-06-21 03:17:29', '2026-05-24 13:15:00', '2026-06-21 03:17:29'),
(2, 2, 'bendahara', 'bendahara@koperasimerahputih.com', 'rahasia123', 'active', '2026-06-03 02:26:38', '2026-05-24 13:15:00', '2026-06-03 02:26:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_anggota` (`no_anggota`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_angsuran` (`no_angsuran`),
  ADD KEY `pinjaman_id` (`pinjaman_id`),
  ADD KEY `penerima_id` (`penerima_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_pinjaman` (`no_pinjaman`),
  ADD KEY `anggota_id` (`anggota_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `simpanan`
--
ALTER TABLE `simpanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anggota_id` (`anggota_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `angsuran`
--
ALTER TABLE `angsuran`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `simpanan`
--
ALTER TABLE `simpanan`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `anggota`
--
ALTER TABLE `anggota`
  ADD CONSTRAINT `anggota_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD CONSTRAINT `angsuran_ibfk_1` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjaman` (`id`),
  ADD CONSTRAINT `angsuran_ibfk_2` FOREIGN KEY (`penerima_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD CONSTRAINT `pinjaman_ibfk_1` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`),
  ADD CONSTRAINT `pinjaman_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `simpanan`
--
ALTER TABLE `simpanan`
  ADD CONSTRAINT `simpanan_ibfk_1` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`),
  ADD CONSTRAINT `simpanan_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
