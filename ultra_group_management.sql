-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 23, 2025 at 02:54 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `ultra_group_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `kasbon`
--

CREATE TABLE `kasbon` (
  `id_kasbon` int NOT NULL,
  `id_karyawan` varchar(20) NOT NULL,
  `tanggal_kasbon` date NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text,
  `status_pelunasan` enum('Belum','Lunas','Potong Gaji') DEFAULT 'Belum',
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dirubah_kapan` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `dibuat_oleh` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keuangan_management`
--

CREATE TABLE `keuangan_management` (
  `id_transaksi` int NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('Pemasukan','Pengeluaran') NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text,
  `id_outlet` varchar(10) DEFAULT NULL,
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dibuat_oleh` varchar(50) DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laporan_harian`
--

CREATE TABLE `laporan_harian` (
  `id_laporan` int NOT NULL,
  `id_karyawan` varchar(20) NOT NULL,
  `id_outlet` varchar(10) NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `jml_voucher` int DEFAULT '0',
  `status_absen` varchar(20) DEFAULT NULL,
  `omset_bruto` decimal(15,2) DEFAULT '0.00',
  `potongan_simpanan_wajib` decimal(15,2) DEFAULT '0.00',
  `setoran_simpanan_sukarela` decimal(15,2) DEFAULT '0.00',
  `keterangan` text,
  `penanggung_jawab` varchar(100) DEFAULT NULL,
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dirubah_kapan` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `dibuat_oleh` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `laporan_harian`
--

