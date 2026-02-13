-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk db_kasirtoko
CREATE DATABASE IF NOT EXISTS `db_kasirtoko` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_kasirtoko`;

-- membuang struktur untuk table db_kasirtoko.detil_penjualans
CREATE TABLE IF NOT EXISTS `detil_penjualans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penjualan_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned NOT NULL,
  `jumlah` int unsigned NOT NULL,
  `harga_produk` int unsigned NOT NULL,
  `harga` int unsigned NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `diskon` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `detil_penjualans_penjualan_id_foreign` (`penjualan_id`),
  KEY `detil_penjualans_produk_id_foreign` (`produk_id`),
  CONSTRAINT `detil_penjualans_penjualan_id_foreign` FOREIGN KEY (`penjualan_id`) REFERENCES `penjualans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detil_penjualans_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.detil_penjualans: ~56 rows (lebih kurang)
INSERT IGNORE INTO `detil_penjualans` (`id`, `penjualan_id`, `produk_id`, `jumlah`, `harga_produk`, `harga`, `subtotal`, `diskon`) VALUES
	(1, 12, 3, 1, 4675000, 4675000, 2571250, 0),
	(2, 12, 13, 1, 6600000, 6600000, 3630000, 0),
	(3, 13, 4, 1, 5400000, 5400000, 4050000, 25),
	(4, 13, 16, 1, 5800000, 5800000, 5800000, 0),
	(5, 13, 27, 1, 500000, 500000, 500000, 0),
	(6, 14, 18, 1, 5200000, 5200000, 5200000, 0),
	(7, 14, 5, 1, 6750000, 6750000, 5062500, 25),
	(8, 14, 4, 1, 5400000, 5400000, 4050000, 25),
	(9, 15, 25, 1, 250000, 250000, 250000, 0),
	(10, 15, 19, 1, 16575000, 16575000, 14088750, 15),
	(11, 16, 5, 1, 6750000, 6750000, 5062500, 25),
	(12, 16, 9, 1, 14500000, 14500000, 14500000, 0),
	(13, 17, 4, 1, 7200000, 5400000, 5400000, 25),
	(14, 18, 3, 2, 8500000, 4675000, 9350000, 45),
	(15, 19, 25, 1, 250000, 250000, 250000, 0),
	(16, 19, 9, 1, 14500000, 14500000, 14500000, 0),
	(17, 19, 5, 1, 9000000, 6750000, 6750000, 25),
	(18, 20, 33, 1, 25000, 25000, 25000, 0),
	(19, 20, 38, 1, 45000, 45000, 45000, 0),
	(20, 20, 45, 1, 150000, 142500, 142500, 5),
	(21, 21, 37, 1, 20000, 19000, 19000, 5),
	(22, 21, 41, 1, 28000, 28000, 28000, 0),
	(23, 21, 43, 2, 120000, 120000, 240000, 0),
	(24, 22, 34, 1, 15000, 15000, 15000, 0),
	(25, 22, 40, 1, 25000, 25000, 25000, 0),
	(26, 22, 46, 1, 70000, 70000, 70000, 0),
	(27, 23, 43, 1, 120000, 120000, 120000, 0),
	(28, 23, 39, 1, 30000, 28500, 28500, 5),
	(29, 23, 36, 1, 12000, 12000, 12000, 0),
	(30, 24, 35, 1, 18000, 18000, 18000, 0),
	(31, 24, 42, 1, 35000, 33250, 33250, 5),
	(32, 24, 47, 1, 25000, 25000, 25000, 0),
	(33, 25, 46, 1, 70000, 70000, 70000, 0),
	(34, 26, 4, 1, 7200000, 5400000, 5400000, 25),
	(35, 26, 44, 1, 80000, 80000, 80000, 0),
	(36, 27, 2, 1, 3500, 3500, 3500, 0),
	(37, 28, 1, 1, 5000, 5000, 5000, 0),
	(38, 29, 1, 1, 5000, 5000, 5000, 0),
	(39, 30, 47, 1, 25000, 25000, 25000, 0),
	(40, 30, 14, 1, 6500000, 5850000, 5850000, 10),
	(41, 31, 5, 1, 9000000, 6750000, 6750000, 25),
	(42, 31, 45, 1, 150000, 142500, 142500, 5),
	(43, 32, 41, 1, 28000, 28000, 28000, 0),
	(44, 32, 43, 1, 120000, 120000, 120000, 0),
	(45, 33, 16, 1, 5800000, 5800000, 5800000, 0),
	(46, 33, 21, 1, 4500000, 4500000, 4500000, 0),
	(47, 34, 30, 1, 200000, 200000, 200000, 0),
	(48, 35, 21, 1, 4500000, 4500000, 4500000, 0),
	(49, 35, 16, 1, 5800000, 5800000, 5800000, 0),
	(50, 35, 8, 1, 12500000, 12500000, 12500000, 0),
	(51, 36, 6, 1, 8800000, 8800000, 8800000, 0),
	(52, 37, 42, 1, 35000, 33250, 33250, 5),
	(53, 37, 1, 1, 5000, 5000, 5000, 0),
	(54, 37, 44, 1, 80000, 80000, 80000, 0),
	(55, 38, 5, 1, 9000000, 6750000, 6750000, 25),
	(56, 38, 8, 1, 12500000, 12500000, 12500000, 0),
	(57, 39, 2, 1, 3500, 3500, 3500, 0),
	(58, 40, 7, 1, 10000000, 9000000, 9000000, 10),
	(59, 41, 3, 1, 8500000, 4675000, 4675000, 45),
	(60, 42, 1, 1, 5000, 5000, 5000, 0);

-- membuang struktur untuk table db_kasirtoko.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_kasirtoko.kategoris
CREATE TABLE IF NOT EXISTS `kategoris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.kategoris: ~7 rows (lebih kurang)
INSERT IGNORE INTO `kategoris` (`id`, `nama_kategori`) VALUES
	(1, 'Makanan'),
	(2, 'Minuman'),
	(3, 'Laptop'),
	(4, 'Handphone'),
	(5, 'Mainan'),
	(6, 'Kesehatan'),
	(7, 'Kecantikan'),
	(8, 'Elektronik');

