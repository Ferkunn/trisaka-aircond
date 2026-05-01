-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 01 Bulan Mei 2026 pada 04.18
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trisaka_aircond`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(3, 'nufap', 'nur@gmail.com', '$2y$12$U.w7I00MSlw7Vd6CGgFYPOZixDgCgZQcJZTLIhaVK5xh7qYm3Z.wa', 'owner', '2026-04-30 08:24:31', '2026-04-30 08:24:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `no_hp` varchar(50) NOT NULL,
  `alamat` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `tipe` enum('reguler','kontrak','korporat','premium') DEFAULT 'reguler',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `nama`, `no_hp`, `alamat`, `catatan`, `tipe`, `created_at`, `updated_at`) VALUES
(1, 'Hotel Grand Jogja', '027456700 1', 'Jl. Malioboro No.12, Gedongtengen', 'Hotel bintang 4 - 60 unit AC', 'korporat', '2024-01-04 17:00:00', '2024-01-04 17:00:00'),
(2, 'Hotel Merdeka Yogya', '0274567002', 'Jl. Dagen No.37, Gedongtengen', 'Hotel bintang 3 - 45 unit AC', 'korporat', '2024-01-09 17:00:00', '2024-01-09 17:00:00'),
(3, 'RS Panti Rapih', '0274567003', 'Jl. Cik Di Tiro No.30, Gondokusuman', 'Rumah sakit - 80 unit AC', 'korporat', '2024-01-14 17:00:00', '2024-01-14 17:00:00'),
(4, 'PT. Maju Bersama', '0812300100 1', 'Jl. Solo KM 8, Maguwoharjo', 'Kantor - 25 unit AC', 'korporat', '2024-01-19 17:00:00', '2024-01-19 17:00:00'),
(5, 'Apartemen Greenview', '0812300100 2', 'Ring Road Utara No.10, Sinduadi', 'Apartemen - 120 unit AC', 'korporat', '2024-01-31 17:00:00', '2024-01-31 17:00:00'),
(6, 'Kantor PLN Yogya', '0274567004', 'Jl. Gedongkuning No.3, Banguntapan', 'Kantor PLN - 35 unit AC', 'korporat', '2024-02-04 17:00:00', '2024-02-04 17:00:00'),
(7, 'Mall Ambarukmo Plaza', '0274567005', 'Jl. Laksda Adisucipto No.19', 'Mall - 200 unit AC central', 'korporat', '2024-02-09 17:00:00', '2024-02-09 17:00:00'),
(8, 'Hotel Tentrem', '0274567006', 'Jl. AM Sangaji No.72A', 'Hotel bintang 5 - 90 unit AC', 'korporat', '2024-02-14 17:00:00', '2024-02-14 17:00:00'),
(9, 'Kost Pak Budi Santoso', '0812400100 1', 'Jl. Kaliurang KM 7, Sleman', 'Kost 20 kamar - kontrak bulanan', 'kontrak', '2024-02-19 17:00:00', '2024-02-19 17:00:00'),
(10, 'Villa Pinus Kaliurang', '0812400100 2', 'Jl. Kaliurang KM 25, Pakem', 'Villa 8 unit AC - kontrak 2 minggu', 'kontrak', '2024-02-29 17:00:00', '2024-02-29 17:00:00'),
(11, 'Kost Bu Dewi Rahayu', '0812400100 3', 'Jl. Seturan Raya No.15, Depok', 'Kost 15 kamar - kontrak bulanan', 'kontrak', '2024-03-04 17:00:00', '2024-03-04 17:00:00'),
(12, 'Kost Pak Hartono', '0812400100 4', 'Jl. Babarsari No.22, Depok', 'Kost 12 kamar - kontrak 3 bulan', 'kontrak', '2024-03-09 17:00:00', '2024-03-09 17:00:00'),
(13, 'Villa Sawah Indah', '0812400100 5', 'Jl. Magelang KM 10, Mlati', 'Villa 5 unit AC', 'kontrak', '2024-03-14 17:00:00', '2024-03-14 17:00:00'),
(14, 'Ruko Pak Agung', '0812400100 6', 'Jl. Godean KM 5, Gamping', 'Ruko 3 lantai - 8 unit AC', 'kontrak', '2024-03-19 17:00:00', '2024-03-19 17:00:00'),
(15, 'Kost Bu Siti Aminah', '0812400100 7', 'Jl. Perumnas Condongcatur No.8', 'Kost 18 kamar - kontrak bulanan', 'kontrak', '2024-03-31 17:00:00', '2024-03-31 17:00:00'),
(16, 'Resto Pawon Jogja', '0812400100 8', 'Jl. Prawirotaman No.5, Mantrijeron', 'Restoran - 10 unit AC', 'kontrak', '2024-04-04 17:00:00', '2024-04-04 17:00:00'),
(17, 'Pak Tri Wahyono', '082124223959', 'Jl. Cendana No.7, Gondokusuman', 'Pelanggan VIP - rumah mewah 6 unit AC', 'premium', '2024-04-09 17:00:00', '2024-04-09 17:00:00'),
(18, 'Bu Sari Kusumawati', '0812500100 1', 'Jl. Nogotirto No.12, Gamping', 'Premium - 4 unit AC', 'premium', '2024-04-14 17:00:00', '2024-04-14 17:00:00'),
(19, 'Pak Rizky Mahendra', '0812500100 2', 'Jl. Bantul KM 3, Sewon', 'Premium - rumah 5 unit AC', 'premium', '2024-04-30 17:00:00', '2024-04-30 17:00:00'),
(20, 'Bu Dewi Lestari', '0812500100 3', 'Jl. Wates KM 5, Gamping', 'Premium - 3 unit AC', 'premium', '2024-05-04 17:00:00', '2024-05-04 17:00:00'),
(21, 'Pak Ahmad Fauzi', '0812600100 1', 'Jl. Wonosari KM 7, Banguntapan', 'Rumah pribadi', 'reguler', '2024-05-09 17:00:00', '2024-05-09 17:00:00'),
(22, 'Bu Rina Wijayanti', '0812600100 2', 'Jl. Imogiri Timur No.45, Sewon', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-05-14 17:00:00', '2024-05-14 17:00:00'),
(23, 'Pak Dedi Kurniawan', '0812600100 3', 'Jl. Pleret No.8, Bantul', 'Rumah pribadi', 'reguler', '2024-05-31 17:00:00', '2024-05-31 17:00:00'),
(24, 'Bu Fitri Handayani', '0812600100 4', 'Jl. Piyungan No.12, Banguntapan', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-06-04 17:00:00', '2024-06-04 17:00:00'),
(25, 'Pak Joko Susilo', '0812600100 5', 'Jl. Parangtritis KM 4, Sewon', 'Rumah pribadi', 'reguler', '2024-06-09 17:00:00', '2024-06-09 17:00:00'),
(26, 'Bu Ayu Pertiwi', '0812600100 6', 'Jl. Imogiri Barat No.30, Sewon', 'Rumah pribadi - 3 unit AC', 'reguler', '2024-06-14 17:00:00', '2024-06-14 17:00:00'),
(27, 'Pak Hendra Saputra', '0812600100 7', 'Jl. Ring Road Selatan No.15', 'Rumah pribadi', 'reguler', '2024-06-30 17:00:00', '2024-06-30 17:00:00'),
(28, 'Bu Nining Rahayu', '0812600100 8', 'Jl. Kotagede No.22, Kotagede', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-07-04 17:00:00', '2024-07-04 17:00:00'),
(29, 'Pak Wahyu Nugroho', '0812600100 9', 'Jl. Giwangan No.7, Umbulharjo', 'Rumah pribadi', 'reguler', '2024-07-09 17:00:00', '2024-07-09 17:00:00'),
(30, 'Bu Indah Permatasari', '0812600101 0', 'Jl. Kusumanegara No.18, Umbulharjo', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-07-14 17:00:00', '2024-07-14 17:00:00'),
(31, 'Pak Bambang Hermanto', '0812600101 1', 'Jl. Lempuyangan No.5, Danurejan', 'Rumah pribadi', 'reguler', '2024-07-31 17:00:00', '2024-07-31 17:00:00'),
(32, 'Bu Rini Astuti', '0812600101 2', 'Jl. Demangan No.8, Gondokusuman', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-08-04 17:00:00', '2024-08-04 17:00:00'),
(33, 'Pak Sigit Pramono', '0812600101 3', 'Jl. Gejayan No.34, Depok', 'Rumah pribadi', 'reguler', '2024-08-09 17:00:00', '2024-08-09 17:00:00'),
(34, 'Bu Wati Supriyanti', '0812600101 4', 'Jl. Kledokan No.11, Depok', 'Rumah pribadi - 3 unit AC', 'reguler', '2024-08-14 17:00:00', '2024-08-14 17:00:00'),
(35, 'Pak Eko Prasetyo', '0812600101 5', 'Jl. Selokan Mataram No.9, Mlati', 'Rumah pribadi', 'reguler', '2024-08-31 17:00:00', '2024-08-31 17:00:00'),
(36, 'Bu Laras Wulandari', '0812600101 6', 'Jl. Magelang KM 7, Mlati', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-09-04 17:00:00', '2024-09-04 17:00:00'),
(37, 'Pak Fandi Akhmad', '0812600101 7', 'Jl. Godean KM 8, Gamping', 'Rumah pribadi', 'reguler', '2024-09-09 17:00:00', '2024-09-09 17:00:00'),
(38, 'Bu Mega Silviana', '0812600101 8', 'Jl. Wates KM 8, Sedayu', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-09-14 17:00:00', '2024-09-14 17:00:00'),
(39, 'Pak Danu Prasetya', '0812600101 9', 'Jl. Bantul KM 5, Sewon', 'Rumah pribadi', 'reguler', '2024-09-30 17:00:00', '2024-09-30 17:00:00'),
(40, 'Bu Endah Sulistyowati', '0812600102 0', 'Jl. Imogiri Timur KM 8, Banguntapan', 'Rumah pribadi - 2 unit AC', 'reguler', '2024-10-04 17:00:00', '2024-10-04 17:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwals`
--

