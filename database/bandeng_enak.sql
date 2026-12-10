/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - bandeng_enak
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`bandeng_enak` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `bandeng_enak`;

/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `carts` */

DROP TABLE IF EXISTS `carts`;

CREATE TABLE `carts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_foreign` (`user_id`),
  KEY `carts_product_id_foreign` (`product_id`),
  CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `carts` */

insert  into `carts`(`id`,`user_id`,`product_id`,`quantity`,`expires_at`,`created_at`,`updated_at`) values 
(8,6,1,1,NULL,'2026-06-02 07:30:18','2026-06-02 07:30:18');

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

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

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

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

/*Data for the table `jobs` */

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values 
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'0001_01_01_000003_create_products_table',1),
(5,'0001_01_02_000000_add_status_akun_to_users_table',1),
(6,'2026_06_01_091432_create_carts_table',1),
(7,'2026_06_01_091433_create_transaction_details_table',1),
(8,'2026_06_01_091433_create_transactions_table',1),
(9,'2026_11_04_000001_add_payment_gateway_to_transactions',1),
(10,'2026_12_10_000001_add_transaction_details_transaction_foreign_key',1);

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `products` */

DROP TABLE IF EXISTS `products`;

CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` varchar(255) NOT NULL,
  `stok` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `products` */

insert  into `products`(`id`,`nama_produk`,`deskripsi`,`harga`,`stok`,`gambar`,`created_at`,`updated_at`) values 
(1,'Bandeng Presto-300gr','• Berat : 300gr\r\n• Isi : 2 Ekor\r\n• Jenis : Bandeng Presto\r\n• Kondisi : Ready Stock\r\n• Penyimpanan : Simpan di freezer\r\n• Penyajian : Siap santap / hangatkan terlebih dahulu','62000','50','produk/N5X6OhUeLaP3cukNMaHLH3ILBiGlACl1mKFJWPwN.png','2026-05-27 13:57:03','2026-12-09 18:56:00'),
(3,'Bandeng Presto-JUMBO','• Nama Produk : Bandeng Presto Jumbo\r\n• Berat : 500gr\r\n• Isi : 2 Ekor Jumbo\r\n• Rasa : Gurih & Lezat\r\n• Penyajian : Siap santap\r\n• Penyimpanan : Simpan di freezer','88000','49','produk/m6fjOmhEO9BQuIG4DOfxkOxnlIFlwd2Eb9dSHnIf.png','2026-05-27 14:35:00','2026-12-09 19:06:53'),
(5,'Otak-otak Bandeng','• Berat : 250gr\r\n• Isi : 5 Pcs\r\n• Jenis : Frozen Food\r\n• Tekstur : Lembut & gurih\r\n• Penyimpanan : Simpan di freezer','20000','10','produk/Ymx1LABr8MwVIZn1J6ShUH9jFU5Vtzj5D7tU7EP0.png','2026-05-27 14:40:46','2026-12-09 18:56:06'),
(6,'Sambal Bawang','Sambal pendamping dengan rasa pedas gurih yang cocok dipadukan dengan berbagai olahan bandeng','10000','25','produk/sh0VNYmigCAJzjiz3w5iHeEpLr7nGtq0UTZuNFWH.png','2026-05-27 14:45:40','2026-12-09 18:55:43'),
(7,'Paket Hemat Bandeng','• Isi : 2 Ekor Bandeng Presto\r\n• Bonus : Sambal\r\n• Jenis : Paket Hemat\r\n• Kondisi : Frozen Food\r\n• Penyimpanan : Simpan di freezer','70000','100','produk/nSOE02zKwAVZbQOTdhE7qkE5kRgd4ifFB0nEoSTm.png','2026-05-27 14:47:35','2026-12-09 18:55:31'),
(8,'Paket Kemasan Vakum Bandeng Presto','Bandeng presto pilihan dengan bumbu rempah meresap dan duri lunak yang dikemas vakum kedap udara agar lebih higienis dan tahan lama di kulkas maupun freezer. Praktis digoreng atau dikukus kapan saja untuk lauk harian keluarga.','42000','29','produk/jKRf2SntDas9CYtPsyeF2VlvK2RGqJIYpVQQExkh.jpg','2026-12-09 19:01:11','2026-12-09 19:06:53'),
(9,'Paket Bundling Besek & Vakum Bandeng Presto','Paket hemat dan hampers berisi bandeng presto kemasan vakum dalam besek anyaman bambu yang rapi, dilengkapi saset sambal pilihan. Ideal sebagai buah tangan, oleh-oleh khas daerah, atau stok keluarga dalam jumlah banyak.Paket hemat dan hampers berisi bandeng presto kemasan vakum dalam besek anyaman bambu yang rapi, dilengkapi saset sambal pilihan. Ideal sebagai buah tangan, oleh-oleh khas daerah, atau stok keluarga dalam jumlah banyak.','115000','18','produk/95a75a0nbwIBM9wqhD4Vm6itqMTfiSgKaTezzidW.jpg','2026-12-09 19:02:29','2026-12-09 19:06:53');

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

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

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values 
('h5XjBztJsUHSHQpKHO5pmbWw1WAgY0v6xNKtdgBc',NULL,'127.0.0.1','curl/8.22.0','eyJfdG9rZW4iOiJBTEwxY0FkOFhsbUYzbHdZRFhHRE1VR3VDdFhxNEFZcTlCYUFFUFFXIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796845296),
('tglcUPUksSRaCjEfWa8PscS2RsGkpToyKuKniuaz',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.150.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','eyJfdG9rZW4iOiJTOUdmWGJuTVlpVmxwcmVJU3J6c2FXdFRkOUxvVUd1Rk1oaW1VU0lYIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796845391);

/*Table structure for table `transaction_details` */

DROP TABLE IF EXISTS `transaction_details`;

CREATE TABLE `transaction_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaction_details_product_id_foreign` (`product_id`),
  KEY `transaction_details_transaction_id_foreign` (`transaction_id`),
  CONSTRAINT `transaction_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transaction_details_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `transaction_details` */

