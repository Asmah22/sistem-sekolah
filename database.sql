-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 17, 2026 at 02:22 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `sistem_sekolah`
--
CREATE DATABASE IF NOT EXISTS `sistem_sekolah` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sistem_sekolah`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT 'L',
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','guru','siswa') COLLATE utf8mb4_unicode_ci DEFAULT 'guru',
  `jabatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang_studi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif','pensiun','pindah') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `nip` (`nip`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_username` (`username`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `jenis_kelamin`, `nip`, `tempat_lahir`, `tanggal_lahir`, `email`, `role`, `status`) VALUES
(1, 'admin', '$2y$10$b2udit75Dytf58CY20mwUu.SvYzp.EMxhdHJzrW4VBsA8IiDiyjMO', 'Administrator Sekolah', 'L', '198001012005011001', 'Jakarta', '1980-01-01', 'admin@sekolah.sch.id', 'admin', 'aktif'),
(2, 'guru1', '$2y$10$enY2RfmUGLGnFmFMLZpITu7Jtty.z0yblFFXv19qPXiPcYYNmqcpm', 'Budi Santoso', 'L', '198502022010011002', 'Bandung', '1985-02-02', 'budi@sekolah.sch.id', 'guru', 'aktif'),
(3, 'guru2', '$2y$10$enY2RfmUGLGnFmFMLZpITu7Jtty.z0yblFFXv19qPXiPcYYNmqcpm', 'Siti Aminah', 'P', '198603032011012003', 'Surabaya', '1986-03-03', 'siti@sekolah.sch.id', 'guru', 'aktif'),
(4, 'guru3', '$2y$10$enY2RfmUGLGnFmFMLZpITu7Jtty.z0yblFFXv19qPXiPcYYNmqcpm', 'Ahmad Dahlan', 'L', '198704042012011004', 'Yogyakarta', '1987-04-04', 'ahmad@sekolah.sch.id', 'guru', 'aktif'),
(5, 'guru4', '$2y$10$enY2RfmUGLGnFmFMLZpITu7Jtty.z0yblFFXv19qPXiPcYYNmqcpm', 'Ratna Sari', 'P', '198805052013012005', 'Semarang', '1988-05-05', 'ratna@sekolah.sch.id', 'guru', 'aktif'),
(6, 'guru5', '$2y$10$enY2RfmUGLGnFmFMLZpITu7Jtty.z0yblFFXv19qPXiPcYYNmqcpm', 'Joko Widodo', 'L', '198906062014011006', 'Solo', '1989-06-06', 'joko@sekolah.sch.id', 'guru', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_kelas` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kelas` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('X','XI','XII') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wali_kelas_id` int DEFAULT NULL,
  `kapasitas` int DEFAULT '30',
  `ruangan` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_ajaran` varchar(9) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` enum('ganjil','genap') COLLATE utf8mb4_unicode_ci DEFAULT 'ganjil',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_kelas` (`kode_kelas`),
  KEY `wali_kelas_id` (`wali_kelas_id`),
  CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`wali_kelas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `kode_kelas`, `nama_kelas`, `tingkat`, `jurusan`, `wali_kelas_id`, `tahun_ajaran`, `semester`) VALUES
(1, 'X-IPA-1', 'X IPA 1', 'X', 'IPA', 2, '2025/2026', 'ganjil'),
(2, 'XI-IPS-1', 'XI IPS 1', 'XI', 'IPS', 3, '2025/2026', 'ganjil'),
(3, 'XII-BHS-1', 'XII Bahasa 1', 'XII', 'Bahasa', 4, '2025/2026', 'ganjil');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nisn` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `agama` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `rt_rw` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelurahan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_pos` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ayah` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ibu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon_ortu` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelas_id` int DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','alumni','pindah','keluar','dropout') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `tahun_masuk` year DEFAULT NULL,
  `tahun_keluar` year DEFAULT NULL,
  `total_poin_prestasi` int DEFAULT '0',
  `total_poin_pelanggaran` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  UNIQUE KEY `nisn` (`nisn`),
  KEY `kelas_id` (`kelas_id`),
  KEY `idx_siswa_nis` (`nis`),
  KEY `idx_siswa_nisn` (`nisn`),
  KEY `idx_siswa_kelas` (`kelas_id`),
  KEY `idx_siswa_status` (`status`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nisn`, `nama_lengkap`, `jenis_kelamin`, `kelas_id`, `tahun_masuk`) VALUES
(1, '2025001', '0012345678', 'Andi Pratama', 'L', 1, 2025),
(2, '2025002', '0012345679', 'Bunga Citra', 'P', 1, 2025),
(3, '2025003', '0012345680', 'Candra Wijaya', 'L', 1, 2025),
(4, '2025004', '0012345681', 'Dinda Kirana', 'P', 2, 2024),
(5, '2025005', '0012345682', 'Eko Prasetyo', 'L', 2, 2024),
(6, '2025006', '0012345683', 'Fanny Andriani', 'P', 2, 2024),
(7, '2025007', '0012345684', 'Gilang Ramadhan', 'L', 3, 2023),
(8, '2025008', '0012345685', 'Hani Puspita', 'P', 3, 2023),
(9, '2025009', '0012345686', 'Indra Lesmana', 'L', 3, 2023),
(10, '2025010', '0012345687', 'Jessi Amalia', 'P', 3, 2023);

-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mapel` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('umum','jurusan','peminatan','ekstrakurikuler') COLLATE utf8mb4_unicode_ci DEFAULT 'umum',
  `tingkat` enum('X','XI','XII','semua') COLLATE utf8mb4_unicode_ci DEFAULT 'semua',
  `jurusan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guru_id` int DEFAULT NULL,
  `kelas_id` int DEFAULT NULL,
  `semester` enum('ganjil','genap','tahunan') COLLATE utf8mb4_unicode_ci DEFAULT 'tahunan',
  `tahun_ajaran` varchar(9) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_per_minggu` int DEFAULT '2',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_mapel` (`kode_mapel`),
  KEY `guru_id` (`guru_id`),
  KEY `kelas_id` (`kelas_id`),
  CONSTRAINT `mata_pelajaran_ibfk_1` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `mata_pelajaran_ibfk_2` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id`, `kode_mapel`, `nama_mapel`, `guru_id`, `kategori`, `tingkat`) VALUES
(1, 'MAT-X', 'Matematika X', 2, 'umum', 'X'),
(2, 'IND-X', 'Bahasa Indonesia X', 3, 'umum', 'X'),
(3, 'ING-XI', 'Bahasa Inggris XI', 4, 'umum', 'XI'),
(4, 'FIS-XI', 'Fisika XI', 5, 'jurusan', 'XI'),
(5, 'BIO-XII', 'Biologi XII', 6, 'jurusan', 'XII');

-- --------------------------------------------------------

--
-- Table structure for table `jam_pelajaran`
--

CREATE TABLE `jam_pelajaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sesi` int NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `keterangan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis` enum('normal','istirahat','upacara','khusus') COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu','semua') COLLATE utf8mb4_unicode_ci DEFAULT 'semua',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jam_pelajaran`
--

INSERT INTO `jam_pelajaran` (`sesi`, `jam_mulai`, `jam_selesai`, `keterangan`, `jenis`) VALUES
(1, '07:00:00', '07:45:00', 'Jam Ke-1', 'normal'),
(2, '07:45:00', '08:30:00', 'Jam Ke-2', 'normal'),
(3, '08:30:00', '09:15:00', 'Jam Ke-3', 'normal'),
(4, '09:15:00', '09:45:00', 'Istirahat 1', 'istirahat'),
(5, '09:45:00', '10:30:00', 'Jam Ke-4', 'normal');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kelas`
--

CREATE TABLE `jadwal_kelas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `sesi` int NOT NULL,
  `mapel_id` int DEFAULT NULL,
  `kelas_id` int DEFAULT NULL,
  `guru_id` int DEFAULT NULL,
  `ruangan` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_ajaran` varchar(9) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` enum('ganjil','genap') COLLATE utf8mb4_unicode_ci DEFAULT 'ganjil',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_jadwal` (`hari`,`sesi`,`kelas_id`,`tahun_ajaran`,`semester`),
  KEY `mapel_id` (`mapel_id`),
  KEY `kelas_id` (`kelas_id`),
  KEY `guru_id` (`guru_id`),
  KEY `idx_jadwal_kelas_hari` (`hari`),
  KEY `idx_jadwal_kelas_kelas` (`kelas_id`),
  KEY `idx_jadwal_kelas_guru` (`guru_id`),
  CONSTRAINT `jadwal_kelas_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_kelas_ibfk_2` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_kelas_ibfk_3` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal_kelas`
--

INSERT INTO `jadwal_kelas` (`hari`, `sesi`, `mapel_id`, `kelas_id`, `guru_id`, `tahun_ajaran`, `semester`) VALUES
('Senin', 1, 1, 1, 2, '2025/2026', 'ganjil'),
('Senin', 2, 1, 1, 2, '2025/2026', 'ganjil'),
('Senin', 3, 2, 1, 3, '2025/2026', 'ganjil');

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `siswa_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `sesi` int NOT NULL,
  `status` enum('hadir','sakit','izin','alfa','terlambat','dinas','cuti') COLLATE utf8mb4_unicode_ci DEFAULT 'alfa',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `waktu_absen` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `guru_id` int DEFAULT NULL,
  `metode_absen` enum('manual','qr_code','fingerprint','face_recognition') COLLATE utf8mb4_unicode_ci DEFAULT 'manual',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `bukti_izin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verified_by` int DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_absensi` (`siswa_id`,`mapel_id`,`tanggal`,`sesi`),
  KEY `idx_absensi_tanggal` (`tanggal`),
  KEY `idx_absensi_siswa` (`siswa_id`),
  KEY `idx_absensi_mapel` (`mapel_id`),
  KEY `idx_absensi_status` (`status`),
  KEY `idx_absensi_guru` (`guru_id`),
  KEY `idx_absensi_siswa_tanggal` (`siswa_id`,`tanggal`),
  CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `absensi_ibfk_2` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  CONSTRAINT `absensi_ibfk_3` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `absensi_ibfk_4` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`siswa_id`, `mapel_id`, `tanggal`, `sesi`, `status`, `guru_id`) VALUES
(1, 1, CURDATE(), 1, 'hadir', 2),
(2, 1, CURDATE(), 1, 'hadir', 2),
(3, 1, CURDATE(), 1, 'sakit', 2);

-- --------------------------------------------------------

--
-- Table structure for table `poin_prestasi`
--

CREATE TABLE `poin_prestasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `siswa_id` int NOT NULL,
  `jenis_prestasi` enum('akademik','non-akademik','sosial','olahraga','seni','lainnya') COLLATE utf8mb4_unicode_ci DEFAULT 'akademik',
  `kategori` enum('prestasi','penghargaan','lomba','kejuaraan') COLLATE utf8mb4_unicode_ci DEFAULT 'prestasi',
  `nama_prestasi` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `tingkat` enum('sekolah','kecamatan','kabupaten','provinsi','nasional','internasional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `peringkat` enum('juara_1','juara_2','juara_3','harapan','partisipasi') COLLATE utf8mb4_unicode_ci DEFAULT 'partisipasi',
  `poin` int NOT NULL,
  `tanggal` date NOT NULL,
  `penyelenggara` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `approved_by` int DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  KEY `created_by` (`created_by`),
  KEY `approved_by` (`approved_by`),
  KEY `idx_poin_prestasi_siswa` (`siswa_id`),
  KEY `idx_poin_prestasi_tanggal` (`tanggal`),
  KEY `idx_poin_prestasi_status` (`status`),
  CONSTRAINT `poin_prestasi_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `poin_prestasi_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `poin_prestasi_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poin_pelanggaran`
--

CREATE TABLE `poin_pelanggaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `siswa_id` int NOT NULL,
  `jenis_pelanggaran` enum('ringan','sedang','berat') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_pelanggaran` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `poin` int NOT NULL,
  `tanggal` date NOT NULL,
  `sanksi` text COLLATE utf8mb4_unicode_ci,
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saksi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ditindak_oleh` int DEFAULT NULL,
  `status` enum('pending','ditindak','selesai') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `tindak_lanjut` text COLLATE utf8mb4_unicode_ci,
  `follow_up_by` int DEFAULT NULL,
  `follow_up_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  KEY `ditindak_oleh` (`ditindak_oleh`),
  KEY `follow_up_by` (`follow_up_by`),
  KEY `idx_poin_pelanggaran_siswa` (`siswa_id`),
  KEY `idx_poin_pelanggaran_tanggal` (`tanggal`),
  KEY `idx_poin_pelanggaran_status` (`status`),
  CONSTRAINT `poin_pelanggaran_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `poin_pelanggaran_ibfk_2` FOREIGN KEY (`ditindak_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `poin_pelanggaran_ibfk_3` FOREIGN KEY (`follow_up_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poin_kategori`
--

CREATE TABLE `poin_kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenis` enum('prestasi','pelanggaran') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `poin_min` int DEFAULT '0',
  `poin_max` int DEFAULT '0',
  `sanksi` text COLLATE utf8mb4_unicode_ci,
  `penghargaan` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `semester`
--

CREATE TABLE `semester` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` varchar(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` enum('ganjil','genap') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','selesai','akan_datang') COLLATE utf8mb4_unicode_ci DEFAULT 'akan_datang',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_semester` (`tahun_ajaran`,`semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `semester`
--

INSERT INTO `semester` (`tahun_ajaran`, `semester`, `tanggal_mulai`, `tanggal_selesai`, `status`) VALUES
('2025/2026', 'ganjil', '2025-07-15', '2025-12-20', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` varchar(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','selesai','akan_datang') COLLATE utf8mb4_unicode_ci DEFAULT 'akan_datang',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_ajaran` (`tahun_ajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tahun_ajaran`
--

INSERT INTO `tahun_ajaran` (`tahun_ajaran`, `tanggal_mulai`, `tanggal_selesai`, `status`) VALUES
('2025/2026', '2025-07-15', '2026-06-20', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas_siswa`
--

CREATE TABLE `aktivitas_siswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `siswa_id` int NOT NULL,
  `jenis_aktivitas` enum('absensi','prestasi','pelanggaran','perubahan_data','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `created_by` int DEFAULT NULL,
  `referensi_id` int DEFAULT NULL,
  `referensi_tabel` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `aktivitas_siswa_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  CONSTRAINT `aktivitas_siswa_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `setting_group` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'general',
  `setting_type` enum('text','number','boolean','json','date','time') COLLATE utf8mb4_unicode_ci DEFAULT 'text',
  `label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `options` text COLLATE utf8mb4_unicode_ci,
  `is_public` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `label`, `is_public`) VALUES
('nama_sekolah', 'SMA Negeri 1 Contoh', 'Nama Sekolah', 1),
('alamat_sekolah', 'Jl. Merdeka No. 123', 'Alamat Sekolah', 1);

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `activity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `referrer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('info','warning','success','danger') COLLATE utf8mb4_unicode_ci DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

--
-- Dumping data for table 'poin_prestasi'
--

INSERT INTO \poin_prestasi\ (\siswa_id\, \jenis_prestasi\, \
ama_prestasi\, \	ingkat\, \poin\, \	anggal\) VALUES
(1, 'akademik', 'Juara 1 Olimpiade Matematika', 'kabupaten', 50, CURDATE());

--
-- Dumping data for table 'poin_pelanggaran'
--

INSERT INTO \poin_pelanggaran\ (\siswa_id\, \jenis_pelanggaran\, \deskripsi\, \poin\, \	anggal\) VALUES
(5, 'ringan', 'Terlambat masuk sekolah', 5, CURDATE());


--
-- Dumping data for table 'users' (Students)
--

INSERT INTO \users\ (\id, \username\, \password\, \
ama_lengkap\, \jenis_kelamin\, \ole\, \status\) VALUES
(7, 'siswa1', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Andi Pratama', 'L', 'siswa', 'aktif'),
(8, 'siswa2', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Bunga Citra', 'P', 'siswa', 'aktif'),
(9, 'siswa3', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Candra Wijaya', 'L', 'siswa', 'aktif'),
(10, 'siswa4', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Dinda Kirana', 'P', 'siswa', 'aktif'),
(11, 'siswa5', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Eko Prasetyo', 'L', 'siswa', 'aktif'),
(12, 'siswa6', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Fanny Andriani', 'P', 'siswa', 'aktif'),
(13, 'siswa7', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Gilang Ramadhan', 'L', 'siswa', 'aktif'),
(14, 'siswa8', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Hani Puspita', 'P', 'siswa', 'aktif'),
(15, 'siswa9', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Indra Lesmana', 'L', 'siswa', 'aktif'),
(16, 'siswa10', '/gKi.o5uuImmUY5tNbTb07FAECsdxNJRIsLm', 'Jessi Amalia', 'P', 'siswa', 'aktif');

