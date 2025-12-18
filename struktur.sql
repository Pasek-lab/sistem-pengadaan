-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: aset_pengadaan
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `aset_area_ruangan`
--

DROP TABLE IF EXISTS `aset_area_ruangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_area_ruangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_area` bigint unsigned DEFAULT NULL,
  `nama_area` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil`
--

DROP TABLE IF EXISTS `aset_detil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_head_id` bigint unsigned NOT NULL,
  `master_aset_lv1_id` bigint unsigned NOT NULL,
  `master_aset_lv2_id` bigint unsigned NOT NULL,
  `master_aset_lv3_id` bigint unsigned NOT NULL,
  `master_aset_lv4_id` bigint unsigned NOT NULL,
  `master_aset_lv5_id` bigint unsigned NOT NULL,
  `kode_aset` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nup` int DEFAULT NULL,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi` enum('B','RR','RB') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'B: Baik, RR: Rusak Ringan, RB: Rusak Berat',
  `link_foto_terkini` text COLLATE utf8mb4_unicode_ci,
  `nilai_perolehan_awal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `master_unit_id` bigint unsigned NOT NULL,
  `is_boleh_pinjam` tinyint NOT NULL DEFAULT '1',
  `tipe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_pengisi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_aset_head_id_foreign` (`aset_head_id`),
  KEY `aset_detil_master_aset_lv1_id_foreign` (`master_aset_lv1_id`),
  KEY `aset_detil_master_aset_lv2_id_foreign` (`master_aset_lv2_id`),
  KEY `aset_detil_master_aset_lv3_id_foreign` (`master_aset_lv3_id`),
  KEY `aset_detil_master_aset_lv4_id_foreign` (`master_aset_lv4_id`),
  KEY `aset_detil_master_aset_lv5_id_foreign` (`master_aset_lv5_id`),
  KEY `aset_detil_master_unit_id_foreign` (`master_unit_id`),
  CONSTRAINT `aset_detil_aset_head_id_foreign` FOREIGN KEY (`aset_head_id`) REFERENCES `aset_head` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aset_detil_master_aset_lv1_id_foreign` FOREIGN KEY (`master_aset_lv1_id`) REFERENCES `master_aset_lv1` (`id`),
  CONSTRAINT `aset_detil_master_aset_lv2_id_foreign` FOREIGN KEY (`master_aset_lv2_id`) REFERENCES `master_aset_lv2` (`id`),
  CONSTRAINT `aset_detil_master_aset_lv3_id_foreign` FOREIGN KEY (`master_aset_lv3_id`) REFERENCES `master_aset_lv3` (`id`),
  CONSTRAINT `aset_detil_master_aset_lv4_id_foreign` FOREIGN KEY (`master_aset_lv4_id`) REFERENCES `master_aset_lv4` (`id`),
  CONSTRAINT `aset_detil_master_aset_lv5_id_foreign` FOREIGN KEY (`master_aset_lv5_id`) REFERENCES `master_aset_lv5` (`id`),
  CONSTRAINT `aset_detil_master_unit_id_foreign` FOREIGN KEY (`master_unit_id`) REFERENCES `master_unit` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_aset_tetap_lainnya`
--

DROP TABLE IF EXISTS `aset_detil_aset_tetap_lainnya`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_aset_tetap_lainnya` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identifikasi_khusus` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pencipta` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_terbit` year DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_aset_tetap_lainnya_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `aset_detil_aset_tetap_lainnya_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_gedung`
--

DROP TABLE IF EXISTS `aset_detil_gedung`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_gedung` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `aset_detil_tanah_id` bigint unsigned DEFAULT NULL,
  `nama_bangunan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_sk_psp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `luas_bangunan` decimal(15,2) DEFAULT NULL,
  `jumlah_lantai` int DEFAULT NULL,
  `konstruksi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_perolehan` date DEFAULT NULL,
  `tahun_bangun` year DEFAULT NULL,
  `umur_ekonomis` int DEFAULT NULL,
  `fungsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `koordinat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_gedung_aset_detil_id_foreign` (`aset_detil_id`),
  KEY `aset_detil_gedung_aset_detil_tanah_id_foreign` (`aset_detil_tanah_id`),
  CONSTRAINT `aset_detil_gedung_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aset_detil_gedung_aset_detil_tanah_id_foreign` FOREIGN KEY (`aset_detil_tanah_id`) REFERENCES `aset_detil_tanah` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_jalan_jaringan`