insert  into `transaction_details`(`id`,`transaction_id`,`product_id`,`quantity`,`price`,`created_at`,`updated_at`) values 
(1,1,1,1,62000.00,'2026-06-01 09:46:45','2026-06-01 09:46:45'),
(2,1,3,1,88000.00,'2026-06-01 09:46:45','2026-06-01 09:46:45'),
(3,2,1,1,62000.00,'2026-06-01 10:11:55','2026-06-01 10:11:55'),
(4,3,7,1,70000.00,'2026-06-02 06:28:12','2026-06-02 06:28:12'),
(5,4,6,1,10000.00,'2026-06-02 07:23:18','2026-06-02 07:23:18'),
(6,5,6,2,10000.00,'2026-06-02 07:45:57','2026-06-02 07:45:57'),
(8,6,6,2,10000.00,'2026-06-02 08:33:25','2026-06-02 08:33:25'),
(9,7,5,1,20000.00,'2026-06-05 00:38:30','2026-06-05 00:38:30'),
(10,8,1,3,62000.00,'2026-06-05 00:47:15','2026-06-05 00:47:15'),
(11,8,3,4,88000.00,'2026-06-05 00:47:15','2026-06-05 00:47:15'),
(12,9,1,4,62000.00,'2026-11-03 23:48:58','2026-11-03 23:48:58'),
(13,9,6,1,10000.00,'2026-11-03 23:48:58','2026-11-03 23:48:58'),
(14,9,7,1,70000.00,'2026-11-03 23:48:58','2026-11-03 23:48:58'),
(15,9,3,1,88000.00,'2026-11-03 23:48:58','2026-11-03 23:48:58'),
(16,10,1,2,62000.00,'2026-11-04 00:03:22','2026-11-04 00:03:22'),
(17,11,3,1,88000.00,'2026-11-04 00:06:39','2026-11-04 00:06:39'),
(18,12,6,1,10000.00,'2026-11-04 00:10:31','2026-11-04 00:10:31'),
(19,13,6,1,10000.00,'2026-11-04 00:18:35','2026-11-04 00:18:35'),
(20,14,5,1,20000.00,'2026-11-04 00:20:57','2026-11-04 00:20:57'),
(21,15,5,7,20000.00,'2026-12-03 06:36:41','2026-12-03 06:36:41'),
(22,16,1,1,62000.00,'2026-12-03 06:56:57','2026-12-03 06:56:57'),
(23,17,1,2,62000.00,'2026-12-08 03:37:54','2026-12-08 03:37:54'),
(24,18,1,1,62000.00,'2026-12-09 10:00:33','2026-12-09 10:00:33'),
(25,19,1,1,62000.00,'2026-12-09 18:31:15','2026-12-09 18:31:15'),
(26,20,9,2,115000.00,'2026-12-09 19:06:53','2026-12-09 19:06:53'),
(27,20,8,1,42000.00,'2026-12-09 19:06:53','2026-12-09 19:06:53'),
(28,20,3,1,88000.00,'2026-12-09 19:06:53','2026-12-09 19:06:53');

