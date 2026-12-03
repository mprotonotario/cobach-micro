-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: cobach_micro
-- ------------------------------------------------------
-- Server version	8.0.46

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
INSERT INTO `cache` VALUES ('cobach-rio-verde-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:97:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"ViewAny:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:10:\"View:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"Create:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"Update:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:12:\"Delete:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"DeleteAny:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:13:\"Restore:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:17:\"ForceDelete:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:20:\"ForceDeleteAny:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:16:\"RestoreAny:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:15:\"Replicate:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:13:\"Reorder:Group\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:31:\"ViewAny:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:28:\"View:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:30:\"Create:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:30:\"Update:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:30:\"Delete:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:33:\"DeleteAny:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:31:\"Restore:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:35:\"ForceDelete:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:38:\"ForceDeleteAny:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:34:\"RestoreAny:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:33:\"Replicate:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:31:\"Reorder:PeriodSubjectAssignment\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:14:\"ViewAny:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:11:\"View:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:13:\"Create:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:13:\"Update:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:13:\"Delete:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:16:\"DeleteAny:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:14:\"Restore:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:18:\"ForceDelete:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:21:\"ForceDeleteAny:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:17:\"RestoreAny:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:16:\"Replicate:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:14:\"Reorder:Period\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:18:\"ViewAny:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:15:\"View:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:17:\"Create:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:17:\"Update:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:17:\"Delete:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:20:\"DeleteAny:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:18:\"Restore:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:22:\"ForceDelete:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:25:\"ForceDeleteAny:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:21:\"RestoreAny:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:20:\"Replicate:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:18:\"Reorder:Permission\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:15:\"ViewAny:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:12:\"View:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:14:\"Create:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:14:\"Update:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:14:\"Delete:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:17:\"DeleteAny:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:15:\"Restore:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:19:\"ForceDelete:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:22:\"ForceDeleteAny:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:18:\"RestoreAny:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:17:\"Replicate:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:15:\"Reorder:Subject\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:15:\"ViewAny:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:12:\"View:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:14:\"Create:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:14:\"Update:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:14:\"Delete:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:17:\"DeleteAny:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:15:\"Restore:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:19:\"ForceDelete:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:22:\"ForceDeleteAny:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:18:\"RestoreAny:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:17:\"Replicate:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:15:\"Reorder:Teacher\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:12:\"ViewAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:9:\"View:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:11:\"Create:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:11:\"Update:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:11:\"Delete:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:14:\"DeleteAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:12:\"Restore:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:16:\"ForceDelete:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:19:\"ForceDeleteAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:81;a:4:{s:1:\"a\";i:82;s:1:\"b\";s:15:\"RestoreAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:82;a:4:{s:1:\"a\";i:83;s:1:\"b\";s:14:\"Replicate:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:83;a:4:{s:1:\"a\";i:84;s:1:\"b\";s:12:\"Reorder:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:84;a:4:{s:1:\"a\";i:85;s:1:\"b\";s:12:\"ViewAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:85;a:4:{s:1:\"a\";i:86;s:1:\"b\";s:9:\"View:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:86;a:4:{s:1:\"a\";i:87;s:1:\"b\";s:11:\"Create:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:87;a:4:{s:1:\"a\";i:88;s:1:\"b\";s:11:\"Update:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:88;a:4:{s:1:\"a\";i:89;s:1:\"b\";s:11:\"Delete:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:89;a:4:{s:1:\"a\";i:90;s:1:\"b\";s:14:\"DeleteAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:90;a:4:{s:1:\"a\";i:91;s:1:\"b\";s:12:\"Restore:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:91;a:4:{s:1:\"a\";i:92;s:1:\"b\";s:16:\"ForceDelete:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:92;a:4:{s:1:\"a\";i:93;s:1:\"b\";s:19:\"ForceDeleteAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:93;a:4:{s:1:\"a\";i:94;s:1:\"b\";s:15:\"RestoreAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:94;a:4:{s:1:\"a\";i:95;s:1:\"b\";s:14:\"Replicate:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:95;a:4:{s:1:\"a\";i:96;s:1:\"b\";s:12:\"Reorder:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:96;a:4:{s:1:\"a\";i:97;s:1:\"b\";s:24:\"View:GeneralSchedulePage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:9:\"superuser\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:13:\"administrador\";s:1:\"c\";s:3:\"web\";}}}',1796399048);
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
-- Table structure for table `global_blocks`
--

