-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Jun 2026 pada 14.25
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ismuba`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berkas`
--

CREATE TABLE `berkas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `tipe_berkas` varchar(50) DEFAULT NULL,
  `path_url` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('Proses','Terverifikasi','Tidak Valid') DEFAULT 'Proses',
  `catatan_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berkas`
--

INSERT INTO `berkas` (`id`, `user_id`, `nama_file`, `tipe_berkas`, `path_url`, `status_verifikasi`, `catatan_admin`) VALUES
(2, 100, 'BRK_100_1780162842.jpg', 'Ijazah', NULL, 'Terverifikasi', ''),
(3, 100, 'BRK_100_1780162851.jpg', 'KK', NULL, 'Terverifikasi', ''),
(4, 100, 'BRK_100_1780162861.jpg', 'Akte', NULL, 'Terverifikasi', ''),
(5, 100, 'BRK_100_1780187066.jpg', 'Pas Foto 3x4', NULL, 'Terverifikasi', NULL),
(6, 104, 'BRK_104_1780209605.jpg', 'Pas Foto 3x4', NULL, 'Terverifikasi', NULL),
(7, 104, 'BRK_104_1780209619.jpg', 'Ijazah', NULL, 'Terverifikasi', NULL),
(8, 104, 'BRK_104_1780209627.jpg', 'KK', NULL, 'Terverifikasi', NULL),
(9, 104, 'BRK_104_1780209639.jpg', 'Akte', NULL, 'Terverifikasi', NULL),
(10, 101, 'BRK_101_1780476857.jpg', 'Pas Foto 3x4', NULL, 'Terverifikasi', ''),
(11, 101, 'BRK_101_1780476887.jpg', 'Ijazah', NULL, 'Terverifikasi', NULL),
(13, 101, 'BRK_101_1780476915.jpg', 'Akte', NULL, 'Terverifikasi', NULL),
(14, 101, 'BRK_101_1780476982.jpg', 'KK', NULL, 'Terverifikasi', NULL),
(15, 8, 'BRK_8_1780479735.jpg', 'Pas Foto 3x4', NULL, 'Proses', NULL),
(16, 8, 'BRK_8_1780479747.jpg', 'Ijazah', NULL, 'Proses', NULL),
(17, 8, 'BRK_8_1780479759.jpg', 'KK', NULL, 'Proses', NULL),
(18, 8, 'BRK_8_1780479770.jpg', 'Akte', NULL, 'Proses', NULL),
(19, 105, 'BRK_105_1780479974.jpg', 'Pas Foto 3x4', NULL, 'Terverifikasi', NULL),
(20, 105, 'BRK_105_1780479985.jpg', 'Ijazah', NULL, 'Terverifikasi', NULL),
(21, 105, 'BRK_105_1780480000.jpg', 'KK', NULL, 'Terverifikasi', NULL),
(22, 105, 'BRK_105_1780480016.jpg', 'Akte', NULL, 'Terverifikasi', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kelas`
--

CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(50) DEFAULT NULL,
  `kuota` int(3) DEFAULT 32
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `kuota`) VALUES
(1, '7.1', 32),
(2, '7.2', 32),
(3, '7.3', 32),
(4, '7.4', 32);

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten`
--

CREATE TABLE `konten` (
  `id` int(11) NOT NULL,
  `key_name` varchar(50) DEFAULT NULL,
  `key_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `admin_name` varchar(100) DEFAULT NULL,
  `aktivitas` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `nominal` int(11) DEFAULT NULL,
  `status_bayar` enum('Tolak','Proses','Lunas') DEFAULT NULL,
  `tgl_bayar` datetime DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `user_id`, `bukti_transfer`, `nominal`, `status_bayar`, `tgl_bayar`, `catatan_admin`) VALUES
