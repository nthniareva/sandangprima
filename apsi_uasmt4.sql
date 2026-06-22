-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 03:59 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `apsi_uasmt4`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `id_user`, `nama`, `no_hp`) VALUES
(1, 1, 'Administrator', '081234567890');

-- --------------------------------------------------------

--
-- Table structure for table `bagian_produksi`
--

CREATE TABLE `bagian_produksi` (
  `id_bagian` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `bagian_produksi`
--

INSERT INTO `bagian_produksi` (`id_bagian`, `id_user`, `nama`, `no_hp`) VALUES
(1, 2, 'Bagian Produksi', '081234567898');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_katalog` int(11) DEFAULT NULL,
  `nama_item` varchar(200) DEFAULT NULL,
  `ukuran` varchar(10) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_katalog`, `nama_item`, `ukuran`, `jumlah`, `harga_satuan`, `total_harga`, `keterangan`) VALUES
(1, 1, NULL, 'Kemeja Formal Pria', 'M', 1, '185000.00', '185000.00', NULL),
(2, 2, NULL, 'kemeja', NULL, 8, '98438.00', '787504.00', 'Pesanan Konveksi Massal'),
(3, 3, 3, 'Celana Chino Pria', 'M', 2, '220000.00', '440000.00', NULL),
(4, 4, 3, 'Celana Chino Pria', 'XXL', 3, '220000.00', '660000.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `diskon`
--

CREATE TABLE `diskon` (
  `id_diskon` int(11) NOT NULL,
  `nama_diskon` varchar(100) NOT NULL,
  `kode_diskon` varchar(50) NOT NULL,
  `persentase` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `min_belanja` decimal(12,2) DEFAULT 0.00,
  `maks_penggunaan` int(11) DEFAULT NULL,
  `sudah_dipakai` int(11) DEFAULT 0,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `diskon`
--

INSERT INTO `diskon` (`id_diskon`, `nama_diskon`, `kode_diskon`, `persentase`, `tanggal_mulai`, `tanggal_selesai`, `min_belanja`, `maks_penggunaan`, `sudah_dipakai`, `status`) VALUES
(1, 'Grand Opening', 'GRANDOPEN', '20.00', '2026-01-01', '2026-12-31', '100000.00', NULL, 0, 'aktif'),
(2, 'Lebaran Special', 'LEBARAN2026', '15.00', '2026-03-25', '2026-04-10', '200000.00', NULL, 0, 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `katalog`
--

CREATE TABLE `katalog` (
  `id_katalog` int(11) NOT NULL,
  `nama_produk` varchar(200) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `bahan` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `katalog`
--

INSERT INTO `katalog` (`id_katalog`, `nama_produk`, `kategori`, `harga`, `bahan`, `deskripsi`, `foto`, `status`, `created_at`) VALUES
(2, 'Gaun Pesta Wanita', 'Premium Material Collection', '350000.00', 'Linen', 'Gaun pesta elegan berbahan linen. Tersedia dalam berbagai ukuran.', 'katalog_1779089976_7875.png', 'aktif', '2026-05-16 21:17:02'),
(3, 'Celana Chino Pria', 'Premium Material Collection', '220000.00', 'Drill', 'Celana chino modern bahan drill premium. Cocok untuk casual dan semi-formal.', 'katalog_1779090876_7566.webp', 'aktif', '2026-05-16 21:17:02'),
(4, 'Seragam Kantor', 'Seragam Institusi', '275000.00', 'Polyester', 'Seragam kantor profesional bahan polyester anti-kusut.', 'katalog_1779091008_3804.webp', 'aktif', '2026-05-16 21:17:02'),
(5, 'Batik Tulis Custom', 'Jahit Custom by Need', '420000.00', 'Batik', 'Kemeja batik tulis premium dengan motif pilihan.', 'katalog_1779091215_3961.webp', 'aktif', '2026-05-16 21:17:02'),
(6, 'Kemeja Kantor Oxford', 'Seragam Institusi', '185000.00', 'Polyester', 'Kemeja formal kantor dengan potongan rapi, nyaman dipakai harian, cocok untuk seragam perusahaan.', 'katalog_1779091354_2708.webp', 'aktif', '2026-05-18 07:14:38'),
(7, 'Celana Formal Kantor', 'Premium Material Collection', '195000.00', 'Polyester', 'Celana formal seragam dengan jahitan kuat dan material adem untuk aktivitas kerja.', 'katalog_1779091539_3151.webp', 'aktif', '2026-05-18 07:14:38'),
(8, 'Rok Formal Kantor', 'Premium Material Collection', '175000.00', 'Linen', 'Rok formal dengan desain profesional, nyaman untuk mobilitas kerja.', 'katalog_1779091694_7414.webp', 'aktif', '2026-05-18 07:14:38'),
(9, 'Blazer Kerja Wanita', 'Premium Material Collection', '320000.00', 'Polyester', 'Blazer wanita untuk tampilan profesional dengan finishing premium.', 'katalog_1779091828_7800.webp', 'aktif', '2026-05-18 07:14:38'),
(10, 'Vest Seragam ', 'Ready Stock Fast Order', '165000.00', 'Drill', 'Vest seragam formal pelengkap identitas instansi dan tim kerja.', 'katalog_1779091978_9378.webp', 'aktif', '2026-05-18 07:14:38'),
(11, 'Kaos Polos Ready', 'Ready Stock Fast Order', '79000.00', 'Katun', 'Kaos siap kirim dengan bahan lembut dan nyaman untuk penggunaan sehari-hari.', 'katalog_1779092129_9550.webp', 'aktif', '2026-05-18 07:14:38'),
(12, 'Polo Shirt Ready', 'Ready Stock Fast Order', '129000.00', 'Katun', 'Polo siap stok dengan tampilan semi-formal untuk kerja maupun event.', 'katalog_1779092270_5112.webp', 'aktif', '2026-05-18 07:14:38'),
(13, 'Celana Chino Ready', 'Ready Stock Fast Order', '189000.00', 'Polyester', 'Celana chino siap kirim dengan cutting modern dan fleksibel dipadukan.', 'katalog_1779094209_5861.webp', 'aktif', '2026-05-18 07:14:38'),
(14, 'Jaket Casual Ready', 'Ready Stock Fast Order', '235000.00', 'Katun', 'Jaket casual stok cepat dengan desain simpel dan nyaman dipakai outdoor.', 'katalog_1779094345_3770.webp', 'aktif', '2026-05-18 07:14:38'),
(15, 'Hoodie Basic Ready', 'Ready Stock Fast Order', '219000.00', 'Drill', 'Hoodie basic siap kirim dengan bahan hangat dan model unisex.', 'katalog_1779094445_4718.webp', 'aktif', '2026-05-18 07:14:38'),
(16, 'Kemeja Linen Premium', 'Premium Material Collection', '269000.00', 'Linen', 'Kemeja linen premium bertekstur elegan, breathable, dan cocok untuk tampilan eksklusif.', 'katalog_1779094539_1678.webp', 'aktif', '2026-05-18 07:14:38'),
(17, 'Celana Linen Premium', 'Premium Material Collection', '249000.00', 'Linen', 'Celana linen dengan kenyamanan tinggi dan tampilan clean premium.', 'katalog_1779094637_5242.webp', 'aktif', '2026-05-18 07:14:38'),
(18, 'Tunik Premium', 'Premium Material Collection', '289000.00', 'Drill', 'Tunik premium dengan bahan halus, adem, dan jatuh rapi.', 'katalog_1779094752_6991.webp', 'aktif', '2026-05-18 07:14:38'),
(19, 'Blazer Premium', 'Premium Material Collection', '389000.00', 'Polyester', 'Blazer premium untuk kebutuhan formal dengan detail jahitan presisi.', 'katalog_1779094854_7807.webp', 'aktif', '2026-05-18 07:14:38'),
(20, 'Hoodie Fleece Premium', 'Premium Material Collection', '259000.00', 'Polyester', 'Hoodie premium dengan ketebalan ideal dan finishing berkualitas tinggi.', 'katalog_1779094945_4831.webp', 'aktif', '2026-05-18 07:14:38'),
(21, 'Paket Kaos + Celana Olahraga', 'Paket Bundling Event', '175000.00', 'Polyester', 'Paket seragam olahraga event dengan bahan ringan dan cepat kering.', 'katalog_1779098141_3879.webp', 'aktif', '2026-05-18 07:14:38'),
(22, 'Paket Kaos + Jaket ', 'Paket Bundling Event', '289000.00', 'Katun', 'Paket panitia event untuk identitas tim yang rapi dan seragam.', 'katalog_1779098368_6068.webp', 'aktif', '2026-05-18 07:14:38'),
(23, 'Paket Polo + Celana', 'Paket Bundling Event', '299000.00', 'Cotton Pique + Chino', 'Bundle semi-formal untuk gathering, outing, dan event komunitas.', NULL, 'aktif', '2026-05-18 07:14:38'),
(24, 'Paket Family Set (Atasan + Bawahan)', 'Paket Bundling Event', '349000.00', 'Katun Combed Family Pack', 'Paket keluarga untuk acara internal dengan desain serasi.', NULL, 'aktif', '2026-05-18 07:14:38'),
(25, 'Paket Komunitas (Kaos + Hoodie)', 'Paket Bundling Event', '329000.00', 'Combed 24s + Fleece', 'Paket komunitas untuk kegiatan outdoor maupun branding kelompok.', NULL, 'aktif', '2026-05-18 07:14:38'),
(26, 'Custom Kemeja + Celana Seragam', 'Jahit Custom by Need', '275000.00', 'Sesuai pilihan pelanggan', 'Layanan jahit custom set seragam sesuai ukuran, model, dan kebutuhan instansi.', NULL, 'aktif', '2026-05-18 07:14:38'),
(27, 'Custom Tunik + Celana', 'Jahit Custom by Need', '315000.00', 'Katun Jepang / Linen / Twill', 'Paket custom tunik set dengan opsi desain dan ukuran personal.', NULL, 'aktif', '2026-05-18 07:14:38'),
(28, 'Custom Jaket Komunitas', 'Jahit Custom by Need', '260000.00', 'Taslan / Canvas / Fleece', 'Jaket custom komunitas dengan opsi bordir atau sablon identitas.', NULL, 'aktif', '2026-05-18 07:14:38'),
(29, 'Custom Jersey Tim', 'Jahit Custom by Need', '145000.00', 'Dryfit Printing', 'Jersey custom tim dengan desain full-print sesuai karakter tim.', NULL, 'aktif', '2026-05-18 07:14:38'),
(30, 'Custom Overall Lapangan', 'Jahit Custom by Need', '335000.00', 'Drill Tebal', 'Overall lapangan custom dengan fokus ketahanan dan kenyamanan kerja.', NULL, 'aktif', '2026-05-18 07:14:38');

-- --------------------------------------------------------

--
-- Table structure for table `master_data`
--

CREATE TABLE `master_data` (
  `id_data` int(11) NOT NULL,
  `jenis` enum('bahan','warna','kategori','kerumitan') NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nilai` decimal(10,2) DEFAULT NULL COMMENT 'Untuk bahan: harga/m2. Untuk kerumitan: faktor pengali.',
  `keterangan` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `master_data`
--

INSERT INTO `master_data` (`id_data`, `jenis`, `nama`, `nilai`, `keterangan`, `status`) VALUES
(1, 'bahan', 'Katun', '35000.00', 'Bahan katun premium', 'aktif'),
(2, 'bahan', 'Polyester', '25000.00', 'Bahan polyester anti-kusut', 'aktif'),
(3, 'bahan', 'Linen', '55000.00', 'Bahan linen natural', 'aktif'),
(4, 'bahan', 'Drill', '40000.00', 'Bahan drill seragam', 'aktif'),
(5, 'bahan', 'Batik', '75000.00', 'Kain batik tulis', 'aktif'),
(6, 'warna', 'Putih', NULL, NULL, 'aktif'),
(7, 'warna', 'Hitam', NULL, NULL, 'aktif'),
(8, 'warna', 'Navy', NULL, NULL, 'aktif'),
(9, 'warna', 'Abu-abu', NULL, NULL, 'aktif'),
(10, 'warna', 'Merah', NULL, NULL, 'aktif'),
(16, 'kerumitan', 'Sederhana', '1.00', 'Potongan lurus, sedikit detail', 'aktif'),
(17, 'kerumitan', 'Menengah', '1.50', 'Potongan sedang, beberapa detail', 'aktif'),
(18, 'kerumitan', 'Kompleks', '2.00', 'Banyak detail, bordir, ornamen', 'aktif'),
(19, 'kerumitan', 'Sangat Kompleks', '2.50', 'Haute couture, custom detail ekstra', 'aktif'),
(29, 'kategori', 'Seragam', NULL, 'Seragam sekolah, kantor, dan organisasi', 'aktif'),
(30, 'kategori', 'Kemeja', NULL, 'Kemeja formal dan casual', 'aktif'),
(31, 'kategori', 'Celana', NULL, 'Celana panjang, pendek, dan chino', 'aktif'),
(32, 'kategori', 'Jaket', NULL, 'Jaket, hoodie, dan windbreaker', 'aktif'),
(33, 'kategori', 'Topi', NULL, 'Topi, cap, dan headwear', 'aktif'),
(34, 'kategori', 'Emblem', NULL, 'Emblem, patch, dan bordir', 'aktif'),
(35, 'kategori', 'Kaos', NULL, 'Kaos polos dan berdesain', 'aktif'),
(36, 'kategori', 'Custom Jahit', NULL, 'Jahit custom sesuai desain pelanggan', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `nota`
--

CREATE TABLE `nota` (
  `id_nota` int(11) NOT NULL,
  `kode_nota` varchar(20) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `total_harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sisa_bayar` decimal(12,2) DEFAULT 0.00,
  `status_bayar` enum('lunas','dp','belum_bayar') DEFAULT 'belum_bayar'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `nota`
--

INSERT INTO `nota` (`id_nota`, `kode_nota`, `id_pesanan`, `id_pelanggan`, `tanggal`, `total_harga`, `total_bayar`, `sisa_bayar`, `status_bayar`) VALUES
(1, 'NTA2026052758F86', 1, 1, '2026-05-27', '185000.00', '0.00', '185000.00', 'belum_bayar'),
(2, 'NTA20260527B0C42', 4, 1, '2026-05-27', '594000.00', '594000.00', '0.00', 'lunas');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id_pelanggan`, `id_user`, `nama`, `no_hp`, `email`, `alamat`, `foto`, `created_at`) VALUES
(1, 3, 'Budi Santoso', '081234567892', 'budi@example.com', 'Jl. Merdeka No.1, Jakarta', NULL, '2026-05-16 21:17:02'),
(2, 4, 'anjayy', '', 'ggj@gmail.com', '', NULL, '2026-05-27 07:09:27');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `tipe_bayar` enum('dp','pelunasan','lunas') NOT NULL DEFAULT 'lunas',
  `total_bayar` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode` enum('transfer','tunai','cod') NOT NULL DEFAULT 'transfer',
  `bank_tujuan` varchar(100) DEFAULT NULL,
  `no_rekening` varchar(50) DEFAULT NULL,
  `nama_pengirim` varchar(100) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `status_verifikasi` enum('menunggu','diverifikasi','ditolak') NOT NULL DEFAULT 'menunggu',
  `catatan_verifikasi` text DEFAULT NULL,
  `diverifikasi_oleh` int(11) DEFAULT NULL,
  `tanggal_verifikasi` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `tipe_bayar`, `total_bayar`, `metode`, `bank_tujuan`, `no_rekening`, `nama_pengirim`, `bukti_bayar`, `tanggal_bayar`, `status_verifikasi`, `catatan_verifikasi`, `diverifikasi_oleh`, `tanggal_verifikasi`, `created_at`) VALUES
(1, 2, 'lunas', '787504.00', 'transfer', 'BCA', '11223345', 'nathania', 'bukti_2_1779862609.png', '2026-05-27 08:16:49', 'diverifikasi', '', 1, '2026-05-27 08:29:52', '2026-05-27 06:16:49'),
(2, 2, 'lunas', '787504.00', 'transfer', 'BCA', '11223345', 'nathania', 'bukti_2_1779862676.png', '2026-05-27 08:17:56', 'diverifikasi', '', 1, '2026-05-27 08:18:32', '2026-05-27 06:17:56'),
(3, 3, 'lunas', '396000.00', 'transfer', 'BCA', '3322', 'firdha', 'bukti_3_1779863251.png', '2026-05-27 08:27:31', 'diverifikasi', '', 1, '2026-05-27 08:29:19', '2026-05-27 06:27:31'),
(4, 4, 'lunas', '594000.00', 'transfer', 'BCA', '444444444', 'jakjak', 'bukti_4_1779864448.jpg', '2026-05-27 08:47:28', 'diverifikasi', '', 1, '2026-05-27 08:49:24', '2026-05-27 06:47:28');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `kode_pesanan` varchar(20) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `tanggal_pesan` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_selesai_est` date DEFAULT NULL,
  `jenis_pesanan` enum('siap_pakai','custom') NOT NULL DEFAULT 'siap_pakai',
  `total_harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diskon_nominal` decimal(12,2) DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','diproses','produksi','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `jenis_pengiriman` enum('ambil_sendiri','diantar') DEFAULT 'ambil_sendiri',
  `status_pengiriman` enum('belum_dikirim','diproses_kurir','dikirim','diterima') DEFAULT 'belum_dikirim',
  `no_resi` varchar(100) DEFAULT NULL,
  `alamat_pengiriman` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `id_diskon` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_pesanan`, `id_pelanggan`, `tanggal_pesan`, `tanggal_selesai_est`, `jenis_pesanan`, `total_harga`, `diskon_nominal`, `grand_total`, `status`, `jenis_pengiriman`, `status_pengiriman`, `no_resi`, `alamat_pengiriman`, `catatan`, `id_diskon`, `created_at`) VALUES
(1, 'ORD20260517716EB', 1, '2026-05-17 05:02:31', '2026-05-24', 'siap_pakai', '185000.00', '0.00', '185000.00', 'selesai', 'diantar', 'belum_dikirim', NULL, 'Jl. Merdeka No.1, Jakarta', '', NULL, '2026-05-17 03:02:31'),
(2, 'ORD2026052714C55', 1, '2026-05-27 08:15:22', '2026-06-10', 'custom', '787504.00', '0.00', '787504.00', 'selesai', 'ambil_sendiri', 'belum_dikirim', NULL, 'Jl. Merdeka No.1, Jakarta', '[KONVEKSI_MASSAL qty=8]', NULL, '2026-05-27 06:15:22'),
(3, 'ORD20260527C983E', 1, '2026-05-27 08:26:49', '2026-06-03', 'siap_pakai', '440000.00', '44000.00', '396000.00', 'selesai', 'ambil_sendiri', 'belum_dikirim', NULL, 'Jl. Merdeka No.1, Jakarta', '', NULL, '2026-05-27 06:26:49'),
(4, 'ORD202605273994F', 1, '2026-05-27 08:47:09', '2026-06-03', 'siap_pakai', '660000.00', '66000.00', '594000.00', 'selesai', 'diantar', 'belum_dikirim', NULL, 'Jl. Merdeka No.1, Jakarta', '', NULL, '2026-05-27 06:47:09');

-- --------------------------------------------------------

--
-- Table structure for table `produksi`
--

CREATE TABLE `produksi` (
  `id_produksi` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_bagian` int(11) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai_est` date DEFAULT NULL,
  `tanggal_selesai_aktual` date DEFAULT NULL,
  `status` enum('antrian','dikerjakan','selesai','revisi') NOT NULL DEFAULT 'antrian',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `produksi`
--

INSERT INTO `produksi` (`id_produksi`, `id_pesanan`, `id_bagian`, `tanggal_mulai`, `tanggal_selesai_est`, `tanggal_selesai_aktual`, `status`, `catatan`, `created_at`) VALUES
(1, 1, 1, '2026-05-27', '2026-05-24', '2026-05-27', 'selesai', NULL, '2026-05-26 13:13:09'),
(2, 3, 1, '2026-05-27', '2026-06-03', '2026-05-27', 'selesai', NULL, '2026-05-27 06:31:04'),
(3, 2, 1, '2026-05-27', '2026-06-10', '2026-05-27', 'selesai', NULL, '2026-05-27 06:31:19'),
(4, 4, 1, '2026-05-27', '2026-06-03', '2026-05-27', 'selesai', NULL, '2026-05-27 06:48:02');

-- --------------------------------------------------------

--
-- Table structure for table `stok`
--

CREATE TABLE `stok` (
  `id_stok` int(11) NOT NULL,
  `id_katalog` int(11) NOT NULL,
  `ukuran` varchar(10) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `kondisi` varchar(50) DEFAULT 'baik',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `stok`
--

INSERT INTO `stok` (`id_stok`, `id_katalog`, `ukuran`, `jumlah`, `kondisi`, `updated_at`) VALUES
(6, 2, 'S', 5, 'baik', '2026-05-16 21:17:02'),
(7, 2, 'M', 8, 'baik', '2026-05-16 21:17:02'),
(8, 2, 'L', 6, 'baik', '2026-05-16 21:17:02'),
(9, 2, 'XL', 4, 'baik', '2026-05-16 21:17:02'),
(10, 3, 'S', 10, 'baik', '2026-05-16 21:17:02'),
(11, 3, 'M', 10, 'baik', '2026-05-27 06:26:49'),
(12, 3, 'L', 10, 'baik', '2026-05-16 21:17:02'),
(13, 3, 'XL', 7, 'baik', '2026-05-16 21:17:02'),
(14, 3, 'XXL', 0, 'baik', '2026-05-27 06:47:09'),
(15, 4, 'S', 20, 'baik', '2026-05-16 21:17:02'),
(16, 4, 'M', 25, 'baik', '2026-05-16 21:17:02'),
(17, 4, 'L', 20, 'baik', '2026-05-16 21:17:02'),
(18, 4, 'XL', 15, 'baik', '2026-05-16 21:17:02'),
(19, 4, 'XXL', 10, 'baik', '2026-05-16 21:17:02'),
(20, 5, 'M', 5, 'baik', '2026-05-16 21:17:02'),
(21, 5, 'L', 5, 'baik', '2026-05-16 21:17:02'),
(22, 5, 'XL', 5, 'baik', '2026-05-16 21:17:02'),
(23, 6, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(24, 6, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(25, 6, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(26, 6, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(27, 7, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(28, 7, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(29, 7, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(30, 7, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(31, 8, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(32, 8, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(33, 8, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(34, 8, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(35, 9, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(36, 9, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(37, 9, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(38, 9, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(39, 10, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(40, 10, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(41, 10, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(42, 10, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(43, 11, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(44, 11, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(45, 11, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(46, 11, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(47, 12, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(48, 12, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(49, 12, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(50, 12, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(51, 13, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(52, 13, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(53, 13, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(54, 13, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(55, 14, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(56, 14, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(57, 14, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(58, 14, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(59, 15, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(60, 15, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(61, 15, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(62, 15, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(63, 16, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(64, 16, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(65, 16, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(66, 16, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(67, 17, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(68, 17, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(69, 17, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(70, 17, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(71, 18, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(72, 18, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(73, 18, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(74, 18, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(75, 19, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(76, 19, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(77, 19, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(78, 19, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(79, 20, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(80, 20, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(81, 20, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(82, 20, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(83, 21, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(84, 21, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(85, 21, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(86, 21, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(87, 22, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(88, 22, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(89, 22, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(90, 22, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(91, 23, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(92, 23, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(93, 23, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(94, 23, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(95, 24, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(96, 24, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(97, 24, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(98, 24, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(99, 25, 'S', 12, 'baik', '2026-05-18 07:17:46'),
(100, 25, 'M', 20, 'baik', '2026-05-18 07:17:46'),
(101, 25, 'L', 18, 'baik', '2026-05-18 07:17:46'),
(102, 25, 'XL', 10, 'baik', '2026-05-18 07:17:46'),
(150, 26, 'CUSTOM', 25, 'baik', '2026-05-18 07:17:46'),
(151, 27, 'CUSTOM', 25, 'baik', '2026-05-18 07:17:46'),
(152, 28, 'CUSTOM', 25, 'baik', '2026-05-18 07:17:46'),
(153, 29, 'CUSTOM', 25, 'baik', '2026-05-18 07:17:46'),
(154, 30, 'CUSTOM', 25, 'baik', '2026-05-18 07:17:46');

-- --------------------------------------------------------

--
-- Table structure for table `ukuran_custom`
--

CREATE TABLE `ukuran_custom` (
  `id_ukuran` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL COMMENT 'FK ke master_data (bahan)',
  `id_kerumitan` int(11) DEFAULT NULL COMMENT 'FK ke master_data (kerumitan)',
  `jenis_pakaian` varchar(100) DEFAULT NULL,
  `lingkar_dada` decimal(5,2) DEFAULT NULL,
  `lingkar_pinggang` decimal(5,2) DEFAULT NULL,
  `lingkar_pinggul` decimal(5,2) DEFAULT NULL,
  `panjang_baju` decimal(5,2) DEFAULT NULL,
  `panjang_lengan` decimal(5,2) DEFAULT NULL,
  `lebar_bahu` decimal(5,2) DEFAULT NULL,
  `estimasi_harga` decimal(12,2) DEFAULT NULL,
  `catatan_ukuran` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ukuran_custom`
--

INSERT INTO `ukuran_custom` (`id_ukuran`, `id_pesanan`, `id_bahan`, `id_kerumitan`, `jenis_pakaian`, `lingkar_dada`, `lingkar_pinggang`, `lingkar_pinggul`, `panjang_baju`, `panjang_lengan`, `lebar_bahu`, `estimasi_harga`, `catatan_ukuran`) VALUES
(1, 2, 2, 19, 'kemeja', '105.00', '92.00', '110.00', '75.00', '25.00', '25.00', '787504.00', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `role` enum('admin','pelanggan','produksi') NOT NULL DEFAULT 'pelanggan',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `no_hp`, `role`, `last_login`, `created_at`) VALUES
(1, 'Administrator', 'admin@vaelnath.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'admin', '2026-06-01 10:33:46', '2026-05-16 21:17:02'),
(2, 'Bagian Produksi', 'produksi@vaelnath.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567898', 'produksi', '2026-05-27 08:20:33', '2026-05-16 21:17:02'),
(3, 'Budi Santoso', 'budi@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567892', 'pelanggan', '2026-06-01 13:41:05', '2026-05-16 21:17:02'),
(4, 'anjayy', 'ggj@gmail.com', '$2y$10$oRFxd0o/d1pDx1HR1NFNv.wvyh9SH0C5PcbgoiOkeHS5RoVTGUz4O', '', 'pelanggan', NULL, '2026-05-27 02:09:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD KEY `fk_admin_user` (`id_user`);

--
-- Indexes for table `bagian_produksi`
--
ALTER TABLE `bagian_produksi`
  ADD PRIMARY KEY (`id_bagian`),
  ADD KEY `fk_produksi_user` (`id_user`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_pesanan` (`id_pesanan`),
  ADD KEY `fk_detail_katalog` (`id_katalog`);

--
-- Indexes for table `diskon`
--
ALTER TABLE `diskon`
  ADD PRIMARY KEY (`id_diskon`),
  ADD UNIQUE KEY `kode_diskon` (`kode_diskon`);

--
-- Indexes for table `katalog`
--
ALTER TABLE `katalog`
  ADD PRIMARY KEY (`id_katalog`);

--
-- Indexes for table `master_data`
--
ALTER TABLE `master_data`
  ADD PRIMARY KEY (`id_data`);

--
-- Indexes for table `nota`
--
ALTER TABLE `nota`
  ADD PRIMARY KEY (`id_nota`),
  ADD UNIQUE KEY `kode_nota` (`kode_nota`),
  ADD KEY `fk_nota_pesanan` (`id_pesanan`),
  ADD KEY `fk_nota_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD KEY `fk_pelanggan_user` (`id_user`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_pesanan` (`id_pesanan`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD UNIQUE KEY `kode_pesanan` (`kode_pesanan`),
  ADD KEY `fk_pesanan_pelanggan` (`id_pelanggan`),
  ADD KEY `fk_pesanan_diskon` (`id_diskon`);

--
-- Indexes for table `produksi`
--
ALTER TABLE `produksi`
  ADD PRIMARY KEY (`id_produksi`),
  ADD KEY `fk_produksi_pesanan` (`id_pesanan`),
  ADD KEY `fk_produksi_bagian` (`id_bagian`);

--
-- Indexes for table `stok`
--
ALTER TABLE `stok`
  ADD PRIMARY KEY (`id_stok`),
  ADD KEY `fk_stok_katalog` (`id_katalog`);

--
-- Indexes for table `ukuran_custom`
--
ALTER TABLE `ukuran_custom`
  ADD PRIMARY KEY (`id_ukuran`),
  ADD KEY `fk_ukuran_pesanan` (`id_pesanan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bagian_produksi`
--
ALTER TABLE `bagian_produksi`
  MODIFY `id_bagian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `diskon`
--
ALTER TABLE `diskon`
  MODIFY `id_diskon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `katalog`
--
ALTER TABLE `katalog`
  MODIFY `id_katalog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `master_data`
--
ALTER TABLE `master_data`
  MODIFY `id_data` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `nota`
--
ALTER TABLE `nota`
  MODIFY `id_nota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `produksi`
--
ALTER TABLE `produksi`
  MODIFY `id_produksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stok`
--
ALTER TABLE `stok`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `ukuran_custom`
--
ALTER TABLE `ukuran_custom`
  MODIFY `id_ukuran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `bagian_produksi`
--
ALTER TABLE `bagian_produksi`
  ADD CONSTRAINT `fk_produksi_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_katalog` FOREIGN KEY (`id_katalog`) REFERENCES `katalog` (`id_katalog`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;

--
-- Constraints for table `nota`
--
ALTER TABLE `nota`
  ADD CONSTRAINT `fk_nota_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`),
  ADD CONSTRAINT `fk_nota_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`);

--
-- Constraints for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD CONSTRAINT `fk_pelanggan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`);

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_diskon` FOREIGN KEY (`id_diskon`) REFERENCES `diskon` (`id_diskon`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pesanan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`);

--
-- Constraints for table `produksi`
--
ALTER TABLE `produksi`
  ADD CONSTRAINT `fk_produksi_bagian` FOREIGN KEY (`id_bagian`) REFERENCES `bagian_produksi` (`id_bagian`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_produksi_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`);

--
-- Constraints for table `stok`
--
ALTER TABLE `stok`
  ADD CONSTRAINT `fk_stok_katalog` FOREIGN KEY (`id_katalog`) REFERENCES `katalog` (`id_katalog`) ON DELETE CASCADE;

--
-- Constraints for table `ukuran_custom`
--
ALTER TABLE `ukuran_custom`
  ADD CONSTRAINT `fk_ukuran_pesanan` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
