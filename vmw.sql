-- phpMyAdmin SQL Dump
-- version 4.0.9
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jul 12, 2025 at 08:42 PM
-- Server version: 5.6.14
-- PHP Version: 5.5.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `vmw`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(211) NOT NULL,
  `password` varchar(212) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin@admin.com', 'CHANGE_ME_BEFORE_USE');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` varchar(110) NOT NULL,
  `image` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `price` varchar(110) NOT NULL,
  `stock` varchar(32) NOT NULL DEFAULT '50',
  `category` varchar(120) NOT NULL,
  `image` varchar(120) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=23 ;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `title`, `price`, `stock`, `category`, `image`) VALUES
(17, 'Oil Change, Lube & Filter', '1000', '50', '', 'banner-1.jpg'),
(18, 'Air Filter Checking', '500', '50', '', 'replace-engine-air-filter-extreme-1050x675.jpg'),
(19, 'Engine Inspection', '20000', '58', '', 'Dmvm08eX0AA3XVD.jpg'),
(20, 'Tire Pressure Checking', '50', '48', '', '1_0x0_1632x1224_0x520_tyre_pressure_check_2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `mechanic`
--

CREATE TABLE IF NOT EXISTS `mechanic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(202) NOT NULL,
  `password` varchar(250) NOT NULL,
  `mobile` varchar(212) NOT NULL,
  `service` varchar(213) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `mechanic`
--

INSERT INTO `mechanic` (`id`, `name`, `email`, `password`, `mobile`, `service`) VALUES
(12, 'Hassan', 'hassan@gmail.com', 'CHANGE_ME_BEFORE_USE', '0300123456789', 'Car Mechanic');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(210) NOT NULL,
  `mobile` varchar(205) NOT NULL,
  `city` varchar(210) NOT NULL,
  `service_name` varchar(110) NOT NULL,
  `payment` varchar(111) NOT NULL,
  `mechanic` varchar(32) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` varchar(115) NOT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  `account_no` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=13 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `mobile`, `city`, `service_name`, `payment`, `mechanic`, `order_date`, `status`, `payment_method`, `account_no`) VALUES
(9, 'test', 'test@gamil.com', '645454', 'Karachi', 'Engine Inspection', '20000', '', '2019-05-20 18:43:57', 'Confirm', NULL, NULL),
(10, 'test', 'test@gamil.com', '5345545', 'Karachi', 'Belts and Hoses', '1000', 'Hassan', '2025-07-12 19:34:40', 'Confirm', NULL, NULL),
(11, 'Sana', 'sana@gmail.com', '03335555633', 'National Institute of Health', 'Tire Pressure Checking', '50', '', '2025-07-12 23:39:57', 'Confirm', NULL, NULL),
(12, 'Sana', 'sana@gmail.com', '03335555633', 'National Institute of Health', 'Engine Inspection', '20000', '', '2025-07-12 23:39:38', 'Confirm', 'Credit/Debit Card', '5454654654');

-- --------------------------------------------------------

--
-- Table structure for table `owner_request`
--

CREATE TABLE IF NOT EXISTS `owner_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `cnic` varchar(50) NOT NULL,
  `email` varchar(210) NOT NULL,
  `mobile` varchar(205) NOT NULL,
  `payment` varchar(210) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` varchar(115) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `owner_request`
--

INSERT INTO `owner_request` (`id`, `name`, `cnic`, `email`, `mobile`, `payment`, `order_date`, `status`) VALUES
(9, 'Test User', '564444444444', 'test@gamil.com', '465564546546', 'Confirm', '2019-04-08 19:10:23', 'Proceed');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE IF NOT EXISTS `ratings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `order_id`, `email`, `rating`) VALUES
(1, 11, 'sana@gmail.com', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(202) NOT NULL,
  `password` varchar(250) NOT NULL,
  `mobile` varchar(212) NOT NULL,
  `city` varchar(213) NOT NULL,
  `address` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=16 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `mobile`, `city`, `address`) VALUES
(5, 'usman', 'usman@gmail.com', 'CHANGE_ME_BEFORE_USE', '123456789', 'Multan', ''),
(15, 'Sana', 'sana@gmail.com', 'CHANGE_ME_BEFORE_USE', '0300252644', 'Lahore', 'test');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
