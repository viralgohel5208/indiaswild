-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 12, 2026 at 05:04 AM
-- Server version: 10.6.24-MariaDB-cll-lve
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `indiaswild`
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
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `city_name` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Mumbai', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(2, 'Banglore', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(3, 'Pune', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(4, 'Kolkata', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(5, 'Delhi', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(6, 'Hyderabad', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(7, 'Chennai', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(8, 'Ahmedabad', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(9, 'Vadodra', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(10, 'Kochi', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(11, 'Jaipur', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(12, 'Nagpur', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(13, 'Surat', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(14, 'Udaipur', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(15, 'Chandigarh', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(16, 'Mysore', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36'),
(17, 'Trivandrum', '1', '2026-01-08 10:59:36', '2026-01-08 10:59:36');

-- --------------------------------------------------------

--
-- Table structure for table `contact_page_content`
--

CREATE TABLE `contact_page_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `meta_tag` longtext DEFAULT NULL,
  `meta_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_page_content`
--

INSERT INTO `contact_page_content` (`id`, `page_title`, `meta_tag`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Contact Us - India\'s Wild | Wildlife Photography Community', 'contact India\'s Wild, wildlife photography contact, photowalk inquiry, wildlife photography community, India wildlife', 'Get in touch with India\'s Wild community. Contact us for information about photowalks, wildlife photography events, and conservation initiatives across India.', '2026-01-05 07:32:51', '2026-01-08 04:36:48');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `full_name`, `mobile_number`, `email`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Test Developer', '123456789', 'admin@gmail.com', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '2026-01-02 00:09:21', '2026-01-02 00:09:21'),
(2, 'Test Developer', '123456789', 'admin@gmail.com', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '2026-01-02 00:10:48', '2026-01-02 00:10:48'),
(7, 'Testing', '123456789', 'admin_user@gmail.com', 'testing by the developer', '2026-01-02 00:30:54', '2026-01-02 00:30:54'),
(8, 'Test', '7435844748', 'master-admin@gmail.com', 'zdfxcdsfesdf', '2026-01-02 00:31:48', '2026-01-02 00:31:48'),
(11, 'Test', '123456789', 'admin@gmail.com', 'sdgfzcxkhlasjodchaiszgxcj', '2026-01-05 08:26:48', '2026-01-05 08:26:48');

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
-- Table structure for table `footer_content`
--

CREATE TABLE `footer_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_logo` varchar(255) DEFAULT NULL,
  `main_logo_webp` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `footer_content`
--

INSERT INTO `footer_content` (`id`, `main_logo`, `main_logo_webp`, `facebook_link`, `instagram_link`, `youtube_link`, `created_at`, `updated_at`) VALUES
(1, '1766822219_main_logo.png', '1766822219_main_logo_webp.webp', 'https://www.facebook.com/indiaswild', 'https://www.instagram.com/indiaswild', 'https://www.youtube.com/@indiaswild', '2025-12-27 02:26:59', '2025-12-27 05:51:25');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gallery_image` varchar(255) DEFAULT NULL,
  `gallery_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `gallery_image`, `gallery_status`, `created_at`, `updated_at`) VALUES
(2, '1767244891.jpg', '1', '2025-12-31 23:51:31', '2025-12-31 23:51:31'),
(3, '1767244902.jpg', '1', '2025-12-31 23:51:42', '2025-12-31 23:51:42'),
(4, '1767244911.jpg', '1', '2025-12-31 23:51:51', '2025-12-31 23:51:51'),
(5, '1767244923.jpg', '1', '2025-12-31 23:52:03', '2025-12-31 23:52:03'),
(6, '1767244934.jpg', '1', '2025-12-31 23:52:14', '2025-12-31 23:52:14'),
(7, '1767244958.jpg', '1', '2025-12-31 23:52:38', '2025-12-31 23:52:38'),
(8, '1767244966.jpg', '1', '2025-12-31 23:52:46', '2025-12-31 23:52:46'),
(10, '1767244997.jpg', '1', '2025-12-31 23:53:17', '2025-12-31 23:53:17'),
(11, '1767245003.jpg', '1', '2025-12-31 23:53:23', '2025-12-31 23:53:23'),
(12, '1767245012.jpg', '1', '2025-12-31 23:53:32', '2025-12-31 23:53:32'),
(13, '1767245050.jpg', '1', '2025-12-31 23:54:10', '2025-12-31 23:54:10'),
(14, '1767245055.jpg', '1', '2025-12-31 23:54:15', '2025-12-31 23:54:15'),
(15, '1767245063.jpg', '1', '2025-12-31 23:54:23', '2025-12-31 23:54:23'),
(16, '1767245070.jpg', '1', '2025-12-31 23:54:30', '2025-12-31 23:54:30'),
(17, '1767245077.jpg', '1', '2025-12-31 23:54:37', '2025-12-31 23:54:37');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_page_content`
--

