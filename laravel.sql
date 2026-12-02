-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 02:03 PM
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
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dosens`
--

CREATE TABLE `dosens` (
  `nidn` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `homebase` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif Mengajar',
  `kuota_pa` varchar(255) NOT NULL DEFAULT '8 Mahasiswa',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dosens`
--

INSERT INTO `dosens` (`nidn`, `nama`, `homebase`, `jabatan`, `status`, `kuota_pa`, `created_at`, `updated_at`) VALUES
('0403116801', 'Prof. Dr. Ir. Hendra Kusuma', 'Teknik Informatika', 'Guru Besar', 'Aktif Mengajar', '10 Mahasiswa', NULL, NULL),
('0411037201', 'Ir. Bambang Wijaya, M.T.', 'Teknik Informatika', 'Lektor', 'Aktif Mengajar', '7 Mahasiswa', NULL, NULL),
('0412087501', 'Dr. Ir. Hendra Wijaya, M.T.', 'Teknik Informatika', 'Lektor Kepala', 'Aktif Mengajar', '8 Mahasiswa', NULL, NULL),
('0418058603', 'Ferry Sandi, S.T., M.Sc.', 'Teknik Informatika', 'Asisten Ahli', 'Aktif Mengajar', '5 Mahasiswa', NULL, NULL),
('0420048102', 'Dr. Aris Subagyo, M.T.', 'Teknik Informatika', 'Lektor', 'Aktif Mengajar', '6 Mahasiswa', NULL, NULL);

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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `krs`
--

CREATE TABLE `krs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `kode_matkul` varchar(255) NOT NULL,
  `status_krs` varchar(255) NOT NULL DEFAULT 'MENUNGGU_PERSETUJUAN',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `krs`
--

INSERT INTO `krs` (`id`, `nim`, `kode_matkul`, `status_krs`, `created_at`, `updated_at`) VALUES
(27, '240101003', 'IF2101', 'DISETUJUI', '2026-12-02 05:42:10', '2026-12-02 05:42:10'),
(28, '240101003', 'IF2103', 'DISETUJUI', '2026-12-02 05:42:10', '2026-12-02 05:42:10'),
(29, '240101003', 'IF2104', 'DISETUJUI', '2026-12-02 05:42:10', '2026-12-02 05:42:10'),
(30, '240101003', 'IF2105', 'DISETUJUI', '2026-12-02 05:42:10', '2026-12-02 05:42:10'),
(61, '240101004', 'IF2101', 'TERVALIDASI', '2026-12-02 06:00:47', '2026-12-02 06:00:47'),
(62, '240101004', 'IF2103', 'TERVALIDASI', '2026-12-02 06:00:47', '2026-12-02 06:00:47'),
(63, '240101004', 'IF2104', 'TERVALIDASI', '2026-12-02 06:00:47', '2026-12-02 06:00:47'),
(64, '240101004', 'IF2105', 'TERVALIDASI', '2026-12-02 06:00:47', '2026-12-02 06:00:47');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswas`
--

