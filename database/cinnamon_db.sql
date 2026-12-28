-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: bravex_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Current Database: `bravex_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `bravex_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `bravex_db`;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','finance_admin','supplier_admin','product_admin','order_admin','support_admin','marketing_admin') NOT NULL DEFAULT 'super_admin',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'BRAVEX INNOVATIONS Admin','bravexinnovations@gmail.com','$2y$10$aUO5yA8qs2Kxc46vLoXnLu0tdlFEg89GydWBVQEin4pZrcLUohveO','super_admin','2026-11-24 11:00:29','2026-11-24 11:04:00');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'100% Pure Ceylon Cinnamon - Handcrafted in Batapola','assets/images/logo.png','shop.php',1,'active','2026-11-24 11:00:29');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variation_id` int(11) NOT NULL DEFAULT 0,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`,`variation_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart`
--

LOCK TABLES `cart` WRITE;
/*!40000 ALTER TABLE `cart` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Ceylon Cinnamon','ceylon-cinnamon',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(2,'Ceylon Tea','ceylon-tea',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(3,'Ceylon Spices','ceylon-spices',NULL,NULL,3,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(4,'Dehydrated Food','dehydrated-food',NULL,NULL,4,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(5,'Herbal Care','herbal-care',NULL,NULL,5,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(6,'Gift Packs & Hampers','gift-packs-hampers',NULL,NULL,6,'active','2026-11-24 11:00:29','2026-11-24 11:00:29');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_conversations`
--

DROP TABLE IF EXISTS `chat_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat_conversations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `guest_name` varchar(100) DEFAULT NULL,
  `guest_email` varchar(150) DEFAULT NULL,
  `status` enum('bot','awaiting_email','human_requested','human_active','closed') DEFAULT 'bot',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_conversations`
--

LOCK TABLES `chat_conversations` WRITE;
/*!40000 ALTER TABLE `chat_conversations` DISABLE KEYS */;
INSERT INTO `chat_conversations` VALUES (1,NULL,NULL,NULL,'bot','2026-11-24 10:56:25','2026-11-24 10:56:25'),(2,NULL,NULL,NULL,'bot','2026-11-24 11:15:08','2026-11-24 11:15:08');
/*!40000 ALTER TABLE `chat_conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `conversation_id` int(11) NOT NULL,
  `sender` enum('user','bot','admin') DEFAULT 'user',
  `message` text NOT NULL,
  `message_type` enum('text','products','quick_replies','categories') DEFAULT 'text',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_conversation` (`conversation_id`),
  KEY `idx_sender` (`sender`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_messages`
--

LOCK TABLES `chat_messages` WRITE;
/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` VALUES (1,1,'bot','Hi! I\'m your BRAVEX INNOVATIONS assistant. I can help you find quality products, check orders, or answer questions. How can I help you today?','text',NULL,0,'2026-11-24 10:56:25'),(2,2,'bot','Hi! I\'m your BRAVEX INNOVATIONS assistant. I can help you find quality products, check orders, or answer questions. How can I help you today?','text',NULL,0,'2026-11-24 11:15:08');
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaints` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `complaint_id` varchar(50) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `category` enum('product_not_received','damaged_product','wrong_product','quality_issue','delivery_delay','supplier_unresponsive','refund_request','other') NOT NULL DEFAULT 'other',
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `proof_image_1` varchar(255) DEFAULT NULL,
  `proof_image_2` varchar(255) DEFAULT NULL,
  `status` enum('new','under_review','waiting_supplier','waiting_customer','investigation','refund_processing','resolved','rejected','closed') NOT NULL DEFAULT 'new',
  `admin_notes` text DEFAULT NULL,
  `supplier_response` text DEFAULT NULL,
  `assigned_to_admin_id` int(11) DEFAULT NULL,
  `hold_supplier_payout` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `complaint_id` (`complaint_id`),
  KEY `user_id` (`user_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `idx_complaint_status` (`status`),
  KEY `idx_complaint_order` (`order_id`),
  CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaints_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(24) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `topic` varchar(80) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference_no` (`reference_no`),
  KEY `idx_contact_ref` (`reference_no`),
  KEY `idx_contact_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_order` decimal(10,2) DEFAULT 0.00,
  `max_uses` int(11) DEFAULT 0,
  `used_count` int(11) DEFAULT 0,
  `expires_at` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_otps`
--

DROP TABLE IF EXISTS `login_otps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_otps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `phone` varchar(20) NOT NULL,
  `otp_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_otp_phone` (`phone`),
  KEY `idx_login_otp_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_otps`
--

LOCK TABLES `login_otps` WRITE;
/*!40000 ALTER TABLE `login_otps` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_otps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mega_deals`
--

DROP TABLE IF EXISTS `mega_deals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mega_deals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `deal_price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id` (`product_id`),
  CONSTRAINT `mega_deals_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mega_deals`
--

LOCK TABLES `mega_deals` WRITE;
/*!40000 ALTER TABLE `mega_deals` DISABLE KEYS */;
/*!40000 ALTER TABLE `mega_deals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `variation_id` int(11) DEFAULT NULL,
  `variation_label` varchar(255) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 1.00,
  `commission_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_fee_rate` decimal(5,2) NOT NULL DEFAULT 2.50,
  `payment_fee_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `supplier_net_payable` decimal(10,2) NOT NULL DEFAULT 0.00,
  `settlement_status` enum('pending','on_hold','eligible','processing','paid','disputed') NOT NULL DEFAULT 'pending',
  `settlement_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `changed_by_type` enum('customer','supplier','admin','system') NOT NULL,
  `changed_by_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_history_order` (`order_id`),
  CONSTRAINT `order_status_history_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `shipping_country` varchar(5) DEFAULT 'LK',
  `district` varchar(50) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `address_1` varchar(255) NOT NULL,
  `address_2` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `delivery_fee` decimal(10,2) DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `delivery_method` varchar(20) DEFAULT 'standard',
  `payment_method` varchar(30) DEFAULT 'cod',
  `payment_gateway` varchar(30) DEFAULT NULL,
  `payment_surcharge` decimal(10,2) DEFAULT 0.00,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `order_status` enum('pending','receipt_uploaded','awaiting_admin_verification','processing','shipped','in_transit','delivered','completed','cancelled','refund_requested','refunded','disputed') NOT NULL DEFAULT 'pending',
  `tracking_id` varchar(120) DEFAULT NULL,
  `courier_company` varchar(120) DEFAULT NULL,
  `points_earned` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `courier_receipt_path` varchar(255) DEFAULT NULL,
  `courier_shipment_date` date DEFAULT NULL,
  `courier_package_weight` decimal(8,3) DEFAULT NULL,
  `courier_notes` text DEFAULT NULL,
  `courier_uploaded_at` datetime DEFAULT NULL,
  `courier_uploaded_by_supplier_id` int(11) DEFAULT NULL,
  `admin_verified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `points_history`
--

DROP TABLE IF EXISTS `points_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `points_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `points` int(11) NOT NULL,
  `type` enum('earned','redeemed') DEFAULT 'earned',
  `description` varchar(255) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `points_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `points_history`
--

LOCK TABLES `points_history` WRITE;
/*!40000 ALTER TABLE `points_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `points_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variation_options`
--

DROP TABLE IF EXISTS `product_variation_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variation_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `option_name` varchar(100) NOT NULL,
  `option_values` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_product_variation_options_product` (`product_id`),
  CONSTRAINT `product_variation_options_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variation_options`
--

LOCK TABLES `product_variation_options` WRITE;
/*!40000 ALTER TABLE `product_variation_options` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_variation_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variations`
--

DROP TABLE IF EXISTS `product_variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `options_json` text NOT NULL,
  `options_label` varchar(255) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_product_variations_product` (`product_id`),
  CONSTRAINT `product_variations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variations`
--

LOCK TABLES `product_variations` WRITE;
/*!40000 ALTER TABLE `product_variations` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_variations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `details` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `images` text DEFAULT NULL,
  `author` varchar(100) DEFAULT 'BRAVEX INNOVATIONS',
  `status` enum('active','inactive') DEFAULT 'active',
  `approval_status` enum('pending_approval','approved','rejected') NOT NULL DEFAULT 'approved',
  `approval_notes` text DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0,
  `has_variations` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `made_in_sri_lanka` tinyint(1) NOT NULL DEFAULT 1,
  `verified_supplier_badge` tinyint(1) NOT NULL DEFAULT 0,
  `export_ready` tinyint(1) NOT NULL DEFAULT 1,
  `quality_verified` tinyint(1) NOT NULL DEFAULT 1,
  `hs_code` varchar(30) DEFAULT NULL,
  `weight_kg` decimal(8,3) DEFAULT 0.250,
  `package_dimensions` varchar(100) DEFAULT NULL,
  `origin_district` varchar(100) DEFAULT 'Galle',
  `ingredients` text DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `min_order_qty` int(11) NOT NULL DEFAULT 1,
  `wholesale_price` decimal(10,2) DEFAULT NULL,
  `wholesale_moq` int(11) DEFAULT 50,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `fk_products_supplier` (`supplier_id`),
  CONSTRAINT `fk_products_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,1,1,'Alba Grade Pure Ceylon Cinnamon Quills (100g)','alba-grade-ceylon-cinnamon-quills-100g','The highest prize grade of Ceylon Cinnamon. Slender pencil-thin quills with smooth golden-brown layers, delicate sweet taste, and exceptionally low coumarin levels.',NULL,1850.00,2200.00,NULL,60,'assets/uploads/products/sample_cinnamon_quills.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,1,0,'2026-11-24 11:00:29','2026-11-24 11:23:20',1,1,1,1,'0906.11.00',0.120,NULL,'Galle',NULL,'Ceylon Cinnamon GI, ISO 22000, GMP',1,1450.00,50),(2,1,1,2,'Pure Organic Ceylon Cinnamon Powder (200g)','pure-organic-ceylon-cinnamon-powder-200g','100% pure authentic Ceylon cinnamon finely ground from freshly harvested bark. Free from cassia, artificial colors, and chemical additives.',NULL,1250.00,1500.00,NULL,120,'assets/uploads/products/sample_cinnamon_powder.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,2,0,'2026-11-24 11:00:29','2026-11-24 11:23:20',1,1,1,1,'0906.20.00',0.220,NULL,'Galle',NULL,'USDA Organic, EU Organic, ISO 22000',1,920.00,50),(3,1,1,3,'Ceylon Cinnamon Wellness Herbal Tea (25 Bags)','ceylon-cinnamon-wellness-herbal-tea-25-bags','Naturally soothing herbal cinnamon infusion crafted from sweet Batapola Ceylon cinnamon bark. Ideal for daily warmth and metabolism support.',NULL,950.00,1150.00,NULL,85,'assets/uploads/products/sample_cinnamon_tea.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,3,0,'2026-11-24 11:00:29','2026-11-24 11:23:20',1,1,1,1,'0902.30.00',0.150,NULL,'Matara',NULL,'Ceylon Cinnamon GI, HACCP',1,720.00,50),(4,1,1,4,'Pure Ceylon Cinnamon Bark Essential Oil (15ml)','pure-ceylon-cinnamon-bark-essential-oil-15ml','Concentrated steam-distilled essential oil from true Ceylon cinnamon bark. Warm spicy notes and therapeutic-grade purity.',NULL,3500.00,4000.00,NULL,35,'assets/uploads/products/sample_cinnamon_oil.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,4,0,'2026-11-24 11:00:29','2026-11-24 11:23:20',1,1,1,1,'3301.29.10',0.080,NULL,'Galle',NULL,'ISO 22000, Pure Essential Oil',1,2750.00,30),(5,2,1,5,'Pure Ceylon Orange Pekoe Black Tea (200g)','pure-ceylon-orange-pekoe-black-tea-200g','Single-origin whole-leaf Ceylon Orange Pekoe black tea hand-plucked from misty highland estates. Crisp bright liquor with brisk floral aroma.',NULL,1650.00,1950.00,NULL,75,'assets/uploads/products/sample_black_tea.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,5,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0902.30.00',0.250,NULL,'Nuwara Eliya',NULL,'Lion Logo Ceylon Tea, ISO 22000',1,1280.00,50),(6,2,1,6,'Uva Highlands Pure Ceylon Green Tea (100g)','uva-highlands-pure-ceylon-green-tea-100g','Gently steamed antioxidant-rich whole leaf green tea grown in the scenic Uva hills. Smooth refreshing taste with delicate herbaceous sweetness.',NULL,1450.00,1700.00,NULL,65,'assets/uploads/products/sample_green_tea.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,6,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0902.10.00',0.140,NULL,'Badulla',NULL,'Ceylon Tea Certified, Organic',1,1120.00,50),(7,2,1,7,'Ceylon Cinnamon & Vanilla Flavored Tea (100g)','ceylon-cinnamon-vanilla-flavored-tea-100g','Artisanal loose-leaf Ceylon black tea blended with genuine Ceylon cinnamon bark chips and aromatic vanilla notes.',NULL,1550.00,1850.00,NULL,55,'assets/uploads/products/sample_flavored_tea.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,7,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0902.30.00',0.150,NULL,'Kandy',NULL,'Ceylon Tea Certified, HACCP',1,1190.00,50),(8,2,1,8,'Ceylon Lemongrass & Ginger Herbal Tea (20 Bags)','ceylon-lemongrass-ginger-herbal-tea-20-bags','Caffeine-free botanical infusion combining sun-dried Sri Lankan lemongrass and spicy heirloom ginger for immunity and relaxation.',NULL,1100.00,1350.00,NULL,90,'assets/uploads/products/sample_herbal_tea.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,8,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'2106.90.90',0.120,NULL,'Kurunegala',NULL,'100% Natural, Caffeine Free',1,850.00,50),(9,3,1,9,'Kandy Whole Organic Ceylon Black Peppercorns (150g)','kandy-whole-organic-ceylon-black-peppercorns-150g','High-piperine Sri Lankan whole black peppercorns harvested in Kandy and Matale spice gardens. Bold pungency and rich essential oil content.',NULL,1380.00,1650.00,NULL,95,'assets/uploads/products/sample_black_pepper.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,9,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0904.11.00',0.180,NULL,'Kandy',NULL,'Export Grade 1, Organic',1,1050.00,50),(10,3,1,10,'Matale Hand-Picked Whole Ceylon Cloves (100g)','matale-hand-picked-whole-ceylon-cloves-100g','Sun-cured intact Ceylon clove buds rich in natural eugenol oil. Deep warm aroma perfect for curries, mulled beverages, and spice blends.',NULL,1490.00,1750.00,NULL,70,'assets/uploads/products/sample_cloves.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,10,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0907.10.00',0.130,NULL,'Matale',NULL,'Pure Ceylon Spice, ISO 22000',1,1150.00,50),(11,3,1,11,'Knuckles Mountain Green Ceylon Cardamom Pods (50g)','knuckles-mountain-green-ceylon-cardamom-pods-50g','Shade-grown whole green cardamom pods from the Knuckles forest reserve. Intensely fragrant seeds prized in gourmet tea and baking.',NULL,1950.00,2300.00,NULL,45,'assets/uploads/products/sample_cardamom.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,11,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0908.31.00',0.080,NULL,'Matale',NULL,'Hand-Selected Bold Grade',1,1550.00,40),(12,3,1,12,'Ceylon Sun-Dried Whole Nutmeg & Mace (100g)','ceylon-sun-dried-whole-nutmeg-mace-100g','Naturally sun-dried Ceylon whole nutmeg kernels paired with vibrant crimson mace blades for warming sweet and savory recipes.',NULL,1290.00,1550.00,NULL,60,'assets/uploads/products/sample_nutmeg.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,12,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0908.11.00',0.130,NULL,'Kandy',NULL,'100% Pure, Chemical Free',1,980.00,50),(13,4,1,13,'Dehydrated Ceylon Pineapple & Mango Slices (150g)','dehydrated-ceylon-pineapple-mango-slices-150g','Slowly solar-dehydrated sweet Sri Lankan pineapple rings and mango strips with zero added sugar or preservatives.',NULL,1350.00,1600.00,NULL,80,'assets/uploads/products/sample_dehydrated_fruit.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,13,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0804.50.00',0.180,NULL,'Gampaha',NULL,'No Added Sugar, GMP',1,1020.00,50),(14,4,1,14,'Crispy Organic Toasted Coconut Chips (200g)','crispy-organic-toasted-coconut-chips-200g','Lightly toasted fresh Ceylon coconut kernel flakes from Sri Lanka Coconut Triangle. Crunchy, wholesome snacking.',NULL,1150.00,1400.00,NULL,95,'assets/uploads/products/sample_dehydrated_coconut.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,14,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0801.11.00',0.230,NULL,'Kurunegala',NULL,'Organic Coconut, Vegan',1,860.00,50),(15,4,1,15,'Sun-Dried Ceylon Jackfruit & Vegetable Crisps (150g)','sun-dried-ceylon-jackfruit-vegetable-crisps-150g','Crunchy dehydrated young jackfruit, carrot, and farm vegetable medallions prepared in low-temperature air dryers.',NULL,1280.00,1500.00,NULL,55,'assets/uploads/products/sample_dehydrated_vegetables.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,15,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'0712.90.00',0.180,NULL,'Ratnapura',NULL,'HACCP, 100% Natural',1,960.00,50),(16,4,1,16,'Dehydrated Organic Curry Leaves & Moringa (75g)','dehydrated-organic-curry-leaves-moringa-75g','Vibrant gently dried organic Ceylon curry leaves and moringa flakes preserving essential aroma, chlorophyll, and kitchen convenience.',NULL,890.00,1050.00,NULL,110,'assets/uploads/products/sample_dehydrated_herbs.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,16,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'1211.90.90',0.110,NULL,'Matale',NULL,'Organic Grown, GMP',1,680.00,50),(17,5,1,17,'Handcrafted Ceylon Cinnamon & Coconut Herbal Soap (100g)','handcrafted-ceylon-cinnamon-coconut-herbal-soap-100g','Cold-process artisan herbal soap crafted with virgin Ceylon coconut oil, cinnamon leaf extract, and natural botanical clay.',NULL,780.00,950.00,NULL,140,'assets/uploads/products/sample_herbal_soaps.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,17,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'3401.11.00',0.120,NULL,'Galle',NULL,'Ayurvedic Herbal, Paraben Free',1,560.00,60),(18,5,1,18,'Cold-Pressed King Coconut & Cinnamon Body Oil (100ml)','cold-pressed-king-coconut-cinnamon-body-oil-100ml','Traditional Sri Lankan Ayurvedic nourishing body oil infused with golden king coconut oil, true cinnamon bark warmth, and vetiver roots.',NULL,2450.00,2900.00,NULL,50,'assets/uploads/products/sample_herbal_oils.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,18,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'3304.99.00',0.200,NULL,'Colombo',NULL,'Ayurveda Registered, Vegan',1,1850.00,40),(19,5,1,19,'Ayurvedic Ceylon Sandalwood & Cinnamon Face Scrub (120g)','ayurvedic-ceylon-sandalwood-cinnamon-face-scrub-120g','Creamy exfoliating botanical scrub combining pure sandalwood powder, gentle Ceylon cinnamon essence, and wild honey moisture.',NULL,2150.00,2550.00,NULL,45,'assets/uploads/products/sample_skin_care.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,0,19,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'3304.99.00',0.180,NULL,'Colombo',NULL,'Cruelty Free, Herbal Formula',1,1650.00,40),(20,6,1,20,'Ceylon Cinnamon Connoisseur Gift Hamper','ceylon-cinnamon-connoisseur-gift-hamper','A luxury handcrafted Sri Lankan gift box featuring Alba cinnamon quills, pure ground cinnamon, cinnamon leaf oil, and spiced wellness tea.',NULL,5800.00,6500.00,NULL,30,'assets/uploads/products/sample_cinnamon_gift_pack.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,20,0,'2026-11-24 11:00:29','2026-11-24 11:23:20',1,1,1,1,'0906.11.00',0.850,NULL,'Galle',NULL,'Ceylon Cinnamon GI, Export Gift Box',1,4500.00,20),(21,6,1,21,'Sri Lankan Ayurvedic Herbal Care Gift Pack','sri-lankan-ayurvedic-herbal-care-gift-pack','Signature wellness gift hamper curated with handcrafted cinnamon coconut soap, cold-pressed herbal body oil, and sandalwood facial scrub.',NULL,4950.00,5600.00,NULL,25,'assets/uploads/products/sample_herbal_gift_pack.png',NULL,'BRAVEX INNOVATIONS','active','approved',NULL,1,21,0,'2026-12-03 21:00:00','2026-12-03 21:00:00',1,1,1,1,'3304.99.00',0.750,NULL,'Colombo',NULL,'Ayurveda Certified, Eco Gift Box',1,3850.00,20);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `restock_notifications`
--

DROP TABLE IF EXISTS `restock_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `restock_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `variation_key` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `notified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_restock_notify` (`product_id`,`variation_key`,`email`),
  KEY `idx_product_pending` (`product_id`,`notified_at`),
  CONSTRAINT `restock_notifications_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `restock_notifications`
--

LOCK TABLES `restock_notifications` WRITE;
/*!40000 ALTER TABLE `restock_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `restock_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `comment` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rfq_requests`
--

DROP TABLE IF EXISTS `rfq_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rfq_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfq_number` varchar(50) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `buyer_name` varchar(150) NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `country` varchar(100) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `target_quantity` varchar(100) NOT NULL,
  `required_delivery_date` date DEFAULT NULL,
  `specifications` text NOT NULL,
  `quoted_price` decimal(10,2) DEFAULT NULL,
  `quoted_notes` text DEFAULT NULL,
  `status` enum('submitted','under_review','quoted','accepted','rejected','ordered') NOT NULL DEFAULT 'submitted',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rfq_number` (`rfq_number`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `idx_rfq_status` (`status`),
  CONSTRAINT `rfq_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rfq_requests_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rfq_requests_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rfq_requests`
--

LOCK TABLES `rfq_requests` WRITE;
/*!40000 ALTER TABLE `rfq_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `rfq_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,'store_name','BRAVEX INNOVATIONS','2026-11-24 11:00:29'),(2,'store_tagline','Premium Ceylon Cinnamon','2026-11-24 11:00:29'),(3,'store_email','bravexinnovations@gmail.com','2026-11-24 11:00:29'),(4,'public_site_url','https://bravexinnovations.com','2026-11-24 11:00:29'),(5,'store_phone','077-2221828','2026-11-24 11:00:29'),(6,'whatsapp_number','077-2221828','2026-11-24 11:00:29'),(7,'store_address','41/1 Sir Richard Aluwihare, Aluwihare, Matale','2026-11-24 11:00:29'),(8,'owner_name','Sitrampalam Sanjay, Mudheesh Rav','2026-11-24 11:00:29'),(9,'owner_company','BRAVEX INNOVATIONS (Pvt) Ltd','2026-11-24 11:00:29'),(10,'owner_title','Owner','2026-11-24 11:00:29'),(11,'low_stock_threshold','5','2026-11-24 11:00:29'),(12,'delivery_fee','350','2026-11-24 11:00:29'),(13,'free_delivery_min','2500','2026-11-24 11:00:29'),(14,'mega_deals_enabled','1','2026-11-24 11:00:29'),(15,'checkout_place_order_enabled','1','2026-11-24 11:00:29'),(16,'checkout_whatsapp_order_enabled','1','2026-11-24 11:00:29'),(17,'sms_enabled','0','2026-11-24 11:00:29'),(18,'sms_api_provider','notify_lk','2026-11-24 11:00:29'),(19,'sms_order_placed_enabled','1','2026-11-24 11:00:29'),(20,'sms_order_status_enabled','1','2026-11-24 11:00:29'),(21,'sms_admin_new_order_enabled','1','2026-11-24 11:00:29'),(22,'sms_admin_low_stock_enabled','1','2026-11-24 11:00:29'),(23,'google_analytics_enabled','0','2026-11-24 11:00:29'),(24,'google_analytics_id','','2026-11-24 11:00:29'),(25,'marketplace_commission_percent','1.00','2026-11-24 11:23:20'),(26,'payment_processing_fee_percent','2.50','2026-11-24 11:23:20'),(27,'payment_processing_fee_fixed','0.00','2026-11-24 11:23:20'),(28,'settlement_period_days','7','2026-11-24 11:23:20'),(29,'buyer_protection_days','7','2026-11-24 11:23:20'),(30,'supplier_registration_enabled','1','2026-11-24 11:23:20'),(31,'rfq_enabled','1','2026-11-24 11:23:20');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sms_logs`
--

DROP TABLE IF EXISTS `sms_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sms_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `campaign_name` varchar(150) DEFAULT NULL,
  `recipient` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `status` enum('sent','failed') NOT NULL DEFAULT 'sent',
  `error_message` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_campaign` (`campaign_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sms_logs`
--

LOCK TABLES `sms_logs` WRITE;
/*!40000 ALTER TABLE `sms_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `sms_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subcategories`
--

DROP TABLE IF EXISTS `subcategories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subcategories`
--

LOCK TABLES `subcategories` WRITE;
/*!40000 ALTER TABLE `subcategories` DISABLE KEYS */;
INSERT INTO `subcategories` VALUES (1,1,'Cinnamon Quills','cinnamon-quills',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(2,1,'Cinnamon Powder','cinnamon-powder',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(3,1,'Cinnamon Tea','cinnamon-tea',NULL,NULL,3,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(4,1,'Cinnamon Oil','cinnamon-oil',NULL,NULL,4,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(5,2,'Black Tea','black-tea',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(6,2,'Green Tea','green-tea',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(7,2,'Flavored Tea','flavored-tea',NULL,NULL,3,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(8,2,'Herbal Tea','herbal-tea',NULL,NULL,4,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(9,3,'Pepper','pepper',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(10,3,'Cloves','cloves',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(11,3,'Cardamom','cardamom',NULL,NULL,3,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(12,3,'Nutmeg','nutmeg',NULL,NULL,4,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(13,4,'Fruit','dehydrated-fruit',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(14,4,'Coconut','dehydrated-coconut',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(15,4,'Vegetables','dehydrated-vegetables',NULL,NULL,3,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(16,4,'Herbs','dehydrated-herbs',NULL,NULL,4,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(17,5,'Soaps','herbal-soaps',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(18,5,'Oils','herbal-oils',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(19,5,'Skin Care','skin-care',NULL,NULL,3,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(20,6,'Cinnamon Gift Pack','cinnamon-gift-pack',NULL,NULL,1,'active','2026-11-24 11:00:29','2026-11-24 11:00:29'),(21,6,'Herbal Care Gift Pack','herbal-care-gift-pack',NULL,NULL,2,'active','2026-11-24 11:00:29','2026-11-24 11:00:29');
/*!40000 ALTER TABLE `subcategories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `status` enum('active','unsubscribed') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier_adjustments`
--

DROP TABLE IF EXISTS `supplier_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `supplier_adjustments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` enum('refund_deduction','chargeback','fee_reversal','custom_adjustment','penalty') NOT NULL,
  `reason` text NOT NULL,
  `authorized_by_admin_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `supplier_adjustments_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `supplier_adjustments_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_adjustments`
--

LOCK TABLES `supplier_adjustments` WRITE;
/*!40000 ALTER TABLE `supplier_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `supplier_adjustments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier_settlements`
--

DROP TABLE IF EXISTS `supplier_settlements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `supplier_settlements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `settlement_number` varchar(50) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `gross_sales_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `marketplace_commission_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_processing_fee_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `authorized_adjustments` decimal(10,2) NOT NULL DEFAULT 0.00,
  `net_payable_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('pending','eligible','processing','paid','on_hold','disputed') NOT NULL DEFAULT 'pending',
  `payment_reference` varchar(100) DEFAULT NULL,
  `payment_receipt_path` varchar(255) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `settlement_number` (`settlement_number`),
  KEY `idx_settlement_supplier` (`supplier_id`),
  KEY `idx_settlement_status` (`payment_status`),
  CONSTRAINT `supplier_settlements_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_settlements`
--

LOCK TABLES `supplier_settlements` WRITE;
/*!40000 ALTER TABLE `supplier_settlements` DISABLE KEYS */;
/*!40000 ALTER TABLE `supplier_settlements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `supplier_code` varchar(30) NOT NULL,
  `type` enum('individual','business') NOT NULL DEFAULT 'business',
  `full_name` varchar(150) NOT NULL,
  `business_name` varchar(200) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `email_verified_at` datetime DEFAULT NULL,
  `phone` varchar(30) NOT NULL,
  `whatsapp_number` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nic_passport` varchar(50) DEFAULT NULL,
  `business_reg_no` varchar(100) DEFAULT NULL,
  `tin_no` varchar(100) DEFAULT NULL,
  `address` text NOT NULL,
  `district` varchar(100) NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `business_description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `bank_name` varchar(100) NOT NULL,
  `bank_branch` varchar(100) NOT NULL,
  `bank_account_holder` varchar(150) NOT NULL,
  `bank_account_number` varchar(50) NOT NULL,
  `bank_document_path` varchar(255) DEFAULT NULL,
  `nic_doc_front` varchar(255) DEFAULT NULL,
  `nic_doc_back` varchar(255) DEFAULT NULL,
  `br_certificate_path` varchar(255) DEFAULT NULL,
  `export_license_path` varchar(255) DEFAULT NULL,
  `custom_commission_rate` decimal(5,2) DEFAULT NULL,
  `status` enum('pending_review','under_review','verified','suspended','rejected') NOT NULL DEFAULT 'pending_review',
  `admin_notes` text DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `supplier_code` (`supplier_code`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_supplier_status` (`status`),
  KEY `idx_supplier_code` (`supplier_code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'SL-SUP-1001','business','Sitrampalam Sanjay, Mudheesh Rav','BRAVEX INNOVATIONS Estate','supplier@bravexinnovations.com','077-2221828','$2y$10$8WxYfKzR1t5J5rQXtHkVxOZ1xGfF5HXJN0q5v5PJZV9b0kFz5XQWK','198512345678','PV-2026-001',NULL,'41/1 Sir Richard Aluwihare, Aluwihare, Matale','Galle',NULL,'Bank of Ceylon','Batapola','BRAVEX INNOVATIONS (Pvt) Ltd','8849201948',NULL,NULL,NULL,NULL,NULL,NULL,'verified',NULL,'2026-11-24 11:23:20','2026-11-24 11:23:20','2026-11-24 11:23:20');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `message` text NOT NULL,
  `order_number` varchar(50) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_saved_addresses`
--

DROP TABLE IF EXISTS `user_saved_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_saved_addresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `label` varchar(50) DEFAULT 'Home',
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_saved_addresses`
--

LOCK TABLES `user_saved_addresses` WRITE;
/*!40000 ALTER TABLE `user_saved_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_saved_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(64) DEFAULT NULL,
  `points` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist_item` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-24 11:24:11
