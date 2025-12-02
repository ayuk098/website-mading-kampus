-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 09:34 AM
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
-- Database: `mading_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `nama`, `email`, `message`, `created_at`) VALUES
(1, 'ayy', 'wahyuramadhanimanurung@gmail.com', 'ayayyayayaya', '2025-10-27 14:04:16'),
(2, 'yayayya', 'yaya@gmail.com', 'yayyayaya', '2025-10-28 08:00:19'),
(3, 'Tsalatsa Octavia', 'tsalatsa@gmail.com', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.', '2025-10-28 08:29:40'),
(4, 'fajar wahyu', 'fajar@gmail.com', 'saya ingin bekerja sama', '2025-10-28 09:28:09');

-- --------------------------------------------------------

--
-- Table structure for table `informasi`
--

CREATE TABLE `informasi` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` mediumtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `update_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `informasi`
--

INSERT INTO `informasi` (`id`, `title`, `slug`, `content`, `featured_image`, `author_id`, `created_at`, `update_at`) VALUES
(5, 'Peduli adik asuh 2025', 'peduli-adik-asuh', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 'uploads/img_68fffe42b86de.png', 3, '2025-10-28 06:20:34', '2025-10-28 14:47:27'),
(6, 'GERAKAN SI-PEDULI KAWAN PERIODE 2', 'gerakan-si-peduli-kawan-periode-2', '📢 GERAKAN SI-PEDULI KAWAN PERIODE 2\r\n\r\nHalo, Sobat Sisfo! 👋\r\n\r\n“Karena kita tahu rasanya berjuang, mari jadi alasan orang lain tetap bisa bertahan.”\r\n\r\nSI-Peduli Kawan merupakan kegiatan dari Departemen Advokasi dan Kesejahteraan Mahasiswa HIMASISFO yang bertujuan untuk menghimpun donasi, yang nantinya akan disalurkan kepada mahasiswa Sistem Informasi yang mengalami kesulitan dalam pembayaran UKT.\r\n\r\nDonasi yang terkumpul akan disalurkan dalam bentuk beasiswa bagi mahasiswa yang membutuhkan.\r\n\r\n💸 INFO DONASI:\r\n\r\nBNI: 1854815696 a.n. Najla Hu', 'uploads/img_690021ec931ac.jpg', 3, '2025-10-28 08:52:44', '2025-10-28 08:52:44'),
(7, 'OPEN DONASI BARANG BEKAS SI', 'open-donasi-barang-bekas-si', '[🚨OPEN DONASI BARANG BEKAS SI EXTEND 3 HARI LAGI🚨] ♻✨\r\n\"Satu Barang, Sejuta Manfaat\"\r\n\r\nHalo Sobat Sisfo! 👋💚\r\n“Barang yang tak lagi kita gunakan, bisa menjadi manfaat besar bagi orang lain yang membutuhkan.” 🌟\r\n\r\nHIMASISFO kembali menghadirkan Program Donasi Barang Bekas SI 2025. Lewat program ini, mari bersama-sama menjadi bagian dari kebahagiaan dengan mendonasikan barang-barang layak pakai.\r\n\r\n📦 Periode Pengumpulan: 20 – 23 Oktober 2025\r\n📍 Tempat Pengumpulan: Depan Ruang Kesekretariatan HIMASISFO Patt 1\r\n🎁 Donasi akan disalurkan ke Yayasan Barkasmal Nusantara\r\n\r\n---\r\n\r\n✨ Tata Cara Berdonasi:\r\n1️⃣ Siapkan barang bekas yang masih layak pakai seperti:\r\n       👕 Pakaian: masih layak pakai, bersih, dan rapi\r\n       📚 Buku: buku bacaan, buku pelajaran, novel, dll\r\n       ✏ Alat tulis & perlengkapan sekolah: pensil, pulpen, tas, dll\r\n       🧸 Mainan anak: boneka, puzzle, mainan edukatif\r\n       📦 Lain-lain: barang bekas lain yang bermanfaat\r\n2️⃣ Letakkan barang donasi di depan Ruang Kesekretariatan HIMASISFO selama periode pengumpulan.\r\n3️⃣ Donasi akan disalurkan untuk mendukung kegiatan sosial Yayasan Barkasmal Nusantara.\r\n\r\n📞 Narahubung\r\n\r\n* wa.me/6281318669937 (Rahmat)\r\n* wa.me/6282122048502 (Dzaky)\r\n\r\n---\r\n\r\nDept. Sosial Masyarakat\r\nHIMASISFO UPNVYK Gelora Harmoni 2025/2026\r\n📲 Ig: [@himasisfoupnvyk]\r\n\r\n#BARKASI2025\r\n#SISFOUPNVYK\r\n#HIMASISFOGELORAHARMONI\r\n#HIMASISFOSATUMAJUJAYA\r\n#SATUBARANGSEJUTAMANFAAT', 'uploads/img_6900223f871b7.jpg', 3, '2025-10-28 08:54:07', '2025-10-28 08:54:07'),
(8, 'PENDAFTARAN BERAKSI 2026', 'pendaftaran-beraksi-2025', '<p>🚨 [EXTEND PENDAFTARAN BERAKSI 2025] 🚨 Halo Sobat Beraksi! 👋✨ Kabar gembira buat kalian yang kemarin belum sempat daftar 🎉 Pendaftaran BERAKSI 2025 diperpanjang loh! Jadi masih ada kesempatan emas buat ikutan 🚀 🗓 Extend Pendaftaran: 16&ndash;18 September 2025, 23.59 WIB 📍 Link Pendaftaran: https://forms.gle/2Pxa8egTNuB8MvnH6 📘 Booklet: https://pdflink.to/bookletberaksi2025/ ✨ Informasi tambahan: Peserta diarahkan membentuk tim 2&ndash;3 orang 🤝. Tapi kalau belum ada partner, tetap bisa daftar individu dulu kok. Panitia siap bantu carikan tim, dan kalau belum ketemu, tetap boleh ikut lomba sendiri. Jadi jangan ragu buat daftar ya! 😉 📞 Info lebih lanjut: Gevinta: 088293777701 Sabilla: 087865306775</p>', 'uploads/img_690022c3c23b2.jpg', 3, '2025-10-28 08:56:19', '2025-10-28 14:47:41'),
(9, 'LOWONGAN ANALISIS TATA KELOLA', 'lowongan-analisis-tata-kelola', '<p>🚀 Hi Everyone! We Are Hiring&hellip; PT Tatacipta Teknologi Indonesia membuka lowongan Analis Tata Kelola (Project Base) untuk kamu yang Teliti, Komunikatif, dan punya Passion untuk menjadi seorang Analis. 📍 Durasi: &plusmn; 3 bulan 📌 Wajib hadir ke kantor 2x seminggu 💼 Tugas: Melakukan proses analisis dan FGD. 📧 Kirim CV kamu &amp; dokumen pendukung ke: hrd@pttati.co.id 📧 Subjek email: Analis Casual_(Nama) Jangan lewatkan kesempatan ini untuk berperan dalam proyek strategis dan memperluas pengalamanmu! #LowonganKerja #TATI #TATAKelola #ProjectBase #KarierIT #InfoMagang #SistemInformasi</p>', 'uploads/img_6900232a21203.jpg', 3, '2025-10-28 08:58:02', '2025-10-28 14:39:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor','user') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Wahyu Ramadani Manurung', 'wahyuramadhanimanurung@gmail.com', '$2y$10$m.qu5zGSRIFx8Ym0yCCL0e/fQZT/quU153bjhJJgArdhJWnpSA6R.', 'user', '2025-10-27 11:21:21'),
(2, 'sapta manurung', 'sap@gmail.com', '$2y$10$KjeWpYHI5LYXHBmoiyYr/eswWgbSu5Z77E9a/7lJ2C3DIsvZ3AaH2', 'user', '2025-10-27 11:27:18'),
(3, 'etmin', 'etmin@gmail.com', '$2y$10$KVKVFBw2YZjxg.MRqolWFeMcDPvwIRM16hDT2qoRczAO75B2XfOQG', 'admin', '2025-10-28 01:12:48'),
(4, 'keysha', 'key@gmail.com', '$2y$10$xGyNd9XRgJtEVl7GCZ8amuAD1AO8S2ARKfwfDdLg9l2z2Q3ahJhgG', 'user', '2025-10-28 05:37:26'),
(5, 'pita', 'pita@gmail.com', '$2y$10$zqissLhsqKl2WbnCRixyG.cg8DdEFouVRNxVtwFRG/jRHraGzi9re', 'user', '2025-10-28 10:38:24'),
(6, 'fajar wahyu', 'fajar@gmail.com', '$2y$10$pzjsgUanZxvpBEg3eGpUsuhhepulLGahK4k56ZubrZ6wTaEd2.8bm', 'user', '2025-10-28 16:26:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `informasi`
--
ALTER TABLE `informasi`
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
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
