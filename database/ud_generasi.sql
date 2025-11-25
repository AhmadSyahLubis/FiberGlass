-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 03:40 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ud_generasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image`, `created_at`, `updated_at`) VALUES
(3, 'Peti Penyimpanan Ikan', 'Jaga kesegaran hasil tangkapan dengan peti penyimpanan ikan berkualitas tinggi, dirancang tahan lama dan berinsulasi optimal untuk menjaga suhu dingin ikan tetap stabil selama penyimpanan maupun pengiriman.', 'public/categories/GUsSM7ycbMnOCyQFy2GrSgBmSpYOV2HzD0acjDei.png', '2025-10-08 01:10:12', '2025-10-09 01:12:37'),
(4, 'Permainan Anak', 'Produk permainan anak dari fiberglass kami dirancang kuat, aman, dan tahan cuaca. Tersedia berbagai bentuk menarik seperti perosotan, ayunan, hingga jungkat-jungkit yang cocok untuk taman bermain, sekolah, dan area publik.', 'public/categories/QqzbypTDf3VKfCd7KtGbrKD43xcVUoBgeaXF9vp8.png', '2025-10-08 10:15:38', '2025-10-09 01:46:41'),
(5, 'Tong Sampah', 'Pilih solusi kebersihan praktis dengan koleksi tong sampah fiberglass berkualitas tinggi. Didesain kuat, tahan cuaca, dan tersedia dalam berbagai ukuran serta warna yang menunjang kebersihan di area publik.', 'public/categories/bd9by4z83pegGfdaTOltpm32cIahxqyZPP211zQk.png', '2025-10-08 23:27:10', '2025-10-09 01:49:48'),
(6, 'Bak Ikan', 'Temukan berbagai pilihan bak ikan fiberglass berkualitas tinggi yang kokoh, ringan, dan tahan lama. Dirancang khusus untuk budidaya ikan, penampungan air, serta kebutuhan industri dengan material higienis.', 'public/categories/DZHf25h5RAEZD5f3qqyg1pdFPp2XSMPC2paE3HS8.png', '2025-10-08 23:37:22', '2025-10-09 01:14:22'),
(7, 'Furniture', 'Tersedia berbagai furniture fiberglass berkualitas tinggi dengan desain modern, kuat, dan tahan lama. Cocok untuk kebutuhan rumah, restoran, maupun ruang publik yang mengutamakan keindahan dan kenyamanan.', 'public/categories/EqhBFJ1HoaxGaRe4A00roXr3dNl9G61fqQdEK8ft.png', '2025-10-08 23:49:12', '2025-10-09 03:14:31'),
(9, 'Peralatan', 'Menyediakan berbagai peralatan fiberglass berkualitas dengan desain fungsional, ringan, dan tahan lama. Cocok untuk kebutuhan rumah tangga, industri, maupun komersial dengan material anti karat.', 'public/categories/ANe3HHv8R4pqpkiQjW5iUCuZYaEtS4rYyNSApxUM.png', '2025-10-09 01:09:00', '2025-10-09 01:10:24'),
(10, 'Konstruksi', 'Produk fiberglass dalam kategori Konstruksi dirancang untuk memenuhi kebutuhan infrastruktur modern yang menuntut kekuatan, ketahanan, dan efisiensi. Fiberglass menjadi pilihan utama karena sifatnya yang tahan korosi dan memiliki daya tahan tinggi.', 'public/categories/HPilQpDmkD861hHsU4vZ5EgzEripUGH2Rkzlk8yH.png', '2025-10-09 01:34:53', '2025-10-09 01:35:49'),
(11, 'Industri', 'Kategori industri fiberglass mencakup berbagai produk tahan korosi seperti tangki kimia, pipa, dan ducting ventilasi. Cocok untuk lingkungan pabrik dan industri yang memerlukan material kuat, awet, serta ringan.', 'public/categories/Z545eA8PcitH4GvaYTFhmYPQf62YQgEazfl0pPTm.png', '2025-10-09 01:42:08', '2025-10-09 01:42:08');

-- --------------------------------------------------------

--
-- Table structure for table `category_menu`
--

CREATE TABLE `category_menu` (
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_menu`
--