INSERT INTO `laporan_harian` (`id_laporan`, `id_karyawan`, `id_outlet`, `tanggal_laporan`, `jml_voucher`, `status_absen`, `omset_bruto`, `potongan_simpanan_wajib`, `setoran_simpanan_sukarela`, `keterangan`, `penanggung_jawab`, `dibuat_kapan`, `dirubah_kapan`, `dibuat_oleh`) VALUES
(1, 'EMP-0009', 'OUT-0004', '2025-12-01', 9, 'Hadir', 1350000.00, 30000.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(2, 'EMP-0013', 'OUT-0004', '2025-12-01', 7, 'Hadir', 1050000.00, 100000.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(3, 'EMP-0011', 'OUT-0002', '2025-12-01', 8, 'Hadir', 1200000.00, 50000.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(4, 'EMP-0004', 'OUT-0003', '2025-12-01', 5, 'Hadir', 750000.00, 20000.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(5, 'EMP-0010', 'OUT-0008', '2025-12-01', 12, 'Hadir', 1800000.00, 0.00, 50000.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(6, 'EMP-0006', 'OUT-0003', '2025-12-01', 8, 'Hadir', 1200000.00, 0.00, 250000.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(7, 'EMP-0005', 'OUT-0004', '2025-12-01', 6, 'Hadir', 900000.00, 450000.00, 50000.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(8, 'EMP-0015', 'OUT-0002', '2025-12-01', 6, 'Hadir', 900000.00, 0.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(9, 'EMP-0008', 'OUT-0003', '2025-12-01', 4, 'Hadir', 600000.00, 0.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(10, 'EMP-0012', 'OUT-0003', '2025-12-01', 0, 'Mens', 0.00, 0.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(11, 'EMP-0007', 'OUT-0002', '2025-12-01', 0, 'Mens', 0.00, 0.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner'),
(12, 'EMP-0014', 'OUT-0008', '2025-12-01', 0, 'Off', 0.00, 0.00, 0.00, '', 'EMP-0002', '2025-12-23 09:49:35', '2025-12-23 09:49:35', 'Owner');

-- --------------------------------------------------------

--
-- Table structure for table `master_karyawan`
--

CREATE TABLE `master_karyawan` (
  `id_karyawan` varchar(20) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama_panggung` varchar(50) DEFAULT NULL,
  `jabatan` varchar(50) DEFAULT NULL,
  `id_outlet` varchar(10) DEFAULT NULL,
  `biaya_adm` decimal(10,2) DEFAULT '0.00',
  `biaya_salon` decimal(10,2) DEFAULT '0.00',
  `tanggal_bergabung` date DEFAULT NULL,
  `tanggal_resign` date DEFAULT NULL,
  `status_karyawan` enum('Aktif','Resign') DEFAULT 'Aktif',
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dirubah_kapan` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `dibuat_oleh` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `master_karyawan`
--

INSERT INTO `master_karyawan` (`id_karyawan`, `nik`, `nama_panggung`, `jabatan`, `id_outlet`, `biaya_adm`, `biaya_salon`, `tanggal_bergabung`, `tanggal_resign`, `status_karyawan`, `dibuat_kapan`, `dirubah_kapan`, `dibuat_oleh`) VALUES
('EMP-0001', '3211182739120490', 'Rifky', 'Owner', 'OUT-0001', 0.00, 0.00, '2025-01-01', NULL, 'Aktif', '2025-12-18 21:07:16', '2025-12-23 09:38:39', NULL),
('EMP-0002', '32000201', 'Fatimah', 'Admin', 'OUT-0001', 1500000.00, 500000.00, '2025-08-01', NULL, 'Aktif', '2025-08-01 09:00:00', '2025-12-23 09:38:59', NULL),
('EMP-0003', '32000202', 'Putri', 'Admin', 'OUT-0001', 1500000.00, 500000.00, '2025-08-01', NULL, 'Aktif', '2025-08-01 09:10:00', '2025-12-23 09:38:51', NULL),
('EMP-0004', '32000203', 'Dewi', 'Staff', 'OUT-0003', 1500000.00, 500000.00, '2025-08-01', NULL, 'Aktif', '2025-08-01 09:20:00', NULL, NULL),
('EMP-0005', '32000204', 'Laras', 'Staff', 'OUT-0004', 1500000.00, 500000.00, '2025-08-02', NULL, 'Aktif', '2025-08-02 10:00:00', NULL, NULL),
('EMP-0006', '32000205', 'Indah', 'Staff', 'OUT-0003', 1500000.00, 500000.00, '2025-08-02', NULL, 'Aktif', '2025-08-02 10:15:00', '2025-12-23 09:38:19', NULL),
('EMP-0007', '32000206', 'Siska', 'Staff', 'OUT-0002', 1500000.00, 500000.00, '2025-08-03', NULL, 'Aktif', '2025-08-03 11:00:00', NULL, NULL),
('EMP-0008', '32000207', 'Niken', 'Staff', 'OUT-0003', 1500000.00, 500000.00, '2025-08-03', NULL, 'Aktif', '2025-08-03 11:30:00', NULL, NULL),
('EMP-0009', '32000208', 'Anisa', 'Staff', 'OUT-0004', 1500000.00, 500000.00, '2025-08-04', NULL, 'Aktif', '2025-08-04 09:00:00', NULL, NULL),
('EMP-0010', '32000209', 'Fitri', 'Staff', 'OUT-0008', 1500000.00, 500000.00, '2025-08-04', NULL, 'Aktif', '2025-08-04 10:00:00', '2025-12-23 09:38:13', NULL),
('EMP-0011', '32000210', 'Cantika', 'Staff', 'OUT-0002', 1500000.00, 500000.00, '2025-08-05', NULL, 'Aktif', '2025-08-05 08:45:00', NULL, NULL),
('EMP-0012', '32000211', 'Rina', 'Staff', 'OUT-0003', 1500000.00, 500000.00, '2025-08-05', NULL, 'Aktif', '2025-08-05 14:00:00', NULL, NULL),
('EMP-0013', '32000212', 'Bella', 'Staff', 'OUT-0004', 1500000.00, 500000.00, '2025-08-06', NULL, 'Aktif', '2025-08-06 09:20:00', NULL, NULL),
('EMP-0014', '32000213', 'Zaskia', 'Staff', 'OUT-0008', 1500000.00, 500000.00, '2025-08-06', NULL, 'Aktif', '2025-08-06 10:30:00', '2025-12-23 09:38:32', NULL),
('EMP-0015', '32000214', 'Luna', 'Staff', 'OUT-0002', 1500000.00, 500000.00, '2025-08-07', NULL, 'Aktif', '2025-08-07 09:00:00', NULL, NULL);

--
-- Triggers `master_karyawan`
--
DELIMITER $$
CREATE TRIGGER `auto_insert_user_after_karyawan_join` AFTER INSERT ON `master_karyawan` FOR EACH ROW BEGIN
    DECLARE user_level ENUM('Owner', 'Admin', 'Staff');

    -- Logika Penentuan Level Otomatis berdasarkan Jabatan
    IF NEW.jabatan LIKE '%Owner%' THEN
        SET user_level = 'Owner';
    ELSEIF NEW.jabatan LIKE '%Admin%' OR NEW.jabatan LIKE '%HRD%' OR NEW.jabatan LIKE '%Manager%' THEN
        SET user_level = 'Admin';
    ELSE
        SET user_level = 'Staff';
    END IF;

    -- Insert ke Tabel Users
    INSERT INTO users (id_karyawan, username, password, level, status_aktif)
    VALUES (
        NEW.id_karyawan,      -- ID Karyawan
        NEW.id_karyawan,      -- Username default = ID Karyawan (bisa diganti user nanti)
        MD5(NEW.nik),         -- Password default = NIK
        user_level,           -- Level sesuai jabatan
        1                     -- Status Aktif
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `auto_update_user_status` AFTER UPDATE ON `master_karyawan` FOR EACH ROW BEGIN
    -- Skenario 1: Jika Karyawan RESIGN -> Matikan User (0)
    IF NEW.status_karyawan = 'Resign' THEN
        UPDATE users 
        SET status_aktif = 0 
        WHERE id_karyawan = NEW.id_karyawan;
    
    -- Skenario 2: Jika Karyawan AKTIF (misal salah pencet/re-hire) -> Hidupkan User (1)
    ELSEIF NEW.status_karyawan = 'Aktif' THEN
        UPDATE users 
        SET status_aktif = 1 
        WHERE id_karyawan = NEW.id_karyawan;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `master_outlet`
--

CREATE TABLE `master_outlet` (
  `id_outlet` varchar(10) NOT NULL,
  `nama_outlet` varchar(100) NOT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `alamat` text,
  `status` enum('Aktif','Nonaktif') CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT 'Aktif',
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dirubah_kapan` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `master_outlet`
--

INSERT INTO `master_outlet` (`id_outlet`, `nama_outlet`, `kota`, `alamat`, `status`, `dibuat_kapan`, `dirubah_kapan`) VALUES
('OUT-0001', 'Kantor Pusat', 'Jakarta Pusat', 'Jl. A. Yani Sukarno Hata', 'Aktif', '2025-08-01 08:00:00', '2025-12-21 13:37:05'),
('OUT-0002', 'MTR', 'Jakarta', 'Alamat MTR', 'Aktif', '2025-08-01 08:00:00', NULL),
('OUT-0003', 'Royal', 'Bogor', 'Alamat Royal', 'Aktif', '2025-08-01 08:00:00', NULL),
('OUT-0004', 'Sari Ayu', 'Bekasi', 'Alamat Sari Ayu', 'Aktif', '2025-08-01 08:00:00', NULL),
('OUT-0005', 'Ultra Depok Center', 'Depok', 'Jl. Margonda Raya No. 12, Depok', 'Aktif', '2025-08-02 09:00:00', '2025-08-02 09:00:00'),
('OUT-0006', 'Ultra Bekasi Timur', 'Bekasi', 'Jl. Juanda No. 45, Bekasi Timur', 'Aktif', '2025-08-02 10:00:00', '2025-08-02 10:00:00'),
('OUT-0007', 'Ultra Bogor Point', 'Bogor', 'Jl. Semeru No. 88, Bogor Barat', 'Aktif', '2025-08-03 11:00:00', '2025-08-03 11:00:00'),
('OUT-0008', 'Ultra Sudirman Elite', 'Jakarta Pusat', 'Sudirman Central Business District, Jakarta', 'Aktif', '2025-08-03 14:00:00', '2025-08-03 14:00:00'),
('OUT-0009', 'Ultra Kelapa Gading', 'Jakarta Utara', 'Boulevard Raya No. 101, Kelapa Gading', 'Aktif', '2025-08-04 09:30:00', '2025-08-04 09:30:00'),
('OUT-0010', 'Ultra Bintaro Arcade', 'Jakarta Selatan', 'Bintaro Jaya Sektor 7, Jakarta Selatan', 'Aktif', '2025-08-05 10:00:00', '2025-08-05 10:00:00'),
('OUT-0011', 'Mega Ayu', 'Jakarta Barat', 'Jl. Kenari', 'Aktif', '2025-12-21 13:36:29', '2025-12-21 13:36:29');

-- --------------------------------------------------------

--
-- Table structure for table `master_pribadi`
--

CREATE TABLE `master_pribadi` (
  `nik` varchar(16) NOT NULL,
  `nama_lengkap_ktp` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat_ktp` text,
  `domisili` text,
  `file_foto` varchar(255) DEFAULT NULL,
  `file_ktp` varchar(255) DEFAULT NULL,
  `file_kk` varchar(255) DEFAULT NULL,
  `file_cv` varchar(255) DEFAULT NULL,
  `file_lamaran` varchar(255) DEFAULT NULL,
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dirubah_kapan` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `master_pribadi`
--

INSERT INTO `master_pribadi` (`nik`, `nama_lengkap_ktp`, `tempat_lahir`, `tanggal_lahir`, `alamat_ktp`, `domisili`, `file_foto`, `file_ktp`, `file_kk`, `file_cv`, `file_lamaran`, `dibuat_kapan`, `dirubah_kapan`) VALUES
('32000201', 'Siti Fatimah', 'Jakarta', '2000-01-10', 'Jl. Mawar 1', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-01 09:00:00', NULL),
('32000202', 'Putri Rahayu', 'Bandung', '2001-02-15', 'Jl. Melati 2', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-01 09:10:00', NULL),
('32000203', 'Dewi Sartika', 'Surabaya', '1999-03-20', 'Jl. Anggrek 3', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-01 09:20:00', NULL),
('32000204', 'Larasati Putri', 'Medan', '1998-04-25', 'Jl. Kamboja 4', 'Bogor', NULL, NULL, NULL, NULL, NULL, '2025-08-02 10:00:00', NULL),
('32000205', 'Indah Permata', 'Semarang', '2002-05-30', 'Jl. Dahlia 5', 'Bekasi', NULL, NULL, NULL, NULL, NULL, '2025-08-02 10:15:00', NULL),
('32000206', 'Siska Amelia', 'Makassar', '2000-06-05', 'Jl. Tulip 6', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-03 11:00:00', NULL),
('32000207', 'Niken Wijaya', 'Yogyakarta', '2001-07-12', 'Jl. Teratai 7', 'Bogor', NULL, NULL, NULL, NULL, NULL, '2025-08-03 11:30:00', NULL),
('32000208', 'Anisa Bahar', 'Palembang', '1997-08-18', 'Jl. Sakura 8', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-04 09:00:00', NULL),
('32000209', 'Fitri Handayani', 'Denpasar', '1996-09-22', 'Jl. Lily 9', 'Bekasi', NULL, NULL, NULL, NULL, NULL, '2025-08-04 10:00:00', NULL),
('32000210', 'Cantika Kirana', 'Malang', '2003-10-28', 'Jl. Jasmine 10', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-05 08:45:00', NULL),
('32000211', 'Rina Nose', 'Solo', '1995-11-01', 'Jl. Orchid 11', 'Bogor', NULL, NULL, NULL, NULL, NULL, '2025-08-05 14:00:00', NULL),
('32000212', 'Bella Safira', 'Banjarmasin', '1994-12-05', 'Jl. Rose 12', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-06 09:20:00', NULL),
('32000213', 'Zaskia Gotik', 'Pontianak', '1993-01-09', 'Jl. Sunflower 13', 'Bekasi', NULL, NULL, NULL, NULL, NULL, '2025-08-06 10:30:00', NULL),
('32000214', 'Luna Maya', 'Manado', '1992-02-14', 'Jl. Daisy 14', 'Jakarta', NULL, NULL, NULL, NULL, NULL, '2025-08-07 09:00:00', NULL),
('32000215', 'Syahrini Putri', 'Ambon', '1991-03-20', 'Jl. Violet 15', 'Bogor', NULL, NULL, NULL, NULL, NULL, '2025-08-07 11:00:00', NULL),
('3211182739120490', 'Rifky Iqbal', 'Sumedang', '2001-08-16', 'Jl. Lingkar Baru Wado', 'Jl. Lingkar Baru Wado', NULL, NULL, NULL, NULL, NULL, '2025-12-18 21:07:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `penarikan_tabungan`
--

CREATE TABLE `penarikan_tabungan` (
  `id_penarikan` int NOT NULL,
  `id_karyawan` varchar(20) NOT NULL,
  `tanggal_penarikan` date NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` text,
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dibuat_oleh` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rekap_omset`
--

CREATE TABLE `rekap_omset` (
  `id_rekap` int NOT NULL,
  `id_outlet` varchar(10) NOT NULL,
  `periode_bulan` int DEFAULT NULL,
  `periode_tahun` int DEFAULT NULL,
  `total_omset` decimal(15,2) DEFAULT NULL,
  `json_detail_omset_harian` longtext,
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `slip_gaji`
--

CREATE TABLE `slip_gaji` (
  `id_slip` int NOT NULL,
  `id_karyawan` varchar(20) NOT NULL,
  `periode_bulan` int DEFAULT NULL,
  `periode_tahun` int DEFAULT NULL,
  `tgl_generate` date DEFAULT NULL,
  `total_kehadiran` int DEFAULT NULL,
  `total_voucher` int DEFAULT NULL,
  `total_pendapatan_kotor` decimal(15,2) DEFAULT NULL,
  `total_potongan` decimal(15,2) DEFAULT NULL,
  `gaji_bersih` decimal(15,2) DEFAULT NULL,
  `json_detail_harian` longtext,
  `json_detail_potongan` longtext,
  `dibuat_kapan` datetime DEFAULT CURRENT_TIMESTAMP,
  `dibuat_oleh` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `id_karyawan` varchar(20) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('Owner','Admin','Staff') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'Staff',
  `status_aktif` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `id_karyawan`, `username`, `password`, `level`, `status_aktif`, `created_at`) VALUES
(1, 'EMP-0001', 'EMP-0001', '751cb3f4aa17c36186f4856c8982bf27', 'Owner', 1, '2025-12-18 21:07:16'),
(2, 'EMP-0002', 'EMP-0002', '53d3eff6ee712ac8405101d1fca8acfb', 'Admin', 1, '2025-12-18 21:18:23'),
(3, 'EMP-0003', 'EMP-0003', '398b4c98ba802215267c2c50d9aafaed', 'Admin', 1, '2025-12-18 21:18:23'),
(4, 'EMP-0004', 'EMP-0004', '20a0627a11de42044fc71ab62005ed28', 'Staff', 1, '2025-12-18 21:18:23'),
(5, 'EMP-0005', 'EMP-0005', '047569ec22ae8166039800a39a34750e', 'Staff', 1, '2025-12-18 21:18:23'),
(6, 'EMP-0006', 'EMP-0006', 'f104b2a2de74bb6bd95c4bb04617ddd1', 'Staff', 1, '2025-12-18 21:18:23'),
(7, 'EMP-0007', 'EMP-0007', '6e3efa40eab3f2fa840b8c846b179d4b', 'Staff', 1, '2025-12-18 21:18:23'),
(8, 'EMP-0008', 'EMP-0008', 'e2055d798e2b887250568222b44ec772', 'Staff', 1, '2025-12-18 21:18:23'),
(9, 'EMP-0009', 'EMP-0009', 'fb2d988f6e06e721952ec294778d165f', 'Staff', 1, '2025-12-18 21:18:23'),
(10, 'EMP-0010', 'EMP-0010', '3be6031d1580b131216cb2a1f318f0d1', 'Staff', 1, '2025-12-18 21:18:23'),
(11, 'EMP-0011', 'EMP-0011', 'bf3f5f4179959d0cd2796b4b896e73bd', 'Staff', 1, '2025-12-18 21:18:23'),
(12, 'EMP-0012', 'EMP-0012', '39c6ec98f64ad82f72dc5581a285dd80', 'Staff', 1, '2025-12-18 21:18:23'),
(13, 'EMP-0013', 'EMP-0013', '39ad093f61d06ae7c9d79753a74f85ba', 'Staff', 1, '2025-12-18 21:18:23'),
(14, 'EMP-0014', 'EMP-0014', '9d8665f67bfa263194d7c6119f00401f', 'Staff', 1, '2025-12-18 21:18:23'),
(15, 'EMP-0015', 'EMP-0015', '5b59516c0a5ab65cb0e9efe2d5fd17a8', 'Staff', 1, '2025-12-18 21:18:23'),
(16, 'EMP-0016', 'EMP-0016', 'd9f3ee322572f15180b4a547a1eba8be', 'Staff', 0, '2025-12-18 21:18:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kasbon`
--
ALTER TABLE `kasbon`
  ADD PRIMARY KEY (`id_kasbon`);

--
-- Indexes for table `keuangan_management`
--
ALTER TABLE `keuangan_management`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `idx_tanggal` (`tanggal`),
  ADD KEY `idx_outlet` (`id_outlet`);

--
-- Indexes for table `laporan_harian`
--
ALTER TABLE `laporan_harian`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `master_karyawan`
--
ALTER TABLE `master_karyawan`
  ADD PRIMARY KEY (`id_karyawan`);

--
-- Indexes for table `master_outlet`
--
ALTER TABLE `master_outlet`
  ADD PRIMARY KEY (`id_outlet`);

--
-- Indexes for table `master_pribadi`
--
ALTER TABLE `master_pribadi`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `penarikan_tabungan`
--
ALTER TABLE `penarikan_tabungan`
  ADD PRIMARY KEY (`id_penarikan`),
  ADD KEY `idx_karyawan_tarik` (`id_karyawan`);

--
-- Indexes for table `rekap_omset`
--
ALTER TABLE `rekap_omset`
  ADD PRIMARY KEY (`id_rekap`);

--
-- Indexes for table `slip_gaji`
--
ALTER TABLE `slip_gaji`
  ADD PRIMARY KEY (`id_slip`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kasbon`
--
ALTER TABLE `kasbon`
  MODIFY `id_kasbon` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keuangan_management`
--
ALTER TABLE `keuangan_management`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `laporan_harian`
--
ALTER TABLE `laporan_harian`
  MODIFY `id_laporan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `penarikan_tabungan`
--
ALTER TABLE `penarikan_tabungan`
  MODIFY `id_penarikan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rekap_omset`
--
ALTER TABLE `rekap_omset`
  MODIFY `id_rekap` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `slip_gaji`
--
ALTER TABLE `slip_gaji`
  MODIFY `id_slip` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keuangan_management`
--
ALTER TABLE `keuangan_management`
  ADD CONSTRAINT `fk_km_outlet` FOREIGN KEY (`id_outlet`) REFERENCES `master_outlet` (`id_outlet`) ON DELETE SET NULL;

--
-- Constraints for table `penarikan_tabungan`
--
ALTER TABLE `penarikan_tabungan`
  ADD CONSTRAINT `fk_tarik_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `master_karyawan` (`id_karyawan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
