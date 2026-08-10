-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2026 at 08:28 AM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustkaann`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int(11) NOT NULL,
  `kode_anggota` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL,
  `tanggal_daftar` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `kode_anggota`, `nama`, `jenis_kelamin`, `alamat`, `no_hp`, `tanggal_daftar`) VALUES
(1, 'AG001', 'Anca', 'Laki-laki', 'Ciputat', '081234567890', '2026-08-01'),
(2, 'AG002', 'Hani', 'Perempuan', 'Sulawesi', '081234567891', '2026-08-01'),
(3, 'AG003', 'Ubad', 'Laki-laki', 'Pamulang\r\n', '081234567892', '2026-08-02'),
(4, 'AG004', 'Nata', 'Perempuan', 'Surabaya', '081234567893', '2026-08-02'),
(5, 'AG005', 'Riko', 'Laki-laki', 'Puri Serpong', '081234567894', '2026-08-03'),
(6, 'AG006', 'Dyy', 'Laki-laki', 'Pamulang', '08xxxxxxx', '2026-08-10'),
(7, 'AG007', 'Fiee', 'Perempuan', 'Makassar', '08xxxxxxx', '2026-02-07');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `kode_buku` varchar(20) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pengarang` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `stok` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `id_kategori`, `kode_buku`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `stok`) VALUES
(1, 1, 'BK001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 6),
(2, 1, 'BK002', 'Bumi', 'Tere Liye', 'Gramedia', 2014, 4),
(3, 2, 'BK003', 'Pemrograman PHP', 'Jubilee Enterprise', 'Elex Media', 2022, 6),
(4, 2, 'BK004', 'Belajar MySQL', 'Rizky Kurniawan', 'Informatika', 2021, 3),
(5, 3, 'BK005', 'Strategi Belajar Efektif', 'A. Nugroho', 'Erlangga', 2020, 7),
(6, 4, 'BK006', 'Basis Data', 'Rosa A.S', 'Informatika', 2023, 5),
(7, 4, 'BK007', 'Algoritma dan Pemrograman', 'Abdul Kadir', 'Andi', 2022, 8),
(8, 5, 'BK008', 'Sejarah Indonesia', 'M.C. Ricklefs', 'Gramedia', 2019, 4),
(9, 6, 'BK009', 'Fiqih Islam', 'Sayyid Sabiq', 'Pustaka', 2018, 5),
(10, 7, 'BK010', 'Fisika Dasar', 'Halliday', 'Erlangga', 2021, 6),
(11, 9, 'BK011', 'Roblox vs Real Life', 'Sucky ', 'Jogja Unity', 2025, 24);

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `id_denda` int(11) NOT NULL,
  `nama_denda` varchar(100) DEFAULT NULL,
  `denda_per_hari` decimal(10,2) NOT NULL,
  `maksimal_hari` int(11) DEFAULT '3'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `denda`
--

INSERT INTO `denda` (`id_denda`, `nama_denda`, `denda_per_hari`, `maksimal_hari`) VALUES
(1, 'Denda Perpustakaan', '2000.00', 3);

-- --------------------------------------------------------

--
-- Table structure for table `detail_pinjam`
--

CREATE TABLE `detail_pinjam` (
  `id_detail` int(11) NOT NULL,
  `id_peminjaman` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `jumlah` int(11) DEFAULT '1',
  `tanggal_kembali` date DEFAULT NULL,
  `terlambat` int(11) DEFAULT '0',
  `denda` decimal(10,2) DEFAULT '0.00',
  `status` enum('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail_pinjam`
--

INSERT INTO `detail_pinjam` (`id_detail`, `id_peminjaman`, `id_buku`, `jumlah`, `tanggal_kembali`, `terlambat`, `denda`, `status`) VALUES
(1, 1, 1, 1, '2026-08-10', 6, '12000.00', 'Dikembalikan'),
(2, 1, 3, 1, NULL, 0, '0.00', 'Dipinjam'),
(3, 2, 6, 1, NULL, 0, '0.00', 'Dipinjam'),
(4, 3, 7, 1, '2026-08-08', 2, '4000.00', 'Dikembalikan'),
(5, 4, 11, 1, NULL, 0, '0.00', 'Dipinjam'),
(6, 5, 11, 1, NULL, 0, '0.00', 'Dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_buku`
--

CREATE TABLE `kategori_buku` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori_buku`
--

INSERT INTO `kategori_buku` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Novel'),
(2, 'Teknologi'),
(3, 'Pendidikan'),
(4, 'Komputer'),
(5, 'Sejarah'),
(6, 'Agama'),
(7, 'Sains'),
(8, 'Ekonomi'),
(9, 'Fantasi');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_anggota` int(11) NOT NULL,
  `id_denda` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `total_denda` decimal(10,2) DEFAULT '0.00',
  `status` enum('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `id_anggota`, `id_denda`, `tanggal_pinjam`, `tanggal_jatuh_tempo`, `tanggal_kembali`, `total_denda`, `status`) VALUES
(1, 1, 1, 1, '2026-08-01', '2026-08-04', NULL, '0.00', 'Dipinjam'),
(2, 2, 2, 1, '2026-08-02', '2026-08-05', NULL, '0.00', 'Dipinjam'),
(3, 1, 3, 1, '2026-08-03', '2026-08-06', NULL, '0.00', ''),
(4, 1, 6, 1, '2026-08-10', '2026-08-13', NULL, '0.00', 'Dipinjam'),
(5, 4, 7, 1, '2026-08-01', '2026-08-13', NULL, '0.00', 'Dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','petugas') DEFAULT 'petugas',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `status`) VALUES
(1, 'admin', '$2y$10$c4vMU/XUxPxGgRc9iLCbquuzgm9Y0WV0iKiFlCbhSoCkk3vGRepJ6', 'Admin', 'admin', 'Aktif'),
(2, 'admin2', '$2y$10$xo0Ompf6Gy8ixi4L.K94RO8MdNxWWyUC5WyTrHtAlLcir3IQiy2gy', 'Ulfiee', 'petugas', 'Aktif'),
(3, 'admin3', '$2y$10$ybE9fUk2OLBNEJ392mzaSezf6sk5bjh5BRghtvy0Q8JtTzLT.wM/m', 'Dyy', 'petugas', 'Nonaktif'),
(4, 'admin4', '$2y$10$2sSeIjzvNsOX0vbBSvDfXeJxblL3cNrMOZYzQas8PzV479rR0E54u', 'admin hitam', 'admin', 'Aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `kode_anggota` (`kode_anggota`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD UNIQUE KEY `kode_buku` (`kode_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id_denda`);

--
-- Indexes for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_peminjaman` (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_anggota` (`id_anggota`),
  ADD KEY `id_denda` (`id_denda`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `denda`
--
ALTER TABLE `denda`
  MODIFY `id_denda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_buku` (`id_kategori`) ON UPDATE CASCADE;

--
-- Constraints for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD CONSTRAINT `detail_pinjam_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pinjam_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`id_denda`) REFERENCES `denda` (`id_denda`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
