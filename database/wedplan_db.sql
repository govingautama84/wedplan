-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: wedplan_db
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
-- Current Database: `wedplan_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `wedplan_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `wedplan_db`;

--
-- Table structure for table `acara`
--

DROP TABLE IF EXISTS `acara`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `acara` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `pemesanan_id` bigint(20) unsigned NOT NULL,
  `nama_acara` varchar(180) NOT NULL,
  `tanggal_acara` date NOT NULL,
  `waktu_mulai` time DEFAULT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `lokasi` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `status_acara` enum('direncanakan','berlangsung','selesai','dibatalkan') NOT NULL DEFAULT 'direncanakan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acara_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `acara_tenant_pemesanan_unique` (`tenant_id`,`pemesanan_id`),
  KEY `acara_tanggal_acara_index` (`tanggal_acara`),
  KEY `acara_status_acara_index` (`status_acara`),
  CONSTRAINT `acara_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_acara_pemesanan_tenant` FOREIGN KEY (`tenant_id`, `pemesanan_id`) REFERENCES `pemesanan` (`tenant_id`, `id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `acara`
--

LOCK TABLES `acara` WRITE;
/*!40000 ALTER TABLE `acara` DISABLE KEYS */;
INSERT INTO `acara` VALUES (1,1,1,'The Wedding of Aldi & Citra','2027-01-12','07:00:00','15:00:00','Ballroom Hotel Novotel Lampung','Koordinasi loading dekorasi H-1 pukul 22.00 WIB.','direncanakan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,3,'Intimate Wedding Reza & Nabila','2026-11-30','09:00:00','14:00:00','Mahan Agung Convention Hall',NULL,'selesai','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,2,4,'The Wedding of Hendra & Tania','2027-01-12','07:00:00','15:00:00','Graha Wangsa Bandar Lampung','Koordinasi loading dekorasi H-1 pukul 22.00 WIB.','direncanakan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,6,'Intimate Wedding Yoga & Sinta','2026-11-30','09:00:00','14:00:00','Emersia Hotel & Resort Lampung',NULL,'selesai','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `acara` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anggaran`
--

DROP TABLE IF EXISTS `anggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `anggaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `acara_id` bigint(20) unsigned NOT NULL,
  `total_anggaran` decimal(15,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anggaran_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `anggaran_tenant_acara_unique` (`tenant_id`,`acara_id`),
  CONSTRAINT `anggaran_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_anggaran_acara_tenant` FOREIGN KEY (`tenant_id`, `acara_id`) REFERENCES `acara` (`tenant_id`, `id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggaran`
--

LOCK TABLES `anggaran` WRITE;
/*!40000 ALTER TABLE `anggaran` DISABLE KEYS */;
INSERT INTO `anggaran` VALUES (1,1,1,42000000.00,'Pagu biaya vendor & operasional acara Aldi & Citra','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,2,18000000.00,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,2,3,42000000.00,'Pagu biaya vendor & operasional acara Hendra & Tania','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,4,18000000.00,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `anggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_log`
--

DROP TABLE IF EXISTS `audit_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `audit_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `tabel_terkait` varchar(100) NOT NULL,
  `record_id` bigint(20) unsigned DEFAULT NULL,
  `data_lama` longtext DEFAULT NULL,
  `data_baru` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_log_user_id_foreign` (`user_id`),
  KEY `audit_log_tenant_id_created_at_index` (`tenant_id`,`created_at`),
  KEY `audit_log_aksi_index` (`aksi`),
  KEY `audit_log_tabel_terkait_index` (`tabel_terkait`),
  CONSTRAINT `audit_log_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `audit_log_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_log`
--

LOCK TABLES `audit_log` WRITE;
/*!40000 ALTER TABLE `audit_log` DISABLE KEYS */;
INSERT INTO `audit_log` VALUES (1,1,2,'CREATE_PEMESANAN','pemesanan',1,NULL,'{\"nomor_pemesanan\":\"WP-A-202601\",\"status\":\"Menunggu Konfirmasi\",\"total_harga\":58000000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,2,'UPDATE_STATUS_PEMBAYARAN','pembayaran',1,'{\"status\":\"Menunggu Verifikasi\"}','{\"status\":\"Sebagian Dibayar\",\"jumlah\":20000000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,2,'UPDATE_STATUS_PEMBAYARAN','pembayaran',2,'{\"status\":\"Menunggu Verifikasi\"}','{\"status\":\"Sebagian Dibayar\",\"jumlah\":42500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,2,'UPDATE_STATUS_PEMESANAN','pemesanan',1,'{\"status\":\"Menunggu Konfirmasi\"}','{\"status\":\"Dalam Persiapan\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,1,2,'UPDATE_STATUS_PEMBAYARAN','pembayaran',2,'{\"status\":\"Sebagian Dibayar\"}','{\"status\":\"Lunas\",\"jumlah\":42500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,1,2,'CREATE_PENGELUARAN','pengeluaran',1,NULL,'{\"anggaran_id\":1,\"jumlah\":8500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,1,2,'CREATE_PENGELUARAN','pengeluaran',2,NULL,'{\"anggaran_id\":1,\"jumlah\":1750000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,1,6,'CREATE_PEMESANAN','pemesanan',2,NULL,'{\"nomor_pemesanan\":\"WP-A-202602\",\"status\":\"Menunggu Konfirmasi\",\"total_harga\":92000000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(9,1,2,'UPDATE_STATUS_PEMESANAN','pemesanan',2,'{\"status\":\"Menunggu Konfirmasi\"}','{\"status\":\"Menunggu Pembayaran\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(10,1,2,'CREATE_PEMESANAN','pemesanan',3,NULL,'{\"nomor_pemesanan\":\"WP-A-202600\",\"status\":\"Menunggu Konfirmasi\",\"total_harga\":28500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(11,1,2,'UPDATE_STATUS_PEMBAYARAN','pembayaran',4,'{\"status\":\"Menunggu Verifikasi\"}','{\"status\":\"Sebagian Dibayar\",\"jumlah\":28500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(12,1,2,'UPDATE_STATUS_PEMESANAN','pemesanan',3,'{\"status\":\"Menunggu Konfirmasi\"}','{\"status\":\"Dalam Persiapan\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(13,1,2,'UPDATE_STATUS_PEMBAYARAN','pembayaran',4,'{\"status\":\"Sebagian Dibayar\"}','{\"status\":\"Lunas\",\"jumlah\":28500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(14,1,2,'UPDATE_STATUS_PEMESANAN','pemesanan',3,'{\"status\":\"Dalam Persiapan\"}','{\"status\":\"Selesai\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(15,1,2,'CREATE_PENGELUARAN','pengeluaran',3,NULL,'{\"anggaran_id\":2,\"jumlah\":13200000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(16,2,8,'CREATE_PEMESANAN','pemesanan',4,NULL,'{\"nomor_pemesanan\":\"WP-B-202601\",\"status\":\"Menunggu Konfirmasi\",\"total_harga\":45000000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(17,2,8,'UPDATE_STATUS_PEMBAYARAN','pembayaran',5,'{\"status\":\"Menunggu Verifikasi\"}','{\"status\":\"Sebagian Dibayar\",\"jumlah\":20000000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(18,2,8,'UPDATE_STATUS_PEMBAYARAN','pembayaran',6,'{\"status\":\"Menunggu Verifikasi\"}','{\"status\":\"Sebagian Dibayar\",\"jumlah\":29500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(19,2,8,'UPDATE_STATUS_PEMESANAN','pemesanan',4,'{\"status\":\"Menunggu Konfirmasi\"}','{\"status\":\"Dalam Persiapan\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(20,2,8,'UPDATE_STATUS_PEMBAYARAN','pembayaran',6,'{\"status\":\"Sebagian Dibayar\"}','{\"status\":\"Lunas\",\"jumlah\":29500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(21,2,8,'CREATE_PENGELUARAN','pengeluaran',4,NULL,'{\"anggaran_id\":3,\"jumlah\":8500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(22,2,8,'CREATE_PENGELUARAN','pengeluaran',5,NULL,'{\"anggaran_id\":3,\"jumlah\":1750000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(23,2,12,'CREATE_PEMESANAN','pemesanan',5,NULL,'{\"nomor_pemesanan\":\"WP-B-202602\",\"status\":\"Menunggu Konfirmasi\",\"total_harga\":78000000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(24,2,8,'UPDATE_STATUS_PEMESANAN','pemesanan',5,'{\"status\":\"Menunggu Konfirmasi\"}','{\"status\":\"Menunggu Pembayaran\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(25,2,8,'CREATE_PEMESANAN','pemesanan',6,NULL,'{\"nomor_pemesanan\":\"WP-B-202600\",\"status\":\"Menunggu Konfirmasi\",\"total_harga\":12500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(26,2,8,'UPDATE_STATUS_PEMBAYARAN','pembayaran',8,'{\"status\":\"Menunggu Verifikasi\"}','{\"status\":\"Sebagian Dibayar\",\"jumlah\":12500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(27,2,8,'UPDATE_STATUS_PEMESANAN','pemesanan',6,'{\"status\":\"Menunggu Konfirmasi\"}','{\"status\":\"Dalam Persiapan\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(28,2,8,'UPDATE_STATUS_PEMBAYARAN','pembayaran',8,'{\"status\":\"Sebagian Dibayar\"}','{\"status\":\"Lunas\",\"jumlah\":12500000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(29,2,8,'UPDATE_STATUS_PEMESANAN','pemesanan',6,'{\"status\":\"Dalam Persiapan\"}','{\"status\":\"Selesai\"}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(30,2,8,'CREATE_PENGELUARAN','pengeluaran',6,NULL,'{\"anggaran_id\":4,\"jumlah\":13200000.00}',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(31,NULL,1,'LOGIN','users',1,NULL,'{\"email\":\"superadmin@wedplan.id\"}','127.0.0.1','2026-12-18 03:37:49','2026-12-18 03:37:49'),(32,1,2,'LOGIN','users',2,NULL,'{\"email\":\"admin@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:34:19','2026-12-18 04:34:19'),(33,NULL,1,'LOGOUT','users',1,NULL,NULL,'127.0.0.1','2026-12-18 04:36:18','2026-12-18 04:36:18'),(34,1,2,'LOGIN','users',2,NULL,'{\"email\":\"admin@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:36:32','2026-12-18 04:36:32'),(35,1,2,'LOGOUT','users',2,NULL,NULL,'127.0.0.1','2026-12-18 04:36:58','2026-12-18 04:36:58'),(36,2,8,'LOGIN','users',8,NULL,'{\"email\":\"admin@krakataubliss.id\"}','127.0.0.1','2026-12-18 04:37:21','2026-12-18 04:37:21'),(37,2,8,'LOGOUT','users',8,NULL,NULL,'127.0.0.1','2026-12-18 04:37:30','2026-12-18 04:37:30'),(38,1,2,'LOGIN','users',2,NULL,'{\"email\":\"admin@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:37:46','2026-12-18 04:37:46'),(39,1,2,'LOGOUT','users',2,NULL,NULL,'127.0.0.1','2026-12-18 04:37:57','2026-12-18 04:37:57'),(40,NULL,5,'LOGIN','users',5,NULL,'{\"email\":\"klien1@example.com\"}','127.0.0.1','2026-12-18 04:38:07','2026-12-18 04:38:07'),(41,NULL,5,'LOGOUT','users',5,NULL,NULL,'127.0.0.1','2026-12-18 04:38:19','2026-12-18 04:38:19'),(42,NULL,5,'LOGIN','users',5,NULL,'{\"email\":\"klien1@example.com\"}','127.0.0.1','2026-12-18 04:40:20','2026-12-18 04:40:20'),(43,1,2,'LOGOUT','users',2,NULL,NULL,'127.0.0.1','2026-12-18 04:48:57','2026-12-18 04:48:57'),(44,1,2,'LOGIN','users',2,NULL,'{\"email\":\"admin@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:49:17','2026-12-18 04:49:17'),(45,1,2,'LOGOUT','users',2,NULL,NULL,'127.0.0.1','2026-12-18 04:50:24','2026-12-18 04:50:24'),(46,NULL,1,'LOGIN','users',1,NULL,'{\"email\":\"superadmin@wedplan.id\"}','127.0.0.1','2026-12-18 04:50:43','2026-12-18 04:50:43'),(47,NULL,1,'LOGOUT','users',1,NULL,NULL,'127.0.0.1','2026-12-18 04:51:50','2026-12-18 04:51:50'),(48,1,3,'LOGIN','users',3,NULL,'{\"email\":\"pegawai1@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:51:56','2026-12-18 04:51:56'),(49,1,3,'LOGOUT','users',3,NULL,NULL,'127.0.0.1','2026-12-18 04:52:35','2026-12-18 04:52:35'),(50,NULL,5,'LOGIN','users',5,NULL,'{\"email\":\"klien1@example.com\"}','127.0.0.1','2026-12-18 04:52:54','2026-12-18 04:52:54'),(51,NULL,5,'LOGOUT','users',5,NULL,NULL,'127.0.0.1','2026-12-18 04:53:42','2026-12-18 04:53:42'),(52,1,2,'LOGIN','users',2,NULL,'{\"email\":\"admin@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:57:09','2026-12-18 04:57:09'),(53,1,2,'LOGOUT','users',2,NULL,NULL,'127.0.0.1','2026-12-18 04:57:50','2026-12-18 04:57:50'),(54,1,2,'LOGIN','users',2,NULL,'{\"email\":\"admin@sigerroyal.id\"}','127.0.0.1','2026-12-18 04:57:55','2026-12-18 04:57:55'),(55,1,2,'LOGOUT','users',2,NULL,NULL,'127.0.0.1','2026-12-18 04:58:10','2026-12-18 04:58:10'),(56,NULL,1,'LOGIN','users',1,NULL,'{\"email\":\"superadmin@wedplan.id\"}','127.0.0.1','2026-12-18 04:58:16','2026-12-18 04:58:16'),(57,NULL,1,'LOGOUT','users',1,NULL,NULL,'127.0.0.1','2026-12-18 04:58:43','2026-12-18 04:58:43'),(58,NULL,5,'LOGIN','users',5,NULL,'{\"email\":\"klien1@example.com\"}','127.0.0.1','2026-12-18 04:58:48','2026-12-18 04:58:48'),(59,NULL,5,'LOGOUT','users',5,NULL,NULL,'127.0.0.1','2026-12-18 04:59:02','2026-12-18 04:59:02');
/*!40000 ALTER TABLE `audit_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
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
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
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
-- Table structure for table `detail_pemesanan`
--

DROP TABLE IF EXISTS `detail_pemesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detail_pemesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `pemesanan_id` bigint(20) unsigned NOT NULL,
  `vendor_id` bigint(20) unsigned DEFAULT NULL,
  `nama_item` varchar(180) NOT NULL,
  `tipe_item` enum('paket','vendor','tambahan') NOT NULL DEFAULT 'paket',
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  `harga_satuan` decimal(15,2) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_pemesanan_tenant_id_pemesanan_id_index` (`tenant_id`,`pemesanan_id`),
  KEY `fk_detail_vendor_tenant` (`tenant_id`,`vendor_id`),
  CONSTRAINT `detail_pemesanan_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_pemesanan_tenant` FOREIGN KEY (`tenant_id`, `pemesanan_id`) REFERENCES `pemesanan` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_vendor_tenant` FOREIGN KEY (`tenant_id`, `vendor_id`) REFERENCES `vendor` (`tenant_id`, `id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pemesanan`
--

LOCK TABLES `detail_pemesanan` WRITE;
/*!40000 ALTER TABLE `detail_pemesanan` DISABLE KEYS */;
INSERT INTO `detail_pemesanan` VALUES (1,1,1,NULL,'Adat Lampung Pepadun Agung','paket',1,58000000.00,58000000.00,'Paket utama pernikahan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,1,1,'Upgrade Dekorasi Floral (Lembayung Floral & Decor)','vendor',1,4500000.00,4500000.00,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,2,NULL,'Royal Ballroom Grandeur','paket',1,92000000.00,92000000.00,'Paket utama pernikahan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,3,NULL,'Siger Intimate Sanctuary','paket',1,28500000.00,28500000.00,'Paket utama pernikahan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,4,NULL,'Krakatau Champagne Romance','paket',1,45000000.00,45000000.00,'Paket utama pernikahan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,4,5,'Upgrade Dekorasi Floral (Graha Wangsa Convention)','vendor',1,4500000.00,4500000.00,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,5,NULL,'Krakatau Grand Heritage','paket',1,78000000.00,78000000.00,'Paket utama pernikahan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,6,NULL,'Blissful Lamaran Garden','paket',1,12500000.00,12500000.00,'Paket utama pernikahan','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `detail_pemesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokumen_pemesanan`
--

DROP TABLE IF EXISTS `dokumen_pemesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dokumen_pemesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `pemesanan_id` bigint(20) unsigned NOT NULL,
  `nama_dokumen` varchar(180) NOT NULL,
  `jenis_dokumen` varchar(80) NOT NULL DEFAULT 'kontrak',
  `path_file` varchar(255) NOT NULL,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_pemesanan_uploaded_by_foreign` (`uploaded_by`),
  KEY `dokumen_pemesanan_tenant_id_pemesanan_id_index` (`tenant_id`,`pemesanan_id`),
  CONSTRAINT `dokumen_pemesanan_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `dokumen_pemesanan_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_dokumen_pemesanan_tenant` FOREIGN KEY (`tenant_id`, `pemesanan_id`) REFERENCES `pemesanan` (`tenant_id`, `id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokumen_pemesanan`
--

LOCK TABLES `dokumen_pemesanan` WRITE;
/*!40000 ALTER TABLE `dokumen_pemesanan` DISABLE KEYS */;
/*!40000 ALTER TABLE `dokumen_pemesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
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
-- Table structure for table `kategori_paket`
--

DROP TABLE IF EXISTS `kategori_paket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori_paket` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `nama_kategori` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_paket_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `kategori_paket_tenant_nama_unique` (`tenant_id`,`nama_kategori`),
  CONSTRAINT `kategori_paket_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_paket`
--

LOCK TABLES `kategori_paket` WRITE;
/*!40000 ALTER TABLE `kategori_paket` DISABLE KEYS */;
INSERT INTO `kategori_paket` VALUES (1,1,'Intimate Wedding','Kategori layanan Intimate Wedding oleh Siger Royal Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,'Traditional Wedding','Kategori layanan Traditional Wedding oleh Siger Royal Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,'Wedding Premium','Kategori layanan Wedding Premium oleh Siger Royal Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,'Engagement','Kategori layanan Engagement oleh Krakatau Bliss Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,'Modern Wedding','Kategori layanan Modern Wedding oleh Krakatau Bliss Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,'Wedding Premium','Kategori layanan Wedding Premium oleh Krakatau Bliss Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `kategori_paket` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_pengeluaran`
--

DROP TABLE IF EXISTS `kategori_pengeluaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori_pengeluaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `nama_kategori` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kat_pengeluaran_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `kat_pengeluaran_tenant_nama_unique` (`tenant_id`,`nama_kategori`),
  CONSTRAINT `kategori_pengeluaran_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_pengeluaran`
--

LOCK TABLES `kategori_pengeluaran` WRITE;
/*!40000 ALTER TABLE `kategori_pengeluaran` DISABLE KEYS */;
INSERT INTO `kategori_pengeluaran` VALUES (1,1,'Dekorasi & Properti','Pos biaya operasional Dekorasi & Properti','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,'Catering & Jamuan','Pos biaya operasional Catering & Jamuan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,'Honor Crew & Talenta','Pos biaya operasional Honor Crew & Talenta','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,'Venue & Perlengkapan','Pos biaya operasional Venue & Perlengkapan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,'Dekorasi & Properti','Pos biaya operasional Dekorasi & Properti','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,'Catering & Jamuan','Pos biaya operasional Catering & Jamuan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,'Honor Crew & Talenta','Pos biaya operasional Honor Crew & Talenta','2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,'Venue & Perlengkapan','Pos biaya operasional Venue & Perlengkapan','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `kategori_pengeluaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_vendor`
--

DROP TABLE IF EXISTS `kategori_vendor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori_vendor` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `nama_kategori` varchar(120) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_vendor_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `kategori_vendor_tenant_nama_unique` (`tenant_id`,`nama_kategori`),
  CONSTRAINT `kategori_vendor_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_vendor`
--

LOCK TABLES `kategori_vendor` WRITE;
/*!40000 ALTER TABLE `kategori_vendor` DISABLE KEYS */;
INSERT INTO `kategori_vendor` VALUES (1,1,'Dekorasi','Mitra vendor kategori Dekorasi','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,'Catering','Mitra vendor kategori Catering','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,'Fotografi','Mitra vendor kategori Fotografi','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,'Makeup Artist','Mitra vendor kategori Makeup Artist','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,'Venue','Mitra vendor kategori Venue','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,'Entertainment','Mitra vendor kategori Entertainment','2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,'Wedding Attire','Mitra vendor kategori Wedding Attire','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `kategori_vendor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `klien`
--

DROP TABLE IF EXISTS `klien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `klien` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `no_telepon` varchar(30) NOT NULL,
  `alamat` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `klien_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `klien_tenant_email_unique` (`tenant_id`,`email`),
  KEY `klien_user_id_foreign` (`user_id`),
  KEY `klien_tenant_id_nama_index` (`tenant_id`,`nama`),
  KEY `klien_is_active_index` (`is_active`),
  CONSTRAINT `klien_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `klien_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `klien`
--

LOCK TABLES `klien` WRITE;
/*!40000 ALTER TABLE `klien` DISABLE KEYS */;
INSERT INTO `klien` VALUES (1,1,5,'Aldi & Citra','klien1@example.com','081369001001','Jl. Kartini No. 19, Tanjung Karang Pusat, Bandar Lampung','Klien berdomisili di Kota Bandar Lampung.',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,6,'Fajar & Melati','klien2@example.com','081369001002','Jl. Antasari No. 74, Sukabumi, Bandar Lampung','Klien berdomisili di Kota Bandar Lampung.',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,7,'Reza & Nabila','klien3@example.com','081369001003','Jl. Pramuka No. 32, Rajabasa, Bandar Lampung','Klien berdomisili di Kota Bandar Lampung.',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,11,'Hendra & Tania','klien.b1@example.com','081379002001','Jl. Sultan Agung No. 18, Way Halim, Bandar Lampung','Klien berdomisili di Kota Bandar Lampung.',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,12,'Kevin & Aurel','klien.b2@example.com','081379002002','Jl. Urip Sumoharjo No. 90, Sukarame, Bandar Lampung','Klien berdomisili di Kota Bandar Lampung.',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,13,'Yoga & Sinta','klien.b3@example.com','081379002003','Jl. Imam Bonjol No. 61, Kemiling, Bandar Lampung','Klien berdomisili di Kota Bandar Lampung.',1,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `klien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_create_tenant_master_tables',1),(5,'2026_01_01_000002_create_booking_event_finance_tables',1),(6,'2026_01_01_000003_create_database_routines_and_views',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paket_wo`
--

DROP TABLE IF EXISTS `paket_wo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `paket_wo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `kategori_paket_id` bigint(20) unsigned NOT NULL,
  `nama_paket` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `kapasitas_tamu` int(10) unsigned NOT NULL DEFAULT 100,
  `fasilitas` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_tersedia` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `paket_wo_tenant_id_unique` (`tenant_id`,`id`),
  KEY `paket_wo_tenant_id_status_tersedia_index` (`tenant_id`,`status_tersedia`),
  KEY `fk_paket_kategori_tenant` (`tenant_id`,`kategori_paket_id`),
  KEY `paket_wo_status_tersedia_index` (`status_tersedia`),
  CONSTRAINT `fk_paket_kategori_tenant` FOREIGN KEY (`tenant_id`, `kategori_paket_id`) REFERENCES `kategori_paket` (`tenant_id`, `id`),
  CONSTRAINT `paket_wo_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket_wo`
--

LOCK TABLES `paket_wo` WRITE;
/*!40000 ALTER TABLE `paket_wo` DISABLE KEYS */;
INSERT INTO `paket_wo` VALUES (1,1,1,'Siger Intimate Sanctuary','Paket eksklusif Siger Intimate Sanctuary untuk hari istimewa Anda di Bandar Lampung.',28500000.00,150,'Dekorasi pelaminan minimalis elegan\n4 Crew WO standby penuh\nKoordinasi akad & resepsi\nDokumentasi foto & video highlight\nMake Up & Busana Pengantin',NULL,1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,2,'Adat Lampung Pepadun Agung','Paket eksklusif Adat Lampung Pepadun Agung untuk hari istimewa Anda di Bandar Lampung.',58000000.00,500,'Pelaminan adat Lampung Siger mewah\nProsesi adat & MC berbahasa Lampung-Indonesia\n8 Crew WO profesional\nCatering 500 porsi + stall\nDokumentasi cinematic full day',NULL,1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,3,'Royal Ballroom Grandeur','Paket eksklusif Royal Ballroom Grandeur untuk hari istimewa Anda di Bandar Lampung.',92000000.00,800,'Full Ballroom Decoration & Lighting\n12 Crew WO berseragam formal\nLive Band & Acoustic Entertainment\nCatering VIP & Family Table\nPrewedding + Same Day Edit Video',NULL,1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,4,'Blissful Lamaran Garden','Paket eksklusif Blissful Lamaran Garden untuk hari istimewa Anda di Bandar Lampung.',12500000.00,80,'Backdrop lamaran rustic ivory\nMC & tata acara lamaran\n3 Crew WO\nDokumentasi foto 4 jam',NULL,1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,5,'Krakatau Champagne Romance','Paket eksklusif Krakatau Champagne Romance untuk hari istimewa Anda di Bandar Lampung.',45000000.00,350,'Dekorasi modern champagne & dusty rose\n6 Crew WO\nMUA + Gown & Suit\nPhoto & Video Cinematic\nSound system & acoustic',NULL,1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,6,'Krakatau Grand Heritage','Paket eksklusif Krakatau Grand Heritage untuk hari istimewa Anda di Bandar Lampung.',78000000.00,650,'Full venue transformation\n10 Crew WO\nCatering buffet & VIP\nMUA + 2x ganti busana\nDrone + Same Day Edit',NULL,1,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `paket_wo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `pegawai`
--

DROP TABLE IF EXISTS `pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pegawai` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `no_telepon` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pegawai_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `pegawai_tenant_email_unique` (`tenant_id`,`email`),
  KEY `pegawai_user_id_foreign` (`user_id`),
  KEY `pegawai_tenant_id_status_aktif_index` (`tenant_id`,`status_aktif`),
  KEY `pegawai_status_aktif_index` (`status_aktif`),
  CONSTRAINT `pegawai_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pegawai_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pegawai`
--

LOCK TABLES `pegawai` WRITE;
/*!40000 ALTER TABLE `pegawai` DISABLE KEYS */;
INSERT INTO `pegawai` VALUES (1,1,3,'Bima Sakti','Lead Event Coordinator','081272110001','pegawai1@sigerroyal.id',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,4,'Clarissa Putri','Vendor & Rundown Specialist','081272110002','pegawai2@sigerroyal.id',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,2,9,'Bagas Prakoso','Senior Event Director','081273220001','pegawai1@krakataubliss.id',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,10,'Dina Marlina','Client & Finance Liaison','081273220002','pegawai2@krakataubliss.id',1,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `pegawai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `pemesanan_id` bigint(20) unsigned NOT NULL,
  `kode_pembayaran` varchar(60) NOT NULL,
  `jenis_pembayaran` enum('DP','Pembayaran Bertahap','Pelunasan') NOT NULL DEFAULT 'DP',
  `jumlah` decimal(15,2) NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `metode_pembayaran` varchar(80) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('Belum Dibayar','Menunggu Verifikasi','Sebagian Dibayar','Lunas','Ditolak') NOT NULL DEFAULT 'Belum Dibayar',
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `catatan_verifikasi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_kode_pembayaran_unique` (`kode_pembayaran`),
  KEY `pembayaran_verified_by_foreign` (`verified_by`),
  KEY `pembayaran_tenant_id_pemesanan_id_status_pembayaran_index` (`tenant_id`,`pemesanan_id`,`status_pembayaran`),
  KEY `pembayaran_status_pembayaran_index` (`status_pembayaran`),
  CONSTRAINT `fk_pembayaran_pemesanan_tenant` FOREIGN KEY (`tenant_id`, `pemesanan_id`) REFERENCES `pemesanan` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,1,'PAY-A-001','DP',20000000.00,'2026-12-06','Transfer Bank BCA',NULL,'Sebagian Dibayar',2,'2026-12-18 03:28:30','DP awal terkonfirmasi masuk rekening WO.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,1,'PAY-A-002','Pelunasan',42500000.00,'2026-12-14','Transfer Bank Mandiri',NULL,'Lunas',2,'2026-12-18 03:28:30','Pelunasan penuh terverifikasi.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,2,'PAY-A-003','DP',15000000.00,'2026-12-18','Transfer Bank BRI',NULL,'Menunggu Verifikasi',NULL,NULL,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,3,'PAY-A-000','Pelunasan',28500000.00,'2026-11-20','Transfer Bank BCA',NULL,'Lunas',2,'2026-12-18 03:28:30','Pembayaran penuh diterima sebelum acara.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,4,'PAY-B-001','DP',20000000.00,'2026-12-06','Transfer Bank BCA',NULL,'Sebagian Dibayar',8,'2026-12-18 03:28:30','DP awal terkonfirmasi masuk rekening WO.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,4,'PAY-B-002','Pelunasan',29500000.00,'2026-12-14','Transfer Bank Mandiri',NULL,'Lunas',8,'2026-12-18 03:28:30','Pelunasan penuh terverifikasi.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,5,'PAY-B-003','DP',15000000.00,'2026-12-18','Transfer Bank BRI',NULL,'Menunggu Verifikasi',NULL,NULL,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,6,'PAY-B-000','Pelunasan',12500000.00,'2026-11-20','Transfer Bank BCA',NULL,'Lunas',8,'2026-12-18 03:28:30','Pembayaran penuh diterima sebelum acara.','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pembayaran_after_update
    AFTER UPDATE ON pembayaran
    FOR EACH ROW
    BEGIN
        DECLARE v_sisa DECIMAL(15,2);
        DECLARE v_status_pesan VARCHAR(50);

        IF OLD.status_pembayaran <> NEW.status_pembayaran THEN
            INSERT INTO audit_log (
                tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
            ) VALUES (
                NEW.tenant_id, COALESCE(NEW.verified_by, @wedplan_actor_id), 'UPDATE_STATUS_PEMBAYARAN', 'pembayaran', NEW.id,
                CONCAT('{"status":"', OLD.status_pembayaran, '"}'),
                CONCAT('{"status":"', NEW.status_pembayaran, '","jumlah":', NEW.jumlah, '}'),
                NOW(), NOW()
            );

            IF NEW.status_pembayaran IN ('Sebagian Dibayar', 'Lunas') THEN
                SET v_sisa = fn_sisa_pembayaran(NEW.tenant_id, NEW.pemesanan_id);
                SELECT status_pemesanan INTO v_status_pesan
                FROM pemesanan
                WHERE id = NEW.pemesanan_id AND tenant_id = NEW.tenant_id
                LIMIT 1;

                IF v_sisa <= 0.00 AND v_status_pesan IN ('Menunggu Konfirmasi', 'Dikonfirmasi', 'Menunggu Pembayaran') THEN
                    SET @wedplan_actor_id = COALESCE(NEW.verified_by, @wedplan_actor_id);
                    SET @wedplan_status_note = 'Pembayaran lunas terverifikasi otomatis masuk tahap persiapan';
                    UPDATE pemesanan
                    SET status_pemesanan = 'Dalam Persiapan',
                        updated_at = NOW()
                    WHERE id = NEW.pemesanan_id AND tenant_id = NEW.tenant_id;
                    SET @wedplan_status_note = NULL;
                END IF;
            END IF;
        END IF;
    END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `pemesanan`
--

DROP TABLE IF EXISTS `pemesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pemesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `nomor_pemesanan` varchar(50) NOT NULL,
  `klien_id` bigint(20) unsigned NOT NULL,
  `paket_wo_id` bigint(20) unsigned NOT NULL,
  `tanggal_acara` date NOT NULL,
  `lokasi_acara` varchar(255) NOT NULL,
  `jumlah_tamu` int(10) unsigned NOT NULL DEFAULT 100,
  `catatan` text DEFAULT NULL,
  `total_harga` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status_pemesanan` enum('Menunggu Konfirmasi','Dikonfirmasi','Menunggu Pembayaran','Dalam Persiapan','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pemesanan_tenant_id_unique` (`tenant_id`,`id`),
  UNIQUE KEY `pemesanan_nomor_pemesanan_unique` (`nomor_pemesanan`),
  KEY `pemesanan_tenant_id_status_pemesanan_index` (`tenant_id`,`status_pemesanan`),
  KEY `pemesanan_tenant_id_tanggal_acara_index` (`tenant_id`,`tanggal_acara`),
  KEY `fk_pemesanan_klien_tenant` (`tenant_id`,`klien_id`),
  KEY `fk_pemesanan_paket_tenant` (`tenant_id`,`paket_wo_id`),
  KEY `pemesanan_tanggal_acara_index` (`tanggal_acara`),
  KEY `pemesanan_status_pemesanan_index` (`status_pemesanan`),
  CONSTRAINT `fk_pemesanan_klien_tenant` FOREIGN KEY (`tenant_id`, `klien_id`) REFERENCES `klien` (`tenant_id`, `id`),
  CONSTRAINT `fk_pemesanan_paket_tenant` FOREIGN KEY (`tenant_id`, `paket_wo_id`) REFERENCES `paket_wo` (`tenant_id`, `id`),
  CONSTRAINT `pemesanan_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemesanan`
--

LOCK TABLES `pemesanan` WRITE;
/*!40000 ALTER TABLE `pemesanan` DISABLE KEYS */;
INSERT INTO `pemesanan` VALUES (1,1,'WP-A-202601',1,2,'2027-01-12','Ballroom Hotel Novotel Lampung',500,'Tema warna Champagne & Dusty Rose dengan sentuhan adat Lampung.',62500000.00,'Dalam Persiapan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,'WP-A-202602',2,3,'2027-02-08','Swiss-Belhotel Bandar Lampung',800,'Mohon jadwal fitting busana minggu depan.',92000000.00,'Menunggu Pembayaran','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,'WP-A-202600',3,1,'2026-11-30','Mahan Agung Convention Hall',150,'Acara intimate berjalan lancar.',28500000.00,'Selesai','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,'WP-B-202601',4,5,'2027-01-12','Graha Wangsa Bandar Lampung',350,'Tema warna Champagne & Dusty Rose dengan sentuhan adat Lampung.',49500000.00,'Dalam Persiapan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,'WP-B-202602',5,6,'2027-02-08','Radisson Hotel Kedaton',650,'Mohon jadwal fitting busana minggu depan.',78000000.00,'Menunggu Pembayaran','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,'WP-B-202600',6,4,'2026-11-30','Emersia Hotel & Resort Lampung',80,'Acara intimate berjalan lancar.',12500000.00,'Selesai','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `pemesanan` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pemesanan_after_insert
    AFTER INSERT ON pemesanan
    FOR EACH ROW
    BEGIN
        INSERT INTO riwayat_status_pemesanan (
            tenant_id, pemesanan_id, status_sebelumnya, status_baru, catatan, diubah_oleh, created_at, updated_at
        ) VALUES (
            NEW.tenant_id, NEW.id, NULL, NEW.status_pemesanan, 'Pemesanan dibuat', @wedplan_actor_id, NOW(), NOW()
        );

        INSERT INTO audit_log (
            tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
        ) VALUES (
            NEW.tenant_id, @wedplan_actor_id, 'CREATE_PEMESANAN', 'pemesanan', NEW.id,
            NULL,
            CONCAT('{"nomor_pemesanan":"', NEW.nomor_pemesanan, '","status":"', NEW.status_pemesanan, '","total_harga":', NEW.total_harga, '}'),
            NOW(), NOW()
        );
    END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pemesanan_after_update
    AFTER UPDATE ON pemesanan
    FOR EACH ROW
    BEGIN
        IF OLD.status_pemesanan <> NEW.status_pemesanan THEN
            INSERT INTO riwayat_status_pemesanan (
                tenant_id, pemesanan_id, status_sebelumnya, status_baru, catatan, diubah_oleh, created_at, updated_at
            ) VALUES (
                NEW.tenant_id, NEW.id, OLD.status_pemesanan, NEW.status_pemesanan,
                COALESCE(@wedplan_status_note, 'Perubahan status pemesanan'),
                @wedplan_actor_id, NOW(), NOW()
            );

            INSERT INTO audit_log (
                tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
            ) VALUES (
                NEW.tenant_id, @wedplan_actor_id, 'UPDATE_STATUS_PEMESANAN', 'pemesanan', NEW.id,
                CONCAT('{"status":"', OLD.status_pemesanan, '"}'),
                CONCAT('{"status":"', NEW.status_pemesanan, '"}'),
                NOW(), NOW()
            );
        END IF;
    END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `pengeluaran`
--

DROP TABLE IF EXISTS `pengeluaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengeluaran` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `anggaran_id` bigint(20) unsigned NOT NULL,
  `kategori_pengeluaran_id` bigint(20) unsigned NOT NULL,
  `vendor_id` bigint(20) unsigned DEFAULT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `tanggal_pengeluaran` date NOT NULL,
  `bukti_pengeluaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengeluaran_tenant_id_anggaran_id_tanggal_pengeluaran_index` (`tenant_id`,`anggaran_id`,`tanggal_pengeluaran`),
  KEY `fk_pengeluaran_kategori_tenant` (`tenant_id`,`kategori_pengeluaran_id`),
  KEY `fk_pengeluaran_vendor_tenant` (`tenant_id`,`vendor_id`),
  KEY `pengeluaran_tanggal_pengeluaran_index` (`tanggal_pengeluaran`),
  CONSTRAINT `fk_pengeluaran_anggaran_tenant` FOREIGN KEY (`tenant_id`, `anggaran_id`) REFERENCES `anggaran` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pengeluaran_kategori_tenant` FOREIGN KEY (`tenant_id`, `kategori_pengeluaran_id`) REFERENCES `kategori_pengeluaran` (`tenant_id`, `id`),
  CONSTRAINT `fk_pengeluaran_vendor_tenant` FOREIGN KEY (`tenant_id`, `vendor_id`) REFERENCES `vendor` (`tenant_id`, `id`),
  CONSTRAINT `pengeluaran_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengeluaran`
--

LOCK TABLES `pengeluaran` WRITE;
/*!40000 ALTER TABLE `pengeluaran` DISABLE KEYS */;
INSERT INTO `pengeluaran` VALUES (1,1,1,1,1,'Down payment dekorasi pelaminan & fresh flowers',8500000.00,'2026-12-12',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,1,3,NULL,'Perlengkapan HT, seragam crew, dan konsumsi meeting',1750000.00,'2026-12-16',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,2,2,2,'Pelunasan vendor & konsumsi acara',13200000.00,'2026-11-28',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,3,5,5,'Down payment dekorasi pelaminan & fresh flowers',8500000.00,'2026-12-12',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,3,7,NULL,'Perlengkapan HT, seragam crew, dan konsumsi meeting',1750000.00,'2026-12-16',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,4,6,6,'Pelunasan vendor & konsumsi acara',13200000.00,'2026-11-28',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `pengeluaran` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER trg_pengeluaran_after_insert
    AFTER INSERT ON pengeluaran
    FOR EACH ROW
    BEGIN
        INSERT INTO audit_log (
            tenant_id, user_id, aksi, tabel_terkait, record_id, data_lama, data_baru, created_at, updated_at
        ) VALUES (
            NEW.tenant_id, @wedplan_actor_id, 'CREATE_PENGELUARAN', 'pengeluaran', NEW.id,
            NULL,
            CONCAT('{"anggaran_id":', NEW.anggaran_id, ',"jumlah":', NEW.jumlah, '}'),
            NOW(), NOW()
        );
    END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(100) NOT NULL,
  `nama_permission` varchar(150) NOT NULL,
  `modul` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_kode_unique` (`kode`),
  KEY `permissions_modul_index` (`modul`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'tenant.manage','Kelola & Verifikasi Tenant','tenant','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,'user.manage','Kelola Pengguna Platform','user','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,'audit.view','Lihat Audit Log','audit','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,'wo.profile','Kelola Profil Perusahaan WO','wo','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,'pegawai.manage','Kelola Pegawai WO','pegawai','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,'klien.manage','Kelola Data Klien','klien','2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,'paket.manage','Kelola Paket Pernikahan','paket','2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,'vendor.manage','Kelola Mitra Vendor','vendor','2026-12-18 03:28:30','2026-12-18 03:28:30'),(9,'pemesanan.manage','Kelola Pemesanan','pemesanan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(10,'acara.manage','Kelola Acara & Rundown','acara','2026-12-18 03:28:30','2026-12-18 03:28:30'),(11,'pembayaran.verify','Verifikasi Pembayaran','pembayaran','2026-12-18 03:28:30','2026-12-18 03:28:30'),(12,'anggaran.manage','Kelola Anggaran & Pengeluaran','anggaran','2026-12-18 03:28:30','2026-12-18 03:28:30'),(13,'laporan.view','Lihat & Ekspor Laporan','laporan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(14,'tugas.execute','Perbarui Tugas & Progres Acara','tugas','2026-12-18 03:28:30','2026-12-18 03:28:30'),(15,'booking.client','Pesan Paket & Unggah Bukti Bayar','klien_portal','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_status_pemesanan`
--

DROP TABLE IF EXISTS `riwayat_status_pemesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `riwayat_status_pemesanan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `pemesanan_id` bigint(20) unsigned NOT NULL,
  `status_sebelumnya` varchar(50) DEFAULT NULL,
  `status_baru` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `diubah_oleh` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_status_pemesanan_diubah_oleh_foreign` (`diubah_oleh`),
  KEY `riwayat_status_pemesanan_tenant_id_pemesanan_id_index` (`tenant_id`,`pemesanan_id`),
  CONSTRAINT `fk_riwayat_pemesanan_tenant` FOREIGN KEY (`tenant_id`, `pemesanan_id`) REFERENCES `pemesanan` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `riwayat_status_pemesanan_diubah_oleh_foreign` FOREIGN KEY (`diubah_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_status_pemesanan_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_status_pemesanan`
--

LOCK TABLES `riwayat_status_pemesanan` WRITE;
/*!40000 ALTER TABLE `riwayat_status_pemesanan` DISABLE KEYS */;
INSERT INTO `riwayat_status_pemesanan` VALUES (1,1,1,NULL,'Menunggu Konfirmasi','Pemesanan dibuat',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,1,'Menunggu Konfirmasi','Dalam Persiapan','Pembayaran lunas terverifikasi otomatis masuk tahap persiapan',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,2,NULL,'Menunggu Konfirmasi','Pemesanan dibuat',6,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,2,'Menunggu Konfirmasi','Menunggu Pembayaran','Jadwal tersedia, silakan lakukan pembayaran DP.',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,1,3,NULL,'Menunggu Konfirmasi','Pemesanan dibuat',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,1,3,'Menunggu Konfirmasi','Dalam Persiapan','Pembayaran lunas terverifikasi otomatis masuk tahap persiapan',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,1,3,'Dalam Persiapan','Selesai','Seluruh rangkaian acara telah selesai dengan sukses.',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,4,NULL,'Menunggu Konfirmasi','Pemesanan dibuat',8,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(9,2,4,'Menunggu Konfirmasi','Dalam Persiapan','Pembayaran lunas terverifikasi otomatis masuk tahap persiapan',8,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(10,2,5,NULL,'Menunggu Konfirmasi','Pemesanan dibuat',12,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(11,2,5,'Menunggu Konfirmasi','Menunggu Pembayaran','Jadwal tersedia, silakan lakukan pembayaran DP.',8,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(12,2,6,NULL,'Menunggu Konfirmasi','Pemesanan dibuat',8,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(13,2,6,'Menunggu Konfirmasi','Dalam Persiapan','Pembayaran lunas terverifikasi otomatis masuk tahap persiapan',8,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(14,2,6,'Dalam Persiapan','Selesai','Seluruh rangkaian acara telah selesai dengan sukses.',8,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `riwayat_status_pemesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  KEY `role_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (1,1,1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,3,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,4,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,5,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,6,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,7,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,8,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(9,2,9,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(10,2,10,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(11,2,11,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(12,2,12,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(13,2,13,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(14,2,3,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(15,3,14,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(16,4,15,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(50) NOT NULL,
  `nama_role` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','Super Admin','Pengelola utama platform WedPlan','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,'admin_wo','Admin WO','Pengelola operasional perusahaan Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,'pegawai','Pegawai WO','Staf pelaksana acara & tugas operasional','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,'klien','Klien','Pelanggan layanan Wedding Organizer','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rundown_acara`
--

DROP TABLE IF EXISTS `rundown_acara`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rundown_acara` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `acara_id` bigint(20) unsigned NOT NULL,
  `pegawai_id` bigint(20) unsigned DEFAULT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time DEFAULT NULL,
  `nama_kegiatan` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `progres` enum('belum_mulai','berjalan','selesai') NOT NULL DEFAULT 'belum_mulai',
  `urutan` int(10) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `rundown_acara_tenant_id_acara_id_urutan_index` (`tenant_id`,`acara_id`,`urutan`),
  KEY `fk_rundown_pegawai_tenant` (`tenant_id`,`pegawai_id`),
  CONSTRAINT `fk_rundown_acara_tenant` FOREIGN KEY (`tenant_id`, `acara_id`) REFERENCES `acara` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rundown_pegawai_tenant` FOREIGN KEY (`tenant_id`, `pegawai_id`) REFERENCES `pegawai` (`tenant_id`, `id`),
  CONSTRAINT `rundown_acara_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rundown_acara`
--

LOCK TABLES `rundown_acara` WRITE;
/*!40000 ALTER TABLE `rundown_acara` DISABLE KEYS */;
INSERT INTO `rundown_acara` VALUES (1,1,1,1,'05:30:00','07:00:00','Persiapan venue','Cek sound system, kursi akad, dan area VIP.','selesai',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,1,2,'07:00:00','08:00:00','Dekorasi & final touch','Final check rangkaian bunga segar & photobooth.','berjalan',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,1,1,'08:00:00','08:30:00','Kedatangan keluarga','Penyambutan keluarga inti dan pemasangan corsage.','belum_mulai',3,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,1,1,'08:30:00','10:00:00','Akad nikah','Prosesi ijab kabul dan foto keluarga inti.','belum_mulai',4,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,1,1,2,'11:00:00','14:30:00','Resepsi pernikahan','Kirab pengantin, jamuan tamu, dan hiburan akustik.','belum_mulai',5,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,1,1,1,'14:30:00','15:00:00','Penutupan acara','Serah terima kado/angpao dan clearing venue.','belum_mulai',6,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,3,3,'05:30:00','07:00:00','Persiapan venue','Cek sound system, kursi akad, dan area VIP.','selesai',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,3,4,'07:00:00','08:00:00','Dekorasi & final touch','Final check rangkaian bunga segar & photobooth.','berjalan',2,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(9,2,3,3,'08:00:00','08:30:00','Kedatangan keluarga','Penyambutan keluarga inti dan pemasangan corsage.','belum_mulai',3,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(10,2,3,3,'08:30:00','10:00:00','Akad nikah','Prosesi ijab kabul dan foto keluarga inti.','belum_mulai',4,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(11,2,3,4,'11:00:00','14:30:00','Resepsi pernikahan','Kirab pengantin, jamuan tamu, dan hiburan akustik.','belum_mulai',5,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(12,2,3,3,'14:30:00','15:00:00','Penutupan acara','Serah terima kado/angpao dan clearing venue.','belum_mulai',6,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `rundown_acara` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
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
INSERT INTO `sessions` VALUES ('68TWlYUunHouxkUUGiHiOhRZwl10QueRQXvdAACJ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','eyJfdG9rZW4iOiJPN3Y0ckhVdERzYVdTMmJaMWs3ZTFqTkprMFlvanZ6cTdVS2xZTG5UIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJsYW5kaW5nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797573562),('6AV2RU5PpGolRf6qhxfjTl5fA1oUj5K5PAAlgsFz',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJMaktTQjdodFpnZEloN2l1d1hibGpSdEFNaHl6OGt1elYzbm9TYlpUIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDk5XC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797564531),('EBHRBjTTsHriuWFd48O5ORIZDE7818PDTrH5zpmz',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiIzRG5QM3hMMXVEZHdSN0RoeDJBNUlHSUpDcEdUdnFGZDk0MVlpU0E2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797571111),('LW3781YWQbWSNign1eTgKlfKYiyl1d8hcmSjoT9b',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.41.3','eyJfdG9rZW4iOiJBRHlLQ1RJS3pOYWZZNHdjZ1RWQ3JJMWttbTlsZ0ZheFkwdFNVUFJTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797564674),('nEtEsX4FPBlzuMdIntqtzv4aWcpfAjm8hD6JdiLc',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJ4dEp6UGVPQTJkcFlqMFpUOWFYQTY3S1BoalN5N3RLOEJqVHlBN3kyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDk5Iiwicm91dGUiOiJsYW5kaW5nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797564530),('nsW97tr5Lx9Xhrc84w44EgwaDMfyxCJuF6wNuPXM',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.41.3','eyJfdG9rZW4iOiJ5NENPOUpMY3hQN0NKeE9PSlV5dDZLQ2JubVIyT0lCc29pYlFBMjRsIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImxhbmRpbmcifX0=',1797569943),('Pf1o6IYcQCEmqw5aBLSQZvSZA7Sy6ttBytSjomtf',5,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJzOERNWHBhWTRTOXJJTkpHTXlId0lnQ25jSWY2bXJycmFJU1pKN3k2IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImxhbmRpbmcifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjUsInBhc3N3b3JkX2hhc2hfd2ViIjoiYWQ5NjZmYzZjM2Q2YmNmYWJjNjkxN2FhMzJjMDNlMmRmZTFmNGVlNDdjMTI1OGY2NDZjMDQwNTJhOWE5ODY5MCJ9',1797572706),('Qyrqne8YnVcMSu5onuoMAIhBvTog57zKXjuJAP2j',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJ5Tk82d0tweTR1anljczQzdjJ3NEV5VVdONkphODJjbkNDN0Z4NTFNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJsYW5kaW5nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797571110),('sTursboq4bJMCX2cGUJPyn4GyVwnj9kHvDjfcSoI',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','eyJfdG9rZW4iOiJudFBBa3dFenpXcVQ5V2dIQTJySkxWSjlhczVZR3FXYk5kYmliZ1hsIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797564837);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tenants`
--

DROP TABLE IF EXISTS `tenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tenants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(100) NOT NULL DEFAULT 'Bandar Lampung',
  `no_telepon` varchar(30) NOT NULL,
  `email` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `nama_pemilik` varchar(120) NOT NULL,
  `status_verifikasi` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `catatan_verifikasi` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenants_slug_unique` (`slug`),
  UNIQUE KEY `tenants_email_unique` (`email`),
  KEY `tenants_kota_index` (`kota`),
  KEY `tenants_status_verifikasi_index` (`status_verifikasi`),
  KEY `tenants_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tenants`
--

LOCK TABLES `tenants` WRITE;
/*!40000 ALTER TABLE `tenants` DISABLE KEYS */;
INSERT INTO `tenants` VALUES (1,'Siger Royal Wedding Organizer','siger-royal-wo','Jl. Wolter Monginsidi No. 45, Pengajaran, Kec. Telukbetung Utara','Kota Bandar Lampung','0721482910','info@sigerroyal.id','Wedding organizer premium di Bandar Lampung dengan spesialisasi pernikahan adat Lampung Siger dan konsep modern luxury.',NULL,'Nadia Maharani','approved','Terverifikasi lengkap domisili Kota Bandar Lampung.','2026-11-03 03:28:30',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,'Krakatau Bliss Wedding Organizer','krakatau-bliss-wo','Jl. ZA. Pagar Alam No. 112, Labuhan Ratu, Kec. Kedaton','Kota Bandar Lampung','0721784520','halo@krakataubliss.id','Partner perencana pernikahan intim, garden party, dan ballroom modern di jantung Kota Bandar Lampung.',NULL,'Dimas Wijaya','approved','Dokumen usaha & izin operasional valid.','2026-11-18 03:28:30',1,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,'Tapis Elegance Organizer','tapis-elegance-wo','Jl. Teuku Umar No. 88, Sidodadi, Kec. Kedaton','Kota Bandar Lampung','0721709112','admin@tapiselegance.id','Layanan konsep pernikahan elegan sentuhan kain Tapis Lampung.',NULL,'Siti Aisyah','pending',NULL,NULL,0,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `tenants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tugas_pegawai`
--

DROP TABLE IF EXISTS `tugas_pegawai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tugas_pegawai` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `acara_id` bigint(20) unsigned NOT NULL,
  `pegawai_id` bigint(20) unsigned NOT NULL,
  `judul_tugas` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `batas_waktu` datetime DEFAULT NULL,
  `status_tugas` enum('pending','dikerjakan','selesai') NOT NULL DEFAULT 'pending',
  `catatan_progres` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tugas_pegawai_tenant_id_pegawai_id_status_tugas_index` (`tenant_id`,`pegawai_id`,`status_tugas`),
  KEY `fk_tugas_acara_tenant` (`tenant_id`,`acara_id`),
  KEY `tugas_pegawai_status_tugas_index` (`status_tugas`),
  CONSTRAINT `fk_tugas_acara_tenant` FOREIGN KEY (`tenant_id`, `acara_id`) REFERENCES `acara` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tugas_pegawai_tenant` FOREIGN KEY (`tenant_id`, `pegawai_id`) REFERENCES `pegawai` (`tenant_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `tugas_pegawai_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tugas_pegawai`
--

LOCK TABLES `tugas_pegawai` WRITE;
/*!40000 ALTER TABLE `tugas_pegawai` DISABLE KEYS */;
INSERT INTO `tugas_pegawai` VALUES (1,1,1,1,'Konfirmasi Technical Meeting Venue & MC','Pastikan layout meja VIP dan mic wireless akad siap H-3.','2027-01-02 10:28:30','dikerjakan','Layout ballroom sudah disetujui pihak hotel.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,1,2,'Koordinasi Menu Test Food Catering','Finalisasi jumlah porsi buffet dan stall bersama klien.','2026-12-30 10:28:30','pending',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,2,3,3,'Konfirmasi Technical Meeting Venue & MC','Pastikan layout meja VIP dan mic wireless akad siap H-3.','2027-01-02 10:28:30','dikerjakan','Layout ballroom sudah disetujui pihak hotel.','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,2,3,4,'Koordinasi Menu Test Food Catering','Finalisasi jumlah porsi buffet dan stall bersama klien.','2026-12-30 10:28:30','pending',NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `tugas_pegawai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `no_telepon` varchar(30) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_tenant_id_role_id_index` (`tenant_id`,`role_id`),
  KEY `users_is_active_index` (`is_active`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,1,'Raka Pratama (Super Admin)','superadmin@wedplan.id','08117200100',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,2,'Nadia Maharani','admin@sigerroyal.id','0721482910',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,3,'Bima Sakti','pegawai1@sigerroyal.id','081272110001',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,3,'Clarissa Putri','pegawai2@sigerroyal.id','081272110002',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,NULL,4,'Aldi & Citra','klien1@example.com','081369001001',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,NULL,4,'Fajar & Melati','klien2@example.com','081369001002',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,NULL,4,'Reza & Nabila','klien3@example.com','081369001003',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(8,2,2,'Dimas Wijaya','admin@krakataubliss.id','0721784520',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(9,2,3,'Bagas Prakoso','pegawai1@krakataubliss.id','081273220001',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(10,2,3,'Dina Marlina','pegawai2@krakataubliss.id','081273220002',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(11,NULL,4,'Hendra & Tania','klien.b1@example.com','081379002001',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(12,NULL,4,'Kevin & Aurel','klien.b2@example.com','081379002002',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30'),(13,NULL,4,'Yoga & Sinta','klien.b3@example.com','081379002003',NULL,'2026-12-18 03:28:30','$2y$12$q9I2O0R0iafrLtFu/C9bmOL4wvaYv2qrS5yFDtguFOAJWNfqsf.9a',1,NULL,'2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor`
--

DROP TABLE IF EXISTS `vendor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `kategori_vendor_id` bigint(20) unsigned NOT NULL,
  `nama_vendor` varchar(150) NOT NULL,
  `kontak` varchar(80) NOT NULL,
  `alamat` text DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `tarif` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status_kerjasama` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vendor_tenant_id_unique` (`tenant_id`,`id`),
  KEY `vendor_tenant_id_status_kerjasama_index` (`tenant_id`,`status_kerjasama`),
  KEY `fk_vendor_kategori_tenant` (`tenant_id`,`kategori_vendor_id`),
  KEY `vendor_status_kerjasama_index` (`status_kerjasama`),
  CONSTRAINT `fk_vendor_kategori_tenant` FOREIGN KEY (`tenant_id`, `kategori_vendor_id`) REFERENCES `kategori_vendor` (`tenant_id`, `id`),
  CONSTRAINT `vendor_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor`
--

LOCK TABLES `vendor` WRITE;
/*!40000 ALTER TABLE `vendor` DISABLE KEYS */;
INSERT INTO `vendor` VALUES (1,1,1,'Lembayung Floral & Decor','081271009911','Jl. Ryacudu, Sukarame, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Dekorasi.',14500000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30'),(2,1,2,'Rasa Nusantara Catering Lampung','081271009922','Jl. Diponegoro No. 55, Teluk Betung, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Catering.',26000000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30'),(3,1,3,'Senja Visual Studio','081271009933','Jl. Ahmad Yani No. 21, Tanjung Karang, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Fotografi.',8500000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30'),(4,1,4,'Atelier Rias Sari','081271009944','Jl. Way Ratai, Kemiling, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Makeup Artist.',7000000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30'),(5,2,5,'Graha Wangsa Convention','081278001101','Jl. Yos Sudarso, Bumi Waras, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Venue.',18000000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30'),(6,2,6,'Harmoni Lampung Acoustic','081278001102','Jl. Arif Rahman Hakim, Way Halim, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Entertainment.',5500000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30'),(7,2,7,'Maison Tapis Bridal','081278001103','Jl. Raden Intan No. 102, Bandar Lampung','Mitra resmi terpercaya untuk kebutuhan Wedding Attire.',11000000.00,'aktif','2026-12-18 03:28:30','2026-12-18 03:28:30');
/*!40000 ALTER TABLE `vendor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `vw_rekap_acara`
--

DROP TABLE IF EXISTS `vw_rekap_acara`;
/*!50001 DROP VIEW IF EXISTS `vw_rekap_acara`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vw_rekap_acara` AS SELECT
 1 AS `id`,
  1 AS `tenant_id`,
  1 AS `pemesanan_id`,
  1 AS `nomor_pemesanan`,
  1 AS `nama_klien`,
  1 AS `nama_acara`,
  1 AS `tanggal_acara`,
  1 AS `waktu_mulai`,
  1 AS `waktu_selesai`,
  1 AS `lokasi`,
  1 AS `status_acara`,
  1 AS `pagu_anggaran`,
  1 AS `total_pengeluaran`,
  1 AS `sisa_anggaran`,
  1 AS `total_rundown`,
  1 AS `rundown_selesai` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vw_rekap_pembayaran`
--

DROP TABLE IF EXISTS `vw_rekap_pembayaran`;
/*!50001 DROP VIEW IF EXISTS `vw_rekap_pembayaran`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vw_rekap_pembayaran` AS SELECT
 1 AS `id`,
  1 AS `tenant_id`,
  1 AS `pemesanan_id`,
  1 AS `nomor_pemesanan`,
  1 AS `nama_klien`,
  1 AS `kode_pembayaran`,
  1 AS `jenis_pembayaran`,
  1 AS `jumlah`,
  1 AS `tanggal_bayar`,
  1 AS `metode_pembayaran`,
  1 AS `status_pembayaran`,
  1 AS `verified_at`,
  1 AS `created_at` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vw_rekap_pemesanan`
--

DROP TABLE IF EXISTS `vw_rekap_pemesanan`;
/*!50001 DROP VIEW IF EXISTS `vw_rekap_pemesanan`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vw_rekap_pemesanan` AS SELECT
 1 AS `id`,
  1 AS `tenant_id`,
  1 AS `nama_perusahaan`,
  1 AS `nomor_pemesanan`,
  1 AS `klien_id`,
  1 AS `nama_klien`,
  1 AS `paket_wo_id`,
  1 AS `nama_paket`,
  1 AS `tanggal_acara`,
  1 AS `lokasi_acara`,
  1 AS `jumlah_tamu`,
  1 AS `total_harga`,
  1 AS `total_dibayar`,
  1 AS `sisa_tagihan`,
  1 AS `status_pemesanan`,
  1 AS `created_at` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vw_rekap_pendapatan_tenant`
--

DROP TABLE IF EXISTS `vw_rekap_pendapatan_tenant`;
/*!50001 DROP VIEW IF EXISTS `vw_rekap_pendapatan_tenant`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vw_rekap_pendapatan_tenant` AS SELECT
 1 AS `tenant_id`,
  1 AS `nama_perusahaan`,
  1 AS `periode_bulan`,
  1 AS `jumlah_transaksi`,
  1 AS `total_pendapatan` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vw_rekap_pengeluaran`
--

DROP TABLE IF EXISTS `vw_rekap_pengeluaran`;
/*!50001 DROP VIEW IF EXISTS `vw_rekap_pengeluaran`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vw_rekap_pengeluaran` AS SELECT
 1 AS `id`,
  1 AS `tenant_id`,
  1 AS `anggaran_id`,
  1 AS `acara_id`,
  1 AS `nama_acara`,
  1 AS `kategori_pengeluaran`,
  1 AS `nama_vendor`,
  1 AS `deskripsi`,
  1 AS `jumlah`,
  1 AS `tanggal_pengeluaran` */;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'wedplan_db'
--

--
-- Dumping routines for database 'wedplan_db'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_sisa_pembayaran` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_sisa_pembayaran`(p_tenant_id BIGINT UNSIGNED, p_pemesanan_id BIGINT UNSIGNED) RETURNS decimal(15,2)
    READS SQL DATA
    DETERMINISTIC
BEGIN
        DECLARE v_tagihan DECIMAL(15,2) DEFAULT 0.00;
        DECLARE v_terbayar DECIMAL(15,2) DEFAULT 0.00;

        SELECT COALESCE(total_harga, 0.00)
        INTO v_tagihan
        FROM pemesanan
        WHERE tenant_id = p_tenant_id
          AND id = p_pemesanan_id
        LIMIT 1;

        SET v_terbayar = fn_total_pembayaran(p_tenant_id, p_pemesanan_id);

        RETURN GREATEST(0.00, COALESCE(v_tagihan, 0.00) - COALESCE(v_terbayar, 0.00));
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_total_biaya_pemesanan` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_total_biaya_pemesanan`(p_tenant_id BIGINT UNSIGNED, p_pemesanan_id BIGINT UNSIGNED) RETURNS decimal(15,2)
    READS SQL DATA
    DETERMINISTIC
BEGIN
        DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;

        SELECT COALESCE(SUM(subtotal), 0.00)
        INTO v_total
        FROM detail_pemesanan
        WHERE tenant_id = p_tenant_id
          AND pemesanan_id = p_pemesanan_id;

        IF v_total = 0.00 THEN
            SELECT COALESCE(p.harga, 0.00)
            INTO v_total
            FROM pemesanan pm
            JOIN paket_wo p ON p.id = pm.paket_wo_id AND p.tenant_id = pm.tenant_id
            WHERE pm.tenant_id = p_tenant_id
              AND pm.id = p_pemesanan_id
            LIMIT 1;
        END IF;

        RETURN COALESCE(v_total, 0.00);
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_total_pembayaran` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_total_pembayaran`(p_tenant_id BIGINT UNSIGNED, p_pemesanan_id BIGINT UNSIGNED) RETURNS decimal(15,2)
    READS SQL DATA
    DETERMINISTIC
BEGIN
        DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;

        SELECT COALESCE(SUM(jumlah), 0.00)
        INTO v_total
        FROM pembayaran
        WHERE tenant_id = p_tenant_id
          AND pemesanan_id = p_pemesanan_id
          AND status_pembayaran IN ('Sebagian Dibayar', 'Lunas');

        RETURN COALESCE(v_total, 0.00);
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP FUNCTION IF EXISTS `fn_total_pengeluaran_acara` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_total_pengeluaran_acara`(p_tenant_id BIGINT UNSIGNED, p_acara_id BIGINT UNSIGNED) RETURNS decimal(15,2)
    READS SQL DATA
    DETERMINISTIC
BEGIN
        DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;

        SELECT COALESCE(SUM(pg.jumlah), 0.00)
        INTO v_total
        FROM pengeluaran pg
        JOIN anggaran a ON a.id = pg.anggaran_id AND a.tenant_id = pg.tenant_id
        WHERE pg.tenant_id = p_tenant_id
          AND a.acara_id = p_acara_id;

        RETURN COALESCE(v_total, 0.00);
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_hitung_total_transaksi` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_hitung_total_transaksi`(
        IN p_tenant_id BIGINT UNSIGNED,
        IN p_pemesanan_id BIGINT UNSIGNED
    )
BEGIN
        DECLARE v_total DECIMAL(15,2) DEFAULT 0.00;
        SET v_total = fn_total_biaya_pemesanan(p_tenant_id, p_pemesanan_id);

        UPDATE pemesanan
        SET total_harga = v_total,
            updated_at = NOW()
        WHERE tenant_id = p_tenant_id
          AND id = p_pemesanan_id;
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_proses_pembayaran` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_proses_pembayaran`(
        IN p_tenant_id BIGINT UNSIGNED,
        IN p_pembayaran_id BIGINT UNSIGNED,
        IN p_keputusan VARCHAR(30),
        IN p_verified_by BIGINT UNSIGNED,
        IN p_catatan TEXT
    )
BEGIN
        DECLARE v_pemesanan_id BIGINT UNSIGNED;
        DECLARE v_sisa DECIMAL(15,2) DEFAULT 0.00;
        DECLARE v_status_akhir VARCHAR(40);

        SELECT pemesanan_id
        INTO v_pemesanan_id
        FROM pembayaran
        WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id
        LIMIT 1;

        IF v_pemesanan_id IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data pembayaran tidak ditemukan pada tenant ini';
        END IF;

        SET @wedplan_actor_id = p_verified_by;

        IF p_keputusan = 'ditolak' THEN
            UPDATE pembayaran
            SET status_pembayaran = 'Ditolak',
                verified_by = p_verified_by,
                verified_at = NOW(),
                catatan_verifikasi = p_catatan,
                updated_at = NOW()
            WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id;
        ELSE
            UPDATE pembayaran
            SET status_pembayaran = 'Sebagian Dibayar',
                verified_by = p_verified_by,
                verified_at = NOW(),
                catatan_verifikasi = p_catatan,
                updated_at = NOW()
            WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id;

            SET v_sisa = fn_sisa_pembayaran(p_tenant_id, v_pemesanan_id);
            IF v_sisa <= 0.00 THEN
                SET v_status_akhir = 'Lunas';
            ELSE
                SET v_status_akhir = 'Sebagian Dibayar';
            END IF;

            IF v_status_akhir = 'Lunas' THEN
                UPDATE pembayaran
                SET status_pembayaran = 'Lunas',
                    updated_at = NOW()
                WHERE id = p_pembayaran_id AND tenant_id = p_tenant_id;
            END IF;
        END IF;
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_tambah_pemesanan` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_tambah_pemesanan`(
        IN p_tenant_id BIGINT UNSIGNED,
        IN p_klien_id BIGINT UNSIGNED,
        IN p_paket_wo_id BIGINT UNSIGNED,
        IN p_nomor_pemesanan VARCHAR(50),
        IN p_tanggal_acara DATE,
        IN p_lokasi_acara VARCHAR(255),
        IN p_jumlah_tamu INT UNSIGNED,
        IN p_catatan TEXT,
        IN p_actor_id BIGINT UNSIGNED,
        OUT p_pemesanan_id BIGINT UNSIGNED
    )
BEGIN
        DECLARE v_nama_paket VARCHAR(150);
        DECLARE v_harga_paket DECIMAL(15,2);
        DECLARE v_klien_exists INT DEFAULT 0;

        SELECT COUNT(*) INTO v_klien_exists
        FROM klien
        WHERE id = p_klien_id AND tenant_id = p_tenant_id;

        IF v_klien_exists = 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Klien tidak ditemukan pada tenant ini';
        END IF;

        SELECT nama_paket, harga
        INTO v_nama_paket, v_harga_paket
        FROM paket_wo
        WHERE id = p_paket_wo_id AND tenant_id = p_tenant_id
        LIMIT 1;

        IF v_nama_paket IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paket pernikahan tidak ditemukan pada tenant ini';
        END IF;

        SET @wedplan_actor_id = p_actor_id;

        INSERT INTO pemesanan (
            tenant_id, nomor_pemesanan, klien_id, paket_wo_id,
            tanggal_acara, lokasi_acara, jumlah_tamu, catatan,
            total_harga, status_pemesanan, created_at, updated_at
        ) VALUES (
            p_tenant_id, p_nomor_pemesanan, p_klien_id, p_paket_wo_id,
            p_tanggal_acara, p_lokasi_acara, p_jumlah_tamu, p_catatan,
            v_harga_paket, 'Menunggu Konfirmasi', NOW(), NOW()
        );

        SET p_pemesanan_id = LAST_INSERT_ID();

        INSERT INTO detail_pemesanan (
            tenant_id, pemesanan_id, vendor_id, nama_item, tipe_item,
            qty, harga_satuan, subtotal, catatan, created_at, updated_at
        ) VALUES (
            p_tenant_id, p_pemesanan_id, NULL, v_nama_paket, 'paket',
            1, v_harga_paket, v_harga_paket, 'Paket utama pernikahan', NOW(), NOW()
        );

        CALL sp_hitung_total_transaksi(p_tenant_id, p_pemesanan_id);
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_update_status_pemesanan` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_update_status_pemesanan`(
        IN p_tenant_id BIGINT UNSIGNED,
        IN p_pemesanan_id BIGINT UNSIGNED,
        IN p_status_baru VARCHAR(50),
        IN p_actor_id BIGINT UNSIGNED,
        IN p_catatan TEXT
    )
BEGIN
        SET @wedplan_actor_id = p_actor_id;
        SET @wedplan_status_note = p_catatan;

        UPDATE pemesanan
        SET status_pemesanan = p_status_baru,
            updated_at = NOW()
        WHERE tenant_id = p_tenant_id
          AND id = p_pemesanan_id;

        SET @wedplan_status_note = NULL;
    END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Current Database: `wedplan_db`
--

USE `wedplan_db`;

--
-- Final view structure for view `vw_rekap_acara`
--

/*!50001 DROP VIEW IF EXISTS `vw_rekap_acara`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_rekap_acara` AS select `ac`.`id` AS `id`,`ac`.`tenant_id` AS `tenant_id`,`ac`.`pemesanan_id` AS `pemesanan_id`,`pm`.`nomor_pemesanan` AS `nomor_pemesanan`,`k`.`nama` AS `nama_klien`,`ac`.`nama_acara` AS `nama_acara`,`ac`.`tanggal_acara` AS `tanggal_acara`,`ac`.`waktu_mulai` AS `waktu_mulai`,`ac`.`waktu_selesai` AS `waktu_selesai`,`ac`.`lokasi` AS `lokasi`,`ac`.`status_acara` AS `status_acara`,coalesce(`ag`.`total_anggaran`,0.00) AS `pagu_anggaran`,`fn_total_pengeluaran_acara`(`ac`.`tenant_id`,`ac`.`id`) AS `total_pengeluaran`,coalesce(`ag`.`total_anggaran`,0.00) - `fn_total_pengeluaran_acara`(`ac`.`tenant_id`,`ac`.`id`) AS `sisa_anggaran`,(select count(0) from `rundown_acara` `r` where `r`.`acara_id` = `ac`.`id` and `r`.`tenant_id` = `ac`.`tenant_id`) AS `total_rundown`,(select count(0) from `rundown_acara` `r` where `r`.`acara_id` = `ac`.`id` and `r`.`tenant_id` = `ac`.`tenant_id` and `r`.`progres` = 'selesai') AS `rundown_selesai` from (((`acara` `ac` join `pemesanan` `pm` on(`pm`.`id` = `ac`.`pemesanan_id` and `pm`.`tenant_id` = `ac`.`tenant_id`)) join `klien` `k` on(`k`.`id` = `pm`.`klien_id` and `k`.`tenant_id` = `pm`.`tenant_id`)) left join `anggaran` `ag` on(`ag`.`acara_id` = `ac`.`id` and `ag`.`tenant_id` = `ac`.`tenant_id`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_rekap_pembayaran`
--

/*!50001 DROP VIEW IF EXISTS `vw_rekap_pembayaran`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_rekap_pembayaran` AS select `pb`.`id` AS `id`,`pb`.`tenant_id` AS `tenant_id`,`pb`.`pemesanan_id` AS `pemesanan_id`,`pm`.`nomor_pemesanan` AS `nomor_pemesanan`,`k`.`nama` AS `nama_klien`,`pb`.`kode_pembayaran` AS `kode_pembayaran`,`pb`.`jenis_pembayaran` AS `jenis_pembayaran`,`pb`.`jumlah` AS `jumlah`,`pb`.`tanggal_bayar` AS `tanggal_bayar`,`pb`.`metode_pembayaran` AS `metode_pembayaran`,`pb`.`status_pembayaran` AS `status_pembayaran`,`pb`.`verified_at` AS `verified_at`,`pb`.`created_at` AS `created_at` from ((`pembayaran` `pb` join `pemesanan` `pm` on(`pm`.`id` = `pb`.`pemesanan_id` and `pm`.`tenant_id` = `pb`.`tenant_id`)) join `klien` `k` on(`k`.`id` = `pm`.`klien_id` and `k`.`tenant_id` = `pm`.`tenant_id`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_rekap_pemesanan`
--

/*!50001 DROP VIEW IF EXISTS `vw_rekap_pemesanan`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_rekap_pemesanan` AS select `pm`.`id` AS `id`,`pm`.`tenant_id` AS `tenant_id`,`t`.`nama_perusahaan` AS `nama_perusahaan`,`pm`.`nomor_pemesanan` AS `nomor_pemesanan`,`pm`.`klien_id` AS `klien_id`,`k`.`nama` AS `nama_klien`,`pm`.`paket_wo_id` AS `paket_wo_id`,`pk`.`nama_paket` AS `nama_paket`,`pm`.`tanggal_acara` AS `tanggal_acara`,`pm`.`lokasi_acara` AS `lokasi_acara`,`pm`.`jumlah_tamu` AS `jumlah_tamu`,`pm`.`total_harga` AS `total_harga`,`fn_total_pembayaran`(`pm`.`tenant_id`,`pm`.`id`) AS `total_dibayar`,`fn_sisa_pembayaran`(`pm`.`tenant_id`,`pm`.`id`) AS `sisa_tagihan`,`pm`.`status_pemesanan` AS `status_pemesanan`,`pm`.`created_at` AS `created_at` from (((`pemesanan` `pm` join `tenants` `t` on(`t`.`id` = `pm`.`tenant_id`)) join `klien` `k` on(`k`.`id` = `pm`.`klien_id` and `k`.`tenant_id` = `pm`.`tenant_id`)) join `paket_wo` `pk` on(`pk`.`id` = `pm`.`paket_wo_id` and `pk`.`tenant_id` = `pm`.`tenant_id`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_rekap_pendapatan_tenant`
--

/*!50001 DROP VIEW IF EXISTS `vw_rekap_pendapatan_tenant`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_rekap_pendapatan_tenant` AS select `pb`.`tenant_id` AS `tenant_id`,`t`.`nama_perusahaan` AS `nama_perusahaan`,date_format(coalesce(`pb`.`tanggal_bayar`,cast(`pb`.`created_at` as date)),'%Y-%m') AS `periode_bulan`,count(`pb`.`id`) AS `jumlah_transaksi`,coalesce(sum(`pb`.`jumlah`),0.00) AS `total_pendapatan` from (`pembayaran` `pb` join `tenants` `t` on(`t`.`id` = `pb`.`tenant_id`)) where `pb`.`status_pembayaran` in ('Sebagian Dibayar','Lunas') group by `pb`.`tenant_id`,`t`.`nama_perusahaan`,date_format(coalesce(`pb`.`tanggal_bayar`,cast(`pb`.`created_at` as date)),'%Y-%m') */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_rekap_pengeluaran`
--

/*!50001 DROP VIEW IF EXISTS `vw_rekap_pengeluaran`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_rekap_pengeluaran` AS select `pg`.`id` AS `id`,`pg`.`tenant_id` AS `tenant_id`,`pg`.`anggaran_id` AS `anggaran_id`,`a`.`acara_id` AS `acara_id`,`ac`.`nama_acara` AS `nama_acara`,`kp`.`nama_kategori` AS `kategori_pengeluaran`,`v`.`nama_vendor` AS `nama_vendor`,`pg`.`deskripsi` AS `deskripsi`,`pg`.`jumlah` AS `jumlah`,`pg`.`tanggal_pengeluaran` AS `tanggal_pengeluaran` from ((((`pengeluaran` `pg` join `anggaran` `a` on(`a`.`id` = `pg`.`anggaran_id` and `a`.`tenant_id` = `pg`.`tenant_id`)) join `acara` `ac` on(`ac`.`id` = `a`.`acara_id` and `ac`.`tenant_id` = `a`.`tenant_id`)) join `kategori_pengeluaran` `kp` on(`kp`.`id` = `pg`.`kategori_pengeluaran_id` and `kp`.`tenant_id` = `pg`.`tenant_id`)) left join `vendor` `v` on(`v`.`id` = `pg`.`vendor_id` and `v`.`tenant_id` = `pg`.`tenant_id`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 13:35:42