CREATE TABLE `gallery_page_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_heading` longtext DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `meta_tag` longtext DEFAULT NULL,
  `meta_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_page_content`
--

INSERT INTO `gallery_page_content` (`id`, `main_heading`, `description`, `page_title`, `meta_tag`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Gallery', 'Explore stunning wildlife photography captures from our community members across India. Click on any image to view in full size.', 'Gallery - India\'s Wild | Wildlife Photography Gallery', 'wildlife photography gallery, India wildlife photos, bird photography gallery, nature photography, wildlife images, photowalk gallery', 'Explore stunning wildlife photography from India\'s Wild community. Browse our gallery of bird photography, nature photography, and wildlife captures from photowalks across India.', '2026-01-01 00:18:44', '2026-01-08 04:34:11');

-- --------------------------------------------------------

--
-- Table structure for table `header_content`
--

CREATE TABLE `header_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_logo` varchar(255) DEFAULT NULL,
  `main_logo_webp` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `header_content`
--

INSERT INTO `header_content` (`id`, `main_logo`, `main_logo_webp`, `facebook_link`, `instagram_link`, `youtube_link`, `created_at`, `updated_at`) VALUES
(1, '1766821458_main_logo.png', '1766821458_main_logo_webp.webp', 'https://www.facebook.com/indiaswild', 'https://www.instagram.com/indiaswild', 'https://www.youtube.com/@indiaswild', '2025-12-27 01:52:35', '2025-12-27 05:53:22');

-- --------------------------------------------------------

--
-- Table structure for table `home_page_banner`
--

