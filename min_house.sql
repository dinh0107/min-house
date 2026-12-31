-- MySQL dump 10.13  Distrib 9.6.0, for macos26.4 (arm64)
--
-- Host: localhost    Database: min_house
-- ------------------------------------------------------
-- Server version	9.6.0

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Đầm Thiết Kế','dam-thiet-ke','Đầm dài, đầm midi dự tiệc & công sở giá sỉ.',1,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(2,'Áo Kiểu Nữ','ao-kieu-nu','Áo lụa, áo cổ yếm, sơ mi tơ form chuẩn xưởng.',2,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(3,'Set Bộ Cao Cấp','set-bo-cao-cap','Set vest ghi lê, set tweed may lót 2 lớp.',3,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(4,'Blazer & Khoác','blazer-khoac','Blazer dựng phom, cardigan len dệt mịn.',4,'2026-12-31 03:38:34','2026-12-31 03:38:34');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_19_000001_create_shop_tables',1),(5,'2026_12_19_000002_add_wholesale_fields',1),(6,'2026_12_20_000003_add_wholesale_tiers_to_products',1),(7,'2026_12_20_000004_create_visitor_locations_table',1),(8,'2026_12_20_000005_bootstrap_initial_admin_and_catalog',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shop_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_address` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `total_amount` bigint unsigned NOT NULL,
  `total_quantity` int unsigned NOT NULL DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `mail_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `mail_error` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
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
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` bigint unsigned NOT NULL,
  `compare_price` bigint unsigned DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `moq` int unsigned NOT NULL DEFAULT '5',
  `tier2_qty` int unsigned DEFAULT NULL,
  `tier2_price` bigint unsigned DEFAULT NULL,
  `tier3_qty` int unsigned DEFAULT NULL,
  `tier3_price` bigint unsigned DEFAULT NULL,
  `wholesale_tiers` json DEFAULT NULL,
  `size_range` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `colors` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_is_active_index` (`is_active`),
  KEY `products_is_featured_index` (`is_featured`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'Đầm Dài Lụa Xếp Ly Min House MH26DD01','dam-dai-lua-xep-ly-min-house','MH26DD01',295000,650000,240,5,20,265000,50,235000,'[{\"price\": 265000, \"min_qty\": 20}, {\"price\": 235000, \"min_qty\": 50}]','S / M / L / XL','Kem ngà, Đỏ đô, Đen','images/fashion/dam-dai-lua.jpg','Lụa satin Nhật có lót habutai, chiết eo tôn dáng. Lấy sỉ tối thiểu 5 cái/mẫu.','Chất liệu lụa satin cao cấp ít nhăn, đường may vắt sổ cuốn biên tiêu chuẩn hàng shop thiết kế.\n\nQuy cách đóng sỉ: Chọn trộn màu hoặc lấy nguyên ri 4 size S-M-L-XL. Hỗ trợ đổi hàng lỗi đường may trong 7 ngày.',1,1,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(2,1,'Đầm Midi Cổ Vuông Linen Phối Nút SL26DD02','dam-midi-co-vuong-linen-phoi-nut','SL26DD02',260000,580000,180,5,20,235000,50,210000,'[{\"price\": 235000, \"min_qty\": 20}, {\"price\": 210000, \"min_qty\": 50}]','S / M / L','Be cát, Nâu tây, Trắng kem','images/fashion/dam-midi-linen.jpg','Linen tưng cao cấp đã xử lý co rút, nút bọc thủ công. Chuyên sỉ cho shop thiết kế.','Phom chữ A che khuyết điểm, túi sườn sâu tiện dụng. Phù hợp các shop thời trang công sở và dạo phố phân khúc trung-cao cấp.\n\nĐơn đại lý từ 50 cái hỗ trợ gắn mác dệt riêng của shop.',1,1,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(3,2,'Áo Kiểu Cổ Yếm Xếp Tầng Venda SL26AK03','ao-kieu-co-yem-xep-tang-venda','SL26AK03',185000,420000,320,5,20,165000,50,148000,'[{\"price\": 165000, \"min_qty\": 20}, {\"price\": 148000, \"min_qty\": 50}]','S / M / L','Kem sữa, Đen tuyền, Hồng phấn','images/fashion/ao-kieu-co-yem.jpg','Voan tơ 2 lớp rủ mềm, cổ yếm gài nút ngọc sau gáy. Mẫu best-seller tại xưởng.','Dễ phối quần ống suông hoặc chân váy bút chì. Sản xuất liên tục tại xưởng, sẵn hàng giao chành ngay trong ngày.',1,1,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(4,2,'Áo Sơ Mi Tơ Organza Tay Phồng SL26AK04','ao-so-mi-to-organza-tay-phong','SL26AK04',175000,390000,400,10,30,155000,60,138000,'[{\"price\": 155000, \"min_qty\": 30}, {\"price\": 138000, \"min_qty\": 60}]','S / M / L / XL','Trắng ngà, Xanh pastel, Kem','images/fashion/ao-so-mi-to.jpg','Tơ organza đứng phom tay bồng, kèm áo hai dây lót cùng tông. Tối thiểu 10 cái.','Dòng sản phẩm quay vòng nhanh, biên lợi nhuận bán lẻ cao cho các shop online và livestream.',1,0,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(5,3,'Set Vest Ghi Lê & Quần Ống Suông SL26SB05','set-vest-ghi-le-quan-ong-suong','SL26SB05',390000,890000,150,5,20,355000,50,320000,'[{\"price\": 355000, \"min_qty\": 20}, {\"price\": 320000, \"min_qty\": 50}]','S / M / L / XL','Kem bơ, Đen, Xám khói','images/fashion/set-vest-ghile.jpg','Vải tuyết mưa Hàn dựng keo cổ vest chuẩn, quần cạp cao xếp ly đôi.','Set 2 món đồng bộ gồm áo ghi lê lót lụa và quần suông dài tôn dáng. Đóng túi zip mờ từng bộ sẵn sàng lên kệ shop.',1,1,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(6,3,'Set Áo Tweed Cổ Tròn & Chân Váy A SL26SB06','set-ao-tweed-co-tron-chan-vay-a','SL26SB06',420000,950000,120,5,20,385000,50,350000,'[{\"price\": 385000, \"min_qty\": 20}, {\"price\": 350000, \"min_qty\": 50}]','S / M / L','Trắng kem viền đen, Đỏ rượu vang','images/fashion/set-tweed-chan-vay.jpg','Dạ tweed dệt sợi kim tuyến nhẹ, lót lụa toàn thân, cúc kim loại mạ vàng.','Mẫu chủ lực mùa lễ hội & cuối năm. Đường viền bện tay tinh tế, form chân váy chữ A dễ bán cho nhiều dáng người.',1,0,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(7,4,'Áo Khoác Blazer Dáng Suông 2 Hàng Cúc SL26BL07','ao-khoac-blazer-dang-suong-2-hang-cuc','SL26BL07',360000,820000,210,5,20,325000,50,295000,'[{\"price\": 325000, \"min_qty\": 20}, {\"price\": 295000, \"min_qty\": 50}]','S / M / L / XL','Đỏ đô, Đen, Kem cát','images/fashion/ao-khoac-blazer.jpg','Vải chéo Ý đứng phom cầu vai mềm, lót lụa 100%, túi nắp thật 2 bên.','Blazer thiết kế chuẩn xưởng may gia công xuất dư, không xù lông. Nhận đơn đặt may thêm màu theo bảng vải từ 50 sản phẩm.',1,0,'2026-12-31 03:38:34','2026-12-31 03:38:34'),(8,4,'Áo Cardigan Len Mỏng Phối Viền Đen SL26BL08','ao-cardigan-len-mong-phoi-vien-den','SL26BL08',210000,480000,280,10,30,188000,60,168000,'[{\"price\": 188000, \"min_qty\": 30}, {\"price\": 168000, \"min_qty\": 60}]','Freesize','Kem viền đen, Đen viền kem, Đỏ đô','images/fashion/ao-cardigan-len.jpg','Len viscose dệt kim mịn mát, không bai nhão. Lấy sỉ tối thiểu 10 cái.','Dòng knitwear cơ bản bán chạy quanh năm, đóng kiện gọn nhẹ thuận tiện gửi chành xe đi tỉnh.',1,0,'2026-12-31 03:38:34','2026-12-31 03:38:34');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('announce_text','Chuyên bán sỉ (B2B) — Không bán lẻ · Tối thiểu từ 5 cái/mẫu','2026-12-31 03:38:34','2026-12-31 03:38:34'),('b2b_cta_label','Nhắn Zalo nhận bảng giá sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('b2b_heading','Quy trình nhập sỉ nhanh gọn cho shop & đại lý','2026-12-31 03:38:34','2026-12-31 03:38:34'),('b2b_steps','[{\"num\":\"01\",\"title\":\"Chọn mẫu & xem bậc giá\",\"desc\":\"Ước tính ngay đơn giá theo số lượng 5, 20 hoặc 50+ cái trực tiếp trên từng mẫu.\"},{\"num\":\"02\",\"title\":\"Chốt size & màu qua Zalo\",\"desc\":\"Bấm nút Zalo để copy sẵn mã SKU & số lượng, nhân viên báo tồn kho ngay.\"},{\"num\":\"03\",\"title\":\"Đóng kiện & gửi chành xe\",\"desc\":\"Xuất hàng nhanh trong ngày, bao đổi mới 7 ngày với mọi lỗi sản xuất.\"}]','2026-12-31 03:38:34','2026-12-31 03:38:34'),('brand_badge','Sỉ Only','2026-12-31 03:38:34','2026-12-31 03:38:34'),('card_zalo_label','Nhắn Zalo lấy sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('cat_eyebrow','Phân loại dòng hàng','2026-12-31 03:38:34','2026-12-31 03:38:34'),('cat_heading','Danh mục chuyên sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('catalog_eyebrow','Catalogue sẵn kho','2026-12-31 03:38:34','2026-12-31 03:38:34'),('catalog_heading','Bảng mẫu sỉ mới nhất','2026-12-31 03:38:34','2026-12-31 03:38:34'),('footer_about','Tuyệt đối không bán lẻ 1–2 cái, giữ vững biên lợi nhuận và chính sách giá ổn định cho các shop & đại lý nhập hàng.','2026-12-31 03:38:34','2026-12-31 03:38:34'),('footer_cat_heading','Danh mục sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('footer_copyright','© 2026 Min House. Catalogue chuyên sỉ thời trang — Không bán lẻ.','2026-12-31 03:38:34','2026-12-31 03:38:34'),('footer_policy_heading','Chính sách lấy sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('footer_policy_lines','Tối thiểu từ 5–10 sản phẩm/mẫu (theo MOQ)\nTổng đơn sỉ từ 10 SP hoặc 2.000.000₫\nChiết khấu sâu bậc 20 cái & 50 cái/mẫu\nChốt size/màu & gửi chành trực tiếp qua Zalo','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_cta_primary','Xem bảng mẫu sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_cta_zalo','Nhắn Zalo lấy sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_eyebrow','Showroom Chuyên Sỉ · B2B','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_image','images/fashion/hero-lookbook.jpg','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_metrics','[{\"title\":\"Từ 5 cái\",\"subtitle\":\"MOQ mỗi mẫu\"},{\"title\":\"3 bậc giá\",\"subtitle\":\"Chiết khấu sâu\"},{\"title\":\"Zalo 1:1\",\"subtitle\":\"Chốt đơn nhanh\"}]','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_subtitle','Nguồn hàng sẵn kho thiết kế riêng, chỉ bán sỉ không bán lẻ — báo giá minh bạch theo bậc số lượng và chốt đơn nhanh trực tiếp qua Zalo.','2026-12-31 03:38:34','2026-12-31 03:38:34'),('hero_title','Thời trang thiết kế giá sỉ cho shop & đại lý','2026-12-31 03:38:34','2026-12-31 03:38:34'),('manifesto_subtitle','Chỉ bán sỉ — không bán lẻ · Chiết khấu sâu theo số lượng & đại lý toàn quốc','2026-12-31 03:38:34','2026-12-31 03:38:34'),('manifesto_title','PURE WHOLESALE • DIRECT TO ZALO','2026-12-31 03:38:34','2026-12-31 03:38:34'),('min_order_amount','2000000','2026-12-31 03:38:34','2026-12-31 03:38:34'),('min_order_qty','10','2026-12-31 03:38:34','2026-12-31 03:38:34'),('pdp_policy_lines','Định mức tối thiểu toàn đơn: 10 SP hoặc từ 2.000.000₫.\nHỗ trợ giao nhanh nội thành và đóng kiện gửi chành xe toàn quốc.\nBảo hành đổi mới 100% lỗi sản xuất trong vòng 7 ngày kể từ khi nhận hàng.','2026-12-31 03:38:34','2026-12-31 03:38:34'),('pdp_return_note','Đổi hàng lỗi đường may/vải trong 7 ngày','2026-12-31 03:38:34','2026-12-31 03:38:34'),('pdp_specs_eyebrow','Thông tin sản xuất','2026-12-31 03:38:34','2026-12-31 03:38:34'),('pdp_specs_heading','Chất liệu & Quy cách đóng sỉ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('pdp_zalo_label','Nhắn Zalo lấy sỉ mẫu này','2026-12-31 03:38:34','2026-12-31 03:38:34'),('related_eyebrow','Gợi ý nhập kèm','2026-12-31 03:38:34','2026-12-31 03:38:34'),('related_heading','Mẫu sỉ cùng danh mục','2026-12-31 03:38:34','2026-12-31 03:38:34'),('site_name','Min House','2026-12-31 03:38:34','2026-12-31 03:38:34'),('site_tagline','Chuyên Sỉ Thời Trang Thiết Kế — Không Bán Lẻ','2026-12-31 03:38:34','2026-12-31 03:38:34'),('size_chart','[{\"size\":\"S\",\"weight\":\"43 – 49\",\"bust\":\"82 – 86\",\"waist\":\"64 – 68\",\"hip\":\"86 – 90\"},{\"size\":\"M\",\"weight\":\"50 – 55\",\"bust\":\"86 – 90\",\"waist\":\"68 – 72\",\"hip\":\"90 – 94\"},{\"size\":\"L\",\"weight\":\"56 – 62\",\"bust\":\"90 – 94\",\"waist\":\"72 – 76\",\"hip\":\"94 – 98\"},{\"size\":\"XL\",\"weight\":\"63 – 68\",\"bust\":\"94 – 98\",\"waist\":\"76 – 80\",\"hip\":\"98 – 102\"}]','2026-12-31 03:38:34','2026-12-31 03:38:34'),('size_chart_eyebrow','Thông số chuẩn form','2026-12-31 03:38:34','2026-12-31 03:38:34'),('size_chart_heading','Bảng size tham khảo (S – XL)','2026-12-31 03:38:34','2026-12-31 03:38:34'),('zalo_phone','0901 234 567','2026-12-31 03:38:34','2026-12-31 03:38:34'),('zalo_url','','2026-12-31 03:38:34','2026-12-31 03:38:34');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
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
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Quản trị xưởng sỉ Min House','admin@minhouse.vn',NULL,'$2y$12$ftDK3f.dQKHUbRgQyxcQuujmKIuCaw07ZjGKZTlPrCNNv9sfne6x.',1,NULL,'2026-12-31 03:38:34','2026-12-31 03:38:34');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitor_locations`
--

DROP TABLE IF EXISTS `visitor_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visitor_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `accuracy` int unsigned DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_url` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitor_locations`
--

LOCK TABLES `visitor_locations` WRITE;
/*!40000 ALTER TABLE `visitor_locations` DISABLE KEYS */;
/*!40000 ALTER TABLE `visitor_locations` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-31 11:42:31
