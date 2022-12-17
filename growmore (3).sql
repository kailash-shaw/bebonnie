-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 08, 2022 at 04:42 AM
-- Server version: 5.7.36
-- PHP Version: 8.1.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `growmore`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `profile_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_time` timestamp NULL DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `first_name`, `last_name`, `phone`, `address`, `email`, `profile_image`, `email_verified_at`, `password`, `remember_token`, `login_time`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Grow', 'More', '1111111', '1111111', 'admin@yopmail.com', '30112022123546.png', NULL, '$2y$10$UrY5.hUzHapxccm6PTdZC.RSPUeIu.SAPlTTjGr8W3RCSN9CNe9XG', NULL, '2022-12-07 01:12:09', 1, '2022-11-25 08:16:12', '2022-12-07 01:12:09');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
CREATE TABLE IF NOT EXISTS `banners` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `heading` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `heading`, `image`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'slider1', 'slider', '01122022132547.jpg', '&lt;p&gt;Welcome To&lt;/p&gt;\r\n\r\n&lt;h1&gt;Grow &amp;amp; More&lt;/h1&gt;\r\n\r\n&lt;p&gt;A new-age advisory firm&lt;/p&gt;', '1', '2022-11-30 00:47:45', '2022-12-01 07:59:43'),
(2, 'slider2', 'slider2', '01122022133208.jpg', '&lt;p&gt;Grow &amp;amp; More&lt;/p&gt;\r\n\r\n&lt;h1&gt;We Help To Push Your&lt;br /&gt;\r\nBusiness To The Top Level&lt;/h1&gt;', '1', '2022-12-01 08:00:32', '2022-12-01 08:02:08'),
(3, 'slider3', 'slider3', '01122022133145.jpg', '&lt;p&gt;Grow &amp;amp; More&lt;/p&gt;\r\n\r\n&lt;h1&gt;Consultancy Agency&lt;br /&gt;\r\nFor Your Business&lt;/h1&gt;', '1', '2022-12-01 08:01:45', '2022-12-01 08:01:45');

-- --------------------------------------------------------

--
-- Table structure for table `board_of_directors`
--

DROP TABLE IF EXISTS `board_of_directors`;
CREATE TABLE IF NOT EXISTS `board_of_directors` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `designation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `heading` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `meta_keyword` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `board_of_directors`
--

INSERT INTO `board_of_directors` (`id`, `title`, `designation`, `heading`, `image`, `short_description`, `description`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Lorem ipsum', 'Founder and Executive Chairman', NULL, '02122022105342.jpg', 'Some quick example text to build on the card title and make up the\r\n                                    bulk\r\n                                    of the card\'s content.', '&lt;p&gt;Some quick example text to build on the card title and make up the bulk of the card&amp;#39;s content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-11-29 06:01:24', '2022-12-02 05:48:03'),
(2, 'Lorem ipsum', 'Joint Managing Director', NULL, '02122022113141.jpg', 'Some quick example text to build on the card title and make up the bulk of the card\'s content.', '&lt;p&gt;Some quick example text to build on the card title and make up the bulk of the card&amp;#39;s content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 06:00:24', '2022-12-02 06:03:29'),
(3, 'Lorem ipsum', 'Director', NULL, '02122022113030.jpg', 'Some quick example text to build on the card title and make up the\r\n                                    bulk\r\n                                    of the card\'s content.', '&lt;p&gt;Some quick example text to build on the card title and make up the bulk of the card&amp;#39;s content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 06:00:30', '2022-12-02 06:00:30');

-- --------------------------------------------------------

--
-- Table structure for table `cms`
--

DROP TABLE IF EXISTS `cms`;
CREATE TABLE IF NOT EXISTS `cms` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `meta_keyword` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cms_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms`
--