CREATE TABLE `mahasiswas` (
  `nim` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL,
  `prodi_nama` varchar(255) NOT NULL,
  `kelas` varchar(255) NOT NULL DEFAULT 'Kelas A',
  `batch` varchar(255) NOT NULL,
  `semester` int(11) NOT NULL DEFAULT 1,
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `ukt` varchar(255) NOT NULL DEFAULT 'Belum Lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswas`
--

INSERT INTO `mahasiswas` (`nim`, `nama`, `prodi`, `prodi_nama`, `kelas`, `batch`, `semester`, `status`, `ukt`, `created_at`, `updated_at`) VALUES
('220101001', 'Ahmad Fauzi', 'TI', 'Teknik Informatika', 'Kelas A', '2023', 4, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('230101002', 'Siti Nurhaliza', 'TI', 'Teknik Informatika', 'Kelas A', '2023', 4, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('230101003', 'Dimas Anggara', 'TI', 'Teknik Informatika', 'Kelas B', '2023', 4, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('230101004', 'Fani Rahmawati', 'TI', 'Teknik Informatika', 'Kelas A', '2023', 4, 'Aktif', 'Belum Lunas', NULL, '2026-12-02 06:00:31'),
('230201001', 'Rizky Ramadhan', 'SI', 'Sistem Informasi', 'Kelas A', '2023', 4, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('240101001', 'subekti kurniawanto', 'TI', 'Teknik Informatika', 'Kelas A', '2024', 1, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('240101002', 'ahmad fauzan', 'TI', 'Teknik Informatika', 'Kelas A', '2024', 1, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('240101003', 'Rahma Laila', 'TI', 'Teknik Informatika', 'Kelas A', '2024', 1, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31'),
('240101004', 'amin rais', 'TI', 'Teknik Informatika', 'Kelas A', '2024', 1, 'Aktif', 'Lunas', NULL, '2026-12-02 06:00:31');

-- --------------------------------------------------------

--
-- Table structure for table `mata_kuliahs`
--

CREATE TABLE `mata_kuliahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kelas` varchar(255) NOT NULL DEFAULT 'Kelas A',
  `deskripsi` varchar(255) DEFAULT NULL,
  `sks` int(11) NOT NULL DEFAULT 3,
  `dosen` varchar(255) NOT NULL,
  `jadwal` varchar(255) NOT NULL,
  `ruang` varchar(255) NOT NULL,
  `sifat` varchar(255) NOT NULL DEFAULT 'Wajib',
  `status` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_kuliahs`
--

INSERT INTO `mata_kuliahs` (`id`, `kode`, `nama`, `kelas`, `deskripsi`, `sks`, `dosen`, `jadwal`, `ruang`, `sifat`, `status`, `created_at`, `updated_at`) VALUES
(1, 'IF2104', 'Sistem Basis Data', 'Kelas A', 'Kelas Pagi • Database System', 3, 'Dr. Ir. Hendra Wijaya, M.T.', 'Senin, 08:00 - 10:30', 'Lab Data (Gd. B)', 'Wajib', 'Aktif', NULL, NULL),
(2, 'IF2101', 'Algoritma & Pemrograman II', 'Kelas A', 'Kelas Pagi • Core Algorithms', 3, 'Prof. Dr. Ir. Hendra Kusuma', 'Selasa, 08:00 - 10:30', 'Lab Komputer 01', 'Wajib', 'Aktif', NULL, NULL),
(3, 'IF2103', 'Rekayasa Perangkat Lunak', 'Kelas A', 'Kelas Pagi • Software Lifecycle', 3, 'Dr. Aris Subagyo, M.T.', 'Rabu, 08:00 - 10:30', 'R.204', 'Wajib', 'Aktif', NULL, NULL),
(4, 'IF2105', 'Arsitektur Komputer', 'Kelas A', 'Kelas Pagi • Hardware Architecture', 3, 'Ferry Sandi, S.T., M.Sc.', 'Kamis, 08:00 - 10:30', 'Lab Hardware', 'Wajib', 'Aktif', NULL, NULL),
(5, 'IF2104', 'Sistem Basis Data', 'Kelas B', 'Kelas Siang • Database System', 3, 'Dr. Ir. Hendra Wijaya, M.T.', 'Senin, 13:00 - 15:30', 'Lab Data (Gd. B)', 'Wajib', 'Aktif', NULL, NULL),
(6, 'IF2102', 'Sistem Operasi', 'Kelas B', 'Kelas Siang • Process & Memory', 3, 'Dr. Aris Subagyo, M.T.', 'Selasa, 13:00 - 15:30', 'R.302 (Gd. B)', 'Wajib', 'Aktif', NULL, NULL),
(7, 'KU2001', 'Etika Profesi & Komunikasi', 'Kelas C', 'Kelas Malam • Professional Ethics', 2, 'Ir. Bambang Wijaya, M.T.', 'Rabu, 18:30 - 20:10', 'R.105', 'Wajib', 'Aktif', NULL, NULL);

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_02_084302_create_siakad_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nilais`
--

CREATE TABLE `nilais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nim` varchar(255) NOT NULL,
  `kode` varchar(255) NOT NULL,
  `kelas` varchar(255) NOT NULL DEFAULT 'Kelas A',
  `nilai_akhir` double NOT NULL DEFAULT 0,
  `grade` varchar(255) NOT NULL DEFAULT '-',
  `bobot` double NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'BELUM DINILAI',
  `terbit` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilais`
--

INSERT INTO `nilais` (`id`, `nim`, `kode`, `kelas`, `nilai_akhir`, `grade`, `bobot`, `status`, `terbit`, `created_at`, `updated_at`) VALUES
(1, '240101003', 'IF2101', 'Kelas A', 85, 'A', 4, 'LULUS', 1, NULL, '2026-12-02 05:42:23');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1uXBbjOPHpBU9oQ5wkSnOaIc7fI56XnADL0DD1gX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV3hJWFpMenZWZ2Qzamd6Mk1WTXV1bTczWFNiSWNFOTZnclpLVlRRWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvYWxsLWRhdGEiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796216447),
('uhvtJzESbTjoaqOW5zl4Yyw0O25lUIsMgDuKP7H9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjBLTVZDdjFjVDc4djdkM1ZBZ3FJV1d5VmwzbHZnV25GNkx4NW5TNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hcGkvYWxsLWRhdGEiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796215375);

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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `dosens`
--
ALTER TABLE `dosens`
  ADD PRIMARY KEY (`nidn`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `krs`
--
ALTER TABLE `krs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswas`
--
ALTER TABLE `mahasiswas`
  ADD PRIMARY KEY (`nim`);

--
-- Indexes for table `mata_kuliahs`
--
ALTER TABLE `mata_kuliahs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilais`
--
ALTER TABLE `nilais`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `krs`
--
ALTER TABLE `krs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `mata_kuliahs`
--
ALTER TABLE `mata_kuliahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `nilais`
--
ALTER TABLE `nilais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