--

DROP TABLE IF EXISTS `aset_detil_jalan_jaringan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_jalan_jaringan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `panjang` decimal(15,2) DEFAULT NULL,
  `lebar` decimal(15,2) DEFAULT NULL,
  `jenis_konstruksi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_bangun` year DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_jalan_jaringan_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `aset_detil_jalan_jaringan_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_kdp`
--

DROP TABLE IF EXISTS `aset_detil_kdp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_kdp` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `nama_proyek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_anggaran` year DEFAULT NULL,
  `nilai_kontrak` decimal(15,2) DEFAULT NULL,
  `progres` decimal(15,2) DEFAULT NULL,
  `kontraktor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rencana_selesai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_kdp_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `aset_detil_kdp_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_peralatan_mesin`
--

DROP TABLE IF EXISTS `aset_detil_peralatan_mesin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_peralatan_mesin` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `tipe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_buat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_seri` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pabrikan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kapasitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rangka` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_mesin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_polisi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kapasitas_mesin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_bpkb` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_stnk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `processor` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `storage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `os` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spesifikasi_teknis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_peralatan_mesin_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `aset_detil_peralatan_mesin_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_takberwujud`
--

DROP TABLE IF EXISTS `aset_detil_takberwujud`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_takberwujud` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `jenis` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_registrasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pemegang_hak` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `masa_berlaku` date DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_takberwujud_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `aset_detil_takberwujud_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_detil_tanah`
--

DROP TABLE IF EXISTS `aset_detil_tanah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_detil_tanah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `luas` decimal(15,2) DEFAULT NULL,
  `status_sertifikat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_sertifikat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_sertifikat` text COLLATE utf8mb4_unicode_ci,
  `no_psp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penggunaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kab_kota` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kel_desa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `koordinat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_detil_tanah_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `aset_detil_tanah_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_head`
--

DROP TABLE IF EXISTS `aset_head`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_head` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengadaan_id` bigint unsigned DEFAULT NULL,
  `master_aset_lv1_id` bigint unsigned NOT NULL,
  `master_aset_lv2_id` bigint unsigned NOT NULL,
  `master_aset_lv3_id` bigint unsigned NOT NULL,
  `master_aset_lv4_id` bigint unsigned NOT NULL,
  `master_aset_lv5_id` bigint unsigned NOT NULL,
  `nama_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_aset` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_foto_awal` text COLLATE utf8mb4_unicode_ci,
  `jumlah` int NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL,
  `master_unit_id` bigint unsigned NOT NULL,
  `file_bast_0` text COLLATE utf8mb4_unicode_ci,
  `catatan_verifikator_pengadaan` text COLLATE utf8mb4_unicode_ci,
  `sipepeng_rka_id` bigint unsigned DEFAULT NULL,
  `sumber_aset` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_head_pengadaan_id_foreign` (`pengadaan_id`),
  KEY `aset_head_master_aset_lv1_id_foreign` (`master_aset_lv1_id`),
  KEY `aset_head_master_aset_lv2_id_foreign` (`master_aset_lv2_id`),
  KEY `aset_head_master_aset_lv3_id_foreign` (`master_aset_lv3_id`),
  KEY `aset_head_master_aset_lv4_id_foreign` (`master_aset_lv4_id`),
  KEY `aset_head_master_aset_lv5_id_foreign` (`master_aset_lv5_id`),
  KEY `aset_head_master_unit_id_foreign` (`master_unit_id`),
  CONSTRAINT `aset_head_master_aset_lv1_id_foreign` FOREIGN KEY (`master_aset_lv1_id`) REFERENCES `master_aset_lv1` (`id`),
  CONSTRAINT `aset_head_master_aset_lv2_id_foreign` FOREIGN KEY (`master_aset_lv2_id`) REFERENCES `master_aset_lv2` (`id`),
  CONSTRAINT `aset_head_master_aset_lv3_id_foreign` FOREIGN KEY (`master_aset_lv3_id`) REFERENCES `master_aset_lv3` (`id`),
  CONSTRAINT `aset_head_master_aset_lv4_id_foreign` FOREIGN KEY (`master_aset_lv4_id`) REFERENCES `master_aset_lv4` (`id`),
  CONSTRAINT `aset_head_master_aset_lv5_id_foreign` FOREIGN KEY (`master_aset_lv5_id`) REFERENCES `master_aset_lv5` (`id`),
  CONSTRAINT `aset_head_master_unit_id_foreign` FOREIGN KEY (`master_unit_id`) REFERENCES `master_unit` (`id`),
  CONSTRAINT `aset_head_pengadaan_id_foreign` FOREIGN KEY (`pengadaan_id`) REFERENCES `pengadaan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_kategori_ruang`
--

DROP TABLE IF EXISTS `aset_kategori_ruang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_kategori_ruang` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_pemakaian`
--

