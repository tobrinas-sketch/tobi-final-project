-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2025 at 09:45 AM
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
-- Database: `brinas_final_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrators`
--

CREATE TABLE `administrators` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `contact_info` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2024_01_01_000001_create_users_table', 1),
(5, '2024_01_01_000002_create_parking_slots_table', 1),
(6, '2024_01_01_000003_create_reservations_table', 1),
(7, '2024_01_01_000004_create_administrators_table', 1),
(8, '2024_01_01_000005_create_system_parameters_table', 1),
(9, '2024_12_16_000000_add_auth_fields_to_users_table', 1),
(10, '2024_12_16_000001_add_fields_to_parking_slots_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `parking_slots`
--

CREATE TABLE `parking_slots` (
  `slot_id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('available','occupied','maintenance','disabled') NOT NULL DEFAULT 'available',
  `current_occupancy` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parking_slots`
--

INSERT INTO `parking_slots` (`slot_id`, `location`, `type`, `capacity`, `status`, `current_occupancy`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Level A - Slot 1', 'Standard', 1, 'available', 0, 'Parking slot in Level A of type Standard', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(2, 'Level A - Slot 2', 'Compact', 1, 'available', 0, 'Parking slot in Level A of type Compact', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(3, 'Level A - Slot 3', 'Handicap', 2, 'available', 0, 'Parking slot in Level A of type Handicap', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(4, 'Level A - Slot 4', 'EV Charging', 1, 'available', 0, 'Parking slot in Level A of type EV Charging', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(5, 'Level B - Slot 5', 'Standard', 1, 'available', 0, 'Parking slot in Level B of type Standard', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(6, 'Level B - Slot 6', 'Compact', 1, 'available', 0, 'Parking slot in Level B of type Compact', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(7, 'Level B - Slot 7', 'Handicap', 2, 'available', 0, 'Parking slot in Level B of type Handicap', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(8, 'Level B - Slot 8', 'EV Charging', 1, 'available', 0, 'Parking slot in Level B of type EV Charging', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(9, 'Level C - Slot 9', 'Standard', 1, 'available', 0, 'Parking slot in Level C of type Standard', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(10, 'Level C - Slot 10', 'Compact', 1, 'available', 0, 'Parking slot in Level C of type Compact', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(11, 'Level C - Slot 11', 'Handicap', 2, 'available', 0, 'Parking slot in Level C of type Handicap', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(12, 'Level C - Slot 12', 'EV Charging', 1, 'available', 0, 'Parking slot in Level C of type EV Charging', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(13, 'Ground Floor - Slot 13', 'Standard', 1, 'available', 0, 'Parking slot in Ground Floor of type Standard', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(14, 'Ground Floor - Slot 14', 'Compact', 1, 'available', 0, 'Parking slot in Ground Floor of type Compact', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(15, 'Ground Floor - Slot 15', 'Handicap', 2, 'available', 0, 'Parking slot in Ground Floor of type Handicap', '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(16, 'Ground Floor - Slot 16', 'EV Charging', 1, 'available', 0, 'Parking slot in Ground Floor of type EV Charging', '2025-12-15 23:59:23', '2025-12-15 23:59:23');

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
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `slot_id` bigint(20) UNSIGNED NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `slot_id`, `start_time`, `end_time`, `status`, `created_by`, `updated_by`, `cancellation_reason`, `created_at`, `updated_at`) VALUES
(1, 9, 1, '2025-12-20 09:00:00', '2025-12-20 14:00:00', 'confirmed', 9, NULL, NULL, '2025-12-16 00:07:52', '2025-12-16 00:07:52');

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
('3DruGa32shNXuYNW8ENwREzttH54TiInAThKjInZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2swdWRTb0RFSlJHWWlsNndaOWRHVFFsY0tlZWxKYjVOa3VlZEVzSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765873408),
('a6Q5XVo5Uu0iL4EUQTLHjiAJvq2cBtBpEF0BprB3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVEFTS0VnbDNNeHJyOXhPV0FtRXljbUZXNVY5NjV4em9hY0ptOWRSbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765873257),
('AvZLCW0ccC6GZDfi3ELztFTUG4TvFuSdSiNT0Ijb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVjJBMFZmN085VjMxNXgzRG9naHJtcTQ1ZXB0ckZlSFBZRmNHNUNPQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6OTU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC8/aWQ9MTkxMTMzNTctZTliMi00OTA3LWFiNzgtM2RmN2YxZTk4ZDZlJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODczMzc2MzI3IjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1765873377),
('fwMGa7UCJ0UGXKoz1FIipOM11q2PbJONqunq0ZBa', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRmlZc1dncFNYRnczY2FoNEx3WVpNSjhlWXFYenkxVHBReDRRT3FxaSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMTg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wYXJraW5nLWFkbWluL2Rhc2hib2FyZD9pZD0xOTExMzM1Ny1lOWIyLTQ5MDctYWI3OC0zZGY3ZjFlOThkNmUmdnNjb2RlQnJvd3NlclJlcUlkPTE3NjU4NzI4MjU4MDgiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoxMTg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wYXJraW5nLWFkbWluL2Rhc2hib2FyZD9pZD0xOTExMzM1Ny1lOWIyLTQ5MDctYWI3OC0zZGY3ZjFlOThkNmUmdnNjb2RlQnJvd3NlclJlcUlkPTE3NjU4NzI4MjU4MDgiO3M6NToicm91dGUiO3M6MjM6InBhcmtpbmctYWRtaW4uZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765872826),
('hJiYff2xMAOY0Ds6T5N6XsTmkCtVs5izowjtFsty', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRG9Nbzl0SURQcXdSUGVYaVg5M29GOW82clZGamFKYXhGTXhxNVZJWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765872827),
('JYTBRgko7sH3Mei0S1VXw7bzIasj7aa2OEFuTYbm', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMFlKU2YwNDFJQkVUWWllSGZXUENKZ2k4R3NibWs1ZXpldFNGWnRxOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765873240),
('KadcQtNwd9SMxI6UCrRwSYiHD6GoghNNgY3XL3rI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmpyRHRFWnBXeVk4enNTb1E2cTI2M1diWmwwOHdQVW90YWd6U2VlUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765871994),
('ksM7MIillPszgpmJ4z2PNggWt4HV7FuGlj79Yert', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVEhtUjhkYkZodlprVEprQzBzWmdnd0NFMkZTb3pYd1pKTWhnZzRmRCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMTQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9wYXJraW5nX3Nsb3RzP2lkPTE5MTEzMzU3LWU5YjItNDkwNy1hYjc4LTNkZjdmMWU5OGQ2ZSZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2NTg3MzQwNzIyMSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjExNDoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL3Bhcmtpbmdfc2xvdHM/aWQ9MTkxMTMzNTctZTliMi00OTA3LWFiNzgtM2RmN2YxZTk4ZDZlJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODczNDA3MjIxIjtzOjU6InJvdXRlIjtzOjE5OiJwYXJraW5nX3Nsb3RzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765873408),
('La0LdUKTpPu89WE6gD7anAiWdTvzbWA4xeMXK1to', 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVFE2NlRScVJjT2V0TEF4aVdjdTFqdGoxV3NKOWVXZEZBUTVzaUdhViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXJraW5nLWFkbWluL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czoyMzoicGFya2luZy1hZG1pbi5kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxMDt9', 1765874466),
('NcEfy3o53q8hHct58vXqL1L0tgqkYTyIYrx8xhsn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHlibVp3cjM4c1Y0SXc0WnN5T0hSVkZNSXlyZkc2ZkgwTmRvUWg1RiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765873219),
('nvCFK8Ix8kDCv8cMtVJWpX5weN5ckMHeSMkTN666', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVGZ4cm5qYXQ4ZG82S2FpNndwMWJYcEo2bHZkYzBoTURON1BDU3cwZSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMTQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wYXJraW5nX3Nsb3RzP2lkPTE5MTEzMzU3LWU5YjItNDkwNy1hYjc4LTNkZjdmMWU5OGQ2ZSZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2NTg3MzI1NjI1MSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjExNDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3Bhcmtpbmdfc2xvdHM/aWQ9MTkxMTMzNTctZTliMi00OTA3LWFiNzgtM2RmN2YxZTk4ZDZlJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODczMjU2MjUxIjtzOjU6InJvdXRlIjtzOjE5OiJwYXJraW5nX3Nsb3RzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765873256),
('Qg4KmgQIS27MbZqLcBqV3M6KXpTpgT96Dt9oCmdf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoibzRhYmZXQzhTVzFGYkRzZk1PT2I5ZWpBWFh5SXRCZjg2NjFoM3BmTCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMjA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZXNlcnZhdGlvbnMvY3JlYXRlP2lkPTE5MTEzMzU3LWU5YjItNDkwNy1hYjc4LTNkZjdmMWU5OGQ2ZSZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2NTg3MzAyMjgwMCI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjEyMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3Jlc2VydmF0aW9ucy9jcmVhdGU/aWQ9MTkxMTMzNTctZTliMi00OTA3LWFiNzgtM2RmN2YxZTk4ZDZlJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODczMDIyODAwIjtzOjU6InJvdXRlIjtzOjE5OiJyZXNlcnZhdGlvbnMuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765873023),
('SX2xJ2v2rOQhP5JTukaWCdF3PVzczxMgt96eYTBK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSVgxUzZQcGlnc0pmRmJ6ZXdsc25RWW9qc252ZjJnd2l5WDBJcGpLTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765872372),
('TnXRmmuLOB8NOEvuKp3l7Rt8keixqVWOL7hpPM7L', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieUlTQ0YwQWFZTDJISU10MWxubmNZRGh6TloxaU1qMmIyMlpmYkpUTSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMTE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kcml2ZXIvZGFzaGJvYXJkP2lkPTAxZDRmOWMzLTZmMzYtNDVjNS1hZmRiLTQ4ZmJlNmRjMWY5MCZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2NTg3MTk5MzU5NSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjExMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2RyaXZlci9kYXNoYm9hcmQ/aWQ9MDFkNGY5YzMtNmYzNi00NWM1LWFmZGItNDhmYmU2ZGMxZjkwJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODcxOTkzNTk1IjtzOjU6InJvdXRlIjtzOjE2OiJkcml2ZXIuZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765871994),
('tyXfJkhGXKjNdeju5JSMsS5rh35Hk9GZitEpZ4Ym', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidDJsNVN0M254VzIxSURoekpYM3BBTzBIazZNSEFWWUxKTjY3bzVIdCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMTg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kcml2ZXIvbWFrZS1yZXNlcnZhdGlvbj9pZD0wMWQ0ZjljMy02ZjM2LTQ1YzUtYWZkYi00OGZiZTZkYzFmOTAmdnNjb2RlQnJvd3NlclJlcUlkPTE3NjU4NzIzNzIxOTgiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoxMTg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kcml2ZXIvbWFrZS1yZXNlcnZhdGlvbj9pZD0wMWQ0ZjljMy02ZjM2LTQ1YzUtYWZkYi00OGZiZTZkYzFmOTAmdnNjb2RlQnJvd3NlclJlcUlkPTE3NjU4NzIzNzIxOTgiO3M6NToicm91dGUiO3M6MjM6ImRyaXZlci5tYWtlLXJlc2VydmF0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765872372),
('V005Gs8uhWihXIlBHGJYvLoxUFsedmQPVTsRqDVD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNDNNb1htTjdvVHUxNnJvMTZ6OHBGdmh0Z2RCZ0tZcmN1c1AyTGs4RCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMjA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9yZXNlcnZhdGlvbnMvY3JlYXRlP2lkPTE5MTEzMzU3LWU5YjItNDkwNy1hYjc4LTNkZjdmMWU5OGQ2ZSZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2NTg3MzIxODQ4NiI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjEyMDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3Jlc2VydmF0aW9ucy9jcmVhdGU/aWQ9MTkxMTMzNTctZTliMi00OTA3LWFiNzgtM2RmN2YxZTk4ZDZlJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODczMjE4NDg2IjtzOjU6InJvdXRlIjtzOjE5OiJyZXNlcnZhdGlvbnMuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765873219),
('wFdCE2aVRA05TE47sKXo1EFCa08xTYxr8jGdGbOh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTllyRE1qMXRWbVpKUHR0cEpuN2xyelBTUUlXQWxENUpscW41U0Y5SSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wYXJraW5nX3Nsb3RzL2NyZWF0ZT9pZD0xOTExMzM1Ny1lOWIyLTQ5MDctYWI3OC0zZGY3ZjFlOThkNmUmdnNjb2RlQnJvd3NlclJlcUlkPTE3NjU4NzMyMzk0ODkiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoxMjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wYXJraW5nX3Nsb3RzL2NyZWF0ZT9pZD0xOTExMzM1Ny1lOWIyLTQ5MDctYWI3OC0zZGY3ZjFlOThkNmUmdnNjb2RlQnJvd3NlclJlcUlkPTE3NjU4NzMyMzk0ODkiO3M6NToicm91dGUiO3M6MjA6InBhcmtpbmdfc2xvdHMuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765873239),
('ypoD51UHkOheAaszRS1z5JGDxTV6kv0ML0LT2oua', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiRWVCeEhQaXVnRjhvOWdmdG5lSGJ3aXZlREY3UjJtWmxRSFlGV2tRNyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765872397),
('zDKFLdvZadb0GnTCerB7faHoudlJ3v5fo99qrQyN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWldVZkpidlRrQVpRSHNoejVaMFVCM21kOUdpdG45UVphSlZrYTlXeSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoxMTQ6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9wYXJraW5nX3Nsb3RzP2lkPTE5MTEzMzU3LWU5YjItNDkwNy1hYjc4LTNkZjdmMWU5OGQ2ZSZ2c2NvZGVCcm93c2VyUmVxSWQ9MTc2NTg3NDI1NzAzMSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjExNDoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL3Bhcmtpbmdfc2xvdHM/aWQ9MTkxMTMzNTctZTliMi00OTA3LWFiNzgtM2RmN2YxZTk4ZDZlJnZzY29kZUJyb3dzZXJSZXFJZD0xNzY1ODc0MjU3MDMxIjtzOjU6InJvdXRlIjtzOjE5OiJwYXJraW5nX3Nsb3RzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765874257),
('ZUnIRYVJBc9DCFDbMG8CJILM6RKmv9McPM24F0Ah', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1NPVko2bzVBelU1VmV0VWJUaXVKNUMzQmN2TEcyVlE3QTRuTTdBZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765874258),
('zv0Htux5HbzuyM8E5H01POOpqVrWOO3eM00jrKMd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.106.2 Chrome/138.0.7204.251 Electron/37.7.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2JPZURTaW5ZbDA5cHdoaVo3UURLc3ZRMG5RSHplWTJyRHU0VmFPZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765873023);

-- --------------------------------------------------------

--
-- Table structure for table `system_parameters`
--

CREATE TABLE `system_parameters` (
  `parameter_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_info` varchar(255) DEFAULT NULL,
  `role` enum('system_admin','parking_admin','driver') NOT NULL DEFAULT 'driver',
  `account_status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `contact_info`, `role`, `account_status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@example.com', '555-0001', 'system_admin', 'active', NULL, '$2y$12$xu8WB9Hd3Bzjkjt9fdRzwO75IN.aEcimad9RpdjXt2J1Mipj.XApq', NULL, '2025-12-15 23:59:21', '2025-12-15 23:59:21'),
(2, 'Parking Admin 1', 'parking@example.com', '555-0002', 'parking_admin', 'active', NULL, '$2y$12$zfDbZaSGqy2PX.D.ZB2j0.aMqUlerv2UoB47PVJRRbF8YY1vRPa3G', NULL, '2025-12-15 23:59:22', '2025-12-15 23:59:22'),
(3, 'Driver 1', 'driver1@example.com', '555-0003', 'driver', 'active', NULL, '$2y$12$SCKqk5C5CLcXGNgkLZMC1.XXTs35OXY5b/IT7ZqsfkZCDdMg3cqn6', NULL, '2025-12-15 23:59:22', '2025-12-15 23:59:22'),
(4, 'Driver 2', 'driver2@example.com', '555-0004', 'driver', 'active', NULL, '$2y$12$/6mqPJoLxjM0XxvQ0zbmA.Y3Xff4Rcj39imH8AmOy.cPT2W1vDeSa', NULL, '2025-12-15 23:59:22', '2025-12-15 23:59:22'),
(5, 'Driver 3', 'driver3@example.com', '555-0005', 'driver', 'active', NULL, '$2y$12$KMQLAq4P3yu4fMUrte7xD.ZvlGmNVFAJS1hD5M0aoaXQQe7xUbzkC', NULL, '2025-12-15 23:59:22', '2025-12-15 23:59:22'),
(6, 'Driver 4', 'driver4@example.com', '555-0006', 'driver', 'active', NULL, '$2y$12$6kW0vvKsQJXUazYv/XruQOs.gWTK14uBl/ewjHNz9DaWKbBXIvyHW', NULL, '2025-12-15 23:59:22', '2025-12-15 23:59:22'),
(7, 'Driver 5', 'driver5@example.com', '555-0007', 'driver', 'active', NULL, '$2y$12$2fDElwwUlAxeoOTn5svrMu2DYvB3yxfB1uQgZikW2oaVK91jguj9S', NULL, '2025-12-15 23:59:23', '2025-12-15 23:59:23'),
(9, 'toby marcos brinas', 'tobrinas@my.cspc.edu.ph', '09565364614', 'driver', 'active', NULL, '$2y$12$GkqNZHkRHP.NVH6hETCxGeJUvEr46IlHx1dcwa/JPTzyXe2yctYkW', NULL, '2025-12-16 00:00:50', '2025-12-16 00:00:50'),
(10, 'justhin magbuhos', 'jumagbuhos@my.cspc.edu.ph', '09516789292', 'parking_admin', 'active', NULL, '$2y$12$s35B6o.KdFr4M/NO1cI8zeWOVxP8vlge6cGYPr1O9NbXrHYU5z0fK', NULL, '2025-12-16 00:11:11', '2025-12-16 00:11:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrators`
--
ALTER TABLE `administrators`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `administrators_user_id_foreign` (`user_id`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parking_slots`
--
ALTER TABLE `parking_slots`
  ADD PRIMARY KEY (`slot_id`),
  ADD KEY `parking_slots_slot_id_index` (`slot_id`),
  ADD KEY `parking_slots_status_index` (`status`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `reservations_user_id_index` (`user_id`),
  ADD KEY `reservations_slot_id_index` (`slot_id`),
  ADD KEY `reservations_status_index` (`status`),
  ADD KEY `reservations_slot_id_start_time_end_time_index` (`slot_id`,`start_time`,`end_time`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `system_parameters`
--
ALTER TABLE `system_parameters`
  ADD PRIMARY KEY (`parameter_id`),
  ADD UNIQUE KEY `system_parameters_name_unique` (`name`),
  ADD KEY `system_parameters_admin_id_foreign` (`admin_id`);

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
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
  MODIFY `admin_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `parking_slots`
--
ALTER TABLE `parking_slots`
  MODIFY `slot_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `system_parameters`
--
ALTER TABLE `system_parameters`
  MODIFY `parameter_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `administrators`
--
ALTER TABLE `administrators`
  ADD CONSTRAINT `administrators_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_slot_id_foreign` FOREIGN KEY (`slot_id`) REFERENCES `parking_slots` (`slot_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_parameters`
--
ALTER TABLE `system_parameters`
  ADD CONSTRAINT `system_parameters_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `administrators` (`admin_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
