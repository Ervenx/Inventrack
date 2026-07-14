db_keuanga- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 08:57 AM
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
-- Database: `inventrack`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `created_at`) VALUES
(2, 'ATK', 'atk', ' Kategori ini untuk barang-barang ATK seperti, Pulpen, Pensil, Penggaris,dll', 'fas fa-pen-to-square', '2026-05-19 07:20:01'),
(3, 'Elektronik', 'elektronik', 'Kategori ini untuk barang-barang Elektronik, seperti Laptop, Tablet, Proyektor, Layar,dll\r\n', 'fas fa-laptop', '2026-05-19 07:22:24'),
(4, 'Furniture', 'furniture', 'Kategori Ini untuk barang-barang Furniture, Seperti Kursi, Meja, Lemari, Rak,dll', 'fas fa-chair', '2026-05-19 07:25:26');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `code` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `stock_min` int(11) DEFAULT 5,
  `condition` enum('good','damaged') DEFAULT 'good',
  `image` varchar(255) DEFAULT NULL,
  `is_borrowable` tinyint(4) DEFAULT 1,
  `is_takeable` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `category_id`, `name`, `code`, `description`, `stock`, `stock_min`, `condition`, `image`, `is_borrowable`, `is_takeable`, `created_at`, `updated_at`) VALUES
(1, 4, 'Rak Buku', 'FUR-001', 'Rak Ini digunakan untuk keperluan Kantor', 7, 3, 'good', '6a0c129105ff7-1779176081.jpg', 1, 0, '2026-05-19 07:34:41', '2026-05-19 21:24:03'),
(2, 3, 'Laptop Thinkpad T490', 'ELK-001', 'Laptop Yang disediakan kantor untuk keperluan operasional', 15, 2, 'good', '6a0c13107e6d6-1779176208.jpg', 1, 0, '2026-05-19 07:36:48', '2026-05-19 08:00:22'),
(4, 2, 'Pulpen', 'ATK-001', 'Pulpen Joyko', 23, 12, 'good', '6a0c365f14d50-1779185247.jpg', 0, 1, '2026-05-19 10:07:27', '2026-05-19 12:18:35'),
(5, 2, 'Penggaris Besi 30cm', 'ATK-002', 'Penggaris Besi', 5, 2, 'good', '6a0c575e3ab4e-1779193694.jpg', 1, 0, '2026-05-19 12:28:14', '2026-05-19 12:38:35'),
(6, 2, 'Pensil', 'ATK-003', 'Pensil 2B', 15, 1, 'good', '6a0cd5750f794-1779225973.jpg', 0, 1, '2026-05-19 21:26:13', '2026-05-25 10:49:48'),
(7, 4, 'Meja Letter L', 'FUR-002', 'Meja Buat kerja', 5, 1, 'good', '6a14734397175-1779725123.jpg', 0, 1, '2026-05-25 16:05:23', '2026-05-25 16:05:23');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `is_read` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 1, 'Request Baru Masuk ⏳', 'Sistem menerima request baru dari Staff Gudang. Harap cek halaman Permintaan untuk ditindaklanjuti.', 'warning', 1, '2026-05-25 10:46:01'),
(2, 4, 'Permintaan Disetujui 🎉', 'Permintaan Pengambilan barang [Pensil] telah disetujui oleh Admin.', 'success', 1, '2026-05-25 10:49:48'),
(3, 1, 'Request Baru Masuk ⏳', 'Sistem menerima request baru dari Staff Gudang. Harap cek halaman Permintaan untuk ditindaklanjuti.', 'warning', 1, '2026-05-25 10:52:26'),
(4, 4, 'Permintaan Ditolak ❌', 'Permintaan barang [Laptop Thinkpad T490] ditolak oleh Admin. Catatan: ogah', 'danger', 1, '2026-05-25 10:53:10');

-- --------------------------------------------------------

--
-- Table structure for table `restock_logs`
--