DROP TABLE IF EXISTS `aset_pemakaian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_pemakaian` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `aset_ruangan_id` bigint unsigned NOT NULL,
  `master_sdm_id` bigint unsigned NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_pemakaian_aset_detil_id_foreign` (`aset_detil_id`),
  KEY `aset_pemakaian_aset_ruangan_id_foreign` (`aset_ruangan_id`),
  KEY `aset_pemakaian_master_sdm_id_foreign` (`master_sdm_id`),
  CONSTRAINT `aset_pemakaian_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aset_pemakaian_aset_ruangan_id_foreign` FOREIGN KEY (`aset_ruangan_id`) REFERENCES `aset_ruangan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aset_pemakaian_master_sdm_id_foreign` FOREIGN KEY (`master_sdm_id`) REFERENCES `master_sdm` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aset_ruangan`
--

DROP TABLE IF EXISTS `aset_ruangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aset_ruangan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_unit_id` bigint unsigned NOT NULL,
  `gedung_aset_id` bigint unsigned NOT NULL,
  `aset_kategori_ruangan_id` bigint unsigned NOT NULL,
  `kode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lantai` int NOT NULL,
  `kapasitas` int NOT NULL,
  `luas` double NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_ruang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_pinjam` tinyint NOT NULL DEFAULT '0',
  `penanggungjawab_ruang_id` bigint unsigned DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `aset_ruangan_master_unit_id_foreign` (`master_unit_id`),
  KEY `aset_ruangan_gedung_aset_id_foreign` (`gedung_aset_id`),
  KEY `aset_ruangan_aset_kategori_ruangan_id_foreign` (`aset_kategori_ruangan_id`),
  KEY `aset_ruangan_penanggungjawab_ruang_id_foreign` (`penanggungjawab_ruang_id`),
  CONSTRAINT `aset_ruangan_aset_kategori_ruangan_id_foreign` FOREIGN KEY (`aset_kategori_ruangan_id`) REFERENCES `aset_kategori_ruang` (`id`),
  CONSTRAINT `aset_ruangan_gedung_aset_id_foreign` FOREIGN KEY (`gedung_aset_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aset_ruangan_master_unit_id_foreign` FOREIGN KEY (`master_unit_id`) REFERENCES `master_unit` (`id`),
  CONSTRAINT `aset_ruangan_penanggungjawab_ruang_id_foreign` FOREIGN KEY (`penanggungjawab_ruang_id`) REFERENCES `master_sdm` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `berkas_vendor_pengadaan`
--

DROP TABLE IF EXISTS `berkas_vendor_pengadaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `berkas_vendor_pengadaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengadaan_id` bigint unsigned NOT NULL,
  `vendor_id` bigint unsigned NOT NULL,
  `master_berkas_pengadaan_id` bigint unsigned DEFAULT NULL,
  `link_berkas` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `berkas_vendor_pengadaan_pengadaan_id_foreign` (`pengadaan_id`),
  KEY `berkas_vendor_pengadaan_vendor_id_foreign` (`vendor_id`),
  KEY `berkas_vendor_pengadaan_master_berkas_pengadaan_id_foreign` (`master_berkas_pengadaan_id`),
  CONSTRAINT `berkas_vendor_pengadaan_master_berkas_pengadaan_id_foreign` FOREIGN KEY (`master_berkas_pengadaan_id`) REFERENCES `master_berkas_pengadaan` (`id`) ON DELETE SET NULL,
  CONSTRAINT `berkas_vendor_pengadaan_pengadaan_id_foreign` FOREIGN KEY (`pengadaan_id`) REFERENCES `pengadaan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `berkas_vendor_pengadaan_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `blacklists`
