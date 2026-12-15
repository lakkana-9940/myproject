-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2025 at 01:45 PM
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
-- Database: `db_green8`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_cart`
--

CREATE TABLE `tb_cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_cart_item`
--

CREATE TABLE `tb_cart_item` (
  `cart_item_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_donate`
--

CREATE TABLE `tb_donate` (
  `donate_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` text NOT NULL,
  `tree_count` int(11) NOT NULL,
  `status` enum('รอการตรวจสอบสลิป','ตรวจสอบสสำเร็จ อนุมัติแล้ว','กรุณาตวจสอบสลิปของท่าน') NOT NULL,
  `donate_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_donate`
--

INSERT INTO `tb_donate` (`donate_id`, `user_id`, `username`, `tree_count`, `status`, `donate_at`, `img`) VALUES
(11, 6, 'mochi', 55, 'ตรวจสอบสสำเร็จ อนุมัติแล้ว', '2025-11-28 12:31:16', 'donate_8918_slip black.png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_elect`
--

CREATE TABLE `tb_elect` (
  `elect_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` text NOT NULL,
  `type` enum('เครื่องใช้ไฟฟ้า','อุปกรณ์สื่อสารขนาดเล็ก','แบตเตอรี่') NOT NULL,
  `status` enum('รออนุมัติ','อนุมัติสินค้าของคุณแล้ว','ไม่ผ่านอนุมัติ') NOT NULL,
  `sell_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `kg` int(6) NOT NULL,
  `address` text NOT NULL,
  `bank_name` enum('ธนาคารกสิกร','ธนาคารออมสิน','ธนาคารไทยพาณิช','ธนาคารกรุงเทพ','ธนาคารกรุงไทย','ธนาคารกรุงศรี') NOT NULL,
  `bank` text NOT NULL,
  `img` text NOT NULL,
  `slip` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_elect`
--

INSERT INTO `tb_elect` (`elect_id`, `user_id`, `username`, `type`, `status`, `sell_at`, `kg`, `address`, `bank_name`, `bank`, `img`, `slip`) VALUES
(6, 6, 'mochi', 'แบตเตอรี่', 'รออนุมัติ', '2025-11-28 12:31:52', 888, 'mochi001/1', 'ธนาคารกสิกร', '1111111111', 'slipelect_6202_batterry.jpg', 'paye_983_card-img.png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_information`
--

CREATE TABLE `tb_information` (
  `information_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `pub_at` datetime NOT NULL,
  `exp_at` datetime NOT NULL,
  `status` enum('ฉบับร่าง','โพสต์แล้ว','เลิกโพสต์แล้ว') NOT NULL,
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_information`
--

INSERT INTO `tb_information` (`information_id`, `title`, `content`, `pub_at`, `exp_at`, `status`, `img`) VALUES
(2, 'zzzzzzzzzz', 'zzzzzzzzzzz', '2025-11-28 13:28:00', '2025-11-28 13:32:00', 'เลิกโพสต์แล้ว', 'infor2196_card-img.png'),
(3, 'กิจกรรมปลูกต้นไม้', 'ปลูกต้นไม้ที่วิทยาลัยพณิชยการธนบุรี', '2025-11-28 19:32:00', '2025-11-29 19:30:00', 'โพสต์แล้ว', 'infor1315_card-img.png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_product`
--

CREATE TABLE `tb_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `detail` text NOT NULL,
  `price` int(11) NOT NULL,
  `stock` int(11) NOT NULL,
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_product`
--

INSERT INTO `tb_product` (`product_id`, `product_name`, `detail`, `price`, `stock`, `img`) VALUES
(1, 'ทองเหลือง', '100 กรัม', 150, 200, ''),
(2, 'อะลูมิเนียม', '200 กรัม', 140, 55, ''),
(3, 'ทองแดง', '50กรัม', 90, 789, ''),
(4, 'ลิเทียม', '305 กรัม', 350, 700, '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `user_id` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `address` text NOT NULL,
  `role` enum('user','gov','admin','dis') NOT NULL,
  `question` enum('ชื่อสัตว์เลี้ยงตัวแรกของคุณ','ชื่อเพลงที่คุณชอบ','ชื่อโรงเรียนมัธยมของคุณ') NOT NULL,
  `answer` text NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`user_id`, `username`, `password`, `fname`, `lname`, `email`, `phone`, `address`, `role`, `question`, `answer`, `create_at`, `img`) VALUES
(5, 'filsh stop', '202cb962ac59075b964b07152d234b70', 'fish', 'stop', 'xanek1333@gmail.com', '01111111', 'bangkok', 'admin', 'ชื่อสัตว์เลี้ยงตัวแรกของคุณ', 'ปลา', '2025-11-28 09:09:08', 'profile_user3854_lungtu.jpg'),
(6, 'mochi', '202cb962ac59075b964b07152d234b70', '', '', '', '', '', '', 'ชื่อสัตว์เลี้ยงตัวแรกของคุณ', 'ลำยอง', '2025-11-28 12:41:05', 'profile_user7334_gojo.jpg'),
(7, 'uwa', '78f0f32c08873cfdba57f17c855943c0', 'uwa', 'uwa', 'uwa@gmail.com', '0000000000', 'bangkok', 'user', 'ชื่อเพลงที่คุณชอบ', 'uwa', '2025-11-28 12:26:28', 'profile_user9490_card-img.png'),
(8, 'user', 'ee11cbb19052e40b07aac0ca060c23ee', 'user', 'user', 'user@gmail.com', '0000000000', 'user', 'user', '', 'user', '2025-11-28 12:34:31', 'profile_user6017_card-img.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_cart`
--
ALTER TABLE `tb_cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_cart_item`
--
ALTER TABLE `tb_cart_item`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `tb_donate`
--
ALTER TABLE `tb_donate`
  ADD PRIMARY KEY (`donate_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_elect`
--
ALTER TABLE `tb_elect`
  ADD PRIMARY KEY (`elect_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_information`
--
ALTER TABLE `tb_information`
  ADD PRIMARY KEY (`information_id`);

--
-- Indexes for table `tb_product`
--
ALTER TABLE `tb_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_cart`
--
ALTER TABLE `tb_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_cart_item`
--
ALTER TABLE `tb_cart_item`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_donate`
--
ALTER TABLE `tb_donate`
  MODIFY `donate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_elect`
--
ALTER TABLE `tb_elect`
  MODIFY `elect_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_information`
--
ALTER TABLE `tb_information`
  MODIFY `information_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_product`
--
ALTER TABLE `tb_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_cart`
--
ALTER TABLE `tb_cart`
  ADD CONSTRAINT `tb_cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`user_id`);

--
-- Constraints for table `tb_cart_item`
--
ALTER TABLE `tb_cart_item`
  ADD CONSTRAINT `tb_cart_item_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `tb_cart` (`cart_id`),
  ADD CONSTRAINT `tb_cart_item_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `tb_product` (`product_id`);

--
-- Constraints for table `tb_donate`
--
ALTER TABLE `tb_donate`
  ADD CONSTRAINT `tb_donate_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`user_id`);

--
-- Constraints for table `tb_elect`
--
ALTER TABLE `tb_elect`
  ADD CONSTRAINT `tb_elect_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tb_user` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
