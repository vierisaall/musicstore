-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 03:29 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_musicstore`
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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_item` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `jumlah_item`, `created_at`, `updated_at`) VALUES
(4, 4, 7, 1, '2026-12-10 22:49:03', '2026-12-10 22:49:03');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `slug`, `created_at`, `updated_at`) VALUES
(2, 'Drum & Perkusi', 'drum-perkusi', '2026-12-10 20:36:44', '2026-12-10 20:36:44'),
(4, 'Audio & Amplifier', 'audio-amplifier', '2026-12-10 20:36:44', '2026-12-10 20:36:44'),
(5, 'Gitar Elektrik', 'gitar-elektrik', '2026-12-10 21:30:21', '2026-12-10 21:30:21'),
(7, 'Bass Elektrik', 'bass-elektrik', '2026-12-10 21:30:21', '2026-12-10 21:30:21'),
(9, 'Amplifier & Efek', 'amplifier-efek', '2026-12-10 21:30:21', '2026-12-10 21:30:21'),
(10, 'Gitar Akustik & Klasik', 'gitar-akustik-klasik', '2026-12-11 16:21:02', '2026-12-11 16:21:02'),
(11, 'Piano & Keyboard', 'piano-keyboard', '2026-12-11 16:21:02', '2026-12-11 16:21:02'),
(12, 'Strings/Orkestra', 'stringsorkestra', '2026-12-11 20:45:10', '2026-12-11 20:45:10'),
(13, 'Brass & Woodwind', 'brass-woodwind', '2026-12-11 21:06:36', '2026-12-11 21:06:36');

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
(4, '2026_12_10_171656_add_profile_fields_to_users_table', 1),
(5, '2026_12_10_171656_create_categories_table', 1),
(6, '2026_12_10_171657_create_products_table', 1),
(7, '2026_12_10_171658_create_carts_table', 1),
(8, '2026_12_10_171659_create_payments_table', 1),
(9, '2026_12_10_171700_create_payment_items_table', 1),
(10, '2026_12_10_171940_create_shipments_table', 1);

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `subtotal` double NOT NULL,
  `diskon_pesanan` double NOT NULL DEFAULT 0,
  `biaya_pengiriman` double NOT NULL DEFAULT 0,
  `total_pembayaran` double NOT NULL,
  `kode_promo` varchar(255) DEFAULT NULL,
  `metode_pembayaran` varchar(255) NOT NULL,
  `status_pembayaran` varchar(255) NOT NULL DEFAULT 'Lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `kode_transaksi`, `subtotal`, `diskon_pesanan`, `biaya_pengiriman`, `total_pembayaran`, `kode_promo`, `metode_pembayaran`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 3, 'INV-20261211-USUKS', 3950000, 0, 25000, 3975000, NULL, 'Transfer Bank (BCA / Mandiri)', 'Lunas', '2026-12-10 20:48:19', '2026-12-10 20:48:19'),
(2, 3, 'INV-20261211-DNNL2', 10490000, 0, 25000, 10515000, NULL, 'Transfer Bank (BCA / Mandiri)', 'Lunas', '2026-12-10 21:20:39', '2026-12-10 21:20:39'),
(3, 4, 'INV-20261211-HGSZG', 64500000, 500000, 25000, 64025000, 'MUSIK10', 'Transfer Bank (BCA / Mandiri)', 'Lunas', '2026-12-10 22:48:44', '2026-12-10 22:48:44'),
(4, 3, 'INV-20261212-UZFXW', 10450000, 0, 25000, 10475000, NULL, 'Transfer Bank (BCA / Mandiri)', 'Lunas', '2026-12-11 17:00:00', '2026-12-11 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `payment_items`
--

CREATE TABLE `payment_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_item` int(11) NOT NULL,
  `harga_satuan` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_items`
--

INSERT INTO `payment_items` (`id`, `payment_id`, `product_id`, `jumlah_item`, `harga_satuan`, `created_at`, `updated_at`) VALUES
(2, 2, 3, 1, 10490000, '2026-12-10 21:20:39', '2026-12-10 21:20:39'),
(4, 4, 20, 1, 10450000, '2026-12-11 17:00:00', '2026-12-11 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_awal` double NOT NULL,
  `harga_diskon` double DEFAULT NULL,
  `status_stok` varchar(255) NOT NULL DEFAULT 'Tersedia',
  `stok` int(11) NOT NULL DEFAULT 10,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `nama_produk`, `deskripsi`, `harga_awal`, `harga_diskon`, `status_stok`, `stok`, `gambar`, `created_at`, `updated_at`) VALUES
(3, 2, 'Roland TD-07DMK V-Drums Electronic Kit', 'Drum elektrik ringkas dengan mesh head dua lapis yang senyap, dilengkapi modul suara realistis dan koneksi Bluetooth.', 11500000, 10490000, 'Tersedia', 4, '/images/products/1797029405_roland-td-07dmk-v-drums-electronic-kit.jfif', '2026-12-10 20:36:44', '2026-12-11 15:50:05'),
(5, 4, 'Marshall DSL20CR Tube Guitar Combo Amp', 'Amplifier tabung 20 Watt dengan speaker Celestion 12 inci, dua channel klasik Gain/Ultra Gain, dan reverb bawaan.', 8900000, NULL, 'Tersedia', 6, '/images/products/1797029423_marshall-dsl20cr-tube-guitar-combo-amp.jfif', '2026-12-10 20:36:44', '2026-12-11 15:50:23'),
(6, 5, 'Cort KX507MS Multi-Scale 7-String', 'Gitar 7-senar multi-scale dengan top Poplar Burl, pickup Fishman Fluence Modern Humbucker, dan fretboard Macassar Ebony.', 9450000, 8790000, 'Tersedia', 6, '/images/products/1797029002_cort-kx507ms-multi-scale-7-string.jfif', '2026-12-10 21:30:21', '2026-12-11 15:43:22'),
(7, 5, 'Fender Player Stratocaster Sunburst', 'Bodi Alder klasik dengan tiga pickup Player Series Alnico 5 Single-Coil untuk karakter suara jernih dan artikulatif.', 13500000, NULL, 'Tersedia', 5, '/images/products/1797029015_fender-player-stratocaster-sunburst.jfif', '2026-12-10 21:30:21', '2026-12-11 15:43:35'),
(8, 5, 'Gibson Les Paul Standard Heritage Cherry', 'Bodi Mahogany solid dengan top AA Figured Maple dan pickup Burstbucker 61R/61T untuk sustain hangat dan bertenaga.', 34900000, 32500000, 'Tersedia', 3, '/images/products/1797029029_gibson-les-paul-standard-heritage-cherry.jfif', '2026-12-10 21:30:21', '2026-12-11 15:43:49'),
(9, 5, 'Ibanez RG550 Genesis Collection', 'Neck Super Wizard 5-piece Maple/Walnut super tipis buatan Jepang dengan tremolo Edge locking untuk kecepatan tinggi.', 16200000, NULL, 'Tersedia', 7, '/images/products/1797029054_ibanez-rg550-genesis-collection.jfif', '2026-12-10 21:30:21', '2026-12-11 15:44:14'),
(10, 10, 'Taylor 214ce Rosewood Acoustic-Electric', 'Grand Auditorium dengan solid Sitka Spruce top, back & sides Indian Rosewood, serta preamp Expression System 2.', 18900000, 17500000, 'Tersedia', 4, '/images/products/1797029065_taylor-214ce-rosewood-acoustic-electric.jfif', '2026-12-10 21:30:21', '2026-12-11 20:42:17'),
(11, 10, 'Cort Gold-A6 Natural Glossy', 'Top Torrefied Solid Sitka Spruce yang menghasilkan resonansi matang layaknya gitar akustik vintage puluhan tahun.', 8200000, NULL, 'Tersedia', 9, '/images/products/1797029074_cort-gold-a6-natural-glossy.jfif', '2026-12-10 21:30:21', '2026-12-11 20:42:36'),
(12, 7, 'Cort Artisan B4 Element Open Pore', 'Bass 4-senar modern dengan pickup Bartolini MK-1, preamp aktif 3-band, dan bridge MetalCraft M4 untuk low-end presisi.', 7650000, 6990000, 'Tersedia', 6, '/images/products/1797029086_cort-artisan-b4-element-open-pore.jfif', '2026-12-10 21:30:21', '2026-12-11 15:44:46'),
(13, 7, 'Fender Jazz Bass Player Olympic White', 'Karakter bass ikonik dengan neck profil Modern C yang nyaman dan dua pickup single-coil yang punchy.', 14200000, NULL, 'Tersedia', 4, '/images/products/1797029198_fender-jazz-bass-player-olympic-white.jfif', '2026-12-10 21:30:21', '2026-12-11 15:46:38'),
(14, 2, 'Yamaha Stage Custom Birch 5-Piece Shell Pack', '100% kayu Birch 6-ply dengan sistem mounting YESS untuk resonansi tom maksimal di panggung maupun studio.', 13800000, 12900000, 'Tersedia', 3, '/images/products/1797029209_yamaha-stage-custom-birch-5-piece-shell-pack.jfif', '2026-12-10 21:30:21', '2026-12-11 15:46:49'),
(17, 4, 'Marshall DSL40CR 40W All-Tube Combo Amp', 'Amplifier tabung EL34 legendaris dengan speaker Celestion V-Type 12 inci dan 4 mode gain klasik hingga modern.', 12400000, NULL, 'Tersedia', 4, '/images/products/1797029243_marshall-dsl40cr-40w-all-tube-combo-amp.jfif', '2026-12-10 21:30:21', '2026-12-11 19:24:44'),
(18, 9, 'Boss GT-1000CORE Guitar Effects Processor', 'Prosesor multi-efek DSP 32-bit/96kHz dengan teknologi AIRD amp modeling dalam ukuran ringkas untuk pedalboard.', 10500000, 9750000, 'Tersedia', 8, '/images/products/1797029256_boss-gt-1000core-guitar-effects-processor.jfif', '2026-12-10 21:30:21', '2026-12-11 15:47:36'),
(19, 10, 'Yamaha FG800 Folk Solid Spruce Acoustic', 'Gitar akustik dreadnought solid spruce top dengan scalloped bracing yang menghasilkan resonansi bass hangat dan proyeksi lantang.', 3250000, 2890000, 'Tersedia', 15, '/images/products/1797031400_yamaha-fg800-folk-solid-spruce-acoustic.jfif', '2026-12-11 16:21:02', '2026-12-11 16:23:20'),
(20, 10, 'Taylor GS Mini Mahogany Travel Acoustic', 'Gitar akustik ringkas berbahan kayu mahoni tropis dengan suara penuh untuk kebutuhan rekaman studio maupun perjalanan.', 11500000, 10450000, 'Tersedia', 5, '/images/products/1797031453_taylor-gs-mini-mahogany-travel-acoustic.jfif', '2026-12-11 16:21:02', '2026-12-11 17:00:00'),
(21, 10, 'Cort AD810 OP Open Pore Dreadnought', 'Gitar akustik favorit pemula hingga menengah dengan finishing open pore yang ringan dan nyaman dimainkan berjam-jam.', 1850000, 1590000, 'Tersedia', 20, '/images/products/1797031509_cort-ad810-op-open-pore-dreadnought.jfif', '2026-12-11 16:21:02', '2026-12-11 16:25:09'),
(22, 10, 'Fender CD-60S All-Mahogany Dreadnought', 'Konstruksi kayu mahoni solid dengan fingerboard walnut bertepi halus untuk kenyamanan bermain akor maupun fingerstyle.', 3800000, 3450000, 'Tersedia', 10, '/images/products/1797031534_fender-cd-60s-all-mahogany-dreadnought.jfif', '2026-12-11 16:21:02', '2026-12-11 16:25:34'),
(23, 11, 'Yamaha PSR-SX700 Arranger Workstation', 'Keyboard arranger 61-tuts dengan layar sentuh berwarna, joystick controller, dan ribuan suara instrumen realistis.', 16500000, 15200000, 'Tersedia', 7, '/images/products/1797031582_yamaha-psr-sx700-arranger-workstation.jfif', '2026-12-11 16:21:02', '2026-12-11 16:26:22'),
(24, 11, 'Roland FP-30X Digital Piano 88-Key', 'Piano digital portabel 88-tuts PHA-4 Standard dengan mesin suara SuperNATURAL Piano dan konektivitas Bluetooth.', 12800000, 11750000, 'Tersedia', 8, '/images/products/1797031606_roland-fp-30x-digital-piano-88-key.jfif', '2026-12-11 16:21:02', '2026-12-11 16:26:46'),
(25, 11, 'Casio CT-S300 Casiotone Portable Keyboard', 'Keyboard portabel 61-tuts touch-sensitive dengan pegangan bawaan, mode Dance Music, dan koneksi USB MIDI.', 2650000, 2350000, 'Tersedia', 18, '/images/products/1797031630_casio-ct-s300-casiotone-portable-keyboard.jfif', '2026-12-11 16:21:02', '2026-12-11 16:27:10'),
(26, 11, 'Arturia KeyLab Essential 61 mk3 MIDI', 'MIDI controller modern untuk produksi musik dengan integrasi DAW penuh, 8 pad RGB, fader, dan paket Analog Lab.', 4500000, 4100000, 'Tersedia', 12, '/images/products/1797031673_arturia-keylab-essential-61-mk3-midi.jfif', '2026-12-11 16:21:02', '2026-12-11 16:27:53'),
(28, 9, 'Marshall MG30GFX Gold 30W Guitar Combo', 'Ampli gitar panel emas klasik dengan 4 channel (Clean, Crunch, OD1, OD2) dan efek digital reverb serta delay.', 3750000, 3390000, 'Tersedia', 14, '/images/products/1797031753_marshall-mg30gfx-gold-30w-guitar-combo.jfif', '2026-12-11 16:21:02', '2026-12-11 16:29:13'),
(29, 9, 'Line 6 HX Stomp Multi-Effects Processor', 'Prosesor multi-efek seukuran pedalboard dengan teknologi HX Modeling dari Helix dan dukungan Impulse Response.', 10900000, 9850000, 'Tersedia', 5, '/images/products/1797031782_line-6-hx-stomp-multi-effects-processor.jfif', '2026-12-11 16:21:02', '2026-12-11 16:29:42'),
(30, 9, 'Boss DS-1 Distortion Stompbox Pedal', 'Pedal distorsi legendaris sejak 1978 dengan karakter serangan tajam dan sustain panjang untuk rock hingga metal.', 1150000, 980000, 'Tersedia', 25, '/images/products/1797031907_boss-ds-1-distortion-stompbox-pedal.jfif', '2026-12-11 16:21:02', '2026-12-11 16:31:47'),
(31, 2, 'Yamaha Rydeen 5-Piece Acoustic Drum Set', 'Set drum akustik 6-ply poplar lengkap dengan hardware seri HW680W yang kokoh untuk studio latihan maupun panggung.', 9800000, 8900000, 'Tersedia', 6, '/images/products/1797031922_yamaha-rydeen-5-piece-acoustic-drum-set.jfif', '2026-12-11 16:21:02', '2026-12-11 16:32:02'),
(32, 2, 'Pearl Roadshow 5-Piece Complete Drum Kit', 'Paket drum akustik lengkap siap main termasuk simbal, stand double-braced, pedal bass, kursi drum, dan stik.', 8950000, 8150000, 'Tersedia', 8, '/images/products/1797031935_pearl-roadshow-5-piece-complete-drum-kit.jfif', '2026-12-11 16:21:02', '2026-12-11 16:32:15'),
(33, 2, 'Alesis Nitro Max Mesh Electronic Drum Kit', 'Kit drum elektrik mesh 8-piece dengan snare dual-zone 10 inci, 440 suara BFD klasik, dan integrasi Bluetooth.', 7400000, 6650000, 'Tersedia', 10, '/images/products/1797031947_alesis-nitro-max-mesh-electronic-drum-kit.jfif', '2026-12-11 16:21:02', '2026-12-11 16:32:27'),
(35, 4, 'Yamaha A-S501 Integrated', 'Stereo integrated amplifier murni dengan daya 2 x 85W (8 ohm) yang ideal untuk mendengarkan musik di ruang keluarga dengan detail suara jernih dan bertenaga.', 8000000, NULL, 'Tersedia', 5, '/images/products/1797042231_yamaha-a-s501-integrated.jfif', '2026-12-11 19:23:51', '2026-12-11 19:25:09'),
(36, 12, 'Stentor Student I (1400A)', 'Standar guru musik dan sekolah musik klasik. Menggunakan kayu solid spruce dan maple dengan fingerboard kayu ebony.', 2700000, NULL, 'Tersedia', 10, '/images/products/1797047320_stentor-student-i-1400a.jfif', '2026-12-11 20:48:40', '2026-12-11 20:49:25'),
(37, 12, 'Stentor Conservatoire (1550A / 1560A)', 'Kualitas kayu pilihan dengan finishing lebih halus dan proyeksi suara lebih lantang untuk tingkat ujian musik (grade lanjut).', 6800000, NULL, 'Tersedia', 8, '/images/products/1797047479_stentor-conservatoire-1550a-1560a.jfif', '2026-12-11 20:51:19', '2026-12-11 21:09:50'),
(38, 12, 'Yamaha YEV-104 Silent Violin', 'Biola elektrik dengan desain modern tanpa kotak resonansi, cocok untuk latihan senyap pakai headphone atau manggung di panggung besar.', 11800000, NULL, 'Tersedia', 3, '/images/products/1797047603_yamaha-yev-104-silent-violin.jfif', '2026-12-11 20:53:23', '2026-12-11 21:09:36'),
(39, 12, 'Ibanez M510DVS A-Style Mandolin', 'Mandolin akustik 8-senar (4 set senar ganda) berbentuk A-style dengan finishing Dark Violin Sunburst high gloss yang dirancang untuk suara yang seimbang dan mudah dimainkan oleh pemula maupun pemain akustik', 5000000, NULL, 'Tersedia', 10, '/images/products/1797048035_ibanez-m510dvs-a-style-mandolin.jfif', '2026-12-11 21:00:35', '2026-12-11 21:00:35'),
(40, 9, 'Eastman MD305 A-Style Mandolin', 'Mandolin bergaya A-style (berbentuk teardrop dengan f-hole) berbahan all-solid wood yang diukir secara manual (hand-carved) dan banyak direkomendasikan sebagai pilihan bernilai tinggi (value) di kelas pemula hingga menengah', 13900000, NULL, 'Tersedia', 3, '/images/products/1797048180_eastman-md305-a-style-mandolin.jfif', '2026-12-11 21:03:00', '2026-12-11 21:03:00'),
(41, 13, 'Jupiter JAS-500 / JAS-700 (Alto)', 'Merek asal Taiwan yang terkenal awet dan sering dipakai grup marching band maupun sekolah musik. Intonasi cukup presisi dan mekanik tombol kokoh.', 11000000, NULL, 'Tersedia', 10, '/images/products/1797048450_jupiter-jas-500-jas-700-alto.jfif', '2026-12-11 21:07:30', '2026-12-11 21:07:30'),
(42, 13, 'Yamaha YAS-280 (Alto) / YTS-280 (Tenor)', 'Standar emas untuk siswa musik. Bobot ringan, tombol ergonomis untuk tangan pemula, dan intonasi sangat stabil.', 22500000, 21000000, 'Tersedia', 6, '/images/products/1797048554_yamaha-yas-280-alto-yts-280-tenor.jfif', '2026-12-11 21:09:14', '2026-12-11 21:09:27'),
(43, 13, 'Yamaha YAS-480 (Alto)', 'Menggunakan neck bergaya seri profesional sehingga respon tiupan lebih lega dan suara lebih tebal. Cocok untuk tampil di panggung atau ujian tingkat lanjut.', 27800000, NULL, 'Tersedia', 2, '/images/products/1797048730_yamaha-yas-480-alto.jfif', '2026-12-11 21:12:10', '2026-12-11 21:12:10'),
(44, 7, 'Yamaha YTR-2330', 'Paling banyak direkomendasikan guru musik. Bobot seimbang tanpa penyangga berat di leadpipe, membuat tiupan terasa ringan untuk pemula.', 5000000, 4000000, 'Tersedia', 5, '/images/products/1797048820_yamaha-ytr-2330.jfif', '2026-12-11 21:13:40', '2026-12-11 21:13:40'),
(45, 9, 'Yamaha YTR-4335GII', 'Menggunakan bell berbahan gold brass yang menghasilkan karakter suara lebih hangat (warm) dan bulat untuk kebutuhan orkestra maupun big band.', 7500000, NULL, 'Tersedia', 7, '/images/products/1797048886_yamaha-ytr-4335gii.jfif', '2026-12-11 21:14:46', '2026-12-11 21:14:46'),
(46, 13, 'Yamaha YTR-8335 Xeno', 'Standar industri terompet orkestra dan jazz dunia. Konstruksi heavyweight menghasilkan proyeksi suara sangat bertenaga dan fokus di nada tinggi.', 65000000, 48000000, 'Tersedia', 4, '/images/products/1797049091_yamaha-ytr-8335-xeno.jfif', '2026-12-11 21:17:57', '2026-12-11 21:18:11');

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
('hddveq3dqQNHAWsErWsClnCEO42AVNKRe52LkYPd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic2RsTmNUejEwWjh2R1pNVzhmeHNqSEVIVjRqQXBib2tIQjBBOEZ5WSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC8/Y2F0ZWdvcnk9YnJhc3Mtd29vZHdpbmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1797646862),
('yUOJsjc3pU4fdCYsho4xhxJMa1VqdbkjpG2t4KFn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ3ljV2tDTzhzbWN2cEFTeXY3ZlBCemVRdGlnUG03cnplQm5QV1V2dSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC8/Y2F0ZWdvcnk9Z2l0YXItZWxla3RyaWsiO319', 1797049296);

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `alamat_kirim` text NOT NULL,
  `negara_wilayah` varchar(255) NOT NULL DEFAULT 'Indonesia',
  `provinsi` varchar(255) NOT NULL,
  `kurir` varchar(255) NOT NULL,
  `status_kirim` varchar(255) NOT NULL DEFAULT 'Diproses',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipments`
--

INSERT INTO `shipments` (`id`, `payment_id`, `alamat_kirim`, `negara_wilayah`, `provinsi`, `kurir`, `status_kirim`, `created_at`, `updated_at`) VALUES
(1, 1, 'Sukaraja, Cibinong, Bogor', 'Indonesia', 'Jawa Barat', 'JNE Reguler', 'Diproses', '2026-12-10 20:48:19', '2026-12-10 20:48:19'),
(2, 2, 'Sukaraja, Cibinong, Bogor', 'Indonesia', 'Jawa Barat', 'JNE Reguler', 'Diproses', '2026-12-10 21:20:39', '2026-12-10 21:20:39'),
(3, 3, 'Cikalong, Cidahu, Sukabumi', 'Indonesia', 'Jawa Barat', 'JNE Reguler', 'Diproses', '2026-12-10 22:48:44', '2026-12-10 22:48:44'),
(4, 4, 'Sukaraja, Cibinong, Bogor', 'Indonesia', 'Jawa Barat', 'JNE Reguler', 'Diproses', '2026-12-11 17:00:01', '2026-12-11 17:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `nama_belakang` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'pelanggan',
  `alamat` text DEFAULT NULL,
  `provinsi` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `nama_belakang`, `email`, `role`, `alamat`, `provinsi`, `no_telepon`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'M. Vieris', 'Aldira', 'mvierisaldiraa@gmail.com', 'admin', 'Studio MusicStore HQ, Cibinong', 'Jawa Barat', '0895605122548', NULL, '$2y$12$9QmbMgK24ytiz7.SJI9nlu1dVP5WbE0InqhlptIzM7DrC5L8AKibS', NULL, '2026-12-10 20:36:43', '2026-12-11 17:07:51'),
(2, 'Vieris', 'Aldira', 'pelanggan@musicstore.com', 'pelanggan', 'Sukmajaya, Depok', 'Jawa Barat', '08112500700', NULL, '$2y$12$Vh3vA6FuP/yfn3UNlyMCTOFMnc/z99kR.rQjGcyAwHEJIa7VkpJwC', NULL, '2026-12-10 20:36:44', '2026-12-10 20:36:44'),
(3, 'Bintang', 'R', 'mpskastrol01@gmail.com', 'pelanggan', 'Sukaraja, Cibinong, Bogor', 'Jawa Barat', '085863137406', NULL, '$2y$12$Tmfnj89ia410eX84arRIhOSXULIS6Nm7m4s/yktv4cIEtlPZzYJVu', NULL, '2026-12-10 20:43:24', '2026-12-10 20:43:24'),
(4, 'Yanah', 'Uswatul', 'yanahuswatulh@gmail.com', 'pelanggan', 'Cikalong, Cidahu, Sukabumi', 'Jawa Barat', '085878662433', NULL, '$2y$12$0SS/J0uiDTJop0hEfKG2huTC/xvHk5NWWUNn511E48YrANJ9GES/u', NULL, '2026-12-10 22:47:40', '2026-12-10 22:47:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_kode_transaksi_unique` (`kode_transaksi`),
  ADD KEY `payments_user_id_foreign` (`user_id`);

--
-- Indexes for table `payment_items`
--
ALTER TABLE `payment_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_items_payment_id_foreign` (`payment_id`),
  ADD KEY `payment_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipments_payment_id_foreign` (`payment_id`);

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
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payment_items`
--
ALTER TABLE `payment_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_items`
--
ALTER TABLE `payment_items`
  ADD CONSTRAINT `payment_items_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payment_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