INSERT INTO `category_menu` (`category_id`, `menu_id`) VALUES
(3, 1),
(3, 2),
(3, 4),
(4, 5),
(4, 6),
(4, 7),
(4, 8),
(5, 9),
(5, 10),
(5, 11),
(6, 12),
(6, 13),
(6, 14),
(6, 15),
(6, 16),
(7, 17),
(9, 18),
(10, 19),
(11, 20),
(3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `description`, `specifications`, `image`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'Cool Box 1 Ruang Kapasitas 500 Kg', 'Cool Box berkapasitas besar ini menjaga suhu tetap dingin lebih lama. Terbuat dari bahan plastik tebal berkualitas, tahan lama, mudah dibersihkan, dan ideal untuk menyimpan makanan serta minuman saat bepergian.', '{\"Panjang\":\"135 cm\",\"Lebar\":\"105 cm\",\"Tinggi\":\"110 cm\",\"Ketebalan\":\"5 cm\",\"Warna\":\"Biru\"}', 'public/menus/tHG6N7DVL64ZTNtQkfQCPC7q6sVOVeIaIpfCjpiR.jpg', 6000000, 5, '2025-10-08 02:04:30', '2025-11-13 01:31:51'),
(2, 'Cool Box 2 Ruang Kapasitas 1 ton', 'Cool Box berkapasitas besar ini menjaga suhu tetap dingin lebih lama. Terbuat dari bahan plastik tebal berkualitas, tahan lama, mudah dibersihkan, dan ideal untuk menyimpan makanan serta minuman saat bepergian.', '{\"Panjang\":\"185 cm\",\"Lebar\":\"128 cm\",\"Tinggi\":\"95 cm\",\"Ketebalan\":\"5 cm - 10 cm\",\"Warna\":\"Orange\"}', 'public/menus/ze3wsSaaSFQk5CxgMwQ0S5PxpAa0p2lrS4oNat86.jpg', 7500000, 5, '2025-10-08 09:49:58', '2025-11-13 01:33:59'),
(3, 'Cool Box 2 Ruang Kapasitas 1.5 ton', 'Cool Box berkapasitas besar ini menjaga suhu tetap dingin lebih lama. Terbuat dari bahan plastik tebal berkualitas, tahan lama, mudah dibersihkan, dan ideal untuk menyimpan makanan serta minuman saat bepergian', '{\"Panjang\":\"185 cm\",\"Lebar\":\"128 cm\",\"Tinggi\":\"130 cm\",\"Ketebalan\":\"5 cm - 10 cm\",\"Warna\":\"Biru\"}', 'public/menus/4daU5g5xe5LeogYiTtJltQkYjOxAzS1yfSb47t3X.jpg', 8500000, 5, '2025-10-08 10:09:27', '2025-11-13 01:35:15'),
(4, 'Cool Box 2 Ruang Kapasitas 2 ton', 'Cool Box berkapasitas besar ini menjaga suhu tetap dingin lebih lama. Terbuat dari bahan plastik tebal berkualitas, tahan lama, mudah dibersihkan, dan ideal untuk menyimpan makanan serta minuman saat bepergian', '{\"Panjang\":\"214 cm\",\"Lebar\":\"138 cm\",\"Tinggi\":\"130 cm\",\"Ketebalan\":\"5 cm - 10 cm\",\"Warna\":\"Biru\"}', 'public/menus/odtwgcCqw7PMfC7vAgLX1Ch8YSo2ztaBBqaR9EdI.jpg', 9500000, 5, '2025-10-08 10:12:59', '2025-11-13 01:36:00'),
(5, 'Seluncuran Kecil', 'Seluncuran kecil dari fiberglass ini dirancang aman dan ringan untuk anak-anak. Permukaannya halus, mudah dibersihkan, serta tahan cuaca. Cocok digunakan di taman bermain, halaman rumah, atau area edukasi anak.', '{\"Panjang\":\"150 cm\",\"Lebar\":\"43 cm\",\"Ketebalan\":\"3 mm - 5 mm\",\"Warna\":\"Biru\"}', 'public/menus/G6gDf23NVyJ8K8m149rnmW7OafrvnyFRH3aDqzrO.jpg', 600000, 5, '2025-10-08 10:17:12', '2025-11-13 01:36:39'),
(6, 'Seluncuran Besar', 'Seluncuran besar fiberglass ini kuat, halus, dan tahan cuaca. Dirancang untuk kenyamanan dan keamanan anak-anak, cocok digunakan di taman bermain, sekolah, atau area rekreasi dengan perawatan mudah dan daya tahan tinggi.', '{\"Panjang\":\"250 cm\",\"Lebar\":\"43 cm\",\"Ketebalan\":\"3 - 5 mm\",\"Warna\":\"Orange\"}', 'public/menus/LKoWbj7QoYl9rXMu1ff90bVAbnJ9OrspJc8WgURi.jpg', 700000, 5, '2025-10-09 02:00:45', '2025-11-13 01:37:07'),
(7, 'Seluncuran Spiral', 'Seluncuran spiral fiberglass dirancang dengan bentuk melingkar yang menarik, kuat, dan aman digunakan. Cocok untuk taman bermain anak-anak, taman wisata, maupun kolam renang, tahan cuaca, serta mudah dipasang.', '{\"Panjang\":\"215 cm\",\"Lebar\":\"70 cm\",\"Ketebalan\":\"4 mm - 5 mm\",\"Warna\":\"Kuning\"}', 'public/menus/zvnLYZJC7vX3QE1B1nOX4c5ckiHe6vCLSy4E9uQq.jpg', 3900000, 5, '2025-10-09 03:43:44', '2025-11-13 02:00:05'),
(8, 'Terowongan', 'Terowongan fiberglass memiliki desain kokoh dan ringan, cocok untuk area bermain anak maupun wahana edukasi. Tahan terhadap cuaca dan korosi, mudah dipasang, serta memberikan pengalaman bermain yang aman dan menyenangkan.', '{\"Panjang\":\"195 cm\",\"Lebar\":\"100 cm\",\"Tinggi\":\"100 cm\",\"Diameter\":\"60 cm\",\"Ketebalan\":\"4 mm - 6 mm\",\"Warna\":\"Kuning\"}', 'public/menus/uhvtzplop8qpnzzi134XttUqArlLgjs5RVFqcZ6N.jpg', 2200000, 5, '2025-10-09 03:45:55', '2025-11-13 02:01:43'),
(9, 'Tong Sampah Oval', 'Tong sampah oval fiberglass memiliki desain elegan dan tahan lama. Cocok untuk area publik, taman, maupun perkantoran. Anti karat, mudah dibersihkan, serta tersedia dalam berbagai warna menarik dan ukuran.', '{\"Tinggi\":\"60 cm\",\"Panjang\":\"30 cm\",\"Ketebalan\":\"2 mm - 3 mm\",\"Warna\":\"Kuning\"}', 'public/menus/xQCnQ6A2x2yMy3o7WOVxR2PedIaIKISLcHYeB2IW.jpg', 3000000, 5, '2025-10-09 03:47:26', '2025-11-13 02:03:06'),
(10, 'Tong Sampah Bulat 50 Liter', 'Tong sampah bulat fiberglass didesain kuat, ringan, dan tahan cuaca. Ideal untuk lingkungan luar maupun dalam ruangan, mudah dibersihkan, anti karat, serta tersedia dalam berbagai pilihan warna menarik.', '{\"Tinggi\":\"40 cm\",\"Diameter\":\"40 cm\",\"Ketebalan\":\"2 mm - 3 mm\",\"Warna\":\"Merah dan Biru\"}', 'public/menus/n9p4kQ521LztB6UQCXx8siCTS0SHNPZiP1KxPCo7.jpg', 350000, 5, '2025-10-09 03:49:27', '2025-11-13 02:03:47'),
(11, 'Tong Sampah 500 Liter Roda', 'Tong sampah fiberglass berkapasitas 500 liter dilengkapi roda kokoh untuk memudahkan mobilitas. Tahan benturan, anti karat, dan ideal digunakan di area industri, perumahan, maupun fasilitas umum berskala besar.', '{\"Panjang\":\"124 cm\",\"Lebar\":\"63 cm\",\"Tinggi\":\"100 cm\",\"Ketebalan\":\"2 mm - 3 mm\",\"Warna\":\"Merah\"}', 'public/menus/2xMyDt4A9WRV9bkmzftqkUfe5KbotVfh1ynAQlM3.jpg', 1900000, 5, '2025-10-09 03:52:56', '2025-11-13 02:20:26'),
(12, 'Bak Ikan 1', 'Bak ikan fiberglass dirancang kuat, tahan bocor, dan awet digunakan. Cocok untuk budidaya ikan air tawar maupun laut, mudah dibersihkan, ringan, serta tahan terhadap sinar matahari dan cuaca ekstrem.', '{\"Panjang\":\"160 cm\",\"Lebar\":\"80 cm\",\"Tinggi\":\"60 cm\",\"Ketebalan\":\"3 mm - 5 mm\",\"Warna\":\"Biru\"}', 'public/menus/3YC7gJ8uqS2HkmkWKakcEKXVrLXaHkwo9qBoudLP.jpg', 1400000, 5, '2025-10-09 04:00:14', '2025-11-13 02:21:11'),
(13, 'Bak Ikan 2', 'Bak ikan fiberglass memiliki struktur kuat, tahan lama, dan tidak berkarat. Cocok untuk budidaya ikan skala kecil maupun besar, mudah dipindahkan, tahan cuaca ekstrem, serta aman bagi lingkungan perairan.', '{\"Panjang\":\"135 cm\",\"Lebar\":\"80 cm\",\"Tinggi\":\"40 cm\",\"Ketebalan\":\"3 mm - 5 mm\",\"Warna\":\"Biru\"}', 'public/menus/jkBVZxgw6vPjAPOcUruBOwygQEpdOZidrlcLojFo.jpg', 1000000, 5, '2025-10-09 04:01:25', '2025-11-13 02:21:56'),
(14, 'Bak Ikan 3', 'Dirancang untuk efisiensi budidaya, bak ikan fiberglass ringan, kedap air, dan mudah dirawat. Materialnya tidak beracun, menjaga kualitas air tetap stabil, ideal untuk tambak, kolam hias, maupun hatchery.', '{\"Panjang\":\"150 cm\",\"Lebar\":\"100 cm\",\"Tinggi\":\"50 cm\",\"Ketebalan\":\"3 mm - 5 mm\",\"Warna\":\"Biru\"}', 'public/menus/8arMCdyFAJuFa3HstfXUdOOsHzuTy8Rcyx139faC.jpg', 1600000, 5, '2025-10-09 04:02:05', '2025-11-13 02:22:53'),
(15, 'Bak Ikan 4', 'Bak ikan fiberglass hadir dengan desain modern dan beragam ukuran. Cocok untuk budidaya, pameran ikan, atau kolam hobi. Kuat, tahan panas, dan mudah dibersihkan tanpa memerlukan perawatan rumit.', '{\"Panjang\":\"170 cm\",\"Lebar\":\"70 cm\",\"Tinggi\":\"50 cm\",\"Ketebalan\":\"3 mm - 5 mm\",\"Warna\":\"Biru\"}', 'public/menus/tcGI0hCDhP13i0eseo7MNjLnAkjDIMAjD0OXfFB7.jpg', 1300000, 5, '2025-10-09 04:02:53', '2025-11-13 02:23:32'),
(16, 'Bak Ikan 5', 'Bak ikan fiberglass dibuat dari bahan berkualitas tinggi, ringan namun kuat. Cocok untuk berbagai jenis ikan, mudah dipindahkan, tidak mudah retak, serta tahan terhadap air asin dan sinar matahari.', '{\"Panjang\":\"200 cm\",\"Lebar\":\"100 cm\",\"Tinggi\":\"50 cm\",\"Ketebalan\":\"3 mm - 5 mm\",\"Warna\":\"Biru\"}', 'public/menus/ZOcGDXvSwmdjt0QMLYT053eyeJ42EEQlYInRZMKf.jpg', 1900000, 5, '2025-10-09 04:03:45', '2025-11-13 02:24:09'),
(17, 'Meja Restoran', 'Meja restoran fiberglass memiliki permukaan halus, kuat, dan tahan panas. Cocok untuk penggunaan indoor maupun outdoor, mudah dibersihkan, tidak mudah pudar, serta memberikan tampilan modern dan profesional pada ruangan.', '{\"Diameter\":\"140 cm\",\"Ketebalan\":\"15 mm\",\"Warna\":\"Merah\",\"Bentuk\":\"Bulat\"}', 'public/menus/GsNpl9Jl2G3fn7DNYvXlNO418GfagEfv29REhbyc.jpg', 1400000, 5, '2025-10-09 04:04:45', '2025-11-13 02:24:45'),
(18, 'Talam Restoran', 'Talam restoran fiberglass ringan, kuat, dan tahan pecah. Cocok untuk penggunaan harian di restoran, kafe, maupun kantin. Permukaannya mudah dibersihkan, tidak menyerap bau, dan tahan terhadap panas makanan.', '{\"Ketebalan\":\"3 mm - 4 mm\",\"Warna\":\"Merah\"}', 'public/menus/Kv4UAnDWTXGm5uws3J5kJbUSwevy7Wl8I3hYJ7zK.jpg', 140000, 5, '2025-10-09 04:05:53', '2025-11-13 02:25:15'),
(19, 'Tangki Air', 'Tangki air fiberglass dirancang kuat, anti bocor, dan tahan korosi. Cocok untuk penyimpanan air bersih di rumah, gedung, maupun industri, dengan material ringan, awet, serta tahan terhadap cuaca ekstrem.', '{\"Cakupan\":\"1000 Liter\",\"Tinggi\":\"110 cm\",\"Lebar\":\"140 cm\",\"Warna\":\"Biru\"}', 'public/menus/f5CIVRyfIw4o8ZiJZ7evpWs9e4ycfQ8QifGPyvLB.png', 1800000, 5, '2025-10-09 04:08:37', '2025-11-13 02:27:04'),
(20, 'Tangki IBC 1000 Liter', 'Tangki IBC 1000 liter terbuat dari HDPE kuat dengan rangka besi galvanis. Cocok untuk menyimpan air, bahan kimia, dan cairan industri. Dilengkapi katup pembuangan dan tutup rapat, aman serta tahan lama.', '{\"Tinggi\":\"1,2 m\",\"Lebar\":\"1 m\",\"Diameter\":\"1,6 m\",\"Warna\":\"Abu Abu\"}', 'public/menus/v1lEju060Iqu3F6zTBUn85iKHPObLt4xPk7Zuu5J.png', 3200000, 2, '2025-10-09 04:11:05', '2025-11-13 02:26:36');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_03_11_150706_create_categories_table', 1),
(6, '2022_03_11_150725_create_menus_table', 1),
(7, '2022_03_11_150736_create_tables_table', 1),
(8, '2022_03_11_150750_create_reservations_table', 1),
(9, '2022_03_16_135424_create_category_menu_table', 1),
(10, '2025_10_10_090921_add_specifications_to_menus_table', 2),
(11, '2025_10_12_083820_add_stock_to_menus_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '2025-10-06 06:06:58', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'X3cTqJKJ7FsxRLrlsLThxUiOlR6cgfRGzQHxTLkwzkmffwa8U7xN8nfbqGrk', '2025-10-06 06:06:58', '2025-10-06 06:06:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_menu`
--
ALTER TABLE `category_menu`
  ADD KEY `category_menu_category_id_foreign` (`category_id`),
  ADD KEY `category_menu_menu_id_foreign` (`menu_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `category_menu`
--
ALTER TABLE `category_menu`
  ADD CONSTRAINT `category_menu_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `category_menu_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