--

DROP TABLE IF EXISTS `blacklists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blacklists` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` bigint unsigned NOT NULL,
  `tgl_berlaku` date NOT NULL,
  `tgl_status` date NOT NULL,
  `durasi_bulan` int NOT NULL,
  `status` tinyint NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `blacklists_vendor_id_foreign` (`vendor_id`),
  CONSTRAINT `blacklists_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `jadwal_pengadaan`
--

DROP TABLE IF EXISTS `jadwal_pengadaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_pengadaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengadaan_id` bigint unsigned NOT NULL,
  `timestamp_start` timestamp NOT NULL COMMENT 'Waktu mulai kegiatan (Tanggal dan Jam)',
  `timestamp_end` timestamp NULL DEFAULT NULL COMMENT 'Waktu berakhir kegiatan (Tanggal dan Jam)',
  `kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_pengadaan_pengadaan_id_foreign` (`pengadaan_id`),
  CONSTRAINT `jadwal_pengadaan_pengadaan_id_foreign` FOREIGN KEY (`pengadaan_id`) REFERENCES `pengadaan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `marketplace_kategori`
--

DROP TABLE IF EXISTS `marketplace_kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marketplace_kategori` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `master_aset_lv1_id` bigint unsigned DEFAULT NULL,
  `master_aset_lv2_id` bigint unsigned DEFAULT NULL,
  `master_aset_lv3_id` bigint unsigned DEFAULT NULL,
  `master_aset_lv4_id` bigint unsigned DEFAULT NULL,
  `master_aset_lv5_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `marketplace_kategori_slug_unique` (`slug`),
  KEY `marketplace_kategori_master_aset_lv1_id_foreign` (`master_aset_lv1_id`),
  KEY `marketplace_kategori_master_aset_lv2_id_foreign` (`master_aset_lv2_id`),
  KEY `marketplace_kategori_master_aset_lv3_id_foreign` (`master_aset_lv3_id`),
  KEY `marketplace_kategori_master_aset_lv4_id_foreign` (`master_aset_lv4_id`),
  KEY `marketplace_kategori_master_aset_lv5_id_foreign` (`master_aset_lv5_id`),
  CONSTRAINT `marketplace_kategori_master_aset_lv1_id_foreign` FOREIGN KEY (`master_aset_lv1_id`) REFERENCES `master_aset_lv1` (`id`) ON DELETE SET NULL,
  CONSTRAINT `marketplace_kategori_master_aset_lv2_id_foreign` FOREIGN KEY (`master_aset_lv2_id`) REFERENCES `master_aset_lv2` (`id`) ON DELETE SET NULL,
  CONSTRAINT `marketplace_kategori_master_aset_lv3_id_foreign` FOREIGN KEY (`master_aset_lv3_id`) REFERENCES `master_aset_lv3` (`id`) ON DELETE SET NULL,
  CONSTRAINT `marketplace_kategori_master_aset_lv4_id_foreign` FOREIGN KEY (`master_aset_lv4_id`) REFERENCES `master_aset_lv4` (`id`) ON DELETE SET NULL,
  CONSTRAINT `marketplace_kategori_master_aset_lv5_id_foreign` FOREIGN KEY (`master_aset_lv5_id`) REFERENCES `master_aset_lv5` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `marketplace_produk`
--

