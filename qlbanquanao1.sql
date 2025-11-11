-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th10 26, 2025 lúc 05:36 AM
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
-- Cơ sở dữ liệu: `qlbanquanao1`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `activities_log`
--

CREATE TABLE `activities_log` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `action_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `activities_log`
--

INSERT INTO `activities_log` (`log_id`, `user_id`, `action`, `action_time`) VALUES
(1, 1, 'Thêm mới sản phẩm \"Áo sơ mi trắng công sở\"', '2025-10-25 19:29:57'),
(2, 2, 'Tạo đơn hàng cho khách hàng Phạm Thị Hoa', '2025-10-25 19:29:57'),
(3, 1, 'Cập nhật tồn kho sau phiếu nhập hàng', '2025-10-25 19:29:57'),
(4, 3, 'Đăng nhập hệ thống', '2025-10-25 19:29:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Áo sơ mi', 'Các loại áo sơ mi nam nữ công sở'),
(2, 'Quần tây', 'Quần tây nam nữ kiểu dáng hiện đại'),
(3, 'Váy', 'Váy công sở, dạo phố'),
(4, 'Đầm', 'Đầm dạ hội và đầm dự tiệc'),
(5, 'Áo khoác', 'Áo khoác thời trang, giữ ấm');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `customers`
--

INSERT INTO `customers` (`customer_id`, `full_name`, `phone`, `email`, `address`, `points`) VALUES
(1, 'Phạm Thị Hoa', '0905000001', 'hoa@gmail.com', '12 Hai Bà Trưng, Hà Nội', 120),
(2, 'Nguyễn Văn Long', '0905000002', 'long@gmail.com', '23 Lê Duẩn, Đà Nẵng', 80),
(3, 'Lê Minh Tâm', '0905000003', 'tam@gmail.com', '56 Nguyễn Huệ, TP.HCM', 60);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `import_receipts`
--

CREATE TABLE `import_receipts` (
  `receipt_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `import_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(12,2) DEFAULT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `import_receipts`
--

INSERT INTO `import_receipts` (`receipt_id`, `supplier_id`, `import_date`, `total_amount`, `note`) VALUES
(1, 1, '2025-10-25 19:29:57', 1000000.00, 'Nhập lô áo sơ mi cotton'),
(2, 2, '2025-10-25 19:29:57', 1500000.00, 'Nhập quần tây và áo khoác'),
(3, 3, '2025-10-25 19:29:57', 2000000.00, 'Nhập váy và đầm cao cấp');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `import_receipt_details`
--

CREATE TABLE `import_receipt_details` (
  `id` int(11) NOT NULL,
  `receipt_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `import_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `import_receipt_details`
--

INSERT INTO `import_receipt_details` (`id`, `receipt_id`, `product_id`, `quantity`, `import_price`) VALUES
(1, 1, 1, 50, 120000.00),
(2, 1, 2, 30, 130000.00),
(3, 2, 3, 40, 180000.00),
(4, 2, 6, 20, 250000.00),
(5, 3, 4, 25, 220000.00),
(6, 3, 5, 15, 350000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `inventory`
--

CREATE TABLE `inventory` (
  `inventory_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` varchar(10) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `min_threshold` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `inventory`
--

INSERT INTO `inventory` (`inventory_id`, `product_id`, `size`, `color`, `quantity`, `min_threshold`) VALUES
(1, 1, 'M', 'Trắng', 50, 5),
(2, 2, 'L', 'Xanh', 30, 5),
(3, 3, 'M', 'Đen', 40, 5),
(4, 4, 'S', 'Hồng', 25, 5),
(5, 5, 'L', 'Đỏ', 15, 5),
(6, 6, 'XL', 'Xám', 20, 5);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(12,2) DEFAULT NULL,
  `status` enum('Đang xử lý','Đã thanh toán','Đã hủy') DEFAULT 'Đang xử lý'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `user_id`, `order_date`, `total_amount`, `status`) VALUES
(1, 1, 2, '2025-10-25 19:29:57', 398000.00, 'Đã thanh toán'),
(2, 2, 2, '2025-10-25 19:29:57', 580000.00, 'Đang xử lý'),
(3, 3, 2, '2025-10-25 19:29:57', 350000.00, 'Đã thanh toán');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 2, 199000.00),
(2, 2, 3, 2, 290000.00),
(3, 3, 4, 1, 350000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `size` varchar(10) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `import_price` decimal(10,2) DEFAULT NULL,
  `retail_price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Đang bán','Ngừng kinh doanh') DEFAULT 'Đang bán',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `size`, `color`, `material`, `unit`, `import_price`, `retail_price`, `description`, `status`, `created_at`) VALUES