DROP TABLE IF EXISTS `global_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `global_blocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `period_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `day_of_week` tinyint unsigned NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `color_hex` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#FFFF00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gb_period_day_start_unique` (`period_id`,`day_of_week`,`start_time`),
  KEY `gb_period_day_idx` (`period_id`,`day_of_week`),
  CONSTRAINT `global_blocks_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `global_blocks`
--

LOCK TABLES `global_blocks` WRITE;
/*!40000 ALTER TABLE `global_blocks` DISABLE KEYS */;
INSERT INTO `global_blocks` VALUES (1,2,'TUTOR RESPONSABLE',2,'15:00:00','16:00:00','#FFFF00','2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,2,'TRABAJO COLEGIADO',3,'15:00:00','16:00:00','#E5E7EB','2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `global_blocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `grade` tinyint unsigned NOT NULL,
  `letter` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period_type` enum('A','B') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `groups_grade_letter_unique` (`grade`,`letter`),
  UNIQUE KEY `groups_name_period_type_unique` (`name`,`period_type`),
  KEY `groups_period_type_index` (`period_type`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `groups`
--

LOCK TABLES `groups` WRITE;
/*!40000 ALTER TABLE `groups` DISABLE KEYS */;
INSERT INTO `groups` VALUES (1,1,'A','1A','A','2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,1,'B','1B','A','2026-12-03 13:57:09','2026-12-03 13:57:09'),(3,3,'A','3A','A','2026-12-03 13:57:09','2026-12-03 13:57:09'),(4,3,'B','3B','A','2026-12-03 13:57:09','2026-12-03 13:57:09'),(5,5,'A','5A','A','2026-12-03 13:57:09','2026-12-03 13:57:09'),(6,2,'A','2A','B','2026-12-03 13:57:09','2026-12-03 13:57:09'),(7,2,'B','2B','B','2026-12-03 13:57:09','2026-12-03 13:57:09'),(8,4,'A','4A','B','2026-12-03 13:57:09','2026-12-03 13:57:09'),(9,4,'B','4B','B','2026-12-03 13:57:09','2026-12-03 13:57:09'),(10,6,'A','6A','B','2026-12-03 13:57:09','2026-12-03 13:57:09'),(11,5,'B','5B','A','2026-12-03 14:23:21','2026-12-03 14:23:21'),(12,6,'B','6B','B','2026-12-03 14:24:03','2026-12-03 14:24:03');
/*!40000 ALTER TABLE `groups` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_02_203146_create_permission_tables',1),(5,'2026_12_03_080001_create_periods_table',1),(6,'2026_12_03_080002_create_groups_table',1),(7,'2026_12_03_080003_create_teachers_table',1),(8,'2026_12_03_080004_create_subjects_table',1),(9,'2026_12_03_080005_create_period_subject_assignments_table',1),(10,'2026_12_03_080006_create_global_blocks_table',1),(11,'2026_12_03_080007_create_schedule_slots_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',2);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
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
-- Table structure for table `period_subject_assignments`
--

DROP TABLE IF EXISTS `period_subject_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `period_subject_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `period_id` bigint unsigned NOT NULL,
  `grade` tinyint unsigned NOT NULL,
  `subject_id` bigint unsigned NOT NULL,
  `teacher_id` bigint unsigned NOT NULL,
  `weekly_hours` tinyint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `psa_period_grade_subject_unique` (`period_id`,`grade`,`subject_id`),
  KEY `period_subject_assignments_subject_id_foreign` (`subject_id`),
  KEY `period_subject_assignments_teacher_id_foreign` (`teacher_id`),
  KEY `psa_period_grade_idx` (`period_id`,`grade`),
  KEY `psa_period_teacher_idx` (`period_id`,`teacher_id`),
  CONSTRAINT `period_subject_assignments_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `period_subject_assignments_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `period_subject_assignments_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `period_subject_assignments`
--