(3, 100, 'BYR_100_1780192469.jpeg', 350000, 'Lunas', '2026-05-31 08:54:29', 'Gambar tidak jelas'),
(4, 104, 'BYR_104_1780209694.jpeg', 350000, 'Lunas', '2026-05-31 13:41:34', ''),
(6, 101, 'BYR_101_1780477687.jpeg', 350000, 'Tolak', '2026-06-03 16:08:07', ''),
(7, 8, 'BYR_8_1780479784.jpg', 350000, 'Proses', '2026-06-03 16:43:04', NULL),
(8, 105, 'BYR_105_1780480028.jpeg', 350000, 'Lunas', '2026-06-03 16:47:08', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `no_pendaftaran` varchar(20) DEFAULT NULL,
  `nama_lengkap` varchar(255) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `id_kelas` int(11) DEFAULT NULL,
  `status_seleksi` enum('Proses','Lulus','Tidak Lulus') DEFAULT 'Proses',
  `nilai_ujian` decimal(5,2) DEFAULT 0.00,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `asal_sekolah` varchar(150) DEFAULT NULL,
  `npsn_sekolah` varchar(10) DEFAULT NULL,
  `alamat_sekolah` text DEFAULT NULL,
  `status_verifikasi` varchar(30) DEFAULT 'Proses',
  `nama_ayah` varchar(255) DEFAULT NULL,
  `nama_ibu` varchar(255) DEFAULT NULL,
  `no_hp_ortu` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `jadwal_ujian` datetime DEFAULT NULL,
  `lokasi_ujian` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `user_id`, `no_pendaftaran`, `nama_lengkap`, `nisn`, `id_kelas`, `status_seleksi`, `nilai_ujian`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `asal_sekolah`, `npsn_sekolah`, `alamat_sekolah`, `status_verifikasi`, `nama_ayah`, `nama_ibu`, `no_hp_ortu`, `created_at`, `jadwal_ujian`, `lokasi_ujian`) VALUES
