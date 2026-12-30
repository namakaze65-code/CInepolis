-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: project_pajriah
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
-- Current Database: `project_pajriah`
--

/*!40000 DROP DATABASE IF EXISTS `project_pajriah`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `project_pajriah` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `project_pajriah`;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `detail_fnb`
--

DROP TABLE IF EXISTS `detail_fnb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_fnb` (
  `id_detail_fnb` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint unsigned NOT NULL,
  `id_fnb` bigint unsigned NOT NULL,
  `qty` smallint unsigned NOT NULL,
  `harga_satuan` int unsigned NOT NULL,
  `subtotal` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail_fnb`),
  KEY `detail_fnb_id_transaksi_foreign` (`id_transaksi`),
  KEY `detail_fnb_id_fnb_foreign` (`id_fnb`),
  CONSTRAINT `detail_fnb_id_fnb_foreign` FOREIGN KEY (`id_fnb`) REFERENCES `master_fnb` (`id_fnb`) ON DELETE RESTRICT,
  CONSTRAINT `detail_fnb_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi_tiket` (`id_transaksi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_fnb`
--

LOCK TABLES `detail_fnb` WRITE;
/*!40000 ALTER TABLE `detail_fnb` DISABLE KEYS */;
INSERT INTO `detail_fnb` VALUES (1,1,1,1,75000,75000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,2,2,1,45000,45000,'2026-12-29 08:44:52','2026-12-29 08:44:52');
/*!40000 ALTER TABLE `detail_fnb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_tiket`
--

DROP TABLE IF EXISTS `detail_tiket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_tiket` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint unsigned NOT NULL,
  `id_jadwal` bigint unsigned NOT NULL,
  `id_kursi` bigint unsigned NOT NULL,
  `harga_tiket` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `detail_tiket_id_transaksi_foreign` (`id_transaksi`),
  KEY `detail_tiket_id_jadwal_foreign` (`id_jadwal`),
  KEY `detail_tiket_id_kursi_foreign` (`id_kursi`),
  CONSTRAINT `detail_tiket_id_jadwal_foreign` FOREIGN KEY (`id_jadwal`) REFERENCES `master_jadwal_tayang` (`id_jadwal`) ON DELETE RESTRICT,
  CONSTRAINT `detail_tiket_id_kursi_foreign` FOREIGN KEY (`id_kursi`) REFERENCES `master_kursi` (`id_kursi`) ON DELETE RESTRICT,
  CONSTRAINT `detail_tiket_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi_tiket` (`id_transaksi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_tiket`
--

LOCK TABLES `detail_tiket` WRITE;
/*!40000 ALTER TABLE `detail_tiket` DISABLE KEYS */;
INSERT INTO `detail_tiket` VALUES (1,1,2,60,45000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,1,2,61,45000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,2,5,134,125000,'2026-12-29 08:44:52','2026-12-29 08:44:52'),(4,2,5,135,125000,'2026-12-29 08:44:52','2026-12-29 08:44:52'),(5,3,1,27,45000,'2026-12-29 08:44:52','2026-12-29 08:44:52'),(6,3,1,28,45000,'2026-12-29 08:44:52','2026-12-29 08:44:52');
/*!40000 ALTER TABLE `detail_tiket` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
  `attempts` tinyint unsigned NOT NULL,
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
-- Table structure for table `master_bioskop`
--

DROP TABLE IF EXISTS `master_bioskop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_bioskop` (
  `id_bioskop` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_bioskop` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_bioskop`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_bioskop`
--

LOCK TABLES `master_bioskop` WRITE;
/*!40000 ALTER TABLE `master_bioskop` DISABLE KEYS */;
INSERT INTO `master_bioskop` VALUES (1,'Cinépolis Grand Mall','Jl. Jenderal Sudirman No. 18, Lantai 4','Jakarta','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'Cinépolis Paris Van Java','Jl. Sukajadi No. 131-139, Sky Level','Bandung','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,'Cinépolis Tunjungan Plaza','Jl. Basuki Rachmat No. 8-12','Surabaya','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_bioskop` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_film`
--

DROP TABLE IF EXISTS `master_film`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_film` (
  `id_film` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_genre` bigint unsigned NOT NULL,
  `judul_film` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `durasi` smallint unsigned NOT NULL DEFAULT '120',
  `rating_usia` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'R13+',
  `sinopsis` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `poster` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_film`),
  KEY `master_film_id_genre_foreign` (`id_genre`),
  CONSTRAINT `master_film_id_genre_foreign` FOREIGN KEY (`id_genre`) REFERENCES `master_genre` (`id_genre`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_film`
--

LOCK TABLES `master_film` WRITE;
/*!40000 ALTER TABLE `master_film` DISABLE KEYS */;
INSERT INTO `master_film` VALUES (1,2,'Interstellar: Beyond Horizon',164,'R13+','Tim penjelajah luar angkasa menembus lubang cacing baru demi menemukan planet layak huni bagi umat manusia.','https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=500&q=80','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,1,'Shadow of Nusantara',132,'D17+','Mantan agen intelijen harus menggagalkan sindikat siber internasional sebelum jaringan vital nasional lumpuh.','https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=500&q=80','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,3,'Melody in Autumn',118,'SU','Kisah hangat dua musisi muda yang dipertemukan dalam sebuah konser musim gugur terakhir.','https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=500&q=80','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,4,'Misteri Rumah Tua',110,'D17+','Sebuah keluarga yang pindah ke rumah peninggalan kolonial mulai mengalami kejadian misterius setiap tengah malam.','https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=500&q=80','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,5,'Skybound Guardians',105,'SU','Petualangan penuh keajaiban dua bersaudara penunggang awan yang melindungi pulau terapung.','https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=500&q=80','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_film` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_fnb`
--

DROP TABLE IF EXISTS `master_fnb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_fnb` (
  `id_fnb` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_item` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Paket Combo',
  `harga` int unsigned NOT NULL,
  `stok` int unsigned NOT NULL DEFAULT '50',
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_fnb`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_fnb`
--

LOCK TABLES `master_fnb` WRITE;
/*!40000 ALTER TABLE `master_fnb` DISABLE KEYS */;
INSERT INTO `master_fnb` VALUES (1,'Combo Cinépolis Couple','Paket Combo',75000,100,'1 Popcorn Caramel Jumbo + 2 Soft Drink / Iced Tea Large','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'Combo Solo Hemat','Paket Combo',45000,100,'1 Popcorn Salted Medium + 1 Iced Lemon Tea Regular','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,'Popcorn Caramel Large','Popcorn',42000,80,'Popcorn karamel hangat renyah ukuran besar','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,'Crispy Nachos Cheese','Snack',38000,60,'Tortilla chips gurih dengan saus keju cheddar hangat','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,'Iced Lemon Tea Jumbo','Minuman',25000,120,'Teh lemon segar dingin ukuran jumbo','2026-12-29 08:44:51','2026-12-29 08:44:51'),(6,'Air Mineral 600ml','Minuman',15000,150,'Air mineral dingin kemasan botol','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_fnb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_genre`
--

DROP TABLE IF EXISTS `master_genre`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_genre` (
  `id_genre` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_genre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_genre`),
  UNIQUE KEY `master_genre_nama_genre_unique` (`nama_genre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_genre`
--

LOCK TABLES `master_genre` WRITE;
/*!40000 ALTER TABLE `master_genre` DISABLE KEYS */;
INSERT INTO `master_genre` VALUES (1,'Action','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'Sci-Fi','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,'Drama','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,'Horror','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,'Animation','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_genre` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_harga_tiket`
--

DROP TABLE IF EXISTS `master_harga_tiket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_harga_tiket` (
  `id_harga` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jenis_hari` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Weekday',
  `jenis_studio` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Regular',
  `harga` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_harga`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_harga_tiket`
--

LOCK TABLES `master_harga_tiket` WRITE;
/*!40000 ALTER TABLE `master_harga_tiket` DISABLE KEYS */;
INSERT INTO `master_harga_tiket` VALUES (1,'Weekday','Regular',45000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'Weekend','Regular',55000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,'Weekday','Macro XE',65000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,'Weekend','Macro XE',75000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,'Weekday','VIP/Luxe',125000,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(6,'Weekend','VIP/Luxe',150000,'2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_harga_tiket` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_jadwal_tayang`
--

DROP TABLE IF EXISTS `master_jadwal_tayang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_jadwal_tayang` (
  `id_jadwal` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_film` bigint unsigned NOT NULL,
  `id_studio` bigint unsigned NOT NULL,
  `id_harga` bigint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jam_tayang` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `master_jadwal_tayang_id_film_foreign` (`id_film`),
  KEY `master_jadwal_tayang_id_studio_foreign` (`id_studio`),
  KEY `master_jadwal_tayang_id_harga_foreign` (`id_harga`),
  CONSTRAINT `master_jadwal_tayang_id_film_foreign` FOREIGN KEY (`id_film`) REFERENCES `master_film` (`id_film`) ON DELETE RESTRICT,
  CONSTRAINT `master_jadwal_tayang_id_harga_foreign` FOREIGN KEY (`id_harga`) REFERENCES `master_harga_tiket` (`id_harga`) ON DELETE RESTRICT,
  CONSTRAINT `master_jadwal_tayang_id_studio_foreign` FOREIGN KEY (`id_studio`) REFERENCES `master_studio` (`id_studio`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_jadwal_tayang`
--

LOCK TABLES `master_jadwal_tayang` WRITE;
/*!40000 ALTER TABLE `master_jadwal_tayang` DISABLE KEYS */;
INSERT INTO `master_jadwal_tayang` VALUES (1,1,1,1,'2026-12-29','13:00:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,2,2,1,'2026-12-29','15:30:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,1,2,2,'2026-12-29','19:00:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,1,3,3,'2026-12-29','16:15:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,2,4,5,'2026-12-29','19:30:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(6,1,5,6,'2026-12-30','20:00:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(7,3,6,1,'2026-12-29','14:00:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(8,4,7,3,'2026-12-29','18:45:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(9,3,8,5,'2026-12-29','20:15:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(10,5,9,1,'2026-12-30','13:30:00','2026-12-29 08:44:51','2026-12-29 08:44:51'),(11,4,11,5,'2026-12-30','19:45:00','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_jadwal_tayang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_kursi`
--

DROP TABLE IF EXISTS `master_kursi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_kursi` (
  `id_kursi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_studio` bigint unsigned NOT NULL,
  `baris` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_kursi` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_kursi`),
  UNIQUE KEY `master_kursi_id_studio_nomor_kursi_unique` (`id_studio`,`nomor_kursi`),
  CONSTRAINT `master_kursi_id_studio_foreign` FOREIGN KEY (`id_studio`) REFERENCES `master_studio` (`id_studio`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=353 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_kursi`
--

LOCK TABLES `master_kursi` WRITE;
/*!40000 ALTER TABLE `master_kursi` DISABLE KEYS */;
INSERT INTO `master_kursi` VALUES (1,1,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,1,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,1,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,1,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,1,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(6,1,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(7,1,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(8,1,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(9,1,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(10,1,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(11,1,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(12,1,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(13,1,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(14,1,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(15,1,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(16,1,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(17,1,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(18,1,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(19,1,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(20,1,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(21,1,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(22,1,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(23,1,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(24,1,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(25,1,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(26,1,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(27,1,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(28,1,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(29,1,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(30,1,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(31,1,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(32,1,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(33,1,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(34,1,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(35,1,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(36,1,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(37,1,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(38,1,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(39,1,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(40,1,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(41,2,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(42,2,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(43,2,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(44,2,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(45,2,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(46,2,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(47,2,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(48,2,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(49,2,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(50,2,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(51,2,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(52,2,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(53,2,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(54,2,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(55,2,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(56,2,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(57,2,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(58,2,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(59,2,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(60,2,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(61,2,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(62,2,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(63,2,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(64,2,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(65,2,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(66,2,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(67,2,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(68,2,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(69,2,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(70,2,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(71,2,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(72,2,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(73,2,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(74,2,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(75,2,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(76,2,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(77,2,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(78,2,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(79,2,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(80,2,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(81,3,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(82,3,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(83,3,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(84,3,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(85,3,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(86,3,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(87,3,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(88,3,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(89,3,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(90,3,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(91,3,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(92,3,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(93,3,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(94,3,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(95,3,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(96,3,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(97,3,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(98,3,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(99,3,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(100,3,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(101,3,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(102,3,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(103,3,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(104,3,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(105,3,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(106,3,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(107,3,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(108,3,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(109,3,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(110,3,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(111,3,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(112,3,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(113,3,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(114,3,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(115,3,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(116,3,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(117,3,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(118,3,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(119,3,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(120,3,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(121,3,'F','F1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(122,3,'F','F2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(123,3,'F','F3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(124,3,'F','F4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(125,3,'F','F5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(126,3,'F','F6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(127,3,'F','F7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(128,3,'F','F8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(129,4,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(130,4,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(131,4,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(132,4,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(133,4,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(134,4,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(135,4,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(136,4,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(137,4,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(138,4,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(139,4,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(140,4,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(141,4,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(142,4,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(143,4,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(144,4,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(145,5,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(146,5,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(147,5,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(148,5,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(149,5,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(150,5,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(151,5,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(152,5,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(153,5,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(154,5,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(155,5,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(156,5,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(157,5,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(158,5,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(159,5,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(160,5,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(161,6,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(162,6,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(163,6,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(164,6,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(165,6,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(166,6,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(167,6,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(168,6,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(169,6,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(170,6,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(171,6,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(172,6,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(173,6,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(174,6,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(175,6,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(176,6,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(177,6,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(178,6,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(179,6,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(180,6,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(181,6,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(182,6,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(183,6,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(184,6,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(185,6,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(186,6,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(187,6,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(188,6,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(189,6,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(190,6,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(191,6,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(192,6,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(193,6,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(194,6,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(195,6,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(196,6,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(197,6,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(198,6,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(199,6,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(200,6,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(201,7,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(202,7,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(203,7,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(204,7,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(205,7,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(206,7,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(207,7,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(208,7,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(209,7,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(210,7,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(211,7,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(212,7,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(213,7,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(214,7,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(215,7,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(216,7,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(217,7,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(218,7,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(219,7,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(220,7,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(221,7,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(222,7,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(223,7,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(224,7,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(225,7,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(226,7,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(227,7,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(228,7,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(229,7,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(230,7,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(231,7,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(232,7,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(233,7,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(234,7,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(235,7,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(236,7,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(237,7,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(238,7,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(239,7,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(240,7,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(241,8,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(242,8,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(243,8,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(244,8,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(245,8,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(246,8,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(247,8,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(248,8,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(249,8,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(250,8,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(251,8,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(252,8,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(253,8,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(254,8,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(255,8,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(256,8,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(257,9,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(258,9,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(259,9,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(260,9,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(261,9,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(262,9,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(263,9,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(264,9,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(265,9,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(266,9,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(267,9,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(268,9,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(269,9,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(270,9,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(271,9,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(272,9,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(273,9,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(274,9,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(275,9,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(276,9,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(277,9,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(278,9,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(279,9,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(280,9,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(281,9,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(282,9,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(283,9,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(284,9,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(285,9,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(286,9,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(287,9,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(288,9,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(289,9,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(290,9,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(291,9,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(292,9,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(293,9,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(294,9,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(295,9,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(296,9,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(297,10,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(298,10,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(299,10,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(300,10,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(301,10,'A','A5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(302,10,'A','A6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(303,10,'A','A7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(304,10,'A','A8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(305,10,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(306,10,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(307,10,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(308,10,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(309,10,'B','B5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(310,10,'B','B6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(311,10,'B','B7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(312,10,'B','B8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(313,10,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(314,10,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(315,10,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(316,10,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(317,10,'C','C5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(318,10,'C','C6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(319,10,'C','C7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(320,10,'C','C8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(321,10,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(322,10,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(323,10,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(324,10,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(325,10,'D','D5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(326,10,'D','D6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(327,10,'D','D7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(328,10,'D','D8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(329,10,'E','E1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(330,10,'E','E2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(331,10,'E','E3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(332,10,'E','E4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(333,10,'E','E5','2026-12-29 08:44:51','2026-12-29 08:44:51'),(334,10,'E','E6','2026-12-29 08:44:51','2026-12-29 08:44:51'),(335,10,'E','E7','2026-12-29 08:44:51','2026-12-29 08:44:51'),(336,10,'E','E8','2026-12-29 08:44:51','2026-12-29 08:44:51'),(337,11,'A','A1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(338,11,'A','A2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(339,11,'A','A3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(340,11,'A','A4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(341,11,'B','B1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(342,11,'B','B2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(343,11,'B','B3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(344,11,'B','B4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(345,11,'C','C1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(346,11,'C','C2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(347,11,'C','C3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(348,11,'C','C4','2026-12-29 08:44:51','2026-12-29 08:44:51'),(349,11,'D','D1','2026-12-29 08:44:51','2026-12-29 08:44:51'),(350,11,'D','D2','2026-12-29 08:44:51','2026-12-29 08:44:51'),(351,11,'D','D3','2026-12-29 08:44:51','2026-12-29 08:44:51'),(352,11,'D','D4','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_kursi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_metode_pembayaran`
--

DROP TABLE IF EXISTS `master_metode_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_metode_pembayaran` (
  `id_pembayaran` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_metode` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `master_metode_pembayaran_nama_metode_unique` (`nama_metode`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_metode_pembayaran`
--

LOCK TABLES `master_metode_pembayaran` WRITE;
/*!40000 ALTER TABLE `master_metode_pembayaran` DISABLE KEYS */;
INSERT INTO `master_metode_pembayaran` VALUES (1,'Tunai di Kasir','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'QRIS','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,'Kartu Debit / Kredit','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,'Transfer Bank / VA','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,'Poin / Voucher Member','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_metode_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_promo`
--

DROP TABLE IF EXISTS `master_promo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_promo` (
  `id_promo` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_promo` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `diskon` tinyint unsigned NOT NULL,
  `periode_mulai` date NOT NULL,
  `periode_selesai` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_promo`),
  UNIQUE KEY `master_promo_kode_promo_unique` (`kode_promo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_promo`
--

LOCK TABLES `master_promo` WRITE;
/*!40000 ALTER TABLE `master_promo` DISABLE KEYS */;
INSERT INTO `master_promo` VALUES (1,'HEMAT10',10,'2026-12-24','2027-03-01','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'VIPSPECIAL20',20,'2026-12-24','2027-03-01','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,'WEEKEND15',15,'2026-12-27','2027-01-29','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_promo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_studio`
--

DROP TABLE IF EXISTS `master_studio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_studio` (
  `id_studio` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_bioskop` bigint unsigned NOT NULL,
  `nama_studio` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas` smallint unsigned NOT NULL DEFAULT '40',
  `jenis_studio` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Regular',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_studio`),
  KEY `master_studio_id_bioskop_foreign` (`id_bioskop`),
  CONSTRAINT `master_studio_id_bioskop_foreign` FOREIGN KEY (`id_bioskop`) REFERENCES `master_bioskop` (`id_bioskop`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_studio`
--

LOCK TABLES `master_studio` WRITE;
/*!40000 ALTER TABLE `master_studio` DISABLE KEYS */;
INSERT INTO `master_studio` VALUES (1,1,'Studio 1',40,'Regular','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,1,'Studio 2',40,'Regular','2026-12-29 08:44:51','2026-12-29 08:44:51'),(3,1,'Studio 3 (Macro XE)',48,'Macro XE','2026-12-29 08:44:51','2026-12-29 08:44:51'),(4,1,'Studio 4 (VIP/Luxe)',16,'VIP/Luxe','2026-12-29 08:44:51','2026-12-29 08:44:51'),(5,1,'Studio 5 (VIP/Luxe)',16,'VIP/Luxe','2026-12-29 08:44:51','2026-12-29 08:44:51'),(6,2,'Studio 1',40,'Regular','2026-12-29 08:44:51','2026-12-29 08:44:51'),(7,2,'Studio 2 (Macro XE)',40,'Macro XE','2026-12-29 08:44:51','2026-12-29 08:44:51'),(8,2,'Studio 3 (VIP/Luxe)',16,'VIP/Luxe','2026-12-29 08:44:51','2026-12-29 08:44:51'),(9,3,'Studio 1',40,'Regular','2026-12-29 08:44:51','2026-12-29 08:44:51'),(10,3,'Studio 2 (Macro XE)',40,'Macro XE','2026-12-29 08:44:51','2026-12-29 08:44:51'),(11,3,'Studio 3 (VIP/Luxe)',16,'VIP/Luxe','2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_studio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `master_user`
--

DROP TABLE IF EXISTS `master_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_user` (
  `id_user` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `master_user_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `master_user`
--

LOCK TABLES `master_user` WRITE;
/*!40000 ALTER TABLE `master_user` DISABLE KEYS */;
INSERT INTO `master_user` VALUES (1,'Admin Cinépolis','admin','$2y$12$teN5EWqI/r95oKc/3ezDY.eNp2M/lf8.YsA3wjd7NtP5FdV.BeHyC','Admin',NULL,'2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'Pajriah (Kasir Loket)','operator','$2y$12$zJurOSjIKGM3CxVrNFYXYuy4v/ciPi7Sx7qWEeWZur9bV2ycyFDcK','Operator',NULL,'2026-12-29 08:44:51','2026-12-29 08:44:51');
/*!40000 ALTER TABLE `master_user` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_29_000001_create_cinema_erd_tables',1),(5,'2026_12_30_000002_alter_master_film_poster_to_longtext',2);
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
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_bayar` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_transaksi` bigint unsigned NOT NULL,
  `id_pembayaran` bigint unsigned NOT NULL,
  `jumlah_bayar` int unsigned NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `referensi_bayar` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_bayar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_bayar`),
  KEY `pembayaran_id_transaksi_foreign` (`id_transaksi`),
  KEY `pembayaran_id_pembayaran_foreign` (`id_pembayaran`),
  CONSTRAINT `pembayaran_id_pembayaran_foreign` FOREIGN KEY (`id_pembayaran`) REFERENCES `master_metode_pembayaran` (`id_pembayaran`) ON DELETE RESTRICT,
  CONSTRAINT `pembayaran_id_transaksi_foreign` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi_tiket` (`id_transaksi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,2,148500,'2026-12-29 12:44:52','QRIS-882910','Lunas','2026-12-29 08:44:52','2026-12-29 08:44:52'),(2,2,3,236000,'2026-12-29 13:44:52','EDC-VIP-99210','Lunas','2026-12-29 08:44:52','2026-12-29 08:44:52'),(3,3,1,90000,NULL,'LOKET-PENDING','Pending','2026-12-29 08:44:52','2026-12-29 08:44:52');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('3rwmwLo9GW24nDzeaUEtzKQEtFPkmMqXDNi7pjLX',NULL,'103.136.59.111','curl/8.23.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkNSWEU1bHJUVDRyRlpUcGtMQVRRSnpJUHA2cWN1cUhFTmtCMlc2aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vYTM3OWNjZDM0MTc3OTJjOC0xMDMtMTM2LTU5LTExMS5zZXJ2ZW91c2VyY29udGVudC5jb20vbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798560489),('4lNvdM3nTWTDuBp08iaihRCZ6KKN2qma7a1iJFcW',1,'103.136.59.111','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiYmFra0IwNjJ2cXI2ZHZDckdGejUzb3V4SmphOTdOSWxKOG1YeGF6VCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjYxOiJodHRwczovL2EzNzljY2QzNDE3NzkyYzgtMTAzLTEzNi01OS0xMTEuc2VydmVvdXNlcmNvbnRlbnQuY29tIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjhlNjY0NzJkNTE1MzZkOTRhOTI1M2ZjN2Q3YTJjYjUxYzIwYjA3NTVmODk1MzQwODQ2Njk1MDA5M2RiNTM5ODciO30=',1798560656),('jKk1uA6gUGfrD5bLq9eJa2CJ6tO21VVo9KRDIpSy',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidEFGd2RGZkNsbWt1d2pKcE4zSjZJVHB1ME1WNzhtQWcwWHNVOGZjZiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9wcm9qZWN0LXBhanJpYWgudGVzdC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=',1798565928),('JRd8Wdw1pXIv2uvsN7bGJJqN0YndstErzEkwY48E',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.33.0','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZ3U4YjZYa2Z6Ym1XclphMDdnODFWYkplUnIwRjlSb3Bsb1M3amxBSiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjUzOiJodHRwOi8vcHJvamVjdC1wYWpyaWFoLnRlc3QvdHJhbnNha3NpL2Jvb2tpbmctcmVndWxlciI7czo1OiJyb3V0ZSI7czoxNzoidHJhbnNha3NpLnJlZ3VsZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI4ZTY2NDcyZDUxNTM2ZDk0YTkyNTNmYzdkN2EyY2I1MWMyMGIwNzU1Zjg5NTM0MDg0NjY5NTAwOTNkYjUzOTg3Ijt9',1798560701),('lTawobb19J7WG3nE3XaosIZ5XrfToEpc7ha1Tv91',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZ0NMMmtCMHR1UllBRGF4NDh1UVdTZmtNTnk3QjJpUm1CS0xBVU1zSSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQ5OiJodHRwOi8vcHJvamVjdC1wYWpyaWFoLnRlc3QvdHJhbnNha3NpL2Jvb2tpbmctdmlwIjtzOjU6InJvdXRlIjtzOjEzOiJ0cmFuc2Frc2kudmlwIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiOGU2NjQ3MmQ1MTUzNmQ5NGE5MjUzZmM3ZDdhMmNiNTFjMjBiMDc1NWY4OTUzNDA4NDY2OTUwMDkzZGI1Mzk4NyI7fQ==',1798560851),('O9IAUwY2dAlnhUc2Htz1pMGzYI0JftR4DUJrRV8e',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWRmWW9XTmpmMEYwUkpndno1MDB0dk1oNlh5dm9PdFN4Q1JCOE0zeSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9wcm9qZWN0LXBhanJpYWgudGVzdC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=',1798565877),('OEeQn84iVKwkXijNyBi83vEI3Wr7QvzY8Xs7oJh5',1,'38.248.19.161','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo2OntzOjY6Il90b2tlbiI7czo0MDoid0VTRWZIaGVXc0dUN1pnSUtyVms4ZnVzRnowV29uM1AwMERsMUF3MiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjc0OiJodHRwczovL2EzNzljY2QzNDE3NzkyYzgtMTAzLTEzNi01OS0xMTEuc2VydmVvdXNlcmNvbnRlbnQuY29tL21hc3Rlci9rdXJzaSI7czo1OiJyb3V0ZSI7czoxODoibWFzdGVyLmt1cnNpLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiOGU2NjQ3MmQ1MTUzNmQ5NGE5MjUzZmM3ZDdhMmNiNTFjMjBiMDc1NWY4OTUzNDA4NDY2OTUwMDkzZGI1Mzk4NyI7fQ==',1798560906),('og6VGcJkOURvXu6r9LJ7o15rPphWSio61Q2o8qzW',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0FtVHJ0NGZmY0VyMlExQVpyNXlTOWZhNlYzVElGN3ZxbklaS21BZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9wcm9qZWN0LXBhanJpYWgudGVzdC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1798565591),('SahCbqAYqI3dUF2NRFJ94pyAifuZFjCKNHcUxQjf',NULL,'103.136.59.111','WhatsApp/2.23.20.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiN1ZaeGtwWHBTUGVZazB2RjR1c3BuUThFNW1henE2VTlDdTl4ZGJicCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vYTM3OWNjZDM0MTc3OTJjOC0xMDMtMTM2LTU5LTExMS5zZXJ2ZW91c2VyY29udGVudC5jb20vbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1798560642),('uUIVNGqvB4x32WUbfWkqpeVFioCgzmxTpp7gHvl2',NULL,'103.136.59.111','WhatsApp/2.23.20.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoicnFnWnJoNlpQRTdiZVdwWUw0Qnp3bVJrUHg2bTlBaFBWZVZHTGp5UiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo2MToiaHR0cHM6Ly9hMzc5Y2NkMzQxNzc5MmM4LTEwMy0xMzYtNTktMTExLnNlcnZlb3VzZXJjb250ZW50LmNvbSI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjYxOiJodHRwczovL2EzNzljY2QzNDE3NzkyYzgtMTAzLTEzNi01OS0xMTEuc2VydmVvdXNlcmNvbnRlbnQuY29tIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1798560641),('ZWa9JcM5IMd4MJrRbi2FPMIaxxjA4qFwjm5mLCmc',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoicjJsZERZS1ZZZFdTdXhLZ2tpRlZUNWJsQms1RUpwRXlCcXJRbld5ViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9wcm9qZWN0LXBhanJpYWgudGVzdC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1798565588);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi_tiket`
--

DROP TABLE IF EXISTS `transaksi_tiket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaksi_tiket` (
  `id_transaksi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_user` bigint unsigned NOT NULL,
  `id_promo` bigint unsigned DEFAULT NULL,
  `nama_pelanggan` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp_pelanggan` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `jenis_booking` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Regular',
  `tipe_vip` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `layanan_vip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal_tiket` int unsigned NOT NULL DEFAULT '0',
  `subtotal_fnb` int unsigned NOT NULL DEFAULT '0',
  `subtotal` int unsigned NOT NULL DEFAULT '0',
  `persen_diskon` tinyint unsigned NOT NULL DEFAULT '0',
  `nominal_diskon` int unsigned NOT NULL DEFAULT '0',
  `total_bayar` int unsigned NOT NULL DEFAULT '0',
  `uang_bayar` int unsigned NOT NULL DEFAULT '0',
  `kembalian` int unsigned NOT NULL DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lunas',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`),
  UNIQUE KEY `transaksi_tiket_kode_transaksi_unique` (`kode_transaksi`),
  KEY `transaksi_tiket_id_user_foreign` (`id_user`),
  KEY `transaksi_tiket_id_promo_foreign` (`id_promo`),
  CONSTRAINT `transaksi_tiket_id_promo_foreign` FOREIGN KEY (`id_promo`) REFERENCES `master_promo` (`id_promo`) ON DELETE SET NULL,
  CONSTRAINT `transaksi_tiket_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `master_user` (`id_user`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi_tiket`
--

LOCK TABLES `transaksi_tiket` WRITE;
/*!40000 ALTER TABLE `transaksi_tiket` DISABLE KEYS */;
INSERT INTO `transaksi_tiket` VALUES (1,'CNP-20261229-0001',1,1,'Budi Santoso','081234567801','2026-12-29 12:44:51','Regular',NULL,NULL,90000,75000,165000,10,16500,148500,148500,0,'Lunas','2026-12-29 08:44:51','2026-12-29 08:44:51'),(2,'VIP-20261229-0002',1,2,'Siti Nurhaliza','081398765432','2026-12-29 13:44:52','VIP/Luxe','Per Kursi VIP/Luxe','Welcome Drink, Priority Lounge, Selimut & Bantal Recliner',250000,45000,295000,20,59000,236000,236000,0,'Lunas','2026-12-29 08:44:52','2026-12-29 08:44:52'),(3,'CNP-20261229-0003',1,NULL,'Andi Pratama','085611223344','2026-12-29 14:59:52','Regular',NULL,NULL,90000,0,90000,0,0,90000,0,0,'Pending','2026-12-29 08:44:52','2026-12-29 08:44:52');
/*!40000 ALTER TABLE `transaksi_tiket` ENABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'project_pajriah'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30  0:39:06