(1, 1, 'Áo sơ mi trắng công sở', 'M', 'Trắng', 'Cotton', 'Cái', 120000.00, 199000.00, 'Áo sơ mi trắng chất liệu cotton thoáng mát, form vừa vặn', 'Đang bán', '2025-10-25 19:29:57'),
(2, 1, 'Áo sơ mi caro nam', 'L', 'Xanh', 'Polyester', 'Cái', 130000.00, 210000.00, 'Áo sơ mi caro trẻ trung, dễ phối đồ', 'Đang bán', '2025-10-25 19:29:57'),
(3, 2, 'Quần tây nữ ôm', 'M', 'Đen', 'Kaki', 'Cái', 180000.00, 290000.00, 'Quần tây nữ ôm dáng, chất liệu kaki cao cấp', 'Đang bán', '2025-10-25 19:29:57'),
(4, 3, 'Váy công sở cổ tròn', 'S', 'Hồng', 'Lụa', 'Cái', 220000.00, 350000.00, 'Váy công sở cổ tròn nhẹ nhàng, thanh lịch', 'Đang bán', '2025-10-25 19:29:57'),
(5, 4, 'Đầm dạ hội dài', 'L', 'Đỏ', 'Voan', 'Cái', 350000.00, 590000.00, 'Đầm dạ hội dài sang trọng phù hợp tiệc tối', 'Đang bán', '2025-10-25 19:29:57'),
(6, 5, 'Áo khoác gió nam', 'XL', 'Xám', 'Nylon', 'Cái', 250000.00, 399000.00, 'Áo khoác gió chống nước, thích hợp đi phượt', 'Đang bán', '2025-10-25 19:29:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_url`) VALUES
(1, 1, '/qlbanquanao1/img/products/aosomi_trang.jpg'),
(2, 2, 'https://via.placeholder.com/400x400/FFB6C1/fff?text=Ao+So+Mi+Caro'),
(3, 3, 'https://via.placeholder.com/400x400/87CEEB/fff?text=Quan+Tay+Nu'),
(4, 4, 'https://via.placeholder.com/400x400/DDA0DD/fff?text=Vay+Cong+So'),
(5, 5, 'https://via.placeholder.com/400x400/F0E68C/fff?text=Dam+Da+Hoi'),
(6, 6, 'https://via.placeholder.com/400x400/90EE90/fff?text=Ao+Khoac+Nam');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Admin'),
(2, 'Nhân viên'),
(3, 'Khách hàng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `supplier_name` varchar(100) NOT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `contact_name`, `phone`, `email`, `address`, `note`) VALUES
(1, 'Công ty Dệt May ABC', 'Nguyễn Hồng', '0901234567', 'contact@abc.vn', '123 Nguyễn Trãi, Hà Nội', 'Chuyên cung cấp vải cotton'),
(2, 'Công ty Thời Trang Việt', 'Trần Hương', '0902223344', 'info@vietfashion.vn', '45 Lê Lợi, TP.HCM', 'Cung cấp sản phẩm thời trang sỉ'),
(3, 'Công ty May Nam Phong', 'Lê Tuấn', '0934455667', 'sales@namphong.vn', '99 Trần Hưng Đạo, Đà Nẵng', 'Chuyên đầm, váy cao cấp');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `password_hash`, `role_id`, `created_at`) VALUES
(1, 'Nguyễn Văn A', 'admin@shop.vn', '0905123456', 'e10adc3949ba59abbe56e057f20f883e', 1, '2025-10-25 19:29:57'),
(2, 'Trần Thị B', 'nhanvien@shop.vn', '0905345678', 'e10adc3949ba59abbe56e057f20f883e', 2, '2025-10-25 19:29:57'),
(3, 'Lê Văn C', 'khachhang@shop.vn', '0912456789', 'e10adc3949ba59abbe56e057f20f883e', 3, '2025-10-25 19:29:57');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `activities_log`
--
ALTER TABLE `activities_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Chỉ mục cho bảng `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Chỉ mục cho bảng `import_receipts`
--
ALTER TABLE `import_receipts`
  ADD PRIMARY KEY (`receipt_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Chỉ mục cho bảng `import_receipt_details`
--
ALTER TABLE `import_receipt_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receipt_id` (`receipt_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`inventory_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Chỉ mục cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `activities_log`
--
ALTER TABLE `activities_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `import_receipts`
--
ALTER TABLE `import_receipts`
  MODIFY `receipt_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `import_receipt_details`
--
ALTER TABLE `import_receipt_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `inventory`
--
ALTER TABLE `inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `activities_log`
--
ALTER TABLE `activities_log`
  ADD CONSTRAINT `activities_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENC