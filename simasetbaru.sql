-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 20, 2025 at 06:09 AM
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
-- Database: `simasetbaru`
--

-- --------------------------------------------------------

--
-- Table structure for table `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` double NOT NULL,
  `quantity` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED DEFAULT NULL,
  `lokasi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `satuan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barangs`
--

INSERT INTO `barangs` (`id`, `kode_barang`, `gambar`, `nama`, `deskripsi`, `harga`, `quantity`, `tanggal`, `user_id`, `kategori_id`, `lokasi_id`, `satuan_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'G1-L2-R001-INV-2025-001', 'gambar-barang/meja kantor.jpeg', 'Meja', '<p>Meja baru kantor</p>', 4000000, 10, '2025-08-19', 2, 2, 1, 1, NULL, '2025-08-18 20:23:54', '2025-08-18 20:23:54'),
(2, 'G1-L2-R001-INV-2025-002', 'gambar-barang/kursi.jpeg', 'Kursi Rapat', '<p>kursi</p>', 10000000, 20, '2025-08-19', 4, 2, 1, 1, NULL, '2025-08-18 20:35:02', '2025-08-18 21:07:16'),
(3, 'G2-L7-R001-INV-2025-001', 'gambar-barang/pexels-olly-3757055.jpg', 'Kursi', '<p>Kursi untuk ruang dosen</p>', 15000000, 7, '2025-08-19', 4, 2, 3, 1, NULL, '2025-08-18 23:40:03', '2025-08-18 23:40:03'),
(4, 'G2-L7-R001-ELE-2025-001', 'gambar-barang/ac.jpeg', 'AC', '<p>AC 1 PK&nbsp;</p>', 10000000, 2, '2025-08-19', 4, 1, 3, 1, NULL, '2025-08-18 23:42:49', '2025-08-18 23:42:49'),
(5, 'G1-L2-R001-INV-2025-003', 'gambar-barang/meja kantor.jpeg', 'Meja Kerja', '<p>Meja kerja&nbsp;</p>', 2500000, 6, '2025-08-19', 4, 2, 1, 1, NULL, '2025-08-18 23:43:55', '2025-08-18 23:43:55'),
(6, 'G2-L7-R001-INV-2025-002', 'gambar-barang/OIP (1).jpeg', 'Laci', '<p>Laci Dosen</p>', 2500000, 5, '2025-08-19', 4, 2, 3, 1, NULL, '2025-08-18 23:44:47', '2025-08-18 23:44:47'),
(7, 'G2-L7-R001-ELE-2025-002', 'gambar-barang/router.jpeg', 'Router', '<p>Router Jaringan</p>', 500000, 1, '2025-08-19', 4, 1, 3, 1, NULL, '2025-08-18 23:46:31', '2025-08-18 23:46:31'),
(8, 'G2-L7-R001-ELE-2025-003', 'gambar-barang/dispenser.jpeg', 'Dispenser', '<p>Dispenser Ruang Dosen</p>', 500000, 1, '2025-08-19', 4, 1, 3, 1, NULL, '2025-08-18 23:48:17', '2025-08-18 23:48:17'),
(9, 'G1-L2-R001-ELE-2025-001', 'gambar-barang/ac.jpeg', 'AC', '<p>PANASONIC</p>', 3000000, 1, '2025-08-19', 4, 1, 1, 1, NULL, '2025-08-18 23:52:24', '2025-08-18 23:52:24'),
(10, 'G1-L2-R001-ELE-2025-002', 'gambar-barang/telpkantor.jpeg', 'Telepon Kantor', '<p>Panasonic</p>', 1500000, 1, '2025-08-19', 4, 1, 1, 1, NULL, '2025-08-18 23:53:37', '2025-08-18 23:53:37'),
(11, 'G2-L1-R301-ELE-2025-001', 'gambar-barang/ac.jpeg', 'AC', '<p>PANASONIC</p>', 6000000, 2, '2025-08-19', 4, 1, 2, 1, NULL, '2025-08-19 00:05:30', '2025-08-19 00:05:30'),
(12, 'G2-L1-R301-INV-2025-001', 'gambar-barang/kursi2.jpeg', 'Kursi', '<p>Morelli</p>', 15000000, 14, '2025-08-19', 4, 2, 2, 1, NULL, '2025-08-19 00:07:29', '2025-08-19 00:07:29'),
(13, 'G2-L1-R301-INV-2025-002', 'gambar-barang/OIP (1).jpeg', 'Rak', '<p>jenis rak 80x80x320</p>', 500000, 1, '2025-08-19', 4, 2, 2, 1, NULL, '2025-08-19 00:08:36', '2025-08-19 00:08:36'),
(15, 'G2-L1-R301-INV-2025-003', 'gambar-barang/papan tulis.jpeg', 'Papan Tulis', '<p>Jenis ukuran 150x200</p>', 500000, 1, '2025-08-19', 4, 2, 2, 1, NULL, '2025-08-19 00:13:17', '2025-08-19 00:13:17'),
(16, 'G2-L1-R301-ELE-2025-002', 'gambar-barang/timbangan.jpg', 'Timbangan Analytic Balance', '<p>OHaus</p>', 1000000, 1, '2025-08-19', 4, 1, 2, 1, NULL, '2025-08-19 00:15:36', '2025-08-19 00:15:36'),
(17, 'G2-L1-R301-ELE-2025-003', 'gambar-barang/temperatur controller.jpeg', 'Temperatur Controller', '<p>XH-W3001</p>', 1000000, 1, '2025-08-19', 4, 1, 2, 1, NULL, '2025-08-19 00:17:07', '2025-08-19 00:17:07');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`, `deskripsi`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Elektronik', 'Deskripsi dari kategori elektronik', 1, '2025-08-18 20:18:21', '2025-08-18 20:18:21'),
(2, 'Inventaris', '<p>Inventaris</p>', 2, '2025-08-18 20:23:20', '2025-08-18 20:23:20');

-- --------------------------------------------------------

--
-- Table structure for table `lokasis`
--

CREATE TABLE `lokasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_lokasi` varchar(20) NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL,
  `gedung` varchar(50) NOT NULL,
  `lantai` varchar(20) NOT NULL,
  `ruang` varchar(50) NOT NULL,
  `jenis_ruang` varchar(30) NOT NULL,
  `deskripsi` text NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lokasis`
--

INSERT INTO `lokasis` (`id`, `kode_lokasi`, `nama_lokasi`, `gedung`, `lantai`, `ruang`, `jenis_ruang`, `deskripsi`, `user_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'G1-L2-R001', 'Ruang Rapat', 'Gedung 1', 'Lantai 2', 'R001', 'Kantor', 'Ruang Rapat', 2, '2025-08-18 20:21:04', '2025-08-18 20:21:04', NULL),
(2, 'G2-L1-R301', 'Ruang Laboratorium', 'Gedung 2', 'Lantai 1', 'R301', 'Lab', 'Kelas Lab', 2, '2025-08-18 20:22:02', '2025-08-18 20:22:02', NULL),
(3, 'G2-L7-R001', 'Ruang Dosen', 'Gedung 2', 'Lantai 7', 'R001', 'Kantor', 'Ruang Dosen', 4, '2025-08-18 23:38:52', '2025-08-18 23:38:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(61, '2014_10_12_000000_create_users_table', 1),
(62, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(63, '2014_10_12_100000_create_password_resets_table', 1),
(64, '2019_08_19_000000_create_failed_jobs_table', 1),
(65, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(66, '2023_03_23_132630_create_barangs_table', 1),
(67, '2023_03_23_234402_create_kategoris_table', 1),
(68, '2023_03_24_013729_create_lokasis_table', 1),
(69, '2023_03_24_214123_create_pengadaans_table', 1),
(70, '2023_03_24_232021_create_statuspengadaans_table', 1),
(71, '2023_03_31_220225_create_satuans_table', 1),
(72, '2025_07_15_005056_create_user_profiles_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('bagus@gmail.com', '$2y$10$pYnTcuF3WxGwLVW94piGf.v6iFpqdII0nrg3CRV/n7ieSizhBaxei', '2025-08-19 04:45:02');

-- --------------------------------------------------------

--
-- Table structure for table `pengadaans`
--

CREATE TABLE `pengadaans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pengadaan` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `quantity` int(11) NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `lokasi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengadaans`
--

INSERT INTO `pengadaans` (`id`, `nama_pengadaan`, `deskripsi`, `quantity`, `tanggal_pengajuan`, `user_id`, `lokasi_id`, `barang_id`, `kategori_id`, `created_at`, `updated_at`) VALUES
(1, 'laptop Acer 14 inch', '<p>untuk pegawai</p>', 20, '2025-08-19', 4, NULL, NULL, 1, '2025-08-18 20:46:49', '2025-08-18 20:46:49'),
(2, 'Kursi Mahasiswa', '<p>Untuk penempatan ruang laboratorium</p>', 30, '2025-08-19', 4, NULL, NULL, 2, '2025-08-19 00:19:05', '2025-08-19 00:22:10'),
(3, 'Kursi Mahasiswa', '<p>Untuk ruang kelas&nbsp;</p>', 30, '2025-08-19', 4, NULL, NULL, 2, '2025-08-19 00:21:48', '2025-08-19 00:21:48'),
(4, 'Kursi Dosen', '<p>Ruang Kelas</p>', 1, '2025-08-19', 4, NULL, NULL, 2, '2025-08-19 00:22:41', '2025-08-19 00:22:41'),
(5, 'Papan Tulis', '<p>Ruang Kelas</p>', 1, '2025-08-19', 4, NULL, NULL, 2, '2025-08-19 00:23:01', '2025-08-19 00:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `satuans`
--

CREATE TABLE `satuans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `satuans`
--

INSERT INTO `satuans` (`id`, `nama`, `deskripsi`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Tetap', '<p>Aset Tetap</p>', 2, '2025-08-18 20:22:23', '2025-08-18 20:22:23');

-- --------------------------------------------------------

--
-- Table structure for table `statuspengadaans`
--

CREATE TABLE `statuspengadaans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `approval_level` enum('kepalabagianumum','purchase','completed') NOT NULL DEFAULT 'kepalabagianumum',
  `kepalabagian_approved` tinyint(1) NOT NULL DEFAULT 0,
  `purchase_approved` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','disetujui','ditolak') NOT NULL,
  `catatan` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pengadaan_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statuspengadaans`
--

INSERT INTO `statuspengadaans` (`id`, `approval_level`, `kepalabagian_approved`, `purchase_approved`, `status`, `catatan`, `user_id`, `pengadaan_id`, `created_at`, `updated_at`) VALUES
(1, 'kepalabagianumum', 0, 0, 'pending', 'Pengajuan awal', NULL, 1, '2025-08-18 20:46:49', '2025-08-18 20:46:49'),
(2, 'kepalabagianumum', 0, 0, 'pending', 'Pengajuan awal', NULL, 2, '2025-08-19 00:19:05', '2025-08-19 00:19:05'),
(3, 'kepalabagianumum', 0, 0, 'pending', 'Pengajuan awal', NULL, 3, '2025-08-19 00:21:48', '2025-08-19 00:21:48'),
(4, 'kepalabagianumum', 0, 0, 'pending', 'Pengajuan awal', NULL, 4, '2025-08-19 00:22:41', '2025-08-19 00:22:41'),
(5, 'purchase', 1, 0, 'pending', 'Pengajuan awal', 6, 5, '2025-08-19 00:23:01', '2025-08-19 00:54:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `roles` enum('purchase','kepalabagianumum','staff') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `roles`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Hardino', 'hardino@gmail.com', NULL, '$2y$10$MiTczqsFyf2Z.OU8kg2HYOOH/P5PmvzpodT8F0T2ngdcfKlv2R2LC', 'purchase', NULL, '2025-08-18 20:18:21', '2025-08-18 20:18:21'),
(2, 'Bagus Wartabola', 'baguswartabola@gmail.com', NULL, '$2y$10$/MIyKMUym8xVjM8ZN1W1aeI39U0Q20pB5JOWWgBogqYnPeRpGMe1C', 'staff', NULL, '2025-08-18 20:18:21', '2025-08-19 00:26:02'),
(3, 'Mujiyono', 'mujiyono@gmail.com', NULL, '$2y$10$yyQzjvBqZ2HiNpyZCKFjNuHEjFesqZxJ/Y5Etabiau3hU/LbekkgC', 'kepalabagianumum', NULL, '2025-08-18 20:18:21', '2025-08-18 20:18:21'),
(4, 'bagus ronaldo', 'bagus@gmail.com', NULL, '$2y$10$xejwrQao1hu8zwzNR76NEO6Ky5pw7xjm/y6rdARIukgq62RqDSNA2', 'staff', NULL, '2025-08-18 20:19:17', '2025-08-19 07:51:37'),
(6, 'Udin Simanjuntak', 'udin@gmail.com', NULL, '$2y$10$kZFa5WBQg5lObCY2k.fHjO4yAW5Qlv/zNBzQiQq/KVWpsgEgeRxSu', 'kepalabagianumum', NULL, '2025-08-19 00:31:09', '2025-08-19 00:31:09');

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `user_id`, `photo_path`, `phone`, `address`, `birthdate`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, '087786498332', 'Cuy Universe', '2001-01-15', '2025-08-19 00:25:58', '2025-08-19 00:25:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_kode_barang_unique` (`kode_barang`),
  ADD KEY `barangs_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategoris_user_id_foreign` (`user_id`);

--
-- Indexes for table `lokasis`
--
ALTER TABLE `lokasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lokasis_kode_lokasi_unique` (`kode_lokasi`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengadaans`
--
ALTER TABLE `pengadaans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengadaans_user_id_foreign` (`user_id`),
  ADD KEY `pengadaans_lokasi_id_foreign` (`lokasi_id`),
  ADD KEY `pengadaans_barang_id_foreign` (`barang_id`),
  ADD KEY `pengadaans_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `satuans`
--
ALTER TABLE `satuans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `satuans_user_id_foreign` (`user_id`);

--
-- Indexes for table `statuspengadaans`
--
ALTER TABLE `statuspengadaans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `statuspengadaans_user_id_foreign` (`user_id`),
  ADD KEY `statuspengadaans_pengadaan_id_foreign` (`pengadaan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_profiles_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lokasis`
--
ALTER TABLE `lokasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `pengadaans`
--
ALTER TABLE `pengadaans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `satuans`
--
ALTER TABLE `satuans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `statuspengadaans`
--
ALTER TABLE `statuspengadaans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kategoris`
--
ALTER TABLE `kategoris`
  ADD CONSTRAINT `kategoris_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengadaans`
--
ALTER TABLE `pengadaans`
  ADD CONSTRAINT `pengadaans_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengadaans_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengadaans_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasis` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengadaans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `satuans`
--
ALTER TABLE `satuans`
  ADD CONSTRAINT `satuans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `statuspengadaans`
--
ALTER TABLE `statuspengadaans`
  ADD CONSTRAINT `statuspengadaans_pengadaan_id_foreign` FOREIGN KEY (`pengadaan_id`) REFERENCES `pengadaans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `statuspengadaans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