LOCK TABLES `period_subject_assignments` WRITE;
/*!40000 ALTER TABLE `period_subject_assignments` DISABLE KEYS */;
INSERT INTO `period_subject_assignments` VALUES (1,2,2,1,1,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(2,2,2,5,3,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(3,2,2,7,4,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(4,2,2,10,5,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(5,2,2,11,6,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(6,2,2,15,7,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(7,2,2,21,9,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(8,2,2,16,8,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(9,2,4,2,2,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(10,2,4,6,3,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(11,2,4,8,4,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(12,2,4,12,6,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(13,2,4,17,5,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(14,2,4,18,8,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(15,2,4,22,9,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(16,2,4,23,10,8,'2026-12-03 13:57:09','2026-12-03 14:03:43'),(17,2,6,3,1,4,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(18,2,6,4,2,3,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(19,2,6,9,3,4,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(20,2,6,13,5,3,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(21,2,6,14,6,4,'2026-12-03 13:57:10','2026-12-03 13:57:10'),(22,2,6,19,7,3,'2026-12-03 13:57:10','2026-12-03 13:57:10'),(23,2,6,20,7,3,'2026-12-03 13:57:10','2026-12-03 13:57:10'),(24,2,6,24,10,4,'2026-12-03 13:57:10','2026-12-03 13:57:10'),(25,2,6,25,10,4,'2026-12-03 13:57:10','2026-12-03 13:57:10');
/*!40000 ALTER TABLE `period_subject_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `periods`
--

DROP TABLE IF EXISTS `periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `periods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('A','B') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `periods_type_index` (`type`),
  KEY `periods_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `periods`
--

LOCK TABLES `periods` WRITE;
/*!40000 ALTER TABLE `periods` DISABLE KEYS */;
INSERT INTO `periods` VALUES (1,'2026-2027 A','A',0,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,'2026-2027 B','B',1,'2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `periods` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'ViewAny:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(2,'View:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(3,'Create:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(4,'Update:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(5,'Delete:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(6,'DeleteAny:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(7,'Restore:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(8,'ForceDelete:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(9,'ForceDeleteAny:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(10,'RestoreAny:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(11,'Replicate:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(12,'Reorder:Group','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(13,'ViewAny:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(14,'View:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(15,'Create:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(16,'Update:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(17,'Delete:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(18,'DeleteAny:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(19,'Restore:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(20,'ForceDelete:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(21,'ForceDeleteAny:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(22,'RestoreAny:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(23,'Replicate:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(24,'Reorder:PeriodSubjectAssignment','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(25,'ViewAny:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(26,'View:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(27,'Create:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(28,'Update:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(29,'Delete:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(30,'DeleteAny:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(31,'Restore:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(32,'ForceDelete:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(33,'ForceDeleteAny:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(34,'RestoreAny:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(35,'Replicate:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(36,'Reorder:Period','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(37,'ViewAny:Permission','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(38,'View:Permission','web','2026-12-03 13:57:08','2026-12-03 13:57:08'),(39,'Create:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(40,'Update:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(41,'Delete:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(42,'DeleteAny:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(43,'Restore:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(44,'ForceDelete:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(45,'ForceDeleteAny:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(46,'RestoreAny:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(47,'Replicate:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(48,'Reorder:Permission','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(49,'ViewAny:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(50,'View:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(51,'Create:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(52,'Update:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(53,'Delete:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(54,'DeleteAny:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(55,'Restore:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(56,'ForceDelete:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(57,'ForceDeleteAny:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(58,'RestoreAny:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(59,'Replicate:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(60,'Reorder:Subject','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(61,'ViewAny:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(62,'View:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(63,'Create:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(64,'Update:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(65,'Delete:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(66,'DeleteAny:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(67,'Restore:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(68,'ForceDelete:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(69,'ForceDeleteAny:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(70,'RestoreAny:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(71,'Replicate:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(72,'Reorder:Teacher','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(73,'ViewAny:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(74,'View:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(75,'Create:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(76,'Update:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(77,'Delete:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(78,'DeleteAny:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(79,'Restore:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(80,'ForceDelete:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(81,'ForceDeleteAny:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(82,'RestoreAny:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(83,'Replicate:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(84,'Reorder:User','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(85,'ViewAny:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(86,'View:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(87,'Create:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(88,'Update:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(89,'Delete:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(90,'DeleteAny:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(91,'Restore:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(92,'ForceDelete:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(93,'ForceDeleteAny:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(94,'RestoreAny:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(95,'Replicate:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(96,'Reorder:Role','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(97,'View:GeneralSchedulePage','web','2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(40,1),(41,1),(42,1),(43,1),(44,1),(45,1),(46,1),(47,1),(48,1),(49,1),(50,1),(51,1),(52,1),(53,1),(54,1),(55,1),(56,1),(57,1),(58,1),(59,1),(60,1),(61,1),(62,1),(63,1),(64,1),(65,1),(66,1),(67,1),(68,1),(69,1),(70,1),(71,1),(72,1),(73,1),(74,1),(75,1),(76,1),(77,1),(78,1),(79,1),(80,1),(81,1),(82,1),(83,1),(84,1),(85,1),(86,1),(87,1),(88,1),(89,1),(90,1),(91,1),(92,1),(93,1),(94,1),(95,1),(96,1),(97,1),(1,2),(2,2),(3,2),(4,2),(5,2),(6,2),(7,2),(8,2),(9,2),(10,2),(11,2),(12,2),(13,2),(14,2),(15,2),(16,2),(17,2),(18,2),(19,2),(20,2),(21,2),(22,2),(23,2),(24,2),(25,2),(26,2),(27,2),(28,2),(29,2),(30,2),(31,2),(32,2),(33,2),(34,2),(35,2),(36,2),(49,2),(50,2),(51,2),(52,2),(53,2),(54,2),(55,2),(56,2),(57,2),(58,2),(59,2),(60,2),(61,2),(62,2),(63,2),(64,2),(65,2),(66,2),(67,2),(68,2),(69,2),(70,2),(71,2),(72,2),(97,2);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'superuser','web','2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,'administrador','web','2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schedule_slots`
--

DROP TABLE IF EXISTS `schedule_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schedule_slots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `period_id` bigint unsigned NOT NULL,
  `group_id` bigint unsigned NOT NULL,
  `day_of_week` tinyint unsigned NOT NULL,
  `time_block` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period_subject_assignment_id` bigint unsigned DEFAULT NULL,
  `global_block_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ss_period_group_day_block_unique` (`period_id`,`group_id`,`day_of_week`,`time_block`),
  KEY `schedule_slots_group_id_foreign` (`group_id`),
  KEY `schedule_slots_global_block_id_foreign` (`global_block_id`),
  KEY `ss_period_day_block_idx` (`period_id`,`day_of_week`,`time_block`),
  KEY `ss_assignment_idx` (`period_subject_assignment_id`),
  CONSTRAINT `schedule_slots_global_block_id_foreign` FOREIGN KEY (`global_block_id`) REFERENCES `global_blocks` (`id`) ON DELETE SET NULL,
  CONSTRAINT `schedule_slots_group_id_foreign` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE,
  CONSTRAINT `schedule_slots_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `schedule_slots_period_subject_assignment_id_foreign` FOREIGN KEY (`period_subject_assignment_id`) REFERENCES `period_subject_assignments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=516 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schedule_slots`
--

LOCK TABLES `schedule_slots` WRITE;
/*!40000 ALTER TABLE `schedule_slots` DISABLE KEYS */;
INSERT INTO `schedule_slots` VALUES (341,2,6,1,'08:00-09:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(342,2,6,1,'09:00-10:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(344,2,6,1,'11:00-12:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(345,2,6,1,'12:00-13:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(346,2,6,1,'13:00-14:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(347,2,6,1,'14:00-15:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(348,2,6,2,'08:00-09:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(349,2,6,2,'09:00-10:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(350,2,6,2,'10:00-11:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(351,2,6,2,'11:00-12:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(352,2,6,2,'12:00-13:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(353,2,6,2,'15:00-16:00',NULL,1,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(354,2,6,3,'08:00-09:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(355,2,6,3,'09:00-10:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(356,2,6,3,'10:00-11:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(357,2,6,3,'11:00-12:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(358,2,6,3,'12:00-13:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(359,2,6,3,'13:00-14:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(360,2,6,3,'14:00-15:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(361,2,6,3,'15:00-16:00',NULL,2,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(362,2,6,4,'08:00-09:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(363,2,6,4,'09:00-10:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(364,2,6,4,'10:00-11:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(365,2,6,4,'11:00-12:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(366,2,6,4,'12:00-13:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(367,2,6,4,'13:00-14:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(368,2,6,4,'14:00-15:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(369,2,6,5,'08:00-09:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(370,2,6,5,'09:00-10:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(371,2,6,5,'10:00-11:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(372,2,6,5,'11:00-12:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(373,2,6,5,'12:00-13:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(374,2,6,5,'13:00-14:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(375,2,7,1,'08:00-09:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(376,2,7,1,'09:00-10:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(377,2,7,1,'10:00-11:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(379,2,7,1,'12:00-13:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(380,2,7,1,'13:00-14:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(381,2,7,2,'08:00-09:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(382,2,7,2,'09:00-10:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(383,2,7,2,'10:00-11:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(384,2,7,2,'11:00-12:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(385,2,7,2,'12:00-13:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(386,2,7,2,'13:00-14:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(387,2,7,2,'14:00-15:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(388,2,7,2,'15:00-16:00',NULL,1,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(389,2,7,3,'08:00-09:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(390,2,7,3,'09:00-10:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(391,2,7,3,'10:00-11:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(392,2,7,3,'11:00-12:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(393,2,7,3,'12:00-13:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(394,2,7,3,'15:00-16:00',NULL,2,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(395,2,7,4,'08:00-09:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(396,2,7,4,'09:00-10:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(397,2,7,4,'10:00-11:00',8,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(398,2,7,4,'11:00-12:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(399,2,7,4,'12:00-13:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(400,2,7,4,'13:00-14:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(401,2,7,4,'14:00-15:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(402,2,7,5,'08:00-09:00',5,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(403,2,7,5,'09:00-10:00',1,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(404,2,7,5,'10:00-11:00',7,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(405,2,7,5,'11:00-12:00',6,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(406,2,7,5,'12:00-13:00',2,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(407,2,7,5,'13:00-14:00',4,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(408,2,7,5,'14:00-15:00',3,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(409,2,8,1,'08:00-09:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(410,2,8,1,'09:00-10:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(411,2,8,1,'10:00-11:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(412,2,8,1,'11:00-12:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(413,2,8,1,'12:00-13:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(414,2,8,1,'13:00-14:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(415,2,8,1,'14:00-15:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(416,2,8,2,'08:00-09:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(417,2,8,2,'09:00-10:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(418,2,8,2,'10:00-11:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(419,2,8,2,'11:00-12:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(420,2,8,2,'12:00-13:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(421,2,8,2,'13:00-14:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(422,2,8,2,'15:00-16:00',NULL,1,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(423,2,8,3,'08:00-09:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(424,2,8,3,'09:00-10:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(425,2,8,3,'10:00-11:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(426,2,8,3,'11:00-12:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(427,2,8,3,'12:00-13:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(428,2,8,3,'13:00-14:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(429,2,8,3,'15:00-16:00',NULL,2,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(430,2,8,4,'08:00-09:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(431,2,8,4,'09:00-10:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(432,2,8,4,'10:00-11:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(433,2,8,4,'11:00-12:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(434,2,8,4,'12:00-13:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(435,2,8,4,'13:00-14:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(436,2,8,4,'14:00-15:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(437,2,8,5,'08:00-09:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(438,2,8,5,'09:00-10:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(439,2,8,5,'10:00-11:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(440,2,8,5,'11:00-12:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(441,2,8,5,'12:00-13:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(442,2,8,5,'13:00-14:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(443,2,9,1,'08:00-09:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(444,2,9,1,'09:00-10:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(445,2,9,1,'10:00-11:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(446,2,9,1,'11:00-12:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(447,2,9,1,'12:00-13:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(448,2,9,1,'13:00-14:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(449,2,9,2,'08:00-09:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(450,2,9,2,'09:00-10:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(451,2,9,2,'10:00-11:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(452,2,9,2,'11:00-12:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(453,2,9,2,'12:00-13:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(454,2,9,2,'13:00-14:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(455,2,9,2,'15:00-16:00',NULL,1,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(456,2,9,3,'08:00-09:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(457,2,9,3,'09:00-10:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(458,2,9,3,'10:00-11:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(459,2,9,3,'11:00-12:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(460,2,9,3,'12:00-13:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(461,2,9,3,'13:00-14:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(462,2,9,3,'14:00-15:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(463,2,9,3,'15:00-16:00',NULL,2,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(464,2,9,4,'08:00-09:00',12,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(465,2,9,4,'09:00-10:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(466,2,9,4,'10:00-11:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(467,2,9,4,'11:00-12:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(468,2,9,4,'12:00-13:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(469,2,9,4,'13:00-14:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(470,2,9,5,'08:00-09:00',13,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(471,2,9,5,'09:00-10:00',16,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(472,2,9,5,'10:00-11:00',9,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(473,2,9,5,'11:00-12:00',11,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(474,2,9,5,'12:00-13:00',15,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(475,2,9,5,'13:00-14:00',10,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(476,2,9,5,'14:00-15:00',14,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(477,2,10,1,'08:00-09:00',21,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(478,2,10,1,'09:00-10:00',25,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(479,2,10,1,'10:00-11:00',18,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(480,2,10,1,'11:00-12:00',24,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(481,2,10,2,'08:00-09:00',19,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(482,2,10,2,'09:00-10:00',20,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(483,2,10,2,'10:00-11:00',25,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(484,2,10,2,'15:00-16:00',NULL,1,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(485,2,10,3,'08:00-09:00',24,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(486,2,10,3,'09:00-10:00',17,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(487,2,10,3,'10:00-11:00',18,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(488,2,10,3,'11:00-12:00',22,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(489,2,10,3,'15:00-16:00',NULL,2,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(490,2,10,4,'08:00-09:00',22,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(491,2,10,4,'09:00-10:00',21,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(492,2,10,4,'10:00-11:00',23,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(493,2,10,4,'11:00-12:00',17,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(494,2,10,5,'08:00-09:00',23,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(495,2,10,5,'09:00-10:00',20,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(496,2,10,5,'10:00-11:00',19,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(497,2,12,1,'08:00-09:00',25,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(498,2,12,1,'09:00-10:00',17,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(499,2,12,1,'10:00-11:00',19,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(500,2,12,2,'08:00-09:00',21,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(501,2,12,2,'09:00-10:00',19,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(502,2,12,2,'15:00-16:00',NULL,1,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(503,2,12,3,'08:00-09:00',20,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(504,2,12,3,'09:00-10:00',23,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(505,2,12,3,'10:00-11:00',24,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(506,2,12,3,'15:00-16:00',NULL,2,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(507,2,12,4,'08:00-09:00',18,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(508,2,12,4,'09:00-10:00',25,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(509,2,12,4,'10:00-11:00',21,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(510,2,12,5,'08:00-09:00',24,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(511,2,12,5,'09:00-10:00',22,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(512,2,12,5,'10:00-11:00',17,NULL,'2026-12-03 14:24:41','2026-12-03 14:24:41'),(515,2,6,1,'10:00-11:00',1,NULL,'2026-12-03 14:42:06','2026-12-03 14:42:06');
/*!40000 ALTER TABLE `schedule_slots` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('CVzmuzUHWChCGLh0GBo67wy3usOjRm78e5R7jUpW',1,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJBa3JzdktnaGRObG4wOWdhaVc5cWVlbW5QNzJnMUx1Um9yTThrQ3R0IiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoidlQ0djZQYUMxOGxsMW5mZWRjek9SVWp1RVZNS0NYblQ5RE9oREhSOCJ9LCJ0YWJsZXMiOnsiZTIxYmI0MjFkNzY2NWMzZDY4MzNlMDcyMjI2Mjg4NGMxOGQzYWFhODhkZDRlMTU5ZmJkMzdmYjEyNDUyYTdkYSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImdyYWRlIiwibGFiZWwiOiJHcmFkbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdWJqZWN0LmNvbG9yX2hleCIsImxhYmVsIjoiQ29sb3IiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3ViamVjdC5jb2RlIiwibGFiZWwiOiJDbGF2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdWJqZWN0Lm5hbWUiLCJsYWJlbCI6IkFzaWduYXR1cmEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidGVhY2hlci5mdWxsX25hbWUiLCJsYWJlbCI6IkRvY2VudGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic2NoZWR1bGVfc2xvdHNfY291bnQiLCJsYWJlbCI6IkNvYmVydHVyYSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjI3NjQ4M2VhYTYwMjhlMTQ2YTMyMjRiZGUxODE0NjFmYzcxM2M1NTFmZGNiOGM4NDZmMWY4YmE2ZTQ2MDllOTgiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpZCIsImxhYmVsIjoiSUQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTm9tYnJlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVtYWlsIiwibGFiZWwiOiJDb3JyZW8gZWxlY3RyXHUwMGYzbmljbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJyb2xlcy5uYW1lIiwibGFiZWwiOiJSb2xlcyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjcmVhdGVkX2F0IiwibGFiZWwiOiJDcmVhZG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidXBkYXRlZF9hdCIsImxhYmVsIjoiQWN0dWFsaXphZG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfV19fX0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDgwXC9hZG1pblwvdXNlcnMiLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLnJlc291cmNlcy51c2Vycy5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI1MmZkZmFiYjc4NTFlY2YyNDk5NDE1NjA5MDM2ZDZjYTlkZmVmMjdlOTZjNTg4ZTc1MTM3ZWQ0NmQ1YzAxMDU2In0=',1796310540),('jTniu7off40p3RuGrMWhRIaFBJV4zgRr2iMqVuuZ',2,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ0WFg2RjhzN2pPeEM3ZnIwTVZZYWRzbmF3S2R1YVVJbzlhMTdXb0RoIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94Ijoia2NhNTRiN0pwM1VIY1FETzFDRzhVYThQZFRydHEzd0dseXRsRk02QSJ9LCJ0YWJsZXMiOnsiMjc2NDgzZWFhNjAyOGUxNDZhMzIyNGJkZTE4MTQ2MWZjNzEzYzU1MWZkY2I4Yzg0NmYxZjhiYTZlNDYwOWU5OCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlkIiwibGFiZWwiOiJJRCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOb21icmUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZW1haWwiLCJsYWJlbCI6IkNvcnJlbyBlbGVjdHJcdTAwZjNuaWNvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InJvbGVzLm5hbWUiLCJsYWJlbCI6IlJvbGVzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNyZWF0ZWRfYXQiLCJsYWJlbCI6IkNyZWFkbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJBY3R1YWxpemFkbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9XX0sImUyMWJiNDIxZDc2NjVjM2Q2ODMzZTA3MjIyNjI4ODRjMThkM2FhYTg4ZGQ0ZTE1OWZiZDM3ZmIxMjQ1MmE3ZGEiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJncmFkZSIsImxhYmVsIjoiR3JhZG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3ViamVjdC5jb2xvcl9oZXgiLCJsYWJlbCI6IkNvbG9yIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1YmplY3QuY29kZSIsImxhYmVsIjoiQ2xhdmUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3ViamVjdC5uYW1lIiwibGFiZWwiOiJBc2lnbmF0dXJhIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InRlYWNoZXIuZnVsbF9uYW1lIiwibGFiZWwiOiJEb2NlbnRlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNjaGVkdWxlX3Nsb3RzX2NvdW50IiwibGFiZWwiOiJDb2JlcnR1cmEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCJjOTMwMGFkYWE1YmQ2Y2Y3ODkxZGZkYmRlNzg2ZjEzM2Y0NmNiYjE3MGI4OTQxY2IwYzIwOTJmOTk2NmY0Yzc1Ijp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGVyaW9kLm5hbWUiLCJsYWJlbCI6IlBlcmlvZG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZ3JhZGUiLCJsYWJlbCI6IkdyYWRvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Imdyb3Vwc19saXN0IiwibGFiZWwiOiJHcnVwb3MgZGVsIGdyYWRvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1YmplY3QuY29sb3JfaGV4IiwibGFiZWwiOiJDb2xvciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdWJqZWN0LmNvZGUiLCJsYWJlbCI6IkNsYXZlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1YmplY3QubmFtZSIsImxhYmVsIjoiQXNpZ25hdHVyYSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0ZWFjaGVyLmZ1bGxfbmFtZSIsImxhYmVsIjoiRG9jZW50ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ3ZWVrbHlfaG91cnMiLCJsYWJlbCI6IkhvcmFzIHRvdGFsZXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic2NoZWR1bGVfc2xvdHNfY291bnQiLCJsYWJlbCI6IkVuIHNcdTAwZTFiYW5hIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiYWUzZDM2OWMzZTIwYjQxYmQ0M2I4MGNhNzJmNGJiNDM4NzMzMDUxMTU2NDkxMDFhZGJmOTI3YTAwNjk5NjcwYiI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6IlBlcmlvZG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidHlwZSIsImxhYmVsIjoiVGlwbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJhY3RpdmVfZ3JvdXBzIiwibGFiZWwiOiJHcnVwb3MgaGFiaWxpdGFkb3MiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZ2xvYmFsX2Jsb2Nrc19jb3VudCIsImxhYmVsIjoiQmxvcXVlcyBnbG9iYWxlcyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdWJqZWN0X2Fzc2lnbm1lbnRzX2NvdW50IiwibGFiZWwiOiJDYXJnYXMgYWNhZFx1MDBlOW1pY2FzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiQWN0aXZvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiYmJlYjc3NDQyNmVlYWIxMzExYmZhNDI2M2UyMzE0YTJjMDM0OGFhOWY0NDc2MzQxOGM2NDBhMzM2YzhjMmM5ZCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImZ1bGxfbmFtZSIsImxhYmVsIjoiRG9jZW50ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJlbWFpbCIsImxhYmVsIjoiQ29ycmVvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpmYWxzZX0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImFjdGl2ZV9ob3VycyIsImxhYmVsIjoiQ2FyZ2EgaG9yYXJpYSAoUGVyaW9kbyBhY3Rpdm8pIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImFjdGl2ZV9zdWJqZWN0cyIsImxhYmVsIjoiTWF0ZXJpYXMgaW1wYXJ0aWRhcyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19hY3RpdmUiLCJsYWJlbCI6IkFjdGl2byIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjQzNWU5MDVlM2RlMGQzODZlY2UwZjYwNTFkMWYzNzA0ZTBlNjVhMjEyZGQ1ZDE4MDIyNWQzZmM1ZWE0ODNjYWUiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb2xvcl9oZXgiLCJsYWJlbCI6IkNvbG9yIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvZGUiLCJsYWJlbCI6IkNsYXZlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5vbWJyZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb2xvcl9oZXgiLCJsYWJlbCI6IkhleCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwZXJpb2RfYXNzaWdubWVudHNfY291bnQiLCJsYWJlbCI6IkdydXBvcyBhc2lnbmFkb3MiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCI2NzkyOWQzYWU5YmZkMjFjYmNlYmIxMmY3MmY5NTViY2JlYjA3MTFjYmRkZDhmNzgwYThlZmUxZmRlNjY1M2FkIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiR3J1cG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZ3JhZGUiLCJsYWJlbCI6IkdyYWRvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImxldHRlciIsImxhYmVsIjoiTGV0cmEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGVyaW9kX3R5cGUiLCJsYWJlbCI6IlBlcmlvZG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19fX0sInVybCI6W10sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODA4MFwvYWRtaW5cL2dlbmVyYWwtc2NoZWR1bGUtcGFnZSIsInJvdXRlIjoiZmlsYW1lbnQuYWRtaW4ucGFnZXMuZ2VuZXJhbC1zY2hlZHVsZS1wYWdlIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiMWY2Mjc1ODJkNWY0MzI4MjFjYjU3NDM1ZWQzMzNmMTE2ZGU4ZjczZDcxMTc4MjRiNzgzN2Q2NzE3NTZhMWI3YSIsImltcGVyc29uYXRvcl9pZCI6MX0=',1796312772);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color_hex` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#FDE9D9',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subjects_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (1,'PEMA 2','Pensamiento Matemático 2','#FDE9D9','2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,'TMSI','Temas Selectos de Matemáticas I','#FDE9D9','2026-12-03 13:57:09','2026-12-03 13:57:09'),(3,'TSM II','Temas Selectos de Matemáticas II','#FDE9D9','2026-12-03 13:57:09','2026-12-03 13:57:09'),(4,'TPV II','Taller de Probabilidad y Estadística II','#FDE9D9','2026-12-03 13:57:09','2026-12-03 13:57:09'),(5,'LEYCO 2','Lengua y Comunicación 2','#EBF1DE','2026-12-03 13:57:09','2026-12-03 13:57:09'),(6,'PEM LIT','Pensamiento Literario','#EBF1DE','2026-12-03 13:57:09','2026-12-03 13:57:09'),(7,'INGLES 2','Inglés 2','#EBF1DE','2026-12-03 13:57:09','2026-12-03 13:57:09'),(8,'INGLES 4','Inglés 4','#EBF1DE','2026-12-03 13:57:09','2026-12-03 13:57:09'),(9,'COM SOC 2','Comunicación y Sociedad 2','#EBF1DE','2026-12-03 13:57:09','2026-12-03 13:57:09'),(10,'P. FILOSOFICO 2','Pensamiento Filosófico 2','#DAEEF3','2026-12-03 13:57:09','2026-12-03 13:57:09'),(11,'SOCIALES 2','Ciencias Sociales 2','#DAEEF3','2026-12-03 13:57:09','2026-12-03 13:57:09'),(12,'C. HISTORICA 1','Conciencia Histórica 1','#DAEEF3','2026-12-03 13:57:09','2026-12-03 13:57:09'),(13,'FUND ADMIN 2','Fundamentos de Administración 2','#DAEEF3','2026-12-03 13:57:09','2026-12-03 13:57:09'),(14,'C. HISTORICA 3','Conciencia Histórica 3','#DAEEF3','2026-12-03 13:57:09','2026-12-03 13:57:09'),(15,'C. NATURALES 2','Ciencias Naturales 2','#CCC0DA','2026-12-03 13:57:09','2026-12-03 13:57:09'),(16,'TC','Temas de Ciencias','#CCC0DA','2026-12-03 13:57:09','2026-12-03 13:57:09'),(17,'ESPACIO Y SOC','Espacio y Sociedad','#CCC0DA','2026-12-03 13:57:09','2026-12-03 13:57:09'),(18,'REAC QUIM','Reacciones Químicas','#CCC0DA','2026-12-03 13:57:09','2026-12-03 13:57:09'),(19,'ORGANIS','Organismos','#CCC0DA','2026-12-03 13:57:09','2026-12-03 13:57:09'),(20,'SALUD INT II','Salud Integral II','#CCC0DA','2026-12-03 13:57:09','2026-12-03 13:57:09'),(21,'C. DIGITAL 2','Cultura Digital 2','#E6B8B7','2026-12-03 13:57:09','2026-12-03 13:57:09'),(22,'COM VIR','Comunidades Virtuales','#E6B8B7','2026-12-03 13:57:09','2026-12-03 13:57:09'),(23,'MTTO Y REDES','Mantenimiento y Redes','#E6B8B7','2026-12-03 13:57:09','2026-12-03 13:57:09'),(24,'PAG WEB','Páginas Web','#E6B8B7','2026-12-03 13:57:09','2026-12-03 13:57:09'),(25,'DISE DIG','Diseño Digital','#E6B8B7','2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teachers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_weekly_hours` smallint unsigned NOT NULL DEFAULT '40',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `teachers_email_unique` (`email`),
  KEY `teachers_last_name_first_name_index` (`last_name`,`first_name`),
  KEY `teachers_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `teachers`
--

LOCK TABLES `teachers` WRITE;
/*!40000 ALTER TABLE `teachers` DISABLE KEYS */;
INSERT INTO `teachers` VALUES (1,'Carlos','Mendoza Ríos','c.mendoza@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,'Laura','Salazar Vega','l.salazar@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(3,'Sofía','Navarro Cruz','s.navarro@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(4,'Ricardo','Paredes Luna','r.paredes@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(5,'Patricia','Ibarra Soto','p.ibarra@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(6,'Fernando','Ortega Díaz','f.ortega@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(7,'Valeria','Campos León','v.campos@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(8,'Jorge','Ruiz Morales','j.ruiz@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(9,'Andrea','Torres Silva','a.torres@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(10,'Miguel','Herrera Gómez','m.herrera@cobach.local',40,1,'2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `teachers` ENABLE KEYS */;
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
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super User','superuser@cobach.local','2026-12-03 13:57:09','$2y$12$z2rmjYo4XiTgYqJl54G7puxODiI2hmxU22HcNHN8JJNxQsd07AyV6',NULL,'2026-12-03 13:57:09','2026-12-03 13:57:09'),(2,'Administrador','admin@cobach.local','2026-12-03 13:57:09','$2y$12$UTkX9SDTjTVsJs0.JNUb/..E6eDnUvnM6NP1Uvm65z7NeyT55DAY2',NULL,'2026-12-03 13:57:09','2026-12-03 13:57:09');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'cobach_micro'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 15:52:16