INSERT INTO `cms` (`id`, `title`, `slug`, `image`, `description`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(3, 'about us', 'about-us', '01122022103300.jpg', '&lt;div class=&quot;row&quot;&gt;\r\n&lt;div class=&quot;col-lg-5 mb-4 text-center&quot;&gt;&lt;img alt=&quot;industry&quot; class=&quot;img-fluid img-welcome&quot; src=&quot;/ckfinder/userfiles/images/about-us/intro-au.jpg&quot; /&gt;&lt;/div&gt;\r\n\r\n&lt;div class=&quot;col-lg-7&quot;&gt;\r\n&lt;div class=&quot;content&quot;&gt;\r\n&lt;h3&gt;Welcome To Grow &amp;amp; More&lt;/h3&gt;\r\n\r\n&lt;h2&gt;We Are The Leading Business Consultants&lt;/h2&gt;\r\n\r\n&lt;p class=&quot;common-text-justify&quot;&gt;Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&amp;#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.&lt;/p&gt;\r\n\r\n&lt;p class=&quot;common-text-justify&quot;&gt;It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;/p&gt;\r\n&lt;/div&gt;\r\n&lt;/div&gt;\r\n&lt;/div&gt;', 'about us', 'about us', '1', '2022-12-01 05:03:00', '2022-12-02 08:45:38'),
(4, 'contact us', 'contact-us', '01122022103342.jpg', '&lt;div class=&quot;col-md-12 mb-5&quot;&gt;\r\n&lt;h3&gt;Get in touch with us&lt;/h3&gt;\r\n\r\n&lt;p&gt;Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eligendi quo dolores minima ullam, quos officia inventore consequatur saepe culpa, cupiditate delectus expedita enim facere magni incidunt? Accusantium veniam corrupti soluta.&lt;/p&gt;\r\n&lt;/div&gt;', 'contact us', 'contact us', '1', '2022-12-01 05:03:42', '2022-12-02 09:04:12');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_11_25_084210_create_admins_table', 2),
(6, '2022_11_26_134657_create_cms_table', 3),
(7, '2022_11_29_052416_create_services_table', 4),
(8, '2022_11_29_074426_create_testimonials_table', 5),
(9, '2022_11_29_105209_create_user_feedback_table', 6),
(10, '2022_11_29_105316_create_board_of_directors_table', 6),
(11, '2022_11_30_055830_create_banners_table', 7),
(12, '2022_11_30_062340_create_site_settings_table', 8),
(13, '2022_12_06_072613_create_news_letter_users_table', 9),
(14, '2022_12_06_073018_create_news_letters_table', 9),
(15, '2022_12_06_112316_create_news_letter_user_relations_table', 9),
(16, '2022_12_07_130936_create_notifications_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `news_letters`
--

DROP TABLE IF EXISTS `news_letters`;
CREATE TABLE IF NOT EXISTS `news_letters` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news_letters`
--

INSERT INTO `news_letters` (`id`, `title`, `subject`, `description`, `status`, `created_at`, `updated_at`) VALUES
(2, 'welcome', 'welcome to grow & more', '&lt;p&gt;asas&lt;/p&gt;', '1', '2022-12-06 06:49:25', '2022-12-06 06:49:25');

-- --------------------------------------------------------

--
-- Table structure for table `news_letter_users`
--

DROP TABLE IF EXISTS `news_letter_users`;
CREATE TABLE IF NOT EXISTS `news_letter_users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `news_letter_users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news_letter_users`
--

INSERT INTO `news_letter_users` (`id`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'kailash@yopmail.com', '1', NULL, '2022-12-06 07:50:24'),
(2, 'riya@yopmail.com', '1', NULL, NULL),
(3, 'kailash2@yopmail.com', '1', '2022-12-07 05:39:05', '2022-12-07 05:39:05'),
(4, 'supratim@yopmail.com', '1', '2022-12-07 05:39:36', '2022-12-07 05:39:36'),
(5, 'dhirendra@yopmail.com', '1', '2022-12-07 05:42:12', '2022-12-07 05:42:12'),
(6, 'asas@yopmail.com', '1', '2022-12-07 05:42:49', '2022-12-07 05:42:49');

-- --------------------------------------------------------

--
-- Table structure for table `news_letter_user_relations`
--

DROP TABLE IF EXISTS `news_letter_user_relations`;
CREATE TABLE IF NOT EXISTS `news_letter_user_relations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `news_letter_user_id` int(10) UNSIGNED DEFAULT NULL,
  `news_letter_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news_letter_user_relations`
--

INSERT INTO `news_letter_user_relations` (`id`, `news_letter_user_id`, `news_letter_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '1', '2022-12-07 03:13:02', '2022-12-07 03:13:02'),
(2, 2, 2, '1', '2022-12-07 03:13:02', '2022-12-07 03:13:02');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_count` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `meta_keyword` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `service_count`, `image`, `short_description`, `description`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Lorem ipsum', 'Service Two', '02122022065641.jpg', 'Some quick example text to build on the card title and make up\r\n                                    the bulk of the card\'s content.', '&lt;p&gt;Some quick example text to build on the card title and make up the bulk of the card&amp;#39;s content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 01:26:41', '2022-12-02 01:26:41'),
(2, 'Lorem ipsum', 'Service One', '02122022065515.jpg', 'Some quick example text to build on the card title and make up\r\n                                         the bulk of the card\'s content.', '&lt;p&gt;Some quick example text to build on the card title and make up the bulk of the card&amp;#39;s content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 01:25:15', '2022-12-02 01:25:15'),
(4, 'Lorem ipsum', 'Service Three', '02122022065957.jpg', 'Some quick example text to build on the card title and make up\r\n                                    the bulk of the card\'s content.', '&lt;p&gt;Some quick example text to build on the card title and make up the bulk of the card&amp;#39;s content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 01:29:57', '2022-12-02 01:29:57');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone1` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email1` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address1` text COLLATE utf8mb4_unicode_ci,
  `address2` text COLLATE utf8mb4_unicode_ci,
  `site_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `indeed_link` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_link` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_link` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_link` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_logo` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_text` text COLLATE utf8mb4_unicode_ci,
  `google_map` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_name`, `phone1`, `phone2`, `email1`, `email2`, `address1`, `address2`, `site_url`, `indeed_link`, `facebook_link`, `twitter_link`, `instagram_link`, `logo`, `footer_logo`, `footer_text`, `google_map`, `description`, `created_at`, `updated_at`) VALUES
(1, 'grow more', '(+965) 1234 56 78', '(+965) 1234 56 79', 'info@growandmore.co', 'malnasiri@growandmore.co,', 'lNiu Collaborative Community,\r\n Business District 1\r\n(Al Seif 1st Floor)\r\nQibla, KW', NULL, 'http://growmore.local', 'https://in.indeed.com/?r=us', 'https://www.facebook.com/', 'https://twitter.com/', 'https://www.instagram.com/', '06122022063324.jpg', '06122022064359.jpg', 'Business Consulting and Advisory Services Firm, based in Kuwait, operating all over GCC and MENA Regions.', '<iframe  src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d66192.16702824722!2d47.949091860437086!3d29.317622522875094!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3fc5363fbeea51a1%3A0x74726bcd92d8edd2!2sKuwait!5e0!3m2!1sen!2sin!4v1669380283972!5m2!1sen!2sin\"\r\n                                    style=\"border:0; width: 100%; height: 360px;\" allowfullscreen=\"\" loading=\"lazy\"\r\n                                    referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '&lt;p&gt;lklklk&lt;/p&gt;', NULL, '2022-12-06 01:13:59');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `meta_keyword` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `title`, `image`, `short_description`, `description`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Lorem ipsum', '02122022061920.png', 'In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document or a\r\n                                    typeface without relying on meaningful content.', '&lt;p&gt;In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document or a typeface without relying on meaningful content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 00:49:20', '2022-12-02 00:49:20'),
(4, 'Lorem ipsum', '02122022064232.png', 'In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document.', '&lt;p&gt;In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document.&lt;/p&gt;\r\n\r\n&lt;p&gt;Lorem ipsum&lt;/p&gt;', 'In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document.', 'In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document.', '1', '2022-12-02 01:12:32', '2022-12-02 01:12:32'),
(5, 'Lorem ipsum', '02122022064332.png', 'In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document.', '&lt;p&gt;In publishing and graphic design, Lorem ipsum is a placeholder text commonly used to demonstrate the visual form of a document.&lt;/p&gt;\r\n\r\n&lt;p&gt;Lorem ipsum&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 01:13:32', '2022-12-02 01:13:32'),
(6, 'Lorem ipsum', '02122022072538.png', 'In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document or\r\n                                    a\r\n                                    typeface without relying on meaningful content.', '&lt;p class=&quot;cust-comment&quot;&gt;In publishing and graphic design, Lorem ipsum is a\r\n                                    placeholder text commonly used to demonstrate the visual form of a document or\r\n                                    a\r\n                                    typeface without relying on meaningful content.&lt;/p&gt;', 'Lorem ipsum', 'Lorem ipsum', '1', '2022-12-02 01:55:38', '2022-12-02 01:55:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_feedback`
--

DROP TABLE IF EXISTS `user_feedback`;
CREATE TABLE IF NOT EXISTS `user_feedback` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('1','2','3') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_feedback`
--

INSERT INTO `user_feedback` (`id`, `name`, `email`, `description`, `status`, `created_at`, `updated_at`) VALUES
(2, 'kailash', 'kailash@yopmail.com', 'demo', '1', '2022-12-02 07:05:41', '2022-12-02 07:05:41'),
(3, 'kailash', 'kailash@yopmail.com', 'demo', '1', '2022-12-02 07:06:23', '2022-12-02 07:06:23');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
