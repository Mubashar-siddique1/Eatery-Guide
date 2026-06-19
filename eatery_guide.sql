-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 05:52 PM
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
-- Database: `eatery_guide`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `admin_email` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL,
  `admin_contact` varchar(100) NOT NULL,
  `admin_address` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`, `admin_contact`, `admin_address`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin', '12345678', 'lahore'),
(2, 'Waseem', 'waseem@gmail.com', 'waseem1234', '03071962209', 'Burewala');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ordid` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` enum('Pending','Confirmed','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `shipping_address` text NOT NULL,
  `payment_method` varchar(200) NOT NULL,
  `ordcreated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `orditem_id` int(11) NOT NULL,
  `ordid` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `item_quantity` int(11) NOT NULL,
  `item_price` int(11) NOT NULL,
  `item_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `pid` int(11) NOT NULL,
  `rsid` int(11) NOT NULL,
  `pname` varchar(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `price` varchar(200) NOT NULL,
  `category` varchar(200) NOT NULL,
  `pimage` varchar(300) NOT NULL,
  `pstatus` varchar(200) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`pid`, `rsid`, `pname`, `description`, `price`, `category`, `pimage`, `pstatus`, `date`) VALUES
(1, 1, 'Al Hamd Restaurant Menu', 'Menu', '10', 'main', 'alhamd menu.jpeg', '', '2025-11-23 19:24:35'),
(3, 1, 'pizza', 'crispy', '1992', 'beverage', 'pizza.jpg', '', '2025-10-12 18:03:38'),
(4, 1, 'pasta', 'pasta is good dish', '650', 'main', 'past.jpg', '', '2025-12-01 16:16:36'),
(5, 1, 'chicken', 'acd', '1200', 'appetizer', 'mutton masala.jpg', '', '2025-10-12 18:12:38'),
(6, 1, 'chicken', 'acd', '1200', 'appetizer', 'mutton masala.jpg', '', '2025-10-12 18:12:38'),
(8, 4, 'Chiken Handi', 'Best taste', '1900', 'main', 'chiken.jpg', '', '2025-11-21 05:38:01'),
(9, 3, 'Zara Special Zinger Burger', 'best taste', '500', 'main', 'fish.jpg', '', '2025-11-21 05:30:51'),
(10, 6, 'Mutton', 'best', '2000', 'appetizer', 'mutton masala.jpg', '', '2025-11-23 04:02:42'),
(11, 6, 'burger', 'best', '500', 'main', 'past.jpg', '', '2025-11-22 08:07:04'),
(13, 6, 'pasta', 'best', '2000', 'appetizer', 'past.jpg', '', '2025-11-23 15:35:57'),
(14, 6, 'pizza ', 'bmvdD', '3000', 'Appetizers', 'mutton masala.jpg', '', '2025-11-23 15:41:42'),
(15, 8, 'SEEKH KABAB Wrap', 'Juicy, flavorful seekh kebabs made from spiced minced chicken or lamb.', '449', 'main', 'side-view-shawarma-with-fried-potatoes-board-cookware.jpg', '', '2025-11-23 18:41:06'),
(16, 8, 'Chicken Malai Boti', ' Features melt-in-your-mouth chicken morsels in an aromatic, creamy base with a generous layer of cheese.', '1599', 'main', 'top-view-chicken-pizza-with-green-bell-pepper-mushroom-cheese-tomato-sauce.jpg', '', '2025-11-23 18:46:29'),
(17, 8, 'Mighty Zinger', 'Best Zinger Mighty Burger', '599', 'Appetizers', 'burger.jpg', '', '2025-11-23 18:52:50'),
(18, 8, 'Coke in 1 Litre', 'Cold Drink', '150', 'beverage', 'cokee.jpeg', '', '2025-11-23 19:00:12'),
(19, 1, 'Chicken Handi', 'kbjefaBVRHKVRFBAM FFVMF Q', '2000', 'main', 'chiken.jpg', '', '2025-11-30 13:13:29');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant`
--

