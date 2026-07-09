-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2026 at 06:34 AM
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
-- Database: `db_aset_si`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kode_barang` varchar(20) NOT NULL,
  `kode_kategori` varchar(10) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `merk` varchar(100) DEFAULT NULL,
  `spesifikasi` text DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat','Hilang') DEFAULT NULL,
  `status` enum('Tersedia','Dipinjam','Maintenance') DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `lokasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kode_barang`, `kode_kategori`, `nama_barang`, `merk`, `spesifikasi`, `jumlah`, `kondisi`, `status`, `foto`, `lokasi`) VALUES
('BRG001', 'KTG001', 'Komputer PC', 'DELL', 'Komputer berwarna hitam dengan kondisi baik', 0, 'Baik', 'Dipinjam', '1782921564.jpg', 'Laboratorium SI'),
('BRG002', 'KTG004', 'Proyektor LCD', 'Acer', 'LCD warna hitam', 9, 'Baik', 'Tersedia', '1782921628.jpg', 'Prodi SI'),
('BRG003', 'KTG005', 'Kabel Panjang', 'SNI', 'Ukuran kabel 2M', 4, 'Baik', 'Tersedia', '1782974462.jpg', 'Laboratorium SI');

-- --------------------------------------------------------

--
-- Table structure for table `denda`
--

CREATE TABLE `denda` (
  `kode_denda` varchar(20) NOT NULL,
  `kode_pengembalian` varchar(20) DEFAULT NULL,
  `jenis_kerusakan` varchar(100) DEFAULT NULL,
  `nominal` decimal(15,2) DEFAULT NULL,
  `status_pembayaran` enum('Belum Dibayar','Sudah Dibayar') DEFAULT NULL,
  `tanggal_denda` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `kode_peminjaman` varchar(20) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `kode_kategori` varchar(10) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_barang`
--

INSERT INTO `kategori_barang` (`kode_kategori`, `nama_kategori`, `keterangan`) VALUES
('KTG001', 'Elektronik', 'Aset elektronik yang digunakan untuk kegiatan perkuliahan, praktikum, administrasi, dan operasional jurusan.'),
('KTG002', 'Peralatan Jaringan', 'Aset yang digunakan untuk membangun, mengelola, dan mendukung jaringan komputer.'),
('KTG003', 'Peralatan Kantor', 'Aset yang digunakan untuk menunjang kegiatan administrasi dan operasional perkantoran.'),
('KTG004', 'Peralatan Multimedia', 'Aset yang digunakan untuk presentasi, dokumentasi, dan kegiatan multimedia.'),
('KTG005', 'Perlengkapan', 'Aset pendukung yang digunakan dalam kegiatan akademik maupun administrasi.');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `angkatan` year(4) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `username`, `password`, `nama`, `kelas`, `angkatan`, `email`, `no_hp`) VALUES
('60900124115', '60900124115', '115', 'Andini Aprilia Ilela', 'E', '2024', 'andiniaprilia@gmail.com', '085174372442'),
('60900124116', '60900124116', '116', 'Mohd. Amirul', 'A', '2023', 'Amirul@gmail.com', '08234161371'),
('60900124117', '60900124117', '117', 'Restu Dirgahayu', 'E', '2024', 'Restu@gmail.com', '081356941017'),
('60900124119', '60900124119', '119', 'NurHikmah', 'C', '2023', 'Hikma@gmail.com', '081234567'),
('6090012420', '6090012420', '420', 'mirul', 'A', '2021', 'mirul@gmail.com', '0987654');

-- --------------------------------------------------------

--
-- Table structure for table `maintenance`
--

