-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 20, 2026 lúc 02:08 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shop_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(3, 3, 3, 2, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 3, 16, 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(11, 1, 3, 2, '2026-01-13 01:08:34', '2026-01-13 01:44:36'),
(12, 1, 29, 1, '2026-01-13 01:14:43', '2026-01-13 01:14:43'),
(13, 1, 25, 1, '2026-01-13 01:51:53', '2026-01-13 01:51:53'),
(26, 2, 1, 1, '2026-01-16 01:04:25', '2026-01-16 01:04:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'iPhone', 'iphone', 'Điện thoại iPhone của Apple - Sang trọng, đẳng cấp', 'https://cdn.tgdd.vn/Brand/1/logo-iphone-220x48.png', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(2, 'Samsung', 'samsung', 'Điện thoại Samsung Galaxy - Công nghệ tiên phong', 'https://cdn.tgdd.vn/Brand/1/logo-samsung-220x48-1.png', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(3, 'Xiaomi', 'xiaomi', 'Điện thoại Xiaomi, Redmi, POCO - Giá tốt, cấu hình cao', 'https://cdn.tgdd.vn/Brand/1/logo-xiaomi-220x48-5.png', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 'OPPO', 'oppo', 'Điện thoại OPPO - Camera đẹp, thiết kế thời thượng', 'https://cdnv2.tgdd.vn/mwg-static/common/Category/2c/ea/2cea467041fb9effb3a6d3dcc88f38f8.png', '2026-01-08 14:05:58', '2026-01-10 02:51:16'),
(5, 'Vivo', 'vivo', 'Điện thoại Vivo - Selfie hoàn hảo', 'https://cdn.tgdd.vn/Brand/1/logo-vivo-220x48-1.png', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(6, 'Realme', 'realme', 'Điện thoại Realme - Hiệu năng vượt trội', 'https://cdn.tgdd.vn/Brand/1/logo-realme-220x48.png', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(7, 'Nokia', 'nokia', 'Điện thoại Nokia - Bền bỉ, đáng tin cậy', 'https://cdn.tgdd.vn/Brand/1/logo-nokia-220x48.png', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(8, 'KHÁC', 'khac', 'Các hãng điện thoại khác', NULL, '2026-01-08 14:05:58', '2026-01-13 01:31:07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `flash_sale_items`
--

CREATE TABLE `flash_sale_items` (
  `id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `product_id` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `flash_sale_items`
--

INSERT INTO `flash_sale_items` (`id`, `sale_date`, `product_id`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '2026-01-08', 1, 1, 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(2, '2026-01-08', 7, 2, 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(3, '2026-01-08', 16, 3, 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, '2026-01-09', 2, 1, 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(5, '2026-01-09', 14, 2, 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(7, '2026-01-08', 2, 11, 1, '2026-01-08 14:05:59', '2026-01-08 14:05:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `home_banners`
--

CREATE TABLE `home_banners` (
  `id` int(11) NOT NULL,
  `position` varchar(20) NOT NULL COMMENT 'main|side',
  `slot` int(11) NOT NULL DEFAULT 1,
  `image_url` varchar(255) NOT NULL DEFAULT '',
  `link_url` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `home_banners`
--

INSERT INTO `home_banners` (`id`, `position`, `slot`, `image_url`, `link_url`, `title`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'main', 1, 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/H1_1440x242_9f7fd6da3d.png', NULL, 'Banner 1', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(2, 'main', 2, 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/H1_1440x242_4fe55c8c4f.png', NULL, 'Banner 2', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(3, 'main', 3, 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/H1_1440x242_e83181dba4.png', NULL, 'Banner 3', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 'side', 1, 'https://cdnv2.tgdd.vn/mwg-static/tgdd/Banner/74/22/74228274a53553f3d5607795ed32b019.png', NULL, 'Side 1', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(5, 'side', 2, 'https://cdnv2.tgdd.vn/mwg-static/tgdd/Banner/05/f1/05f12c8aca8a859ace2dca446dd36cbe.png', NULL, 'Side 2', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  `shipping_address` varchar(500) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `payment_method` varchar(20) NOT NULL DEFAULT 'cod',
  `payment_provider` varchar(20) DEFAULT NULL,
  `payment_trans_id` varchar(64) DEFAULT NULL,
  `payment_raw` longtext DEFAULT NULL,
  `payment_callback_raw` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `phone`, `gender`, `total_amount`, `status`, `shipping_address`, `note`, `payment_method`, `payment_provider`, `payment_trans_id`, `payment_raw`, `payment_callback_raw`, `created_at`, `updated_at`) VALUES
(1, 2, '0912345678', 'male', 57980000.00, 'paid', 'Quận 7, TP.HCM', 'Giao hàng giờ hành chính', 'cod', NULL, NULL, NULL, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(2, 3, '0923456789', 'female', 22990000.00, 'pending', 'Quận Thủ Đức, TP.HCM', 'Gọi trước khi giao', 'cod', NULL, NULL, NULL, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(3, 2, '0912345678', 'male', 26990000.00, 'paid', '123 Đường ABC, Quận 7, TP.HCM', 'Thanh toán online (mẫu)', 'zalopay', 'zalopay', 'ZP_DEMO_00000001', '{\"amount\":26990000,\"status\":\"success\",\"app_trans_id\":\"ZP_DEMO_00000001\"}', '{\"return_code\":1,\"return_message\":\"OK\"}', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 2, '0912345678', NULL, 5490000.00, 'pending', 'Nguyễn Văn A • 0912345678 — 123 Đường ABC, Phường 1, Quận 7, TP.HCM', '', 'cod', NULL, NULL, NULL, NULL, '2026-01-12 02:10:10', '2026-01-12 02:10:10'),
(5, 2, '0912345678', NULL, 12990000.00, 'paid', 'Nguyễn Văn A • 0912345678 — 123 Đường ABC, Phường 1, Quận 7, TP.HCM', '', 'zalopay', 'zalopay', '260112_5_1768183836104', '{\"return_code\":1,\"return_message\":\"MOCK_SUCCESS\",\"order_url\":\"http:\\/\\/localhost\\/UITWeb\\/public\\/payment\\/zalopay\\/return?order_id=5&mock=1&status=success&app_trans_id=260112_5_1768183836104&amount=12990000\",\"zp_trans_token\":\"mock_token\",\"app_trans_id\":\"260112_5_1768183836104\",\"_mock\":true}', NULL, '2026-01-12 02:10:36', '2026-01-12 02:10:41'),
(6, 1, '0901234567', NULL, 20990000.00, 'pending', 'Quận 1, TP.HCM', '', 'cod', NULL, NULL, NULL, NULL, '2026-01-12 08:27:54', '2026-01-12 08:27:54'),
(7, 2, '0912345678', NULL, 75960000.00, 'cancelled', 'Nguyễn Văn A • 0912345678 — 123 Đường ABC, Phường 1, Quận 7, TP.HCM', '', 'cod', NULL, NULL, NULL, NULL, '2026-01-13 01:52:45', '2026-01-13 01:53:00'),
(8, 2, '0912345678', NULL, 45270000.00, 'cancelled', 'Nguyễn Văn A • 0912345678 — 123 Đường ABC, Phường 1, Quận 7, TP.HCM', '', 'cod', NULL, NULL, NULL, NULL, '2026-01-16 00:59:39', '2026-01-16 00:59:43'),
(9, 2, '0912345678', NULL, 144930000.00, 'pending', 'Nguyễn Văn A • 0912345678 — 123 Đường ABC, Phường 1, Quận 7, TP.HCM', '', 'cod', NULL, NULL, NULL, NULL, '2026-01-16 01:02:58', '2026-01-16 01:02:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 1, 1, 34990000.00, 34990000.00),
(2, 1, 3, 1, 22990000.00, 22990000.00),
(3, 2, 3, 1, 22990000.00, 22990000.00),
(4, 3, 8, 1, 26990000.00, 26990000.00),
(5, 4, 16, 1, 0.00, 5490000.00),
(6, 5, 25, 1, 0.00, 12990000.00),
(7, 6, 14, 1, 0.00, 20990000.00),
(8, 7, 22, 1, 0.00, 6990000.00),
(9, 7, 3, 3, 0.00, 68970000.00),
(10, 8, 1, 1, 0.00, 34990000.00),
(11, 8, 18, 1, 0.00, 3290000.00),
(12, 8, 22, 1, 0.00, 6990000.00),
(13, 9, 7, 1, 0.00, 33990000.00),
(14, 9, 10, 1, 0.00, 41990000.00),
(15, 9, 8, 1, 0.00, 26990000.00),
(16, 9, 31, 1, 0.00, 3990000.00),
(17, 9, 29, 1, 0.00, 13990000.00),
(18, 9, 26, 1, 0.00, 10990000.00),
(19, 9, 20, 1, 0.00, 12990000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `selector` varchar(64) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `email`, `selector`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 2, 'user1@gmail.com', 'reset_sel_user1_000000000000000000000000000000000000000000000000', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', '2026-01-09 21:05:58', NULL, '2026-01-08 14:05:58'),
(2, NULL, 'someone_not_registered@example.com', 'reset_sel_guest_00000000000000000000000000000000000000000000000', 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb', '2026-01-09 21:05:58', NULL, '2026-01-08 14:05:58'),
(3, NULL, '24730039@ms.uit.edu.vn', 'TU3NcTEWtClo', '16ea187c61f8e2b866c4fb737d28e43e774b7efd61281e2f795680f829ad78f6', '2026-01-12 11:22:25', NULL, '2026-01-12 03:52:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `sku` varchar(80) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `specifications` longtext DEFAULT NULL,
  `features` longtext DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `original_price` decimal(12,2) DEFAULT NULL,
  `rating` decimal(3,1) NOT NULL DEFAULT 0.0,
  `rating_count` int(11) NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `supplier_name` varchar(150) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `sku`, `description`, `specifications`, `features`, `price`, `original_price`, `rating`, `rating_count`, `stock`, `image_url`, `supplier_name`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'iPhone 15 Pro Max 256GB', 'IP15PM-256', 'iPhone 15 Pro Max 256GB là lựa chọn flagship với màn hình 6.7 inch, hiệu năng Apple A17 Pro, bộ nhớ 256GB. Thiết kế Titanium, camera 48MP + 12MP góc rộng + 12MP tele (5x). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super Retina XDR OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz (ProMotion)\"}, {\"name\": \"Độ phân giải\", \"value\": \"2796×1290\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Apple A17 Pro\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"iOS (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"48MP + 12MP góc rộng + 12MP tele (5x)\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"Pin lớn (tham khảo)\"}, {\"name\": \"Sạc nhanh\", \"value\": \"Sạc nhanh có dây ~20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"MagSafe\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM (nano‑SIM + eSIM tuỳ thị trường)\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/6E (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Titanium\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Nút Action Button\", \"Quay video ProRes/Log (tuỳ cấu hình)\"]', 34990000.00, 37440000.00, 4.5, 2, 50, 'iphone-15-pro-max.jpg', 'Apple VN / AAR', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 00:59:43'),
(2, 1, 'iPhone 15 Pro 128GB', 'IP15P-128', 'iPhone 15 Pro 128GB là lựa chọn flagship với màn hình 6.1 inch, hiệu năng Apple A17 Pro, bộ nhớ 128GB. Thiết kế Titanium, camera 48MP + 12MP góc rộng + 12MP tele (3x). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.1 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super Retina XDR OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz (ProMotion)\"}, {\"name\": \"Độ phân giải\", \"value\": \"2556×1179\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Apple A17 Pro\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"iOS (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"48MP + 12MP góc rộng + 12MP tele (3x)\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"Pin tối ưu 1 ngày\"}, {\"name\": \"Sạc nhanh\", \"value\": \"Sạc nhanh có dây ~20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"MagSafe\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM (nano‑SIM + eSIM tuỳ thị trường)\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/6E (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Titanium\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Nút Action Button\", \"USB‑C tốc độ cao (tuỳ phiên bản)\"]', 28990000.00, 31020000.00, 0.0, 0, 45, 'iphone-15-pro.jpg', 'Apple VN / AAR', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(3, 1, 'iPhone 15 128GB', 'IP15-128', 'iPhone 15 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.1 inch, hiệu năng Apple A16 Bionic, bộ nhớ 128GB. Thiết kế Nhôm + kính, camera 48MP + 12MP góc rộng. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.1 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super Retina XDR OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"60Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"2556×1179\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Apple A16 Bionic\"}, {\"name\": \"RAM\", \"value\": \"6GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"iOS (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"48MP + 12MP góc rộng\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"Pin dùng cả ngày\"}, {\"name\": \"Sạc nhanh\", \"value\": \"Sạc nhanh có dây ~20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"MagSafe\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM (nano‑SIM + eSIM tuỳ thị trường)\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/6E (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Nhôm + kính\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Dynamic Island\", \"USB‑C\"]', 22990000.00, 25290000.00, 5.0, 1, 60, 'iphone-15.jpg', 'Apple VN / AAR', 1, NULL, '2026-01-08 14:05:58', '2026-01-13 01:53:00'),
(4, 1, 'iPhone 15 Plus 256GB', 'IP15PL-256', 'iPhone 15 Plus 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.7 inch, hiệu năng Apple A16 Bionic, bộ nhớ 256GB. Thiết kế Nhôm + kính, camera 48MP + 12MP góc rộng. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super Retina XDR OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"60Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"2778×1284\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Apple A16 Bionic\"}, {\"name\": \"RAM\", \"value\": \"6GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"iOS (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"48MP + 12MP góc rộng\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"Pin trâu (tham khảo)\"}, {\"name\": \"Sạc nhanh\", \"value\": \"Sạc nhanh có dây ~20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"MagSafe\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM (nano‑SIM + eSIM tuỳ thị trường)\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/6E (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Nhôm + kính\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Dynamic Island\", \"USB‑C\"]', 27990000.00, 29950000.00, 0.0, 0, 35, 'iphone-15-plus.jpg', 'Apple VN / AAR', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(5, 1, 'iPhone 14 128GB', 'IP14-128', 'iPhone 14 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.1 inch, hiệu năng Apple A15 Bionic, bộ nhớ 128GB. Thiết kế Nhôm + kính, camera 12MP kép. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.1 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super Retina XDR OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"60Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"2532×1170\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Apple A15 Bionic\"}, {\"name\": \"RAM\", \"value\": \"6GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"iOS (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"12MP kép\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"Pin dùng cả ngày\"}, {\"name\": \"Sạc nhanh\", \"value\": \"Sạc nhanh có dây ~20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"MagSafe\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM (nano‑SIM + eSIM tuỳ thị trường)\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/6E (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Nhôm + kính\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Face ID\", \"Chống nước IP68\"]', 19990000.00, 21990000.00, 0.0, 0, 40, 'iphone-14.jpg', 'Apple VN / AAR', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(6, 1, 'iPhone 13 128GB', 'IP13-128', 'iPhone 13 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.1 inch, hiệu năng Apple A15 Bionic, bộ nhớ 128GB. Thiết kế Nhôm + kính, camera 12MP kép. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.1 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super Retina XDR OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"60Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"2532×1170\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Apple A15 Bionic\"}, {\"name\": \"RAM\", \"value\": \"4GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"iOS (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"12MP kép\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"Pin ổn định\"}, {\"name\": \"Sạc nhanh\", \"value\": \"Sạc nhanh có dây ~20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"MagSafe\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM (nano‑SIM + eSIM tuỳ thị trường)\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/6E (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Nhôm + kính\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Cinematic Mode\", \"Face ID\"]', 16990000.00, 18690000.00, 0.0, 0, 55, 'iphone-13.jpg', 'Apple VN / AAR', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(7, 2, 'Samsung Galaxy S24 Ultra 256GB', 'SS-S24U-256', 'Samsung Galaxy S24 Ultra 256GB là lựa chọn flagship với màn hình 6.8 inch, hiệu năng Snapdragon 8 Gen 3 for Galaxy (tham khảo), bộ nhớ 256GB. Thiết kế Khung kim loại, camera 200MP + 50MP tele + 10MP tele + 12MP góc rộng. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.8 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Dynamic AMOLED 2X\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"QHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 3 for Galaxy (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"200MP + 50MP tele + 10MP tele + 12MP góc rộng\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"45W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6E/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Bút S Pen tích hợp\", \"Galaxy AI (tuỳ bản phần mềm)\"]', 33990000.00, 36370000.00, 5.0, 1, 39, 'samsung-s24-ultra.jpg', 'Samsung VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(8, 2, 'Samsung Galaxy S24+ 256GB', 'SS-S24P-256', 'Samsung Galaxy S24+ 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.7 inch, hiệu năng Exynos/Snapdragon (tuỳ thị trường), bộ nhớ 256GB. Thiết kế Khung kim loại, camera 50MP + 10MP tele + 12MP góc rộng. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Dynamic AMOLED 2X\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"QHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Exynos/Snapdragon (tuỳ thị trường)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + 10MP tele + 12MP góc rộng\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"4900mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"45W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6E/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Tối ưu AI (tuỳ bản)\"]', 26990000.00, 28880000.00, 0.0, 0, 34, 'samsung-s24-plus.jpg', 'Samsung VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(9, 2, 'Samsung Galaxy S24 256GB', 'SS-S24-256', 'Samsung Galaxy S24 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.2 inch, hiệu năng Exynos/Snapdragon (tuỳ thị trường), bộ nhớ 256GB. Thiết kế Khung kim loại, camera 50MP + 10MP tele + 12MP góc rộng. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.2 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Dynamic AMOLED 2X\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Exynos/Snapdragon (tuỳ thị trường)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + 10MP tele + 12MP góc rộng\"}, {\"name\": \"Camera trước\", \"value\": \"12MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"4000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"25W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6E/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"IP68 (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Thiết kế gọn nhẹ\"]', 22990000.00, 25290000.00, 0.0, 0, 50, 'samsung-s24.jpg', 'Samsung VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(10, 2, 'Samsung Galaxy Z Fold5 256GB', 'SS-ZF5-256', 'Samsung Galaxy Z Fold5 256GB là lựa chọn flagship với màn hình 7.6 inch (mở), hiệu năng Snapdragon 8 Gen 2 (tham khảo), bộ nhớ 256GB. Thiết kế Khung Armor Aluminum, camera 50MP + 12MP + 10MP. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"7.6 inch (mở)\"}, {\"name\": \"Công nghệ\", \"value\": \"Dynamic AMOLED 2X\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"QXGA+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 2 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + 12MP + 10MP\"}, {\"name\": \"Camera trước\", \"value\": \"Camera trong + ngoài (tham khảo)\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"4400mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"25W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6E/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung Armor Aluminum\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"Kháng nước (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Màn hình gập\", \"Đa nhiệm mạnh\"]', 41990000.00, 44930000.00, 0.0, 0, 19, 'samsung-z-fold5.jpg', 'Samsung VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(11, 2, 'Samsung Galaxy Z Flip5 256GB', 'SS-ZFL5-256', 'Samsung Galaxy Z Flip5 256GB là lựa chọn flagship với màn hình 6.7 inch (mở), hiệu năng Snapdragon 8 Gen 2 (tham khảo), bộ nhớ 256GB. Thiết kế Khung Armor Aluminum, camera 12MP kép. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch (mở)\"}, {\"name\": \"Công nghệ\", \"value\": \"Dynamic AMOLED 2X\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 2 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"12MP kép\"}, {\"name\": \"Camera trước\", \"value\": \"10MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"3700mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"25W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6E/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung Armor Aluminum\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"Kháng nước (tham khảo)\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Màn hình phụ lớn\", \"Gập gọn bỏ túi\"]', 25990000.00, 27810000.00, 0.0, 0, 30, 'samsung-z-flip5.jpg', 'Samsung VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(12, 2, 'Samsung Galaxy A54 5G 128GB', 'SS-A54-128', 'Samsung Galaxy A54 5G 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.4 inch, hiệu năng Exynos 1380 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa + kính, camera 50MP (OIS) + 12MP + 5MP. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.4 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"Super AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Exynos 1380 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP (OIS) + 12MP + 5MP\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"25W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6E/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa + kính\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Chống nước IP67 (tham khảo)\"]', 10490000.00, 11750000.00, 0.0, 0, 70, 'samsung-a54.jpg', 'Samsung VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(13, 3, 'Xiaomi 14 Ultra 512GB', 'XM-14U-512', 'Xiaomi 14 Ultra 512GB là lựa chọn flagship với màn hình 6.73 inch, hiệu năng Snapdragon 8 Gen 3 (tham khảo), bộ nhớ 512GB. Thiết kế Khung kim loại, camera Hệ 4 camera Leica (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.73 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED LTPO\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"QHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 3 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"16GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"512GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"Hệ 4 camera Leica (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"~5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"90W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 512GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Camera Leica\", \"Quay video 8K (tham khảo)\"]', 31990000.00, 34230000.00, 0.0, 0, 25, 'xiaomi-14-ultra.jpg', 'Xiaomi VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(14, 3, 'Xiaomi 14 256GB', 'XM-14-256', 'Xiaomi 14 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.36 inch, hiệu năng Snapdragon 8 Gen 3 (tham khảo), bộ nhớ 256GB. Thiết kế Khung kim loại, camera Cụm camera Leica (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.36 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 3 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"Cụm camera Leica (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"~4600mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"90W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây (tham khảo)\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Thiết kế gọn\", \"Hiệu năng flagship\"]', 20990000.00, 23090000.00, 4.0, 1, 39, 'xiaomi-14.jpg', 'Xiaomi VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-12 08:27:54'),
(15, 3, 'Xiaomi Redmi Note 13 Pro 5G 256GB', 'XM-RN13P-256', 'Xiaomi Redmi Note 13 Pro 5G 256GB là lựa chọn flagship với màn hình 6.67 inch, hiệu năng Snapdragon 7s Gen 2 (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera 200MP (tham khảo) + góc rộng + macro. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.67 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"1.5K\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 7s Gen 2 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8/12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"200MP (tham khảo) + góc rộng + macro\"}, {\"name\": \"Camera trước\", \"value\": \"16MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5100mAh (tham khảo)\"}, {\"name\": \"Sạc nhanh\", \"value\": \"67W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Màn 1.5K\", \"Camera 200MP\"]', 8990000.00, 10070000.00, 0.0, 0, 80, 'redmi-note-13-pro.jpg', 'Xiaomi VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(16, 3, 'Xiaomi Redmi Note 13 128GB', 'XM-RN13-128', 'Xiaomi Redmi Note 13 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.67 inch, hiệu năng Snapdragon 685 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 108MP (tham khảo) + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.67 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 685 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"6/8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"108MP (tham khảo) + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"16MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"33W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Giá dễ tiếp cận\", \"Màn AMOLED 120Hz\"]', 5490000.00, 6310000.00, 4.0, 1, 99, 'redmi-note-13.jpg', 'Xiaomi VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-12 02:10:10'),
(17, 3, 'POCO X6 Pro 256GB', 'POCO-X6P-256', 'POCO X6 Pro 256GB là lựa chọn flagship với màn hình 6.67 inch, hiệu năng Dimensity 8300-Ultra (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera 64MP OIS (tham khảo) + góc rộng + macro. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.67 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"1.5K\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Dimensity 8300-Ultra (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"64MP OIS (tham khảo) + góc rộng + macro\"}, {\"name\": \"Camera trước\", \"value\": \"16MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"67W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Hiệu năng gaming\", \"Màn 1.5K\"]', 9490000.00, 10630000.00, 0.0, 0, 60, 'poco-x6-pro.jpg', 'Xiaomi VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(18, 3, 'Xiaomi Redmi 13C 128GB', 'XM-R13C-128', 'Xiaomi Redmi 13C 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.74 inch, hiệu năng Helio G85 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 50MP. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.74 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"HD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Helio G85 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"4/6GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"18W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6/7 (tuỳ máy)\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Pin trâu\", \"Đủ dùng hằng ngày\"]', 3290000.00, 3780000.00, 0.0, 0, 120, 'redmi-13c.jpg', 'Xiaomi VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 00:59:43'),
(19, 4, 'OPPO Find X7 Ultra 256GB', 'OP-FX7U-256', 'OPPO Find X7 Ultra 256GB là lựa chọn flagship với màn hình 6.82 inch, hiệu năng Snapdragon 8 Gen 3 (tham khảo), bộ nhớ 256GB. Thiết kế Khung kim loại, camera Cụm camera cao cấp (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.82 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED LTPO\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"QHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 3 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"16GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"Cụm camera cao cấp (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh (tham khảo)\"}, {\"name\": \"Sạc nhanh\", \"value\": \"100W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Camera hợp tác (tham khảo)\", \"Chụp đêm tốt\"]', 29990000.00, 32090000.00, 0.0, 0, 20, 'oppo-find-x7-ultra.jpg', 'OPPO VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(20, 4, 'OPPO Reno11 5G 256GB', 'OP-R11-256', 'OPPO Reno11 5G 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.7 inch, hiệu năng Dimensity 7050 (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera 50MP + tele chân dung + góc rộng (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Dimensity 7050 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + tele chân dung + góc rộng (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"67W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Chân dung đẹp\", \"Sạc nhanh\"]', 12990000.00, 14550000.00, 0.0, 0, 54, 'oppo-reno11.jpg', 'OPPO VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(21, 4, 'OPPO Reno10 5G 256GB', 'OP-R10-256', 'OPPO Reno10 5G 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.7 inch, hiệu năng Snapdragon/Dimensity (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera Camera chân dung (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon/Dimensity (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8/12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"Camera chân dung (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"67W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Thiết kế mỏng nhẹ\", \"Chụp người nổi bật\"]', 10990000.00, 12310000.00, 0.0, 0, 45, 'oppo-reno10.jpg', 'OPPO VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59');
INSERT INTO `products` (`id`, `category_id`, `name`, `sku`, `description`, `specifications`, `features`, `price`, `original_price`, `rating`, `rating_count`, `stock`, `image_url`, `supplier_name`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
(22, 4, 'OPPO A78 5G 128GB', 'OP-A78-128', 'OPPO A78 5G 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.56 inch, hiệu năng Dimensity 700 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 50MP + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.56 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"HD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Dimensity 700 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"33W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Hỗ trợ 5G\", \"Pin trâu\"]', 6990000.00, 8040000.00, 0.0, 0, 75, 'oppo-a78.jpg', 'OPPO VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 00:59:43'),
(23, 4, 'OPPO A58 128GB', 'OP-A58-128', 'OPPO A58 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.72 inch, hiệu năng Dimensity 700 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 50MP + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.72 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Dimensity 700 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"6/8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"33W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Màn lớn dễ nhìn\", \"Loa to (tham khảo)\"]', 5490000.00, 6310000.00, 0.0, 0, 90, 'oppo-a58.jpg', 'OPPO VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(24, 5, 'Vivo X100 Pro 256GB', 'VV-X100P-256', 'Vivo X100 Pro 256GB là lựa chọn flagship với màn hình 6.78 inch, hiệu năng Dimensity 9300 (tham khảo), bộ nhớ 256GB. Thiết kế Khung kim loại, camera Camera ZEISS cao cấp (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.78 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"1.5K\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Dimensity 9300 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12/16GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"Camera ZEISS cao cấp (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5400mAh (tham khảo)\"}, {\"name\": \"Sạc nhanh\", \"value\": \"100W\"}, {\"name\": \"Sạc không dây\", \"value\": \"Sạc không dây (tham khảo)\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Chụp chân dung đẹp\", \"Quay video ổn định\"]', 27990000.00, 29950000.00, 0.0, 0, 25, 'vivo-x100-pro.jpg', 'Vivo VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(25, 5, 'Vivo V30 5G 256GB', 'VV-V30-256', 'Vivo V30 5G 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.78 inch, hiệu năng Snapdragon 7 Gen 3 (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera 50MP OIS + góc rộng (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.78 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 7 Gen 3 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP OIS + góc rộng (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"50MP (tham khảo)\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"80W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Camera selfie mạnh\", \"Sạc nhanh 80W\"]', 12990000.00, 14550000.00, 0.0, 0, 49, 'vivo-v30.jpg', 'Vivo VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-12 02:10:36'),
(26, 5, 'Vivo V29e 5G 256GB', 'VV-V29E-256', 'Vivo V29e 5G 256GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.78 inch, hiệu năng Snapdragon 695 (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera 50MP OIS + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.78 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"AMOLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 695 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP OIS + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"16MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"4800mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"44W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Thiết kế đẹp\", \"Chụp chân dung ổn\"]', 10990000.00, 12310000.00, 0.0, 0, 39, 'vivo-v29e.jpg', 'Vivo VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(27, 5, 'Vivo Y36 128GB', 'VV-Y36-128', 'Vivo Y36 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.64 inch, hiệu năng Snapdragon 680 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 50MP + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.64 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 680 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"16MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"44W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Pin trâu\", \"Sạc 44W tiện\"]', 5290000.00, 6080000.00, 0.0, 0, 85, 'vivo-y36.jpg', 'Vivo VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(28, 6, 'Realme GT 5 Pro 256GB', 'RM-GT5P-256', 'Realme GT 5 Pro 256GB là lựa chọn flagship với màn hình 6.78 inch, hiệu năng Snapdragon 8 Gen 3 (tham khảo), bộ nhớ 256GB. Thiết kế Khung kim loại, camera 50MP + tele + góc rộng (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.78 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"1.5K\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 8 Gen 3 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12/16GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + tele + góc rộng (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5400mAh (tham khảo)\"}, {\"name\": \"Sạc nhanh\", \"value\": \"100W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung kim loại\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Hiệu năng flagship\", \"Tản nhiệt tốt (tham khảo)\"]', 18990000.00, 20890000.00, 0.0, 0, 30, 'realme-gt5-pro.jpg', 'Realme VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(29, 6, 'Realme 12 Pro+ 5G 256GB', 'RM-12PP-256', 'Realme 12 Pro+ 5G 256GB là lựa chọn flagship với màn hình 6.7 inch, hiệu năng Snapdragon 7s Gen 2 (tham khảo), bộ nhớ 256GB. Thiết kế Khung nhựa, camera Camera tele periscope (tham khảo). Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.7 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"OLED\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 7s Gen 2 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"12GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"256GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"Camera tele periscope (tham khảo)\"}, {\"name\": \"Camera trước\", \"value\": \"32MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"67W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 256GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Zoom chân dung đẹp\", \"Sạc nhanh 67W\"]', 13990000.00, 15670000.00, 0.0, 0, 39, 'realme-12-pro-plus.jpg', 'Realme VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(30, 6, 'Realme C67 128GB', 'RM-C67-128', 'Realme C67 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.72 inch, hiệu năng Snapdragon 685 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 108MP (tham khảo) + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.72 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"120Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"FHD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 685 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"8GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"108MP (tham khảo) + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"33W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Màn 120Hz\", \"Camera 108MP\"]', 4990000.00, 5740000.00, 0.0, 0, 100, 'realme-c67.jpg', 'Realme VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(31, 6, 'Realme C53 128GB', 'RM-C53-128', 'Realme C53 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.74 inch, hiệu năng Unisoc T612 (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 50MP + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.74 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"HD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Unisoc T612 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"6GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"33W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 6\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.3\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Thiết kế mỏng\", \"Pin trâu\"]', 3990000.00, 4590000.00, 0.0, 0, 109, 'realme-c53.jpg', 'Realme VN', 1, NULL, '2026-01-08 14:05:58', '2026-01-16 01:02:58'),
(32, 7, 'Nokia G42 5G 128GB', 'NK-G42-128', 'Nokia G42 5G 128GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.56 inch, hiệu năng Snapdragon 480+ (tham khảo), bộ nhớ 128GB. Thiết kế Khung nhựa, camera 50MP + phụ. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.56 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"HD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Snapdragon 480+ (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"6GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"128GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + phụ\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 5\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.1\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 128GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Dễ sửa chữa (tham khảo)\", \"Hỗ trợ 5G\"]', 5990000.00, 6890000.00, 0.0, 0, 45, 'nokia-g42.jpg', 'Nokia / HMD', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(33, 7, 'Nokia G22 64GB', 'NK-G22-64', 'Nokia G22 64GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.52 inch, hiệu năng Unisoc T606 (tham khảo), bộ nhớ 64GB. Thiết kế Khung nhựa, camera 50MP + 2MP + 2MP. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.52 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"90Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"HD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Unisoc T606 (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"4GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"64GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + 2MP + 2MP\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5050mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"20W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 5\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.1\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 64GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Pin bền\", \"Android gần thuần\"]', 3490000.00, 4010000.00, 0.0, 0, 60, 'nokia-g22.jpg', 'Nokia / HMD', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59'),
(34, 7, 'Nokia C32 64GB', 'NK-C32-64', 'Nokia C32 64GB là lựa chọn phù hợp đa nhu cầu với màn hình 6.5 inch, hiệu năng Unisoc (tham khảo), bộ nhớ 64GB. Thiết kế Khung nhựa, camera 50MP + 2MP. Thông số trong phần chi tiết mang tính tham khảo để demo/chụp hình.', '{\"Màn hình\": [{\"name\": \"Kích thước\", \"value\": \"6.5 inch\"}, {\"name\": \"Công nghệ\", \"value\": \"IPS LCD\"}, {\"name\": \"Tần số quét\", \"value\": \"60Hz\"}, {\"name\": \"Độ phân giải\", \"value\": \"HD+\"}], \"Hiệu năng\": [{\"name\": \"Chip\", \"value\": \"Unisoc (tham khảo)\"}, {\"name\": \"RAM\", \"value\": \"4GB (tham khảo)\"}, {\"name\": \"Bộ nhớ trong\", \"value\": \"64GB\"}, {\"name\": \"Hệ điều hành\", \"value\": \"Android (tuỳ phiên bản)\"}], \"Camera\": [{\"name\": \"Camera sau\", \"value\": \"50MP + 2MP\"}, {\"name\": \"Camera trước\", \"value\": \"8MP\"}, {\"name\": \"Tính năng\", \"value\": \"Chụp đêm, HDR, quay video (tham khảo)\"}], \"Pin & Sạc\": [{\"name\": \"Dung lượng pin\", \"value\": \"5000mAh\"}, {\"name\": \"Sạc nhanh\", \"value\": \"10W\"}, {\"name\": \"Sạc không dây\", \"value\": \"—\"}], \"Kết nối\": [{\"name\": \"SIM\", \"value\": \"2 SIM\"}, {\"name\": \"Mạng di động\", \"value\": \"5G\"}, {\"name\": \"Wi‑Fi\", \"value\": \"Wi‑Fi 5\"}, {\"name\": \"Bluetooth\", \"value\": \"Bluetooth 5.1\"}, {\"name\": \"Cổng sạc\", \"value\": \"USB‑C\"}], \"Thiết kế\": [{\"name\": \"Chất liệu\", \"value\": \"Khung nhựa\"}, {\"name\": \"Kháng nước/ bụi\", \"value\": \"—\"}, {\"name\": \"Ghi chú\", \"value\": \"Thông số mang tính tham khảo, có thể thay đổi theo phiên bản.\"}]}', '[\"Phiên bản 64GB phù hợp lưu trữ thoải mái cho ảnh, video và ứng dụng.\", \"Màn hình sáng, màu sắc tốt; thao tác cuộn mượt (tuỳ tần số quét).\", \"Hiệu năng đáp ứng tốt từ cơ bản đến nâng cao (tuỳ chip).\", \"Camera chụp nhanh, màu sắc dễ dùng; có chế độ chụp đêm (tham khảo).\", \"Pin đủ dùng cả ngày; hỗ trợ sạc nhanh giúp tiết kiệm thời gian.\", \"Hỗ trợ 5G và kết nối ổn định cho học tập, làm việc và giải trí.\", \"Giá rẻ dễ tiếp cận\"]', 2690000.00, 3090000.00, 0.0, 0, 80, 'nokia-c32.jpg', 'Nokia / HMD', 1, NULL, '2026-01-08 14:05:58', '2026-01-08 14:05:59');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `remember_tokens`
--

CREATE TABLE `remember_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `selector` varchar(64) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `remember_tokens`
--

INSERT INTO `remember_tokens` (`id`, `user_id`, `selector`, `token_hash`, `expires_at`, `created_at`) VALUES
(1, 2, 'sel_2_demo_0000000000000000000000000000000000000000000000000000', '8f5c2c7a7e6c0f2b6d0f9a7c0a8b1c2d3e4f5061728394a5b6c7d8e9f0a1b2c3', '2026-02-07 21:05:58', '2026-01-08 14:05:58'),
(2, 3, 'sel_3_demo_0000000000000000000000000000000000000000000000000000', '1a2b3c4d5e6f708192a3b4c5d6e7f8091a2b3c4d5e6f708192a3b4c5d6e7f809', '2026-01-22 21:05:58', '2026-01-08 14:05:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `comment` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `title`, `comment`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 5, 'Rất hài lòng', 'Máy đẹp, pin tốt, camera ổn. Giao hàng nhanh.', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(2, 3, 1, 4, 'Ổn áp', 'Giá hơi cao nhưng chất lượng xứng đáng.', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(3, 2, 3, 5, 'Đáng tiền', 'Mượt, màn đẹp, loa to.', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 3, 7, 5, 'Quá mạnh', 'Chụp ảnh đỉnh, hiệu năng rất tốt.', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(5, 2, 16, 4, 'Ngon trong tầm giá', 'Màn 120Hz thích, camera OK.', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(6, 3, 14, 4, 'Máy đẹp', 'Thiết kế sang, trải nghiệm tốt.', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user`
--

CREATE TABLE `user` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user`
--

INSERT INTO `user` (`id`, `email`, `password`, `fullname`, `phone`, `address`, `avatar`, `dob`, `gender`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin@gmail.com', '$2y$10$lwXSG.2iyUdlJLwZNQUNI.bLqFFpoww/EY2mTyWHZtN0KjJl3YIo.', 'Admin Shop', '0901234567', 'Quận 1, TP.HCM', '/uploads/avatars/user_1_1768190373_c934aaba.png', NULL, NULL, 'admin', '2026-01-08 14:05:58', '2026-01-12 03:59:33'),
(2, 'user1@gmail.com', '$2y$10$ITqhjak/5b1C.nCCLE/GgeyPn/BZ8kWdZyfvh38neZNlIqEhHr0uK', 'Nguyễn Văn A', '0912345678', 'Quận 7, TP.HCM', NULL, NULL, NULL, 'customer', '2026-01-08 14:05:58', '2026-01-09 03:21:48'),
(3, 'user2@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Trần Thị B', '0923456789', 'Quận Thủ Đức, TP.HCM', NULL, NULL, NULL, 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 'minh.nguyen@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Nguyễn Minh', '0901110001', 'Quận 3, TP.HCM', NULL, NULL, 'male', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(5, 'lan.tran@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Trần Thị Lan', '0901110002', 'Quận 10, TP.HCM', NULL, NULL, 'female', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(6, 'hoang.le@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Lê Hoàng', '0901110003', 'Thủ Đức, TP.HCM', NULL, NULL, 'male', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(7, 'thu.ngo@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Ngô Thu', '0901110004', 'Bình Thạnh, TP.HCM', NULL, NULL, 'female', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(8, 'khoa.pham@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Phạm Quốc Khoa', '0901110005', 'Gò Vấp, TP.HCM', NULL, NULL, 'male', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(9, 'anh.vo@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Võ Ngọc Anh', '0901110006', 'Tân Bình, TP.HCM', NULL, NULL, 'female', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(10, 'huy.bui@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Bùi Đức Huy', '0901110007', 'Quận 7, TP.HCM', NULL, NULL, 'male', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(11, 'mai.dang@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Đặng Thu Mai', '0901110008', 'Quận 5, TP.HCM', NULL, NULL, 'female', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(12, 'tuan.do@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Đỗ Minh Tuấn', '0901110009', 'Quận 12, TP.HCM', NULL, NULL, 'male', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(13, 'linh.ho@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Hồ Khánh Linh', '0901110010', 'Phú Nhuận, TP.HCM', NULL, NULL, 'female', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(14, 'son.vu@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Vũ Thanh Sơn', '0901110011', 'Bình Tân, TP.HCM', NULL, NULL, 'male', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(15, 'vy.nguyen@gmail.com', '$2y$10$fWskljTruLX4DeqeZhYta.JqTI5H.UT0eQHpvxHCrjcU6EPB5lROS', 'Nguyễn Bảo Vy', '0901110012', 'Quận 1, TP.HCM', NULL, NULL, 'female', 'customer', '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(16, 'test@example.com', '$2y$10$GA34K8MMkrLHNfOxJW43v.zCXkFPQWSdT7h85qnxz6kRYkaFT96MS', 'khiem vo', '0982349594', 'ThuDuc', NULL, NULL, NULL, 'customer', '2026-01-08 14:13:58', '2026-01-12 03:54:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `receiver_name` varchar(100) NOT NULL,
  `receiver_phone` varchar(20) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `receiver_name`, `receiver_phone`, `address_line`, `ward`, `district`, `city`, `note`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 2, 'Nguyễn Văn A', '0912345678', '123 Đường ABC', 'Phường 1', 'Quận 7', 'TP.HCM', 'Giao giờ hành chính', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(2, 3, 'Trần Thị B', '0923456789', '45 Nguyễn Huệ', 'Phường Bến Nghé', 'Quận 1', 'TP.HCM', 'Gọi trước khi giao', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(3, 4, 'Nguyễn Minh', '0901110001', '104 Đường Demo', 'Phường 1', 'Quận 3', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(4, 5, 'Trần Thị Lan', '0901110002', '105 Đường Demo', 'Phường 1', 'Quận 10', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(5, 6, 'Lê Hoàng', '0901110003', '106 Đường Demo', 'Phường 1', 'TP. Thủ Đức', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(6, 7, 'Ngô Thu', '0901110004', '107 Đường Demo', 'Phường 1', 'Bình Thạnh', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(7, 8, 'Phạm Quốc Khoa', '0901110005', '108 Đường Demo', 'Phường 1', 'Gò Vấp', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(8, 9, 'Võ Ngọc Anh', '0901110006', '109 Đường Demo', 'Phường 1', 'Tân Bình', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(9, 10, 'Bùi Đức Huy', '0901110007', '110 Đường Demo', 'Phường 1', 'Quận 7', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(10, 11, 'Đặng Thu Mai', '0901110008', '111 Đường Demo', 'Phường 1', 'Quận 5', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(11, 12, 'Đỗ Minh Tuấn', '0901110009', '112 Đường Demo', 'Phường 1', 'Quận 12', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(12, 13, 'Hồ Khánh Linh', '0901110010', '113 Đường Demo', 'Phường 1', 'Phú Nhuận', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(13, 14, 'Vũ Thanh Sơn', '0901110011', '114 Đường Demo', 'Phường 1', 'Bình Tân', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58'),
(14, 15, 'Nguyễn Bảo Vy', '0901110012', '115 Đường Demo', 'Phường 1', 'Quận 1', 'TP.HCM', 'Địa chỉ mẫu để test', 1, '2026-01-08 14:05:58', '2026-01-08 14:05:58');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `flash_sale_items`
--
ALTER TABLE `flash_sale_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_flash_sale_date_product` (`sale_date`,`product_id`),
  ADD KEY `idx_flash_sale_date` (`sale_date`),
  ADD KEY `idx_flash_sale_product` (`product_id`);

--
-- Chỉ mục cho bảng `home_banners`
--
ALTER TABLE `home_banners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_position_slot` (`position`,`slot`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_payment_trans_id` (`payment_trans_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order` (`order_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reset_email_selector` (`email`,`selector`),
  ADD KEY `idx_reset_email` (`email`),
  ADD KEY `fk_reset_user` (`user_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_products_deleted_at` (`deleted_at`),
  ADD KEY `idx_products_is_active` (`is_active`);

--
-- Chỉ mục cho bảng `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_remember_selector` (`selector`),
  ADD KEY `idx_remember_user` (`user_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reviews_product` (`product_id`),
  ADD KEY `idx_reviews_user` (`user_id`),
  ADD KEY `idx_reviews_product_approved` (`product_id`,`is_approved`);

--
-- Chỉ mục cho bảng `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Chỉ mục cho bảng `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_addresses_user` (`user_id`),
  ADD KEY `idx_user_addresses_default` (`user_id`,`is_default`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `flash_sale_items`
--
ALTER TABLE `flash_sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `home_banners`
--
ALTER TABLE `home_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `remember_tokens`
--
ALTER TABLE `remember_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `user`
--
ALTER TABLE `user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `fk_reset_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD CONSTRAINT `fk_remember_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `fk_user_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
