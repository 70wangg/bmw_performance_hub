-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2026 at 09:15 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bmw_performance_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `articleimages`
--

CREATE TABLE `articleimages` (
  `id` int(11) NOT NULL,
  `article_id` int(11) DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `type` enum('before','after','detail') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articleimages`
--

INSERT INTO `articleimages` (`id`, `article_id`, `image_url`, `type`) VALUES
(1, 1, 'img/g20_before.jpg', 'before'),
(2, 1, 'img/g20_after.jpg', 'after');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `car_id`, `title`, `content`, `created_at`) VALUES
(1, 1, 'Trải nghiệm BMW 330i G20 sau khi lên phuộc KW V3', 'Cảm giác lái chắc chắn hơn hẳn so với phuộc zin...', '2026-02-07 09:35:43'),
(2, 1, 'Trải nghiệm BMW 330i G20 sau khi lên phuộc KW V3', 'Cảm giác lái chắc chắn hơn hẳn so với phuộc zin...', '2026-02-07 09:39:33'),
(3, 6, 'Review M4 G82 sau khi Remap Stage 1', 'Cảm giác lái cực bốc, công suất tăng thêm 80hp...', '2026-02-07 09:41:21'),
(4, 7, 'Âm thanh từ pô Fi Exhaust trên M8 Competition', 'Tiếng nổ uy lực, phấn khích mỗi khi đạp lút ga...', '2026-02-07 09:41:21');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`) VALUES
(1, 'BMW');

-- --------------------------------------------------------

--
-- Table structure for table `carmodels`
--

