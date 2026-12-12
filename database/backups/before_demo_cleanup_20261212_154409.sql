-- MariaDB dump 10.17  Distrib 10.4.11-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: university_db
-- ------------------------------------------------------
-- Server version	10.4.11-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `academic_years`
--

DROP TABLE IF EXISTS `academic_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_years` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `academic_years_year_unique` (`year`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_years`
--

LOCK TABLES `academic_years` WRITE;
/*!40000 ALTER TABLE `academic_years` DISABLE KEYS */;
INSERT INTO `academic_years` VALUES (1,'2024/2025','2024-09-01','2025-08-31',1,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(2,'2025/2026','2025-09-01','2026-08-31',0,'2026-12-11 13:40:47','2026-12-11 13:40:47');
/*!40000 ALTER TABLE `academic_years` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_module_action_index` (`module`,`action`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=109 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,1,'created','Login','POST /login (status 500)',NULL,NULL,'127.0.0.1','2026-12-12 07:21:26','2026-12-12 07:21:26'),(2,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 07:23:36','2026-12-12 07:23:36'),(3,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:24:09','2026-12-12 07:24:09'),(4,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 07:25:39','2026-12-12 07:25:39'),(5,1,'visited','Payments','Visited /payments',NULL,NULL,'127.0.0.1','2026-12-12 07:25:58','2026-12-12 07:25:58'),(6,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 07:26:01','2026-12-12 07:26:01'),(7,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 07:27:22','2026-12-12 07:27:22'),(8,1,'visited','Users','Visited /users/create',NULL,NULL,'127.0.0.1','2026-12-12 07:27:27','2026-12-12 07:27:27'),(9,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 07:28:00','2026-12-12 07:28:00'),(10,1,'visited','Permissions','Visited /permissions',NULL,NULL,'127.0.0.1','2026-12-12 07:28:08','2026-12-12 07:28:08'),(11,1,'visited','Roles','Visited /roles',NULL,NULL,'127.0.0.1','2026-12-12 07:28:17','2026-12-12 07:28:17'),(12,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 07:28:21','2026-12-12 07:28:21'),(13,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 07:30:54','2026-12-12 07:30:54'),(14,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:31:00','2026-12-12 07:31:00'),(15,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:36:53','2026-12-12 07:36:53'),(16,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 07:37:13','2026-12-12 07:37:13'),(17,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:37:36','2026-12-12 07:37:36'),(18,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:43:14','2026-12-12 07:43:14'),(19,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:43:46','2026-12-12 07:43:46'),(20,1,'updated','Settings','Updated institution settings for MWAMBANI HEALTH TRAINING INSTITUTE','App\\Models\\InstitutionSetting',1,'127.0.0.1','2026-12-12 07:44:13','2026-12-12 07:44:13'),(21,1,'updated','Settings','PUT /settings (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 07:44:13','2026-12-12 07:44:13'),(22,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 07:46:31','2026-12-12 07:46:31'),(23,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 07:47:00','2026-12-12 07:47:00'),(24,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 08:49:28','2026-12-12 08:49:28'),(25,1,'logout','Auth','Logged out of the system','App\\Models\\User',1,'127.0.0.1','2026-12-12 08:49:54','2026-12-12 08:49:54'),(26,1,'created','Login','POST /login (status 500)',NULL,NULL,'127.0.0.1','2026-12-12 08:50:21','2026-12-12 08:50:21'),(27,1,'created','Login','POST /login (status 500)',NULL,NULL,'127.0.0.1','2026-12-12 08:50:35','2026-12-12 08:50:35'),(28,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 08:50:43','2026-12-12 08:50:43'),(29,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 08:50:49','2026-12-12 08:50:49'),(30,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:51:08','2026-12-12 08:51:08'),(31,1,'visited','Users','Visited /users/create',NULL,NULL,'127.0.0.1','2026-12-12 08:51:13','2026-12-12 08:51:13'),(32,1,'deleted','Access Control','DELETE /users/8 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:51:29','2026-12-12 08:51:29'),(33,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:51:30','2026-12-12 08:51:30'),(34,1,'deleted','Access Control','DELETE /users/7 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:51:35','2026-12-12 08:51:35'),(35,1,'deleted','Access Control','DELETE /users/9 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:51:46','2026-12-12 08:51:46'),(36,1,'deleted','Access Control','DELETE /users/10 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:51:51','2026-12-12 08:51:51'),(37,1,'deleted','Access Control','DELETE /users/6 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:51:59','2026-12-12 08:51:59'),(38,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:52:01','2026-12-12 08:52:01'),(39,1,'deleted','Access Control','DELETE /users/5 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:52:05','2026-12-12 08:52:05'),(40,1,'deleted','Access Control','DELETE /users/4 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:52:10','2026-12-12 08:52:10'),(41,1,'visited','Users','Visited /users/2',NULL,NULL,'127.0.0.1','2026-12-12 08:52:22','2026-12-12 08:52:22'),(42,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:52:25','2026-12-12 08:52:25'),(43,1,'deleted','Access Control','DELETE /users/3 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:52:31','2026-12-12 08:52:31'),(44,1,'visited','Users','Visited /users/2',NULL,NULL,'127.0.0.1','2026-12-12 08:52:34','2026-12-12 08:52:34'),(45,1,'visited','Users','Visited /users/2/edit',NULL,NULL,'127.0.0.1','2026-12-12 08:52:38','2026-12-12 08:52:38'),(46,1,'updated','Access Control','PUT /users/2 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:52:59','2026-12-12 08:52:59'),(47,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:53:00','2026-12-12 08:53:00'),(48,1,'deleted','Access Control','DELETE /users/2 (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:53:10','2026-12-12 08:53:10'),(49,1,'visited','Users','Visited /users/create',NULL,NULL,'127.0.0.1','2026-12-12 08:53:14','2026-12-12 08:53:14'),(50,1,'created','Access Control','POST /users (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:54:22','2026-12-12 08:54:22'),(51,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:54:23','2026-12-12 08:54:23'),(52,11,'created','Login','POST /login (status 500)',NULL,NULL,'127.0.0.1','2026-12-12 08:54:50','2026-12-12 08:54:50'),(53,11,'created','Login','POST /login (status 500)',NULL,NULL,'127.0.0.1','2026-12-12 08:57:28','2026-12-12 08:57:28'),(54,11,'login','Auth','Logged into the system','App\\Models\\User',11,'127.0.0.1','2026-12-12 08:58:23','2026-12-12 08:58:23'),(55,11,'created','Login','POST /login (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 08:58:23','2026-12-12 08:58:23'),(56,11,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 08:58:24','2026-12-12 08:58:24'),(57,11,'visited','Results','Visited /results',NULL,NULL,'127.0.0.1','2026-12-12 08:59:02','2026-12-12 08:59:02'),(58,11,'visited','Payments','Visited /payments',NULL,NULL,'127.0.0.1','2026-12-12 08:59:04','2026-12-12 08:59:04'),(59,11,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 08:59:12','2026-12-12 08:59:12'),(60,11,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 08:59:15','2026-12-12 08:59:15'),(61,11,'visited','Reports','Visited /reports',NULL,NULL,'127.0.0.1','2026-12-12 08:59:22','2026-12-12 08:59:22'),(62,11,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:01:16','2026-12-12 09:01:16'),(63,11,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 09:01:27','2026-12-12 09:01:27'),(64,11,'visited','Users','Visited /users/11',NULL,NULL,'127.0.0.1','2026-12-12 09:01:34','2026-12-12 09:01:34'),(65,11,'visited','Users','Visited /users/11/edit',NULL,NULL,'127.0.0.1','2026-12-12 09:01:37','2026-12-12 09:01:37'),(66,11,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 09:01:50','2026-12-12 09:01:50'),(67,11,'visited','Roles','Visited /roles',NULL,NULL,'127.0.0.1','2026-12-12 09:01:53','2026-12-12 09:01:53'),(68,11,'visited','Permissions','Visited /permissions',NULL,NULL,'127.0.0.1','2026-12-12 09:01:57','2026-12-12 09:01:57'),(69,11,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 09:03:07','2026-12-12 09:03:07'),(70,11,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 09:11:18','2026-12-12 09:11:18'),(71,11,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:11:25','2026-12-12 09:11:25'),(72,11,'visited','Reports','Visited /reports',NULL,NULL,'127.0.0.1','2026-12-12 09:11:48','2026-12-12 09:11:48'),(73,11,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 09:12:00','2026-12-12 09:12:00'),(74,11,'logout','Auth','Logged out of the system','App\\Models\\User',11,'127.0.0.1','2026-12-12 09:12:46','2026-12-12 09:12:46'),(75,11,'login','Auth','Logged into the system','App\\Models\\User',11,'127.0.0.1','2026-12-12 09:12:52','2026-12-12 09:12:52'),(76,11,'created','Login','POST /login (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 09:12:53','2026-12-12 09:12:53'),(77,11,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:12:53','2026-12-12 09:12:53'),(78,11,'logout','Auth','Logged out of the system','App\\Models\\User',11,'127.0.0.1','2026-12-12 09:13:07','2026-12-12 09:13:07'),(79,1,'login','Auth','Logged into the system','App\\Models\\User',1,'127.0.0.1','2026-12-12 09:13:15','2026-12-12 09:13:15'),(80,1,'created','Login','POST /login (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 09:13:15','2026-12-12 09:13:15'),(81,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:13:16','2026-12-12 09:13:16'),(82,1,'visited','Settings','Visited /settings',NULL,NULL,'127.0.0.1','2026-12-12 09:13:31','2026-12-12 09:13:31'),(83,1,'visited','Users','Visited /users',NULL,NULL,'127.0.0.1','2026-12-12 09:13:39','2026-12-12 09:13:39'),(84,1,'visited','Roles','Visited /roles',NULL,NULL,'127.0.0.1','2026-12-12 09:13:44','2026-12-12 09:13:44'),(85,1,'visited','Roles','Visited /roles/9',NULL,NULL,'127.0.0.1','2026-12-12 09:13:56','2026-12-12 09:13:56'),(86,1,'visited','Roles','Visited /roles/9',NULL,NULL,'127.0.0.1','2026-12-12 09:14:27','2026-12-12 09:14:27'),(87,1,'visited','Roles','Visited /roles/9',NULL,NULL,'127.0.0.1','2026-12-12 09:20:16','2026-12-12 09:20:16'),(88,1,'visited','Roles','Visited /roles/9',NULL,NULL,'127.0.0.1','2026-12-12 09:22:02','2026-12-12 09:22:02'),(89,1,'visited','Roles','Visited /roles/9/edit',NULL,NULL,'127.0.0.1','2026-12-12 09:22:10','2026-12-12 09:22:10'),(90,1,'visited','Roles','Visited /roles/9/edit',NULL,NULL,'127.0.0.1','2026-12-12 09:23:06','2026-12-12 09:23:06'),(91,1,'visited','Roles','Visited /roles/9',NULL,NULL,'127.0.0.1','2026-12-12 09:23:33','2026-12-12 09:23:33'),(92,1,'visited','Permissions','Visited /permissions',NULL,NULL,'127.0.0.1','2026-12-12 09:24:00','2026-12-12 09:24:00'),(93,1,'visited','Permissions','Visited /permissions/49',NULL,NULL,'127.0.0.1','2026-12-12 09:24:02','2026-12-12 09:24:02'),(94,1,'visited','Permissions','Visited /permissions/49',NULL,NULL,'127.0.0.1','2026-12-12 09:24:53','2026-12-12 09:24:53'),(95,1,'visited','Permissions','Visited /permissions/49/edit',NULL,NULL,'127.0.0.1','2026-12-12 09:24:58','2026-12-12 09:24:58'),(96,1,'visited','Permissions','Visited /permissions/49/edit',NULL,NULL,'127.0.0.1','2026-12-12 09:25:35','2026-12-12 09:25:35'),(97,1,'visited','Permissions','Visited /permissions/49',NULL,NULL,'127.0.0.1','2026-12-12 09:25:48','2026-12-12 09:25:48'),(98,1,'visited','Permissions','Visited /permissions/49/edit',NULL,NULL,'127.0.0.1','2026-12-12 09:26:10','2026-12-12 09:26:10'),(99,1,'visited','Permissions','Visited /permissions/49',NULL,NULL,'127.0.0.1','2026-12-12 09:26:12','2026-12-12 09:26:12'),(100,1,'visited','Roles','Visited /roles/23',NULL,NULL,'127.0.0.1','2026-12-12 09:26:43','2026-12-12 09:26:43'),(101,1,'visited','Roles','Visited /roles/1',NULL,NULL,'127.0.0.1','2026-12-12 09:26:48','2026-12-12 09:26:48'),(102,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:27:18','2026-12-12 09:27:18'),(103,1,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:31:02','2026-12-12 09:31:02'),(104,1,'logout','Auth','Logged out of the system','App\\Models\\User',1,'127.0.0.1','2026-12-12 09:31:18','2026-12-12 09:31:18'),(105,11,'login','Auth','Logged into the system','App\\Models\\User',11,'127.0.0.1','2026-12-12 09:31:23','2026-12-12 09:31:23'),(106,11,'created','Login','POST /login (status 302)',NULL,NULL,'127.0.0.1','2026-12-12 09:31:23','2026-12-12 09:31:23'),(107,11,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:31:24','2026-12-12 09:31:24'),(108,11,'visited','Dashboard','Visited /dashboard',NULL,NULL,'127.0.0.1','2026-12-12 09:37:29','2026-12-12 09:37:29');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nida_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_applied` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_applied` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `previous_school` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `previous_grade` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `documents` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','under_review','accepted','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_application_number_unique` (`application_number`),
  KEY `applications_user_id_foreign` (`user_id`),
  KEY `applications_status_index` (`status`),
  KEY `applications_email_index` (`email`),
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES (1,'APP-JA-20324',1,'James','Nkosi','admin@university.edu','+234 8054535176','20524526406718','1998-07-08','Male','Mass Communication','100','904 Kavon Flat\nQuigleyhaven, VT 17581','Morissette-Spinka','A','[]','pending',NULL,'2026-12-11 13:40:55','2026-12-11 13:40:55'),(2,'APP-SA-87544',NULL,'Sarah','Adebayo','j.mensah@university.edu','+234 8049447333','63223012682123','2001-12-02','Female','Accounting','300','4010 Leonel Oval Apt. 887\nWest Jontown, NC 88452','Heathcote LLC','A','[]','accepted',NULL,'2026-12-11 13:40:55','2026-12-11 13:40:55'),(3,'APP-MI-17034',NULL,'Michael','Osei','s.adebayo@university.edu','+234 8091270548','28619610268918','2000-05-14','Male','Business Administration','300','882 Marvin Mountain\nWest Mikelville, CA 99000','McDermott Group','B','[]','accepted',NULL,'2026-12-11 13:40:55','2026-12-11 13:40:55'),(4,'APP-GR-32018',NULL,'Grace','Kamau','m.osei@university.edu','+234 8026056175','84103546092486','1995-10-08','Male','Accounting','500','734 Dorcas Knolls Suite 312\nCierrastad, NY 99155-1604','Sawayn-Fritsch','A','[]','pending',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(5,'APP-DA-56192',NULL,'David','Ibrahim','g.nkosi@university.edu','+234 8054886059','19560140837917','2001-02-20','Male','Computer Science','300','48005 Kihn Well\nOkunevabury, VT 15377','Dickens, Baumbach and Schaefer','C','[]','under_review',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(6,'APP-EXT6617',NULL,'Michael','Nkosi','wturner@example.net','+234 8086714077','75007307020897','1995-04-10','Female','Computer Science','100','992 Champlin Brooks\nBereniceton, TX 44085','Erdman Ltd','B','[]','rejected',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(7,'APP-EXT8028',NULL,'James','Osei','vbotsford@example.com','+234 8071538372','68783526507185','2004-12-01','Female','Accounting','500','8760 Fae Keys Apt. 946\nKassandraport, IA 83142','Renner Group','B','[]','under_review',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(8,'APP-EXT3257',NULL,'David','Ibrahim','duncan.spinka@example.net','+234 8025749211','02475512592725','2001-01-27','Male','Mass Communication','100','38192 Francesca Mission\nEast Tyrell, NV 41106','Farrell, Johnston and Reinger','A','[]','pending',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `course_programme`
--

DROP TABLE IF EXISTS `course_programme`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `course_programme` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `programme_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `semester_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_programme_course_id_programme_id_unique` (`course_id`,`programme_id`),
  KEY `course_programme_programme_id_foreign` (`programme_id`),
  KEY `course_programme_semester_id_foreign` (`semester_id`),
  CONSTRAINT `course_programme_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_programme_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_programme_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_programme`
--

LOCK TABLES `course_programme` WRITE;
/*!40000 ALTER TABLE `course_programme` DISABLE KEYS */;
INSERT INTO `course_programme` VALUES (1,1,1,'2026-12-11 13:40:48','2026-12-11 13:40:48',3),(2,2,1,'2026-12-11 13:40:48','2026-12-11 13:40:48',4),(3,3,1,'2026-12-11 13:40:48','2026-12-11 13:40:48',3),(4,4,1,'2026-12-11 13:40:48','2026-12-11 13:40:48',4),(5,5,1,'2026-12-11 13:40:48','2026-12-11 13:40:48',3),(6,1,2,'2026-12-11 13:40:48','2026-12-11 13:40:48',3),(7,2,2,'2026-12-11 13:40:48','2026-12-11 13:40:48',4),(8,5,2,'2026-12-11 13:40:48','2026-12-11 13:40:48',3),(9,6,3,'2026-12-11 13:40:48','2026-12-11 13:40:48',3),(10,7,3,'2026-12-11 13:40:49','2026-12-11 13:40:49',4),(11,8,4,'2026-12-11 13:40:49','2026-12-11 13:40:49',3),(12,9,4,'2026-12-11 13:40:49','2026-12-11 13:40:49',4),(13,3,5,'2026-12-11 13:40:49','2026-12-11 13:40:49',3),(14,10,5,'2026-12-11 13:40:49','2026-12-11 13:40:49',4);
/*!40000 ALTER TABLE `course_programme` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credit` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'Introduction to Programming','CS101',3,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(2,'Data Structures and Algorithms','CS201',4,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(3,'Database Management Systems','CS301',3,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(4,'Operating Systems','CS302',3,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(5,'Software Engineering','CS401',3,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(6,'Calculus I','MTH101',4,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(7,'Discrete Mathematics','MTH201',3,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(8,'Classical Mechanics','PHY201',3,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(9,'Electromagnetism','PHY301',3,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(10,'Network Security','CYS401',3,'2026-12-11 13:40:47','2026-12-11 13:40:47');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_name_unique` (`name`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Computer Science','CSC','Department of Computer Science and Information Technology',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(2,'Mathematics','MTH','Department of Mathematics and Statistics',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(3,'Physics','PHY','Department of Physics',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(4,'Chemistry','CHM','Department of Chemistry',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(5,'Biology','BIO','Department of Biological Sciences',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(6,'English','ENG','Department of English and Literary Studies',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(7,'Economics','ECO','Department of Economics',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL),(8,'Accounting','ACC','Department of Accounting and Finance',1,'2026-12-11 13:40:45','2026-12-11 13:40:45',NULL);
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `education_levels`
--

DROP TABLE IF EXISTS `education_levels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `education_levels` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` tinyint(3) unsigned NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `education_levels_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `education_levels`
--

LOCK TABLES `education_levels` WRITE;
/*!40000 ALTER TABLE `education_levels` DISABLE KEYS */;
INSERT INTO `education_levels` VALUES (1,'NTA 4','NTA4',4,'National Technical Award Level 4 - Basic Technician Certificate','2026-12-11 13:40:45','2026-12-11 13:40:45'),(2,'NTA 5','NTA5',5,'National Technical Award Level 5 - Ordinary Diploma','2026-12-11 13:40:45','2026-12-11 13:40:45'),(3,'NTA 6','NTA6',6,'National Technical Award Level 6 - Higher Diploma','2026-12-11 13:40:46','2026-12-11 13:40:46'),(4,'NTA 7','NTA7',7,'National Technical Award Level 7 - Bachelor Degree','2026-12-11 13:40:46','2026-12-11 13:40:46');
/*!40000 ALTER TABLE `education_levels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grades` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `grade` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `minimum_points` decimal(8,2) NOT NULL,
  `maximum_points` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `education_level_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `grades_education_level_id_foreign` (`education_level_id`),
  CONSTRAINT `grades_education_level_id_foreign` FOREIGN KEY (`education_level_id`) REFERENCES `education_levels` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grades`
--

LOCK TABLES `grades` WRITE;
/*!40000 ALTER TABLE `grades` DISABLE KEYS */;
/*!40000 ALTER TABLE `grades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institution_settings`
--

DROP TABLE IF EXISTS `institution_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `institution_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institution_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'University Management System',
  `short_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UMS',
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `front_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`front_images`)),
  `front_image_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `front_image_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institution_settings`
--

LOCK TABLES `institution_settings` WRITE;
/*!40000 ALTER TABLE `institution_settings` DISABLE KEYS */;
INSERT INTO `institution_settings` VALUES (1,'MWAMBANI HEALTH TRAINING INSTITUTE','LARA',NULL,'institution/DiNRUFRxImDJa0SHJmvo7vFJEw6VXbKNIV6SxdGY.png',NULL,NULL,NULL,NULL,NULL,'[]',NULL,NULL,'2026-12-11 15:54:55','2026-12-12 07:44:13');
/*!40000 ALTER TABLE `institution_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `integrations`
--

DROP TABLE IF EXISTS `integrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `integrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `endpoint_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `config` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `integrations_type_unique` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `integrations`
--

LOCK TABLES `integrations` WRITE;
/*!40000 ALTER TABLE `integrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `integrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_10_114354_create_roles_table',1),(5,'2026_12_10_114416_create_user_roles_table',1),(6,'2026_12_10_114444_create_permissions_table',1),(7,'2026_12_10_120100_create_role_permission_table',1),(8,'2026_12_10_185000_add_slug_to_roles_table',2),(9,'2026_12_10_185100_add_slug_to_permissions_table',2),(10,'2026_12_10_190000_create_students_table',2),(11,'2026_12_10_190100_create_workers_table',2),(12,'2026_12_10_190200_create_results_table',2),(13,'2026_12_11_053000_create_applications_table',2),(14,'2026_12_11_071316_create_departments_table',2),(15,'2026_12_11_072622_create_programmes_table',2),(16,'2026_12_11_072839_create_user_departments_table',2),(17,'2026_12_11_073404_create_courses_table',2),(18,'2026_12_11_073906_create_academic_years_table',2),(19,'2026_12_11_073919_create_grades_table',2),(20,'2026_12_11_074420_create_semesters_table',2),(21,'2026_12_11_081500_create_course_programme_table',2),(22,'2026_12_11_084801_add_programme_id_to_courses_table',2),(23,'2026_12_11_085419_restore_course_programme_pivot_table',2),(24,'2026_12_11_090128_add_semester_to_course_programme_table',2),(25,'2026_12_11_092126_create_integrations_table',2),(26,'2026_12_11_100723_add_nida_to_applications_table',2),(27,'2026_12_11_102125_create_payments_table',2),(28,'2026_12_11_103325_add_semester_id_to_results_table',2),(29,'2026_12_11_110000_create_education_levels_table',2),(30,'2026_12_11_110100_add_education_level_id_to_grades_table',2),(31,'2026_12_11_172915_add_passport_and_certificate_to_workers_table',3),(32,'2026_12_11_214643_create_institution_settings_table',3),(33,'2026_12_11_215345_add_front_images_to_institution_settings_table',4),(34,'2026_12_11_222524_create_activity_logs_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TZS',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `control_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_reference_unique` (`reference`),
  KEY `payments_user_id_index` (`user_id`),
  KEY `payments_status_index` (`status`),
  KEY `payments_reference_index` (`reference`),
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`),
  UNIQUE KEY `permissions_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'View Users','view_users','web','View user accounts','2026-12-11 13:40:41','2026-12-12 06:26:03'),(2,'Create Users','create_users','web','Create user accounts','2026-12-11 13:40:41','2026-12-12 06:26:03'),(3,'Edit Users','edit_users','web','Edit user accounts','2026-12-11 13:40:41','2026-12-12 06:26:03'),(4,'Delete Users','delete_users','web','Delete user accounts','2026-12-11 13:40:42','2026-12-11 13:40:42'),(5,'View Roles','view_roles','web','View system roles','2026-12-11 13:40:42','2026-12-12 06:26:03'),(6,'Create Roles','create_roles','web','Create system roles','2026-12-11 13:40:42','2026-12-12 06:26:03'),(7,'Edit Roles','edit_roles','web','Edit system roles','2026-12-11 13:40:42','2026-12-12 06:26:03'),(8,'Delete Roles','delete_roles','web','Delete system roles','2026-12-11 13:40:42','2026-12-12 06:26:03'),(9,'View Permissions','view_permissions','web','View permissions','2026-12-11 13:40:42','2026-12-12 06:26:03'),(10,'Manage Permissions','manage_permissions','web','Manage system permissions','2026-12-11 13:40:42','2026-12-12 06:26:03'),(11,'View Results','view_results','web','View student results','2026-12-11 13:40:42','2026-12-11 13:40:42'),(12,'Enter Results','enter_results','web','Enter student results','2026-12-11 13:40:42','2026-12-12 06:26:04'),(13,'Publish Results','publish_results','web','Publish student results','2026-12-11 13:40:42','2026-12-12 06:26:04'),(14,'View Students','view_students','web','View student records','2026-12-11 13:40:42','2026-12-11 13:40:42'),(15,'Manage Students','manage_students','web','Manage student records','2026-12-11 13:40:42','2026-12-12 06:26:03'),(16,'View Workers','view_workers','web','View worker records','2026-12-11 13:40:42','2026-12-12 06:26:04'),(17,'Manage Workers','manage_workers','web','Manage worker records','2026-12-11 13:40:42','2026-12-11 13:40:42'),(18,'View Dashboard','view_dashboard','web','Access dashboard','2026-12-11 13:40:42','2026-12-12 06:26:03'),(19,'Assign Roles','assign_roles','web','Assign roles to users','2026-12-12 06:26:03','2026-12-12 06:26:03'),(20,'Create Students','create_students','web','Register students','2026-12-12 06:26:03','2026-12-12 06:26:03'),(21,'Edit Students','edit_students','web','Edit student records','2026-12-12 06:26:03','2026-12-12 06:26:03'),(22,'Delete Students','delete_students','web','Delete student records','2026-12-12 06:26:03','2026-12-12 06:26:03'),(23,'View Applications','view_applications','web','View admission applications','2026-12-12 06:26:03','2026-12-12 06:26:03'),(24,'Manage Applications','manage_applications','web','Manage admission applications','2026-12-12 06:26:03','2026-12-12 06:26:03'),(25,'Approve Applications','approve_applications','web','Approve admission applications','2026-12-12 06:26:03','2026-12-12 06:26:03'),(26,'Reject Applications','reject_applications','web','Reject admission applications','2026-12-12 06:26:03','2026-12-12 06:26:03'),(27,'View Departments','view_departments','web','View academic departments','2026-12-12 06:26:03','2026-12-12 06:26:03'),(28,'Manage Departments','manage_departments','web','Manage academic departments','2026-12-12 06:26:03','2026-12-12 06:26:03'),(29,'View Academic Structure','view_academic_structure','web','View programmes and courses','2026-12-12 06:26:04','2026-12-12 06:26:04'),(30,'Manage Academic Structure','manage_academic_structure','web','Manage programmes and courses','2026-12-12 06:26:04','2026-12-12 06:26:04'),(31,'View Academic Calendar','view_academic_calendar','web','View academic years and semesters','2026-12-12 06:26:04','2026-12-12 06:26:04'),(32,'Manage Academic Calendar','manage_academic_calendar','web','Manage academic years and semesters','2026-12-12 06:26:04','2026-12-12 06:26:04'),(33,'Edit Results','edit_results','web','Edit student results','2026-12-12 06:26:04','2026-12-12 06:26:04'),(34,'Create Workers','create_workers','web','Register workers','2026-12-12 06:26:04','2026-12-12 06:26:04'),(35,'Edit Workers','edit_workers','web','Edit worker records','2026-12-12 06:26:04','2026-12-12 06:26:04'),(36,'Delete Workers','delete_workers','web','Delete worker records','2026-12-12 06:26:04','2026-12-12 06:26:04'),(37,'View HR','view_hr','web','View human resource information','2026-12-12 06:26:04','2026-12-12 06:26:04'),(38,'Manage HR','manage_hr','web','Manage human resources','2026-12-12 06:26:04','2026-12-12 06:26:04'),(39,'View Finance','view_finance','web','View financial information','2026-12-12 06:26:04','2026-12-12 06:26:04'),(40,'Manage Finance','manage_finance','web','Manage college finances','2026-12-12 06:26:04','2026-12-12 06:26:04'),(41,'View Payments','view_payments','web','View student payments','2026-12-12 06:26:04','2026-12-12 06:26:04'),(42,'Record Payments','record_payments','web','Record student payments','2026-12-12 06:26:04','2026-12-12 06:26:04'),(43,'Manage Payments','manage_payments','web','Manage student payments','2026-12-12 06:26:04','2026-12-12 06:26:04'),(44,'View Financial Reports','view_financial_reports','web','View financial reports','2026-12-12 06:26:04','2026-12-12 06:26:04'),(45,'View Procurement','view_procurement','web','View procurement records','2026-12-12 06:26:04','2026-12-12 06:26:04'),(46,'Manage Procurement','manage_procurement','web','Manage procurement','2026-12-12 06:26:04','2026-12-12 06:26:04'),(47,'Approve Procurement','approve_procurement','web','Approve procurement requests','2026-12-12 06:26:04','2026-12-12 06:26:04'),(48,'View Library','view_library','web','View library resources','2026-12-12 06:26:04','2026-12-12 06:26:04'),(49,'Manage Library','manage_library','web','Manage library resources','2026-12-12 06:26:05','2026-12-12 06:26:05'),(50,'Manage Library Loans','manage_library_loans','web','Manage borrowing and returns','2026-12-12 06:26:05','2026-12-12 06:26:05'),(51,'View Hostels','view_hostels','web','View hostel information','2026-12-12 06:26:05','2026-12-12 06:26:05'),(52,'Manage Hostels','manage_hostels','web','Manage hostels','2026-12-12 06:26:05','2026-12-12 06:26:05'),(53,'Manage Hostel Allocations','manage_hostel_allocations','web','Allocate students to hostels','2026-12-12 06:26:05','2026-12-12 06:26:05'),(54,'View Hostel Reports','view_hostel_reports','web','View hostel reports','2026-12-12 06:26:05','2026-12-12 06:26:05'),(55,'View Student Welfare','view_student_welfare','web','View student welfare information','2026-12-12 06:26:05','2026-12-12 06:26:05'),(56,'Manage Student Welfare','manage_student_welfare','web','Manage student welfare','2026-12-12 06:26:05','2026-12-12 06:26:05'),(57,'Manage Counselling Records','manage_counselling_records','web','Manage confidential counselling records','2026-12-12 06:26:05','2026-12-12 06:26:05'),(58,'View Reports','view_reports','web','View system reports','2026-12-12 06:26:05','2026-12-12 06:26:05'),(59,'Generate Reports','generate_reports','web','Generate system reports','2026-12-12 06:26:05','2026-12-12 06:26:05'),(60,'Manage Settings','manage_settings','web','Manage system settings','2026-12-12 06:26:05','2026-12-12 06:26:05'),(61,'View Activity Logs','view_activity_logs','web','View user activity logs','2026-12-12 06:26:05','2026-12-12 06:26:05');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `programmes`
--

DROP TABLE IF EXISTS `programmes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `programmes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `programmes_department_id_foreign` (`department_id`),
  CONSTRAINT `programmes_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `programmes`
--

LOCK TABLES `programmes` WRITE;
/*!40000 ALTER TABLE `programmes` DISABLE KEYS */;
INSERT INTO `programmes` VALUES (1,'Computer Science','CSC','Bachelor of Science in Computer Science',1,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(2,'Software Engineering','SWE','Bachelor of Science in Software Engineering',1,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(3,'Mathematics','MTH','Bachelor of Science in Mathematics',2,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(4,'Physics','PHY','Bachelor of Science in Physics',3,'2026-12-11 13:40:46','2026-12-11 13:40:46'),(5,'Cybersecurity','CYS','Bachelor of Science in Cybersecurity',1,'2026-12-11 13:40:46','2026-12-11 13:40:46');
/*!40000 ALTER TABLE `programmes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `results`
--

DROP TABLE IF EXISTS `results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `results` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `course_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `session` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` int(11) NOT NULL,
  `grade` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'passed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `semester_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `results_student_id_course_code_semester_session_unique` (`student_id`,`course_code`,`semester`,`session`),
  KEY `results_semester_id_foreign` (`semester_id`),
  CONSTRAINT `results_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `results_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `results`
--

LOCK TABLES `results` WRITE;
/*!40000 ALTER TABLE `results` DISABLE KEYS */;
INSERT INTO `results` VALUES (1,1,'CSC101','Introduction to Programming','Second Semester','2024/2025',74,'A','passed','2026-12-11 13:40:53','2026-12-11 13:40:53',2),(2,1,'CSC102','Data Structures','Second Semester','2023/2024',81,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(3,1,'GST101','Use of English','First Semester','2023/2024',83,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3);
/*!40000 ALTER TABLE `results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permission`
--

DROP TABLE IF EXISTS `role_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_permission` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permission_role_id_permission_id_unique` (`role_id`,`permission_id`),
  KEY `role_permission_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permission_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=318 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permission`
--

LOCK TABLES `role_permission` WRITE;
/*!40000 ALTER TABLE `role_permission` DISABLE KEYS */;
INSERT INTO `role_permission` VALUES (20,2,12,NULL,NULL),(21,2,15,NULL,NULL),(22,2,13,NULL,NULL),(23,2,18,NULL,NULL),(25,2,11,NULL,NULL),(27,2,14,NULL,NULL),(29,2,16,NULL,NULL),(30,3,12,NULL,NULL),(31,3,18,NULL,NULL),(32,3,11,NULL,NULL),(33,3,14,NULL,NULL),(34,3,1,NULL,NULL),(35,4,2,NULL,NULL),(36,4,3,NULL,NULL),(37,4,15,NULL,NULL),(38,4,18,NULL,NULL),(41,4,14,NULL,NULL),(42,4,1,NULL,NULL),(43,4,16,NULL,NULL),(44,5,18,NULL,NULL),(45,5,11,NULL,NULL),(46,6,18,NULL,NULL),(47,6,16,NULL,NULL),(48,7,18,NULL,NULL),(49,7,1,NULL,NULL),(50,7,2,NULL,NULL),(51,7,3,NULL,NULL),(52,7,14,NULL,NULL),(53,7,20,NULL,NULL),(54,7,21,NULL,NULL),(55,7,16,NULL,NULL),(56,7,34,NULL,NULL),(57,7,35,NULL,NULL),(58,7,27,NULL,NULL),(59,7,28,NULL,NULL),(60,7,29,NULL,NULL),(61,7,30,NULL,NULL),(62,7,31,NULL,NULL),(63,7,32,NULL,NULL),(64,7,23,NULL,NULL),(65,7,24,NULL,NULL),(66,7,25,NULL,NULL),(67,7,26,NULL,NULL),(68,7,11,NULL,NULL),(69,7,12,NULL,NULL),(70,7,33,NULL,NULL),(71,7,13,NULL,NULL),(72,7,39,NULL,NULL),(73,7,41,NULL,NULL),(74,7,44,NULL,NULL),(75,7,45,NULL,NULL),(76,7,47,NULL,NULL),(77,7,51,NULL,NULL),(78,7,48,NULL,NULL),(79,7,55,NULL,NULL),(80,7,37,NULL,NULL),(81,7,58,NULL,NULL),(82,7,59,NULL,NULL),(83,7,61,NULL,NULL),(84,8,18,NULL,NULL),(85,8,14,NULL,NULL),(86,8,15,NULL,NULL),(87,8,27,NULL,NULL),(88,8,28,NULL,NULL),(89,8,29,NULL,NULL),(90,8,30,NULL,NULL),(91,8,31,NULL,NULL),(92,8,32,NULL,NULL),(93,8,23,NULL,NULL),(94,8,24,NULL,NULL),(95,8,25,NULL,NULL),(96,8,11,NULL,NULL),(97,8,12,NULL,NULL),(98,8,33,NULL,NULL),(99,8,13,NULL,NULL),(100,8,16,NULL,NULL),(101,8,58,NULL,NULL),(102,8,59,NULL,NULL),(103,8,55,NULL,NULL),(104,9,18,NULL,NULL),(105,9,39,NULL,NULL),(106,9,40,NULL,NULL),(107,9,41,NULL,NULL),(108,9,42,NULL,NULL),(109,9,43,NULL,NULL),(110,9,44,NULL,NULL),(111,9,45,NULL,NULL),(112,9,46,NULL,NULL),(113,9,47,NULL,NULL),(114,9,58,NULL,NULL),(115,9,59,NULL,NULL),(116,10,18,NULL,NULL),(117,10,1,NULL,NULL),(118,10,14,NULL,NULL),(119,10,16,NULL,NULL),(120,10,23,NULL,NULL),(121,10,31,NULL,NULL),(122,10,58,NULL,NULL),(123,11,18,NULL,NULL),(124,11,14,NULL,NULL),(125,11,15,NULL,NULL),(126,11,27,NULL,NULL),(127,11,29,NULL,NULL),(128,11,30,NULL,NULL),(129,11,31,NULL,NULL),(130,11,32,NULL,NULL),(131,11,23,NULL,NULL),(132,11,24,NULL,NULL),(133,11,25,NULL,NULL),(134,11,26,NULL,NULL),(135,11,11,NULL,NULL),(136,11,12,NULL,NULL),(137,11,33,NULL,NULL),(138,11,58,NULL,NULL),(139,11,59,NULL,NULL),(140,2,29,NULL,NULL),(141,2,31,NULL,NULL),(142,2,33,NULL,NULL),(143,2,58,NULL,NULL),(144,2,59,NULL,NULL),(145,12,18,NULL,NULL),(146,12,14,NULL,NULL),(147,12,29,NULL,NULL),(148,12,31,NULL,NULL),(149,12,11,NULL,NULL),(150,12,12,NULL,NULL),(151,12,33,NULL,NULL),(152,12,13,NULL,NULL),(153,12,58,NULL,NULL),(154,12,59,NULL,NULL),(155,13,18,NULL,NULL),(156,13,14,NULL,NULL),(157,13,16,NULL,NULL),(158,13,27,NULL,NULL),(159,13,29,NULL,NULL),(160,13,11,NULL,NULL),(161,13,55,NULL,NULL),(162,13,58,NULL,NULL),(163,13,59,NULL,NULL),(164,14,18,NULL,NULL),(165,14,14,NULL,NULL),(166,14,15,NULL,NULL),(167,14,16,NULL,NULL),(168,14,29,NULL,NULL),(169,14,31,NULL,NULL),(170,14,11,NULL,NULL),(171,14,58,NULL,NULL),(172,14,59,NULL,NULL),(173,15,18,NULL,NULL),(174,15,14,NULL,NULL),(175,15,29,NULL,NULL),(176,15,31,NULL,NULL),(177,15,11,NULL,NULL),(178,15,12,NULL,NULL),(179,16,18,NULL,NULL),(180,16,14,NULL,NULL),(181,16,20,NULL,NULL),(182,16,21,NULL,NULL),(183,16,15,NULL,NULL),(184,16,23,NULL,NULL),(185,16,24,NULL,NULL),(186,16,25,NULL,NULL),(187,16,26,NULL,NULL),(188,16,31,NULL,NULL),(189,16,58,NULL,NULL),(190,16,59,NULL,NULL),(191,4,20,NULL,NULL),(192,4,21,NULL,NULL),(193,4,23,NULL,NULL),(194,4,58,NULL,NULL),(195,17,18,NULL,NULL),(196,17,14,NULL,NULL),(197,17,55,NULL,NULL),(198,17,56,NULL,NULL),(199,17,51,NULL,NULL),(200,17,58,NULL,NULL),(201,17,59,NULL,NULL),(202,18,18,NULL,NULL),(203,18,14,NULL,NULL),(204,18,55,NULL,NULL),(205,18,56,NULL,NULL),(206,18,57,NULL,NULL),(207,19,18,NULL,NULL),(208,19,23,NULL,NULL),(209,5,31,NULL,NULL),(210,5,48,NULL,NULL),(211,5,51,NULL,NULL),(212,20,18,NULL,NULL),(213,20,14,NULL,NULL),(214,20,11,NULL,NULL),(215,21,18,NULL,NULL),(216,21,39,NULL,NULL),(217,21,40,NULL,NULL),(218,21,41,NULL,NULL),(219,21,42,NULL,NULL),(220,21,43,NULL,NULL),(221,21,44,NULL,NULL),(222,21,58,NULL,NULL),(223,21,59,NULL,NULL),(224,22,18,NULL,NULL),(225,22,45,NULL,NULL),(226,22,46,NULL,NULL),(227,22,39,NULL,NULL),(228,22,58,NULL,NULL),(229,23,18,NULL,NULL),(230,23,48,NULL,NULL),(231,23,49,NULL,NULL),(232,23,50,NULL,NULL),(233,23,14,NULL,NULL),(234,24,18,NULL,NULL),(235,24,16,NULL,NULL),(236,24,34,NULL,NULL),(237,24,35,NULL,NULL),(238,24,36,NULL,NULL),(239,24,17,NULL,NULL),(240,24,37,NULL,NULL),(241,24,38,NULL,NULL),(242,24,58,NULL,NULL),(243,24,59,NULL,NULL),(244,25,18,NULL,NULL),(245,25,51,NULL,NULL),(246,25,52,NULL,NULL),(247,25,53,NULL,NULL),(248,25,54,NULL,NULL),(249,25,14,NULL,NULL),(250,26,18,NULL,NULL),(251,26,51,NULL,NULL),(252,26,52,NULL,NULL),(253,26,53,NULL,NULL),(254,26,54,NULL,NULL),(255,26,14,NULL,NULL),(256,27,18,NULL,NULL),(257,1,25,NULL,NULL),(258,1,47,NULL,NULL),(259,1,19,NULL,NULL),(260,1,6,NULL,NULL),(261,1,20,NULL,NULL),(262,1,2,NULL,NULL),(263,1,34,NULL,NULL),(264,1,8,NULL,NULL),(265,1,22,NULL,NULL),(266,1,4,NULL,NULL),(267,1,36,NULL,NULL),(268,1,33,NULL,NULL),(269,1,7,NULL,NULL),(270,1,21,NULL,NULL),(271,1,3,NULL,NULL),(272,1,35,NULL,NULL),(273,1,12,NULL,NULL),(274,1,59,NULL,NULL),(275,1,32,NULL,NULL),(276,1,30,NULL,NULL),(277,1,24,NULL,NULL),(278,1,57,NULL,NULL),(279,1,28,NULL,NULL),(280,1,40,NULL,NULL),(281,1,53,NULL,NULL),(282,1,52,NULL,NULL),(283,1,38,NULL,NULL),(284,1,49,NULL,NULL),(285,1,50,NULL,NULL),(286,1,43,NULL,NULL),(287,1,10,NULL,NULL),(288,1,46,NULL,NULL),(289,1,60,NULL,NULL),(290,1,56,NULL,NULL),(291,1,15,NULL,NULL),(292,1,17,NULL,NULL),(293,1,13,NULL,NULL),(294,1,42,NULL,NULL),(295,1,26,NULL,NULL),(296,1,31,NULL,NULL),(297,1,29,NULL,NULL),(298,1,61,NULL,NULL),(299,1,23,NULL,NULL),(300,1,18,NULL,NULL),(301,1,27,NULL,NULL),(302,1,39,NULL,NULL),(303,1,44,NULL,NULL),(304,1,54,NULL,NULL),(305,1,51,NULL,NULL),(306,1,37,NULL,NULL),(307,1,48,NULL,NULL),(308,1,41,NULL,NULL),(309,1,9,NULL,NULL),(310,1,45,NULL,NULL),(311,1,58,NULL,NULL),(312,1,11,NULL,NULL),(313,1,5,NULL,NULL),(314,1,55,NULL,NULL),(315,1,14,NULL,NULL),(316,1,1,NULL,NULL),(317,1,16,NULL,NULL);
/*!40000 ALTER TABLE `role_permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Super Admin','super_admin','web','Full system access','2026-12-11 13:40:41','2026-12-12 06:26:01'),(2,'Department Head (HOD)','department_head','web','Manages an academic department','2026-12-11 13:40:41','2026-12-12 06:26:02'),(3,'Lecturer','lecturer','web','Teaches courses and enters student results','2026-12-11 13:40:41','2026-12-11 13:40:41'),(4,'Administrative Staff','admin_staff','web','Handles administrative services','2026-12-11 13:40:41','2026-12-12 06:26:02'),(5,'Student','student','web','Registered student','2026-12-11 13:40:41','2026-12-12 06:26:02'),(6,'Worker','worker','web','University support staff and workers','2026-12-11 13:40:41','2026-12-11 13:40:41'),(7,'Principal / Rector','principal_rector','web','Head of the college','2026-12-12 06:26:01','2026-12-12 06:26:01'),(8,'Deputy Principal Academic','deputy_principal_academic','web','Oversees academic administration','2026-12-12 06:26:01','2026-12-12 06:26:01'),(9,'Deputy Principal Account','deputy_principal_account','web','Oversees finance and accounts','2026-12-12 06:26:02','2026-12-12 06:26:02'),(10,'Secretary','secretary','web','Manages executive office and correspondence','2026-12-12 06:26:02','2026-12-12 06:26:02'),(11,'Academic Officer','academic_officer','web','Manages academic affairs','2026-12-12 06:26:02','2026-12-12 06:26:02'),(12,'Examination Officer','examination_officer','web','Manages examinations and results','2026-12-12 06:26:02','2026-12-12 06:26:02'),(13,'Quality Assurance Officer','quality_assurance_officer','web','Monitors academic quality','2026-12-12 06:26:02','2026-12-12 06:26:02'),(14,'Clinical Coordinator','clinical_coordinator','web','Coordinates clinical training','2026-12-12 06:26:02','2026-12-12 06:26:02'),(15,'Lecturer / Worker','lecturer_worker','web','Teaching and assigned staff duties','2026-12-12 06:26:02','2026-12-12 06:26:02'),(16,'Registrar','registrar','web','Manages student registration','2026-12-12 06:26:02','2026-12-12 06:26:02'),(17,'Dean of Students','dean_of_students','web','Oversees student welfare','2026-12-12 06:26:02','2026-12-12 06:26:02'),(18,'Counsellor','counsellor','web','Provides confidential student counselling','2026-12-12 06:26:02','2026-12-12 06:26:02'),(19,'Applicant','applicant','web','Applicant awaiting admission','2026-12-12 06:26:02','2026-12-12 06:26:02'),(20,'Parent / Guardian','parent_guardian','web','Parent or guardian of a student','2026-12-12 06:26:02','2026-12-12 06:26:02'),(21,'Bursar / Accountant','bursar_accountant','web','Manages financial records','2026-12-12 06:26:02','2026-12-12 06:26:02'),(22,'Procurement Officer','procurement_officer','web','Manages procurement activities','2026-12-12 06:26:02','2026-12-12 06:26:02'),(23,'Librarian','librarian','web','Manages library services','2026-12-12 06:26:02','2026-12-12 06:26:02'),(24,'Human Resource Officer','human_resource_officer','web','Manages human resources','2026-12-12 06:26:02','2026-12-12 06:26:02'),(25,'Patron – Boys\' Hostel','patron_boys_hostel','web','Manages boys hostel','2026-12-12 06:26:02','2026-12-12 06:26:02'),(26,'Matron – Girls\' Hostel','matron_girls_hostel','web','Manages girls hostel','2026-12-12 06:26:02','2026-12-12 06:26:02'),(27,'Non-Academic Staff','non_academic_staff','web','General non-academic staff','2026-12-12 06:26:02','2026-12-12 06:26:02');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `semesters`
--

DROP TABLE IF EXISTS `semesters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `semesters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `semester_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `semesters_academic_year_id_foreign` (`academic_year_id`),
  CONSTRAINT `semesters_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `semesters`
--

LOCK TABLES `semesters` WRITE;
/*!40000 ALTER TABLE `semesters` DISABLE KEYS */;
INSERT INTO `semesters` VALUES (1,'First Semester',NULL,NULL,1,'first','2024-09-01','2025-01-31',1,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(2,'Second Semester',NULL,NULL,1,'second','2025-02-01','2025-06-30',0,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(3,'First Semester',NULL,NULL,2,'first','2025-09-01','2026-01-31',0,'2026-12-11 13:40:47','2026-12-11 13:40:47'),(4,'Second Semester',NULL,NULL,2,'second','2026-02-01','2026-06-30',0,'2026-12-11 13:40:47','2026-12-11 13:40:47');
/*!40000 ALTER TABLE `semesters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL,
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
INSERT INTO `sessions` VALUES ('KJojWZEKN6iulaUsI9Ea6EKflQgebVj6FB6AlFAU',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0','eyJfdG9rZW4iOiJkZmQ5MXV1MzZVTE1scmtzUDFibjkxandQYjZjcTdVVGpkZHd0OGpZIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJhMmJlMzJhN2Y4MjRkODliNzFjOTk2NWVhMTNhMTM0MjEzMTliNWU5NGFlZjBlNThiZDM5MGNjYzkwY2VhNWJiIn0=',1797076221),('v6nGSNuBkINvVvBIoH4hkCgTT5XhHsFnelHKTfkj',11,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0','eyJfdG9rZW4iOiJFS1pWUGFlaFp5eWpvNFR3RnZMMTFWSDgyTnJHaUlUWUF2MktlSjNzIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxMSwicGFzc3dvcmRfaGFzaF93ZWIiOiI3MmVmMWNlZjgzMGE0MzcxYzQ1NThjNGU5YjA2MWZiMTNhNzQ3ZTNkNjA5NGZhYTgzNmU0OTRmOTg5MGYzNjIxIn0=',1797079049);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `student_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_of_kin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_of_kin_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_student_id_unique` (`student_id`),
  KEY `students_user_id_foreign` (`user_id`),
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,1,'STU0001','Computer Science','100','Science','1999-10-01','+234 8096352725','6173 Blanda Key\nErnserbury, NM 30257-3080','Kaelyn Turner','+234 8086728678','2026-12-11 13:40:51','2026-12-11 13:40:51');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_departments`
--

DROP TABLE IF EXISTS `user_departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_departments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `department_id` bigint(20) unsigned NOT NULL,
  `is_hod` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_departments_user_id_foreign` (`user_id`),
  KEY `user_departments_department_id_foreign` (`department_id`),
  CONSTRAINT `user_departments_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_departments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_departments`
--

LOCK TABLES `user_departments` WRITE;
/*!40000 ALTER TABLE `user_departments` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_roles_user_id_role_id_unique` (`user_id`,`role_id`),
  KEY `user_roles_role_id_foreign` (`role_id`),
  CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1,1,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(11,1,5,NULL,NULL),(20,11,7,NULL,NULL);
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'System Administrator','admin@university.edu',NULL,'$2y$12$4HdzZMdTO1vXE4HSxmBc6eM/AKxg./..cmJzNYJ5aEmPahbr8/1g6',NULL,'2026-12-11 13:40:40','2026-12-11 13:44:03'),(11,'KELVIN  MVUNJAPOLE','director@university.edu',NULL,'$2y$12$TGkBRg6eiLidZ8bJ.437KOsUzaZw8gxuS8PAHKQIUyj8X9mCu45Yq',NULL,'2026-12-12 08:54:22','2026-12-12 08:54:22');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `workers`
--

DROP TABLE IF EXISTS `workers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `workers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `employee_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `salary` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `workers_employee_id_unique` (`employee_id`),
  KEY `workers_user_id_foreign` (`user_id`),
  CONSTRAINT `workers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `workers`
--

LOCK TABLES `workers` WRITE;
/*!40000 ALTER TABLE `workers` DISABLE KEYS */;
INSERT INTO `workers` VALUES (1,1,'EMP0001','Administration','Records Officer','+234 8028828678','2880 Huels Cliffs Suite 171\nMckenzieview, OH 03339','1975-05-26','2018-05-31',104040.00,'2026-12-11 13:40:53','2026-12-11 13:40:53');
/*!40000 ALTER TABLE `workers` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-12 15:44:10
