-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: quan_ly_seminar
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_created_at_index` (`created_at`),
  KEY `activity_logs_action_index` (`action`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'system.seed','Khởi tạo dữ liệu mẫu hệ thống quản lý seminar học thuật Khoa CNTT',NULL,NULL,'127.0.0.1','2026-11-19 06:21:24','2026-11-19 06:21:24'),(2,1,'registration.approve','Đã phê duyệt đăng ký của Nguyễn Thống Nhứt vào seminar \'Hướng dẫn viết bài báo khoa học & báo cáo đồ án khóa 2024\'','App\\Models\\Registration',28,'127.0.0.1','2026-11-27 03:43:40','2026-11-27 03:43:40'),(3,1,'registration.approve','Đã phê duyệt đăng ký của Nguyễn Văn A vào seminar \'Hướng dẫn viết bài báo khoa học & báo cáo đồ án khóa 2024\'','App\\Models\\Registration',29,'127.0.0.1','2026-11-27 03:43:43','2026-11-27 03:43:43'),(4,1,'seminar.update','Đã cập nhật thông tin seminar: Hướng dẫn viết bài báo khoa học & báo cáo đồ án khóa 2024','App\\Models\\Seminar',7,'127.0.0.1','2026-12-03 07:24:55','2026-12-03 07:24:55'),(5,1,'seminar.update','Đã cập nhật thông tin seminar: Workshop thực hành: Bảo mật ứng dụng Web OWASP Top 10','App\\Models\\Seminar',6,'127.0.0.1','2026-12-03 07:26:38','2026-12-03 07:26:38'),(6,1,'seminar.update','Đã cập nhật thông tin seminar: Hướng dẫn viết bài báo khoa học & báo cáo đồ án khóa 2024','App\\Models\\Seminar',7,'127.0.0.1','2026-12-03 07:27:24','2026-12-03 07:27:24'),(7,1,'seminar.update','Đã cập nhật thông tin seminar: Xây dựng website với Laravel từ con số 0','App\\Models\\Seminar',4,'127.0.0.1','2026-12-03 07:28:18','2026-12-03 07:28:18'),(8,1,'seminar.update','Đã cập nhật thông tin seminar: Workshop thực hành: Bảo mật ứng dụng Web OWASP Top 10','App\\Models\\Seminar',6,'127.0.0.1','2026-12-03 09:35:35','2026-12-03 09:35:35'),(9,1,'user.role','Đã đổi vai trò của Nguyễn Thống Nhứt thành: Ban tổ chức (Admin)','App\\Models\\User',4,'127.0.0.1','2026-12-03 09:41:34','2026-12-03 09:41:34'),(10,1,'user.role','Đã đổi vai trò của Nguyễn Thống Nhứt thành: Sinh viên / Người tham dự','App\\Models\\User',4,'127.0.0.1','2026-12-19 05:10:59','2026-12-19 05:10:59'),(11,1,'user.role','Đã đổi vai trò của Nguyễn Thống Nhứt thành: Ban tổ chức','App\\Models\\User',4,'127.0.0.1','2026-12-19 05:11:15','2026-12-19 05:11:15'),(12,1,'user.status','Đã khóa tài khoản của Ban tổ chức.','App\\Models\\User',10,'127.0.0.1','2026-12-19 05:11:18','2026-12-19 05:11:18'),(13,1,'user.status','Đã mở khóa tài khoản cho Ban tổ chức.','App\\Models\\User',10,'127.0.0.1','2026-12-19 05:11:22','2026-12-19 05:11:22'),(14,1,'registration.checkin','Điểm danh cho Quản trị viên tại seminar \'Từ ý tưởng đến startup: kinh nghiệm của sinh viên công nghệ\'','App\\Models\\Registration',31,'127.0.0.1','2026-12-19 05:12:30','2026-12-19 05:12:30'),(15,1,'registration.checkout','Check-out cho Quản trị viên tại seminar \'Từ ý tưởng đến startup: kinh nghiệm của sinh viên công nghệ\'','App\\Models\\Registration',31,'127.0.0.1','2026-12-19 05:12:34','2026-12-19 05:12:34'),(16,1,'registration.undo_checkin','Hủy điểm danh của Quản trị viên tại seminar \'Từ ý tưởng đến startup: kinh nghiệm của sinh viên công nghệ\'','App\\Models\\Registration',31,'127.0.0.1','2026-12-19 05:12:39','2026-12-19 05:12:39'),(17,NULL,'report.export_students','Xuất bảng tổng hợp điểm danh & điểm rèn luyện của 8 sinh viên',NULL,NULL,'127.0.0.1','2026-12-27 14:57:51','2026-12-27 14:57:51'),(18,NULL,'report.export_students','Xuất bảng tổng hợp điểm danh & điểm rèn luyện của 8 sinh viên',NULL,NULL,'127.0.0.1','2026-12-27 16:03:59','2026-12-27 16:03:59');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Công nghệ thông tin','2026-11-19 06:21:24','2026-11-19 06:21:24'),(2,'Trí tuệ nhân tạo','2026-11-19 06:21:24','2026-11-19 06:21:24'),(3,'Khởi nghiệp','2026-11-19 06:21:24','2026-11-19 06:21:24'),(4,'Kỹ năng nghiên cứu','2026-11-19 06:21:24','2026-11-19 06:21:24'),(5,'An toàn thông tin','2026-11-19 06:21:24','2026-11-19 06:21:24');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedbacks`
