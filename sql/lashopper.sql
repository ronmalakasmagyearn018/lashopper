-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2026 at 05:41 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lashopper`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT '',
  `product_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `email`, `product_id`, `title`, `img`, `unit_price`, `quantity`, `added_date`) VALUES
(1, 43, '', 2, 'Men\'s Polo Shirt', 'men2.png', 399.00, 1, '2026-04-24 11:39:22'),
(2, 41, '', 47, 'Konzert Amplifier', 'homeapp7.png', 7199.00, 1, '2026-04-24 13:08:39'),
(3, 41, '', 22, 'Samsung S24 Ultra 512GB', 'gadget6.png', 84950.00, 1, '2026-04-24 13:53:33'),
(4, 41, 'ronlouiemagsipoc210@gmail.com', 19, 'Apple MacBook Pro', 'gadget3.png', 99990.00, 1, '2026-04-24 13:56:06'),
(5, 41, 'ronlouiemagsipoc210@gmail.com', 71, 'Glass Pitcher', 'kitchen7.png', 350.00, 1, '2026-04-24 15:13:01'),
(6, 41, 'ronlouiemagsipoc210@gmail.com', 106, 'Cat Litter Sand 5kg', 'pets2.png', 450.00, 1, '2026-04-24 15:22:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending',
  `total_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orderss`
--

CREATE TABLE `orderss` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT '',
  `product_id` int(11) NOT NULL,
  `product_title` varchar(255) NOT NULL,
  `product_img` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT 36.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT 'cod',
  `seller_message` text DEFAULT NULL,
  `delivery_address` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `order_date` datetime DEFAULT current_timestamp(),
  `received_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderss`
--

INSERT INTO `orderss` (`id`, `user_id`, `email`, `product_id`, `product_title`, `product_img`, `quantity`, `unit_price`, `shipping_fee`, `total_amount`, `payment_method`, `seller_message`, `delivery_address`, `status`, `order_date`, `received_at`) VALUES
(11, 42, '', 67, 'Non-Stick Pan Set', 'http://localhost/PHP%20proj/LaShoppers/kitchen3.png', 1, 1300.00, 36.00, 1336.00, 'cod', '', '001 M Dela Vega st, Brgy.Third District, Jala-jala, Rizal, 1990', 'pending', '2026-04-23 13:23:55', NULL),
(12, 43, '', 17, 'iPhone 17 Pro Max 1TB', 'http://localhost/PHP%20proj/LaShoppers/gadget1.png', 1, 109999.00, 36.00, 110035.00, 'cod', '', '001 M Dela Vega st, Brgy.Third District, Jala-jala, Rizal, 1990', 'pending', '2026-04-23 13:31:21', NULL),
(13, 43, '', 55, 'Baguio Cooking Oil 1L', 'http://localhost/PHP%20proj/LaShoppers/essentials7.png', 1, 167.00, 36.00, 203.00, 'cod', '', '001 M Dela Vega st, Brgy.Third District, Jala-jala, Rizal, 1990', 'cancelled', '2026-04-24 11:37:02', NULL),
(14, 41, '', 62, 'S26 Formula Milk', 'http://localhost/PHP%20proj/LaShoppers/kids6.png', 1, 3199.00, 36.00, 3235.00, 'cod', '', '001 M Dela Vega st, Brgy.Third District, Jala-jala, Rizal, 1990', 'cancelled', '2026-04-24 12:58:38', NULL),
(15, 41, '', 22, 'Samsung S24 Ultra 512GB', 'http://localhost/PHP%20proj/LaShoppers/gadget6.png', 1, 84950.00, 36.00, 84986.00, 'cod', '', '001 M Dela Vega st, Brgy.Third District, Jala-jala, Rizal, 1990', 'cancelled', '2026-04-24 13:06:32', NULL),
(16, 41, '', 43, 'Panasonic Washing Machine', 'http://localhost/PHP%20proj/LaShoppers/homeapp3.png', 1, 2500.00, 36.00, 2536.00, 'cod', '', '001 M Dela Vega st, Brgy.Third District, Jala-jala, Rizal, 1990', 'pending', '2026-04-24 13:16:01', NULL),
(17, 41, 'ronlouiemagsipoc210@gmail.com', 47, 'Konzert Amplifier', 'http://localhost/PHP%20proj/LaShoppers/homeapp7.png', 1, 7199.00, 36.00, 7235.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'pending', '2026-04-24 14:21:53', NULL),
(18, 41, 'ronlouiemagsipoc210@gmail.com', 115, 'Desktop Stapler', 'http://localhost/PHP%20proj/LaShoppers/office3.png', 1, 150.00, 36.00, 186.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'pending', '2026-04-24 14:37:08', NULL),
(19, 41, 'ronlouiemagsipoc210@gmail.com', 115, 'Desktop Stapler', 'http://localhost/PHP%20proj/LaShoppers/office3.png', 1, 150.00, 36.00, 186.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'cancelled', '2026-04-24 14:37:22', NULL),
(20, 41, 'ronlouiemagsipoc210@gmail.com', 19, 'Apple MacBook Pro', 'http://localhost/PHP%20proj/LaShoppers/gadget3.png', 1, 99990.00, 36.00, 100026.00, 'cod', '', '38 Linaluz St., Brgy. Tayuman, Binangonan, Philippines, 1940', 'pending', '2026-04-24 14:45:14', NULL),
(21, 41, 'ronlouiemagsipoc210@gmail.com', 73, 'Cordless Drill Set', 'http://localhost/PHP%20proj/LaShoppers/tools1.png', 1, 2900.00, 36.00, 2936.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'pending', '2026-04-24 15:05:42', NULL),
(22, 41, 'ronlouiemagsipoc210@gmail.com', 2, 'Men\'s Polo Shirt', 'http://localhost/PHP%20proj/LaShoppers/men2.png', 1, 399.00, 36.00, 435.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'pending', '2026-04-24 15:12:47', NULL),
(23, 41, 'ronlouiemagsipoc210@gmail.com', 106, 'Cat Litter Sand 5kg', 'http://localhost/PHP%20proj/LaShoppers/pets2.png', 1, 450.00, 36.00, 486.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'received', '2026-04-24 15:22:12', '2026-05-08 09:15:32'),
(24, 41, 'ronlouiemagsipoc210@gmail.com', 128, 'Neck Pillow', 'http://localhost/PHP%20proj/LaShoppers/travel8.png', 1, 150.00, 36.00, 186.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'cancelled', '2026-04-24 15:36:35', NULL),
(25, 41, 'ronlouiemagsipoc210@gmail.com', 88, 'Cycling Gloves', 'http://localhost/PHP%20proj/LaShoppers/sports8.png', 1, 199.00, 36.00, 235.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'received', '2026-04-24 15:44:40', '2026-05-08 06:03:52'),
(26, 45, 'marcjayvinmagsipoc@gmail.com', 17, 'iPhone 17 Pro Max 1TB', 'http://localhost/PHP%20proj/LaShoppers/gadget1.png', 5, 109999.00, 36.00, 550031.00, 'cod', 'pakibilisan po', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'pending', '2026-04-24 20:59:35', NULL),
(27, 47, 'reynolddelacruz1025@gmail.com', 19, 'Apple MacBook Pro', 'http://localhost/PHP%20proj/LaShoppers/gadget3.png', 1, 99990.00, 36.00, 100026.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'delivered', '2026-05-05 09:47:46', NULL),
(28, 47, 'reynolddelacruz1025@gmail.com', 19, 'Apple MacBook Pro', 'http://localhost/PHP%20proj/LaShoppers/gadget3.png', 1, 99990.00, 36.00, 100026.00, 'cod', '', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', 'delivered', '2026-05-05 12:36:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_cancellations`
--

CREATE TABLE `order_cancellations` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT '',
  `product_title` varchar(255) DEFAULT NULL,
  `cancelled_at` datetime DEFAULT current_timestamp(),
  `reason` varchar(255) DEFAULT 'Cancelled by customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_cancellations`
--

INSERT INTO `order_cancellations` (`id`, `order_id`, `user_id`, `email`, `product_title`, `cancelled_at`, `reason`) VALUES
(1, 14, 41, '', 'S26 Formula Milk', '2026-04-24 12:58:50', 'No reason provided'),
(2, 15, 41, '', 'Samsung S24 Ultra 512GB', '2026-04-24 13:06:48', 'Ordered by mistake'),
(3, 19, 41, 'ronlouiemagsipoc210@gmail.com', 'Desktop Stapler', '2026-04-24 14:37:37', 'Ordered by mistake'),
(4, 24, 41, 'ronlouiemagsipoc210@gmail.com', 'Neck Pillow', '2026-04-24 15:36:49', 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `price_at_purchase` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `code` varchar(6) NOT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `reset_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `email`, `code`, `is_verified`, `created_at`, `reset_at`) VALUES
(7, 41, 'ronlouiemagsipoc210@gmail.com', '028157', 1, '2026-04-24 20:19:01', '2026-04-24 20:19:40'),
(8, 41, 'ronlouiemagsipoc210@gmail.com', '783082', 1, '2026-04-24 20:22:48', '2026-04-24 20:23:33'),
(9, 45, 'marcjayvinmagsipoc@gmail.com', '172203', 1, '2026-04-24 21:11:37', '2026-04-24 21:12:31'),
(10, 41, 'ronlouiemagsipoc210@gmail.com', '510378', 1, '2026-05-07 09:33:38', '2026-05-07 09:34:23');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `review_count` int(11) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 100,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `price`, `category`, `description`, `img`, `rating`, `review_count`, `stock`, `is_active`, `created_at`, `updated_at`) VALUES
(0, 'CCTV Camera', 799.99, 'Gadgets', 'The best CCTV', 'uploads/products/prod_1778192650_050964e6.jpg', NULL, NULL, 0, 1, '2026-05-08 06:24:34', '2026-05-08 09:14:56'),
(1, 'Premium Men\'s T-Shirt', 199.00, 'men_fashion', 'Soft and comfortable cotton t-shirt for daily wear.', 'men1.png', 4.5, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 09:00:47'),
(2, 'Men\'s Polo Shirt', 399.00, 'men_fashion', 'Classic pique polo perfect for smart casual outfits.', 'men2.png', 4.2, 88, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(3, 'Men\'s Shorts', 150.00, 'men_fashion', 'Lightweight and breathable shorts for summer use.', 'men3.png', 4.8, 210, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(4, 'Men\'s Cargo Pants', 200.00, 'men_fashion', 'Durable cargo pants with multiple utility pockets.', 'men4.png', 3.9, 45, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(5, 'Seiko Men\'s Watch', 999.00, 'men_fashion', 'Elegant stainless steel Seiko wristwatch.', 'men5.png', 4.6, 12, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(6, 'Nike Shoes Limited Edition', 799.00, 'men_fashion', 'Limited edition Nike running shoes.', 'men6.png', 4.4, 78, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(7, 'Levis 501 Men\'s Jeans', 550.00, 'men_fashion', 'Original straight-fit Levi\'s 501 jeans.', 'men7.png', 4.7, 35, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(8, 'Nathaniel Wallet for Men', 100.00, 'men_fashion', 'Compact genuine leather wallet with RFID protection.', 'men8.png', 4.0, 15, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(9, 'Summer Dress', 799.00, 'women_fashion', 'Light and elegant summer dress for any occasion.', 'women1.png', 4.3, 60, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(10, 'Lovito Casual Tops For Women', 379.00, 'women_fashion', 'Stylish and comfortable casual Lovito top.', 'women2.png', 4.1, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(11, 'Denim Short Skirt', 149.00, 'women_fashion', 'Trendy and comfortable denim mini skirt.', 'women3.png', 4.5, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(12, 'Loose Cotton T-Shirt', 250.00, 'women_fashion', 'Soft oversized cotton shirt for daily wear.', 'women4.png', 4.9, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(13, 'Floral Women\'s Dress', 399.00, 'women_fashion', 'Floral printed dress with a relaxed fit.', 'women5.png', 4.2, 75, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(14, 'Cotton High Waisted Short', 199.00, 'women_fashion', 'High-waisted cotton shorts perfect for casual wear.', 'women6.png', 4.6, 130, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(15, 'Knit Cardigan Sky Blue', 999.00, 'women_fashion', 'Soft knit cardigan in sky blue color.', 'women7.png', 4.0, 20, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(16, 'Cotton V-Neck Shirt', 179.00, 'women_fashion', 'Lightweight v-neck cotton shirt.', 'women8.png', 4.4, 85, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(17, 'iPhone 17 Pro Max 1TB', 109999.00, 'gadgets', 'Apple\'s latest flagship with advanced Pro camera.', 'gadget1.png', 4.9, 50, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(18, 'iPad M4 Pro 512GB', 78000.00, 'gadgets', 'Ultra-fast M4-powered iPad for productivity.', 'gadget2.png', 4.7, 30, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(19, 'Apple MacBook Pro', 99990.00, 'gadgets', 'Powerful laptop ideal for creators and professionals.', 'gadget3.png', 4.8, 45, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(20, 'Gaming Headphones', 950.00, 'gadgets', 'RGB gaming headset with high-quality sound.', 'gadget4.png', 4.0, 120, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(21, 'Xiaomi Pad 6 256GB', 20999.00, 'gadgets', 'Fast and lightweight tablet with 256GB storage.', 'gadget5.png', 4.3, 80, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(22, 'Samsung S24 Ultra 512GB', 84950.00, 'gadgets', 'Premium Samsung flagship with pro-grade camera.', 'gadget6.png', 4.6, 65, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(23, 'DJI Mini 4 Pro', 42399.00, 'gadgets', '4K aerial drone with advanced stabilization.', 'gadget7.png', 4.5, 25, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(24, 'Gaming Mouse', 799.00, 'gadgets', 'Ergonomic gaming mouse with high DPI sensitivity.', 'gadget8.png', 4.1, 95, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(25, 'Face Mask (50pcs)', 119.00, 'health', 'Disposable protective face masks.', 'health1.png', 4.5, 500, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(26, 'Biogesic Paracetamol', 49.00, 'health', 'Relieves headache, fever, and body pain.', 'health2.png', 4.8, 800, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(27, 'Multivitamins', 250.00, 'health', 'Daily vitamins for energy and immunity.', 'health3.png', 4.3, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(28, 'Cherifer', 150.00, 'health', 'Growth vitamins for children and teens.', 'health4.png', 4.6, 250, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(29, 'Nebulizer', 899.00, 'health', 'Portable nebulizer for respiratory relief.', 'health5.png', 4.0, 50, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(30, 'Indoplas BP Monitor', 799.00, 'health', 'Digital blood pressure monitor.', 'health6.png', 4.4, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(31, 'Indoplas Sugar Monitor', 339.00, 'health', 'Portable blood glucose monitoring device.', 'health7.png', 4.2, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(32, 'Digital Thermometer', 119.00, 'health', 'Fast and accurate digital temperature reading.', 'health8.png', 4.7, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(33, 'Careline Face Powder', 149.00, 'beauty', 'Lightweight matte finish face powder.', 'beauty1.png', 4.1, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(34, 'Careline Matte Lipstick', 249.00, 'beauty', 'Long-lasting matte lipstick.', 'beauty2.png', 4.5, 220, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(35, 'J.M.C.Y Eyeliner Pen', 199.00, 'beauty', 'Precision waterproof eyeliner pen.', 'beauty3.png', 4.4, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(36, 'BLK Blush On', 249.00, 'beauty', 'Highly pigmented blush for natural glow.', 'beauty4.png', 4.7, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(37, 'Eye Shadow Palette', 349.00, 'beauty', 'High-protection SPF 50 sunscreen.', 'beauty5.png', 4.3, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(38, 'Nivea Body Lotion', 329.00, 'beauty', 'Deep cleansing facial wash.', 'beauty6.png', 4.6, 140, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(39, 'Maybelline Foundation', 340.00, 'beauty', 'Gentle cleansing makeup remover.', 'beauty7.png', 4.2, 160, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(40, 'Cetaphil Moisturizer', 399.00, 'beauty', 'Natural-looking long-lasting lip tint.', 'beauty8.png', 4.8, 250, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(41, 'Samsung 50-Inch Smart TV', 29000.00, 'home_appliances', '50-inch 4K Ultra HD Smart TV.', 'homeapp1.png', 4.5, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(42, 'Standard Stand Fan', 1399.00, 'home_appliances', 'High-speed oscillating stand fan.', 'homeapp2.png', 4.1, 350, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(43, 'Panasonic Washing Machine', 2500.00, 'home_appliances', 'Compact washing machine for home use.', 'homeapp3.png', 4.3, 120, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(44, 'Toshiba Microwave', 4199.00, 'home_appliances', 'Efficient microwave oven for fast cooking.', 'homeapp4.png', 4.6, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(45, 'LG Double Door Refrigerator', 44999.00, 'home_appliances', 'Energy-efficient double-door refrigerator.', 'homeapp5.png', 4.8, 50, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(46, 'Raf Vacuum Cleaner', 1299.00, 'home_appliances', 'Portable and powerful vacuum cleaner.', 'homeapp6.png', 4.2, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(47, 'Konzert Amplifier', 7199.00, 'home_appliances', 'High-performance audio amplifier.', 'homeapp7.png', 4.4, 60, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(48, 'Whirlpool Aircon', 32599.00, 'home_appliances', 'Energy-saving window air conditioner.', 'homeapp8.png', 4.7, 40, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(49, '5kg Premium Rice', 280.00, 'essentials', 'High-quality long-grain rice.', 'essentials1.png', 4.9, 900, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(50, 'Canned Goods (15 pack)', 589.00, 'essentials', '15 cans of tuna flakes in oil.', 'essentials2.png', 4.5, 450, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(51, 'Joy Dishwashing Liquid', 150.00, 'essentials', 'Effective grease-cutting dishwashing liquid.', 'essentials3.png', 4.7, 600, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(52, 'Downy Laundry Detergent', 350.00, 'essentials', 'Deep-cleaning laundry detergent.', 'essentials4.png', 4.3, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(53, 'Nescafe Yung Puro', 315.00, 'essentials', 'Classic instant coffee mix.', 'essentials5.png', 4.6, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(54, 'Brown Sugar 1kg', 65.00, 'essentials', 'Fine and natural brown sugar.', 'essentials6.png', 4.1, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(55, 'Baguio Cooking Oil 1L', 167.00, 'essentials', 'Purified 1-liter cooking oil.', 'essentials7.png', 4.4, 250, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(56, 'Wilkins Distilled Water 7L', 89.00, 'essentials', 'High-quality 7L distilled water.', 'essentials8.png', 4.8, 550, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(57, 'Baby Diapers', 450.00, 'kids_baby', 'Super absorbent XXL baby diapers.', 'kids1.png', 4.7, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(58, 'Baby Milk Bottle', 120.00, 'kids_baby', 'Anti-colic baby milk bottle.', 'kids2.png', 4.4, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(59, 'Krib', 4799.00, 'kids_baby', 'Wooden educational building blocks.', 'kids3.png', 4.6, 80, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(60, 'Baby Walker', 2750.00, 'kids_baby', 'Soft and breathable cotton pajamas.', 'kids4.png', 4.2, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(61, 'New born Clothes', 380.00, 'kids_baby', 'Gentle moisturizing baby lotion.', 'kids5.png', 4.8, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(62, 'S26 Formula Milk', 3199.00, 'kids_baby', 'Soft and alcohol-free baby wipes.', 'kids6.png', 4.5, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(63, 'New Born Towel', 220.00, 'kids_baby', 'Soft and lightweight toddler shoes.', 'kids7.png', 4.1, 130, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(64, 'Baby Wipes', 99.00, 'kids_baby', 'Tear-free baby shampoo formula.', 'kids8.png', 4.9, 400, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(65, 'Standard Blender', 950.00, 'kitchenware', 'Durable and easy-to-clean blender.', 'kitchen1.png', 4.3, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(66, 'Standard Rice Cooker', 1200.00, 'kitchenware', 'Complete ceramic dinnerware set.', 'kitchen2.png', 4.7, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(67, 'Non-Stick Pan Set', 1300.00, 'kitchenware', 'Set of four ceramic coffee mugs.', 'kitchen3.png', 4.5, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(68, 'Philips Coffee Maker', 840.00, 'kitchenware', 'Insulated tumbler that keeps drinks hot or cold.', 'kitchen4.png', 4.1, 120, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(69, 'Diamond Non-Stick Pan', 649.00, 'kitchenware', 'Sharp and durable stainless steel kitchen knife.', 'kitchen5.png', 4.8, 210, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(70, 'Coffee Mug Set', 299.00, 'kitchenware', 'Thick and durable food-grade cutting board.', 'kitchen6.png', 4.6, 100, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(71, 'Glass Pitcher', 350.00, 'kitchenware', '1.5L transparent glass water pitcher.', 'kitchen7.png', 4.2, 160, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(72, 'Wooden Cutting Board', 150.00, 'kitchenware', 'Eco-friendly wooden kitchen utensils.', 'kitchen8.png', 4.4, 75, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(73, 'Cordless Drill Set', 2900.00, 'tools', 'Rechargeable cordless drill with complete accessories.', 'tools1.png', 4.7, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(74, 'Multitool Kit', 599.00, 'tools', 'Compact multitool repair kit.', 'tools2.png', 4.2, 130, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(75, 'Measuring Tape 5m', 100.00, 'tools', 'Durable 5-meter measuring tape.', 'tools3.png', 4.5, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(76, 'Safety Gloves', 80.00, 'tools', 'Protective heavy-duty work gloves.', 'tools4.png', 4.0, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(77, 'Hammer', 220.00, 'tools', 'Durable claw hammer for general use.', 'tools5.png', 4.3, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(78, 'Screwdriver Set', 199.00, 'tools', '6-piece precision screwdriver set.', 'tools6.png', 4.6, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(79, 'Pliers', 150.00, 'tools', 'Non-slip grip multipurpose pliers.', 'tools7.png', 4.1, 80, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(80, 'Wrench Set', 299.00, 'tools', 'Durable adjustable wrench set.', 'tools8.png', 4.8, 50, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(81, 'Basketball Size 7', 1750.00, 'sports', 'Official size 7 basketball.', 'sports1.png', 4.6, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(82, 'Running Tights', 499.00, 'sports', 'Compression running tights for comfort.', 'sports2.png', 4.2, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(83, 'Protein Powder', 2500.00, 'sports', 'High-quality whey protein supplement.', 'sports3.png', 4.8, 220, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(84, 'Water Bottle 1L', 200.00, 'sports', 'Reusable 1-liter sports water bottle.', 'sports4.png', 4.5, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(85, 'Resistance Bands', 180.00, 'sports', 'Set of 5 workout resistance bands.', 'sports5.png', 4.3, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(86, 'Jump Rope', 120.00, 'sports', 'Adjustable fitness jump rope.', 'sports6.png', 4.1, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(87, 'Yoga Block', 250.00, 'sports', 'Lightweight supportive yoga block.', 'sports7.png', 4.7, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(88, 'Cycling Gloves', 199.00, 'sports', 'Breathable padded cycling gloves.', 'sports8.png', 4.4, 140, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(89, 'Action Figure Set', 899.00, 'toys', 'Set of collectible action figures.', 'toys1.png', 4.5, 100, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(90, 'Lego Creator Set', 1200.00, 'toys', 'Advanced multi-model Lego building set.', 'toys2.png', 4.9, 80, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(91, 'Remote Control Car', 700.00, 'toys', 'High-speed remote-controlled car.', 'toys3.png', 4.3, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(92, 'Board Game Classic', 450.00, 'toys', 'Classic family board game.', 'toys4.png', 4.7, 120, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(93, 'Puzzle 500pcs', 199.00, 'toys', 'Colorful 500-piece puzzle.', 'toys5.png', 4.1, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(94, 'Stuffed Bear', 170.00, 'toys', 'Soft and cuddly teddy bear.', 'toys6.png', 4.4, 250, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(95, 'Toy Blocks Set', 250.00, 'toys', 'Colorful educational block set.', 'toys7.png', 4.6, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(96, 'Mini Robot Toy', 299.00, 'toys', 'Interactive mini robot toy.', 'toys8.png', 4.2, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(97, 'Motorcycle Helmet', 2900.00, 'automotive', 'DOT-certified motorcycle safety helmet.', 'auto1.png', 4.8, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(98, 'Car Wax Kit', 400.00, 'automotive', 'Complete car waxing kit.', 'auto2.png', 4.3, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(99, 'Engine Oil Synthetic', 1550.00, 'automotive', 'High-performance synthetic engine oil.', 'auto3.png', 4.6, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(100, 'Phone Holder Car', 199.00, 'automotive', 'Adjustable universal car phone holder.', 'auto4.png', 4.1, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(101, 'Air Freshener', 89.00, 'automotive', 'Long-lasting car air freshener.', 'auto5.png', 4.5, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(102, 'Tire Inflator', 1899.00, 'automotive', 'Portable electric tire inflator.', 'auto6.png', 4.4, 80, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(103, 'Car Vacuum', 750.00, 'automotive', 'Portable mini car vacuum cleaner.', 'auto7.png', 4.7, 120, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(104, 'Microfiber Cloth', 50.00, 'automotive', 'Soft microfiber cleaning cloth.', 'auto8.png', 4.2, 250, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(105, 'Premium Dog Food 1kg', 750.00, 'pets', 'Nutritious dry dog food.', 'pets1.png', 4.6, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(106, 'Cat Litter Sand 5kg', 450.00, 'pets', 'Fast-clumping cat litter.', 'pets2.png', 4.4, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(107, 'Pet Grooming Brush', 180.00, 'pets', 'Soft bristle grooming brush.', 'pets3.png', 4.2, 100, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(108, 'Dog Leash Heavy Duty', 300.00, 'pets', 'Durable heavy-duty dog leash.', 'pets4.png', 4.7, 130, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(109, 'Meow Mix Dry Cat Food', 499.00, 'pets', 'Nutrient-rich fish pellets.', 'pets5.png', 4.5, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(110, 'Pet Backpack Carrier', 299.00, 'pets', 'Breathable backpack carrier for small pets.', 'pets6.png', 4.3, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(111, 'Whiskas WetCat Food', 150.00, 'pets', 'Mild cleansing pet shampoo.', 'pets7.png', 4.8, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(112, 'Pet Bowl Set', 480.00, 'pets', 'Non-slip double feeding bowls.', 'pets8.png', 4.1, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(113, 'Gel Pen Set 12pcs', 99.00, 'office', 'Smooth writing gel pens.', 'office1.png', 4.5, 300, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(114, 'A4 Notebook (5 pcs)', 250.00, 'office', 'Pack of five A4-size notebooks.', 'office2.png', 4.7, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(115, 'Desktop Stapler', 150.00, 'office', 'Durable and heavy-duty stapler.', 'office3.png', 4.2, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(116, 'Ergonomic Chair', 1500.00, 'office', 'Comfortable ergonomic office chair.', 'office4.png', 4.6, 70, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(117, 'Sticky Notes', 45.00, 'office', 'Bright and colorful sticky notes.', 'office5.png', 4.3, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(118, 'Desk Organizer', 180.00, 'office', 'Multi-compartment desk organizer.', 'office6.png', 4.8, 120, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(119, 'Ballpen Box (50pcs)', 120.00, 'office', 'Box of 50 black ballpens.', 'office7.png', 4.1, 250, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(120, 'Mouse Pad XL', 199.00, 'office', 'Extra-large smooth mouse pad.', 'office8.png', 4.4, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(121, 'Travel Backpack', 1200.00, 'travel_bags', 'Waterproof multi-pocket travel backpack.', 'travel1.png', 4.7, 110, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(122, 'Hard Case Luggage 24in', 4800.00, 'travel_bags', 'Durable 24-inch hard case luggage.', 'travel2.png', 4.5, 80, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(123, 'Passport Holder RFID', 350.00, 'travel_bags', 'RFID-protected passport holder.', 'travel3.png', 4.3, 150, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(124, 'Crossbody Bag', 1699.00, 'travel_bags', 'Compact and stylish crossbody bag.', 'travel4.png', 4.6, 90, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(125, 'Duffel Bag', 599.00, 'travel_bags', 'Spacious gym and travel duffel bag.', 'travel5.png', 4.1, 130, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(126, 'Sling Bag', 299.00, 'travel_bags', 'Lightweight sling shoulder bag.', 'travel6.png', 4.4, 180, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(127, 'Travel Organizer', 199.00, 'travel_bags', 'Multi-compartment travel organizer.', 'travel7.png', 4.8, 200, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31'),
(128, 'Neck Pillow', 150.00, 'travel_bags', 'Soft memory foam travel neck pillow.', 'travel8.png', 4.2, 100, 100, 1, '2026-05-07 07:23:31', '2026-05-07 07:23:31');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT '',
  `username` varchar(100) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_title` varchar(255) DEFAULT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text NOT NULL,
  `review_date` datetime DEFAULT current_timestamp(),
  `likes` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `email`, `username`, `product_id`, `product_title`, `rating`, `comment`, `review_date`, `likes`) VALUES
(1, 42, '', 'Ron', 46, NULL, 4, 'lupet nito', '2026-04-23 13:05:39', 0),
(2, 42, '', 'Ron', 67, NULL, 4, 'malupet ito pwede pang hampas sa chismosa mong kapitbahay', '2026-04-23 13:24:37', 0),
(3, 43, '', 'Angelo', 17, NULL, 4, 'sarap gamitin', '2026-04-23 13:31:50', 0),
(4, 43, '', 'Angelo', 65, 'Standard Blender', 2, 'ngitpa', '2026-04-23 13:48:07', 0),
(5, 41, 'ronlouiemagsipoc210@gmail.com', 'Tetsuyash', 106, 'Cat Litter Sand 5kg', 4, 'lupet tumae pusa ko', '2026-04-24 15:35:54', 0),
(6, 45, 'marcjayvinmagsipoc@gmail.com', 'Jayvin', 17, 'iPhone 17 Pro Max 1TB', 5, 'grabe ang bilis 1terabite fully paid pang sampal sa mahihirap at mayayabang ko na kaklase', '2026-04-24 21:08:59', 0);

-- --------------------------------------------------------

--
-- Table structure for table `review_likes`
--

CREATE TABLE `review_likes` (
  `id` int(11) NOT NULL,
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_likes`
--

INSERT INTO `review_likes` (`id`, `review_id`, `user_id`) VALUES
(3, 3, 45),
(2, 5, 41);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `verification_code` varchar(6) DEFAULT NULL,
  `code_expiry` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `is_verified`, `verification_code`, `code_expiry`, `created_at`) VALUES
(3, 'Louie', 'louie@gmail.com', '$2y$10$PFvFNIMDoB4Eagwv/2DZUeSj5BYMARYkDezcOHnulpIh6QoydgdGO', 0, NULL, NULL, '2026-05-07 06:45:51'),
(4, 'Angelo', 'angelo@gmail.com', '$2y$10$IqvL7mK.57P4OSbUL8JiHu1xGMHGxcX1slnC3dC1DbqqUnqCA6rw6', 0, NULL, NULL, '2026-05-07 06:45:51'),
(6, 'Jayvin', 'jayvin@gmail.com', '$2y$10$qn81ka8o6xB5iQJfy8Y5BuZOKwPV7FYQqp2JA3.i.j.jSmrYrYAcq', 1, NULL, NULL, '2026-05-07 06:45:51'),
(7, 'charlton', 'charlton@gmail.com', '$2y$10$FtZ6IECql9Mp2ODP1aYDPuUOcKApWKIpwuviROAn78DWjXRczlmhW', 1, NULL, NULL, '2026-05-07 06:45:51'),
(8, 'charl', 'charl@gmail.com', '$2y$10$QFoq2W.YfzoRbC300v0B7.VztzgAi4T7fh39ucYc23vZBcEokSwx6', 1, NULL, NULL, '2026-05-07 06:45:51'),
(9, 'snow', 'snow@gmail.com', '$2y$10$1P/c/V.1AG15lr5xlKDRaOYNomKVKXfg82aeD/oDDtPpUqba3BICq', 1, NULL, NULL, '2026-05-07 06:45:51'),
(10, 'coby', 'coby@gmail.com', '$2y$10$txhjAf2eWbGFVpGcLIvrke6qdDEFwxziworfsVM2Y3yHdkEIGt0Ou', 1, NULL, NULL, '2026-05-07 06:45:51'),
(12, 'nor', 'nor@gmail.com', '$2y$10$N0g/jjhlm/FFDFR7U7N7vOQaKe5Z5MHsqhjXw3Ur64OCkT9H2XnRq', 0, '704922', '2026-04-20 06:07:48', '2026-05-07 06:45:51'),
(13, 'gwapo', 'etit@gmail.com', '$2y$10$ViqjReXacFNYDbfNThIQIeJSonno4Aa..UtHSiih3EBoEvC1jMVmi', 0, '779899', '2026-04-20 06:15:30', '2026-05-07 06:45:51'),
(41, 'Tetsuyash', 'ronlouiemagsipoc210@gmail.com', '$2y$10$6d0ETh8.yqLqIB1X4qCHWOrFjfA..rvXhxP/VjqmhF4TMXNtyn07u', 1, '460965', '2026-04-22 09:43:56', '2026-05-07 06:45:51'),
(42, 'Ron', 'magsipocronlouie@gmail.com', '$2y$10$PFx5SFORrNUsvRAEYOJ/.Ooc6/Up2cLKqsaK1iu.lN.4PKdC9wI6K', 1, '660847', '2026-04-23 06:52:45', '2026-05-07 06:45:51'),
(43, 'Angelo', 'bunzkageru@gmail.com', '$2y$10$uJ9RIyuaspJZ0iO3qMsmEOeIataCUHsXPpBpOCm6l.SuE652rjEYG', 1, '817026', '2026-04-23 07:38:24', '2026-05-07 06:45:51'),
(45, 'Jayvin', 'marcjayvinmagsipoc@gmail.com', '$2y$10$Ow4tN9yY8JShtgMoYkNOrOJ0egGgra3AsRdiAi.Q97QahFwQXqM6u', 1, '182631', '2026-04-24 15:06:27', '2026-05-07 06:45:51'),
(47, 'Reynold', 'reynolddelacruz1025@gmail.com', '$2y$10$E0jh816AL/bHR7Y5yaS4qerEoC8D/4B90GN.Xp1R0jxs32BSShxLq', 1, '363430', '2026-05-05 03:31:57', '2026-05-07 06:45:51');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `street_no` varchar(50) DEFAULT NULL,
  `street` varchar(150) DEFAULT NULL,
  `barangay` varchar(100) NOT NULL,
  `municipality` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `full_address` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `username`, `email`, `street_no`, `street`, `barangay`, `municipality`, `country`, `zip`, `full_address`, `created_at`, `updated_at`) VALUES
(1, 41, 'Tetsuyash', 'ronlouiemagsipoc210@gmail.com', '38', 'Linaluz St.', 'San Carlos', 'Binangonan', 'Philippines', '1940', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', '2026-04-24 14:37:06', '2026-04-24 14:45:27'),
(4, 45, 'Jayvin', 'marcjayvinmagsipoc@gmail.com', '38', 'Linaluz St.', 'San Carlos', 'Binangonan', 'Philippines', '1940', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', '2026-04-24 20:59:31', '2026-04-24 20:59:31'),
(5, 47, 'Reynold', 'reynolddelacruz1025@gmail.com', '38', 'Linaluz St.', 'San Carlos', 'Binangonan', 'Philippines', '1940', '38 Linaluz St., Brgy. San Carlos, Binangonan, Philippines, 1940', '2026-05-05 09:47:39', '2026-05-05 09:47:39');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_cart_items`
-- (See below for the actual view)
--
CREATE TABLE `view_cart_items` (
`id` int(11)
,`user_id` int(11)
,`email` varchar(100)
,`product_id` int(11)
,`title` varchar(255)
,`img` varchar(255)
,`unit_price` decimal(10,2)
,`quantity` int(11)
,`added_date` datetime
);

-- --------------------------------------------------------

--
-- Structure for view `view_cart_items`
--
DROP TABLE IF EXISTS `view_cart_items`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_cart_items`  AS SELECT `c`.`id` AS `id`, `c`.`user_id` AS `user_id`, `u`.`email` AS `email`, `c`.`product_id` AS `product_id`, `c`.`title` AS `title`, `c`.`img` AS `img`, `c`.`unit_price` AS `unit_price`, `c`.`quantity` AS `quantity`, `c`.`added_date` AS `added_date` FROM (`cart_items` `c` join `users` `u` on(`c`.`user_id` = `u`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `orderss`
--
ALTER TABLE `orderss`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_cancellations`
--
ALTER TABLE `order_cancellations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `review_likes`
--
ALTER TABLE `review_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_like` (`review_id`,`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orderss`
--
ALTER TABLE `orderss`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `order_cancellations`
--
ALTER TABLE `order_cancellations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `review_likes`
--
ALTER TABLE `review_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `orderss`
--
ALTER TABLE `orderss`
  ADD CONSTRAINT `orderss_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_cancellations`
--
ALTER TABLE `order_cancellations`
  ADD CONSTRAINT `order_cancellations_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orderss` (`id`),
  ADD CONSTRAINT `order_cancellations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