-- membuang struktur untuk table db_kasirtoko.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.migrations: ~0 rows (lebih kurang)
INSERT IGNORE INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2025_07_23_110333_create_pelanggans_table', 1),
	(6, '2025_07_28_142553_create_kategoris_table', 1),
	(7, '2025_07_29_123950_create_produks_table', 1),
	(8, '2025_07_30_081720_create_stoks_table', 1),
	(9, '2025_08_04_082828_create_penjualans_table', 1),
	(10, '2025_08_04_082953_create_detil_penjualans_table', 1),
	(11, '2025_09_09_101608_add_alasan_batal_to_penjualans_table', 2);

-- membuang struktur untuk table db_kasirtoko.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.password_reset_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_kasirtoko.pelanggans
CREATE TABLE IF NOT EXISTS `pelanggans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` tinytext COLLATE utf8mb4_unicode_ci,
  `nomor_tlpn` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.pelanggans: ~12 rows (lebih kurang)
INSERT IGNORE INTO `pelanggans` (`id`, `nama`, `alamat`, `nomor_tlpn`) VALUES
	(1, 'Dodo Sidodo', 'Padaherang', '082288877766'),
	(2, 'Hanifah', 'Kalipucang', '082288877766'),
	(3, 'Bu Yeni', 'Jl. Melati No. 10', '081234567890'),
	(4, 'Pa Aldi', 'Jl. Mawar No. 25', '082345678901'),
	(5, 'Pa Ade', 'Jl. Kenanga No. 5', '083456789012'),
	(6, 'Pa Iip', 'Jl. Anggrek No. 88', '084567890123'),
	(7, 'Pa Dede', 'Jl. Flamboyan No. 7', '085678901234'),
	(8, 'Fajar', 'Jl. Melur No. 11', '086789012345'),
	(9, 'Gita', 'Jl. Dahlia No. 19', '087890123456'),
	(10, 'Hendra', 'Jl. Bougenville No. 3', '088901234567'),
	(11, 'Intan', 'Jl. Teratai No. 44', '089012345678'),
	(12, 'Joko', 'Jl. Cempaka No. 55', '081112223334'),
	(16, 'Pelanggan Biasa', NULL, NULL);

