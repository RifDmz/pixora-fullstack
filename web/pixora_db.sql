-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2026 at 10:54 PM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pixora_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `jenis_produk` varchar(100) DEFAULT NULL,
  `deskripsi_produk` text DEFAULT NULL,
  `alamat_email` varchar(100) DEFAULT NULL,
  `nomor_whatsapp` varchar(20) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `tanggal_pesan` timestamp NOT NULL DEFAULT current_timestamp(),
  `link_hasil` varchar(255) DEFAULT NULL,
  `status_pembayaran` varchar(20) DEFAULT 'Pending',
  `status_progres` varchar(50) DEFAULT 'Menunggu Produk',
  `harga` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `jenis_produk`, `deskripsi_produk`, `alamat_email`, `nomor_whatsapp`, `metode_pembayaran`, `status`, `tanggal_pesan`, `link_hasil`, `status_pembayaran`, `status_progres`, `harga`) VALUES
(9, 14, 'Paket Bombastic', '', '', '', 'Transfer Bank', 'pending', '2026-04-20 20:12:52', 'https://drive.google.com/drive/folders/1-0uVnnCRUNL8X41NX6VDAJx49WR9p2b4?usp=sharing', 'Success', 'Completed', 50000);

-- --------------------------------------------------------

--
-- Table structure for table `paket`
--

CREATE TABLE `paket` (
  `id` int(11) NOT NULL,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `durasi` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `paket`
--

INSERT INTO `paket` (`id`, `nama_paket`, `deskripsi`, `harga`, `durasi`, `created_at`) VALUES
(1, 'Paket Bombastic', 'Foto maks. 15 kualitas lebih HD', 50000, '4 hari', '2026-04-20 12:51:18'),
(2, 'Paket Promo', 'Foto maks. 10', 25000, '5 hari', '2026-04-20 15:56:44'),
(4, 'Paket Murce', 'Foto maks. 5', 20000, '5 hari', '2026-04-20 17:51:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `phone`, `email`, `password`, `role`) VALUES
(11, 'gusti', '085225338900', 'althaftegar7@gmail.com', '$2y$10$UO/36H.nPP5L5C.JEktZZeSPRFuDXTLAN/nF53TypQBKamx6hbvP2', 'user'),
(12, 'Admin palen Pixora', '08123456780', 'admin@pixora.com', '$2y$10$u7l5zc1xDh30hOU0NHToSeX3uynyMPMVhxLbP9EtOh9RWKviCSNPW', 'admin'),
(13, 'asep', NULL, 'althaftegar242@gmail.com', '$2y$10$1JFowZQJbkml72GuR4FZI.bp5oDVsRdS9ennHe/d55NnKliqAMrfC', 'user'),
(14, 'agnes', '0895392154102', 'althaftegar71@gmail.com', '$2y$10$Qnar7uQZfbaZZEHrz73l/elllBrK50.yKrV8WeZ98lElYRoz4TNAW', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `paket`
--
ALTER TABLE `paket`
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
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `paket`
--
ALTER TABLE `paket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