--

DROP TABLE IF EXISTS `feedbacks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `feedbacks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `seminar_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `feedbacks_seminar_id_user_id_unique` (`seminar_id`,`user_id`),
  KEY `feedbacks_user_id_foreign` (`user_id`),
  CONSTRAINT `feedbacks_seminar_id_foreign` FOREIGN KEY (`seminar_id`) REFERENCES `seminars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedbacks`
--

LOCK TABLES `feedbacks` WRITE;
/*!40000 ALTER TABLE `feedbacks` DISABLE KEYS */;
INSERT INTO `feedbacks` VALUES (1,1,3,5,'Nội dung trình bày rất thực tế, diễn giả giải thích dễ hiểu và nhiệt tình.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(2,1,4,5,'Buổi seminar giúp mình nắm rõ quy trình làm đồ án và có thêm tài liệu hữu ích.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(3,1,5,5,'Hội trường tổ chức chuyên nghiệp, phần điểm danh bằng mã QR rất nhanh gọn.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(4,1,6,4,'Kiến thức bám sát thực tiễn ngành CNTT, mong khoa tổ chức thêm nhiều chuyên đề tương tự.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(5,2,3,5,'Nội dung trình bày rất thực tế, diễn giả giải thích dễ hiểu và nhiệt tình.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(6,2,4,5,'Buổi seminar giúp mình nắm rõ quy trình làm đồ án và có thêm tài liệu hữu ích.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(7,2,5,5,'Hội trường tổ chức chuyên nghiệp, phần điểm danh bằng mã QR rất nhanh gọn.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(8,2,6,4,'Kiến thức bám sát thực tiễn ngành CNTT, mong khoa tổ chức thêm nhiều chuyên đề tương tự.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(9,3,3,5,'Nội dung trình bày rất thực tế, diễn giả giải thích dễ hiểu và nhiệt tình.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(10,3,4,5,'Buổi seminar giúp mình nắm rõ quy trình làm đồ án và có thêm tài liệu hữu ích.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(11,3,5,5,'Hội trường tổ chức chuyên nghiệp, phần điểm danh bằng mã QR rất nhanh gọn.','2026-11-19 06:21:24','2026-11-19 06:21:24'),(12,3,6,4,'Kiến thức bám sát thực tiễn ngành CNTT, mong khoa tổ chức thêm nhiều chuyên đề tương tự.','2026-11-19 06:21:24','2026-11-19 06:21:24');
/*!40000 ALTER TABLE `feedbacks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_21_000001_create_seminar_tables',1),(5,'2026_11_17_000001_add_high_priority_features_columns',1),(6,'2026_11_17_000002_add_medium_priority_features',1),(7,'2026_11_17_000003_add_extended_features',1),(8,'2026_12_17_073702_add_performance_indexes_and_question_upvotes_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `registrations`
--

DROP TABLE IF EXISTS `registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `seminar_id` bigint unsigned NOT NULL,
  `status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registered',
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `checked_out_at` timestamp NULL DEFAULT NULL,
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrations_user_id_seminar_id_unique` (`user_id`,`seminar_id`),
  KEY `registrations_seminar_id_status_index` (`seminar_id`,`status`),
  KEY `registrations_checked_in_at_index` (`checked_in_at`),
  KEY `registrations_status_reminder_sent_at_index` (`status`,`reminder_sent_at`),
  CONSTRAINT `registrations_seminar_id_foreign` FOREIGN KEY (`seminar_id`) REFERENCES `seminars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `registrations`