CREATE TABLE `home_page_banner` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_banner_image` varchar(255) DEFAULT NULL,
  `main_banner_image_webp` varchar(255) DEFAULT NULL,
  `mobile_banner_image` varchar(255) DEFAULT NULL,
  `mobile_banner_image_webp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_page_banner`
--

INSERT INTO `home_page_banner` (`id`, `main_banner_image`, `main_banner_image_webp`, `mobile_banner_image`, `mobile_banner_image_webp`, `created_at`, `updated_at`) VALUES
(1, '1766839594_main_banner_image.jpg', '1766839608_main_banner_image_webp.webp', '1766839268_mobile_banner_image.webp', '1766839615_mobile_banner_image_webp.webp', '2025-12-27 07:11:08', '2025-12-27 07:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `home_page_content`
--

CREATE TABLE `home_page_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photowalks_heading` varchar(255) DEFAULT NULL,
  `video_heading` varchar(255) DEFAULT NULL,
  `video_file` varchar(255) DEFAULT NULL,
  `about_one` longtext DEFAULT NULL,
  `about_two` longtext DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `meta_tag` longtext DEFAULT NULL,
  `meta_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_page_content`
--

INSERT INTO `home_page_content` (`id`, `photowalks_heading`, `video_heading`, `video_file`, `about_one`, `about_two`, `page_title`, `meta_tag`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Upcoming Photowalks', 'Video Banner', NULL, 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.', 'Through their stunning photographs, they bring forth the beauty and importance of India\'s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India\'s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.', 'India\'s Wild - Wildlife Photography Community | Home', 'wildlife photography, India wildlife, photography community, bird photography, wildlife conservation, photowalk, nature photography, Indian wildlife', 'India\'s Wild is a thriving online community for Indian wildlife photographers and enthusiasts. Join us for photowalks, wildlife photography expeditions, and conservation efforts across India.', '2026-01-08 04:12:58', '2026-01-08 04:15:29');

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
(6, '2025_12_26_080131_create_header_content_table', 2),
(7, '2025_12_26_080144_create_footer_content_table', 2),
(8, '2025_12_27_075917_create_home_page_banner_table', 3),
(9, '2025_12_29_041718_create_gallery_table', 4),
(11, '2025_12_29_042343_create_gallery_page_content_table', 5),
(12, '2026_01_02_035522_create_contact_us_table', 6),
(13, '2026_01_05_121224_create_contact_page_content_table', 7),
(14, '2026_01_05_121258_create_newsletter_table', 7),
(15, '2026_01_05_121333_create_home_page_content_table', 7),
(16, '2026_01_07_092532_create_schedule_page_content_table', 8),
(19, '2026_01_07_092549_create_schedule_table', 9),
(20, '2026_01_08_072313_create_schedule_register_table', 10),
(21, '2026_01_08_105756_create_cities_table', 11),
(22, '2026_01_08_130006_add_mobile_banner_to_schedule_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `full_name`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Test Developer', 'admin@gmail.com', '2026-01-05 22:47:24', '2026-01-05 22:47:24'),
(2, 'Testing By Developer', 'admin_user@gmail.com', '2026-01-05 22:48:31', '2026-01-05 22:48:31');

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
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_heading` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `schedule_status` varchar(255) DEFAULT NULL,
  `schedule_tag` varchar(255) DEFAULT NULL,
  `schedule_city` varchar(255) DEFAULT NULL,
  `schedule_date` varchar(255) DEFAULT NULL,
  `schedule_time` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `cost` varchar(255) DEFAULT NULL,
  `meeting_point` varchar(255) DEFAULT NULL,
  `list_image` varchar(255) DEFAULT NULL,
  `main_banner` varchar(255) DEFAULT NULL,
  `mobile_banner` varchar(255) DEFAULT NULL,
  `main_description` longtext DEFAULT NULL,
  `section_one_img` varchar(255) DEFAULT NULL,
  `section_one_left_content` longtext DEFAULT NULL,
  `section_one_right_content` longtext DEFAULT NULL,
  `section_two_img` varchar(255) DEFAULT NULL,
  `section_two_content` longtext DEFAULT NULL,
  `map_iframe` longtext DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `meta_tag` longtext DEFAULT NULL,
  `meta_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`id`, `main_heading`, `slug`, `schedule_status`, `schedule_tag`, `schedule_city`, `schedule_date`, `schedule_time`, `duration`, `cost`, `meeting_point`, `list_image`, `main_banner`, `mobile_banner`, `main_description`, `section_one_img`, `section_one_left_content`, `section_one_right_content`, `section_two_img`, `section_two_content`, `map_iframe`, `page_title`, `meta_tag`, `meta_description`, `created_at`, `updated_at`) VALUES
(2, 'SUN GARDEN', 'sun-garden-3', '1', 'Bird photography', '7', '18-02-2026 06:30', '18-02-2026 06:30', '2', 'Free', 'Creek Gate', 'USRRv2heL4SjHuN-1767789930.jpg', 'VQbN1YeXV7BVDzo-1767789930.jpg', '5zqxlz8CNwPycn8-1767877571.jpg', '<p>India&#39;s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country&#39;s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.</p>\r\n\r\n<p>Through their stunning photographs, they bring forth the beauty and importance of India&#39;s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India&#39;s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>', 'cavyPL7itC7sB3W-1767789930.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'Io0Xxpj7BrMuwik-1767789930.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.8945156059503!2d72.84952927593896!3d19.243428446693514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b0e03b4a9bf1%3A0x3a856041f9b59f53!2sSt.%20Francis%20Ground!5e0!3m2!1sen!2sin!4v1766487969457!5m2!1sen!2sin', 'SUN GARDEN Photowalk - India\'s Wild | Wildlife Photography', 'Vashi Creek photowalk, Mumbai wildlife photography, bird photography Mumbai, free photowalk, wildlife photography event, India\'s Wild photowalk', 'Join India\'s Wild for the Vashi Creek photowalk. Free bird photography event in Mumbai. Register now for wildlife photography expedition with Fujifilm camera gear provided.', '2026-01-07 07:15:30', '2026-01-08 07:36:11'),
(4, 'PASHAN LAKE', 'pashan-lake-4', '1', 'Macro photography', '2', '18-02-2026 06:30', '18-02-2026 06:30', '2', 'Free', 'Creek Gate', 'XYzms1vS94sGrac-1767791032.jpg', 'kXtHul2SqdunGEe-1767791032.jpg', '8drqIHJARIXpgsi-1767877588.jpg', '<p>India&#39;s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country&#39;s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.</p>\r\n\r\n<p>Through their stunning photographs, they bring forth the beauty and importance of India&#39;s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India&#39;s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>', 'XodbSnns3Tk6u8L-1767791032.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'efADBikRRMon4q1-1767791032.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.8945156059503!2d72.84952927593896!3d19.243428446693514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b0e03b4a9bf1%3A0x3a856041f9b59f53!2sSt.%20Francis%20Ground!5e0!3m2!1sen!2sin!4v1766487969457!5m2!1sen!2sin', 'PASHAN LAKE Photowalk - India\'s Wild | Wildlife Photography', 'Vashi Creek photowalk, Mumbai wildlife photography, bird photography Mumbai, free photowalk, wildlife photography event, India\'s Wild photowalk', 'Join India\'s Wild for the Vashi Creek photowalk. Free bird photography event in Mumbai. Register now for wildlife photography expedition with Fujifilm camera gear provided.', '2026-01-07 07:33:52', '2026-01-08 07:36:28'),
(5, 'PASHAN LAKE', 'pashan-lake', '1', 'Bird photography', '7', '18-02-2026 06:30', '18-02-2026 06:30', '2', 'Free', 'Creek Gate', 'Ykw0mNw1KvHFumB-1767791175.jpg', '11sC1VuOyvtkZ97-1767791175.jpg', 'TovOzEpKleAfQ5k-1767877594.jpg', '<p>India&#39;s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country&#39;s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.</p>\r\n\r\n<p>Through their stunning photographs, they bring forth the beauty and importance of India&#39;s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India&#39;s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>', 'WGGjxZqhDEbDz4x-1767791175.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'KqCBKjlkZg55rth-1767791175.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.8945156059503!2d72.84952927593896!3d19.243428446693514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b0e03b4a9bf1%3A0x3a856041f9b59f53!2sSt.%20Francis%20Ground!5e0!3m2!1sen!2sin!4v1766487969457!5m2!1sen!2sin', 'PASHAN LAKE Photowalk - India\'s Wild | Wildlife Photography', 'Vashi Creek photowalk, Mumbai wildlife photography, bird photography Mumbai, free photowalk, wildlife photography event, India\'s Wild photowalk', 'Join India\'s Wild for the Vashi Creek photowalk. Free bird photography event in Mumbai. Register now for wildlife photography expedition with Fujifilm camera gear provided.', '2026-01-07 07:36:15', '2026-01-08 07:36:34'),
(6, 'SUN GARDEN', 'sun-garden', '1', 'Bird photography', '7', '18-02-2026 06:30', '18-02-2026 06:30', '2', 'Free', 'Creek Gate', 'qfyuAuGcJPU4x9h-1767791306.jpg', 'SBcKAwylJ8PzpXX-1767791306.jpg', 'HN1KlHoSriltBMU-1767877600.jpg', '<p>India&#39;s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country&#39;s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.</p>\r\n\r\n<p>Through their stunning photographs, they bring forth the beauty and importance of India&#39;s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India&#39;s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>', '21XWrz6EJifonQN-1767791306.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'MXrf13Yqna5BEeC-1767791306.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.8945156059503!2d72.84952927593896!3d19.243428446693514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b0e03b4a9bf1%3A0x3a856041f9b59f53!2sSt.%20Francis%20Ground!5e0!3m2!1sen!2sin!4v1766487969457!5m2!1sen!2sin', 'SUN GARDEN Photowalk - India\'s Wild | Wildlife Photography', 'Vashi Creek photowalk, Mumbai wildlife photography, bird photography Mumbai, free photowalk, wildlife photography event, India\'s Wild photowalk', 'Join India\'s Wild for the Vashi Creek photowalk. Free bird photography event in Mumbai. Register now for wildlife photography expedition with Fujifilm camera gear provided.', '2026-01-07 07:38:26', '2026-01-08 07:36:40'),
(7, 'PASHAN LAKE', 'pashan-lake-3', '1', 'Macro photography', '2', '18-02-2026 06:30', '18-02-2026 06:30', '2', 'Free', 'Creek Gate', 'lYCHxmjGltNZ26l-1767791444.jpg', 'Nmo3Ly4qa1ZCOZB-1767791444.jpg', 'd7pi3sy9A3ODDY9-1767877607.jpg', '<p>India&#39;s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country&#39;s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.</p>\r\n\r\n<p>Through their stunning photographs, they bring forth the beauty and importance of India&#39;s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India&#39;s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>', '4bekFiY3M7RFR5O-1767791444.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'lwzhJhhuEDni6t3-1767791444.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.8945156059503!2d72.84952927593896!3d19.243428446693514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b0e03b4a9bf1%3A0x3a856041f9b59f53!2sSt.%20Francis%20Ground!5e0!3m2!1sen!2sin!4v1766487969457!5m2!1sen!2sin', 'PASHAN LAKE Photowalk - India\'s Wild | Wildlife Photography', 'Vashi Creek photowalk, Mumbai wildlife photography, bird photography Mumbai, free photowalk, wildlife photography event, India\'s Wild photowalk', 'Join India\'s Wild for the Vashi Creek photowalk. Free bird photography event in Mumbai. Register now for wildlife photography expedition with Fujifilm camera gear provided.', '2026-01-07 07:40:44', '2026-01-08 07:36:47'),
(8, 'VASHI CREEK', 'vashi-creek-2', '1', 'Bird photography', '1', '18-02-2026 06:30', '18-02-2026 06:30', '2', 'Free', 'Creek Gate', 'UDxOJgosb7rRMrR-1767791664.jpg', 'ydFGKhpadjinjT5-1767791664.jpg', 'oGa78I21pYinGus-1767877617.jpg', '<p>India&#39;s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country&#39;s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.</p>\r\n\r\n<p>Through their stunning photographs, they bring forth the beauty and importance of India&#39;s wildlife, while also raising awareness about the need to protect and conserve these precious creatures and their habitats. India&#39;s wild is not just a group of individuals with a common interest, but a dedicated community working towards promoting the appreciation and conservation of Indian wildlife.</p>', 'y62aRZ8HH7EDOAP-1767791664.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', '8eYAA9nCpzIv7hj-1767791664.jpg', 'India\'s wild is a thriving online community for Indian wildlife photographers and enthusiasts who share a passion for the diverse and magnificent wildlife of India. The community provides a platform for photographers to showcase their captivating captures of the country\'s rich flora and fauna, and also serves as a knowledge hub for information on wildlife conservation and preservation efforts in India. Members of the community engage in discussions, exchange tips and techniques, and organize photography expeditions to various wildlife destinations in the country.appreciation and conservation of Indian wildlife.', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3766.8945156059503!2d72.84952927593896!3d19.243428446693514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b0e03b4a9bf1%3A0x3a856041f9b59f53!2sSt.%20Francis%20Ground!5e0!3m2!1sen!2sin!4v1766487969457!5m2!1sen!2sin', 'VASHI CREEK Photowalk - India\'s Wild | Wildlife Photography', 'Vashi Creek photowalk, Mumbai wildlife photography, bird photography Mumbai, free photowalk, wildlife photography event, India\'s Wild photowalk', 'Join India\'s Wild for the Vashi Creek photowalk. Free bird photography event in Mumbai. Register now for wildlife photography expedition with Fujifilm camera gear provided.', '2026-01-07 07:44:24', '2026-01-08 07:36:57');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_page_content`
--