CREATE TABLE `restock_logs` (
  `id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `qty_before` int(11) DEFAULT NULL,
  `qty_added` int(11) DEFAULT NULL,
  `qty_after` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restock_logs`
--

INSERT INTO `restock_logs` (`id`, `item_id`, `admin_id`, `qty_before`, `qty_added`, `qty_after`, `notes`, `created_at`) VALUES
(1, 2, 1, 5, 10, 15, 'Pembelian baru dari Lenovo', '2026-05-19 08:00:22'),
(2, 6, 1, 0, 20, 20, 'beli dari supplier', '2026-05-19 21:28:49');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `type` enum('borrow','take') NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','returned') DEFAULT 'pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `notes_user` text DEFAULT NULL,
  `notes_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `item_id`, `type`, `quantity`, `status`, `request_date`, `approved_by`, `approved_at`, `due_date`, `returned_at`, `notes_user`, `notes_admin`) VALUES
(1, 4, 2, 'borrow', 1, 'rejected', '2026-05-19 08:11:19', 1, '2026-05-19 09:52:00', '2026-05-19', NULL, 'Untuk Keperluan Operasional bagian Keuangan', 'udh dittd manager belum?'),
(2, 4, 1, 'borrow', 1, 'returned', '2026-05-19 09:29:58', 1, '2026-05-19 09:51:46', '2026-05-19', '2026-05-19 10:10:29', 'Untuk naruh Folder Arsip tahun 2020-2025', 'ya approve'),
(3, 4, 4, 'take', 1, 'approved', '2026-05-19 12:17:50', 1, '2026-05-19 12:18:35', NULL, NULL, 'nulis', 'ambil di gedung'),
(4, 4, 5, 'borrow', 1, 'returned', '2026-05-19 12:29:01', 1, '2026-05-19 12:31:46', '2026-05-19', '2026-05-19 12:38:35', 'keperluan ngukur\r\n', 'siap'),
(5, 4, 1, 'borrow', 2, 'returned', '2026-05-19 21:21:29', 1, '2026-05-19 21:22:41', '2026-05-20', '2026-05-19 21:24:03', 'Buat Pengarsipan Folder Perbenjakan 2023-2025', 'ambil di kantor ya'),
(6, 4, 6, 'take', 10, 'approved', '2026-05-19 21:26:52', 1, '2026-05-19 21:28:19', NULL, NULL, 'buat satu divisi mas', 'sok diambil weh'),
(7, 4, 6, 'take', 5, 'approved', '2026-05-25 10:46:01', 1, '2026-05-25 10:49:48', NULL, NULL, 'buat nulis', 'oke'),
(8, 4, 2, 'borrow', 1, 'rejected', '2026-05-25 10:52:26', 1, '2026-05-25 10:53:10', '2026-05-29', NULL, 'untuk main', 'ogah');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `is_active`, `created_at`) VALUES
(1, 'Administrator', 'admin@mail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2026-05-14 08:41:05'),
(4, 'Muhammad Bintang', 'bintang@gmail.com', '$2y$10$Qnlvedfb2RkCUajmgOQPae2N.w4z1ygMNadvR9L1dTovbuAE2PGsq', 'user', 1, '2026-05-19 05:41:02'),
(6, 'Bachtiar Yusuf', 'ucup@mail.com', '$2y$10$5latzkj7jqkltX/iLZ0Zrur5VdCnCmQ5oKv5f3JhoeXbCEhVjILea', 'user', 1, '2026-05-25 11:29:14'),
(7, 'Daniel Situmorang', 'situmorang@mail.com', '$2y$10$XCu/oNUfMozQoej1EKMTzOUwUOhbz7mxXq.a5VtvwyCNzVxgCr4ra', 'user', 1, '2026-05-25 11:29:58'),
(8, 'admin 2', 'admin2@mail.com', '$2y$10$XqWd5/EtphkAjKXkQXWe8uowtsghJHwAOd5k48X1xIU03koAorKvq', 'admin', 1, '2026-05-25 15:55:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `restock_logs`
--
ALTER TABLE `restock_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `restock_logs`
--
ALTER TABLE `restock_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `restock_logs`
--
ALTER TABLE `restock_logs`
  ADD CONSTRAINT `restock_logs_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `restock_logs_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `transactions_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
