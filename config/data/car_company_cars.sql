-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: localhost    Database: car_company
-- ------------------------------------------------------
-- Server version	8.0.39

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cars`
--

DROP TABLE IF EXISTS `cars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cars` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` year DEFAULT NULL,
  `color` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mileage` int DEFAULT '0' COMMENT 'المسافة المقطوعة بالكيلومتر',
  `description` text COLLATE utf8mb4_unicode_ci,
  `features` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON array of features',
  `price` decimal(10,2) NOT NULL COMMENT 'سعر البيع',
  `rental_price_per_day` decimal(10,2) DEFAULT NULL COMMENT 'سعر التأجير اليومي',
  `type` enum('sale','rent','both') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sale',
  `status` enum('available','sold','rented','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'default-car.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_type` (`type`),
  KEY `idx_price` (`price`),
  KEY `idx_year` (`year`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cars`
--

LOCK TABLES `cars` WRITE;
/*!40000 ALTER TABLE `cars` DISABLE KEYS */;
INSERT INTO `cars` VALUES (1,'BMW','A34',2024,'وردي',5000,'سيارة عائلية فاخرة بحالة ممتازة','[\"مكيف هواء\", \"نظام ملاحة GPS\", \"كاميرا خلفية\", \"مقاعد جلدية\"]',95000.00,150.00,'both','available','08d308b3274270b6e1c156e55fd8117d.jpg','2026-01-24 13:14:59','2026-01-24 16:09:51'),(2,'هوندا أكورد','2023',2023,'أسود',12000,'سيارة سيدان رياضية','[\"مكيف هواء\", \"نظام صوتي متطور\", \"فتحة سقف\"]',85000.00,130.00,'both','rented','0916294ec5c1ccdb25f4f8da0931d16d.jpg','2026-01-24 13:14:59','2026-01-24 16:06:17'),(3,'BMW X5','2024',2024,'رمادي',3000,'سيارة SUV فاخرة','[\"دفع رباعي\", \"مقاعد جلدية\", \"نظام ملاحة\", \"شاشة كبيرة\"]',250000.00,350.00,'both','available','0a350ae119b35c7d896d9dacea1015b1.jpg','2026-01-24 13:14:59','2026-01-24 14:37:36'),(4,'مرسيدس C-Class','2023',2023,'فضي',8000,'سيارة سيدان فاخرة','[\"مقاعد جلدية\", \"نظام صوتي Burmester\", \"أضواء LED\"]',180000.00,250.00,'sale','available','1721684420_3119fe2af01ed0204069e543ec002be4.jpg','2026-01-24 13:14:59','2026-01-24 14:37:36'),(5,'نيسان باترول','2024',2024,'ذهبي',2000,'سيارة دفع رباعي قوية','[\"دفع رباعي\", \"7 مقاعد\", \"نظام تحكم بالتضاريس\"]',210000.00,300.00,'rent','available','1721684420_6108c2f33419f491a0f7b9cce207fadb.jpg','2026-01-24 13:14:59','2026-01-24 14:37:36');
/*!40000 ALTER TABLE `cars` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-24 19:14:19