CREATE TABLE `jadwals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `teknisi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam` time DEFAULT NULL,
  `layanan_nama` varchar(255) NOT NULL,
  `alamat_lokasi` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('booking','dikerjakan','selesai','batal') NOT NULL DEFAULT 'booking',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwals`
--

INSERT INTO `jadwals` (`id`, `transaksi_id`, `customer_id`, `teknisi_id`, `tanggal`, `jam`, `layanan_nama`, `alamat_lokasi`, `catatan`, `status`, `created_at`, `updated_at`) VALUES
(1, 91, 9, 2, '2025-06-23', '08:00:00', 'Cuci AC 5 unit', 'Jl. Kaliurang KM 7, Sleman', 'Kost Pak Budi lantai 2', 'dikerjakan', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(2, 92, 26, 3, '2025-06-23', '09:30:00', 'Service AC', 'Jl. Imogiri Timur No.45', 'Rumah Bu Rina', 'dikerjakan', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(3, 93, 3, 1, '2025-06-23', '08:00:00', 'Cuci AC 14 unit', 'Jl. Cik Di Tiro No.30', 'RS Panti Rapih lantai 2', 'dikerjakan', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(4, 94, 17, 4, '2025-06-23', '13:00:00', 'Isi Freon R32', 'Jl. Cendana No.7, Gondokusuman', 'Rumah Pak Tri', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(5, 95, 27, 5, '2025-06-23', '14:00:00', 'Bongkar Pasang AC', 'Jl. Pleret No.8, Bantul', 'Rumah Pak Dedi', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(6, 100, 2, 6, '2025-06-23', '08:00:00', 'Cuci AC 8 unit', 'Jl. Dagen No.37, Gedongtengen', 'Hotel Merdeka lobby', 'dikerjakan', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(7, NULL, 1, 2, '2025-06-23', '15:00:00', 'Service AC 3 unit', 'Jl. Malioboro No.12', 'Hotel Grand kamar VIP', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(8, NULL, 5, 1, '2025-06-23', '14:30:00', 'Cuci AC 10 unit', 'Ring Road Utara No.10', 'Apartemen Greenview tower A', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(9, NULL, 8, 1, '2025-06-24', '07:00:00', 'Maintenance 10 unit', 'Jl. AM Sangaji No.72A', 'Hotel Tentrem wing barat', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(10, NULL, 11, 2, '2025-06-24', '09:00:00', 'Cuci AC 6 unit', 'Jl. Seturan Raya No.15', 'Kost Bu Dewi', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(11, NULL, 4, 3, '2025-06-24', '08:00:00', 'Service AC 5 unit', 'Jl. Solo KM 8, Maguwoharjo', 'PT Maju Bersama', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(12, NULL, 21, 4, '2025-06-24', '10:00:00', 'Service AC', 'Jl. Wonosari KM 7', 'Rumah Pak Ahmad', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(13, NULL, 10, 5, '2025-06-24', '09:00:00', 'Cuci AC 4 unit', 'Jl. Kaliurang KM 25, Pakem', 'Villa Pinus', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(14, NULL, 18, 6, '2025-06-24', '11:00:00', 'Instalasi AC Baru', 'Jl. Nogotirto No.12, Gamping', 'Rumah Bu Sari', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(15, NULL, 3, 1, '2025-06-25', '07:00:00', 'Service AC 12 unit', 'Jl. Cik Di Tiro No.30', 'RS Panti Rapih lantai 3', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(16, NULL, 1, 2, '2025-06-25', '08:00:00', 'Cuci AC 15 unit', 'Jl. Malioboro No.12', 'Hotel Grand lantai 5 sampai 7', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(17, NULL, 9, 3, '2025-06-25', '09:00:00', 'Cuci AC 5 unit', 'Jl. Kaliurang KM 7', 'Kost Pak Budi lantai 3', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(18, NULL, 22, 4, '2025-06-25', '11:00:00', 'Isi Freon', 'Jl. Imogiri Barat No.30', 'Rumah Bu Ayu', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(19, NULL, 12, 5, '2025-06-25', '09:00:00', 'Cuci AC 5 unit', 'Jl. Babarsari No.22', 'Kost Pak Hartono', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(20, NULL, 25, 6, '2025-06-25', '10:00:00', 'Bongkar Pasang', 'Jl. Bantul KM 3, Sewon', 'Rumah Pak Rizky', 'booking', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(22, 101, 5, NULL, '2026-04-30', '09:00:00', 'Bongkar Pasang', NULL, NULL, 'booking', '2026-04-30 06:56:33', '2026-04-30 06:56:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontrak_maintenances`
--

CREATE TABLE `kontrak_maintenances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `nama_pic` varchar(255) DEFAULT NULL,
  `jumlah_unit` int(11) DEFAULT 1,
  `jadwal_tipe` enum('mingguan','2_minggu','bulanan','3_bulan','6_bulan','tahunan') DEFAULT 'bulanan',
  `nilai_kontrak` decimal(12,2) DEFAULT 0.00,
  `tanggal_mulai` date NOT NULL,
  `tanggal_expired` date NOT NULL,
  `status` enum('aktif','segera_habis','expired','batal') DEFAULT 'aktif',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kontrak_maintenances`
--

INSERT INTO `kontrak_maintenances` (`id`, `customer_id`, `nama_pic`, `jumlah_unit`, `jadwal_tipe`, `nilai_kontrak`, `tanggal_mulai`, `tanggal_expired`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pak Rudi', 60, 'bulanan', 5500000.00, '2025-01-01', '2025-12-31', 'expired', 'Hotel Grand 60 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(2, 2, 'Bu Endang', 45, 'bulanan', 4200000.00, '2025-01-01', '2025-12-31', 'expired', 'Hotel Merdeka 45 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(3, 3, 'Pak Dirga', 80, 'bulanan', 7000000.00, '2025-01-01', '2025-12-31', 'expired', 'RS Panti Rapih 80 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(4, 4, 'Pak Andi', 25, 'bulanan', 2200000.00, '2025-01-01', '2025-10-31', 'expired', 'PT Maju Bersama 25 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(5, 5, 'Bu Lisa', 120, 'bulanan', 10000000.00, '2025-01-01', '2025-12-31', 'expired', 'Apartemen Greenview 120 unit', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(6, 8, 'Pak Wahyu', 90, 'bulanan', 8000000.00, '2025-02-01', '2025-12-31', 'expired', 'Hotel Tentrem 90 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(7, 9, 'Pak Budi', 20, 'bulanan', 1500000.00, '2025-01-01', '2025-07-31', 'expired', 'Kost Pak Budi 20 kamar', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(8, 10, 'Ibu Maya', 8, '2_minggu', 800000.00, '2025-01-01', '2025-09-15', 'expired', 'Villa Pinus 8 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(9, 11, 'Bu Dewi', 15, 'bulanan', 1300000.00, '2025-01-01', '2025-12-31', 'expired', 'Kost Bu Dewi 15 kamar', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(10, 12, 'Pak Hartono', 12, '3_bulan', 900000.00, '2025-01-01', '2025-07-10', 'expired', 'Kost Pak Hartono 12 kamar', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(11, 15, 'Pak Ruko', 8, 'bulanan', 750000.00, '2025-02-01', '2025-12-31', 'expired', 'Ruko 3 lantai 8 unit AC', '2026-04-30 13:53:47', '2026-04-30 06:55:34'),
(12, 16, 'Bu Siti', 18, 'bulanan', 1500000.00, '2025-01-01', '2026-01-01', 'expired', 'Kost Bu Siti 18 kamar', '2026-04-30 13:53:47', '2026-04-30 06:55:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanans`
--

CREATE TABLE `layanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estimasi_waktu` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanans`
--

INSERT INTO `layanans` (`id`, `nama_layanan`, `harga`, `estimasi_waktu`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 'Service AC', 150000.00, '1-2 jam', 'Cek dan perbaikan AC bermasalah, pembersihan filter', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(2, 'Cuci AC', 85000.00, '1 jam', 'Deep cleaning indoor dan outdoor unit AC', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(3, 'Bongkar Pasang', 350000.00, '2-3 jam', 'Pindah lokasi unit AC termasuk pipa dan kabel', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(4, 'Instalasi Baru', 500000.00, '3-4 jam', 'Pasang unit AC baru lengkap dengan pipa dan instalasi', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(5, 'Isi Freon R32', 200000.00, '30 menit', 'Pengisian freon R32 untuk AC inverter modern', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(6, 'Isi Freon R410A', 180000.00, '30 menit', 'Pengisian freon R410A untuk AC standar', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(7, 'Kontrak Maintenance', 0.00, '-', 'Villa / Kost / Office / Hotel - harga negotiable', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(8, 'Ganti Kapasitor', 120000.00, '30 menit', 'Penggantian kapasitor AC yang rusak', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(9, 'Ganti PCB', 450000.00, '1-2 jam', 'Penggantian PCB board indoor/outdoor', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(10, 'Cek & Diagnosa', 75000.00, '30 menit', 'Pengecekan dan diagnosa kerusakan AC', '2026-04-30 13:53:47', '2026-04-30 13:53:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `maintenance_reminders`
--

CREATE TABLE `maintenance_reminders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED DEFAULT NULL,
  `layanan_nama` varchar(255) NOT NULL,
  `tanggal_terakhir` date NOT NULL,
  `tanggal_reminder` date NOT NULL,
  `status` enum('pending','notified','done') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `maintenance_reminders`
--

INSERT INTO `maintenance_reminders` (`id`, `customer_id`, `transaksi_id`, `layanan_nama`, `tanggal_terakhir`, `tanggal_reminder`, `status`, `created_at`, `updated_at`) VALUES
(1, 21, 3, 'Service AC', '2025-01-05', '2025-04-05', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(2, 24, 14, 'Isi Freon R32', '2025-01-16', '2025-04-16', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(3, 22, 6, 'Isi Freon R32', '2025-01-08', '2025-04-08', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(4, 29, 29, 'Service AC', '2025-02-09', '2025-05-09', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(5, 31, 38, 'Service AC', '2025-03-05', '2025-06-05', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(6, 33, 45, 'Instalasi Baru', '2025-03-17', '2025-06-17', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(7, 25, 17, 'Service AC', '2025-03-19', '2025-06-19', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(8, 26, 20, 'Bongkar Pasang', '2025-03-22', '2025-06-22', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(9, 23, 10, 'Service AC', '2025-03-12', '2025-06-22', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(10, 27, 22, 'Service AC', '2025-03-02', '2025-06-25', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(11, 28, 26, 'Isi Freon R32', '2025-03-06', '2025-06-26', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(12, 9, 91, 'Cuci AC 5 unit', '2025-06-23', '2025-09-23', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(13, 1, 90, 'Service dan Cuci AC', '2025-06-23', '2025-09-23', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(14, 3, 93, 'Cuci AC 14 unit', '2025-06-23', '2025-09-23', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(15, 17, 75, 'Cuci Service dan Freon', '2025-06-05', '2025-09-05', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(16, 2, 84, 'Cuci AC 8 unit', '2025-06-17', '2025-09-17', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(17, 5, 87, 'Cuci dan Service', '2025-06-20', '2025-09-20', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(18, 8, 78, 'Service dan Cuci', '2025-06-10', '2025-09-10', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(19, 4, 80, 'Service AC', '2025-06-13', '2025-09-13', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(20, 11, 79, 'Cuci AC', '2025-06-12', '2025-09-12', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(21, 10, 85, 'Cuci AC 4 unit', '2025-06-18', '2025-09-18', 'pending', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(22, 18, 8, 'Bongkar Pasang', '2025-01-10', '2025-04-10', 'done', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(23, 19, 13, 'Instalasi Baru', '2025-01-15', '2025-04-15', 'done', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(24, 20, 18, 'Isi Freon R410A', '2025-01-20', '2025-04-20', 'notified', '2026-04-30 13:53:48', '2026-04-30 13:53:48'),
(25, 5, 101, 'Bongkar Pasang', '2026-04-30', '2026-07-30', 'pending', '2026-04-30 06:56:33', '2026-04-30 06:56:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produks`
--

CREATE TABLE `produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori` enum('ac_baru','ac_second','spare_part','freon') NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `pk` varchar(50) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `harga_beli` decimal(12,2) DEFAULT 0.00,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `kondisi` int(11) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produks`
--

INSERT INTO `produks` (`id`, `kategori`, `nama_produk`, `merk`, `pk`, `stok`, `harga_beli`, `harga`, `kondisi`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 'ac_baru', 'AC Split Standard 0.5 PK', 'Daikin', '0.5', 6, 2800000.00, 3500000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(2, 'ac_baru', 'AC Split Standard 1 PK', 'Daikin', '1', 8, 3600000.00, 4500000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(3, 'ac_baru', 'AC Split Standard 1.5 PK', 'Daikin', '1.5', 4, 4800000.00, 6000000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(4, 'ac_baru', 'AC Split Standard 2 PK', 'Daikin', '2', 2, 6400000.00, 8000000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(5, 'ac_baru', 'AC Split Inverter 1 PK', 'Daikin', '1', 5, 4200000.00, 5200000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(6, 'ac_baru', 'AC Split Inverter 1.5 PK', 'Daikin', '1.5', 3, 5600000.00, 7000000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(7, 'ac_baru', 'AC Split Standard 1 PK', 'Sharp', '1', 7, 3200000.00, 4000000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(8, 'ac_baru', 'AC Split Standard 1.5 PK', 'Sharp', '1.5', 4, 4400000.00, 5500000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(9, 'ac_baru', 'AC Split Inverter 1 PK', 'Panasonic', '1', 5, 4000000.00, 5000000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(10, 'ac_baru', 'AC Split Inverter 1.5 PK', 'Panasonic', '1.5', 2, 5200000.00, 6500000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 06:56:33'),
(11, 'ac_baru', 'AC Split Standard 1 PK', 'LG', '1', 6, 3400000.00, 4200000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(12, 'ac_baru', 'AC Split Dual Inverter 1 PK', 'LG', '1', 4, 4600000.00, 5800000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(13, 'ac_baru', 'AC Split Standard 1 PK', 'Samsung', '1', 5, 3300000.00, 4100000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(14, 'ac_baru', 'AC Split WindFree 1 PK', 'Samsung', '1', 2, 5000000.00, 6200000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(15, 'ac_second', 'AC Second 0.5 PK', 'Panasonic', '0.5', 3, 800000.00, 1200000.00, 85, 'Kondisi baik sudah dicuci', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(16, 'ac_second', 'AC Second 1 PK', 'Daikin', '1', 4, 1200000.00, 1800000.00, 90, 'Mulus baru service', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(17, 'ac_second', 'AC Second 1 PK', 'Sharp', '1', 3, 900000.00, 1400000.00, 80, 'Normal perlu dicuci', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(18, 'ac_second', 'AC Second 1.5 PK', 'LG', '1.5', 2, 1500000.00, 2200000.00, 85, 'Bagus sudah test', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(19, 'ac_second', 'AC Second 1.5 PK', 'Panasonic', '1.5', 2, 1600000.00, 2400000.00, 90, 'Sangat baik', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(20, 'ac_second', 'AC Second 2 PK', 'Daikin', '2', 1, 2000000.00, 3000000.00, 80, 'Bekas hotel terawat', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(21, 'ac_second', 'AC Second 1 PK', 'Samsung', '1', 3, 1000000.00, 1500000.00, 75, 'Perlu service ringan', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(22, 'ac_second', 'AC Second 1 PK', 'Mitsubishi', '1', 2, 1400000.00, 2000000.00, 88, 'Unit bagus', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(23, 'spare_part', 'Kapasitor 25uF', 'Universal', NULL, 25, 15000.00, 45000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(24, 'spare_part', 'Kapasitor 35uF', 'Universal', NULL, 20, 20000.00, 55000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(25, 'spare_part', 'Kapasitor 50uF', 'Universal', NULL, 15, 25000.00, 70000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(26, 'spare_part', 'Remote AC Universal', 'Multi', NULL, 20, 25000.00, 65000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(27, 'spare_part', 'Thermistor Sensor', 'Universal', NULL, 12, 30000.00, 85000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(28, 'spare_part', 'PCB Indoor Daikin', 'Daikin', NULL, 4, 280000.00, 450000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(29, 'spare_part', 'PCB Indoor Sharp', 'Sharp', NULL, 3, 250000.00, 400000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(30, 'spare_part', 'PCB Indoor Panasonic', 'Panasonic', NULL, 3, 260000.00, 420000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(31, 'spare_part', 'Motor Fan Indoor', 'Universal', NULL, 8, 80000.00, 220000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(32, 'spare_part', 'Motor Fan Outdoor', 'Universal', NULL, 6, 120000.00, 320000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(33, 'spare_part', 'Pipa AC per meter', '-', NULL, 80, 40000.00, 90000.00, NULL, 'per meter', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(34, 'spare_part', 'Filter AC Busa', 'Universal', NULL, 30, 8000.00, 25000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(35, 'spare_part', 'Bracket Indoor', 'Universal', NULL, 15, 35000.00, 95000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(36, 'spare_part', 'Bracket Outdoor', 'Universal', NULL, 10, 55000.00, 150000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(37, 'freon', 'Freon R32 per kg', '-', NULL, 20, 55000.00, 130000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(38, 'freon', 'Freon R410A per kg', '-', NULL, 18, 65000.00, 150000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(39, 'freon', 'Freon R22 per kg', '-', NULL, 10, 45000.00, 110000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(40, 'freon', 'Freon R134A per kg', '-', NULL, 8, 60000.00, 140000.00, NULL, NULL, '2026-04-30 13:53:47', '2026-04-30 13:53:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('f9vvo1ZAbyCy0jw7gV8CssC3bRAp6fy2VlVGbuWJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiem55dXg5V3BSVGNuRDROa0dpcUVSeHlOVlVMUlRkcTUzaGduNUhHeSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1777566750),
('GOoZv1vZugOZe7ya1b3VHpAVxf0FWGd4Foeg4Uaa', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTGNJbDlnSE9ENXRrUWRMVUFFM3dTQUNpMXJ3UTNlTnRTVzh0bHdnViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1777601196),
('rDsjvUhIzfhQDByloJtvTte6xfkbxeURJPCtdhCO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWGM3bFc0MHR6czY1ZExlTVB0TTVvWG4wVmNLT1U2aEhHYmxBQ25QTyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9fQ==', 1777565790),
('wQ642u4M8H3hfrgVHfkKRoO4AKxwwrtIHYf9fgI4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.118.0 Chrome/142.0.7444.265 Electron/39.8.8 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjYwYll6VlZyMG1YcWljdWlRWEkydjNZTGM3cWh1NnU0RzR1NGVvRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1777566646);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key_name` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `key_name`, `value`, `created_at`, `updated_at`) VALUES
(1, 'target_omzet_bulanan', '80000000', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(2, 'nama_perusahaan', 'Trisaka Aircond', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(3, 'alamat', 'Yogyakarta, DIY', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(4, 'no_wa', '6282124223959', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(5, 'website', 'trisakaaircond.id', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(6, 'printer_thermal', 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(7, 'backup_otomatis', 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(8, 'notifikasi_wa', 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `teknisis`
--

CREATE TABLE `teknisis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `no_hp` varchar(50) NOT NULL,
  `jabatan` varchar(100) NOT NULL DEFAULT 'Teknisi Junior',
  `rating` decimal(3,1) DEFAULT 5.0,
  `gaji` decimal(12,2) DEFAULT 0.00,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `teknisis`
--

INSERT INTO `teknisis` (`id`, `nama`, `no_hp`, `jabatan`, `rating`, `gaji`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bagus Setiawan', '085678901234', 'Kepala Teknisi', 4.9, 5500000.00, 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(2, 'Agus Prasetyo', '081234567890', 'Teknisi Senior', 4.8, 4500000.00, 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(3, 'Rizal Firmansyah', '087654321098', 'Teknisi Senior', 4.7, 4200000.00, 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(4, 'Budi Wicaksono', '089876543210', 'Teknisi', 4.7, 3500000.00, 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(5, 'Yoga Dwi Saputra', '082345678901', 'Teknisi', 4.8, 3200000.00, 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47'),
(6, 'Andi Nugroho', '083456789012', 'Teknisi Junior', 4.6, 2800000.00, 'aktif', '2026-04-30 13:53:47', '2026-04-30 13:53:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksis`
--

CREATE TABLE `transaksis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_nota` varchar(50) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ongkir` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `manual_total` decimal(12,2) DEFAULT NULL,
  `metode_bayar` enum('cash','transfer','qris','hutang') NOT NULL DEFAULT 'cash',
  `status` enum('selesai','belum_bayar','pending','dalam_pengerjaan') NOT NULL DEFAULT 'pending',
  `tanggal_pengerjaan` date DEFAULT NULL,
  `jam_pengerjaan` time DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksis`
--

INSERT INTO `transaksis` (`id`, `no_nota`, `customer_id`, `subtotal`, `diskon`, `ongkir`, `total`, `manual_total`, `metode_bayar`, `status`, `tanggal_pengerjaan`, `jam_pengerjaan`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 'TRX-2025-0001', 9, 425000.00, 0.00, 0.00, 425000.00, NULL, 'transfer', 'selesai', '2025-01-03', '09:00:00', 'Cuci AC 5 unit kost lantai 1', '2025-01-03 01:30:00', '2025-01-03 01:30:00'),
(2, 'TRX-2025-0002', 1, 525000.00, 0.00, 0.00, 525000.00, NULL, 'transfer', 'selesai', '2025-01-04', '08:00:00', 'Service AC 3 unit lobby hotel', '2025-01-04 00:30:00', '2025-01-04 00:30:00'),
(3, 'TRX-2025-0003', 21, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-01-05', '10:00:00', 'Service AC ruang keluarga', '2025-01-05 02:30:00', '2025-01-05 02:30:00'),
(4, 'TRX-2025-0004', 17, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-01-06', '09:00:00', 'Instalasi AC baru kamar tidur utama', '2025-01-06 01:30:00', '2025-01-06 01:30:00'),
(5, 'TRX-2025-0005', 2, 680000.00, 0.00, 0.00, 680000.00, NULL, 'transfer', 'selesai', '2025-01-07', '08:00:00', 'Cuci AC 8 unit hotel', '2025-01-07 00:30:00', '2025-01-07 00:30:00'),
(6, 'TRX-2025-0006', 22, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-01-08', '11:00:00', 'Isi freon R32 AC kamar depan', '2025-01-08 03:30:00', '2025-01-08 03:30:00'),
(7, 'TRX-2025-0007', 10, 340000.00, 0.00, 0.00, 340000.00, NULL, 'transfer', 'selesai', '2025-01-09', '09:00:00', 'Cuci AC 4 unit villa', '2025-01-09 01:30:00', '2025-01-09 01:30:00'),
(8, 'TRX-2025-0008', 18, 350000.00, 0.00, 0.00, 350000.00, NULL, 'qris', 'selesai', '2025-01-10', '10:00:00', 'Bongkar pasang AC dari kamar 1 ke 2', '2025-01-10 02:30:00', '2025-01-10 02:30:00'),
(9, 'TRX-2025-0009', 3, 1200000.00, 0.00, 0.00, 1200000.00, NULL, 'transfer', 'selesai', '2025-01-11', '07:00:00', 'Service AC 8 unit ruang pasien RS', '2025-01-10 23:30:00', '2025-01-10 23:30:00'),
(10, 'TRX-2025-0010', 23, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-01-12', '13:00:00', 'Service AC rumah', '2025-01-12 05:30:00', '2025-01-12 05:30:00'),
(11, 'TRX-2025-0011', 11, 510000.00, 0.00, 0.00, 510000.00, NULL, 'transfer', 'selesai', '2025-01-13', '09:00:00', 'Cuci AC 6 unit kost', '2025-01-13 01:30:00', '2025-01-13 01:30:00'),
(12, 'TRX-2025-0012', 4, 750000.00, 50000.00, 0.00, 700000.00, NULL, 'transfer', 'selesai', '2025-01-14', '08:00:00', 'Service AC 5 unit kantor', '2025-01-14 00:30:00', '2025-01-14 00:30:00'),
(13, 'TRX-2025-0013', 19, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-01-15', '10:00:00', 'Instalasi AC baru ruang tamu', '2025-01-15 02:30:00', '2025-01-15 02:30:00'),
(14, 'TRX-2025-0014', 24, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-01-16', '14:00:00', 'Isi freon AC kamar anak', '2025-01-16 06:30:00', '2025-01-16 06:30:00'),
(15, 'TRX-2025-0015', 1, 850000.00, 0.00, 0.00, 850000.00, NULL, 'transfer', 'selesai', '2025-01-17', '08:00:00', 'Cuci AC 10 unit hotel lantai 3 dan 4', '2025-01-17 00:30:00', '2025-01-17 00:30:00'),
(16, 'TRX-2025-0016', 5, 3200000.00, 200000.00, 0.00, 3000000.00, NULL, 'transfer', 'selesai', '2025-01-18', '07:00:00', 'Service AC 20 unit apartemen', '2025-01-17 23:30:00', '2025-01-17 23:30:00'),
(17, 'TRX-2025-0017', 25, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-01-19', '11:00:00', 'Service AC ruang tamu', '2025-01-19 03:30:00', '2025-01-19 03:30:00'),
(18, 'TRX-2025-0018', 20, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-01-20', '13:00:00', 'Isi freon R410A', '2025-01-20 05:30:00', '2025-01-20 05:30:00'),
(19, 'TRX-2025-0019', 12, 420000.00, 0.00, 0.00, 420000.00, NULL, 'transfer', 'selesai', '2025-01-21', '09:00:00', 'Cuci AC 5 unit kost', '2025-01-21 01:30:00', '2025-01-21 01:30:00'),
(20, 'TRX-2025-0020', 26, 350000.00, 0.00, 0.00, 350000.00, NULL, 'qris', 'selesai', '2025-01-22', '10:00:00', 'Bongkar pasang AC ke ruangan baru', '2025-01-22 02:30:00', '2025-01-22 02:30:00'),
(21, 'TRX-2025-0021', 2, 680000.00, 0.00, 0.00, 680000.00, NULL, 'transfer', 'selesai', '2025-02-01', '08:00:00', 'Cuci AC 8 unit hotel', '2025-02-01 00:30:00', '2025-02-01 00:30:00'),
(22, 'TRX-2025-0022', 27, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-02-02', '10:00:00', 'Service AC kamar tidur', '2025-02-02 02:30:00', '2025-02-02 02:30:00'),
(23, 'TRX-2025-0023', 9, 595000.00, 50000.00, 0.00, 545000.00, NULL, 'transfer', 'selesai', '2025-02-03', '09:00:00', 'Cuci AC 7 unit kost', '2025-02-03 01:30:00', '2025-02-03 01:30:00'),
(24, 'TRX-2025-0024', 17, 700000.00, 0.00, 0.00, 700000.00, NULL, 'qris', 'selesai', '2025-02-04', '09:00:00', 'Service AC dan isi freon semua unit', '2025-02-04 01:30:00', '2025-02-04 01:30:00'),
(25, 'TRX-2025-0025', 3, 1700000.00, 0.00, 0.00, 1700000.00, NULL, 'transfer', 'selesai', '2025-02-05', '07:00:00', 'Cuci AC 20 unit RS', '2025-02-04 23:30:00', '2025-02-04 23:30:00'),
(26, 'TRX-2025-0026', 28, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-02-06', '11:00:00', 'Isi freon AC ruang tamu', '2025-02-06 03:30:00', '2025-02-06 03:30:00'),
(27, 'TRX-2025-0027', 8, 3600000.00, 200000.00, 0.00, 3400000.00, NULL, 'transfer', 'selesai', '2025-02-07', '07:00:00', 'Service AC 24 unit Hotel Tentrem', '2025-02-06 23:30:00', '2025-02-06 23:30:00'),
(28, 'TRX-2025-0028', 18, 650000.00, 0.00, 0.00, 650000.00, NULL, 'qris', 'selesai', '2025-02-08', '10:00:00', 'Service dan isi freon', '2025-02-08 02:30:00', '2025-02-08 02:30:00'),
(29, 'TRX-2025-0029', 29, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-02-09', '13:00:00', 'Service AC kamar tidur utama', '2025-02-09 05:30:00', '2025-02-09 05:30:00'),
(30, 'TRX-2025-0030', 11, 510000.00, 0.00, 0.00, 510000.00, NULL, 'transfer', 'selesai', '2025-02-10', '09:00:00', 'Cuci AC 6 unit kost', '2025-02-10 01:30:00', '2025-02-10 01:30:00'),
(31, 'TRX-2025-0031', 4, 600000.00, 50000.00, 0.00, 550000.00, NULL, 'transfer', 'selesai', '2025-02-12', '08:00:00', 'Service AC 4 unit kantor', '2025-02-12 00:30:00', '2025-02-12 00:30:00'),
(32, 'TRX-2025-0032', 30, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-02-13', '10:00:00', 'Instalasi AC baru kamar anak', '2025-02-13 02:30:00', '2025-02-13 02:30:00'),
(33, 'TRX-2025-0033', 1, 1050000.00, 0.00, 0.00, 1050000.00, NULL, 'transfer', 'selesai', '2025-02-14', '08:00:00', 'Cuci AC 12 unit hotel lantai 5 dan 6', '2025-02-14 00:30:00', '2025-02-14 00:30:00'),
(34, 'TRX-2025-0034', 19, 350000.00, 0.00, 0.00, 350000.00, NULL, 'cash', 'selesai', '2025-02-15', '11:00:00', 'Bongkar pasang AC', '2025-02-15 03:30:00', '2025-02-15 03:30:00'),
(35, 'TRX-2025-0035', 5, 2550000.00, 100000.00, 0.00, 2450000.00, NULL, 'transfer', 'selesai', '2025-02-17', '07:00:00', 'Cuci AC 30 unit apartemen', '2025-02-16 23:30:00', '2025-02-16 23:30:00'),
(36, 'TRX-2025-0036', 9, 425000.00, 0.00, 0.00, 425000.00, NULL, 'transfer', 'selesai', '2025-03-01', '09:00:00', 'Cuci AC 5 unit kost', '2025-03-01 01:30:00', '2025-03-01 01:30:00'),
(37, 'TRX-2025-0037', 2, 850000.00, 0.00, 0.00, 850000.00, NULL, 'transfer', 'selesai', '2025-03-03', '08:00:00', 'Service AC 10 unit hotel', '2025-03-03 00:30:00', '2025-03-03 00:30:00'),
(38, 'TRX-2025-0038', 31, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-03-05', '10:00:00', 'Service AC rumah', '2025-03-05 02:30:00', '2025-03-05 02:30:00'),
(39, 'TRX-2025-0039', 3, 2400000.00, 0.00, 0.00, 2400000.00, NULL, 'transfer', 'selesai', '2025-03-07', '07:00:00', 'Service AC 16 unit RS', '2025-03-06 23:30:00', '2025-03-06 23:30:00'),
(40, 'TRX-2025-0040', 17, 715000.00, 0.00, 0.00, 715000.00, NULL, 'qris', 'selesai', '2025-03-08', '09:00:00', 'Cuci dan service semua unit', '2025-03-08 01:30:00', '2025-03-08 01:30:00'),
(41, 'TRX-2025-0041', 32, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-03-10', '11:00:00', 'Isi freon kamar 1', '2025-03-10 03:30:00', '2025-03-10 03:30:00'),
(42, 'TRX-2025-0042', 8, 3825000.00, 0.00, 0.00, 3825000.00, NULL, 'transfer', 'selesai', '2025-03-12', '07:00:00', 'Cuci AC 45 unit Hotel Tentrem', '2025-03-11 23:30:00', '2025-03-11 23:30:00'),
(43, 'TRX-2025-0043', 10, 340000.00, 0.00, 0.00, 340000.00, NULL, 'transfer', 'selesai', '2025-03-14', '09:00:00', 'Cuci AC 4 unit villa', '2025-03-14 01:30:00', '2025-03-14 01:30:00'),
(44, 'TRX-2025-0044', 4, 750000.00, 50000.00, 0.00, 700000.00, NULL, 'transfer', 'selesai', '2025-03-15', '08:00:00', 'Service AC 5 unit kantor', '2025-03-15 00:30:00', '2025-03-15 00:30:00'),
(45, 'TRX-2025-0045', 33, 500000.00, 0.00, 0.00, 500000.00, NULL, 'cash', 'selesai', '2025-03-17', '10:00:00', 'Instalasi AC baru', '2025-03-17 02:30:00', '2025-03-17 02:30:00'),
(46, 'TRX-2025-0046', 11, 510000.00, 0.00, 0.00, 510000.00, NULL, 'transfer', 'selesai', '2025-03-18', '09:00:00', 'Cuci AC 6 unit kost', '2025-03-18 01:30:00', '2025-03-18 01:30:00'),
(47, 'TRX-2025-0047', 5, 3400000.00, 200000.00, 0.00, 3200000.00, NULL, 'transfer', 'selesai', '2025-03-20', '07:00:00', 'Service AC 40 unit apartemen', '2025-03-19 23:30:00', '2025-03-19 23:30:00'),
(48, 'TRX-2025-0048', 34, 350000.00, 0.00, 0.00, 350000.00, NULL, 'qris', 'selesai', '2025-03-22', '11:00:00', 'Bongkar pasang AC', '2025-03-22 03:30:00', '2025-03-22 03:30:00'),
(49, 'TRX-2025-0049', 18, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-03-24', '10:00:00', 'Instalasi baru dan service', '2025-03-24 02:30:00', '2025-03-24 02:30:00'),
(50, 'TRX-2025-0050', 35, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-03-26', '13:00:00', 'Service AC 1 unit', '2025-03-26 05:30:00', '2025-03-26 05:30:00'),
(51, 'TRX-2025-0051', 1, 850000.00, 0.00, 0.00, 850000.00, NULL, 'transfer', 'selesai', '2025-04-01', '08:00:00', 'Cuci AC 10 unit hotel', '2025-04-01 00:30:00', '2025-04-01 00:30:00'),
(52, 'TRX-2025-0052', 9, 510000.00, 0.00, 0.00, 510000.00, NULL, 'transfer', 'selesai', '2025-04-02', '09:00:00', 'Cuci AC 6 unit kost', '2025-04-02 01:30:00', '2025-04-02 01:30:00'),
(53, 'TRX-2025-0053', 36, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-04-03', '11:00:00', 'Isi freon AC ruang tamu', '2025-04-03 03:30:00', '2025-04-03 03:30:00'),
(54, 'TRX-2025-0054', 3, 1700000.00, 0.00, 0.00, 1700000.00, NULL, 'transfer', 'selesai', '2025-04-05', '07:00:00', 'Cuci AC 20 unit RS', '2025-04-04 23:30:00', '2025-04-04 23:30:00'),
(55, 'TRX-2025-0055', 17, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-04-07', '09:00:00', 'Instalasi AC baru study room', '2025-04-07 01:30:00', '2025-04-07 01:30:00'),
(56, 'TRX-2025-0056', 19, 650000.00, 0.00, 0.00, 650000.00, NULL, 'qris', 'selesai', '2025-04-08', '10:00:00', 'Service dan isi freon 3 unit', '2025-04-08 02:30:00', '2025-04-08 02:30:00'),
(57, 'TRX-2025-0057', 8, 4250000.00, 250000.00, 0.00, 4000000.00, NULL, 'transfer', 'selesai', '2025-04-10', '07:00:00', 'Service AC 50 unit Hotel Tentrem', '2025-04-09 23:30:00', '2025-04-09 23:30:00'),
(58, 'TRX-2025-0058', 37, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-04-12', '13:00:00', 'Service AC 1 unit', '2025-04-12 05:30:00', '2025-04-12 05:30:00'),
(59, 'TRX-2025-0059', 4, 1250000.00, 50000.00, 0.00, 1200000.00, NULL, 'transfer', 'selesai', '2025-04-14', '08:00:00', 'Cuci dan service AC 10 unit kantor', '2025-04-14 00:30:00', '2025-04-14 00:30:00'),
(60, 'TRX-2025-0060', 11, 510000.00, 0.00, 0.00, 510000.00, NULL, 'transfer', 'selesai', '2025-04-15', '09:00:00', 'Cuci AC 6 unit kost', '2025-04-15 01:30:00', '2025-04-15 01:30:00'),
(61, 'TRX-2025-0061', 2, 1360000.00, 0.00, 0.00, 1360000.00, NULL, 'transfer', 'selesai', '2025-05-02', '08:00:00', 'Cuci AC 16 unit hotel', '2025-05-02 00:30:00', '2025-05-02 00:30:00'),
(62, 'TRX-2025-0062', 38, 350000.00, 0.00, 0.00, 350000.00, NULL, 'qris', 'selesai', '2025-05-03', '10:00:00', 'Bongkar pasang AC', '2025-05-03 02:30:00', '2025-05-03 02:30:00'),
(63, 'TRX-2025-0063', 9, 595000.00, 50000.00, 0.00, 545000.00, NULL, 'transfer', 'selesai', '2025-05-05', '09:00:00', 'Cuci AC 7 unit kost', '2025-05-05 01:30:00', '2025-05-05 01:30:00'),
(64, 'TRX-2025-0064', 5, 5100000.00, 300000.00, 0.00, 4800000.00, NULL, 'transfer', 'selesai', '2025-05-07', '07:00:00', 'Service AC 60 unit apartemen', '2025-05-06 23:30:00', '2025-05-06 23:30:00'),
(65, 'TRX-2025-0065', 39, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-05-08', '11:00:00', 'Isi freon R32', '2025-05-08 03:30:00', '2025-05-08 03:30:00'),
(66, 'TRX-2025-0066', 3, 2400000.00, 0.00, 0.00, 2400000.00, NULL, 'transfer', 'selesai', '2025-05-10', '07:00:00', 'Service AC 16 unit RS', '2025-05-09 23:30:00', '2025-05-09 23:30:00'),
(67, 'TRX-2025-0067', 17, 350000.00, 0.00, 0.00, 350000.00, NULL, 'qris', 'selesai', '2025-05-12', '09:00:00', 'Bongkar pasang AC', '2025-05-12 01:30:00', '2025-05-12 01:30:00'),
(68, 'TRX-2025-0068', 20, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-05-13', '10:00:00', 'Instalasi AC baru kamar tidur', '2025-05-13 02:30:00', '2025-05-13 02:30:00'),
(69, 'TRX-2025-0069', 8, 4250000.00, 0.00, 0.00, 4250000.00, NULL, 'transfer', 'selesai', '2025-05-15', '07:00:00', 'Cuci AC 50 unit Hotel Tentrem', '2025-05-14 23:30:00', '2025-05-14 23:30:00'),
(70, 'TRX-2025-0070', 40, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-05-17', '13:00:00', 'Service AC 1 unit', '2025-05-17 05:30:00', '2025-05-17 05:30:00'),
(71, 'TRX-2025-0071', 1, 1700000.00, 0.00, 0.00, 1700000.00, NULL, 'transfer', 'selesai', '2025-06-01', '08:00:00', 'Cuci dan service AC 20 unit hotel', '2025-06-01 00:30:00', '2025-06-01 00:30:00'),
(72, 'TRX-2025-0072', 9, 595000.00, 50000.00, 0.00, 545000.00, NULL, 'transfer', 'selesai', '2025-06-02', '09:00:00', 'Cuci AC 7 unit kost', '2025-06-02 01:30:00', '2025-06-02 01:30:00'),
(73, 'TRX-2025-0073', 21, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-06-03', '10:00:00', 'Isi freon dan service', '2025-06-03 02:30:00', '2025-06-03 02:30:00'),
(74, 'TRX-2025-0074', 5, 3400000.00, 200000.00, 0.00, 3200000.00, NULL, 'transfer', 'selesai', '2025-06-04', '07:00:00', 'Service AC 40 unit apartemen', '2025-06-03 23:30:00', '2025-06-03 23:30:00'),
(75, 'TRX-2025-0075', 17, 840000.00, 0.00, 0.00, 840000.00, NULL, 'qris', 'selesai', '2025-06-05', '09:00:00', 'Cuci service dan isi freon semua unit', '2025-06-05 01:30:00', '2025-06-05 01:30:00'),
(76, 'TRX-2025-0076', 3, 1700000.00, 0.00, 0.00, 1700000.00, NULL, 'transfer', 'selesai', '2025-06-07', '07:00:00', 'Cuci AC 20 unit RS', '2025-06-06 23:30:00', '2025-06-06 23:30:00'),
(77, 'TRX-2025-0077', 22, 350000.00, 0.00, 0.00, 350000.00, NULL, 'cash', 'selesai', '2025-06-08', '11:00:00', 'Bongkar pasang AC', '2025-06-08 03:30:00', '2025-06-08 03:30:00'),
(78, 'TRX-2025-0078', 8, 4250000.00, 250000.00, 0.00, 4000000.00, NULL, 'transfer', 'selesai', '2025-06-10', '07:00:00', 'Service dan cuci 50 unit Hotel Tentrem', '2025-06-09 23:30:00', '2025-06-09 23:30:00'),
(79, 'TRX-2025-0079', 11, 765000.00, 0.00, 0.00, 765000.00, NULL, 'transfer', 'selesai', '2025-06-12', '09:00:00', 'Cuci AC 9 unit kost', '2025-06-12 01:30:00', '2025-06-12 01:30:00'),
(80, 'TRX-2025-0080', 4, 1500000.00, 50000.00, 0.00, 1450000.00, NULL, 'transfer', 'selesai', '2025-06-13', '08:00:00', 'Service AC 10 unit kantor', '2025-06-13 00:30:00', '2025-06-13 00:30:00'),
(81, 'TRX-2025-0081', 18, 650000.00, 0.00, 0.00, 650000.00, NULL, 'qris', 'selesai', '2025-06-14', '10:00:00', 'Service dan isi freon', '2025-06-14 02:30:00', '2025-06-14 02:30:00'),
(82, 'TRX-2025-0082', 19, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-06-15', '10:00:00', 'Instalasi AC baru garasi', '2025-06-15 02:30:00', '2025-06-15 02:30:00'),
(83, 'TRX-2025-0083', 23, 200000.00, 0.00, 0.00, 200000.00, NULL, 'cash', 'selesai', '2025-06-16', '13:00:00', 'Isi freon R32', '2025-06-16 05:30:00', '2025-06-16 05:30:00'),
(84, 'TRX-2025-0084', 2, 680000.00, 0.00, 0.00, 680000.00, NULL, 'transfer', 'selesai', '2025-06-17', '08:00:00', 'Cuci AC 8 unit hotel', '2025-06-17 00:30:00', '2025-06-17 00:30:00'),
(85, 'TRX-2025-0085', 10, 340000.00, 0.00, 0.00, 340000.00, NULL, 'transfer', 'selesai', '2025-06-18', '09:00:00', 'Cuci AC 4 unit villa', '2025-06-18 01:30:00', '2025-06-18 01:30:00'),
(86, 'TRX-2025-0086', 24, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'selesai', '2025-06-19', '14:00:00', 'Service AC kamar utama', '2025-06-19 06:30:00', '2025-06-19 06:30:00'),
(87, 'TRX-2025-0087', 5, 5100000.00, 300000.00, 0.00, 4800000.00, NULL, 'transfer', 'selesai', '2025-06-20', '07:00:00', 'Cuci dan service 60 unit apartemen', '2025-06-19 23:30:00', '2025-06-19 23:30:00'),
(88, 'TRX-2025-0088', 25, 500000.00, 0.00, 0.00, 500000.00, NULL, 'qris', 'selesai', '2025-06-21', '10:00:00', 'Instalasi AC baru', '2025-06-21 02:30:00', '2025-06-21 02:30:00'),
(89, 'TRX-2025-0089', 12, 420000.00, 0.00, 0.00, 420000.00, NULL, 'transfer', 'selesai', '2025-06-22', '09:00:00', 'Cuci AC 5 unit kost', '2025-06-22 01:30:00', '2025-06-22 01:30:00'),
(90, 'TRX-2025-0090', 1, 2550000.00, 0.00, 0.00, 2550000.00, NULL, 'transfer', 'selesai', '2025-06-23', '08:00:00', 'Service AC 17 unit hotel dan cuci', '2025-06-23 00:30:00', '2025-06-23 00:30:00'),
(91, 'TRX-2025-0091', 9, 425000.00, 0.00, 0.00, 425000.00, NULL, 'transfer', 'dalam_pengerjaan', '2025-06-23', '09:00:00', 'Cuci AC 5 unit kost lantai 2', '2025-06-23 01:00:00', '2025-06-23 01:00:00'),
(92, 'TRX-2025-0092', 26, 150000.00, 0.00, 0.00, 150000.00, NULL, 'cash', 'dalam_pengerjaan', '2025-06-23', '10:00:00', 'Service AC kamar tidur', '2025-06-23 02:00:00', '2025-06-23 02:00:00'),
(93, 'TRX-2025-0093', 3, 1340000.00, 0.00, 0.00, 1340000.00, NULL, 'transfer', 'dalam_pengerjaan', '2025-06-23', '08:00:00', 'Cuci AC 14 unit RS lantai 2', '2025-06-23 00:00:00', '2025-06-23 00:00:00'),
(94, 'TRX-2025-0094', 17, 200000.00, 0.00, 0.00, 200000.00, NULL, 'qris', 'pending', '2025-06-23', '13:00:00', 'Isi freon R32 AC ruang kerja', '2025-06-23 01:30:00', '2025-06-23 01:30:00'),
(95, 'TRX-2025-0095', 27, 350000.00, 0.00, 0.00, 350000.00, NULL, 'cash', 'pending', '2025-06-23', '14:00:00', 'Bongkar pasang AC kamar anak', '2025-06-23 01:30:00', '2025-06-23 01:30:00'),
(96, 'TRX-2025-0096', 4, 1500000.00, 0.00, 0.00, 1500000.00, NULL, 'transfer', 'belum_bayar', '2025-06-20', '08:00:00', 'Service dan cuci AC 10 unit kantor', '2025-06-20 00:00:00', '2025-06-20 00:00:00'),
(97, 'TRX-2025-0097', 8, 4250000.00, 0.00, 0.00, 4250000.00, NULL, 'transfer', 'belum_bayar', '2025-06-21', '07:00:00', 'Maintenance bulanan Hotel Tentrem', '2025-06-20 23:30:00', '2025-06-20 23:30:00'),
(98, 'TRX-2025-0098', 5, 2550000.00, 0.00, 0.00, 2550000.00, NULL, 'transfer', 'belum_bayar', '2025-06-22', '07:00:00', 'Service AC 30 unit apartemen', '2025-06-21 23:30:00', '2025-06-21 23:30:00'),
(99, 'TRX-2025-0099', 11, 510000.00, 0.00, 0.00, 510000.00, NULL, 'transfer', 'belum_bayar', '2025-06-22', '09:00:00', 'Cuci AC 6 unit kost', '2025-06-22 01:30:00', '2025-06-22 01:30:00'),
(100, 'TRX-2025-0100', 2, 680000.00, 0.00, 0.00, 680000.00, NULL, 'transfer', 'belum_bayar', '2025-06-23', '08:00:00', 'Cuci AC 8 unit hotel', '2025-06-23 00:00:00', '2025-06-23 00:00:00'),
(101, 'TRX-2026-0101', 5, 6850000.00, 0.00, 0.00, 6850000.00, NULL, 'cash', 'pending', '2026-04-30', '09:00:00', NULL, '2026-04-30 06:56:33', '2026-04-30 06:56:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_items`
--

CREATE TABLE `transaksi_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `layanan_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `harga` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_items`
--

INSERT INTO `transaksi_items` (`id`, `transaksi_id`, `layanan_id`, `qty`, `harga`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 5, 85000.00, 425000.00, '2025-01-02 17:00:00', '2025-01-02 17:00:00'),
(2, 2, 1, 3, 150000.00, 450000.00, '2025-01-03 17:00:00', '2025-01-03 17:00:00'),
(3, 2, 10, 1, 75000.00, 75000.00, '2025-01-03 17:00:00', '2025-01-03 17:00:00'),
(4, 3, 1, 1, 150000.00, 150000.00, '2025-01-04 17:00:00', '2025-01-04 17:00:00'),
(5, 4, 4, 1, 500000.00, 500000.00, '2025-01-05 17:00:00', '2025-01-05 17:00:00'),
(6, 5, 2, 8, 85000.00, 680000.00, '2025-01-06 17:00:00', '2025-01-06 17:00:00'),
(7, 6, 5, 1, 200000.00, 200000.00, '2025-01-07 17:00:00', '2025-01-07 17:00:00'),
(8, 7, 2, 4, 85000.00, 340000.00, '2025-01-08 17:00:00', '2025-01-08 17:00:00'),
(9, 8, 3, 1, 350000.00, 350000.00, '2025-01-09 17:00:00', '2025-01-09 17:00:00'),
(10, 9, 1, 8, 150000.00, 1200000.00, '2025-01-10 17:00:00', '2025-01-10 17:00:00'),
(11, 10, 1, 1, 150000.00, 150000.00, '2025-01-11 17:00:00', '2025-01-11 17:00:00'),
(12, 11, 2, 6, 85000.00, 510000.00, '2025-01-12 17:00:00', '2025-01-12 17:00:00'),
(13, 12, 1, 5, 150000.00, 750000.00, '2025-01-13 17:00:00', '2025-01-13 17:00:00'),
(14, 13, 4, 1, 500000.00, 500000.00, '2025-01-14 17:00:00', '2025-01-14 17:00:00'),
(15, 14, 5, 1, 200000.00, 200000.00, '2025-01-15 17:00:00', '2025-01-15 17:00:00'),
(16, 15, 2, 10, 85000.00, 850000.00, '2025-01-16 17:00:00', '2025-01-16 17:00:00'),
(17, 16, 1, 20, 150000.00, 3000000.00, '2025-01-17 17:00:00', '2025-01-17 17:00:00'),
(18, 16, 10, 1, 75000.00, 75000.00, '2025-01-17 17:00:00', '2025-01-17 17:00:00'),
(19, 17, 1, 1, 150000.00, 150000.00, '2025-01-18 17:00:00', '2025-01-18 17:00:00'),
(20, 18, 6, 1, 180000.00, 180000.00, '2025-01-19 17:00:00', '2025-01-19 17:00:00'),
(21, 18, 10, 1, 75000.00, 75000.00, '2025-01-19 17:00:00', '2025-01-19 17:00:00'),
(22, 19, 2, 5, 85000.00, 425000.00, '2025-01-20 17:00:00', '2025-01-20 17:00:00'),
(23, 19, 10, 1, 75000.00, 75000.00, '2025-01-20 17:00:00', '2025-01-20 17:00:00'),
(24, 20, 3, 1, 350000.00, 350000.00, '2025-01-21 17:00:00', '2025-01-21 17:00:00'),
(25, 21, 2, 8, 85000.00, 680000.00, '2025-01-31 17:00:00', '2025-01-31 17:00:00'),
(26, 22, 1, 1, 150000.00, 150000.00, '2025-02-01 17:00:00', '2025-02-01 17:00:00'),
(27, 23, 2, 7, 85000.00, 595000.00, '2025-02-02 17:00:00', '2025-02-02 17:00:00'),
(28, 24, 1, 3, 150000.00, 450000.00, '2025-02-03 17:00:00', '2025-02-03 17:00:00'),
(29, 24, 5, 1, 200000.00, 200000.00, '2025-02-03 17:00:00', '2025-02-03 17:00:00'),
(30, 24, 10, 1, 75000.00, 75000.00, '2025-02-03 17:00:00', '2025-02-03 17:00:00'),
(31, 25, 2, 20, 85000.00, 1700000.00, '2025-02-04 17:00:00', '2025-02-04 17:00:00'),
(32, 26, 5, 1, 200000.00, 200000.00, '2025-02-05 17:00:00', '2025-02-05 17:00:00'),
(33, 27, 1, 24, 150000.00, 3600000.00, '2025-02-06 17:00:00', '2025-02-06 17:00:00'),
(34, 28, 1, 3, 150000.00, 450000.00, '2025-02-07 17:00:00', '2025-02-07 17:00:00'),
(35, 28, 5, 1, 200000.00, 200000.00, '2025-02-07 17:00:00', '2025-02-07 17:00:00'),
(36, 29, 1, 1, 150000.00, 150000.00, '2025-02-08 17:00:00', '2025-02-08 17:00:00'),
(37, 30, 2, 6, 85000.00, 510000.00, '2025-02-09 17:00:00', '2025-02-09 17:00:00'),
(38, 31, 1, 4, 150000.00, 600000.00, '2025-02-11 17:00:00', '2025-02-11 17:00:00'),
(39, 32, 4, 1, 500000.00, 500000.00, '2025-02-12 17:00:00', '2025-02-12 17:00:00'),
(40, 33, 2, 12, 85000.00, 1020000.00, '2025-02-13 17:00:00', '2025-02-13 17:00:00'),
(41, 33, 1, 1, 150000.00, 150000.00, '2025-02-13 17:00:00', '2025-02-13 17:00:00'),
(42, 34, 3, 1, 350000.00, 350000.00, '2025-02-14 17:00:00', '2025-02-14 17:00:00'),
(43, 35, 2, 30, 85000.00, 2550000.00, '2025-02-16 17:00:00', '2025-02-16 17:00:00'),
(44, 36, 2, 5, 85000.00, 425000.00, '2025-02-28 17:00:00', '2025-02-28 17:00:00'),
(45, 37, 1, 10, 150000.00, 850000.00, '2025-03-02 17:00:00', '2025-03-02 17:00:00'),
(46, 38, 1, 1, 150000.00, 150000.00, '2025-03-04 17:00:00', '2025-03-04 17:00:00'),
(47, 39, 1, 16, 150000.00, 2400000.00, '2025-03-06 17:00:00', '2025-03-06 17:00:00'),
(48, 40, 2, 4, 85000.00, 340000.00, '2025-03-07 17:00:00', '2025-03-07 17:00:00'),
(49, 40, 1, 2, 150000.00, 300000.00, '2025-03-07 17:00:00', '2025-03-07 17:00:00'),
(50, 40, 10, 1, 75000.00, 75000.00, '2025-03-07 17:00:00', '2025-03-07 17:00:00'),
(51, 41, 5, 1, 200000.00, 200000.00, '2025-03-09 17:00:00', '2025-03-09 17:00:00'),
(52, 42, 2, 45, 85000.00, 3825000.00, '2025-03-11 17:00:00', '2025-03-11 17:00:00'),
(53, 43, 2, 4, 85000.00, 340000.00, '2025-03-13 17:00:00', '2025-03-13 17:00:00'),
(54, 44, 1, 5, 150000.00, 750000.00, '2025-03-14 17:00:00', '2025-03-14 17:00:00'),
(55, 45, 4, 1, 500000.00, 500000.00, '2025-03-16 17:00:00', '2025-03-16 17:00:00'),
(56, 46, 2, 6, 85000.00, 510000.00, '2025-03-17 17:00:00', '2025-03-17 17:00:00'),
(57, 47, 1, 20, 150000.00, 3000000.00, '2025-03-19 17:00:00', '2025-03-19 17:00:00'),
(58, 47, 5, 2, 200000.00, 400000.00, '2025-03-19 17:00:00', '2025-03-19 17:00:00'),
(59, 48, 3, 1, 350000.00, 350000.00, '2025-03-21 17:00:00', '2025-03-21 17:00:00'),
(60, 49, 4, 1, 500000.00, 500000.00, '2025-03-23 17:00:00', '2025-03-23 17:00:00'),
(61, 50, 1, 1, 150000.00, 150000.00, '2025-03-25 17:00:00', '2025-03-25 17:00:00'),
(62, 51, 2, 10, 85000.00, 850000.00, '2025-03-31 17:00:00', '2025-03-31 17:00:00'),
(63, 52, 2, 6, 85000.00, 510000.00, '2025-04-01 17:00:00', '2025-04-01 17:00:00'),
(64, 53, 5, 1, 200000.00, 200000.00, '2025-04-02 17:00:00', '2025-04-02 17:00:00'),
(65, 54, 2, 20, 85000.00, 1700000.00, '2025-04-04 17:00:00', '2025-04-04 17:00:00'),
(66, 55, 4, 1, 500000.00, 500000.00, '2025-04-06 17:00:00', '2025-04-06 17:00:00'),
(67, 56, 1, 3, 150000.00, 450000.00, '2025-04-07 17:00:00', '2025-04-07 17:00:00'),
(68, 56, 5, 1, 200000.00, 200000.00, '2025-04-07 17:00:00', '2025-04-07 17:00:00'),
(69, 57, 1, 25, 150000.00, 3750000.00, '2025-04-09 17:00:00', '2025-04-09 17:00:00'),
(70, 57, 2, 5, 85000.00, 425000.00, '2025-04-09 17:00:00', '2025-04-09 17:00:00'),
(71, 58, 1, 1, 150000.00, 150000.00, '2025-04-11 17:00:00', '2025-04-11 17:00:00'),
(72, 59, 2, 10, 85000.00, 850000.00, '2025-04-13 17:00:00', '2025-04-13 17:00:00'),
(73, 59, 1, 2, 150000.00, 300000.00, '2025-04-13 17:00:00', '2025-04-13 17:00:00'),
(74, 59, 10, 1, 75000.00, 75000.00, '2025-04-13 17:00:00', '2025-04-13 17:00:00'),
(75, 60, 2, 6, 85000.00, 510000.00, '2025-04-14 17:00:00', '2025-04-14 17:00:00'),
(76, 61, 2, 16, 85000.00, 1360000.00, '2025-05-01 17:00:00', '2025-05-01 17:00:00'),
(77, 62, 3, 1, 350000.00, 350000.00, '2025-05-02 17:00:00', '2025-05-02 17:00:00'),
(78, 63, 2, 7, 85000.00, 595000.00, '2025-05-04 17:00:00', '2025-05-04 17:00:00'),
(79, 64, 1, 30, 150000.00, 4500000.00, '2025-05-06 17:00:00', '2025-05-06 17:00:00'),
(80, 64, 2, 6, 85000.00, 510000.00, '2025-05-06 17:00:00', '2025-05-06 17:00:00'),
(81, 65, 5, 1, 200000.00, 200000.00, '2025-05-07 17:00:00', '2025-05-07 17:00:00'),
(82, 66, 1, 16, 150000.00, 2400000.00, '2025-05-09 17:00:00', '2025-05-09 17:00:00'),
(83, 67, 3, 1, 350000.00, 350000.00, '2025-05-11 17:00:00', '2025-05-11 17:00:00'),
(84, 68, 4, 1, 500000.00, 500000.00, '2025-05-12 17:00:00', '2025-05-12 17:00:00'),
(85, 69, 2, 50, 85000.00, 4250000.00, '2025-05-14 17:00:00', '2025-05-14 17:00:00'),
(86, 70, 1, 1, 150000.00, 150000.00, '2025-05-16 17:00:00', '2025-05-16 17:00:00'),
(87, 71, 2, 20, 85000.00, 1700000.00, '2025-05-31 17:00:00', '2025-05-31 17:00:00'),
(88, 72, 2, 7, 85000.00, 595000.00, '2025-06-01 17:00:00', '2025-06-01 17:00:00'),
(89, 73, 1, 1, 150000.00, 150000.00, '2025-06-02 17:00:00', '2025-06-02 17:00:00'),
(90, 73, 5, 1, 200000.00, 200000.00, '2025-06-02 17:00:00', '2025-06-02 17:00:00'),
(91, 74, 1, 20, 150000.00, 3000000.00, '2025-06-03 17:00:00', '2025-06-03 17:00:00'),
(92, 74, 5, 2, 200000.00, 400000.00, '2025-06-03 17:00:00', '2025-06-03 17:00:00'),
(93, 75, 2, 4, 85000.00, 340000.00, '2025-06-04 17:00:00', '2025-06-04 17:00:00'),
(94, 75, 1, 2, 150000.00, 300000.00, '2025-06-04 17:00:00', '2025-06-04 17:00:00'),
(95, 75, 5, 1, 200000.00, 200000.00, '2025-06-04 17:00:00', '2025-06-04 17:00:00'),
(96, 76, 2, 20, 85000.00, 1700000.00, '2025-06-06 17:00:00', '2025-06-06 17:00:00'),
(97, 77, 3, 1, 350000.00, 350000.00, '2025-06-07 17:00:00', '2025-06-07 17:00:00'),
(98, 78, 1, 25, 150000.00, 3750000.00, '2025-06-09 17:00:00', '2025-06-09 17:00:00'),
(99, 78, 2, 5, 85000.00, 425000.00, '2025-06-09 17:00:00', '2025-06-09 17:00:00'),
(100, 79, 2, 9, 85000.00, 765000.00, '2025-06-11 17:00:00', '2025-06-11 17:00:00'),
(101, 80, 1, 10, 150000.00, 1500000.00, '2025-06-12 17:00:00', '2025-06-12 17:00:00'),
(102, 81, 1, 3, 150000.00, 450000.00, '2025-06-13 17:00:00', '2025-06-13 17:00:00'),
(103, 81, 5, 1, 200000.00, 200000.00, '2025-06-13 17:00:00', '2025-06-13 17:00:00'),
(104, 82, 4, 1, 500000.00, 500000.00, '2025-06-14 17:00:00', '2025-06-14 17:00:00'),
(105, 83, 5, 1, 200000.00, 200000.00, '2025-06-15 17:00:00', '2025-06-15 17:00:00'),
(106, 84, 2, 8, 85000.00, 680000.00, '2025-06-16 17:00:00', '2025-06-16 17:00:00'),
(107, 85, 2, 4, 85000.00, 340000.00, '2025-06-17 17:00:00', '2025-06-17 17:00:00'),
(108, 86, 1, 1, 150000.00, 150000.00, '2025-06-18 17:00:00', '2025-06-18 17:00:00'),
(109, 87, 2, 30, 85000.00, 2550000.00, '2025-06-19 17:00:00', '2025-06-19 17:00:00'),
(110, 87, 1, 15, 150000.00, 2250000.00, '2025-06-19 17:00:00', '2025-06-19 17:00:00'),
(111, 88, 4, 1, 500000.00, 500000.00, '2025-06-20 17:00:00', '2025-06-20 17:00:00'),
(112, 89, 2, 5, 85000.00, 425000.00, '2025-06-21 17:00:00', '2025-06-21 17:00:00'),
(113, 90, 1, 10, 150000.00, 1500000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(114, 90, 2, 7, 85000.00, 595000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(115, 90, 10, 1, 75000.00, 75000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(116, 91, 2, 5, 85000.00, 425000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(117, 92, 1, 1, 150000.00, 150000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(118, 93, 2, 14, 85000.00, 1190000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(119, 93, 1, 1, 150000.00, 150000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(120, 94, 5, 1, 200000.00, 200000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(121, 95, 3, 1, 350000.00, 350000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(122, 96, 1, 10, 150000.00, 1500000.00, '2025-06-19 17:00:00', '2025-06-19 17:00:00'),
(123, 97, 1, 25, 150000.00, 3750000.00, '2025-06-20 17:00:00', '2025-06-20 17:00:00'),
(124, 97, 2, 5, 85000.00, 425000.00, '2025-06-20 17:00:00', '2025-06-20 17:00:00'),
(125, 98, 1, 15, 150000.00, 2250000.00, '2025-06-21 17:00:00', '2025-06-21 17:00:00'),
(126, 98, 2, 15, 85000.00, 1275000.00, '2025-06-21 17:00:00', '2025-06-21 17:00:00'),
(127, 99, 2, 6, 85000.00, 510000.00, '2025-06-21 17:00:00', '2025-06-21 17:00:00'),
(128, 100, 2, 8, 85000.00, 680000.00, '2025-06-22 17:00:00', '2025-06-22 17:00:00'),
(129, 101, 3, 1, 350000.00, 350000.00, '2026-04-30 06:56:33', '2026-04-30 06:56:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_produks`
--

CREATE TABLE `transaksi_produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `harga` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_produks`
--

INSERT INTO `transaksi_produks` (`id`, `transaksi_id`, `produk_id`, `qty`, `harga`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 101, 10, 1, 6500000.00, 6500000.00, '2026-04-30 06:56:33', '2026-04-30 06:56:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uuid` (`uuid`);

--
-- Indeks untuk tabel `jadwals`
--
ALTER TABLE `jadwals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jadwal_transaksi` (`transaksi_id`),
  ADD KEY `fk_jadwal_customer` (`customer_id`),
  ADD KEY `fk_jadwal_teknisi` (`teknisi_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_jobs_queue` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontrak_maintenances`
--
ALTER TABLE `kontrak_maintenances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kontrak_customer` (`customer_id`);

--
-- Indeks untuk tabel `layanans`
--
ALTER TABLE `layanans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `maintenance_reminders`
--
ALTER TABLE `maintenance_reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reminder_customer` (`customer_id`),
  ADD KEY `fk_reminder_transaksi` (`transaksi_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `idx_tokenable` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sessions_user_id` (`user_id`),
  ADD KEY `idx_sessions_last_activity` (`last_activity`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key_name` (`key_name`);

--
-- Indeks untuk tabel `teknisis`
--
ALTER TABLE `teknisis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksis`
--
ALTER TABLE `transaksis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_nota` (`no_nota`),
  ADD KEY `fk_transaksi_customer` (`customer_id`);

--
-- Indeks untuk tabel `transaksi_items`
--
ALTER TABLE `transaksi_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_item_transaksi` (`transaksi_id`),
  ADD KEY `fk_item_layanan` (`layanan_id`);

--
-- Indeks untuk tabel `transaksi_produks`
--
ALTER TABLE `transaksi_produks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tp_transaksi` (`transaksi_id`),
  ADD KEY `fk_tp_produk` (`produk_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jadwals`
--
ALTER TABLE `jadwals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kontrak_maintenances`
--
ALTER TABLE `kontrak_maintenances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `layanans`
--
ALTER TABLE `layanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `maintenance_reminders`
--
ALTER TABLE `maintenance_reminders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `teknisis`
--
ALTER TABLE `teknisis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `transaksis`
--
ALTER TABLE `transaksis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT untuk tabel `transaksi_items`
--
ALTER TABLE `transaksi_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT untuk tabel `transaksi_produks`
--
ALTER TABLE `transaksi_produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jadwals`
--
ALTER TABLE `jadwals`
  ADD CONSTRAINT `fk_jadwal_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_jadwal_teknisi` FOREIGN KEY (`teknisi_id`) REFERENCES `teknisis` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_jadwal_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksis` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `kontrak_maintenances`
--
ALTER TABLE `kontrak_maintenances`
  ADD CONSTRAINT `fk_kontrak_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `maintenance_reminders`
--
ALTER TABLE `maintenance_reminders`
  ADD CONSTRAINT `fk_reminder_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reminder_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksis` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaksis`
--
ALTER TABLE `transaksis`
  ADD CONSTRAINT `fk_transaksi_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi_items`
--
ALTER TABLE `transaksi_items`
  ADD CONSTRAINT `fk_item_layanan` FOREIGN KEY (`layanan_id`) REFERENCES `layanans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_item_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksis` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi_produks`
--
ALTER TABLE `transaksi_produks`
  ADD CONSTRAINT `fk_tp_produk` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tp_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksis` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