--

LOCK TABLES `registrations` WRITE;
/*!40000 ALTER TABLE `registrations` DISABLE KEYS */;
INSERT INTO `registrations` VALUES (1,3,1,'attended','2026-10-05 06:50:00','2026-10-05 08:55:00',NULL,'2026-10-01 08:00:00','2026-10-05 08:55:00'),(2,4,1,'attended','2026-10-05 06:50:00','2026-10-05 08:55:00',NULL,'2026-10-01 11:07:00','2026-10-05 08:55:00'),(3,5,1,'attended','2026-10-05 06:50:00','2026-10-05 08:55:00',NULL,'2026-10-01 14:14:00','2026-10-05 08:55:00'),(4,6,1,'attended','2026-10-05 06:50:00','2026-10-05 08:55:00',NULL,'2026-10-01 17:21:00','2026-10-05 08:55:00'),(5,7,1,'registered',NULL,NULL,NULL,'2026-10-01 20:28:00','2026-10-01 20:28:00'),(6,3,2,'attended','2026-10-30 06:50:00','2026-10-30 08:55:00',NULL,'2026-10-26 08:00:00','2026-10-30 08:55:00'),(7,4,2,'attended','2026-10-30 06:50:00','2026-10-30 08:55:00',NULL,'2026-10-26 11:07:00','2026-10-30 08:55:00'),(8,5,2,'attended','2026-10-30 06:50:00','2026-10-30 08:55:00',NULL,'2026-10-26 14:14:00','2026-10-30 08:55:00'),(9,6,2,'attended','2026-10-30 06:50:00','2026-10-30 08:55:00',NULL,'2026-10-26 17:21:00','2026-10-30 08:55:00'),(10,7,2,'attended','2026-10-30 06:50:00','2026-10-30 08:55:00',NULL,'2026-10-26 20:28:00','2026-10-30 08:55:00'),(11,8,2,'attended','2026-10-30 06:50:00','2026-10-30 08:55:00',NULL,'2026-10-26 23:35:00','2026-10-30 08:55:00'),(12,9,2,'registered',NULL,NULL,NULL,'2026-10-27 02:42:00','2026-10-27 02:42:00'),(13,3,3,'attended','2026-11-12 06:50:00','2026-11-12 08:55:00',NULL,'2026-11-08 08:00:00','2026-11-12 08:55:00'),(14,4,3,'attended','2026-11-12 06:50:00','2026-11-12 08:55:00',NULL,'2026-11-08 11:07:00','2026-11-12 08:55:00'),(15,5,3,'attended','2026-11-12 06:50:00','2026-11-12 08:55:00',NULL,'2026-11-08 14:14:00','2026-11-12 08:55:00'),(16,6,3,'attended','2026-11-12 06:50:00','2026-11-12 08:55:00',NULL,'2026-11-08 17:21:00','2026-11-12 08:55:00'),(17,7,3,'attended','2026-11-12 06:50:00','2026-11-12 08:55:00',NULL,'2026-11-08 20:28:00','2026-11-12 08:55:00'),(18,8,3,'registered',NULL,NULL,NULL,'2026-11-08 23:35:00','2026-11-08 23:35:00'),(19,3,4,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(20,4,4,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(21,5,4,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(22,6,4,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(23,3,6,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(24,4,6,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(25,5,6,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(26,6,6,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-12-03 07:26:37'),(28,4,7,'registered',NULL,NULL,NULL,'2026-11-19 06:21:24','2026-11-27 03:43:40'),(29,3,7,'registered',NULL,NULL,NULL,'2026-11-27 03:42:48','2026-11-27 03:43:43'),(31,1,8,'registered',NULL,NULL,NULL,'2026-12-02 08:19:25','2026-12-19 05:12:39');
/*!40000 ALTER TABLE `registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seminar_question_upvotes`
--

DROP TABLE IF EXISTS `seminar_question_upvotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seminar_question_upvotes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `seminar_question_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `seminar_question_upvotes_seminar_question_id_user_id_unique` (`seminar_question_id`,`user_id`),
  KEY `seminar_question_upvotes_user_id_foreign` (`user_id`),
  CONSTRAINT `seminar_question_upvotes_seminar_question_id_foreign` FOREIGN KEY (`seminar_question_id`) REFERENCES `seminar_questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seminar_question_upvotes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seminar_question_upvotes`
--

LOCK TABLES `seminar_question_upvotes` WRITE;
/*!40000 ALTER TABLE `seminar_question_upvotes` DISABLE KEYS */;
/*!40000 ALTER TABLE `seminar_question_upvotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seminar_questions`
--

DROP TABLE IF EXISTS `seminar_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seminar_questions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `seminar_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci,
  `answered_at` timestamp NULL DEFAULT NULL,
  `upvotes` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seminar_questions_seminar_id_foreign` (`seminar_id`),
  KEY `seminar_questions_user_id_foreign` (`user_id`),
  CONSTRAINT `seminar_questions_seminar_id_foreign` FOREIGN KEY (`seminar_id`) REFERENCES `seminars` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seminar_questions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seminar_questions`
--

LOCK TABLES `seminar_questions` WRITE;
/*!40000 ALTER TABLE `seminar_questions` DISABLE KEYS */;
INSERT INTO `seminar_questions` VALUES (1,1,3,'Tài liệu slide của buổi chuyên đề có thể tải lại ở đâu ạ?','Ban tổ chức đã đính kèm trực tiếp ngay trên trang chi tiết buổi seminar để sinh viên tải về tham khảo.','2026-10-05 10:00:00',4,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(2,2,3,'Tài liệu slide của buổi chuyên đề có thể tải lại ở đâu ạ?','Ban tổ chức đã đính kèm trực tiếp ngay trên trang chi tiết buổi seminar để sinh viên tải về tham khảo.','2026-10-30 10:00:00',5,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(3,3,3,'Tài liệu slide của buổi chuyên đề có thể tải lại ở đâu ạ?','Ban tổ chức đã đính kèm trực tiếp ngay trên trang chi tiết buổi seminar để sinh viên tải về tham khảo.','2026-11-12 10:00:00',6,'2026-11-19 06:21:24','2026-11-19 06:21:24'),(4,4,4,'Sinh viên tham dự có cần mang theo laptop cài sẵn Laragon không ạ?','Khuyến khích các bạn mang laptop đã cài Laragon (PHP 8.3 + MySQL) để thực hành trực tiếp cùng diễn giả.','2026-11-19 04:21:24',5,'2026-11-19 06:21:24','2026-11-19 06:21:24');
/*!40000 ALTER TABLE `seminar_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seminars`
--

DROP TABLE IF EXISTS `seminars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seminars` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `agenda` text COLLATE utf8mb4_unicode_ci,
  `banner_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `speaker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `speaker_bio` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meeting_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `register_until` datetime NOT NULL,
  `capacity` int unsigned NOT NULL,
  `training_points` smallint unsigned NOT NULL DEFAULT '3',
  `target_cohort` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requires_approval` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seminars_category_id_foreign` (`category_id`),
  KEY `seminars_created_by_foreign` (`created_by`),
  KEY `seminars_status_starts_at_index` (`status`,`starts_at`),
  KEY `seminars_ends_at_index` (`ends_at`),
  KEY `seminars_register_until_index` (`register_until`),
  CONSTRAINT `seminars_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `seminars_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seminars`
--

LOCK TABLES `seminars` WRITE;
/*!40000 ALTER TABLE `seminars` DISABLE KEYS */;
INSERT INTO `seminars` VALUES (1,1,1,'Nhập môn Git, GitHub và quy trình làm việc nhóm hiệu quả','Buổi chuyên đề học thuật do Khoa Công nghệ thông tin tổ chức.\nSinh viên tham dự đầy đủ và điểm danh hợp lệ sẽ được ghi nhận điểm rèn luyện và cấp giấy chứng nhận trực tuyến.','14:00 - 14:15: Khai mạc và giới thiệu quy trình Git Flow\n14:15 - 15:15: Thực hành nhánh, Pull Request và xử lý xung đột\n15:15 - 16:00: Hỏi đáp và tổng kết',NULL,NULL,NULL,'ThS. Nguyễn Minh Trí','Giảng viên bộ môn Công nghệ phần mềm, 8 năm kinh nghiệm triển khai dự án doanh nghiệp.','Phòng B1.201',NULL,'2026-10-05 14:00:00','2026-10-05 16:00:00','2026-10-04 14:00:00',60,3,NULL,0,'open','2026-11-19 06:21:24','2026-11-19 06:21:24'),(2,2,1,'Ứng dụng Machine Learning trong phân tích dữ liệu học thuật','Buổi chuyên đề học thuật do Khoa Công nghệ thông tin tổ chức.\nSinh viên tham dự đầy đủ và điểm danh hợp lệ sẽ được ghi nhận điểm rèn luyện và cấp giấy chứng nhận trực tuyến.','14:00 - 14:20: Tổng quan bài toán phân tích dữ liệu\n14:20 - 15:20: Demo xây dựng mô hình dự đoán bằng Python\n15:20 - 16:00: Trao đổi cùng sinh viên nghiên cứu',NULL,NULL,NULL,'TS. Nguyễn Nhứt Lam','Tiến sĩ Khoa học Máy tính, chuyên sâu về Học máy và Khai phá dữ liệu.','Hội trường C7',NULL,'2026-10-30 14:00:00','2026-10-30 16:00:00','2026-10-29 14:00:00',80,5,NULL,0,'open','2026-11-19 06:21:24','2026-11-19 06:21:24'),(3,4,1,'Phương pháp tìm kiếm tài liệu và viết tổng quan nghiên cứu','Buổi chuyên đề học thuật do Khoa Công nghệ thông tin tổ chức.\nSinh viên tham dự đầy đủ và điểm danh hợp lệ sẽ được ghi nhận điểm rèn luyện và cấp giấy chứng nhận trực tuyến.','14:00 - 14:30: Khai thác IEEE Xplore, Google Scholar, Scopus\n14:30 - 15:30: Quản lý trích dẫn với Zotero và cấu trúc báo cáo\n15:30 - 16:00: Giải đáp thắc mắc đồ án cơ sở ngành',NULL,NULL,NULL,'PGS.TS. Phạm Thị Hương','Chủ nhiệm nhiều đề tài NCKH cấp trường và cấp tỉnh.','Phòng B2.104',NULL,'2026-11-12 14:00:00','2026-11-12 16:00:00','2026-11-11 14:00:00',50,4,NULL,0,'open','2026-11-19 06:21:24','2026-11-19 06:21:24'),(4,1,1,'Xây dựng website với Laravel từ con số 0','Buổi chia sẻ dành cho sinh viên và giảng viên quan tâm đến chủ đề này.\r\nNội dung gồm phần trình bày chuyên sâu của diễn giả và thời gian hỏi đáp trực tiếp.','14:00 - 14:20: Kiến trúc MVC và vòng đời Request trong Laravel\r\n14:20 - 15:20: Xây dựng CRUD với Eloquent ORM và MySQL\r\n15:20 - 16:00: Hỏi đáp và chia sẻ kinh nghiệm làm đồ án',NULL,NULL,NULL,'ThS. Trần Minh Khoa','Chuyên gia phát triển web Full-stack Laravel & Vue.js.','Phòng B1.201','https://meet.google.com/seminar-laravel-cntt','2026-12-22 14:00:00','2026-12-22 16:30:00','2026-12-21 23:59:00',60,4,NULL,0,'open','2026-11-19 06:21:24','2026-12-19 00:05:16'),(5,2,1,'Trí tuệ nhân tạo tạo sinh trong giáo dục đại học','Buổi chia sẻ dành cho sinh viên và giảng viên quan tâm đến chủ đề này.\nNội dung gồm phần trình bày chuyên sâu của diễn giả và thời gian hỏi đáp trực tiếp.','14:00 - 14:30: Xu hướng ứng dụng AI tạo sinh trong học tập\n14:30 - 15:30: Sử dụng AI có trách nhiệm và kiểm chứng mã nguồn\n15:30 - 16:00: Thảo luận mở cùng sinh viên',NULL,NULL,NULL,'TS. Lê Thu Hà','Giảng viên cao cấp chuyên ngành Trí tuệ nhân tạo & Xử lý ngôn ngữ tự nhiên.','Hội trường A',NULL,'2026-12-25 14:00:00','2026-12-25 16:30:00','2026-12-24 23:59:00',120,5,NULL,0,'open','2026-11-19 06:21:24','2026-12-19 00:05:16'),(6,5,1,'Workshop thực hành: Bảo mật ứng dụng Web OWASP Top 10','Buổi chia sẻ dành cho sinh viên và giảng viên quan tâm đến chủ đề này.\r\nNội dung gồm phần trình bày chuyên sâu của diễn giả và thời gian hỏi đáp trực tiếp.','14:00 - 14:30: Tổng quan lỗ hổng SQLi, XSS, CSRF\r\n14:30 - 15:30: Thực hành phòng chống trên ứng dụng Laravel\r\n15:30 - 16:00: Mini-CTF và trao quà',NULL,NULL,NULL,'ThS. Võ Thanh Tùng','Kỹ sư An toàn thông tin, chứng chỉ CEH & OSCP.','Phòng B7.102',NULL,'2026-12-28 14:00:00','2026-12-28 16:30:00','2026-12-27 23:59:00',50,5,NULL,0,'open','2026-11-19 06:21:24','2026-12-19 00:05:16'),(7,4,1,'Hướng dẫn viết bài báo khoa học & báo cáo đồ án khóa 2024','Buổi chia sẻ dành cho sinh viên và giảng viên quan tâm đến chủ đề này.\r\nNội dung gồm phần trình bày chuyên sâu của diễn giả và thời gian hỏi đáp trực tiếp.','14:00 - 14:30: Cấu trúc chuẩn của một báo cáo đồ án cơ sở ngành\r\n14:30 - 15:30: Cách thiết kế sơ đồ Use Case, ERD và kịch bản kiểm thử\r\n15:30 - 16:00: Góp ý trực tiếp đề cương sinh viên',NULL,NULL,NULL,'PGS.TS. Nguyễn Văn Sơn','Trưởng tiểu ban Nghiên cứu khoa học sinh viên Khoa CNTT.','Hội trường E2.203',NULL,'2027-01-04 14:00:00','2027-01-04 16:30:00','2027-01-03 23:59:00',100,4,'110124',1,'open','2026-11-19 06:21:24','2026-12-19 00:05:16'),(8,3,1,'Từ ý tưởng đến startup: kinh nghiệm của sinh viên công nghệ','Buổi chia sẻ dành cho sinh viên và giảng viên quan tâm đến chủ đề này.\nNội dung gồm phần trình bày chuyên sâu của diễn giả và thời gian hỏi đáp trực tiếp.','14:00 - 14:40: Hành trình gọi vốn và xây dựng sản phẩm MVP\n14:40 - 15:30: Những sai lầm thường gặp khi khởi nghiệp từ ghế nhà trường\n15:30 - 16:00: Giao lưu & kết nối thực tập',NULL,NULL,NULL,'Anh Phạm Quốc Bảo','Đồng sáng lập công ty giải pháp phần mềm giáo dục, cựu sinh viên Khoa CNTT.','Phòng B2.105',NULL,'2027-01-08 14:00:00','2027-01-08 16:30:00','2027-01-07 23:59:00',40,3,NULL,0,'open','2026-11-19 06:21:24','2026-12-19 00:05:16');
/*!40000 ALTER TABLE `seminars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `student_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_is_active_index` (`role`,`is_active`),
  KEY `users_student_code_index` (`student_code`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quản trị viên','admin@seminar.test',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS','hihrqdNG9oGe9NFsxxvykexqvuZkVdSkqNhBGNMKFlvRrtFdY6WuOR1I5bl7','2026-11-19 06:21:24','2026-12-19 04:06:16','admin',NULL,NULL,1),(2,'CTV Điểm danh','staff@seminar.test',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','staff',NULL,NULL,1),(3,'Nguyễn Văn A','sinhvien@seminar.test',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','user','110124001','0900000000',1),(4,'Nguyễn Thống Nhứt','110124142@st.tvu.edu.vn',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-12-19 06:31:49','user','110124142','0387878331',1),(5,'Trần Thị Mỹ Linh','linh.tran@st.tvu.edu.vn',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','user','110124002','0912345002',1),(6,'Lê Hoàng Minh','minh.le@st.tvu.edu.vn',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','user','110124003','0912345003',1),(7,'Phạm Gia Phúc','phuc.pham@st.tvu.edu.vn',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','user','110124004','0912345004',1),(8,'Võ Ngọc Tường Vy','vy.vo@st.tvu.edu.vn',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','user','110124005','0912345005',1),(9,'Đặng Quốc Khang','khang.dang@st.tvu.edu.vn',NULL,'$2y$12$0PGr4Yiuq5WFA0FPxR5V/O7lY80f8cY3fMgUu4tzDZpKTa8aQkLnS',NULL,'2026-11-19 06:21:24','2026-11-19 06:21:24','user','110123018','0912345006',1),(10,'Ban tổ chức','btc@seminar.test',NULL,'$2y$12$SqXE5owIB.PDnmgLq93n0.UinLmcgAis5wNFQxXumgeITMs7gZZVu',NULL,'2026-12-19 04:05:32','2026-12-19 05:11:22','organizer',NULL,NULL,1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-29  9:13:35