DROP TABLE IF EXISTS `marketplace_produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marketplace_produk` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Unit',
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` longtext COLLATE utf8mb4_unicode_ci,
  `harga` decimal(15,2) NOT NULL DEFAULT '0.00',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marketplace_kategori_id` bigint unsigned DEFAULT NULL,
  `vendor_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `marketplace_produk_slug_unique` (`slug`),
  KEY `marketplace_produk_marketplace_kategori_id_foreign` (`marketplace_kategori_id`),
  KEY `marketplace_produk_vendor_id_foreign` (`vendor_id`),
  CONSTRAINT `marketplace_produk_marketplace_kategori_id_foreign` FOREIGN KEY (`marketplace_kategori_id`) REFERENCES `marketplace_kategori` (`id`) ON DELETE SET NULL,
  CONSTRAINT `marketplace_produk_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_aset_lv1`
--

DROP TABLE IF EXISTS `master_aset_lv1`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_aset_lv1` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_aset_lv2`
--

DROP TABLE IF EXISTS `master_aset_lv2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_aset_lv2` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_aset_lv1_id` bigint unsigned NOT NULL,
  `kode` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_aset_lv2_master_aset_lv1_id_foreign` (`master_aset_lv1_id`),
  CONSTRAINT `master_aset_lv2_master_aset_lv1_id_foreign` FOREIGN KEY (`master_aset_lv1_id`) REFERENCES `master_aset_lv1` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_aset_lv3`
--

DROP TABLE IF EXISTS `master_aset_lv3`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_aset_lv3` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_aset_lv2_id` bigint unsigned NOT NULL,
  `kode` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `persentase_penyusutan` int DEFAULT NULL,
  `umur_ekonomis` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_aset_lv3_master_aset_lv2_id_foreign` (`master_aset_lv2_id`),
  CONSTRAINT `master_aset_lv3_master_aset_lv2_id_foreign` FOREIGN KEY (`master_aset_lv2_id`) REFERENCES `master_aset_lv2` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=119 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_aset_lv4`
--

DROP TABLE IF EXISTS `master_aset_lv4`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_aset_lv4` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_aset_lv3_id` bigint unsigned NOT NULL,
  `kode` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_aset_lv4_master_aset_lv3_id_foreign` (`master_aset_lv3_id`),
  CONSTRAINT `master_aset_lv4_master_aset_lv3_id_foreign` FOREIGN KEY (`master_aset_lv3_id`) REFERENCES `master_aset_lv3` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=786 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_aset_lv5`
--

DROP TABLE IF EXISTS `master_aset_lv5`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_aset_lv5` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_aset_lv4_id` bigint unsigned NOT NULL,
  `kode` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `nilai_kapitalisasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_aset_lv5_master_aset_lv4_id_foreign` (`master_aset_lv4_id`),
  CONSTRAINT `master_aset_lv5_master_aset_lv4_id_foreign` FOREIGN KEY (`master_aset_lv4_id`) REFERENCES `master_aset_lv4` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43584 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_berkas_pengadaan`
--

DROP TABLE IF EXISTS `master_berkas_pengadaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_berkas_pengadaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uraian` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_cara_pengadaan`
--

DROP TABLE IF EXISTS `master_cara_pengadaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_cara_pengadaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_identifikasi_kebutuhan`
--

DROP TABLE IF EXISTS `master_identifikasi_kebutuhan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_identifikasi_kebutuhan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `penjelasan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_sdm`
--

DROP TABLE IF EXISTS `master_sdm`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_sdm` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_unit_id` bigint unsigned NOT NULL,
  `nomor_induk` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip_nir` varchar(22) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jk` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hp` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_sdm` int NOT NULL,
  `status_sdm_nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` int NOT NULL,
  `status_aktif_nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('dosen','pegawai') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_sdm_master_unit_id_foreign` (`master_unit_id`),
  CONSTRAINT `master_sdm_master_unit_id_foreign` FOREIGN KEY (`master_unit_id`) REFERENCES `master_unit` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_unit`
--

DROP TABLE IF EXISTS `master_unit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_unit` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `source_key` int NOT NULL,
  `unit_kerja_group_key` int DEFAULT NULL,
  `uk_kode` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group_nama` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uk_pid` int DEFAULT NULL,
  `is_active` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `master_unit_source_key_unique` (`source_key`)
) ENGINE=InnoDB AUTO_INCREMENT=251 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `mutasi`
--

