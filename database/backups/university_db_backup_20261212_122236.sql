-- MariaDB dump 10.17  Distrib 10.4.11-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: university_db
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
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
INSERT INTO `applications` VALUES (1,'APP-JA-20324',1,'James','Nkosi','admin@university.edu','+234 8054535176','20524526406718','1998-07-08','Male','Mass Communication','100','904 Kavon Flat\nQuigleyhaven, VT 17581','Morissette-Spinka','A','[]','pending',NULL,'2026-12-11 13:40:55','2026-12-11 13:40:55'),(2,'APP-SA-87544',2,'Sarah','Adebayo','j.mensah@university.edu','+234 8049447333','63223012682123','2001-12-02','Female','Accounting','300','4010 Leonel Oval Apt. 887\nWest Jontown, NC 88452','Heathcote LLC','A','[]','accepted',NULL,'2026-12-11 13:40:55','2026-12-11 13:40:55'),(3,'APP-MI-17034',3,'Michael','Osei','s.adebayo@university.edu','+234 8091270548','28619610268918','2000-05-14','Male','Business Administration','300','882 Marvin Mountain\nWest Mikelville, CA 99000','McDermott Group','B','[]','accepted',NULL,'2026-12-11 13:40:55','2026-12-11 13:40:55'),(4,'APP-GR-32018',4,'Grace','Kamau','m.osei@university.edu','+234 8026056175','84103546092486','1995-10-08','Male','Accounting','500','734 Dorcas Knolls Suite 312\nCierrastad, NY 99155-1604','Sawayn-Fritsch','A','[]','pending',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(5,'APP-DA-56192',5,'David','Ibrahim','g.nkosi@university.edu','+234 8054886059','19560140837917','2001-02-20','Male','Computer Science','300','48005 Kihn Well\nOkunevabury, VT 15377','Dickens, Baumbach and Schaefer','C','[]','under_review',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(6,'APP-EXT6617',NULL,'Michael','Nkosi','wturner@example.net','+234 8086714077','75007307020897','1995-04-10','Female','Computer Science','100','992 Champlin Brooks\nBereniceton, TX 44085','Erdman Ltd','B','[]','rejected',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(7,'APP-EXT8028',NULL,'James','Osei','vbotsford@example.com','+234 8071538372','68783526507185','2004-12-01','Female','Accounting','500','8760 Fae Keys Apt. 946\nKassandraport, IA 83142','Renner Group','B','[]','under_review',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56'),(8,'APP-EXT3257',NULL,'David','Ibrahim','duncan.spinka@example.net','+234 8025749211','02475512592725','2001-01-27','Male','Mass Communication','100','38192 Francesca Mission\nEast Tyrell, NV 41106','Farrell, Johnston and Reinger','A','[]','pending',NULL,'2026-12-11 13:40:56','2026-12-11 13:40:56');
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
INSERT INTO `institution_settings` VALUES (1,'Laravel','LARA',NULL,'institution/DiNRUFRxImDJa0SHJmvo7vFJEw6VXbKNIV6SxdGY.png',NULL,NULL,NULL,NULL,NULL,'[]',NULL,NULL,'2026-12-11 15:54:55','2026-12-11 15:54:55');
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'View Users','view_users','web','View list of all users','2026-12-11 13:40:41','2026-12-11 13:40:41'),(2,'Create Users','create_users','web','Create new user accounts','2026-12-11 13:40:41','2026-12-11 13:40:41'),(3,'Edit Users','edit_users','web','Edit existing user accounts','2026-12-11 13:40:41','2026-12-11 13:40:41'),(4,'Delete Users','delete_users','web','Delete user accounts','2026-12-11 13:40:42','2026-12-11 13:40:42'),(5,'View Roles','view_roles','web','View list of all roles','2026-12-11 13:40:42','2026-12-11 13:40:42'),(6,'Create Roles','create_roles','web','Create new roles','2026-12-11 13:40:42','2026-12-11 13:40:42'),(7,'Edit Roles','edit_roles','web','Edit existing roles','2026-12-11 13:40:42','2026-12-11 13:40:42'),(8,'Delete Roles','delete_roles','web','Delete roles','2026-12-11 13:40:42','2026-12-11 13:40:42'),(9,'View Permissions','view_permissions','web','View list of all permissions','2026-12-11 13:40:42','2026-12-11 13:40:42'),(10,'Manage Permissions','manage_permissions','web','Assign and manage permissions','2026-12-11 13:40:42','2026-12-11 13:40:42'),(11,'View Results','view_results','web','View student results','2026-12-11 13:40:42','2026-12-11 13:40:42'),(12,'Enter Results','enter_results','web','Enter and update student results','2026-12-11 13:40:42','2026-12-11 13:40:42'),(13,'Publish Results','publish_results','web','Publish results for students','2026-12-11 13:40:42','2026-12-11 13:40:42'),(14,'View Students','view_students','web','View student records','2026-12-11 13:40:42','2026-12-11 13:40:42'),(15,'Manage Students','manage_students','web','Manage student enrollment and records','2026-12-11 13:40:42','2026-12-11 13:40:42'),(16,'View Workers','view_workers','web','View university workers','2026-12-11 13:40:42','2026-12-11 13:40:42'),(17,'Manage Workers','manage_workers','web','Manage worker records','2026-12-11 13:40:42','2026-12-11 13:40:42'),(18,'View Dashboard','view_dashboard','web','Access the dashboard','2026-12-11 13:40:42','2026-12-11 13:40:42');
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
INSERT INTO `results` VALUES (1,1,'CSC101','Introduction to Programming','Second Semester','2024/2025',74,'A','passed','2026-12-11 13:40:53','2026-12-11 13:40:53',2),(2,1,'CSC102','Data Structures','Second Semester','2023/2024',81,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(3,1,'GST101','Use of English','First Semester','2023/2024',83,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3),(4,2,'CSC101','Introduction to Programming','First Semester','2023/2024',96,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3),(5,2,'CSC102','Data Structures','First Semester','2024/2025',68,'B','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',1),(6,2,'CSC202','Software Engineering','Second Semester','2023/2024',72,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(7,3,'CSC101','Introduction to Programming','Second Semester','2023/2024',53,'C','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(8,3,'CSC201','Database Systems','First Semester','2024/2025',79,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3),(9,3,'CSC202','Software Engineering','Second Semester','2024/2025',100,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(10,4,'CSC101','Introduction to Programming','First Semester','2023/2024',81,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',1),(11,4,'CSC102','Data Structures','First Semester','2023/2024',80,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3),(12,4,'BUS101','Introduction to Business','First Semester','2024/2025',68,'B','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3),(13,5,'CSC101','Introduction to Programming','First Semester','2024/2025',66,'B','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',1),(14,5,'CSC102','Data Structures','First Semester','2023/2024',90,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',3),(15,5,'BUS101','Introduction to Business','Second Semester','2024/2025',43,'E','failed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(16,6,'MTH101','General Mathematics','Second Semester','2024/2025',93,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',4),(17,6,'ACC101','Principles of Accounting','Second Semester','2024/2025',47,'D','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',4),(18,6,'BUS101','Introduction to Business','Second Semester','2023/2024',91,'A','passed','2026-12-11 13:40:54','2026-12-11 13:40:54',2),(19,7,'CSC202','Software Engineering','First Semester','2024/2025',43,'E','failed','2026-12-11 13:40:55','2026-12-11 13:40:55',3),(20,7,'GST101','Use of English','First Semester','2023/2024',84,'A','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',1),(21,7,'BUS101','Introduction to Business','First Semester','2023/2024',86,'A','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',3),(22,8,'CSC101','Introduction to Programming','First Semester','2024/2025',61,'B','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',3),(23,8,'CSC102','Data Structures','Second Semester','2023/2024',54,'C','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',2),(24,8,'GST101','Use of English','First Semester','2024/2025',45,'D','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',3),(25,9,'CSC101','Introduction to Programming','First Semester','2024/2025',78,'A','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',1),(26,9,'GST101','Use of English','First Semester','2023/2024',89,'A','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',1),(27,9,'MTH101','General Mathematics','First Semester','2023/2024',67,'B','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',3),(28,10,'CSC201','Database Systems','First Semester','2024/2025',56,'C','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',1),(29,10,'CSC202','Software Engineering','Second Semester','2023/2024',96,'A','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',2),(30,10,'MTH101','General Mathematics','First Semester','2024/2025',59,'C','passed','2026-12-11 13:40:55','2026-12-11 13:40:55',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permission`
--

LOCK TABLES `role_permission` WRITE;
/*!40000 ALTER TABLE `role_permission` DISABLE KEYS */;
INSERT INTO `role_permission` VALUES (1,1,6,NULL,NULL),(2,1,2,NULL,NULL),(3,1,8,NULL,NULL),(4,1,4,NULL,NULL),(5,1,7,NULL,NULL),(6,1,3,NULL,NULL),(7,1,12,NULL,NULL),(8,1,10,NULL,NULL),(9,1,15,NULL,NULL),(10,1,17,NULL,NULL),(11,1,13,NULL,NULL),(12,1,18,NULL,NULL),(13,1,9,NULL,NULL),(14,1,11,NULL,NULL),(15,1,5,NULL,NULL),(16,1,14,NULL,NULL),(17,1,1,NULL,NULL),(18,1,16,NULL,NULL),(19,2,3,NULL,NULL),(20,2,12,NULL,NULL),(21,2,15,NULL,NULL),(22,2,13,NULL,NULL),(23,2,18,NULL,NULL),(24,2,9,NULL,NULL),(25,2,11,NULL,NULL),(26,2,5,NULL,NULL),(27,2,14,NULL,NULL),(28,2,1,NULL,NULL),(29,2,16,NULL,NULL),(30,3,12,NULL,NULL),(31,3,18,NULL,NULL),(32,3,11,NULL,NULL),(33,3,14,NULL,NULL),(34,3,1,NULL,NULL),(35,4,2,NULL,NULL),(36,4,3,NULL,NULL),(37,4,15,NULL,NULL),(38,4,18,NULL,NULL),(39,4,9,NULL,NULL),(40,4,5,NULL,NULL),(41,4,14,NULL,NULL),(42,4,1,NULL,NULL),(43,4,16,NULL,NULL),(44,5,18,NULL,NULL),(45,5,11,NULL,NULL),(46,6,18,NULL,NULL),(47,6,16,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Super Admin','super_admin','web','Full system access across all modules','2026-12-11 13:40:41','2026-12-11 13:40:41'),(2,'Department Head','department_head','web','Manages department staff, students, and results','2026-12-11 13:40:41','2026-12-11 13:40:41'),(3,'Lecturer','lecturer','web','Teaches courses and enters student results','2026-12-11 13:40:41','2026-12-11 13:40:41'),(4,'Administrative Staff','admin_staff','web','Handles admissions, records, and general admin','2026-12-11 13:40:41','2026-12-11 13:40:41'),(5,'Student','student','web','Enrolled student viewing own results and profile','2026-12-11 13:40:41','2026-12-11 13:40:41'),(6,'Worker','worker','web','University support staff and workers','2026-12-11 13:40:41','2026-12-11 13:40:41');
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
INSERT INTO `sessions` VALUES ('EAFxK5HH3YAH68wkV6hZpxoWN0KRmHxYiDuv1oUU',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','eyJfdG9rZW4iOiJrR052dERtUFBPWHl2OVdyendDMlBRcnViZ0lCYUU5RXczQXBoTEduIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3BheW1lbnRzXC9jcmVhdGUifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797009737),('Ujd1KjloMbi161CzZgYiPxfM3ocB4pqrbeBAQZvm',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0','eyJfdG9rZW4iOiJZMVNUM1JQWnZWNFdRb0VSRGdzQkJTQ3NSUW15aFFsS2U3MW9aajN1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hY3Rpdml0eS1sb2dzP2FjdGlvbj1hbGwmbW9kdWxlPWFsbCZzZWFyY2g9JnVzZXJfaWQ9MSIsInJvdXRlIjoiYWN0aXZpdHktbG9ncy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImEyYmUzMmE3ZjgyNGQ4OWI3MWM5OTY1ZWExM2ExMzQyMTMxOWI1ZTk0YWVmMGU1OGJkMzkwY2NjOTBjZWE1YmIifQ==',1797018152);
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
INSERT INTO `students` VALUES (1,1,'STU0001','Computer Science','100','Science','1999-10-01','+234 8096352725','6173 Blanda Key\nErnserbury, NM 30257-3080','Kaelyn Turner','+234 8086728678','2026-12-11 13:40:51','2026-12-11 13:40:51'),(2,2,'STU0002','Business Administration','200','Art','1998-08-22','+234 8015228166','40683 Baumbach Cape Apt. 412\nSmithton, MO 64558-3602','Dr. Rico Jast Jr.','+234 8093075054','2026-12-11 13:40:51','2026-12-11 13:40:51'),(3,3,'STU0003','Electrical Engineering','300','Management','1997-11-23','+234 8086843779','36671 Caesar Spurs\nNew Tremayneburgh, AL 20606-0762','Dr. Afton Hand','+234 8099908770','2026-12-11 13:40:52','2026-12-11 13:40:52'),(4,4,'STU0004','Accounting','400','Science','2003-01-31','+234 8022778873','590 Block Rapids Suite 713\nEast Lynn, WA 85412-6371','Duane Schinner','+234 8015972728','2026-12-11 13:40:52','2026-12-11 13:40:52'),(5,5,'STU0005','Mass Communication','100','Art','2001-12-26','+234 8069652922','19088 Friedrich Springs\nNorth Vilmashire, IA 77301','Zora Jerde','+234 8072349725','2026-12-11 13:40:52','2026-12-11 13:40:52'),(6,6,'STU0006','Computer Science','200','Management','2001-06-11','+234 8044129492','6699 Delbert Junction Suite 383\nRitchiefort, HI 38930-9506','Korbin Volkman MD','+234 8067207102','2026-12-11 13:40:52','2026-12-11 13:40:52'),(7,7,'STU0007','Business Administration','300','Science','2000-02-16','+234 8031256009','38873 Johathan Wall\nLake Melvinbury, HI 36382','Lacy Kiehn','+234 8012779285','2026-12-11 13:40:52','2026-12-11 13:40:52'),(8,8,'STU0008','Electrical Engineering','400','Art','1999-06-27','+234 8068256595','360 Wiza Cove Suite 468\nSouth Loyce, WY 04726-8454','Vivienne Hagenes','+234 8039123165','2026-12-11 13:40:52','2026-12-11 13:40:52'),(9,9,'STU0009','Accounting','100','Management','2000-06-28','+234 8084474117','1910 Gia Port Suite 467\nZiemeview, ME 30020-9185','Shirley Rolfson I','+234 8060790442','2026-12-11 13:40:53','2026-12-11 13:40:53'),(10,10,'STU0010','Mass Communication','200','Science','1995-02-05','+234 8051186581','7480 Rodriguez Glens Apt. 992\nHeidenreichside, AK 85967-5976','Gerald Tromp','+234 8049663795','2026-12-11 13:40:53','2026-12-11 13:40:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1,1,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(2,2,6,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(3,3,3,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(4,4,4,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(5,5,2,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(6,6,5,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(7,7,5,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(8,8,6,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(9,9,3,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(10,10,4,'2026-12-11 13:40:44','2026-12-11 13:40:44'),(11,1,5,NULL,NULL),(12,2,5,NULL,NULL),(13,3,5,NULL,NULL),(14,4,5,NULL,NULL),(15,5,5,NULL,NULL),(16,8,5,NULL,NULL),(17,9,5,NULL,NULL),(18,10,5,NULL,NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'System Administrator','admin@university.edu',NULL,'$2y$12$4HdzZMdTO1vXE4HSxmBc6eM/AKxg./..cmJzNYJ5aEmPahbr8/1g6',NULL,'2026-12-11 13:40:40','2026-12-11 13:44:03'),(2,'John Mensah','j.mensah@university.edu',NULL,'$2y$12$P5D7NUoqZ1UDikmzYp.7B.FhiKDAnI7kF5v7YiPKFXJkvwDIaPF0K',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(3,'Sarah Adebayo','s.adebayo@university.edu',NULL,'$2y$12$CW56S0uxoCw30tXtICOys.6.cJ7F7sxTxzcJaHFgydy9slgSbwHSi',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(4,'Michael Osei','m.osei@university.edu',NULL,'$2y$12$QzWyvk2KJNXomtRFh/dOTOMby/FABVSSfI6.mqUQ0zFQ2rB5eVFrq',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(5,'Grace Nkosi','g.nkosi@university.edu',NULL,'$2y$12$Xpkc3KOQatwhcxmXuCtsFOJQs6PJ77mPUHKwHUMPv5AlEoVktFr0a',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(6,'David Kamau','d.kamau@university.edu',NULL,'$2y$12$XlgMblWn9j99jHjdF3Ibduh9/rDrqiMm1APtl3jQAyGlRx1XfnSBC',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(7,'Fatima Ibrahim','f.ibrahim@university.edu',NULL,'$2y$12$0CZ80Jxc/B4P4Gn7CB3BdOU/Zwxd4/JO0yudCMXt5T1PafQGqhl9S',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(8,'Peter Ochieng','p.ochieng@university.edu',NULL,'$2y$12$3s5SF7ISYukSxxg4m8GFXuCLQd0xTpD7KdhdG9qQoxDiqmlW73kXm',NULL,'2026-12-11 13:40:40','2026-12-11 13:40:40'),(9,'Amina Diallo','a.diallo@university.edu',NULL,'$2y$12$w1qVqYRUFC34NlFkr8h6BeJyZHz.sk4oNuZtSuR6Zxp/5qwueDJd.',NULL,'2026-12-11 13:40:41','2026-12-11 13:40:41'),(10,'Kwame Asare','k.asare@university.edu',NULL,'$2y$12$zjiXylU2uFdsUxPVje7a0ODAzER9M0v8j2LOuIXHqaYbneotQ80yW',NULL,'2026-12-11 13:40:41','2026-12-11 13:40:41');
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
INSERT INTO `workers` VALUES (1,1,'EMP0001','Administration','Records Officer','+234 8028828678','2880 Huels Cliffs Suite 171\nMckenzieview, OH 03339','1975-05-26','2018-05-31',104040.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(2,2,'EMP0002','Finance','Security Officer','+234 8042653110','625 Susanna Crossing\nLednerfurt, MA 13163-1313','1992-04-02','2019-10-14',58518.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(3,3,'EMP0003','Security','Admin Assistant','+234 8078552622','280 Melody Center Suite 704\nEast Bryana, UT 45409-8858','1987-10-11','2018-10-05',114572.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(4,4,'EMP0004','Finance','System Administrator','+234 8032953331','9732 Payton Haven\nNorth Lafayetteborough, MS 71627-1942','1984-11-02','2021-04-26',118951.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(5,5,'EMP0005','ICT','Librarian','+234 8089689060','28579 Howell Mission Apt. 694\nNew Camilla, CT 59510','1980-02-01','2019-07-04',137513.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(6,6,'EMP0006','Maintenance','System Administrator','+234 8098966367','46232 Judd Gateway Suite 567\nAbelshire, DE 81101-0797','1986-08-31','2017-11-29',84580.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(7,7,'EMP0007','Library','Accountant','+234 8063373086','5656 Benton Light Apt. 487\nKorytown, NE 23649','1976-04-22','2018-10-12',89082.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(8,8,'EMP0008','ICT','Technician','+234 8093042139','7126 Rice Skyway Suite 011\nPort Burdette, MS 48684','1992-07-30','2015-03-31',60924.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(9,9,'EMP0009','Maintenance','Records Officer','+234 8042216524','699 Kautzer Hill Apt. 721\nDantestad, MN 34892','1992-02-28','2021-03-16',128812.00,'2026-12-11 13:40:53','2026-12-11 13:40:53'),(10,10,'EMP0010','Registry','System Administrator','+234 8038687832','394 Lemke Court\nGerlachmouth, AR 55984','1989-03-31','2015-10-24',85480.00,'2026-12-11 13:40:53','2026-12-11 13:40:53');
/*!40000 ALTER TABLE `workers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'university_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-12 12:22:38
