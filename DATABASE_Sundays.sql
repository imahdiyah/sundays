-- MySQL dump 10.13  Distrib 8.0.45, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sundays_sweet_bites
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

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
-- Table structure for table `detail_pesanan`
--

DROP TABLE IF EXISTS `detail_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `id_kue` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_pesanan` (`id_pesanan`),
  KEY `id_kue` (`id_kue`),
  CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_kue`) REFERENCES `produk_kue` (`id_kue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_pesanan`
--

LOCK TABLES `detail_pesanan` WRITE;
/*!40000 ALTER TABLE `detail_pesanan` DISABLE KEYS */;
/*!40000 ALTER TABLE `detail_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_produk`
--

DROP TABLE IF EXISTS `kategori_produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori_produk` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_produk`
--

LOCK TABLES `kategori_produk` WRITE;
/*!40000 ALTER TABLE `kategori_produk` DISABLE KEYS */;
INSERT INTO `kategori_produk` VALUES (1,'Ready Stock'),(2,'Pre Order');
/*!40000 ALTER TABLE `kategori_produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggan`
--

DROP TABLE IF EXISTS `pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_daftar` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pelanggan`),
  UNIQUE KEY `UQ_Pelanggan_Email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggan`
--

LOCK TABLES `pelanggan` WRITE;
/*!40000 ALTER TABLE `pelanggan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pelanggan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `tanggal_pembayaran` datetime DEFAULT NULL,
  `metode_pembayaran` enum('Cash','Transfer') NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `status_pembayaran` enum('Belum Lunas','Lunas') NOT NULL DEFAULT 'Belum Lunas',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `id_pesanan` (`id_pesanan`),
  CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengiriman`
--

DROP TABLE IF EXISTS `pengiriman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengiriman` (
  `id_pengiriman` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `metode_pengambilan` enum('Delivery','Pickup') NOT NULL,
  `alamat_kirim` text DEFAULT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `jam_kirim` time DEFAULT NULL,
  PRIMARY KEY (`id_pengiriman`),
  UNIQUE KEY `id_pesanan` (`id_pesanan`),
  CONSTRAINT `pengiriman_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengiriman`
--

LOCK TABLES `pengiriman` WRITE;
/*!40000 ALTER TABLE `pengiriman` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengiriman` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal_pesanan` datetime DEFAULT current_timestamp(),
  `total_harga` int(11) NOT NULL DEFAULT 0,
  `status_pesanan` enum('Menunggu Pembayaran','Diproses','Dikirim','Selesai') NOT NULL DEFAULT 'Menunggu Pembayaran',
  PRIMARY KEY (`id_pesanan`),
  KEY `id_pelanggan` (`id_pelanggan`),
  CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk_kue`
--

DROP TABLE IF EXISTS `produk_kue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk_kue` (
  `id_kue` int(11) NOT NULL AUTO_INCREMENT,
  `id_kategori` int(11) NOT NULL,
  `nama_kue` varchar(100) NOT NULL,
  `jenis_kue` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `ukuran` varchar(30) DEFAULT NULL,
  `foto_kue` varchar(255) DEFAULT NULL,
  `tanggal_dibuat` date DEFAULT NULL,
  `tanggal_kadaluarsa` date DEFAULT NULL,
  PRIMARY KEY (`id_kue`),
  KEY `id_kategori` (`id_kategori`),
  CONSTRAINT `produk_kue_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_produk` (`id_kategori`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk_kue`
--

LOCK TABLES `produk_kue` WRITE;
/*!40000 ALTER TABLE `produk_kue` DISABLE KEYS */;
INSERT INTO `produk_kue` VALUES (1,1,'Original Medium Cookies','Medium Cookies',5000,50,'Cookies renyah klasik dengan rasa mentega yang kuat',NULL,'medium_original.jpg',NULL,NULL),(2,1,'Chocochip Medium Cookies','Medium Cookies',6000,40,'Cookies dengan taburan choco chip melimpah',NULL,'medium_chocochip.jpg',NULL,NULL),(3,1,'Red Velvet Medium Cookies','Medium Cookies',6000,35,'Cookies varian red velvet yang manis dan gurih',NULL,'medium_redvelvet.jpg',NULL,NULL),(4,1,'Double Choco Medium Cookies','Medium Cookies',7000,30,'Adonan cokelat hitam dengan isian choco chip',NULL,'medium_doublechoco.jpg',NULL,NULL),(5,1,'Cookies n Cream Medium Cookies','Medium Cookies',6000,45,'Perpaduan cookies manis dan remahan biskuit oreo',NULL,'medium_cookiescream.jpg',NULL,NULL),(6,1,'Nutella Big Cookies','Big Cookies',15000,20,'Cookies ukuran besar dengan lumeran selai Nutella asli',NULL,'big_nutella.jpg',NULL,NULL),(7,1,'Matcha Big Cookies','Big Cookies',17000,15,'Cookies matcha premium dengan cokelat putih',NULL,'big_matcha.jpg',NULL,NULL),(8,1,'Lotus Big Cookies','Big Cookies',17000,15,'Cookies besar dengan topping biskuit Lotus Biscoff',NULL,'big_lotus.jpg',NULL,NULL),(9,1,'Chococheese Big Cookies','Big Cookies',15000,25,'Perpaduan manisnya cokelat dan gurihnya keju premium',NULL,'big_chococheese.jpg',NULL,NULL),(10,1,'Red Velvet Cheese Big Cookies','Big Cookies',15000,20,'Cookies red velvet ukuran besar dengan filling cream cheese',NULL,'big_redvelvetcheese.jpg',NULL,NULL),(11,1,'Original Brownies','Brownies',15000,10,'Brownies panggang fudgy tekstur lembut di dalam',NULL,'brownies_original.jpg',NULL,NULL),(12,1,'Chocochip Brownies','Brownies',15000,10,'Brownies panggang dengan taburan choco chip premium',NULL,'brownies_chocochip.jpg',NULL,NULL),(13,1,'Red Velvet Brownies','Brownies',15000,8,'Brownies panggang varian red velvet yang cantik',NULL,'brownies_redvelvet.jpg',NULL,NULL),(14,1,'Double Choco Brownies','Brownies',15000,12,'Brownies super cokelat bagi para pencinta cokelat sejati',NULL,'brownies_doublechoco.jpg',NULL,NULL),(15,1,'Cookies n Cream Brownies','Brownies',15000,10,'Brownies dengan topping biskuit hitam krim putih',NULL,'brownies_cookiescream.jpg',NULL,NULL),(16,2,'Chocochip Birthday Cookie','Birthday Cookie',50000,999,'Kue ulang tahun berbentuk cookies raksasa rasa Chocochip',NULL,'birthday_chocochip.jpg',NULL,NULL),(17,2,'Chocolate Birthday Cookie','Birthday Cookie',50000,999,'Kue ulang tahun berbentuk cookies raksasa rasa Cokelat',NULL,'birthday_chocolate.jpg',NULL,NULL),(18,2,'Red Velvet Birthday Cookie','Birthday Cookie',50000,999,'Kue ulang tahun berbentuk cookies raksasa rasa Red Velvet',NULL,'birthday_redvelvet.jpg',NULL,NULL),(19,2,'Cookies n Cream Birthday Cookie','Birthday Cookie',50000,999,'Kue ulang tahun berbentuk cookies raksasa rasa Oreo',NULL,'birthday_cookiescream.jpg',NULL,NULL),(20,2,'Matcha Birthday Cookie','Birthday Cookie',60000,999,'Kue ulang tahun berbentuk cookies raksasa rasa Matcha',NULL,'birthday_matcha.jpg',NULL,NULL),(21,2,'Chocochip Cookie Jar','Cookie Jar',50000,999,'Mini cookies renyah rasa chocochip di dalam toples cantik',NULL,'jar_chocochip.jpg',NULL,NULL),(22,2,'Chocolate Cookie Jar','Cookie Jar',50000,999,'Mini cookies renyah rasa cokelat di dalam toples cantik',NULL,'jar_chocolate.jpg',NULL,NULL),(23,2,'Red Velvet Cookie Jar','Cookie Jar',50000,999,'Mini cookies renyah rasa red velvet di dalam toples cantik',NULL,'jar_redvelvet.jpg',NULL,NULL),(24,2,'Cookies n Cream Cookie Jar','Cookie Jar',50000,999,'Mini cookies renyah rasa oreo di dalam toples cantik',NULL,'jar_cookiescream.jpg',NULL,NULL),(25,2,'Matcha Cookie Jar','Cookie Jar',60000,999,'Mini cookies renyah rasa matcha di dalam toples cantik',NULL,'jar_matcha.jpg',NULL,NULL);
/*!40000 ALTER TABLE `produk_kue` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-16 21:45:45