CREATE TABLE `carmodels` (
  `id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `generation` varchar(50) DEFAULT NULL,
  `from_year` int(11) DEFAULT NULL,
  `to_year` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carmodels`
--

INSERT INTO `carmodels` (`id`, `brand_id`, `name`, `generation`, `from_year`, `to_year`) VALUES
(1, 1, '3 Series', 'E46', 1997, 2006),
(2, 1, '3 Series', 'E90', 2005, 2013),
(3, 1, '3 Series', 'F30', 2011, 2019),
(4, 1, '3 Series', 'G20', 2018, NULL),
(5, 1, '5 Series', 'E60', 2003, 2010),
(6, 1, 'X5', 'E70', 2006, 2013),
(7, 1, '2 Series', 'F22', 2014, 2021),
(8, 1, '2 Series', 'G42', 2021, NULL),
(9, 1, '4 Series', 'F32', 2013, 2020),
(10, 1, '4 Series', 'G22', 2020, NULL),
(11, 1, '5 Series', 'F10', 2010, 2017),
(12, 1, '5 Series', 'G30', 2017, 2023),
(13, 1, '7 Series', 'G11', 2015, 2022),
(14, 1, '8 Series', 'G15', 2018, NULL),
(15, 1, 'X3', 'G01', 2017, NULL),
(16, 1, 'X4', 'G02', 2018, NULL),
(17, 1, 'X6', 'G06', 2019, NULL),
(18, 1, 'X7', 'G07', 2019, NULL),
(19, 1, 'Z4', 'G29', 2018, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `model_id` int(11) DEFAULT NULL,
  `version_id` int(11) DEFAULT NULL,
  `car_name` varchar(255) DEFAULT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `license_plate` varchar(50) DEFAULT NULL,
  `color` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `model_id`, `version_id`, `car_name`, `owner_name`, `license_plate`, `color`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 'BMW 330i G20 Blue', 'Nguyễn Văn A', '15A-123.45', 'Portimao Blue', 'Xe mới lấy từ showroom, muốn độ nhẹ nội công', NULL, '2026-02-07 09:35:34', '2026-02-07 09:35:34'),
(2, 2, NULL, 'BMW 335i E90 Silver', 'Trần Văn B', '30F-999.99', 'Titanium Silver', 'Dòng xe huyền thoại N54, cần bảo dưỡng và lên Stage 2', NULL, '2026-02-07 09:35:34', '2026-02-07 09:35:34'),
(3, 4, NULL, 'BMW 330i G20 Blue', 'Nguyễn Văn A', '15A-123.45', 'Portimao Blue', 'Xe mới lấy từ showroom, muốn độ nhẹ nội công', NULL, '2026-02-07 09:39:33', '2026-02-07 09:39:33'),
(4, 2, NULL, 'BMW 335i E90 Silver', 'Trần Văn B', '30F-999.99', 'Titanium Silver', 'Dòng xe huyền thoại N54, cần bảo dưỡng Stage 2', NULL, '2026-02-07 09:39:33', '2026-02-07 09:39:33'),
(5, 3, NULL, 'BMW 328i F30 Black', 'Lê Văn C', '51G-888.88', 'Black Sapphire', 'Cần bảo dưỡng định kỳ và thay mâm', NULL, '2026-02-07 09:39:33', '2026-02-07 09:39:33'),
(6, 10, NULL, 'BMW M4 G82 Isle of Man Green', 'Hoàng Nam', '30H-111.22', 'Green', 'Dự án độ full Carbon', NULL, '2026-02-07 09:41:21', '2026-02-07 09:41:21'),
(7, 13, NULL, 'BMW M8 Gran Coupe', 'Minh Nhựa', '51L-888.88', 'Frozen Blue', 'Siêu sedan, đã lên pô Fi', 'image/69883b0790084_1327819.png', '2026-02-07 09:41:21', '2026-02-08 01:28:07'),
(8, 19, NULL, 'BMW Z4 Roadster', 'Tuấn Anh', '29A-444.55', 'San Francisco Red', 'Xe đi cafe cuối tuần', NULL, '2026-02-07 09:41:21', '2026-02-07 09:41:21'),
(9, 13, NULL, NULL, 'Trung', 'fwe9hgw', 'White', 'remap 3 ', 'image/698842f47ac4b_1327819.png', '2026-02-08 02:01:56', '2026-02-08 08:01:56'),
(10, 1, NULL, '3', 'ejyuk', 'htxrjyct', 'hxjcvk', 'jycuvkbjlnk', 'image/698845e9aed00_1108287.jpg', '2026-02-08 02:14:33', '2026-02-08 02:14:46');

-- --------------------------------------------------------

--
-- Table structure for table `car_versions`
--

CREATE TABLE `car_versions` (
  `id` int(11) NOT NULL,
  `model_id` int(11) DEFAULT NULL,
  `version_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_versions`
--

INSERT INTO `car_versions` (`id`, `model_id`, `version_name`) VALUES
(1, 1, '318i'),
(2, 1, '325i'),
(3, 1, 'M3 CSL'),
(4, 2, '320i'),
(5, 2, '335i'),
(6, 2, 'M3 V8'),
(7, 3, '320i'),
(8, 3, '328i'),
(9, 3, 'M3 (F80)'),
(10, 4, '330i M Sport'),
(11, 4, 'M3 Competition'),
(12, 5, '530i'),
(13, 5, 'M5 V10'),
(14, 6, 'xDrive35i'),
(15, 6, 'X5 M'),
(16, 4, 'M340i xDrive'),
(17, 3, '335i Sport Line'),
(18, 5, '550i V8'),
(19, 6, 'xDrive50i'),
(20, 7, 'M2 Competition (F87)'),
(21, 8, 'M240i xDrive'),
(22, 9, '428i Sport Line'),
(23, 9, 'M4 (F82)'),
(24, 10, 'M4 Competition (G82)'),
(25, 11, 'M5 (F10)'),
(26, 12, '530i M Sport'),
(27, 12, 'M5 CS'),
(28, 13, '740Li Pure Excellence'),
(29, 14, 'M8 Competition Gran Coupe'),
(30, 15, 'X3 M Competition'),
(31, 17, 'X6 M60i'),
(32, 18, 'X7 xDrive40i M Sport'),
(33, 19, 'Z4 M40i');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `article_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `article_id`, `user_id`, `content`, `created_at`) VALUES
(1, 1, 2, 'Bộ này đi phố có bị cứng quá không bác?', '2026-02-07 09:35:43'),
(2, 1, 1, 'Màu xanh này ngoài đời đẹp thực sự!', '2026-02-07 09:41:21'),
(3, 2, 2, 'Bộ pô này giá bao nhiêu vậy chủ thớt?', '2026-02-07 09:41:21');

-- --------------------------------------------------------

--
-- Table structure for table `fitmentnotes`
--

CREATE TABLE `fitmentnotes` (
  `id` int(11) NOT NULL,
  `part_id` int(11) DEFAULT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `garages`
--

CREATE TABLE `garages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `garages`
--

INSERT INTO `garages` (`id`, `name`, `address`, `phone`) VALUES
(1, 'Bimmer Workshop', '123 Lê Lợi, Hải Phòng', '0901234567'),
(2, 'Performance Hub HN', '456 Mỹ Đình, Hà Nội', '0907654321'),
(3, 'Bimmer Workshop', '123 Lê Lợi, Hải Phòng', '0901234567'),
(4, 'Performance Hub HN', '456 Mỹ Đình, Hà Nội', '0907654321');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action`, `created_at`) VALUES
(1, 1, 'Thêm mới phụ tùng Akrapovic', '2026-02-07 09:35:43'),
(2, 2, 'Đăng ký tài khoản thành công', '2026-02-07 09:35:43'),
(3, 1, 'Cập nhật trạng thái đơn hàng', '2026-02-07 09:39:33'),
(4, 2, 'Gửi bình luận mới', '2026-02-07 09:39:33');

-- --------------------------------------------------------

--
-- Table structure for table `modificationcategories`
--

CREATE TABLE `modificationcategories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modificationcategories`
--

INSERT INTO `modificationcategories` (`id`, `name`, `description`) VALUES
(1, 'Suspension', NULL),
(2, 'Wheels', NULL),
(3, 'Exhaust', NULL),
(4, 'Interior', 'Nâng cấp nội thất và da'),
(5, 'Engine tuning', 'Remap ECU và nâng cấp công suất'),
(6, 'Interior', 'Nâng cấp nội thất và da'),
(7, 'Engine Tuning', 'Remap ECU và nâng cấp công suất'),
(8, 'Brake System', 'Nâng cấp heo dầu, đĩa phanh hiệu năng cao'),
(9, 'Bodykit', 'Nâng cấp ngoại hình, cản trước sau, đuôi gió'),
(10, 'Lighting', 'Độ đèn Laser, đèn hậu OLED'),
(11, 'Software', 'Unlock tính năng ẩn, Remap ECU');

-- --------------------------------------------------------

--
-- Table structure for table `modifications`
--

CREATE TABLE `modifications` (
  `id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `garage_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cost` decimal(15,2) DEFAULT NULL,
  `installed_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modifications`
--

INSERT INTO `modifications` (`id`, `car_id`, `garage_id`, `category_id`, `title`, `description`, `cost`, `installed_at`) VALUES
(1, 1, 1, 1, 'Hạ gầm KW V3', 'Lắp bộ phuộc giúp xe ổn định hơn khi vào cua', 55000000.00, '2026-02-06'),
(2, 1, 1, 1, 'Hạ gầm KW V3', 'Lắp bộ phuộc giúp xe ổn định hơn khi vào cua', 55000000.00, '2026-02-06');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `car_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `car_id`, `customer_name`, `total_amount`, `status`, `order_date`) VALUES
(1, 1, 'Nguyễn Văn A', 55000000.00, 'paid', '2026-02-07 09:35:43'),
(2, 1, 'Nguyễn Văn A', 55000000.00, 'paid', '2026-02-07 09:39:33'),
(3, 3, 'Lê Văn C', 85000000.00, 'pending', '2026-02-07 09:39:33');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `part_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price_at_time` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `part_id`, `quantity`, `price_at_time`) VALUES
(1, 1, 1, 1, 55000000.00);

-- --------------------------------------------------------

--
-- Table structure for table `partcompatibility`
--

CREATE TABLE `partcompatibility` (
  `id` int(11) NOT NULL,
  `part_id` int(11) DEFAULT NULL,
  `model_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `partcompatibility`
--

INSERT INTO `partcompatibility` (`id`, `part_id`, `model_id`) VALUES
(1, 1, 3),
(2, 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `parts`
--

CREATE TABLE `parts` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parts`
--

INSERT INTO `parts` (`id`, `category_id`, `name`, `brand`, `price`, `stock`) VALUES
(1, 1, 'KW V3 Coilovers', 'KW Automotive', 55000000.00, 5),
(2, 2, 'Vossen HF-5 Wheels', 'Vossen', 85000000.00, 4),
(3, 3, 'Akrapovic Evolution Line', 'Akrapovic', 120000000.00, 2),
(4, 1, 'KW V3 Coilovers', 'KW Automotive', 55000000.00, 5),
(5, 2, 'Vossen HF-5 Wheels', 'Vossen', 85000000.00, 4),
(6, 3, 'Akrapovic Evolution Line', 'Akrapovic', 120000000.00, 2),
(7, 9, 'M-Performance Carbon Diffuser', 'BMW M', 35000000.00, 5),
(8, 11, 'Bootmod3 License Stage 1/2', 'ProTuningFreaks', 15000000.00, 100),
(9, 3, 'Fi Exhaust Full System', 'Frequency Intelligent', 95000000.00, 2),
(10, 2, 'HRE P101 Forged Wheels', 'HRE Performance', 220000000.00, 1),
(11, 10, 'LCI Tail Lights (OLED style)', 'Aftermarket', 18000000.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `partspecs`
--

CREATE TABLE `partspecs` (
  `id` int(11) NOT NULL,
  `part_id` int(11) DEFAULT NULL,
  `spec_name` varchar(100) DEFAULT NULL,
  `spec_value` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `partspecs`
--

INSERT INTO `partspecs` (`id`, `part_id`, `spec_name`, `spec_value`) VALUES
(1, 1, 'Adjustment', '16 clicks of rebound'),
(2, 2, 'Size', '19-inch'),
(3, 3, 'Material', 'Titanium');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`) VALUES
(1, 'admin_wang', 'e10adc3949ba59abbe56e057f20f883e', 'admin@bmwperformance.vn', 'admin'),
(2, 'user_demo', 'e10adc3949ba59abbe56e057f20f883e', 'demo@gmail.com', 'user'),
(3, 'admin_wang', 'e10adc3949ba59abbe56e057f20f883e', 'admin@bmwperformance.vn', 'admin'),
(4, 'user_demo', 'e10adc3949ba59abbe56e057f20f883e', 'demo@gmail.com', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articleimages`
--
ALTER TABLE `articleimages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `articleimages_ibfk_1` (`article_id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `articles_ibfk_1` (`car_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carmodels`
--
ALTER TABLE `carmodels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carmodels_ibfk_1` (`brand_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cars_ibfk_1` (`model_id`),
  ADD KEY `cars_ibfk_2` (`version_id`);

--
-- Indexes for table `car_versions`
--
ALTER TABLE `car_versions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_versions_ibfk_1` (`model_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fitmentnotes`
--
ALTER TABLE `fitmentnotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `garages`
--
ALTER TABLE `garages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modificationcategories`
--
ALTER TABLE `modificationcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modifications`
--
ALTER TABLE `modifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_ibfk_1` (`car_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `partcompatibility`
--
ALTER TABLE `partcompatibility`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parts`
--
ALTER TABLE `parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parts_ibfk_1` (`category_id`);

--
-- Indexes for table `partspecs`
--
ALTER TABLE `partspecs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articleimages`
--
ALTER TABLE `articleimages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `carmodels`
--
ALTER TABLE `carmodels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `car_versions`
--
ALTER TABLE `car_versions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fitmentnotes`
--
ALTER TABLE `fitmentnotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `garages`
--
ALTER TABLE `garages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `modificationcategories`
--
ALTER TABLE `modificationcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `modifications`
--
ALTER TABLE `modifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `partcompatibility`
--
ALTER TABLE `partcompatibility`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `parts`
--
ALTER TABLE `parts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `partspecs`
--
ALTER TABLE `partspecs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articleimages`
--
ALTER TABLE `articleimages`
  ADD CONSTRAINT `articleimages_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`);

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`);

--
-- Constraints for table `carmodels`
--
ALTER TABLE `carmodels`
  ADD CONSTRAINT `carmodels_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`model_id`) REFERENCES `carmodels` (`id`),
  ADD CONSTRAINT `cars_ibfk_2` FOREIGN KEY (`version_id`) REFERENCES `car_versions` (`id`);

--
-- Constraints for table `car_versions`
--
ALTER TABLE `car_versions`
  ADD CONSTRAINT `car_versions_ibfk_1` FOREIGN KEY (`model_id`) REFERENCES `carmodels` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`);

--
-- Constraints for table `parts`
--
ALTER TABLE `parts`
  ADD CONSTRAINT `parts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `modificationcategories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