-- membuang struktur untuk table db_kasirtoko.penjualans
CREATE TABLE IF NOT EXISTS `penjualans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `pelanggan_id` bigint unsigned NOT NULL,
  `nomor_transaksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` datetime NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `pajak` int unsigned NOT NULL,
  `total` int unsigned NOT NULL,
  `tunai` int unsigned NOT NULL,
  `kembalian` bigint unsigned NOT NULL,
  `status` enum('selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai',
  `alasan_batal` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penjualans_nomor_transaksi_unique` (`nomor_transaksi`),
  KEY `penjualans_user_id_foreign` (`user_id`),
  KEY `penjualans_pelanggan_id_foreign` (`pelanggan_id`),
  CONSTRAINT `penjualans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penjualans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.penjualans: ~30 rows (lebih kurang)
INSERT IGNORE INTO `penjualans` (`id`, `user_id`, `pelanggan_id`, `nomor_transaksi`, `tanggal`, `subtotal`, `pajak`, `total`, `tunai`, `kembalian`, `status`, `alasan_batal`) VALUES
	(1, 1, 1, '202509030001', '2025-09-03 07:01:54', 8500, 850, 9350, 10000, 650, 'selesai', NULL),
	(2, 2, 2, '202509030002', '2025-09-03 07:01:54', 13500, 1350, 14850, 20000, 5150, 'selesai', NULL),
	(12, 1, 3, '202509030003', '2025-09-03 08:51:25', 11275000, 1127500, 6201250, 13000000, 6798750, 'batal', NULL),
	(13, 1, 4, '202509030013', '2025-09-03 08:54:31', 11700000, 1170000, 10350000, 129000000, 118650000, 'selesai', NULL),
	(14, 1, 5, '202509030014', '2025-09-03 08:56:26', 17350000, 1735000, 14312500, 20000000, 5687500, 'batal', NULL),
	(15, 1, 6, '202509030015', '2025-09-03 09:02:44', 16825000, 1682500, 14338750, 19000000, 4661250, 'selesai', NULL),
	(16, 1, 7, '202509030016', '2025-09-03 09:03:53', 21250000, 2125000, 19562500, 24000000, 4437500, 'selesai', NULL),
	(17, 1, 1, '202509030017', '2025-09-03 13:34:50', 5400000, 540000, 4050000, 6000000, 1950000, 'batal', NULL),
	(18, 1, 9, '202509030018', '2025-09-03 14:35:03', 9350000, 935000, 5142500, 10300000, 5157500, 'batal', NULL),
	(19, 1, 8, '202509080019', '2025-09-08 07:51:08', 21500000, 2150000, 19812500, 23750000, 3937500, 'batal', NULL),
	(20, 1, 3, '202509080020', '2025-09-08 08:57:04', 212500, 21250, 205375, 300000, 94625, 'selesai', NULL),
	(21, 1, 6, '202509080021', '2025-09-08 09:00:10', 287000, 28700, 286050, 400000, 113950, 'selesai', NULL),
	(22, 1, 5, '202509080022', '2025-09-08 09:03:38', 110000, 11000, 110000, 150000, 40000, 'selesai', NULL),
	(23, 1, 4, '202509080023', '2025-09-08 09:13:16', 160500, 16050, 159075, 200000, 40925, 'selesai', NULL),
	(24, 1, 7, '202509080024', '2025-09-08 09:15:15', 76250, 7625, 74588, 100000, 25413, 'selesai', NULL),
	(25, 1, 16, '202509090025', '2025-09-09 08:12:51', 70000, 7000, 70000, 80000, 10000, 'batal', NULL),
	(26, 1, 16, '202509090026', '2025-09-09 09:53:50', 5480000, 548000, 4130000, 7000000, 2870000, 'batal', NULL),
	(27, 1, 16, '202509090027', '2025-09-09 10:19:57', 3500, 350, 3500, 5000, 1500, 'batal', '-'),
	(28, 1, 16, '202509090028', '2025-09-09 10:31:14', 5000, 500, 5000, 6000, 1000, 'batal', 'Produk Cacat'),
	(29, 1, 16, '202509090029', '2025-09-09 10:51:55', 5000, 500, 5000, 6000, 1000, 'batal', 'Produk Cacat'),
	(30, 1, 16, '202509090030', '2025-09-09 11:19:22', 5875000, 587500, 5290000, 7000000, 1710000, 'batal', 'Uang Nya Kurang'),
	(31, 1, 4, '202509090031', '2025-09-09 11:32:01', 6892500, 689250, 5197875, 8000000, 2802125, 'batal', 'Berubah Pikiran'),
	(32, 1, 3, '202509090032', '2025-09-09 11:38:46', 148000, 14800, 148000, 200000, 52000, 'batal', 'Tidak jadi beli'),
	(33, 1, 10, '202509090033', '2025-09-09 11:42:10', 10300000, 1030000, 10300000, 12000000, 1700000, 'batal', 'Barang Cacat'),
	(34, 1, 16, '202509090034', '2025-09-09 11:46:53', 200000, 20000, 200000, 250000, 50000, 'batal', 'Baramg kurang bagus'),
	(35, 1, 16, '202509090035', '2025-09-09 13:07:11', 22800000, 2280000, 22800000, 25150000, 2350000, 'selesai', NULL),
	(36, 1, 16, '202509100036', '2025-09-10 06:52:38', 8800000, 880000, 8800000, 10000000, 1200000, 'selesai', NULL),
	(37, 1, 12, '202509100037', '2025-09-10 07:00:21', 118250, 11825, 116588, 200000, 83413, 'batal', 'Berubah pikiran'),
	(38, 1, 8, '202509100038', '2025-09-10 07:22:47', 19250000, 1925000, 17562500, 22000000, 4437500, 'selesai', NULL),
	(39, 1, 16, '202509100039', '2025-09-10 07:24:56', 3500, 350, 3500, 4000, 500, 'batal', 'Barang Cacat'),
	(40, 1, 7, '202509100040', '2025-09-10 08:13:54', 9000000, 900000, 8100000, 9900500, 1800500, 'selesai', NULL),
	(41, 1, 3, '202509100041', '2025-09-10 08:15:33', 4675000, 467500, 2571250, 5142600, 2571350, 'selesai', NULL),
	(42, 1, 16, '202509100042', '2025-09-10 08:28:23', 5000, 500, 5000, 5600, 600, 'selesai', NULL);

-- membuang struktur untuk table db_kasirtoko.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.personal_access_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table db_kasirtoko.produks
CREATE TABLE IF NOT EXISTS `produks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kategori_id` bigint unsigned NOT NULL,
  `kode_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_produk` int unsigned NOT NULL,
  `diskon` int unsigned NOT NULL DEFAULT '0',
  `harga` int unsigned NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `produks_kode_produk_unique` (`kode_produk`),
  KEY `produks_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `produks_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.produks: ~43 rows (lebih kurang)
INSERT IGNORE INTO `produks` (`id`, `kategori_id`, `kode_produk`, `nama_produk`, `harga_produk`, `diskon`, `harga`, `stok`) VALUES
	(1, 1, '1001', 'Chiki Taro', 5000, 0, 5000, 249),
	(2, 2, '1002', 'Le Mineral', 3500, 0, 3500, 100),
	(3, 3, '1003', 'Asus Vivobook 15', 8500000, 45, 4675000, 99),
	(4, 3, '1004', 'Lenovo Ideapad Slim 3', 7200000, 25, 5400000, 109),
	(5, 3, '1005', 'Acer Aspire 5', 9000000, 25, 6750000, 118),
	(6, 3, '1006', 'Dell Inspiron 14', 8800000, 0, 8800000, 119),
	(7, 3, '1007', 'HP Pavilion 14', 10000000, 10, 9000000, 129),
	(8, 3, '1008', 'MSI Modern 15', 12500000, 0, 12500000, 138),
	(9, 3, '1009', 'MacBook Air M1', 14500000, 0, 14500000, 149),
	(10, 3, '1010', 'Asus TUF Gaming F15', 16000000, 20, 12800000, 100),
	(11, 3, '1011', 'Lenovo Legion 5', 18500000, 25, 13875000, 110),
	(12, 3, '1012', 'Acer Nitro 5', 15000000, 20, 12000000, 130),
	(13, 4, '1013', 'iPhone 13', 12000000, 45, 6600000, 100),
	(14, 4, '1014', 'Samsung Galaxy A54', 6500000, 10, 5850000, 110),
	(15, 4, '1015', 'Xiaomi Redmi Note 12', 3200000, 0, 3200000, 120),
	(16, 4, '1016', 'Oppo Reno 8', 5800000, 0, 5800000, 128),
	(17, 4, '1017', 'Vivo V27e', 4900000, 0, 4900000, 140),
	(18, 4, '1018', 'Realme 11 Pro', 5200000, 0, 5200000, 150),
	(19, 4, '1019', 'iPhone 14 Pro Max', 19500000, 15, 16575000, 99),
	(20, 4, '1020', 'Samsung Galaxy S23 Ultra', 20000000, 20, 16000000, 110),
	(21, 4, '1021', 'Xiaomi Poco X5 Pro', 4500000, 0, 4500000, 119),
	(22, 4, '1022', 'Infinix Note 30 Pro', 3800000, 15, 3230000, 130),
	(23, 5, '1023', 'Mobil Remote Control', 350000, 0, 350000, 100),
	(24, 5, '1024', 'Lego City Set', 750000, 0, 750000, 120),
	(25, 5, '1025', 'Boneka Teddy Bear Jumbo', 250000, 0, 250000, 99),
	(26, 5, '1026', 'Rubik 3x3', 50000, 0, 50000, 110),
	(27, 5, '1027', 'Robot Mainan Elektrik', 500000, 0, 500000, 119),
	(28, 5, '1028', 'Puzzle Kayu 1000 pcs', 120000, 5, 114000, 110),
	(29, 5, '1029', 'Action Figure Naruto', 450000, 10, 405000, 100),
	(30, 5, '1030', 'Kendaraan Hot Wheels Set', 200000, 0, 200000, 110),
	(31, 5, '1031', 'Boneka Barbie Original', 600000, 0, 600000, 110),
	(32, 5, '1032', 'Drone Mini RC', 1200000, 10, 1080000, 130),
	(33, 6, '1033', 'Vitamin C 500mg', 25000, 0, 25000, 49),
	(34, 6, '1034', 'Masker Medis (10 pcs)', 15000, 0, 15000, 49),
	(35, 6, '1035', 'Obat Batuk Herbal', 18000, 0, 18000, 49),
	(36, 6, '1036', 'Hand Sanitizer 100ml', 12000, 0, 12000, 49),
	(37, 6, '1037', 'Susu UHT Rendah Lemak', 20000, 5, 19000, 49),
	(38, 7, '1038', 'Lipstik Matte', 45000, 0, 45000, 49),
	(39, 7, '1039', 'Bedak Tabur', 30000, 5, 28500, 49),
	(40, 7, '1040', 'Facial Wash', 25000, 0, 25000, 49),
	(41, 7, '1041', 'Shampoo Anti Ketombe', 28000, 0, 28000, 49),
	(42, 7, '1042', 'Body Lotion Whitening', 35000, 5, 33250, 49),
	(43, 8, '1043', 'Headset Bluetooth', 120000, 0, 120000, 47),
	(44, 8, '1044', 'Mouse Wireless', 80000, 0, 80000, 50),
	(45, 8, '1045', 'Powerbank 10000 mAh', 150000, 5, 142500, 49),
	(46, 8, '1046', 'Charger HP Fast Charging', 70000, 0, 70000, 49),
	(47, 8, '1047', 'Lampu LED USB', 25000, 0, 25000, 49);

-- membuang struktur untuk table db_kasirtoko.stoks
CREATE TABLE IF NOT EXISTS `stoks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `produk_id` bigint unsigned NOT NULL,
  `nama_suplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int unsigned NOT NULL,
  `tanggal` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `stoks_produk_id_foreign` (`produk_id`),
  CONSTRAINT `stoks_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.stoks: ~43 rows (lebih kurang)