CREATE TABLE `maintenance` (
  `kode_maintenance` varchar(20) NOT NULL,
  `kode_barang` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis_perbaikan` varchar(100) DEFAULT NULL,
  `biaya` decimal(15,2) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `kode_peminjaman` varchar(20) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `tujuan` text DEFAULT NULL,
  `Penanggung_Jawab` varchar(100) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `batas_pengembalian` date DEFAULT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `status` enum('Menunggu Persetujuan','Disetujui','Dipinjam','Menunggu Verifikasi','Dikembalikan','Selesai','Ditolak') DEFAULT 'Menunggu Persetujuan',
  `denda` int(11) NOT NULL,
  `waktu_pengajuan` timestamp NOT NULL DEFAULT current_timestamp(),
  `keterangan_admin` text DEFAULT NULL,
  `jumlah_disetujui` int(11) DEFAULT NULL,
  `foto_pengembalian` varchar(255) DEFAULT NULL,
  `catatan_pengembalian` text DEFAULT NULL,
  `denda_telat` int(11) DEFAULT 0,
  `denda_rusak` int(11) DEFAULT 0,
  `hari_telat` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`kode_peminjaman`, `nim`, `kode_barang`, `jumlah_pinjam`, `tujuan`, `Penanggung_Jawab`, `tanggal_pinjam`, `batas_pengembalian`, `tanggal_pengembalian`, `status`, `denda`, `waktu_pengajuan`, `keterangan_admin`, `jumlah_disetujui`, `foto_pengembalian`, `catatan_pengembalian`, `denda_telat`, `denda_rusak`, `hari_telat`) VALUES
('PJM001', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM002', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM003', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM004', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM005', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM006', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM007', '60900124115', 'BRG002', 1, 'belajar', 'Pak Nahrun', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM010', '6090012420', 'BRG002', 8, 'belajar', 'Pak Rezky', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM011', '6090012420', 'BRG002', 8, 'xxx', 'xxx', '2026-07-02', '2026-07-09', NULL, 'Ditolak', 0, '2026-07-08 22:21:58', NULL, NULL, NULL, NULL, 0, 0, 0),
('PJM013', '60900124115', 'BRG002', 2, 'belajar', 'Pak budi', '2026-07-09', '2026-07-16', NULL, '', 0, '2026-07-08 23:26:21', NULL, NULL, 'PJM013_1783562967.jpg', 'barang kembali baik', 0, 0, 0),
('PJM014', '60900124115', 'BRG002', 3, 'belajar', 'Pak budi', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-08 23:27:13', 'stok sisa sedikit', NULL, 'PJM014_1783563469.jpg', '', 0, 0, 0),
('PJM015', '60900124115', 'BRG002', 8, 'belajar', 'Pak budi', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-09 01:48:29', 'stok sedikit', 3, 'PJM015_1783563480.jpg', '', 0, 0, 0),
('PJM016', '60900124117', 'BRG002', 11, 'belajar', 'Pak Nahrun', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-09 02:41:41', 'tidak boleh serakah', 2, 'PJM016_1783565349.jpg', 'hilang kabel', 0, 0, 0),
('PJM017', '60900124117', 'BRG002', 2, 'Belajat', 'Rj', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-09 02:57:06', '', 2, 'PJM017_1783566522.jpg', '', 0, 0, 0),
('PJM018', '60900124115', 'BRG002', 2, 'belajar', 'andini', '2026-07-09', '2026-07-16', NULL, '', 50000, '2026-07-09 03:21:19', '', 2, 'PJM018_1783567332.jpg', 'barang rusak', 0, 0, 0),
('PJM019', '60900124115', 'BRG002', 1, 'Belajat', 'keti', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-09 03:25:40', '', 1, 'PJM019_1783567714.jpg', '', 0, 0, 0),
('PJM020', '60900124115', 'BRG002', 1, 'belajar', 'keti E', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-09 03:29:07', NULL, 1, 'PJM020_1783567901.jpg', '', 0, 0, 0),
('PJM021', '60900124115', 'BRG002', 11, 'belajar', 'Ketua Tingkat Kelas E', '2026-07-09', '2026-07-16', NULL, 'Dikembalikan', 0, '2026-07-09 04:10:39', 'Stok Terbatas', 5, 'PJM021_1783570351.jpg', '', 0, 0, 0),
('PJM022', '60900124115', 'BRG002', 11, 'belajar', 'Ketua Tingkat Kelas E', '2026-07-09', '2026-07-16', NULL, 'Disetujui', 0, '2026-07-09 04:27:06', 'Stok terbatas', 2, NULL, NULL, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `kode_pengembalian` varchar(20) NOT NULL,
  `kode_peminjaman` varchar(20) DEFAULT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `foto_barang` varchar(255) DEFAULT NULL,
  `catatan_mahasiswa` text DEFAULT NULL,
  `kondisi_barang` enum('Baik','Rusak Ringan','Rusak Berat','Hilang') DEFAULT NULL,
  `status_verifikasi` enum('Menunggu','Diverifikasi') DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','mahasiswa') NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `password`, `role`, `status`) VALUES
('admin', '$2y$10$AIXepllsd52/9fNV7DvUuuYsnfwjn3qZ61VvF1fP.rxD5M1KK2.RW', 'admin', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode_barang`),
  ADD KEY `kode_kategori` (`kode_kategori`);

--
-- Indexes for table `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`kode_denda`),
  ADD KEY `kode_pengembalian` (`kode_pengembalian`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`kode_peminjaman`,`kode_barang`),
  ADD KEY `kode_barang` (`kode_barang`);

--
-- Indexes for table `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`kode_kategori`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nim`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD PRIMARY KEY (`kode_maintenance`),
  ADD KEY `kode_barang` (`kode_barang`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`kode_peminjaman`),
  ADD KEY `nim` (`nim`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`kode_pengembalian`),
  ADD KEY `kode_peminjaman` (`kode_peminjaman`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`kode_kategori`) REFERENCES `kategori_barang` (`kode_kategori`);

--
-- Constraints for table `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_ibfk_1` FOREIGN KEY (`kode_pengembalian`) REFERENCES `pengembalian` (`kode_pengembalian`);

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_ibfk_1` FOREIGN KEY (`kode_peminjaman`) REFERENCES `peminjaman` (`kode_peminjaman`),
  ADD CONSTRAINT `detail_peminjaman_ibfk_2` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`);

--
-- Constraints for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD CONSTRAINT `maintenance_ibfk_1` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`kode_peminjaman`) REFERENCES `peminjaman` (`kode_peminjaman`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
