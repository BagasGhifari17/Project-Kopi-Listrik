-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 01:44 PM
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
-- Database: `kopihalilintar`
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
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gmaps_link` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `category`, `whatsapp_number`, `address`, `gmaps_link`, `created_at`, `updated_at`) VALUES
(3, 'Alif', 'Situbondo', '085859825338', 'Di Sekitar Bank BCA Situbondo', 'https://maps.app.goo.gl/HLZ1ABg4GmFRti3r8', '2025-11-29 01:03:15', '2025-11-29 03:03:05'),
(4, 'Aris', 'Situbondo', '085732801788', 'Disekitar Polisi Militer Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:04:21', '2025-11-29 03:15:02'),
(5, 'Dani', 'Situbondo', '083849343641', 'Disekitar Kodim Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:05:04', '2025-11-29 03:15:10'),
(6, 'Zakky', 'Situbondo', '08980558432', 'Disekitar Telkom Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:05:40', '2025-11-29 03:15:18'),
(7, 'Farouq', 'Situbondo', '081246089973', 'Disekitar Kejaksaan Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:06:32', '2025-11-29 03:15:26'),
(8, 'Febry', 'Situbondo', '083147960894', 'Disekitar Mie Gacoan Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:07:33', '2025-11-29 03:15:35'),
(9, 'Mahrus', 'Situbondo', '083149626610', 'Diskitar Stadion Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:08:02', '2025-11-29 03:15:43'),
(10, 'Wahyu', 'Situbondo', '0895421863420', 'Disekitar Wijaya Kusuma Situbondo', 'https://maps.app.goo.gl/5kcVu38Sw57Ckyca6', '2025-11-29 03:08:33', '2025-11-29 03:15:58'),
(11, 'Afi', 'Bondowoso', '088991776771', 'Disekitaran SMA 2 Bondowoso', 'https://maps.app.goo.gl/p1MGNoYPiGVcbPWW7', '2025-11-29 04:02:42', '2025-11-29 04:02:42'),
(12, 'Habib', 'Bondowoso', '081332738620', 'Disekitar Tamansari Bonodowoso', 'https://maps.app.goo.gl/bNgTgfTFCBEoZhGE6', '2025-11-29 04:04:54', '2025-11-29 04:04:54'),
(13, 'Edy', 'Bondowoso', '082336046960', 'Disekitar Nangkaan Bondowoso', 'https://maps.app.goo.gl/UAvw7pQJEpWMKacE8', '2025-11-29 04:05:45', '2025-11-29 04:05:45'),
(14, 'Fyan', 'Bondowoso', '081232222256', 'Disekitar Pecinan Bondowoso', 'https://maps.app.goo.gl/D9fzWo3hqJ4gRWEU9', '2025-11-29 04:06:34', '2025-11-29 04:06:34'),
(15, 'Ryan', 'Bondowoso', '088219585587', 'Disekitar Pasar Induk Bondowoso', 'https://maps.app.goo.gl/D9fzWo3hqJ4gRWEU9', '2025-11-29 04:07:17', '2025-11-29 04:07:17'),
(16, 'Dany', 'Bondowoso', '082232013007', 'Disekitar Alun-alun Bondowoso', 'https://maps.app.goo.gl/Rn4FQjZekkfDmUxW6', '2025-11-29 04:07:49', '2025-11-29 04:08:51'),
(17, 'Noval', 'Bondowoso', '085648188182', 'Jl. Re Martadinata 72', 'https://maps.app.goo.gl/SZxEU6PoqwUNdG1UA', '2025-11-29 04:08:23', '2025-11-29 04:08:23');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `price` int(11) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `product_name`, `category`, `description`, `price`, `photo_path`, `created_at`, `updated_at`) VALUES
(2, 'Kopi Americano', 'Kopi Hitam', 'Level Kopi = Sedang,\r\nRasa = Asam', 8000, 'menu_photos/jw4ntN30nOGZmrbp93UCaNzAZSB4v1V32GBiQVWJ.png', '2025-11-28 09:53:52', '2025-11-29 01:59:02'),
(4, 'Kopi Hitam Arabika', 'Kopi Hitam', 'Level Kopi = Sedang,\r\nRasa = Asam', 8000, 'menu_photos/gFX9I2vozAbiAGeC5SZBRUiPbXpASC7sMINEOX7Q.png', '2025-11-29 01:47:52', '2025-11-29 01:59:13'),
(5, 'Kopi Hitam Robusta', 'Kopi Hitam', 'Level Kopi = Sedang,\r\nRasa = Pahit', 8000, 'menu_photos/xTdOl1DgnGmCMWbdCNeV7FvOqwzEPIcq8u6XaBzz.png', '2025-11-29 01:48:44', '2025-11-29 01:59:21'),
(6, 'Kopi Hitam listrik', 'Kopi Hitam', 'Level Kopi = Sedang, \r\nRasa = Pahit + Asam', 10000, 'menu_photos/R9laOr3nORoZJ3gDK1CLUzWCtrm9wHZyp5UDP8vj.png', '2025-11-29 01:49:46', '2025-11-29 01:59:29'),
(7, 'Kopi Susu Gula Aren', 'Kopi Susu', 'Level Kopi = Sedang', 10000, 'menu_photos/8wXGdYWXwqFGGxTfTDHNMRZJBIo6y0Iay4iyP53x.png', '2025-11-29 02:01:58', '2025-11-29 02:01:58'),
(8, 'Kopi Susu Klasik', 'Kopi Susu', 'Level Kopi = Sedang', 10000, 'menu_photos/k8KNFmd2Dagqst4LXROx8uKmCXZ1ag88zsnRkacx.png', '2025-11-29 02:02:39', '2025-11-29 02:02:39'),
(9, 'Kopi Susu Butterscotch', 'Kopi Susu', 'Level Kopi = Lembut', 12000, 'menu_photos/jfIOKSfuaYQkusMGkFOXvyjcdB7UH0oyLnV9JGgq.png', '2025-11-29 02:03:22', '2025-11-29 02:03:22'),
(10, 'Kopi Susu Vanilla', 'Kopi Susu', 'Level Kopi = Sedang', 12000, 'menu_photos/82Md4EG3hFWgPRcDABNRILEyBzWrjTWGupN3a0tY.png', '2025-11-29 02:03:52', '2025-11-29 02:03:52'),
(11, 'Kopi Susu Listrik', 'Kopi Susu', 'Level Kopi = Kuat', 14000, 'menu_photos/O3r7FDAk2zepbGiK9BzpDIry1fQSLsX3FMxe54Nu.png', '2025-11-29 02:04:19', '2025-11-29 02:04:19'),
(12, 'Kopi Susu Durian', 'Kopi Susu', 'Level Kopi = Sedang', 10000, 'menu_photos/PhES800lT53N46KQR1maxkgHUMo8OPEeFsa1xqlj.png', '2025-11-29 02:04:53', '2025-11-29 02:04:53'),
(13, 'Kopi Susu Caramel', 'Kopi Susu', 'Level Kopi = Sedang', 12000, 'menu_photos/B6cUD6WpozlJPxXHYsb3wg0ahqKWu0OctcZqdqN0.png', '2025-11-29 02:05:22', '2025-11-29 02:05:22'),
(14, 'Level Kopi Coconut', 'Kopi Susu', 'Level Kopi = Sedang', 12000, 'menu_photos/qa37KRs7noNaqcfots4iSqrs8DwnLUGt2y3d11CA.png', '2025-11-29 02:05:55', '2025-11-29 02:05:55'),
(15, 'Kopi Susu Cokelat', 'Kopi Susu', 'Level Kopi = Lembut', 12000, 'menu_photos/eYNND87YwAuaKE5eLB1FFypJ54kLh5foyFTcuWis.png', '2025-11-29 02:06:32', '2025-11-29 02:06:32'),
(16, 'Level Kopi Hazelnut', 'Kopi Susu', 'Level Kopi = Sedang', 12000, 'menu_photos/VwsPBBgvCd2fDykSVBgOy5jEZWtwLY4FGRmx1ZeS.png', '2025-11-29 02:07:04', '2025-11-29 02:07:04'),
(17, 'Kopi Susu Pandan', 'Kopi Susu', 'Level Kopi = Lembut', 12000, 'menu_photos/qcfZjgraRA3ui9hzfICK0D6upnX9b3ziuxQzwL13.png', '2025-11-29 02:07:34', '2025-11-29 02:07:34'),
(18, 'Matcha', 'Non Kopi', 'Grean Tea Latte', 10000, 'menu_photos/VIpUKjo3t6DCA0TNsEhF45mA11pRYAH5BaJikALC.png', '2025-11-29 02:09:49', '2025-11-29 02:09:49'),
(19, 'Taro', 'Non Kopi', 'Taro Latte', 10000, 'menu_photos/LZFWO4NG0tnBERm0GKn1KmKbVHXBa0amU3suPj6G.png', '2025-11-29 02:10:12', '2025-11-29 02:10:12'),
(20, 'Strawberry', 'Non Kopi', 'Strawberry Latte', 10000, 'menu_photos/QgjGG1lzvuwZsfdNlvb7SkiX4QFMUaMqNgq5F58H.png', '2025-11-29 02:10:37', '2025-11-29 02:10:37'),
(21, 'Coklat Oreo', 'Non Kopi', 'Coklat Dengan Oreo', 12000, 'menu_photos/oVp60HtOO5pXvmNkCOcK3UmBFEN7DVdCABLrp0hY.png', '2025-11-29 02:11:12', '2025-11-29 02:11:12'),
(22, 'Coklat Nuttela', 'Non Kopi', 'Coklat Dengan Nuttela', 12000, 'menu_photos/CJGZ6s3MGC7MM4lImtm7dlfBNNaLIRlOgnqpIsWh.png', '2025-11-29 02:11:42', '2025-11-29 02:11:42'),
(23, 'Coklat', 'Non Kopi', 'Coklat', 10000, 'menu_photos/JZfkCQoBvoJRzooIfFWIM2Bm6KvW3N8jYvP53Ss7.png', '2025-11-29 02:12:06', '2025-11-29 02:12:06'),
(24, 'Coklat Listrik', 'Non Kopi', 'Coklat Hitam', 12000, 'menu_photos/AUWBL8zLcLPwZsEj1OflrgWk10NMLQ2wzu8BPQnT.png', '2025-11-29 02:12:45', '2025-11-29 02:12:45'),
(25, 'Thai Tea', 'Teh', 'Thai Tea Latte', 10000, 'menu_photos/xgAfOZ7KJ95KjYIYZUf9JtaXDF6AzLjJL3EmYwgD.png', '2025-11-29 02:13:50', '2025-11-29 02:13:50'),
(26, 'Lemon Tea', 'Teh', 'Es Teh Lemon', 8000, 'menu_photos/FqGVOjirgMngZCjJsSKHlc0Ga2UGm6jymTFrwhni.png', '2025-11-29 02:14:24', '2025-11-29 02:18:24'),
(27, 'Lychee Tea', 'Teh', 'Es Teh Leci', 8000, 'menu_photos/HvSPmlRjYKYp0VU0z1fkMuzrLJUJNZFjVmcJGG8E.png', '2025-11-29 02:16:21', '2025-11-29 02:16:21'),
(28, 'Mango Tea', 'Teh', 'Es Teh Mangga', 8000, 'menu_photos/VZGj4KRrqC2h8cOCJGxmz9nphlRkUHI2597R4MJ9.png', '2025-11-29 02:17:23', '2025-11-29 02:17:23'),
(29, 'Peach Tea', 'Teh', 'Es Teh Persik', 8000, 'menu_photos/3hBaBaH130n6APDWM5QAzWAXrCTjUOEDcHtM4g26.png', '2025-11-29 02:18:03', '2025-11-29 02:18:03');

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
(4, '2025_11_28_091342_create_locations_table', 1),
(5, '2025_11_28_091342_create_menus_table', 1),
(6, '2025_11_28_091344_create_testimonials_table', 1),
(7, '2025_11_29_075033_add_category_to_menus_and_locations_table', 2),
(8, '2025_11_29_075036_add_category_to_menus_and_locations_table', 2),
(9, '2025_11_29_080203_add_category_to_menus_table', 3),
(10, '2025_11_29_080227_add_category_to_locations_table', 3),
(11, '2025_11_29_115606_create_news_table', 4);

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
('9h5mnREbstvPWCCuclI9BiyR4JgAuAM6jnXv9Ogt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSmo5UE5kSGozcUhBMVAzS0UwRXBUTmhtOHFzcjZVS2V0VjViRWpIUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1764476111),
('BsaPC68CsjyQ5FUeUbTeoPqzhtPbllxpPhtkNS0m', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMktNRDFMOGtBelJ1cVpMa1Z1MHpKVlpUSWtWVDNMUEJKb25wQW51aCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1764482100),
('KXb8qLYwqJUgCoBT97E7xv3eKGZD50yQASx3wXwW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOU1MMkR0YTE4ZnNPa0Jwb0ZjSHB4TEZOQlhwM0pmS05PMzhKQVozOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90ZW50YW5nLWthbWkiO3M6NToicm91dGUiO3M6NToiYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjE1OiJhZG1pbl9sb2dnZWRfaW4iO2I6MTt9', 1764436209);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `message`, `rating`, `created_at`, `updated_at`) VALUES
(1, 'Nafis', 'Solusi bagi Anda yang ingin menikmati kopi berkualitas cafe dengan harga kopi rumahan. Kopi Listrik mantap!', 5, '2025-11-28 05:31:10', '2025-11-29 09:41:20'),
(2, 'Anggun', 'Desain gerobak dan konsep kafe berodanya keren banget! Memberikan pengalaman baru bagi pelanggan.', 5, '2025-11-28 05:32:40', '2025-11-29 09:40:29'),
(3, 'Jaka', 'Kamu juga bisa pesan Jago Coffee untuk acara! Baristanya ramah banget. Keren!', 5, '2025-11-28 05:33:57', '2025-11-29 09:39:37'),
(4, 'Nita', 'Pengemasan sangat cantik & aman sekali. Untuk rasa creamy & kopi ya tidak strong & asam jadi penikmat kopi pasti cocok', 5, '2025-11-28 05:34:52', '2025-11-29 09:39:07'),
(5, 'Deni', 'Mantap minumannya segerr banget', 5, '2025-11-28 05:47:16', '2025-11-29 09:38:21');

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
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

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
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
