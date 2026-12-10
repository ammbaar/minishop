-- Adminer 4.8.1 MySQL 10.4.28-MariaDB dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE `minishop` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;
USE `minishop`;

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `total_item` int(11) NOT NULL,
  `total_qty` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


CREATE TABLE `pesanan_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


CREATE TABLE `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_produk` varchar(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `aktif` int(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `produk` (`id`, `kode_produk`, `nama`, `harga`, `deskripsi`, `id_kategori`, `stok`, `aktif`) VALUES
(1,	'P-1',	'Shirt',	55000,	'This shirt is made of breathable cotton, making it comfortable for both office work and casual outings.',	1,	12,	1),
(2,	'P-2',	'Jacket',	245000,	'This jacket is made of soft cotton and has a zipper in the front. It looks simple, comfortable, and easy to match with any outfit.',	1,	12,	1),
(3,	'P-3',	'Digital Camera',	2700000,	'Reliable, easy-to-carry camera ideal for trips, family events, and casual content creation. Delivers clear colors, simple controls, and memory card support so you can shoot more without slowing down.',	2,	6,	1),
(4,	'P-4',	'Backpack',	465000,	'This backpack is lightweight yet very durable, so it easily holds your laptop, notebooks, and a water bottle. The bag has a spacious main compartment, a padded laptop sleeve, and two side pockets.',	1,	6,	1),
(5,	'P-5',	'Smart Lamp',	1900000,	'Smart bedside lamp works with Alexa and Google Home to free up your hands, you can switch on/off and even change the colors of your lamp by simple voice command.',	2,	12,	1);

CREATE TABLE `produk_kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(100) NOT NULL,
  `aktif` int(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `produk_kategori` (`id`, `kategori`, `aktif`) VALUES
(1,	'Fashion',	1),
(2,	'Electronic',	1);

CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `tgl_buat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `aktif` int(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `user` (`id`, `username`, `password`, `tgl_buat`, `aktif`) VALUES
(1,	'admin',	'8cb2237d0679ca88db6464eac60da96345513964',	'2026-12-09 11:48:58',	1);

-- 2026-12-10 05:57:31
