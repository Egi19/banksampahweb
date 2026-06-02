-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 02, 2026 at 07:57 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bank_sampah`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` bigint UNSIGNED NOT NULL,
  `judul_postingan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi_postingan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `detail_id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaksi_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sampah_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_kg` decimal(15,2) NOT NULL,
  `harga_per_kg` decimal(10,2) NOT NULL,
  `harga_total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`detail_id`, `transaksi_id`, `sampah_id`, `berat_kg`, `harga_per_kg`, `harga_total`, `created_at`, `updated_at`) VALUES
('DTL001', 'TR001', 'SMP001', '20.00', '2000.00', '40000.00', '2025-06-23 20:34:47', '2025-06-23 20:34:47'),
('DTL002', 'TR002', 'SMP001', '10.00', '2000.00', '20000.00', '2026-06-02 00:31:11', '2026-06-02 00:31:11');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `nama`, `email`, `pesan`, `created_at`, `updated_at`) VALUES
(1, 'erik', 'tes@gmail.com', 'erik gaming', '2026-06-02 00:21:39', '2026-06-02 00:21:39');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_kami`
--

CREATE TABLE `lokasi_kami` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lokasi Kami',
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_artikel`
--

CREATE TABLE `media_artikel` (
  `id` bigint UNSIGNED NOT NULL,
  `artikel_id` bigint UNSIGNED NOT NULL,
  `file_gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2025_05_21_024100_create_warga_table', 1),
(5, '2025_05_21_024341_create_saldo_table', 1),
(6, '2025_05_23_024410_create_petugas_table', 1),
(7, '2025_05_23_024430_create_sampah_table', 1),
(8, '2025_05_23_024536_create_transaksi_table', 1),
(9, '2025_05_23_024601_create_detail_transaksi_table', 1),
(10, '2025_05_26_024700_create_artikel_table', 1),
(11, '2025_05_26_024724_create_media_artikel_table', 1),
(12, '2025_05_26_024946_create_tentang_kami_table', 1),
(13, '2025_05_27_000001_create_lokasi_kami_table', 1),
(14, '2025_05_29_000001_alter_role_enum_kepala_desa_on_petugas_table', 1),
(15, '2025_05_30_000000_create_feedback_table', 1),
(16, '2025_06_15_ubah_panjang_warga_id_transaksi', 1),
(17, '2025_06_15_ubah_tambah_stok_kg_sampah', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `petugas_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas','kepala_desa') COLLATE utf8mb4_unicode_ci DEFAULT 'petugas',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`petugas_id`, `nama`, `email`, `username`, `password`, `role`, `foto`, `created_at`, `updated_at`) VALUES
('PTG001', 'Kepdes', 'kepdes@example.com', 'kepdes', '$2y$12$gw/iNl7F4BF3LmidMqjbTeT7hYiR/7aOiZRMBO6YhAatrPqcuTSEG', 'kepala_desa', NULL, '2025-06-23 20:45:25', '2026-06-02 00:32:56'),
('PTGS01', 'Admin', 'admin@example.com', 'admin', '$2y$12$rCj7KO5vmGeJJEfv8y2W5.I7KnRX0ExCoZbCAz85RqGP4cqXjydXu', 'admin', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('PTGS02', 'Petugas', 'petugas@example.com', 'petugas', '$2y$12$AzLH8xvX8F.cSs52bJvZtOoQcGHQUTLs/9MKuh1O5Skpd4LutkEX6', 'petugas', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21');

-- --------------------------------------------------------

--
-- Table structure for table `saldo`
--

CREATE TABLE `saldo` (
  `saldo_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warga_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `saldo` decimal(15,2) NOT NULL,
  `tanggal_update` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saldo`
--

INSERT INTO `saldo` (`saldo_id`, `warga_id`, `saldo`, `tanggal_update`, `created_at`, `updated_at`) VALUES
('SLD001', 'WRG001', '60000.00', NULL, '2025-06-23 20:29:21', '2026-06-02 00:31:11'),
('SLD002', 'WRG002', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD003', 'WRG003', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD004', 'WRG004', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD005', 'WRG005', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD006', 'WRG006', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD007', 'WRG007', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD008', 'WRG008', '0.00', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('SLD009', 'WRG009', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD010', 'WRG010', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD011', 'WRG011', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD012', 'WRG012', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD013', 'WRG013', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD014', 'WRG014', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD015', 'WRG015', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD016', 'WRG016', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD017', 'WRG017', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD018', 'WRG018', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD019', 'WRG019', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('SLD020', 'WRG020', '0.00', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22');

-- --------------------------------------------------------

--
-- Table structure for table `sampah`
--

CREATE TABLE `sampah` (
  `sampah_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_sampah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_per_kg` decimal(10,2) NOT NULL,
  `stok_kg` decimal(15,2) NOT NULL DEFAULT '0.00',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sampah`
--

INSERT INTO `sampah` (`sampah_id`, `nama_sampah`, `harga_per_kg`, `stok_kg`, `gambar`, `created_at`, `updated_at`) VALUES
('SMP001', 'Plastik', '2000.00', '0.00', NULL, '2025-06-23 20:32:45', '2025-06-23 20:32:45');

-- --------------------------------------------------------

--
-- Table structure for table `tentang_kami`
--

CREATE TABLE `tentang_kami` (
  `id` bigint UNSIGNED NOT NULL,
  `isi_tentang_kami` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `transaksi_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warga_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `petugas_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_transaksi` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`transaksi_id`, `kode_transaksi`, `warga_id`, `petugas_id`, `tanggal_transaksi`, `created_at`, `updated_at`) VALUES
('TR001', 'TR001', 'WRG001', 'PTGS02', '2025-06-23 17:00:00', '2025-06-23 20:34:47', '2025-06-23 20:34:47'),
('TR002', 'TR002', 'WRG001', 'PTGS02', '2026-06-01 17:00:00', '2026-06-02 00:31:11', '2026-06-02 00:31:11');

-- --------------------------------------------------------

--
-- Table structure for table `warga`
--

CREATE TABLE `warga` (
  `warga_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_registrasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_lengkap` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'profil.png',
  `status` enum('aktif','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warga`
--

INSERT INTO `warga` (`warga_id`, `no_registrasi`, `nik`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `no_hp`, `email`, `alamat_lengkap`, `foto`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
('WRG001', 'WRG20250624001', '3631666296506212', 'Irfan Jailani', 'Laki-laki', 'Solok', '1979-02-03', '084776452791', 'mala47@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG002', 'WRG20250624002', '4512687909673013', 'Endra Agustina', 'Laki-laki', 'Bukittinggi', '1983-09-17', '089514499233', 'rsitumorang@example.com', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG003', 'WRG20250624003', '2931190143599227', 'Hari Uwais', 'Perempuan', 'Kendari', '1975-02-19', '085121022594', 'kunthara20@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG004', 'WRG20250624004', '7058798353193379', 'Luwar Purnawati', 'Perempuan', 'Surakarta', '1987-07-23', '081155007897', 'puspasari.jayadi@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG005', 'WRG20250624005', '7763855702800408', 'Laila Anggraini', 'Perempuan', 'Denpasar', '1980-06-29', '088216697606', 'xdamanik@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG006', 'WRG20250624006', '0190020531588855', 'Dewi Damanik', 'Perempuan', 'Padang', '1999-07-08', '086653870880', 'wulan.situmorang@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG007', 'WRG20250624007', '8389780644838899', 'Amelia Usada', 'Perempuan', 'Administrasi Jakarta Timur', '1993-10-02', '088065787700', 'vivi54@example.com', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG008', 'WRG20250624008', '0236217235536806', 'Ulya Zulaika', 'Perempuan', 'Bima', '1971-03-17', '082164051684', 'simbolon.kiandra@example.com', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:21', '2025-06-23 20:29:21'),
('WRG009', 'WRG20250624009', '8782139871974933', 'Lalita Samosir', 'Laki-laki', 'Ternate', '1996-11-23', '086242783855', 'winda.lailasari@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG010', 'WRG20250624010', '0451160379860248', 'Adiarja Sitompul', 'Laki-laki', 'Padangpanjang', '1995-12-27', '084093170221', 'ajiono.manullang@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG011', 'WRG20250624011', '9918753858838369', 'Devi Marbun', 'Laki-laki', 'Serang', '1999-05-07', '082179161561', 'garang56@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG012', 'WRG20250624012', '8863917977612113', 'Pangestu Lailasari', 'Perempuan', 'Kotamobagu', '1977-04-11', '088896507846', 'suartini.yessi@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG013', 'WRG20250624013', '8815113081410723', 'Rahmat Gunarto', 'Perempuan', 'Pekalongan', '1988-08-26', '089704194756', 'frahayu@example.com', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG014', 'WRG20250624014', '5378231627303381', 'Daniswara Laksmiwati', 'Perempuan', 'Administrasi Jakarta Barat', '1975-04-28', '084985157730', 'tira.marbun@example.com', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG015', 'WRG20250624015', '4502870873590613', 'Balangga Astuti', 'Laki-laki', 'Pematangsiantar', '1980-03-18', '087444675901', 'wardi.samosir@example.com', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG016', 'WRG20250624016', '1048940506469833', 'Yance Lestari', 'Perempuan', 'Sukabumi', '1979-08-18', '086602248979', 'kasiran18@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG017', 'WRG20250624017', '7115384063701308', 'Diah Simbolon', 'Perempuan', 'Bandung', '1977-09-30', '089226099105', 'wusada@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG018', 'WRG20250624018', '4503165169946843', 'Leo Jailani', 'Laki-laki', 'Solok', '1985-04-21', '084357357667', 'tantri.prasetya@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG019', 'WRG20250624019', '1703052528936766', 'Tania Kuswoyo', 'Perempuan', 'Batam', '1971-08-21', '082788295324', 'akarsana98@example.org', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22'),
('WRG020', 'WRG20250624020', '0622203251952890', 'Putu Safitri', 'Perempuan', 'Palopo', '1975-11-28', '087320830507', 'harjaya.purwanti@example.net', 'Kp. Jati Parung', 'default.jpg', 'aktif', NULL, '2025-06-23 20:29:22', '2025-06-23 20:29:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `detail_transaksi_transaksi_id_foreign` (`transaksi_id`),
  ADD KEY `detail_transaksi_sampah_id_foreign` (`sampah_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lokasi_kami`
--
ALTER TABLE `lokasi_kami`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_artikel`
--
ALTER TABLE `media_artikel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_artikel_artikel_id_foreign` (`artikel_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`petugas_id`),
  ADD UNIQUE KEY `petugas_email_unique` (`email`),
  ADD UNIQUE KEY `petugas_username_unique` (`username`);

--
-- Indexes for table `saldo`
--
ALTER TABLE `saldo`
  ADD PRIMARY KEY (`saldo_id`),
  ADD KEY `saldo_warga_id_foreign` (`warga_id`);

--
-- Indexes for table `sampah`
--
ALTER TABLE `sampah`
  ADD PRIMARY KEY (`sampah_id`);

--
-- Indexes for table `tentang_kami`
--
ALTER TABLE `tentang_kami`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`transaksi_id`),
  ADD KEY `transaksi_warga_id_foreign` (`warga_id`),
  ADD KEY `transaksi_petugas_id_foreign` (`petugas_id`);

--
-- Indexes for table `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`warga_id`),
  ADD UNIQUE KEY `warga_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lokasi_kami`
--
ALTER TABLE `lokasi_kami`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_artikel`
--
ALTER TABLE `media_artikel`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tentang_kami`
--
ALTER TABLE `tentang_kami`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_sampah_id_foreign` FOREIGN KEY (`sampah_id`) REFERENCES `sampah` (`sampah_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`transaksi_id`) ON DELETE CASCADE;

--
-- Constraints for table `media_artikel`
--
ALTER TABLE `media_artikel`
  ADD CONSTRAINT `media_artikel_artikel_id_foreign` FOREIGN KEY (`artikel_id`) REFERENCES `artikel` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `saldo`
--
ALTER TABLE `saldo`
  ADD CONSTRAINT `saldo_warga_id_foreign` FOREIGN KEY (`warga_id`) REFERENCES `warga` (`warga_id`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`petugas_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_warga_id_foreign` FOREIGN KEY (`warga_id`) REFERENCES `warga` (`warga_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
