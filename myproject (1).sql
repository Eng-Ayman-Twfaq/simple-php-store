-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2024 at 09:06 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(10) NOT NULL,
  `name` varchar(30) NOT NULL,
  `type` varchar(100) NOT NULL,
  `price` int(20) NOT NULL,
  `image` blob NOT NULL,
  `seller` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `type`, `price`, `image`, `seller`) VALUES
(3, 'ماوس وكيبورد جيمنج', 'احترافي', 3500, 0x38317039797854315649532e5f41435f53593435305f2e6a7067, 'الصرخة للبرمجيات'),
(4, 'حاسوب جيمنج', 'احترافي مرن', 200000, 0x52202831292e6a7067, 'الصرخة للبرمجيات'),
(5, 'حاسوب شخصي', 'مواصفات عالية', 150000, 0x4f4950202831292e6a7067, 'القصر'),
(6, 'سماعة جيمنج', 'لعشاق الالعاب', 5000, 0x4f4950202832292e6a7067, 'الصرخة للبرمجيات'),
(7, 'ماوس جيمنج', 'مرن', 3000, 0x36343934313662623634323539333030343161343566323131323834323130332d35343339362e6a7067, 'الاسطورة'),
(8, 'صندوق حاسوب', 'جيمنج', 100000, 0x4465736b746f70735f2e706e67, 'القصر'),
(9, 'حاسوب شخص', 'معالج ورام قوي', 200000, 0x303030313835355f617375732d7669766f626f6f6b2d31342d7834303966612d62763539332d696e74656c2d636f72652d69332d313074682d67656e2d31342d696e63682d6c6170746f705f3431352e706e67, 'الاسطورة'),
(10, 'توصيلة تايب سي', 'سريع الشحن', 1500, 0x35303835613864392d376637312d346432302d383361302d6233326535363339383831652d3130303078313030302d6e316b6a30694b6a5a5431434a746970725051414d49306448716354507843334a4833647730436d2e6a7067, 'القصر'),
(11, 'تحويل من hd الي vgi', 'الاصلي', 1000, 0x322d33302d322e706e67, 'الصرخة للبرمجيات'),
(12, 'رام', 'الرام 16', 5000, 0x2d2d2d2d2d2d2d2830292e6a7067, 'الاسطورة'),
(13, 'ماوس ', 'خاص للالعاب', 7500, 0x33663934396531326431663564653339663363653336393633643565323430322e6a7067, 'الصرخة للبرمجيات');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Ayman', '77088ayman@gmail.com', '770883615'),
(2, 'Assel', 'assel@gmail.com', '771045656'),
(3, 'Ahmed', 'ahmed@gmail.com', '7730'),
(4, 'ali', 'ali@gmail.com', 'ali');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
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
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