CREATE TABLE `restaurant` (
  `rsid` int(11) NOT NULL,
  `res_name` varchar(200) NOT NULL,
  `owner_name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL,
  `address` varchar(300) NOT NULL,
  `food` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `description` varchar(500) NOT NULL,
  `rsstatus` varchar(200) NOT NULL DEFAULT 'Pending',
  `rsdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurant`
--

INSERT INTO `restaurant` (`rsid`, `res_name`, `owner_name`, `email`, `password`, `address`, `food`, `image`, `description`, `rsstatus`, `rsdate`) VALUES
(1, 'Al Hamd', 'Ahmed', 'ahmed@gmail.com', 'ahmed1234', 'Mana More Burwala', 'vegetarian', 'alhamd.jpeg', 'Bring your friends and family home and impress them with our delicious food!', 'Approve', '2025-11-23 19:19:57'),
(2, 'Sonehri Resturant Sahiwal', 'Zahid', 'sonehri@gmail.com', 'zahid123', 'sahiwal', 'vegetarian', 'sonehri.jpeg', 'Serves a variety of traditional and BBQ dishes, including items like Chicken Handi, Desi Murgh Karahi, and BBQ platters.', 'Approve', '2025-11-23 19:09:51'),
(3, 'zara Kitchen', 'zara siddique', 'zara@gmail.com', 'zara1234', 'burewala', 'vegetarian', 'zara interior.jpeg', '', 'Approve', '2025-11-23 19:17:57'),
(4, 'fazal mukhtiar', 'mukhtiar', 'mukhtiar@gmail.com', 'mukhtiar', 'multan', 'vegan', 'chiken.jpg', '', 'Approve', '2025-11-04 06:05:31'),
(6, 'Fifth Avenue Co.Burewala', 'Maham', 'fifth12@gmail.com', '12345678', 'royal Garden Burewala', '', 'fifth.jpeg', 'Pizza Dreams Come True at Fifth Avenue Burewala! Fifth Avenue is now OPEN in Burewala! Grab your favorite pizza today', 'Approve', '2025-11-23 19:13:35'),
(7, 'salt n pepper', 'aqdas', 'mubashar@gmail.com', '11223344', 'burewala', '', 'sonehri.jpeg', 'Salt n Pepper in Burewala is a family-friendly restaurant offering a variety of dishes, including burgers, BBQ, Chinese, and Karahi, in a modern and luxurious setting at The Empire Mall', 'Approve', '2025-11-23 19:12:02'),
(8, 'Meldough', 'Ali', 'meldough@gmail.com', '12345678', 'royal Garden Burewala', 'vegetarian', 'meldough.jpeg', 'Enjoy our Mix Platter Deals! Visit MelDough at 28A Royal Garden, Burewala [MelDough, Burewala, Pizza, Cheese, Deals]', 'Approve', '2025-11-23 19:04:26'),
(10, 'Pizza Online', 'Online', 'admin@gmail.com', '12345678', 'Burewala', 'vegetarian', 'fifth.jpeg', '', 'Pending', '2025-11-24 08:23:05');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `ordid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `rsid` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `commented_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `ordid`, `uid`, `rsid`, `rating`, `comment`, `commented_at`) VALUES
(1, 1, 1, 1, 5, 'good Sevices', '2025-10-29 11:12:46'),
(3, 3, 2, 1, 1, 'Bad Services', '2025-10-31 03:04:10'),
(4, 4, 2, 1, 1, 'Bad Services', '2025-10-31 04:57:14'),
(5, 1, 2, 1, 4, 'fial good', '2025-11-03 14:01:08'),
(6, 0, 2, 2, 4, 'good services', '2025-11-03 14:22:58'),
(7, 0, 3, 4, 3, 'Average\r\n', '2025-11-04 05:51:50'),
(8, 0, 4, 4, 5, 'Good Service', '2025-11-04 05:54:04'),
(9, 0, 5, 3, 5, 'Good', '2025-11-04 05:59:59'),
(10, 0, 5, 1, 3, 'good services', '2025-11-19 14:15:02'),
(11, 0, 5, 4, 4, 'good services', '2025-11-19 14:15:52'),
(14, 6, 5, 4, 4, 'Good Service\r\n', '2025-11-21 05:20:04'),
(16, 7, 5, 3, 1, 'mazydar', '2025-11-21 05:35:17'),
(17, 8, 2, 6, 3, 'Good service', '2025-11-22 05:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `uid` int(11) NOT NULL,
  `f_name` varchar(200) NOT NULL,
  `l_name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `food` varchar(200) NOT NULL,
  `ustatus` varchar(100) NOT NULL DEFAULT 'Pending',
  `uregistered_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`uid`, `f_name`, `l_name`, `email`, `password`, `food`, `ustatus`, `uregistered_date`) VALUES
(1, 'jamal', 'ali', 'jamal@gmail.com', 'jamal1234', 'vegetarian', 'Approve', '2025-10-29 10:25:33'),
(2, 'Mubashar', 'Siddique', 'mubashar@gmail.com', '12345678', 'gluten-free', 'Approve', '2025-11-21 05:38:49'),
(3, 'Aqdas', 'Watto', 'aqdas@gmail.com', '12345678', 'vegetarian', 'Pending', '2025-11-04 05:51:19'),
(4, 'Waseem', 'Tahir', 'waseem@gmail.com', '12345678', 'vegetarian', 'Pending', '2025-11-04 05:53:19'),
(5, 'Ali', 'A', 'ali@gmail.com', '12345678', 'vegan', 'Pending', '2025-11-04 05:59:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ordid`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`orditem_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`pid`),
  ADD KEY `rsdy` (`rsid`);

--
-- Indexes for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`rsid`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `usid` (`uid`),
  ADD KEY `rsid` (`rsid`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ordid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `orditem_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `rsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `rsdy` FOREIGN KEY (`rsid`) REFERENCES `restaurant` (`rsid`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `rsid` FOREIGN KEY (`rsid`) REFERENCES `restaurant` (`rsid`),
  ADD CONSTRAINT `usid` FOREIGN KEY (`uid`) REFERENCES `user` (`uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
