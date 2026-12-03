-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 07:28 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `berkah_jaya`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `judul`, `slug`, `ringkasan`, `isi`, `gambar`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Belanja Sembako Lebih Praktis dengan Pemesanan WhatsApp', 'belanja-sembako-lebih-praktis-dengan-pemesanan-whatsapp', 'Kini, memenuhi kebutuhan sembako sehari-hari menjadi lebih mudah.', 'Kini, memenuhi kebutuhan sembako sehari-hari menjadi lebih mudah. Pelanggan Berkah Jaya dapat menghubungi kami melalui WhatsApp untuk menanyakan ketersediaan barang dan melakukan pemesanan. Layanan ini membantu pelanggan berbelanja tanpa harus datang langsung ke toko untuk sekadar menanyakan produk.', '20261203140055_sW3kzMow.png', 'published', '2026-11-30 04:58:39', '2026-12-03 04:58:39', '2026-12-03 07:00:55'),
(2, 'Mengapa Penting Memeriksa Tanggal Kedaluwarsa Produk?', 'mengapa-penting-memeriksa-tanggal-kedaluwarsa-produk', 'Sebelum membeli produk kebutuhan sehari-hari, jangan lupa memeriksa tanggal kedaluwarsanya.', 'Sebelum membeli produk kebutuhan sehari-hari, jangan lupa memeriksa tanggal kedaluwarsanya. Pastikan kemasan masih dalam kondisi baik dan informasi produk dapat terbaca dengan jelas. Kebiasaan sederhana ini membantu konsumen memilih produk yang sesuai dan menjaga keamanan pangan keluarga.', '20261203135448_Q8gXniDK.png', 'published', '2026-12-01 04:58:39', '2026-12-03 04:58:39', '2026-12-03 06:54:48'),
(3, 'Tips Belanja Hemat untuk Kebutuhan Bulanan', 'tips-belanja-hemat-untuk-kebutuhan-bulanan', 'Belanja kebutuhan bulanan akan lebih hemat jika dilakukan dengan perencanaan.', 'Belanja kebutuhan bulanan akan lebih hemat jika dilakukan dengan perencanaan. Buat daftar barang yang benar-benar dibutuhkan, tentukan anggaran belanja, dan bandingkan harga sebelum membeli. \r\nCara sederhana ini membantu menghindari pembelian berlebihan dan mengatur pengeluaran rumah tangga.', '20261203134958_YKKU8ipX.png', 'published', '2026-12-02 04:58:39', '2026-12-03 04:58:39', '2026-12-03 06:49:58'),
(4, 'Selamat Datang di Website Toko Sembako Berkah Jaya', 'selamat-datang-di-website-toko-sembako-berkah-jaya-2', 'Kini kebutuhan harian keluarga Anda bisa dilihat lebih mudah lewat website resmi Berkah Jaya.', 'Toko Sembako Berkah Jaya dengan bangga menghadirkan website resmi untuk memudahkan pelanggan mengenal toko kami.\r\n\r\nDi sini Anda dapat melihat daftar produk beserta harga dan ketersediaan stok, membaca kabar terbaru dari toko, serta menghubungi kami dengan mudah melalui WhatsApp maupun formulir kontak.\r\n\r\nTerima kasih telah menjadi bagian dari keluarga besar Berkah Jaya.', '20261203133923_feFl8Ili.png', 'published', '2026-11-30 05:18:30', '2026-12-03 05:18:30', '2026-12-03 06:39:23'),
(5, 'Tips Menyimpan Beras agar Tetap Awet dan Bebas Kutu', 'tips-menyimpan-beras-agar-tetap-awet-dan-bebas-kutu-2', 'Beberapa cara sederhana menjaga kualitas beras di rumah selama berbulan-bulan.', 'Beras yang disimpan dengan benar dapat bertahan lama tanpa berkutu. Simpan beras di wadah tertutup rapat yang bersih dan kering, jauhkan dari tempat lembap, serta hindari menumpuk beras lama dengan beras baru.\r\n\r\nAnda juga dapat menaruh beberapa siung bawang putih kering atau daun salam di dalam wadah untuk membantu mengurangi kutu. Periksa kondisi beras secara berkala agar kualitasnya tetap terjaga.', '20261203134033_vUERqDw3.jpg', 'published', '2026-12-01 05:18:30', '2026-12-03 05:18:30', '2026-12-03 06:40:33'),
(6, 'Jam Buka dan Layanan Pemesanan via WhatsApp', 'jam-buka-dan-layanan-pemesanan-via-whatsapp-2', 'Berkah Jaya buka setiap hari dan siap melayani pertanyaan Anda lewat WhatsApp.', 'Toko Sembako Berkah Jaya buka setiap hari, pukul 06.00–22.00. Anda dapat langsung berkunjung ke toko atau menghubungi kami melalui WhatsApp untuk menanyakan harga dan ketersediaan barang.\r\n\r\nKami berusaha melayani setiap pelanggan dengan ramah dan memberikan informasi harga yang jelas.', '20261203134358_9nFdmcP6.png', 'published', '2026-12-02 05:18:30', '2026-12-03 05:18:30', '2026-12-03 06:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `company_profiles`
--

CREATE TABLE `company_profiles` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_usaha` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_buka` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `maps_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_profiles`
--

INSERT INTO `company_profiles` (`id`, `nama_usaha`, `tagline`, `deskripsi`, `visi`, `misi`, `alamat`, `telepon`, `whatsapp`, `email`, `jam_buka`, `maps_url`, `created_at`, `updated_at`) VALUES
(1, 'Toko Sembako Berkah Jaya', 'Kebutuhan Harian Anda, Harga Bersahabat.', 'Toko Sembako Berkah Jaya menyediakan berbagai kebutuhan pokok sehari-hari, mulai dari beras, minyak goreng, gula, tepung, hingga kebutuhan rumah tangga lainnya.\n\nKami berkomitmen menghadirkan produk yang berkualitas, harga yang terjangkau, dan pelayanan yang ramah untuk membantu memenuhi kebutuhan harian keluarga Anda.', 'Menjadi toko sembako yang dipercaya pelanggan dalam memenuhi kebutuhan pokok sehari-hari.', 'Menyediakan kebutuhan pokok, memberikan informasi harga yang jelas, serta mengutamakan pelayanan yang ramah.', 'Pekalongan, Jawa Tengah 51153', '0813 3197 5107', '6281331975107', 'berkahjaya12345678@gmail.com', '06.00–22.00', 'https://www.google.com/maps/place/TOKO+BERKAH+JAYA+dan+Konter+Raobecmen/@-6.8548676,109.6297122,15.48z/data=!4m6!3m5!1s0x2e7026398a826513:0x522017c49b9fe2a!8m2!3d-6.8624199!4d109.6298646!16s%2Fg%2F11f0whs7kr', '2026-12-03 04:58:39', '2026-12-03 04:58:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `judul`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Tampak Depan Toko', 'Tampilan depan Toko Sembako Berkah Jaya.', 'tampak-depan.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(2, 'Interior Toko', 'Rak-rak berisi aneka kebutuhan pokok dan harian.', '20261203133109_bRJfYxoW.jpg', '2026-12-03 04:58:39', '2026-12-03 06:31:09'),
(3, 'Pelayanan Ramah', 'Melayani pelanggan dengan ramah setiap hari.', '20261203133038_V6DTNPtC.jpg', '2026-12-03 04:58:39', '2026-12-03 06:30:38'),
(4, 'Selamat Datang di Website Toko Sembako Berkah Jaya', 'hgggghggggggggggggghhhhhhhhhhhhhh', '20261203132436_n6M1nTO2.jpg', '2026-12-03 05:31:53', '2026-12-03 06:24:36');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `nama`, `email`, `telepon`, `subjek`, `pesan`, `dibaca`, `created_at`, `updated_at`) VALUES
(1, 'Faiz Yusuf Saputra', 'faizyusufsaputra06@gmail.com', '9090900000', 'Kritik dan Saran', 'harga mahal pelawan tidak ramah', 0, '2026-12-03 07:09:55', '2026-12-03 07:09:55');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_09_182754_create_products_table', 1),
(5, '2026_12_02_000001_create_company_profiles_table', 1),
(6, '2026_12_02_000002_create_articles_table', 1),
(7, '2026_12_02_000003_create_galleries_table', 1),
(8, '2026_12_02_000004_create_messages_table', 1),
(9, '2026_12_02_000005_create_orders_table', 1),
(10, '2026_12_02_000006_create_order_items_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_pesanan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pembeli` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `metode_pengambilan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_pembayaran` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `total_harga` decimal(14,2) NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `kode_pesanan`, `nama_pembeli`, `telepon`, `alamat`, `metode_pengambilan`, `metode_pembayaran`, `catatan`, `total_harga`, `status`, `created_at`, `updated_at`) VALUES
(1, 'BJ-20261203-NFP0', 'Faiz Yusuf Saputra', '9090900000', NULL, 'ambil_di_toko', 'transfer', NULL, 180000.00, 'selesai', '2026-12-03 06:05:43', '2026-12-03 07:11:03');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `qty` int UNSIGNED NOT NULL,
  `satuan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `nama_produk`, `harga`, `qty`, `satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'Minyak Goreng', 15000.00, 12, 'liter', 180000.00, '2026-12-03 06:05:43', '2026-12-03 06:05:43');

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `kategori`, `harga`, `stok`, `satuan`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(5, 'Beras Premium', 'Beras', 120000.00, 50, 'kg', 'Beras premium berkualitas tinggi, cocok untuk konsumsi sehari-hari.', 'beras_premium.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(6, 'Minyak Goreng', 'Minyak', 18000.00, 88, 'liter', 'Minyak goreng berkualitas tinggi, cocok untuk memasak berbagai hidangan.', 'minyak_goreng.jpg', '2026-12-03 04:58:39', '2026-12-03 07:07:27'),
(7, 'Gula Pasir', 'Gula', 19000.00, 80, 'kg', 'Gula pasir berkualitas tinggi, cocok untuk kebutuhan rumah tangga.', 'gula_pasir.jpg', '2026-12-03 04:58:39', '2026-12-03 07:07:51'),
(8, 'Tepung Terigu', 'Tepung', 12000.00, 40, 'kg', 'Tepung terigu untuk membuat kue dan aneka makanan.', 'tepung_terigu.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(9, 'Telur Ayam', 'Telur', 30000.00, 25, 'kg', 'Telur ayam untuk kebutuhan memasak sehari-hari.', 'telur_ayam.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(10, 'Mi Instan', 'Makanan', 3500.00, 100, 'bungkus', 'Mi instan praktis untuk makanan sehari-hari.', 'mi_instan.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(11, 'Kopi Bubuk', 'Minuman', 12000.00, 30, 'bungkus', 'Kopi bubuk untuk minuman hangat.', 'kopi_bubuk.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(12, 'Teh Celup', 'Minuman', 8000.00, 35, 'kotak', 'Teh celup untuk minuman sehari-hari.', 'teh_celup.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(13, 'Sabun Mandi', 'Perawatan', 5000.00, 40, 'batang', 'Sabun mandi untuk menjaga kebersihan tubuh.', 'sabun_mandi.jpg', '2026-12-03 04:58:39', '2026-12-03 04:58:39'),
(14, 'Rinso 1,8 kg', 'Kebutuhan Rumah', 10000.00, 53, 'bungkus', 'Deterjen untuk mencuci pakaian.', 'deterjen.jpg', '2026-12-03 04:58:39', '2026-12-03 07:06:18');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ENj7NWHSLSfBigqWsvdCfn7rCRqHFnsRfZz3r7Xu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ2c254NlUySFJLTlUyU3BkQ291QnRWM090VThHS1FGaWh6c0hSaklKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796275311),
('eNjNLLNpneAGpQVI6bPvbBLxjd50k9bCae3lE5Pa', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ6cW1XTHNNYVJvMXlqUmZOVVA4Z0lmRTZqV0tVWXdseGJCeWZGVWFjIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1796275481),
('lCJEBVCws7GMimCWMinm3xgzHIN3b8xWTezzMRXc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI3cWpOWlRxMXZqaEMyc3dWUXc1elc2NE42OTRMallNUGdKUXAzSUtWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796274081),
('lN8K2TZhHNMG5YhxjDp6CvRbvzJdw0SJuexBWQxp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJwZHhuSHY3dk5BZkFyRG9uaXFhMDNXMUloVG5LZ2tGaTdUWEVSS0V6IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9sYXBvcmFuXC9wcm9kdWsiLCJyb3V0ZSI6ImFkbWluLmxhcG9yYW4ucHJvZHVrIn0sImFkbWluX2lkIjo2fQ==', 1796282163);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(6, 'Admin Berkah Jaya', 'berkahjaya@admin.test', NULL, '$2y$12$JbLgibPuTk2abRcWn1zF3OAZHHgQWKKMU0t7hHeTRZWIy92GEP0m.', NULL, '2026-12-03 05:18:30', '2026-12-03 05:18:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`);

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
-- Indexes for table `company_profiles`
--
ALTER TABLE `company_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_kode_pesanan_unique` (`kode_pesanan`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `company_profiles`
--
ALTER TABLE `company_profiles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