DROP TABLE IF EXISTS `mutasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mutasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `master_sdm_id` bigint unsigned DEFAULT NULL,
  `ruangan_id` bigint unsigned DEFAULT NULL,
  `tgl_transaksi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mutasi_aset_detil_id_foreign` (`aset_detil_id`),
  KEY `mutasi_master_sdm_id_foreign` (`master_sdm_id`),
  KEY `mutasi_ruangan_id_foreign` (`ruangan_id`),
  CONSTRAINT `mutasi_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE,
  CONSTRAINT `mutasi_master_sdm_id_foreign` FOREIGN KEY (`master_sdm_id`) REFERENCES `master_sdm` (`id`) ON DELETE SET NULL,
  CONSTRAINT `mutasi_ruangan_id_foreign` FOREIGN KEY (`ruangan_id`) REFERENCES `aset_ruangan` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `pemeliharaan`
--

DROP TABLE IF EXISTS `pemeliharaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemeliharaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `tgl_pemeliharaan` date NOT NULL,
  `biaya` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pemeliharaan_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `pemeliharaan_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pengadaan`
--

DROP TABLE IF EXISTS `pengadaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengadaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `master_kebutuhan_id` bigint unsigned NOT NULL,
  `master_cara_pengadaan_id` bigint unsigned NOT NULL,
  `winner_vendor_id` bigint unsigned DEFAULT NULL,
  `file_bast` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pengadaan_master_kebutuhan_id_foreign` (`master_kebutuhan_id`),
  KEY `pengadaan_master_cara_pengadaan_id_foreign` (`master_cara_pengadaan_id`),
  KEY `pengadaan_winner_vendor_id_foreign` (`winner_vendor_id`),
  CONSTRAINT `pengadaan_master_cara_pengadaan_id_foreign` FOREIGN KEY (`master_cara_pengadaan_id`) REFERENCES `master_cara_pengadaan` (`id`),
  CONSTRAINT `pengadaan_master_kebutuhan_id_foreign` FOREIGN KEY (`master_kebutuhan_id`) REFERENCES `master_identifikasi_kebutuhan` (`id`),
  CONSTRAINT `pengadaan_winner_vendor_id_foreign` FOREIGN KEY (`winner_vendor_id`) REFERENCES `vendor` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `penyusutan`
--

DROP TABLE IF EXISTS `penyusutan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penyusutan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `aset_detil_id` bigint unsigned NOT NULL,
  `tgl_penilaian` date NOT NULL,
  `nilai_penyusutan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_akhir_aset` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penyusutan_aset_detil_id_foreign` (`aset_detil_id`),
  CONSTRAINT `penyusutan_aset_detil_id_foreign` FOREIGN KEY (`aset_detil_id`) REFERENCES `aset_detil` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `peserta_pengadaan`
--

DROP TABLE IF EXISTS `peserta_pengadaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peserta_pengadaan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pengadaan_id` bigint unsigned NOT NULL,
  `vendor_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peserta_pengadaan_pengadaan_id_foreign` (`pengadaan_id`),
  KEY `peserta_pengadaan_vendor_id_foreign` (`vendor_id`),
  CONSTRAINT `peserta_pengadaan_pengadaan_id_foreign` FOREIGN KEY (`pengadaan_id`) REFERENCES `pengadaan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peserta_pengadaan_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `role_unit_assignment`
--

DROP TABLE IF EXISTS `role_unit_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_unit_assignment` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `master_unit_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_unit_assignment_user_id_foreign` (`user_id`),
  KEY `role_unit_assignment_master_unit_id_foreign` (`master_unit_id`),
  KEY `role_unit_assignment_role_id_foreign` (`role_id`),
  CONSTRAINT `role_unit_assignment_master_unit_id_foreign` FOREIGN KEY (`master_unit_id`) REFERENCES `master_unit` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_unit_assignment_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_unit_assignment_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` enum('Dosen','Pegawai','Mahasiswa','Other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `identitas` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `is_login` tinyint NOT NULL DEFAULT '0',
  `attempts` int NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor`
--

DROP TABLE IF EXISTS `vendor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vendor` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_jasa` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `mou` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan_pic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vendor_user_id_foreign` (`user_id`),
  CONSTRAINT `vendor_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-16 11:18:52
