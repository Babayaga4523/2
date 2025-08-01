-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 02:39 PM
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
-- Database: `phpcosinesimilarityskincare`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `idkategori` int(11) NOT NULL,
  `namakategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`idkategori`, `namakategori`) VALUES
(1, 'Moisturizer'),
(2, 'Serum'),
(3, 'Sunscreen'),
(4, 'Essence'),
(5, 'Toner'),
(6, 'Cleanser'),
(7, 'Treatment'),
(8, 'Masker');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `fotoprofil` varchar(255) NOT NULL,
  `tipekulit` varchar(50) NOT NULL,
  `level` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `email`, `password`, `alamat`, `telepon`, `fotoprofil`, `tipekulit`, `level`) VALUES
(1, 'Administrator', 'admin@gmail.com', 'admin', 'Palembang', '0812345678', 'Untitled.png', 'Kering', 'Admin'),
(19, 'Budi doremi', 'budi@gmail.com', 'budi', 'Jl. Sunan Ampel 3 No.5, Dinoyo, Kec. Lowokwaru, Kota Malang', '081334344989', 'Untitled.png', 'Berminyak', 'Pelanggan'),
(20, 'Khoirul', 'khoirul@gmail.com', 'khoirul', 'Jl. Palembang', '0851902512', 'Untitled.png', 'Berminyak', 'Pelanggan'),
(21, 'Alex', 'alex@gmail.com', 'Alex', 'Jl. Palembang', '085102512', 'Untitled.png', 'Berminyak', 'Pelanggan');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `idproduk` int(11) NOT NULL,
  `idkategori` int(11) NOT NULL,
  `namaproduk` text NOT NULL,
  `komposisi` varchar(255) NOT NULL,
  `hargaproduk` text NOT NULL,
  `brand` text NOT NULL,
  `tipe_kulit` text NOT NULL,
  `fotoproduk` text NOT NULL,
  `deskripsiproduk` text NOT NULL,
  `manfaat` text NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`idproduk`, `idkategori`, `namaproduk`, `komposisi`, `hargaproduk`, `brand`, `tipe_kulit`, `fotoproduk`, `deskripsiproduk`, `manfaat`, `link`) VALUES
(1, 1, 'Wardah Hydrating Aloe Vera Gel', '', '32000', '', 'Kering', '4df7205044d8c4f9c31c3b04b35ac157.jpg', '<p>Gel multifungsi dengan kandungan aloe vera untuk melembapkan dan menenangkan kulit kering.</p>\r\n', '', 'https://www.sociolla.com/face-gel/13659-aloe-vera-gel'),
(2, 3, 'Emina Sun Protection SPF 30', '', '38000', '', 'Normal', '1605599573_3000269_1.jpg', '<p>Sunscreen ringan dengan SPF 30 PA+++ yang melindungi kulit dari sinar UVA dan UVB.</p>\r\n', '', 'https://www.sociolla.com/sunscreen/62711-skin-buddy-sun-protection-spf-30-pa'),
(3, 4, 'SK-II Facial Treatment Essence', '', '900000', '', 'Semua', 'FTE_Hero_KV_SP.webp', '<p>Essence ikonik dengan kandungan Pitera yang membantu mencerahkan dan menyamarkan noda.</p>\r\n', '', 'https://www.sociolla.com/skii/essence'),
(4, 5, 'Some By Mi AHA BHA PHA 30 Days Miracle Toner', '', '135000', '', 'Berjerawat', 'aha_bha_pha_30_days_miracle_toner_-_var_2-min.png', '<p>Toner dengan kombinasi AHA, BHA, PHA untuk membersihkan pori dan meratakan tekstur kulit.</p>\r\n', '', 'https://www.sociolla.com/somebymi/toner'),
(5, 2, 'Avoskin Miraculous Refining Serum', '', '210000', '', 'Kombinasi', '97d37959-7b27-466f-92ac-c7a5f0805a38-image-0-1627354456985.png', '<p>Serum dengan AHA, BHA, Niacinamide, dan Ceramide untuk mencerahkan dan melembutkan kulit.</p>\r\n', '', 'https://www.sociolla.com/avoskin/serum'),
(6, 2, 'Somethinc Niacinamide + Moisture Beet Serum', '', '115000', '', 'Berminyak', 'SERUM-05.jpg', '<p>Serum dengan 10% Niacinamide dan ekstrak beetroot untuk mencerahkan dan melembapkan kulit.</p>\r\n', '', 'https://www.sociolla.com/somethinc/niacinamide'),
(7, 3, 'Azarine Hydrasoothe Sunscreen Gel SPF 45', '', '69000', 'Azarine', 'Berminyak', 'Hydrasoothe-Sunscreen-Gel-New.webp', '<p>Sunscreen gel ringan dengan SPF 45 yang tidak lengket dan melembapkan kulit.</p>\r\n', 'Melindungi', 'https://www.sociolla.com/azarine/sunscreen'),
(8, 2, 'The Ordinary Hyaluronic Acid 2% + B5', '', '170000', 'The Ordinary', 'Semua', '573176fe92502abbf0f3873e30791e96.webp', '<p>Serum pelembap dengan Hyaluronic Acid dan Vitamin B5 untuk kulit lembap dan kenyal.</p>\r\n', 'Melembapkan', 'https://www.sociolla.com/theordinary/hyaluronic'),
(9, 6, 'Bioderma Sensibio H2O Micellar Water', '', '225000', 'Bioderma', 'Sensitif', 'images.jpg', '<p>Pembersih micellar water lembut untuk kulit sensitif, membersihkan makeup dan kotoran.</p>\r\n', 'Membersihkan', 'https://www.sociolla.com/bioderma/sensibio'),
(10, 6, 'Garnier Micellar Cleansing Water', '', '42000', 'Garnier', 'Semua', 'garnier-micellar-water-facial-cleanser-for-sensitive-skin-200ml-40508942450926.webp', '<p>Micellar water untuk membersihkan makeup dan kotoran tanpa bilas, cocok untuk semua kulit.</p>\r\n', 'Membersihkan', 'https://www.sociolla.com/garnier/micellar'),
(11, 5, 'Hada Labo Gokujyun Ultimate Moisturizing Lotion', '', '55000', 'Hada Labo', 'Kering', 'images (1).jpg', '<p>Lotion dengan 4 jenis Hyaluronic Acid untuk hidrasi maksimal dan kulit kenyal.</p>\r\n', 'Melembapkan', 'https://www.sociolla.com/hadalabo/lotion'),
(12, 8, 'Innisfree Super Volcanic Pore Clay Mask', '', '155000', 'Innisfree', 'Berminyak', '6e8957cd-1434-40a9-937a-65e1aa5d7a41-.png', '<p>Masker clay dengan Jeju volcanic cluster untuk membersihkan pori dan kontrol minyak.</p>\r\n', 'Membersihkan', 'https://www.sociolla.com/innisfree/claymask'),
(13, 6, 'COSRX Low pH Good Morning Gel Cleanser', '', '125000', 'COSRX', 'Kombinasi', '4df7205044d8c4f9c31c3b04b35ac157 (1).jpg', '<p>Cleanser dengan pH rendah yang membersihkan lembut dan menjaga keseimbangan kulit.</p>\r\n', 'Membersihkan', 'https://www.sociolla.com/cosrx/cleanser'),
(14, 8, 'Laneige Lip Sleeping Mask Berry', '', '220000', 'Laneige', 'Semua', 'b6aa4db6-4dd3-4528-b5a1-74ea6081047d-.png', '<p>Masker bibir malam hari dengan berry mix complex untuk bibir halus dan lembap.</p>\r\n', 'Melembapkan', 'https://www.sociolla.com/laneige/lipmask'),
(15, 7, 'Eucerin Pro Acne Solution A.I. Clearing Treatment', '', '215000', 'Eucerin', 'Berjerawat', 'b2f596c7314343e4a8c2414687f8c3ad-screen.webp', '<p>Treatment gel dengan AHA dan BHA untuk kulit berjerawat dan komedo.</p>\r\n', 'Mengatasi Jerawat', 'https://www.sociolla.com/eucerin/acne'),
(16, 7, 'ElshéSkin Acne Night Treatment Gel', '', '85000', 'ElshéSkin', 'Berjerawat', '2112fd84-aab8-42bb-8857-4aa5b7f8d2d7-image-0-1631079491169.png', '<p>Gel malam dengan sulfur dan salicylic acid untuk membantu mengurangi jerawat.</p>\r\n', 'Mengatasi Jerawat', 'https://www.sociolla.com/elshe/acnegel'),
(17, 2, 'Nacific Fresh Herb Origin Serum', '', '195000', 'Nacific', 'Kombinasi', '26951-large_default.jpg', '<p>Serum dengan ekstrak calendula dan vitamin C untuk mencerahkan dan menenangkan kulit.</p>\r\n', 'Mencerahkan', 'https://www.sociolla.com/nacific/serum'),
(18, 2, 'Trueve Vitamin C Serum', '', '175000', 'Trueve', 'Normal', 'images (2).jpg', '<p>Serum dengan 10% vitamin C dan Niacinamide untuk mencerahkan dan menyamarkan noda hitam.</p>\r\n', 'Mencerahkan', 'https://www.sociolla.com/trueve/vitaminc'),
(19, 2, 'The Aubree Niacinamide Skin Booster', '', '99000', 'The Aubree', 'Sensitif', 'images (3).jpg', '<p>Serum booster dengan 10% Niacinamide dan Ceramide untuk melembapkan dan memperbaiki skin barrier.</p>\r\n', 'Melembapkan', 'https://www.sociolla.com/aubree/niacinamide'),
(20, 2, 'Mineral Botanica Brightening Serum', '', '105000', 'Mineral Botanica', 'Normal', 'PerfectPurifyingSerum.webp', '<p>Serum pencerah dengan Arbutin dan Niacinamide untuk meratakan warna kulit.</p>\r\n', 'Mencerahkan', 'https://www.sociolla.com/mineralbotanica/serum'),
(21, 5, 'Desa AB', '<p>tomat hijau</p>\r\n', '30000000', 'HUY', '', 'playstore.jpg', '<p>keren banget</p>\r\n', 'memutihkan wajah', 'https://localhost.com123'),
(22, 2, 'Agis Sagita', 'Komposisi', '30000000', 'HUY', '', 'qrcode.png', '<p>keren banget</p>\r\n', 'memutihkan wajah', 'https://google.com'),
(23, 1, 'kontak baru di Edit', 'Komposisi', '30000000', 'HUY', '', 'qrcode.png', '<p>asdasdasdasda</p>\r\n', 'memutihkan wajah', 'https://localhost.com'),
(24, 3, 'prodi3lagi', 'Komposisi', '30000000', 'HUY', 'Kombinasi', 'qrcode.png', '<p>asdasdasd</p>\r\n', 'memutihkan wajah', 'https://localhost.com123'),
(25, 4, 'husein', 'Tahu Bulat', '50000', 'HUY', 'Normal', 'playstore.jpg', '<p>Deskripsi</p>\r\n', 'memutihkan wajah', 'https://localhost.com');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `idwishlist` int(11) NOT NULL,
  `idproduk` int(11) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`idwishlist`, `idproduk`, `id`) VALUES
(1, 6, 19),
(2, 7, 19),
(3, 7, 21),
(4, 20, 21),
(5, 18, 21),
(6, 2, 21),
(8, 22, 21);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`idkategori`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`idproduk`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`idwishlist`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `idkategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `idproduk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `idwishlist` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