(1, 100, 'REG-2026-1536', 'byan', '101099878293', NULL, 'Proses', 0.00, 'JOGJA', '2026-04-30', 'Laki-laki', 'JL. DANAU BATUR ', 'SDN MUHAMMADIYAH JOGJA', '82930481', 'jl. sawo', 'Terverifikasi', 'ABAS', 'NONI', '085175070570', '2026-05-30 17:12:18', NULL, NULL),
(2, 101, 'REG-2026-3323', 'azqi', '191919191919', NULL, 'Proses', 0.00, 'Canada', '2010-12-31', 'Perempuan', 'jl merdeka 5', 'SDN jakarta 5', '0303030303', 'jl jalan ke kampung inggris', 'Terverifikasi', 'daddy', 'mommy', '08718283782389', '2026-05-30 17:13:20', NULL, NULL),
(3, 102, 'REG-2026-4032', 'AMIRANTI', NULL, NULL, 'Proses', 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Proses', NULL, NULL, NULL, '2026-05-30 17:13:51', NULL, NULL),
(4, 103, 'REG-2026-4488', 'vina', NULL, NULL, 'Proses', 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Proses', NULL, NULL, NULL, '2026-05-30 17:14:17', NULL, NULL),
(5, 104, 'REG-2026-2898', 'deby', '101099878293', NULL, 'Proses', 0.00, 'CENGKARENG', '2026-01-30', 'Perempuan', 'JL. MERDEKA RAYA NO,4 ', 'SDN CIBODAS', '', 'JL. AHMAD DAHLAN ', 'Terverifikasi', 'DIDI', 'NINI', '098765444567', '2026-05-30 17:14:36', NULL, NULL),
(6, 105, 'REG-2026-5534', 'peri', '08008080080808', NULL, 'Proses', 0.00, 'bogor', '2026-06-03', 'Laki-laki', 'bogor jawa baorot', 'sdn bogor 5', '0384092', 'jl bogor', 'Terverifikasi', 'abi', 'umi', '0128340987', '2026-05-30 17:15:01', NULL, NULL),
(7, 106, 'REG-2026-7190', 'best', NULL, NULL, 'Proses', 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Proses', NULL, NULL, NULL, '2026-05-30 17:15:18', NULL, NULL),
(8, 107, 'REG-2026-6587', 'luqman', NULL, NULL, 'Proses', 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Proses', NULL, NULL, NULL, '2026-05-30 17:23:18', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penempatan_kelas`
--

CREATE TABLE `penempatan_kelas` (
  `id_penempatan` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_lengkap` varchar(255) DEFAULT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penempatan_kelas`
--

INSERT INTO `penempatan_kelas` (`id_penempatan`, `user_id`, `nama_lengkap`, `nama_kelas`, `tanggal_update`) VALUES
(1, 100, 'byan', '7.4', '2026-05-31 04:45:43'),
(3, 104, 'deby', '7.1', '2026-05-31 07:01:56'),
(4, 101, 'azqi', '7.1', '2026-06-03 09:55:15'),
(6, 105, 'peri', '7.1', '2026-06-18 12:15:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(1) NOT NULL,
  `nama_sekolah` varchar(100) DEFAULT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `alamat_sekolah` text DEFAULT NULL,
  `email_sekolah` varchar(100) DEFAULT NULL,
  `telp_sekolah` varchar(20) DEFAULT NULL,
  `kepala_sekolah` varchar(100) DEFAULT NULL,
  `no_rekening` varchar(50) DEFAULT NULL,
  `nama_bank` varchar(50) DEFAULT NULL,
  `atas_nama_rekening` varchar(100) DEFAULT NULL,
  `tahun_ajaran` varchar(10) DEFAULT NULL,
  `status_pendaftaran` enum('Buka','Tutup') DEFAULT 'Tutup',
  `kuota_siswa` int(5) DEFAULT 0,
  `tgl_buka` date DEFAULT NULL,
  `tgl_tutup` date DEFAULT NULL,
  `tgl_pengumuman` date DEFAULT NULL,
  `tgl_daftar_ulang_mulai` date DEFAULT NULL,
  `tgl_daftar_ulang_selesai` date DEFAULT NULL,
  `biaya_pendaftaran` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_sekolah`, `npsn`, `alamat_sekolah`, `email_sekolah`, `telp_sekolah`, `kepala_sekolah`, `no_rekening`, `nama_bank`, `atas_nama_rekening`, `tahun_ajaran`, `status_pendaftaran`, `kuota_siswa`, `tgl_buka`, `tgl_tutup`, `tgl_pengumuman`, `tgl_daftar_ulang_mulai`, `tgl_daftar_ulang_selesai`, `biaya_pendaftaran`) VALUES
(1, NULL, NULL, NULL, NULL, NULL, NULL, '9090909009', 'BANK BSI', 'SMP Muhammadiyah 1 Cisauk', '2026/2027', 'Buka', 300, '2026-05-27', '2027-03-31', NULL, NULL, NULL, 350000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `kategori` enum('Jadwal','Penting','Umum') DEFAULT 'Umum',
  `tanggal_publish` date DEFAULT NULL,
  `tanggal_expired` date DEFAULT NULL,
  `isi_pengumuman` text DEFAULT NULL,
  `tgl_posting` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Draft','Aktif') DEFAULT 'Draft',
  `dilihat` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `kategori`, `tanggal_publish`, `tanggal_expired`, `isi_pengumuman`, `tgl_posting`, `status`, `dilihat`) VALUES
(1, 'SPMB GELOMBANG 2 SMP MUHAMMADIYAH 2026/2027 TELAH DI BUKAN', 'Penting', '2026-05-31', '2026-05-31', 'Assalamu\'alaikum', '2026-05-31 03:18:29', 'Aktif', 0),
(2, 'LIBUR CUTI BERSAMAA IDUL ADHA', 'Penting', '2026-06-03', '2026-06-04', 'Assalamualaikum', '2026-06-03 10:03:00', 'Aktif', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `profiles`
--

CREATE TABLE `profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_sekolah`
--

CREATE TABLE `profil_sekolah` (
  `id` int(11) NOT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `npsn` varchar(50) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kepala_sekolah` varchar(100) DEFAULT NULL,
  `rekening_pembayaran` varchar(100) DEFAULT NULL,
  `atas_nama_rekening` varchar(100) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil_sekolah`
--

INSERT INTO `profil_sekolah` (`id`, `nama_sekolah`, `npsn`, `alamat`, `telepon`, `email`, `kepala_sekolah`, `rekening_pembayaran`, `atas_nama_rekening`, `logo`) VALUES
(1, 'SMP MUHAMMADIYAH CISAUK TANGERANG SELATAN', '20607923', 'JL. PAMULANG RAYA, KAB. TANGERANG SELATAN', '08765425563', 'muhammad.brilyan115@admin.sma.belajar.id', NULL, '77654331212', 'SMP MUHAMMADIYAH 5 CISAUK', '1779612462_LOGO SMP.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ujian`
--

CREATE TABLE `ujian` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `no_peserta` varchar(20) DEFAULT NULL,
  `jadwal_ujian` datetime DEFAULT NULL,
  `jam_ujian` time DEFAULT NULL,
  `lokasi_ujian` varchar(100) DEFAULT NULL,
  `status_kehadiran` enum('Menunggu','Hadir','Tidak Hadir') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ujian`
--

INSERT INTO `ujian` (`id`, `user_id`, `no_peserta`, `jadwal_ujian`, `jam_ujian`, `lokasi_ujian`, `status_kehadiran`) VALUES
(1, 100, 'ISMB-2026-100', '2026-06-30 13:30:00', NULL, 'RUANG 506 LANTAI 5', 'Hadir'),
(2, 104, 'ISMB-2026-104', '2026-06-30 13:30:00', NULL, 'RUANG 506 LANTAI 5', 'Hadir'),
(3, 101, 'ISMB-2026-101', NULL, NULL, NULL, 'Hadir'),
(4, 105, 'ISMB-2026-105', NULL, NULL, NULL, 'Hadir');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ujian_seleksi`
--

CREATE TABLE `ujian_seleksi` (
  `id_ujian` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nilai_btq` float DEFAULT NULL,
  `nilai_literasi` float DEFAULT NULL,
  `nilai_wawancara_murid` float DEFAULT 0,
  `nilai_wawancara_wali` float DEFAULT 0,
  `catatan_seleksi` text DEFAULT NULL,
  `status_lulus` enum('Proses','Lulus','Tidak Lulus','Cadangan') DEFAULT 'Proses'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ujian_seleksi`
--

INSERT INTO `ujian_seleksi` (`id_ujian`, `user_id`, `nilai_btq`, `nilai_literasi`, `nilai_wawancara_murid`, `nilai_wawancara_wali`, `catatan_seleksi`, `status_lulus`) VALUES
(1, 100, 99, 99, 99, 99, '', 'Lulus'),
(2, 104, 80, 90, 99, 100, 'REKOMENDASI KELAS 7.1', 'Lulus'),
(3, 101, 20, 20, 20, 30, '', 'Tidak Lulus'),
(4, 105, 100, 100, 100, 100, 'calon dokter', 'Lulus');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `nama_lengkap`, `password`, `role`, `email`, `created_at`) VALUES
(1, 'admin', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@gmail.com', '2026-05-19 05:01:01'),
(5, 'admin111', NULL, 'bbad8d72c1fac1d081727158807a8798', 'admin', 'admin@ismuba.sch.id', '2026-05-19 07:21:18'),
(7, 'adm', NULL, '03a6e1a9e64b660053d1c8fce953e261', 'admin', 'adm@gmail.com', '2026-05-21 12:39:42'),
(8, 'lukman', NULL, '$2y$10$Ob.BKP2KHlivH1ZVbqc17u8zrpntYyBA1hAwqhIoBHiV7HCnGnNNa', 'user', 'lukman@gmail.com', '2026-05-24 09:03:09'),
(9, 'subarkah', 'subarkah', '$2y$10$OswA1O7atebe9EXJRdVuK.L.3XgxOu3H6wGRrL0.Sm2QNG1qZzGsy', 'admin', NULL, '2026-05-24 10:44:35'),
(10, 'aditya', NULL, '$2y$10$M9H4E7PshR0Xv1vVfWv3UeL9DWhOQxY6iX2N99C9r2U9gY4S7oW2q', '', NULL, '2026-05-25 00:44:24'),
(11, 'anisa', NULL, '$2y$10$K9Wn7X8Z7M6V5C4B3N2M1Ou7Y6T5R4E3W2Q1A0S9D8F7G6H5J4K3L', '', NULL, '2026-05-25 00:44:24'),
(12, 'bintang', NULL, '$2y$10$P2W7vB8X9Y0Z1A2B3C4D5O6T7R8E9W0Q1A2S3D4F5G6H7J8K9L0M1', '', NULL, '2026-05-25 00:44:24'),
(13, 'citra', NULL, '$2y$10$O3N4M5B6V7C8X9Z0L1K2Ju3Y4T5R6E7W8Q9A0S1D2F3G4H5J6K7L8', '', NULL, '2026-05-25 00:44:24'),
(14, 'daffa', NULL, '$2y$10$U7Y6T5R4E3W2Q1A0S9D8FO7G6H5J4K3L2M1N0B9V8C7X6Z5L4K3J2', '', NULL, '2026-05-25 00:44:24'),
(15, 'eka', NULL, '$2y$10$A1S2D3F4G5H6J7K8L9Z0XO1C2V3B4N5M6Q7W8E9R0T1Y2U3I4O5P6', '', NULL, '2026-05-25 00:44:24'),
(16, 'fajar', NULL, '$2y$10$Z9X8C7V6B5N4M3Q2W1E0RO9T8Y7U6I5O4P3A2S1D0F9G8H7J6K5L4', '', NULL, '2026-05-25 00:44:24'),
(17, 'gita', NULL, '$2y$10$L5K4J3H2G1F0D9S8A7M6Nu5B4V3C2X1Z0P9O8I7U6Y5T4R3E2W1Q0', '', NULL, '2026-05-25 00:44:24'),
(18, 'hendra', NULL, '$2y$10$Q1W2E3R4T5Y6U7I8O9P0AO1S2D3F4G5H6J7K8L9Z0X1C2V3B4N5M6', '', NULL, '2026-05-25 00:44:24'),
(19, 'indah', NULL, '$2y$10$M6N5B4V3C2X1Z0L9K8J7Hu6G5F4D3S2A1Q0W9E8R7T6Y5U4I3O2P1', '', NULL, '2026-05-25 00:44:25'),
(20, 'kevin', NULL, '$2y$10$P1O2I3U4Y5T6R7E8W9Q0AO1S2D3F4G5H6J7K8L9Z0X1C2V3B4N5M6', '', NULL, '2026-05-25 00:44:25'),
(21, 'lesti', NULL, '$2y$10$M5N4B3V2C1X0Z9L8K7J6Hu5G4F3D2S1A0Q9W8E7R6T5Y4U3I2O1P0', '', NULL, '2026-05-25 00:44:25'),
(22, 'muhammad', NULL, '$2y$10$Z1X2C3V4B5N6M7Q8W9E0RO1T2Y3U4I5O6P7A8S9D0F1G2H3J4K5L6', '', NULL, '2026-05-25 00:44:25'),
(23, 'nabila', NULL, '$2y$10$L9K8J7H6G5F4D3S2A1M0Nu9B8V7C6X5Z4P3O2I1U0Y9T8R7E6W5Q4', '', NULL, '2026-05-25 00:44:25'),
(24, 'oki', NULL, '$2y$10$Q0W9E8R7T6Y5U4I3O2P1AO0S9D8F7G6H5J4K3L2Z1X0C9V8B7N6M5', '', NULL, '2026-05-25 00:44:25'),
(25, 'panji', NULL, '$2y$10$P6O5I4U3Y2T1R0E9W8Q7AO6S5D4F3G2H1J0K9L8Z7X6C5V4B3N2M1', '', NULL, '2026-05-25 00:44:25'),
(26, 'qori', NULL, '$2y$10$M1N2B3V4C5X6Z7L8K9J0Hu1G2F3D4S5A6Q7W8E9R0T1Y2U3I4O5P6', '', NULL, '2026-05-25 00:44:25'),
(27, 'rangga', NULL, '$2y$10$L0K9J8H7G6F5D4S3A2M1Nu0B9V8C7X6Z5P4O3I2U1Y0T9R8E7W6Q5', '', NULL, '2026-05-25 00:44:25'),
(28, 'salsabila', NULL, '$2y$10$Q5W4E3R2T1Y0U9I8O7P6AO5S4D3F2G1H0J9K8L7Z6X5C4V3B2N1M0', '', NULL, '2026-05-25 00:44:25'),
(29, 'taufik', NULL, '$2y$10$P1O0I9U8Y7T6R5E4W3Q2AO1S0D9F8G7H6J5K4L3Z2X1C0V9B8N7M6', '', NULL, '2026-05-25 00:44:25'),
(30, 'umar', NULL, '$2y$10$M6N5B4V3C2X1Z0L9K8J7Hu6G5F4D3S2A1Q0W9E8R7T6Y5U4I3O2P1', '', NULL, '2026-05-25 00:44:25'),
(31, 'vanesha', NULL, '$2y$10$Z1X2C3V4B5N6M7Q8W9E0RO1T2Y3U4I5O6P7A8S9D0F1G2H3J4K5L6', '', NULL, '2026-05-25 00:44:25'),
(32, 'wahyu', NULL, '$2y$10$L9K8J7H6G5F4D3S2A1M0Nu9B8V7C6X5Z4P3O2I1U0Y9T8R7E6W5Q4', '', NULL, '2026-05-25 00:44:25'),
(33, 'xenia', NULL, '$2y$10$Q0W9E8R7T6Y5U4I3O2P1AO0S9D8F7G6H5J4K3L2Z1X0C9V8B7N6M5', '', NULL, '2026-05-25 00:44:25'),
(34, 'yayan', NULL, '$2y$10$P6O5I4U3Y2T1R0E9W8Q7AO6S5D4F3G2H1J0K9L8Z7X6C5V4B3N2M1', '', NULL, '2026-05-25 00:44:25'),
(35, 'zaskia', NULL, '$2y$10$M1N2B3V4C5X6Z7L8K9J0Hu1G2F3D4S5A6Q7W8E9R0T1Y2U3I4O5P6', '', NULL, '2026-05-25 00:44:25'),
(36, 'arya', NULL, '$2y$10$L0K9J8H7G6F5D4S3A2M1Nu0B9V8C7X6Z5P4O3I2U1Y0T9R8E7W6Q5', '', NULL, '2026-05-25 00:44:25'),
(37, 'bella', NULL, '$2y$10$Q5W4E3R2T1Y0U9I8O7P6AO5S4D3F2G1H0J9K8L7Z6X5C4V3B2N1M0', '', NULL, '2026-05-25 00:44:25'),
(38, 'chicco', NULL, '$2y$10$P1O0I9U8Y7T6R5E4W3Q2AO1S0D9F8G7H6J5K4L3Z2X1C0V9B8N7M6', '', NULL, '2026-05-25 00:44:25'),
(39, 'dian', NULL, '$2y$10$M6N5B4V3C2X1Z0L9K8J7Hu6G5F4D3S2A1Q0W9E8R7T6Y5U4I3O2P1', '', NULL, '2026-05-25 00:44:25'),
(40, 'evan', NULL, '$2y$10$Z1X2C3V4B5N6M7Q8W9E0RO1T2Y3U4I5O6P7A8S9D0F1G2H3J4K5L6', '', NULL, '2026-05-25 00:44:25'),
(41, 'febby', NULL, '$2y$10$L9K8J7H6G5F4D3S2A1M0Nu9B8V7C6X5Z4P3O2I1U0Y9T8R7E6W5Q4', '', NULL, '2026-05-25 00:44:25'),
(42, 'gading', NULL, '$2y$10$Q0W9E8R7T6Y5U4I3O2P1AO0S9D8F7G6H5J4K3L2Z1X0C9V8B7N6M5', '', NULL, '2026-05-25 00:44:25'),
(43, 'hesti', NULL, '$2y$10$P6O5I4U3Y2T1R0E9W8Q7AO6S5D4F3G2H1J0K9L8Z7X6C5V4B3N2M1', '', NULL, '2026-05-25 00:44:25'),
(44, 'iqbaal', NULL, '$2y$10$M1N2B3V4C5X6Z7L8K9J0Hu1G2F3D4S5A6Q7W8E9R0T1Y2U3I4O5P6', '', NULL, '2026-05-25 00:44:25'),
(45, 'jefri', NULL, '$2y$10$L0K9J8H7G6F5D4S3A2M1Nu0B9V8C7X6Z5P4O3I2U1Y0T9R8E7W6Q5', '', NULL, '2026-05-25 00:44:25'),
(46, 'kadek', NULL, '$2y$10$Q5W4E3R2T1Y0U9I8O7P6AO5S4D3F2G1H0J9K8L7Z6X5C4V3B2N1M0', '', NULL, '2026-05-25 00:44:25'),
(100, 'byan', NULL, '$2y$10$Z97d9nZUWPItsBzrf6Krqe4e6MIx83XGjeLENPSlDWBwHF1kL59Wi', 'user', 'byan@gmail.com', '2026-05-30 17:12:18'),
(101, 'azqi', NULL, '$2y$10$Y..PaZCwlSuRe.b9zuiHyOo4HQfp7aWvdI.fCQQOGklzwRHMA6gxS', 'user', 'azqi@gmail.com', '2026-05-30 17:13:20'),
(102, 'amiranti', NULL, '$2y$10$SE.SBey.nvND5hagOIUTkOfpNS23mEIrW5O7/OEMOTK8zQ2TJqdS.', 'user', 'amiranti@gmail.com', '2026-05-30 17:13:51'),
(103, 'vina', NULL, '$2y$10$5cAvG4drS7JzXqc17WNkCuhf73tm9VI30QT0z6kMWhzFWdz6p/1AC', 'user', 'vina@gmail.com', '2026-05-30 17:14:17'),
(104, 'deby', NULL, '$2y$10$m/gp4OVnN2nKywnQX5BNG.8fAefzO5CQYydq7iTIH/uq46/Gh2WMC', 'user', 'deby@gmail.com', '2026-05-30 17:14:36'),
(105, 'peri', NULL, '$2y$10$8ah5INE.Mp.cyUOVH2GH3eo98xsyQihoLNgPec0/G/FlaKZMXVFGW', 'user', 'peri@gmail.com', '2026-05-30 17:15:01'),
(106, 'best', NULL, '$2y$10$oRursE0g8qibyWYpYJsOz.VoUX3NXxheMQCgwy9mVlh15nLhZdT4O', 'user', 'best@gmail.com', '2026-05-30 17:15:18'),
(107, 'luqman', NULL, '$2y$10$4UomCpY9ByJ4BugLOqfhQuHrEaUhfGz7gTrd2IsAkHR4U4o7jBaY6', 'user', 'luqman@gmail.com', '2026-05-30 17:23:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id_kelas`);

--
-- Indeks untuk tabel `konten`
--
ALTER TABLE `konten`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `penempatan_kelas`
--
ALTER TABLE `penempatan_kelas`
  ADD PRIMARY KEY (`id_penempatan`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

--
-- Indeks untuk tabel `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ujian`
--
ALTER TABLE `ujian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `ujian_seleksi`
--
ALTER TABLE `ujian_seleksi`
  ADD PRIMARY KEY (`id_ujian`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `berkas`
--
ALTER TABLE `berkas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id_kelas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `konten`
--
ALTER TABLE `konten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pendaftar`
--
ALTER TABLE `pendaftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `penempatan_kelas`
--
ALTER TABLE `penempatan_kelas`
  MODIFY `id_penempatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `ujian`
--
ALTER TABLE `ujian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `ujian_seleksi`
--
ALTER TABLE `ujian_seleksi`
  MODIFY `id_ujian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `berkas`
--
ALTER TABLE `berkas`
  ADD CONSTRAINT `berkas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ujian`
--
ALTER TABLE `ujian`
  ADD CONSTRAINT `ujian_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
