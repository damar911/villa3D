-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 24, 2025 at 06:00 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `villa_3310`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminnn`
--

CREATE TABLE `adminnn` (
  `id_admin` int NOT NULL,
  `username_admin` varchar(30) NOT NULL,
  `password_admin` varchar(10) NOT NULL,
  `no_admin` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `adminnn`
--

INSERT INTO `adminnn` (`id_admin`, `username_admin`, `password_admin`, `no_admin`, `created_at`) VALUES
(1, 'erika', '12345', '086743647272', '2025-11-16 14:26:18'),
(2, 'dimasdaludamara', '24123310', '089911227755', '2025-11-17 14:01:44'),
(3, 'dimas', '3310', '087766993355', '2025-11-18 11:33:30');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password_user` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `no_user` varchar(15) NOT NULL,
  `email_user` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `user_name`, `password_user`, `no_user`, `email_user`) VALUES
(1, 'damar', '24123310', '089988776622', 'damar@gmail.com'),
(2, 'dimas', '11111', '082248284614', 'dimasdalu@gmail.com'),
(3, 'daluu', '55555', '087673648284', 'dimasdamar@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `villa`
--

CREATE TABLE `villa` (
  `id_villa` int NOT NULL,
  `nama_villa` varchar(50) NOT NULL,
  `harga_villa` int NOT NULL,
  `kapasitas_villa` int NOT NULL,
  `kamar_villa` int NOT NULL,
  `kolam_renang_villa` enum('Yes','No') NOT NULL,
  `images` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_admin` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `villa`
--

INSERT INTO `villa` (`id_villa`, `nama_villa`, `harga_villa`, `kapasitas_villa`, `kamar_villa`, `kolam_renang_villa`, `images`, `created_at`, `id_admin`) VALUES
(1, 'Villa Candi Kecil Empat', 2800000, 6, 3, 'Yes', 'uploads/villa-1.png', '2025-11-16 15:16:48', 1),
(2, 'Villa Ibiza', 2100000, 6, 3, 'No', 'uploads/villa-2.png', '2025-11-16 15:16:48', 2),
(3, 'Villa Bewa', 2500000, 6, 3, 'Yes', 'uploads/villa-3.png', '2025-11-16 15:16:48', 2),
(4, 'Villa Candi Kecil Tiga', 2800000, 6, 3, 'Yes', 'uploads/villa-1.png', '2025-11-16 15:16:48', 1),
(5, 'Villa Ibiza', 2100000, 6, 3, 'Yes', 'uploads/villa-3.png', '2025-11-16 15:16:48', 1),
(6, 'Villa Bewa', 2500000, 6, 3, 'Yes', 'uploads/villa-6.png', '2025-11-16 15:16:48', 2),
(9, 'istimewa ', 3500000, 12, 7, 'Yes', 'uploads/villa-3.png', '2025-11-17 12:51:09', 1),
(16, 'spesial', 2300000, 8, 4, 'No', 'uploads/villa-4.png', '2025-11-21 13:10:30', 2),
(17, 'kebersamaan', 4000000, 20, 10, 'Yes', 'uploads/villa-5.png', '2025-11-22 15:37:04', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminnn`
--
ALTER TABLE `adminnn`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `villa`
--
ALTER TABLE `villa`
  ADD PRIMARY KEY (`id_villa`),
  ADD KEY `id_admin` (`id_admin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminnn`
--
ALTER TABLE `adminnn`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `villa`
--
ALTER TABLE `villa`
  MODIFY `id_villa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `villa`
--
ALTER TABLE `villa`
  ADD CONSTRAINT `villa_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `adminnn` (`id_admin`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
