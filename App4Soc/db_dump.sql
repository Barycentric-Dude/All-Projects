-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: society_erp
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
-- Current Database: `society_erp`
--

/*!40000 DROP DATABASE IF EXISTS `society_erp`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `society_erp` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `society_erp`;

--
-- Table structure for table `account_groups`
--

DROP TABLE IF EXISTS `account_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `account_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `group_name` varchar(200) NOT NULL,
  `group_type` enum('assets','liabilities','income','expenses','equity') NOT NULL,
  `parent_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `account_groups_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `account_groups_ibfk_2` FOREIGN KEY (`parent_id`) REFERENCES `account_groups` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `account_groups`
--

LOCK TABLES `account_groups` WRITE;
/*!40000 ALTER TABLE `account_groups` DISABLE KEYS */;
INSERT INTO `account_groups` VALUES (1,1,'Current Assets','assets',NULL,'2026-05-18 20:25:27'),(2,1,'Fixed Assets','assets',NULL,'2026-05-18 20:25:27'),(3,1,'Current Liabilities','liabilities',NULL,'2026-05-18 20:25:27'),(4,1,'Capital Account','equity',NULL,'2026-05-18 20:25:27'),(5,1,'Maintenance Income','income',NULL,'2026-05-18 20:25:27'),(6,1,'Other Income','income',NULL,'2026-05-18 20:25:27'),(7,1,'Operating Expenses','expenses',NULL,'2026-05-18 20:25:27'),(8,1,'Administrative Expenses','expenses',NULL,'2026-05-18 20:25:27');
/*!40000 ALTER TABLE `account_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `accounts`
--

DROP TABLE IF EXISTS `accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `accounts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `group_id` int DEFAULT NULL,
  `account_name` varchar(200) NOT NULL,
  `account_code` varchar(50) DEFAULT NULL,
  `opening_balance` decimal(10,2) DEFAULT '0.00',
  `balance_type` enum('dr','cr') DEFAULT 'dr',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `group_id` (`group_id`),
  CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `accounts_ibfk_2` FOREIGN KEY (`group_id`) REFERENCES `account_groups` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
INSERT INTO `accounts` VALUES (1,1,1,'Cash in Hand','CA-001',50000.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(2,1,1,'Bank Account','CA-002',500000.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(3,1,3,'Security Deposits','CL-001',0.00,'cr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(4,1,4,'Capital Fund','EQ-001',0.00,'cr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(5,1,5,'Maintenance Charges','IN-001',0.00,'cr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(6,1,5,'Parking Charges','IN-002',0.00,'cr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(7,1,5,'Water Charges','IN-003',0.00,'cr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(8,1,7,'Electricity Charges','EX-001',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(9,1,7,'Water Supply','EX-002',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(10,1,7,'Security Services','EX-003',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(11,1,7,'Cleaning & Housekeeping','EX-004',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(12,1,7,'Lift Maintenance','EX-005',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(13,1,8,'Salary & Wages','AD-001',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(14,1,8,'Office Expenses','AD-002',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(15,1,8,'Legal & Professional','AD-003',0.00,'dr',1,'2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `society_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `activity_type` varchar(50) DEFAULT NULL,
  `activity` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `society_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) DEFAULT NULL,
  `reference_id` int DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_user` (`user_id`),
  KEY `idx_audit_society` (`society_id`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE SET NULL,
  CONSTRAINT `audit_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,NULL,1,'login','auth',1,'User logged in','','','2026-05-18 20:26:13'),(2,NULL,1,'login','auth',1,'User logged in','172.21.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','2026-05-19 03:00:36');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bill_details`
--

DROP TABLE IF EXISTS `bill_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bill_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `bill_id` int NOT NULL,
  `head_id` int DEFAULT NULL,
  `head_name` varchar(200) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT '0.00',
  `calculation_details` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `bill_id` (`bill_id`),
  KEY `head_id` (`head_id`),
  CONSTRAINT `bill_details_ibfk_1` FOREIGN KEY (`bill_id`) REFERENCES `maintenance_bills` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bill_details_ibfk_2` FOREIGN KEY (`head_id`) REFERENCES `maintenance_heads` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_details`
--

LOCK TABLES `bill_details` WRITE;
/*!40000 ALTER TABLE `bill_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `bill_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `co_owners`
--

DROP TABLE IF EXISTS `co_owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `co_owners` (
  `id` int NOT NULL AUTO_INCREMENT,
  `owner_id` int NOT NULL,
  `co_owner_name` varchar(200) NOT NULL,
  `relation` varchar(50) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `co_owners_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `co_owners`
--

LOCK TABLES `co_owners` WRITE;
/*!40000 ALTER TABLE `co_owners` DISABLE KEYS */;
/*!40000 ALTER TABLE `co_owners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaint_categories`
--

DROP TABLE IF EXISTS `complaint_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  CONSTRAINT `complaint_categories_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaint_categories`
--

LOCK TABLES `complaint_categories` WRITE;
/*!40000 ALTER TABLE `complaint_categories` DISABLE KEYS */;
INSERT INTO `complaint_categories` VALUES (1,1,'Water','2026-05-18 20:25:27'),(2,1,'Electricity','2026-05-18 20:25:27'),(3,1,'Lift','2026-05-18 20:25:27'),(4,1,'Parking','2026-05-18 20:25:27'),(5,1,'Security','2026-05-18 20:25:27'),(6,1,'Housekeeping','2026-05-18 20:25:27'),(7,1,'Noise','2026-05-18 20:25:27'),(8,1,'Leakage','2026-05-18 20:25:27'),(9,1,'Other','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `complaint_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `flat_id` int DEFAULT NULL,
  `user_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `description` text,
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `status` enum('open','assigned','in_progress','resolved','closed') DEFAULT 'open',
  `assigned_to` int DEFAULT NULL,
  `resolution_notes` text,
  `resolved_at` datetime DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `flat_id` (`flat_id`),
  KEY `user_id` (`user_id`),
  KEY `category_id` (`category_id`),
  KEY `assigned_to` (`assigned_to`),
  KEY `idx_complaints_society` (`society_id`),
  CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE SET NULL,
  CONSTRAINT `complaints_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaints_ibfk_4` FOREIGN KEY (`category_id`) REFERENCES `complaint_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `complaints_ibfk_5` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `document_type` enum('society_registration','agm_minutes','flat_agreement','tenant_agreement','bill','invoice','other') DEFAULT 'other',
  `title` varchar(200) NOT NULL,
  `description` text,
  `file_path` varchar(255) NOT NULL,
  `uploaded_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `documents_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `vendor_id` int DEFAULT NULL,
  `expense_date` date NOT NULL,
  `invoice_no` varchar(100) DEFAULT NULL,
  `expense_head` varchar(200) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `gst_amount` decimal(10,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `payment_status` enum('pending','paid','partial','cancelled') DEFAULT 'pending',
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `bill_file` varchar(255) DEFAULT NULL,
  `remarks` text,
  `approved_by` int DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `approved_by` (`approved_by`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_ibfk_2` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flat_transfer_history`
--

DROP TABLE IF EXISTS `flat_transfer_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flat_transfer_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `flat_id` int NOT NULL,
  `from_owner_id` int DEFAULT NULL,
  `to_owner_id` int DEFAULT NULL,
  `transfer_date` date NOT NULL,
  `transfer_type` enum('sale','gift','inheritance','other') DEFAULT 'sale',
  `remarks` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `flat_id` (`flat_id`),
  KEY `from_owner_id` (`from_owner_id`),
  KEY `to_owner_id` (`to_owner_id`),
  CONSTRAINT `flat_transfer_history_ibfk_1` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE,
  CONSTRAINT `flat_transfer_history_ibfk_2` FOREIGN KEY (`from_owner_id`) REFERENCES `owners` (`id`) ON DELETE SET NULL,
  CONSTRAINT `flat_transfer_history_ibfk_3` FOREIGN KEY (`to_owner_id`) REFERENCES `owners` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flat_transfer_history`
--

LOCK TABLES `flat_transfer_history` WRITE;
/*!40000 ALTER TABLE `flat_transfer_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `flat_transfer_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flat_types`
--

DROP TABLE IF EXISTS `flat_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flat_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  CONSTRAINT `flat_types_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flat_types`
--

LOCK TABLES `flat_types` WRITE;
/*!40000 ALTER TABLE `flat_types` DISABLE KEYS */;
INSERT INTO `flat_types` VALUES (1,1,'1 BHK','One Bedroom Hall Kitchen','2026-05-18 20:25:27'),(2,1,'2 BHK','Two Bedroom Hall Kitchen','2026-05-18 20:25:27'),(3,1,'3 BHK','Three Bedroom Hall Kitchen','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `flat_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `flats`
--

DROP TABLE IF EXISTS `flats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `wing_id` int DEFAULT NULL,
  `flat_number` varchar(50) NOT NULL,
  `floor_number` int DEFAULT '0',
  `flat_type_id` int DEFAULT NULL,
  `built_up_area` decimal(10,2) DEFAULT '0.00',
  `carpet_area` decimal(10,2) DEFAULT '0.00',
  `super_built_up_area` decimal(10,2) DEFAULT '0.00',
  `parking_slots` int DEFAULT '0',
  `ownership_status` enum('owned','rented','vacant') DEFAULT 'vacant',
  `occupancy_status` enum('owner','tenant','vacant') DEFAULT 'vacant',
  `water_meter_no` varchar(50) DEFAULT NULL,
  `electric_meter_no` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `flat_type_id` (`flat_type_id`),
  KEY `idx_flats_society` (`society_id`),
  KEY `idx_flats_wing` (`wing_id`),
  CONSTRAINT `flats_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `flats_ibfk_2` FOREIGN KEY (`wing_id`) REFERENCES `wings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `flats_ibfk_3` FOREIGN KEY (`flat_type_id`) REFERENCES `flat_types` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flats`
--

LOCK TABLES `flats` WRITE;
/*!40000 ALTER TABLE `flats` DISABLE KEYS */;
INSERT INTO `flats` VALUES (1,1,1,'101',1,NULL,650.00,500.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(2,1,1,'102',1,NULL,750.00,580.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(3,1,1,'103',1,NULL,650.00,500.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(4,1,1,'201',2,NULL,650.00,500.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(5,1,1,'202',2,NULL,750.00,580.00,0.00,0,'vacant','vacant',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(6,1,1,'203',2,NULL,650.00,500.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(7,1,2,'101',1,NULL,650.00,500.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(8,1,2,'102',1,NULL,750.00,580.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(9,1,2,'103',1,NULL,650.00,500.00,0.00,0,'vacant','tenant',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(10,1,2,'201',2,NULL,750.00,580.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(11,1,2,'202',2,NULL,650.00,500.00,0.00,0,'vacant','vacant',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(12,1,2,'203',2,NULL,750.00,580.00,0.00,0,'vacant','owner',NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `flats` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ledger_entries`
--

DROP TABLE IF EXISTS `ledger_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ledger_entries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `account_id` int DEFAULT NULL,
  `voucher_id` int DEFAULT NULL,
  `entry_date` date NOT NULL,
  `ledger_side` enum('dr','cr') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `running_balance` decimal(10,2) DEFAULT '0.00',
  `narration` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `voucher_id` (`voucher_id`),
  KEY `idx_ledger_society` (`society_id`),
  KEY `idx_ledger_account` (`account_id`),
  KEY `idx_ledger_date` (`entry_date`),
  CONSTRAINT `ledger_entries_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ledger_entries_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ledger_entries_ibfk_3` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ledger_entries`
--

LOCK TABLES `ledger_entries` WRITE;
/*!40000 ALTER TABLE `ledger_entries` DISABLE KEYS */;
/*!40000 ALTER TABLE `ledger_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `maintenance_bills`
--

DROP TABLE IF EXISTS `maintenance_bills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `maintenance_bills` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `flat_id` int NOT NULL,
  `bill_no` varchar(50) NOT NULL,
  `bill_month` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `opening_arrears` decimal(10,2) DEFAULT '0.00',
  `current_charges` decimal(10,2) DEFAULT '0.00',
  `penalty` decimal(10,2) DEFAULT '0.00',
  `adjustments` decimal(10,2) DEFAULT '0.00',
  `total_payable` decimal(10,2) DEFAULT '0.00',
  `total_paid` decimal(10,2) DEFAULT '0.00',
  `closing_balance` decimal(10,2) DEFAULT '0.00',
  `status` enum('draft','generated','partial','paid','overdue','cancelled') DEFAULT 'draft',
  `generated_by` int DEFAULT NULL,
  `generated_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `remarks` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `generated_by` (`generated_by`),
  KEY `idx_bills_society` (`society_id`),
  KEY `idx_bills_flat` (`flat_id`),
  KEY `idx_bills_month` (`bill_month`),
  CONSTRAINT `maintenance_bills_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `maintenance_bills_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE,
  CONSTRAINT `maintenance_bills_ibfk_3` FOREIGN KEY (`generated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `maintenance_bills`
--

LOCK TABLES `maintenance_bills` WRITE;
/*!40000 ALTER TABLE `maintenance_bills` DISABLE KEYS */;
/*!40000 ALTER TABLE `maintenance_bills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `maintenance_heads`
--

DROP TABLE IF EXISTS `maintenance_heads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `maintenance_heads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `head_name` varchar(200) NOT NULL,
  `head_code` varchar(50) DEFAULT NULL,
  `charge_type` enum('fixed','area_based','usage_based','hybrid') DEFAULT 'fixed',
  `calculation_type` enum('per_flat','per_sqft','per_unit','percentage') DEFAULT 'per_flat',
  `default_amount` decimal(10,2) DEFAULT '0.00',
  `is_mandatory` tinyint(1) DEFAULT '1',
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  CONSTRAINT `maintenance_heads_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `maintenance_heads`
--

LOCK TABLES `maintenance_heads` WRITE;
/*!40000 ALTER TABLE `maintenance_heads` DISABLE KEYS */;
INSERT INTO `maintenance_heads` VALUES (1,1,'Maintenance Charges','MAINT','area_based','per_sqft',2.50,1,1,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(2,1,'Sinking Fund','SINK','fixed','per_flat',500.00,1,1,2,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(3,1,'Water Charges','WATER','fixed','per_flat',300.00,1,1,3,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(4,1,'Security Charges','SEC','fixed','per_flat',400.00,1,1,4,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(5,1,'Common Electricity','ELEC','fixed','per_flat',350.00,1,1,5,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(6,1,'Lift Maintenance','LIFT','fixed','per_flat',200.00,1,1,6,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(7,1,'Garden Maintenance','GARDEN','fixed','per_flat',100.00,0,1,7,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(8,1,'Festival Fund','FEST','fixed','per_flat',50.00,0,1,8,'2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `maintenance_heads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notices`
--

DROP TABLE IF EXISTS `notices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `notice_type` enum('general','emergency','maintenance','meeting','event') DEFAULT 'general',
  `priority` enum('normal','important','urgent') DEFAULT 'normal',
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `published_by` int DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `published_by` (`published_by`),
  KEY `idx_notices_society` (`society_id`),
  CONSTRAINT `notices_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notices_ibfk_2` FOREIGN KEY (`published_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notices`
--

LOCK TABLES `notices` WRITE;
/*!40000 ALTER TABLE `notices` DISABLE KEYS */;
INSERT INTO `notices` VALUES (1,1,'Monthly Maintenance Due','Dear Residents, This is a reminder that monthly maintenance dues for this month are due by 10th. Please pay at the earliest.','maintenance','normal',NULL,'published',NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27','2026-05-18 20:25:27'),(2,1,'Water Supply Schedule','Water supply will be available from 6 AM to 8 AM and 6 PM to 8 PM daily due to conservation efforts.','general','normal',NULL,'published',NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27','2026-05-18 20:25:27'),(3,1,'AGM Meeting Notice','The Annual General Meeting is scheduled for next Sunday at 10 AM in the Community Hall. All members are requested to attend.','meeting','important',NULL,'published',NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `notices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text,
  `notification_type` enum('email','sms','whatsapp','in_app') DEFAULT 'in_app',
  `reference_module` varchar(50) DEFAULT NULL,
  `reference_id` int DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `sent_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `idx_notifications_user` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `owner_vehicles`
--

DROP TABLE IF EXISTS `owner_vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `owner_vehicles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `owner_id` int NOT NULL,
  `vehicle_type` enum('car','bike','scooter','other') DEFAULT 'car',
  `vehicle_number` varchar(20) NOT NULL,
  `vehicle_model` varchar(100) DEFAULT NULL,
  `parking_slot_no` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `owner_vehicles_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `owner_vehicles`
--

LOCK TABLES `owner_vehicles` WRITE;
/*!40000 ALTER TABLE `owner_vehicles` DISABLE KEYS */;
/*!40000 ALTER TABLE `owner_vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `owners`
--

DROP TABLE IF EXISTS `owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `owners` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `flat_id` int DEFAULT NULL,
  `owner_name` varchar(200) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `aadhaar_no` varchar(20) DEFAULT NULL,
  `pan_no` varchar(20) DEFAULT NULL,
  `family_members` int DEFAULT '0',
  `emergency_contact` varchar(20) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `sale_date` date DEFAULT NULL,
  `is_current` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_owners_society` (`society_id`),
  KEY `idx_owners_flat` (`flat_id`),
  CONSTRAINT `owners_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `owners_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `owners`
--

LOCK TABLES `owners` WRITE;
/*!40000 ALTER TABLE `owners` DISABLE KEYS */;
INSERT INTO `owners` VALUES (1,1,1,'Rajesh Sharma','9876543211','rajesh@example.com',NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(2,1,2,'Priya Patel','9876543212','priya@example.com',NULL,NULL,3,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(3,1,3,'Amit Singh','9876543213','amit@example.com',NULL,NULL,2,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(4,1,4,'Sunita Gupta','9876543214','sunita@example.com',NULL,NULL,5,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(5,1,6,'Vikram Reddy','9876543216','vikram@example.com',NULL,NULL,3,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(6,1,7,'Anita Desai','9876543217','anita@example.com',NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(7,1,8,'Rahul Verma','9876543218','rahul@example.com',NULL,NULL,3,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(8,1,10,'Deepa Nair','9876543220','deepa@example.com',NULL,NULL,2,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(9,1,12,'Karan Mehta','9876543222','karan@example.com',NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,1,'2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `owners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parcels`
--

DROP TABLE IF EXISTS `parcels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parcels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `flat_id` int DEFAULT NULL,
  `courier_company` varchar(100) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `received_by` int DEFAULT NULL,
  `recipient_name` varchar(200) DEFAULT NULL,
  `status` enum('received','delivered','returned') DEFAULT 'received',
  `received_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `flat_id` (`flat_id`),
  KEY `received_by` (`received_by`),
  CONSTRAINT `parcels_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `parcels_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE SET NULL,
  CONSTRAINT `parcels_ibfk_3` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parcels`
--

LOCK TABLES `parcels` WRITE;
/*!40000 ALTER TABLE `parcels` DISABLE KEYS */;
/*!40000 ALTER TABLE `parcels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parking_slots`
--

DROP TABLE IF EXISTS `parking_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parking_slots` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `flat_id` int DEFAULT NULL,
  `slot_number` varchar(50) NOT NULL,
  `slot_type` enum('car','bike','visitor') DEFAULT 'car',
  `status` enum('available','allocated','reserved') DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `flat_id` (`flat_id`),
  CONSTRAINT `parking_slots_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `parking_slots_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parking_slots`
--

LOCK TABLES `parking_slots` WRITE;
/*!40000 ALTER TABLE `parking_slots` DISABLE KEYS */;
/*!40000 ALTER TABLE `parking_slots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payroll`
--

DROP TABLE IF EXISTS `payroll`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `staff_id` int NOT NULL,
  `salary_month` date NOT NULL,
  `basic_salary` decimal(10,2) DEFAULT '0.00',
  `allowances` decimal(10,2) DEFAULT '0.00',
  `deductions` decimal(10,2) DEFAULT '0.00',
  `net_salary` decimal(10,2) DEFAULT '0.00',
  `payment_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `staff_id` (`staff_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `payroll_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payroll_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payroll_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payroll`
--

LOCK TABLES `payroll` WRITE;
/*!40000 ALTER TABLE `payroll` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `receipts`
--

DROP TABLE IF EXISTS `receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `receipts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `bill_id` int DEFAULT NULL,
  `flat_id` int NOT NULL,
  `receipt_no` varchar(50) NOT NULL,
  `receipt_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','bank_transfer','cheque','upi','card','online') DEFAULT 'cash',
  `transaction_id` varchar(100) DEFAULT NULL,
  `bank_name` varchar(200) DEFAULT NULL,
  `cheque_no` varchar(50) DEFAULT NULL,
  `cheque_date` date DEFAULT NULL,
  `notes` text,
  `received_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `flat_id` (`flat_id`),
  KEY `received_by` (`received_by`),
  KEY `idx_receipts_society` (`society_id`),
  KEY `idx_receipts_bill` (`bill_id`),
  CONSTRAINT `receipts_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `receipts_ibfk_2` FOREIGN KEY (`bill_id`) REFERENCES `maintenance_bills` (`id`) ON DELETE SET NULL,
  CONSTRAINT `receipts_ibfk_3` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE,
  CONSTRAINT `receipts_ibfk_4` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts`
--

LOCK TABLES `receipts` WRITE;
/*!40000 ALTER TABLE `receipts` DISABLE KEYS */;
/*!40000 ALTER TABLE `receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  `role_slug` varchar(50) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`),
  UNIQUE KEY `role_slug` (`role_slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Super Admin','super_admin','Platform owner with full access','2026-05-18 20:25:19'),(2,'Chairman','chairman','Society committee chairman','2026-05-18 20:25:19'),(3,'Secretary','secretary','Society secretary','2026-05-18 20:25:19'),(4,'Treasurer','treasurer','Society treasurer','2026-05-18 20:25:19'),(5,'Flat Owner','flat_owner','Flat owner/resident','2026-05-18 20:25:19'),(6,'Tenant','tenant','Rental tenant','2026-05-18 20:25:19'),(7,'Security','security','Security staff','2026-05-18 20:25:19');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `societies`
--

DROP TABLE IF EXISTS `societies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `societies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_code` varchar(20) NOT NULL,
  `society_name` varchar(200) NOT NULL,
  `registration_no` varchar(100) DEFAULT NULL,
  `address` text,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_of_buildings` int DEFAULT '1',
  `total_flats` int DEFAULT '0',
  `bank_name` varchar(200) DEFAULT NULL,
  `bank_account` varchar(50) DEFAULT NULL,
  `bank_ifsc` varchar(20) DEFAULT NULL,
  `gst_no` varchar(50) DEFAULT NULL,
  `pan_no` varchar(20) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `billing_cycle` enum('monthly','quarterly','yearly') DEFAULT 'monthly',
  `currency` varchar(10) DEFAULT 'INR',
  `status` enum('active','inactive') DEFAULT 'active',
  `subscription_expiry` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `society_code` (`society_code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `societies`
--

LOCK TABLES `societies` WRITE;
/*!40000 ALTER TABLE `societies` DISABLE KEYS */;
INSERT INTO `societies` VALUES (1,'SOC001','Green Valley Apartments',NULL,'123, MG Road','Mumbai','Maharashtra','400001','9876543210','greenvalley@example.com',4,120,NULL,NULL,NULL,NULL,NULL,NULL,'monthly','INR','active',NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `societies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `staff_name` varchar(200) NOT NULL,
  `staff_type` enum('security','cleaning','electrician','plumber','gardener','admin','other') DEFAULT 'other',
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text,
  `aadhaar_no` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `basic_salary` decimal(10,2) DEFAULT '0.00',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff`
--

LOCK TABLES `staff` WRITE;
/*!40000 ALTER TABLE `staff` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_attendance`
--

DROP TABLE IF EXISTS `staff_attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff_attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `staff_id` int NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent','leave','half_day') DEFAULT 'present',
  `remarks` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `staff_id` (`staff_id`),
  CONSTRAINT `staff_attendance_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_attendance`
--

LOCK TABLES `staff_attendance` WRITE;
/*!40000 ALTER TABLE `staff_attendance` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff_attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tenant_family`
--

DROP TABLE IF EXISTS `tenant_family`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tenant_family` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tenant_id` int NOT NULL,
  `member_name` varchar(200) NOT NULL,
  `relation` varchar(50) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  CONSTRAINT `tenant_family_ibfk_1` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tenant_family`
--

LOCK TABLES `tenant_family` WRITE;
/*!40000 ALTER TABLE `tenant_family` DISABLE KEYS */;
/*!40000 ALTER TABLE `tenant_family` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tenants`
--

DROP TABLE IF EXISTS `tenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tenants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `flat_id` int NOT NULL,
  `owner_id` int DEFAULT NULL,
  `tenant_name` varchar(200) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `aadhaar_no` varchar(20) DEFAULT NULL,
  `family_members` int DEFAULT '0',
  `police_verification_status` enum('pending','verified','not_required') DEFAULT 'pending',
  `rental_start_date` date DEFAULT NULL,
  `rental_end_date` date DEFAULT NULL,
  `agreement_file` varchar(255) DEFAULT NULL,
  `monthly_rent` decimal(10,2) DEFAULT '0.00',
  `status` enum('pending','approved','rejected','active','inactive') DEFAULT 'pending',
  `approved_by` int DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `owner_id` (`owner_id`),
  KEY `approved_by` (`approved_by`),
  KEY `idx_tenants_society` (`society_id`),
  KEY `idx_tenants_flat` (`flat_id`),
  CONSTRAINT `tenants_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tenants_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tenants_ibfk_3` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tenants_ibfk_4` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tenants`
--

LOCK TABLES `tenants` WRITE;
/*!40000 ALTER TABLE `tenants` DISABLE KEYS */;
/*!40000 ALTER TABLE `tenants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_sessions`
--

DROP TABLE IF EXISTS `user_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_sessions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_sessions`
--

LOCK TABLES `user_sessions` WRITE;
/*!40000 ALTER TABLE `user_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int DEFAULT NULL,
  `role_id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `full_name` varchar(200) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `society_id` (`society_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `users_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,1,'super','$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m','admin@societyerp.com','9999999999','Super Admin',NULL,1,'2026-05-19 03:00:36','2026-05-18 20:25:27','2026-05-19 03:00:36'),(2,1,2,'chairman','$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m','chairman@example.com','9876543230','Mr. Chairman',NULL,1,NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(3,1,3,'secretary','$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m','secretary@example.com','9876543231','Mr. Secretary',NULL,1,NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(4,1,4,'treasurer','$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m','treasurer@example.com','9876543232','Mr. Treasurer',NULL,1,NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(5,1,5,'OWN1','$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m','rajesh@example.com','9876543211','Rajesh Sharma',NULL,1,NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27'),(6,1,5,'OWN2','$2y$10$lNAxHaS3sLIViSrxkIWDD.eIRoJHpval7BcZKeWApctcUkRI6.Y0m','priya@example.com','9876543212','Priya Patel',NULL,1,NULL,'2026-05-18 20:25:27','2026-05-18 20:25:27');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vendors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `vendor_name` varchar(200) NOT NULL,
  `contact_person` varchar(200) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gst_no` varchar(50) DEFAULT NULL,
  `address` text,
  `service_type` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  CONSTRAINT `vendors_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitors`
--

DROP TABLE IF EXISTS `visitors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visitors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `visitor_name` varchar(200) NOT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `flat_id` int DEFAULT NULL,
  `purpose` varchar(200) DEFAULT NULL,
  `vehicle_no` varchar(50) DEFAULT NULL,
  `person_to_meet` varchar(200) DEFAULT NULL,
  `entry_time` datetime NOT NULL,
  `exit_time` datetime DEFAULT NULL,
  `pass_no` varchar(50) DEFAULT NULL,
  `id_proof` varchar(255) DEFAULT NULL,
  `remarks` text,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  KEY `flat_id` (`flat_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `visitors_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `visitors_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE SET NULL,
  CONSTRAINT `visitors_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitors`
--

LOCK TABLES `visitors` WRITE;
/*!40000 ALTER TABLE `visitors` DISABLE KEYS */;
/*!40000 ALTER TABLE `visitors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `voucher_entries`
--

DROP TABLE IF EXISTS `voucher_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `voucher_entries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `voucher_id` int NOT NULL,
  `account_id` int DEFAULT NULL,
  `ledger_side` enum('dr','cr') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `narration` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `voucher_id` (`voucher_id`),
  KEY `account_id` (`account_id`),
  CONSTRAINT `voucher_entries_ibfk_1` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `voucher_entries_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `voucher_entries`
--

LOCK TABLES `voucher_entries` WRITE;
/*!40000 ALTER TABLE `voucher_entries` DISABLE KEYS */;
/*!40000 ALTER TABLE `voucher_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vouchers`
--

DROP TABLE IF EXISTS `vouchers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vouchers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `voucher_no` varchar(50) NOT NULL,
  `voucher_date` date NOT NULL,
  `voucher_type` enum('receipt','payment','journal','contra') NOT NULL,
  `narration` text,
  `total_amount` decimal(10,2) DEFAULT '0.00',
  `status` enum('draft','posted','cancelled') DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `approved_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `approved_by` (`approved_by`),
  KEY `idx_vouchers_society` (`society_id`),
  CONSTRAINT `vouchers_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vouchers_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vouchers_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vouchers`
--

LOCK TABLES `vouchers` WRITE;
/*!40000 ALTER TABLE `vouchers` DISABLE KEYS */;
/*!40000 ALTER TABLE `vouchers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wings`
--

DROP TABLE IF EXISTS `wings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `society_id` int NOT NULL,
  `wing_name` varchar(50) NOT NULL,
  `total_floors` int DEFAULT '0',
  `flats_per_floor` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `society_id` (`society_id`),
  CONSTRAINT `wings_ibfk_1` FOREIGN KEY (`society_id`) REFERENCES `societies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wings`
--

LOCK TABLES `wings` WRITE;
/*!40000 ALTER TABLE `wings` DISABLE KEYS */;
INSERT INTO `wings` VALUES (1,1,'A',10,3,'2026-05-18 20:25:27'),(2,1,'B',10,3,'2026-05-18 20:25:27'),(3,1,'C',10,3,'2026-05-18 20:25:27'),(4,1,'D',10,3,'2026-05-18 20:25:27');
/*!40000 ALTER TABLE `wings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'society_erp'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-19  4:24:58