INSERT IGNORE INTO `stoks` (`id`, `produk_id`, `nama_suplier`, `jumlah`, `tanggal`) VALUES
	(1, 1, 'Toko Haji Usman', 250, '2025-08-27'),
	(2, 2, 'Agen Le Mineral', 100, '2025-08-27'),
	(3, 3, 'PT Asus Nusantara', 100, '2025-09-03'),
	(4, 4, 'PT Lenovo Indonesia', 110, '2025-09-03'),
	(5, 5, 'PT Acer Computer Indonesia', 120, '2025-09-03'),
	(6, 6, 'PT Dell Teknologi', 120, '2025-09-03'),
	(7, 7, 'PT Hewlett Packard Indonesia', 130, '2025-09-03'),
	(8, 8, 'PT MSI Teknologi Nusantara', 140, '2025-09-03'),
	(9, 9, 'PT Apple Indonesia', 150, '2025-09-03'),
	(10, 10, 'PT Asus Nusantara', 100, '2025-09-03'),
	(11, 11, 'PT Lenovo Indonesia', 110, '2025-09-03'),
	(12, 12, 'PT Acer Computer Indonesia', 130, '2025-09-03'),
	(13, 13, 'PT Apple Indonesia', 100, '2025-09-03'),
	(14, 14, 'PT Samsung Electronics Indonesia', 110, '2025-09-03'),
	(15, 15, 'PT Xiaomi Indonesia', 120, '2025-09-03'),
	(16, 16, 'PT Oppo Indonesia', 130, '2025-09-03'),
	(17, 17, 'PT Vivo Indonesia', 140, '2025-09-03'),
	(18, 18, 'PT Realme Indonesia', 150, '2025-09-03'),
	(19, 19, 'PT Apple Indonesia', 100, '2025-09-03'),
	(20, 20, 'PT Samsung Electronics Indonesia', 110, '2025-09-03'),
	(21, 21, 'PT Xiaomi Indonesia', 120, '2025-09-03'),
	(22, 22, 'PT Infinix Mobility Indonesia', 130, '2025-09-03'),
	(23, 23, 'PT Mainan Kreatif Indonesia', 100, '2025-09-03'),
	(24, 24, 'PT Lego Indonesia', 120, '2025-09-03'),
	(25, 25, 'PT Boneka Nusantara', 100, '2025-09-03'),
	(26, 26, 'PT Puzzle Indonesia', 110, '2025-09-03'),
	(27, 27, 'PT Mainan Elektronik Anak', 120, '2025-09-03'),
	(28, 28, 'PT Edu Toys Indonesia', 110, '2025-09-03'),
	(29, 29, 'PT Anime Toys Indonesia', 100, '2025-09-03'),
	(30, 30, 'PT Mattel Indonesia', 110, '2025-09-03'),
	(31, 31, 'PT Mattel Indonesia', 110, '2025-09-03'),
	(32, 32, 'PT Drone Nusantara', 130, '2025-09-03'),
	(33, 33, 'PT Sehat Abadi', 50, '2025-09-08'),
	(34, 34, 'PT Medika Nusantara', 50, '2025-09-08'),
	(35, 35, 'CV Herbal Sejahtera', 50, '2025-09-08'),
	(36, 36, 'PT Aman Sentosa', 50, '2025-09-08'),
	(37, 37, 'PT Susu Murni', 50, '2025-09-08'),
	(38, 38, 'PT Cantik Sejati', 50, '2025-09-08'),
	(39, 39, 'PT Glow Indah', 50, '2025-09-08'),
	(40, 40, 'PT Wajah Bersih', 50, '2025-09-08'),
	(41, 41, 'PT Rambut Indah', 50, '2025-09-08'),
	(42, 42, 'PT Kulit Mulus', 50, '2025-09-08'),
	(43, 43, 'PT Audio Jaya', 50, '2025-09-08'),
	(44, 44, 'PT Digital Nusantara', 50, '2025-09-08'),
	(45, 45, 'PT Energi Selaras', 50, '2025-09-08'),
	(46, 46, 'PT Teknologi Maju', 50, '2025-09-08'),
	(47, 47, 'CV Cahaya Terang', 50, '2025-09-08');

-- membuang struktur untuk table db_kasirtoko.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','petugas') COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel db_kasirtoko.users: ~11 rows (lebih kurang)
INSERT IGNORE INTO `users` (`id`, `name`, `username`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin', '$2y$12$Zkp633VzdZkGhXC.xsnlieeW72f64V3mvggYF6auySBs8lMj7Uagq', 'admin', NULL, '2025-09-03 00:01:54', '2025-09-03 00:01:54'),
	(2, 'Petugas', 'petugas', '$2y$12$Vcf4NRzaY1.6fWcYfUP3zOFx/NnA0j7WpWIEsb/DrDdIzRmJwfmIq', 'petugas', NULL, '2025-09-03 00:01:54', '2025-09-03 00:01:54'),
	(3, 'Mahesa Anwar Fadli', 'mahesa', '$2y$12$sovDy78SAaZmivznvK/k7OT657mTBtQc0RJ792qT1VnPF7ldOu3uq', 'admin', NULL, '2025-09-03 00:31:19', '2025-09-03 00:31:19'),
	(4, 'Khoerul Rauf', 'khoerul', '$2y$12$iQmofqpgjkSLfmDnlr8jCOqSF/kb5xcrgEzOX99DLkYA6RujXyjEq', 'admin', NULL, '2025-09-03 00:32:03', '2025-09-03 00:32:03'),
	(5, 'Muhamad Faishal Amara Nurhafai', 'faishal', '$2y$12$o05tMXCHEdOZc9ykUFwgPO1bcPyUN/E/huyZoH9G4xioeDjg3u2Wm', 'admin', NULL, '2025-09-03 00:32:39', '2025-09-03 00:32:39'),
	(6, 'Sandi Okiana', 'sandi', '$2y$12$6M1H0ZmPT3JwMD391aqTp.8puNdNlWCj49YaKRCRc0UoLqek7OiJS', 'admin', NULL, '2025-09-03 00:33:38', '2025-09-03 00:33:38'),
	(7, 'Rayhan Wanda Saputra', 'rayhan', '$2y$12$e1sMfBKDSd4iReJTdAj.puO7Xfa1LRs7ZAk.6QQZbTOeoLpcZ3z2u', 'admin', NULL, '2025-09-03 00:34:35', '2025-09-03 00:34:35'),
	(8, 'Ibnu Abas', 'ibnu', '$2y$12$kQDyj..SnGH.3Fc/wGPMUeXqpebDfwgNioLNPY5TtzLfKDN0LUvWi', 'petugas', NULL, '2025-09-03 00:35:26', '2025-09-03 00:35:26'),
	(9, 'Dafa Julian', 'dafa', '$2y$12$6tsk4WPxY/8cr9AIQl1r6OsVfEoFPzRAXtUQsv2Usq3QalcZ.Hu8q', 'petugas', NULL, '2025-09-03 00:36:05', '2025-09-03 00:36:05'),
	(10, 'Dede Rizal', 'dede', '$2y$12$A3OoduQBaR8vNOWTPwvpMuZoOiShuklXRSQgMY824OeDXcdstKSGq', 'petugas', NULL, '2025-09-03 00:36:56', '2025-09-03 00:36:56'),
	(11, 'Mugono Aditio', 'mugono', '$2y$12$tABaCdeby33555/NjIdJVeLU1My0kv479umvm3WJHqeSpZacErdgO', 'petugas', NULL, '2025-09-03 00:37:38', '2025-09-03 00:37:38'),
	(12, 'Yoga Patama', 'yoga', '$2y$12$Tt.BP4FMm4VakkBIJoyMTOPhu4nfM1ay2Aa8Uw7KnGITt.zML4wye', 'petugas', NULL, '2025-09-03 00:38:31', '2025-09-03 00:38:31');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