/*Table structure for table `transactions` */

DROP TABLE IF EXISTS `transactions`;

CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `shipping_address` text NOT NULL,
  `phone` varchar(255) NOT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_order_id` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_type` varchar(255) DEFAULT NULL,
  `payment_expires_at` timestamp NULL DEFAULT NULL,
  `payment_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_payment_order_id_unique` (`payment_order_id`),
  KEY `transactions_user_id_foreign` (`user_id`),
  CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `transactions` */

insert  into `transactions`(`id`,`user_id`,`total_amount`,`shipping_address`,`phone`,`payment_proof`,`status`,`payment_order_id`,`payment_status`,`payment_type`,`payment_expires_at`,`payment_token`,`created_at`,`updated_at`) values 
(1,3,165000.00,'Jalan Paingan','01823182141','payment_proofs/vdVWWRM8gyxUzVDsHRB52ZGy0qU0DUHfs57R3n8x.jpg','selesai',NULL,'pending',NULL,NULL,NULL,'2026-06-01 09:46:45','2026-06-01 09:58:35'),
(2,3,77000.00,'Jalan Sudirman','90123012031','payment_proofs/qVeYab8LrRIoL7CJB4rVdYFA5J4ZVy9Np4JZEAZC.jpg','selesai',NULL,'pending',NULL,NULL,NULL,'2026-06-01 10:11:55','2026-06-02 06:24:34'),
(3,3,85000.00,'Jl.Manggis','08100001111','payment_proofs/U8EfLwBu1iZgCDtuebLA4Wp5ux2EIWHqQQGUI7eY.png','selesai',NULL,'pending',NULL,NULL,NULL,'2026-06-02 06:28:12','2026-06-02 08:29:22'),
(4,3,25000.00,'Jl. Wahyu','081999111555','payment_proofs/CXZpeaiksoGvQxRCuh3J0Or6NbDUVwcKAobTggyt.png','pending',NULL,'pending',NULL,NULL,NULL,'2026-06-02 07:23:18','2026-06-02 07:23:18'),
(5,3,35000.00,'Jl.Apel','081222222222','payment_proofs/VlvGZKnsS6DHk3JFPAKVH8oXkY8n4q0mZ0W5uVeI.png','pending',NULL,'pending',NULL,NULL,NULL,'2026-06-02 07:45:57','2026-06-02 07:45:57'),
(6,3,233000.00,'Jalan Paingan','017829312410','payment_proofs/j86jbyOL3HBY9hEDZ80FVx9mjfGcWlD2fxDC50nJ.jpg','selesai',NULL,'pending',NULL,NULL,NULL,'2026-06-02 08:33:24','2026-06-02 08:33:57'),
(7,7,35000.00,'jl.mangga','081111222333','payment_proofs/MJjeGyoCrszzdBYYEK6XnYMFOyzFOdnaGvzIhQ2M.jpg','selesai',NULL,'pending',NULL,NULL,NULL,'2026-06-05 00:38:30','2026-06-05 00:42:30'),
(8,3,553000.00,'Jl.MAnggis','081111333444','payment_proofs/tpYHYMrcYRCW5vM3d4txqyfD2spSpqvrfM18eefy.jpg','selesai',NULL,'pending',NULL,NULL,NULL,'2026-06-05 00:47:15','2026-10-11 05:57:38'),
(9,3,431000.00,'Jl. Paingan','0812371232173',NULL,'dibatalkan','BE-FMGHLDJKWL74KWYLYXIK','failed',NULL,NULL,NULL,'2026-11-03 23:48:58','2026-11-03 23:48:58'),
(10,3,139000.00,'Jl. Paingan I','0812319238',NULL,'dibatalkan','BE-OXOG56UK2ZWUYT0FQQDM','failed',NULL,NULL,NULL,'2026-11-04 00:03:22','2026-11-04 00:03:22'),
(11,3,103000.00,'Jl. Condong Catur','081231273318',NULL,'dibatalkan','BE-56NOHJU0UTIOY9T84QXM','failed',NULL,NULL,NULL,'2026-11-04 00:06:39','2026-11-04 00:06:39'),
(12,3,25000.00,'Jl. Congcat','088127312733',NULL,'dibatalkan','BE-0VT47CSOFHM1JJSSKGR2','failed',NULL,NULL,NULL,'2026-11-04 00:10:31','2026-11-04 00:10:31'),
(13,3,25000.00,'Jl. Maguwoharjo','08123817238',NULL,'dibatalkan','BE-B0ST4LQCTSGNYPF0VTPS','failed',NULL,NULL,NULL,'2026-11-04 00:18:35','2026-11-04 00:18:35'),
(14,3,35000.00,'Jl Sudirman','081237198371',NULL,'pending','BE-D2JPRVVBIWAHIUGKAW4R','pending',NULL,'2026-11-05 00:20:57','56d85444-8b64-447c-8e22-706bde575364','2026-11-04 00:20:57','2026-11-04 00:20:57'),
(15,3,155000.00,'Jalan sudirman 123','08123467890',NULL,'selesai','BE-AMZXBERT2SDHBVBX4WQ8','pending',NULL,'2026-12-04 06:36:42','2a5b0c67-408b-4b2c-b149-49ecfc362903','2026-12-03 06:36:41','2026-12-03 06:38:24'),
(16,3,77000.00,'Jalan Sudirman','08123456789',NULL,'selesai','BE-QTMYRVOHUC4K1HMTVEC8','pending',NULL,'2026-12-04 06:56:57','20a5514d-180a-4303-8432-36b1b716f3ac','2026-12-03 06:56:57','2026-12-08 03:40:38'),
(17,3,139000.00,'Jalan Merdeka','08123456789',NULL,'selesai','BE-RKLVKGE3ODQQFB0E5DMS','paid','bank_transfer','2026-12-09 10:37:54','31cbe1d0-d3dd-4d3c-b857-4336e747eabd','2026-12-08 03:37:54','2026-12-08 03:40:06'),
(18,3,77000.00,'Jalan Berduka','081299070676',NULL,'diproses','BE-XNU8U4V9NQ6IEFXC573L','paid','bank_transfer','2026-12-10 17:00:33','f8771005-a76d-46b6-869e-9db5185de431','2026-12-09 10:00:33','2026-12-09 10:01:08'),
(19,13,77000.00,'Jalan Bersama','081283194890',NULL,'selesai','BE-R1D9HVENRCXQ6JFIUGGA','paid','bank_transfer','2026-12-11 01:31:16','cf6efa47-fdd9-4225-af91-56385ebb70b7','2026-12-09 18:31:15','2026-12-09 19:09:22'),
(20,14,375000.00,'Jalan Sumatra','087213987173',NULL,'selesai','BE-TZOMNP3HGGL4QAKVBSBE','paid','bank_transfer','2026-12-11 02:06:53','a05b8ac1-337c-40d9-be22-b50b883615a5','2026-12-09 19:06:53','2026-12-09 19:09:08');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','karyawan','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `phone_number` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status_akun` varchar(255) NOT NULL DEFAULT 'aktif',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

insert  into `users`(`id`,`name`,`email`,`email_verified_at`,`password`,`role`,`phone_number`,`alamat`,`status_akun`,`remember_token`,`created_at`,`updated_at`) values 
(1,'rachel Admin','admin@bandeng.com',NULL,'$2y$12$iQR/vkbDGeWw6PjOvaDFoeBK3Zeo3BPCSpT8jiGnmwC5CUgD3ZoBC','admin','081325529996',NULL,'aktif',NULL,'2026-05-27 13:43:28','2026-05-27 13:43:28'),
(2,'Staff Samudera','karyawan@samudera.com',NULL,'$2y$12$ZBBxpFvlct8NzvNt/r0bXeyR6Es1ToDBTseKuYYVLjPZD.bMqXLkm','karyawan','081200000001','Jl. Amanda, No.53','aktif',NULL,'2026-05-27 13:43:28','2026-10-10 16:56:44'),
(3,'Wely','wely@gmail.com',NULL,'$2y$12$2P1WEMsJnq0pLdY0POKGguPAGZBuGWySKv57WgzC74GiZKVAXNUSW','pelanggan','081200000002',NULL,'nonaktif','ooGZwzWICsugS6ubuEOK7XoUvOspjqL2whhxBscVI4XjYTzP7IKvU4VDEriO','2026-05-27 13:43:29','2026-12-09 19:04:37'),
(4,'Elvinda','vinda@gmail.com',NULL,'$2y$12$9aaU3J9WNeBZAhSDs.NRbeewAJRAGj5pnU7EUslNffLxeHF8lejfu','pelanggan',NULL,NULL,'nonaktif',NULL,'2026-05-27 14:48:57','2026-12-09 19:04:31'),
(5,'Zelfanya Baik Hati','fanyaa@gmai.com',NULL,'$2y$12$sItxVbQwPNvsOK7YpuHKlujv02UfxOEWWZqJ19nq.JW/HLXi7F9yG','pelanggan',NULL,NULL,'aktif',NULL,'2026-05-29 02:37:34','2026-05-29 02:37:34'),
(6,'rachel r','rachelrambu16@gmail.com',NULL,'$2y$12$JOvi28YWH7qMi8Tba8gmROTAJxK3IJtnVy/1i96WbWasZizzOLb1q','pelanggan',NULL,NULL,'aktif',NULL,'2026-06-02 07:30:12','2026-11-02 16:36:05'),
(7,'rachel rambu','rachelrambu@gmail.com',NULL,'$2y$12$W/n8CgBxDK8NbXVZZVZ3SODNLp967H/iC2YtLXRCwO2CJg31FDCAG','pelanggan',NULL,NULL,'aktif',NULL,'2026-06-05 00:37:24','2026-06-05 00:37:24'),
(8,'ius','afjhahsf@shkf',NULL,'$2y$12$Qv/kqIwFa8Hqd0vpIajP5.dG9/dCHumgcP.asJR79oopUczOfQTzm','pelanggan',NULL,NULL,'aktif',NULL,'2026-09-03 07:56:20','2026-11-02 16:36:01'),
(9,'Axel Umbu','axelgila@hhh.com',NULL,'$2y$12$FAtuV4M0vg92RjQbzbLFNuMCCq011a/SLELjxK32RrYRtEsKIp5Qu','pelanggan',NULL,NULL,'aktif',NULL,'2026-10-09 17:59:45','2026-10-09 17:59:45'),
(10,'Albert Singa','albert177@gmail.com',NULL,'$2y$12$pjyeknkMX8PG5swKDCTksuSAdiOVCMmpgRFzkPGggGciYxcpLPE0O','pelanggan','081235528889',NULL,'aktif',NULL,'2026-10-10 15:20:07','2026-11-04 15:14:40'),
(12,'Sinta','sinta10@gmail.com',NULL,'$2y$12$cWj.bau2Y44bfuqmj6SMCukLm6m1smiNern7Qy7AIg608cu13MIhO','karyawan','081277666503','Jalan Manggis','aktif',NULL,'2026-10-11 05:22:30','2026-12-09 19:03:43'),
(13,'Cinta Laura','cinlaura@gmail.com',NULL,'$2y$12$3yS7jhIhBIIPspEE564eN.zmYQoX2Uhp2vatiLL016lcFLMyGoWmm','pelanggan','081283194890',NULL,'aktif',NULL,'2026-12-09 18:30:45','2026-12-09 18:30:45'),
(14,'Bernold','bern0@gmail.com',NULL,'$2y$12$ejH/NQG9f.JJ0mp9I2R3/e1/h8MZ3EIXPpk6Z49U4MQnavmjmb/hK','pelanggan','087213987173',NULL,'aktif',NULL,'2026-12-09 19:06:18','2026-12-09 19:06:18');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