CREATE TABLE `schedule_page_content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_heading` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `meta_tag` longtext DEFAULT NULL,
  `meta_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedule_page_content`
--

INSERT INTO `schedule_page_content` (`id`, `main_heading`, `page_title`, `meta_tag`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Schedule', 'Schedule - India\'s Wild | Upcoming Photowalks & Events', 'photowalk schedule, wildlife photography events, India\'s Wild schedule, upcoming photowalks, bird photography events, nature photography schedule', 'View the complete schedule of upcoming wildlife photography photowalks and events by India\'s Wild. Free photowalks in Mumbai, Bangalore, Chennai and more cities.', '2026-01-07 04:36:26', '2026-01-07 04:37:36');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_register`
--

CREATE TABLE `schedule_register` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `photowalk_city` varchar(255) DEFAULT NULL,
  `schedule_name` varchar(255) DEFAULT NULL,
  `scheduleID` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedule_register`
--

INSERT INTO `schedule_register` (`id`, `full_name`, `mobile`, `email`, `photowalk_city`, `schedule_name`, `scheduleID`, `created_at`, `updated_at`) VALUES
(1, 'Test By Developer', '1234567', 'admin@gmail.com', 'Rajkot', 'VASHI CREEK', '8', '2026-01-08 02:17:44', '2026-01-08 02:17:44'),
(2, 'Test Another', '1234567', 'master-admin@gmail.com', 'RJT', 'VASHI CREEK', '8', '2026-01-08 02:18:48', '2026-01-08 02:18:48');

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
('1ElHwZszdAKIzgKPIChZW5IVKF0ArtCG7tX2SqLQ', NULL, '83.140.111.201', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiblBQNk0wZ29la0pZTXBldFphYk8yV0VVMUplU3lZa25Rb2g5a1p5SSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770872017),
('1iTNU96d4jj8bWoFLbZXZ46XsDzFGps1hQuXks5X', NULL, '81.29.142.100', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.93 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQThiY2hsMjNoaG1OWnhxUlZ6RWxFU3cwRkZ4QXhPeEZVRmJhRUZUWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770888560),
('2q3F3EmPdZSSM3bIVehBQ8N5dCJXESuSFge7pYl2', NULL, '204.48.27.71', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkloUWFYellLNUNyeHBFUTViWnQ3WkNQVTdqUTVCVnBZbHhURlJuaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjI6Imh0dHBzOi8vaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770892071),
('3mAXYc2XUFkIibPJpqDpt7uedQnJ2J0tIWIJUrlG', NULL, '217.60.3.203', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:132.0) Gecko/20100101 Firefox/132.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczJKa1k1bXdvQnhadzNjc3JoME9GeHJKRVpGZnljMWRaNldVVHBwUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770884352),
('5NsHReexcQwR77dHeXSjhTFevPt1exTFpgjIg4hx', NULL, '43.155.157.239', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkRScndJcU5lYWJtc2l0VEx4YXYycDBTM2tvU2FmRHR4WHFobENJOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770884354),
('5SQ2WuVsRMjb2AciLdueCsePNifAfubyddP6vbCg', NULL, '35.195.71.53', 'Python/3.11 aiohttp/3.13.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS0xEY3Y4YllyeVFDMTJ2aFdOaHBKTUJvN0ZkUkk1bXlndWNHWkdzeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjI6Imh0dHBzOi8vaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770859769),
('6qQpradFe6rSfg5HJWz3XqVokknPJAoAt6QkBDRu', NULL, '81.29.142.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/89.0.4389.90 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicmt0ckdra2c0S3N4aklQcUtabUl1ek9UY21PWjdMSkhoU2hRWnd3MCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770888560),
('7Mp40C7tBo2ng2x1NY7EsVoERnm93RHjNoSzOwTc', NULL, '43.166.142.76', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRnpOVDFxSlpKeWQxT1ZLMzlETmFFQ01VMTBheXR0dmFOT2p6UmdRWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770862628),
('7VzyqVhizYqhvWTyxLL0ZzsK6GH7E0cqNFQS2cq7', NULL, '74.7.227.42', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFhtVTdqYklXOG1hOVRkMmZ5cHEyTzllN01RaU9pS0V0cTc2Z3d4YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770883724),
('B79yCgB4ziLI4FrN1tXrQNxPmqp8gVj38muCb2ja', NULL, '35.195.71.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXA1dHFKdERGR0wxOG1FQk43UXNCSGxSS0NQcGFtdHdNUmpNRVhYYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20vZ2FsbGVyeSI7czo1OiJyb3V0ZSI7czo3OiJnYWxsZXJ5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770859759),
('bPnDyKGr41lLEU8LoJzqvAa5t9568n22kbfDxfVL', NULL, '182.42.104.32', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1NYbmNEQkJzMWdTVHdmMDFLTVAxaEUwRzZFTDZWYm5DMUc5MDN2ZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770879256),
('C4rkjvQNWubj3vek6q0CQ4l9Wpswq0WkFzaq8c3Z', NULL, '45.148.10.120', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidDIzUlNsNm4wek1Fc3Ixd2hzaXRMZjRSMUxYUUFkT0FhODJYaEVXbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770886831),
('cvgsF4biu35QPx51wFxxh4P1bfgI0B8rsb61DzcZ', NULL, '34.34.16.122', 'Scrapy/2.13.4 (+https://scrapy.org)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlhwYkpjY0ludmFZdHJ2a3ZQeDJXSXpocEczajUxY3RaREd0Q3JnWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vd3d3LmluZGlhc3dpbGQuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770883449),
('dIjrv08pcYh6M1rht0ps1t4BqOk4qOrFrAUou0Xx', NULL, '80.248.228.113', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMm9DcGVFdzZHbE5qc0NmYmtZRzZodjU4UWF5MXdwMjYweW5iVzdKUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZS9wYXNoYW4tbGFrZS00IjtzOjU6InJvdXRlIjtzOjE1OiJzY2hlZHVsZS5zaW5nbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770872019),
('efcYFit9Wo4zRNso83vrLVMBWgLjOWCBeE0hn1kw', NULL, '35.195.71.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM0hDVTI1Z1ZXeUJ3azk2bUtrQUNZeHQxZDZwNjhEb2xtUW9TOEczVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20vc2NoZWR1bGUvcGFzaGFuLWxha2UiO3M6NToicm91dGUiO3M6MTU6InNjaGVkdWxlLnNpbmdsZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770859759),
('Fzq14wFRlBLuD6tcn9iIwrUoliWGiRZWeEwQSnSp', NULL, '35.195.71.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWTFISk42d05OSkhNQlJKSUJEQzcyUm5nNHlEUEtZZkVWbDhRUUpheiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHBzOi8vaW5kaWFzd2lsZC5jb20vc2NoZWR1bGUvdmFzaGktY3JlZWstMiI7czo1OiJyb3V0ZSI7czoxNToic2NoZWR1bGUuc2luZ2xlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770859763),
('G5NBq7pjZsBJCBSB5yvBxhJ1wZWkcSF14HjAJqni', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3IzT2FHVUl0U1BtYVlsMXVEQmkyV3dWOG5mZDdRWU1SVFFSR0pCYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZSI7czo1OiJyb3V0ZSI7czo4OiJzY2hlZHVsZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770878105),
('hbzD321a9LexIbbg5ySihfGz89oxbvwsDFepapnA', NULL, '43.130.40.120', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibmo5SFNCSkYzQ0xyaGZtMGh1ZXNabTVmNkxLcnJXMmY5OFFIMmx4byI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770859609),
('hiDPTU43XfhXgsuEzRwZDVlt9RuUd9LKaBXBvWYY', NULL, '34.38.147.191', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMW9nbUJWTTZWb3RRekdQaUhSRTl1UXM0OHR0NEdTbmVzWFJsTkVidCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjI6Imh0dHBzOi8vaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770854944),
('JESxjkYSNqy8w2AJDfyzO2uCYPl7a6ozOfwiDOpA', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY2JBMVpKdVgyUHJtanJaZlIwaDBMQjNpTzNacWZKT0F1RTRRM1dwaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770878104),
('JJd31nO6QGTK1sAqhnUaz4gPuQJ3wRM48pHoFJIk', NULL, '199.244.88.219', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/105.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidmdvNjJIWGRscWd5TjZyRXlyMWp5YzJLMUk3MmJzODRvVExhVUdNcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770865014),
('kQGLiKCHBKt4m9l2cs7pM9nley6dgeXC2Rgp9b2g', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU0N1azEyWWNWU0R4ckJSam13THk3am13VWJyeXZKQ0ZqNjdrYUdseiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZS92YXNoaS1jcmVlay0yIjtzOjU6InJvdXRlIjtzOjE1OiJzY2hlZHVsZS5zaW5nbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770878107),
('KzYQ0u2Y1CIkMLE0TpcrsjLI4wqPbuRbQ7FJrHc2', NULL, '35.195.71.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSzJweEM5dTVCSHhMdElVaTJxS0hqSW42VmJ5bEN4VE1uZ2NrWUs3bCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vd3d3LmluZGlhc3dpbGQuY29tL2NvbnRhY3QtdXMiO3M6NToicm91dGUiO3M6MTA6ImNvbnRhY3QtdXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770859754),
('l0PqAyHJy42gO7OUUnbDdPDQB9TUXjBUxDnSL9SJ', NULL, '35.195.71.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQXJYSVJDeEpuNERMVXZRT2JEQ3N0bmFWS2FObkYxMHpEaUFjblB1WSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vd3d3LmluZGlhc3dpbGQuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770859771),
('NcScsHoqZ902u8ewQx5o5qrpogwWUhSF51u2lKiU', NULL, '198.244.168.98', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlQ1TXhnd3JDQkJ0cUhNelk1UnZhZ2wzdmxuNlR2eEx4UFBxcVJDMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjI6Imh0dHBzOi8vaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770858368),
('OKPDRP0zYuBDWf3qxihJvbb42ZSKAleicagnXPzT', NULL, '204.48.27.71', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZEpOTW9WU2YyYzhuY1RoVzdOTzI5bVE3QzFtTU1OeHVQS3pTNmdBRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770892069),
('puzFXN5x9X8e2upTAhZdneNMGgjzmVzcFeRGixB8', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2xucUNVemd3Smo4SXo1emRGVVVzejVPUnlEMDRYZ0YxQU00cm1LRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZS9zdW4tZ2FyZGVuIjtzOjU6InJvdXRlIjtzOjE1OiJzY2hlZHVsZS5zaW5nbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770878109),
('qhY1VyqQIU23nhsWTK8THxZR6SGzNCXhoFsFxrfm', NULL, '49.51.39.209', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVGI4QUVUMUIybDRua3paUTlkYmdtTmtkUDNWd0RJeXN6TFlkZmxkeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbSI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770881251),
('qVqBLm2GCGX35g4WQgRpxYKL3br3BWGfP5qJCekD', NULL, '81.29.142.100', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.164 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWHVDdDgwQllGaVF1M1Y1S3dqMDRWQzd2QlA0Zk5xeTdFU2duTmZhWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770888560),
('r0QvPuAQsKTflK1DVnWdWnVU2luvmv20KwaTEkxd', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZlNUSk1UNkJTUFpTeDJBWHlHUjNTQ24wbkJhUGRFMERuSUdkVnl1dSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjc6ImdhbGxlcnkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770878106),
('sKPGJkPJ9BoUSqPoYBGevRvUrEN91TnaypIieGjU', NULL, '45.148.10.120', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUm50YzRzYmZMUmtYa0F5ZlZDdkYzWlRYTUNxNG9RQWM5Sk5IaHVCbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vd3d3LmluZGlhc3dpbGQuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770886817),
('T5SPLHQ4g9SSa1zkxvruA1NQNEJGgB5lVaF908bg', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSHhyaE02RTJMakYzZDl0SDRsVllvaDhtSzlYdElBazYzeFU2c2RwMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZS9wYXNoYW4tbGFrZS0zIjtzOjU6InJvdXRlIjtzOjE1OiJzY2hlZHVsZS5zaW5nbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770878108),
('tarUfP89caNfU1ODNypmB9qNGvQG7jj7liuCYJH7', NULL, '138.68.180.18', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUFd3OE8zYmducXpGOGhNaXVtT2RDYUVkbG8ycGxVek1qM0FqS29DcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9jb250YWN0LXVzIjtzOjU6InJvdXRlIjtzOjEwOiJjb250YWN0LXVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770878107),
('VQb2tuoxQNWUxoxSOhQ3VPCCleJ3jl0dCLvKPtUN', NULL, '35.195.71.53', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibUd0MXEwTEdzZXpPbEtkQWt5MWQ1UTg5VFBGcUlmd3pnMHFLTFV3RSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vaW5kaWFzd2lsZC5jb20vY29udGFjdC11cyI7czo1OiJyb3V0ZSI7czoxMDoiY29udGFjdC11cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770859749),
('vs3ePlhjbhGmwF3JFp0mbMtBV4yrbXe7Eb75Yl7O', NULL, '192.71.18.116', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmtUR0JNUEtJb3VJYzZRS3FXZVdZRkNpQ1BmV1RMRW0xQUVLSFFIQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZS92YXNoaS1jcmVlay0yIjtzOjU6InJvdXRlIjtzOjE1OiJzY2hlZHVsZS5zaW5nbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770872018),
('xI5fIVRfAyMRsS0ELnftl8AxV9UOk5lQSVc5LYtQ', NULL, '178.73.254.185', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Agency/93.8.2357.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicEtzMmRlQXNkY2xEcHZrdzhXZmtIb2E5dW42dnpIU1ZPYXlyUExXcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9pbmRpYXN3aWxkLmNvbS9zY2hlZHVsZS9wYXNoYW4tbGFrZS0zIjtzOjU6InJvdXRlIjtzOjE1OiJzY2hlZHVsZS5zaW5nbGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770872018),
('yMhuIm0nbOvPGXU4tFUjETYgP3sCbFiYMGSvaxBr', NULL, '74.7.243.233', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiblYxMFY2OTdsMVRKbmF2VFlFVm83eEpuN0gwd051c25wZUltOXM5bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vd3d3LmluZGlhc3dpbGQuY29tIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770856134),
('ZWhUGz3khsGYJS9PHOTBWIzNy3aTx3qoNh2rqQa7', NULL, '45.148.10.120', '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2FnRDNKcEZtVFVZTk1HUnZFZ2FtTUF0OExFRG5Ib0JGcUdUMFMxVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHA6Ly93d3cuaW5kaWFzd2lsZC5jb20iO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770886839);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Admin User', 'admin@example.com', NULL, '$2y$12$2WsiDVcN10HI9pShfu2fb.Z9HhO5hdSCaQpyDvs93UNtwnJcVxg/C', NULL, '2025-12-26 01:36:10', '2025-12-26 01:36:10'),
(2, 'user', 'Normal User', 'user@example.com', NULL, '$2y$12$tWLsRCh9VEsIAaaRRo936.mzEVnLn0woA/QAp/x8U24Cx3s0j2Kq.', NULL, '2025-12-26 01:36:11', '2025-12-26 01:36:11');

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
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_page_content`
--
ALTER TABLE `contact_page_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `footer_content`
--
ALTER TABLE `footer_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_page_content`
--
ALTER TABLE `gallery_page_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `header_content`
--
ALTER TABLE `header_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_page_banner`
--
ALTER TABLE `home_page_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_page_content`
--
ALTER TABLE `home_page_content`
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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedule_page_content`
--
ALTER TABLE `schedule_page_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedule_register`
--
ALTER TABLE `schedule_register`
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
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `contact_page_content`
--
ALTER TABLE `contact_page_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `footer_content`
--
ALTER TABLE `footer_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `gallery_page_content`
--
ALTER TABLE `gallery_page_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `header_content`
--
ALTER TABLE `header_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_page_banner`
--
ALTER TABLE `home_page_banner`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_page_content`
--
ALTER TABLE `home_page_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `schedule_page_content`
--
ALTER TABLE `schedule_page_content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schedule_register`
--
ALTER TABLE `schedule_register`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
