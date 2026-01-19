-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Jan 19, 2026 at 07:32 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama`, `email`, `password`, `alamat`, `no_hp`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, 'Revika Indrasari', 'revikaindra32@gmail.com', '$2y$12$NToEVyFIYtWjkemxOYrioeX7s2j5OoHHoJ3He3oUGFzWb9pgJPQkq', 'Jalan Kawi Rayaa', '08574444123', 'aktif', '2025-12-13 23:24:13', '2026-01-18 23:49:50'),
(8, 'Aulia Rakmawati', 'aulia@gmail.com', '$2y$12$peFcaMKugeZvVTBABulhyusYXysx4q8ovwkjbE4MsXfE/J8OGJduW', 'Kesamben , Jombang', '081122337886', 'aktif', '2026-01-13 02:52:16', '2026-01-13 02:52:16'),
(10, 'Adelia Helmi', 'adelia@gmail.com', '$2y$12$zki1BjjFFw2cc6O2sn20quUTnDNZwP/rs4GTe.L3IHo9aq6v8P5JW', 'Karangkedawang', '085606789334', 'aktif', '2026-01-13 18:58:46', '2026-01-13 19:06:31'),
(11, 'Indah Tri', 'indah@gmail.com', '$2y$12$nP1nSv2n/or6QKhRc/krZO8uKBYTATC7HxrS/wXetnbOxxp3dOhP6', 'Pulorejo', '081113334425', 'aktif', '2026-01-13 23:55:54', '2026-01-13 23:55:54'),
(12, 'Frizka Maia', 'frizka@gmail.com', '$2y$12$1fyrK6L8YpAIGUbGeMgl7uheVhIpPbkqxOyHxpWjMHlmrlfeHaPH2', 'Balongbendo', '08883228790', 'aktif', '2026-01-14 18:57:36', '2026-01-14 19:32:19'),
(13, 'Vika Anjani', 'vika@gmail.com', '$2y$12$6ayElKoqA/VdGopu5ndeK.A68w1U3xn69UDgpKTxn2udF/VdlASWu', 'Sasab', '085761235432', 'aktif', '2026-01-18 23:25:54', '2026-01-18 23:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `anggotas`
--

CREATE TABLE `anggotas` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int UNSIGNED NOT NULL,
  `kategori_id` int UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun_terbit` year NOT NULL,
  `stok` int NOT NULL,
  `cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sinopsis` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `kategori_id`, `judul`, `penulis`, `tahun_terbit`, `stok`, `cover`, `sinopsis`, `created_at`, `updated_at`) VALUES
(1, 1, 'Biografi Mohammad Hatta', 'Revika Indrasari', '2020', 23, 'cover_buku/6C5TgrQ5V9Zlpi9RaJmzYEVY4BWYVfHBH8MedXRE.jpg', 'MOHAMMAD HATTA : BIOGRAFI SINGKAT 1902 - 1980', '2025-12-09 00:45:47', '2026-01-11 21:40:53'),
(2, 1, 'Habis Gelap Terbitlah Terang', 'R.A Kartini', '2017', 13, 'cover_buku/aUcydliS3XbqhVFWDjdIWbnZ7XdEyB7sbOWvm8qD.jpg', 'Kartini ingin, sebagai seorang wanita, ia dan kaumnya juga sama diperlakukan seperti saudara atau teman-temannya yang pria. Kartini harus dihadapkan dengan masalah adat kebudayaan daerah setempat, yakni seorang wanita tidak bisa menentukan dan mewujudkan kehendak sendiri, harus mengikuti apa kata orang tua. Ini membuat iri Kartini, kenapa seorang perempuan harus dihalang-halangi untuk mendapatkan pendidikan yang tinggi sedangkan laki-laki tidak. Kartini ingin mendapatkan pendidikan yang tinggi, layaknya kakak keduanya, RMP Sosrokartono, yang pendidikannya cemerlang di TU Delft Belanda dan menguasai 26 bahasa.', '2025-12-13 23:31:16', '2026-01-11 22:42:06'),
(3, 3, 'Serigala dan 7 Anak Kambing', 'Sofi Arindah', '2025', 10, 'cover_buku/hSmoc0jqhP8gnmJjL7Erjte2bnmM1eslhnu2eFv7.jpg', 'Buku ini koleksi cerita sepasang saudara,Jacob dan Wilhelm Grimm,untuk melestarikan dongeng-dongeng atau kisah legendaris sembilan belas aneka hewan dalam buku ini menggambarkan keceriaan dan ketekunan,serta ajakan untuk berbuat baik. Narasi yang dihadirkan sangat sederhana, membuat anak-anak mudah untuk membacanya. Disana ada tokoh-tokoh pemberani , hewan-hewan cerdik, dan orang-orang tak mudah menyerah,serta karakter-karakter jahat yang harus dijauhi. kebaikan dan keburukan akan mendapat balasan yang setimpal esok hari.', '2026-01-04 19:20:06', '2026-01-06 23:17:50'),
(4, 3, 'Kancil dan Kura-Kura', 'Revika Indra', '2024', 11, 'cover_buku/fJskmiAxZDuFM3YE2jTuFofWFHkzsMpUGklfT9RZ.jpg', 'Kisah antara kelinci dan kura-kura', '2026-01-04 20:26:57', '2026-01-14 08:48:18'),
(5, 1, 'Biografi Ir Soekarno', 'Amanda Nurdiana', '2023', 15, 'cover_buku/iun7t2rVKXGYDGC2L9kDKoE9KtDoKbpt3joGj4YH.jpg', 'perjalanan hidup ir soeksrno', '2026-01-04 20:28:47', '2026-01-04 20:28:47'),
(6, 2, 'Bintang', 'Tere Liye', '2024', 23, 'cover_buku/Wi23a0xmjx1fTPnG0C5r3tieh1vgnBKCQNbexlDu.jpg', 'Petualangan dalam dunia paralel', '2026-01-04 20:30:18', '2026-01-18 18:21:08'),
(7, 2, 'Surat Untuk Jenaka', 'Giselle Rahman', '2022', 30, 'cover_buku/TOK5ss3yFwjynCgFevrJu8BzEV1NmKSjXKqvQPnu.jpg', 'Surat Untuk Jenaka\" adalah judul novel populer karya Gigrey (dengan nama pena Giselle Rahman) yang mengisahkan mahasiswi hukum bernama Jenaka yang terlempar ke tahun 1923 melalui mesin waktu, lalu terlibat dalam misteri pembunuhan tunangan nenek buyutnya, Raden Ajeng Cantika, dan mengungkap konspirasi dengan bantuan seorang jaksa muda bernama Pramoedya dan penyelamat waktu lain, Jati, menggabungkan romansa, misteri, dan sejarah.', '2026-01-11 18:18:53', '2026-01-13 02:49:57'),
(8, 4, 'Cantik Itu Luka', 'Eka Kurniawan', '2002', 23, 'cover_buku/UGbb2yijl5sZ0Y4gGf8d2ukJ1FoiMSqBfq5JyM8i.jpg', 'Berlatar belakang pada masa kolonial hingga pasca kemerdekaan Indonesia, buku ini mengisahkan tentang seorang perempuan keturunan Belanda bernama Dewi Ayu yang memiliki paras sangat cantik. Namun, kecantikannya tersebut bukannya membawa sesuatu yang menguntungkan, melainkan malah membawa malapetaka dan kutukan bagi dirinya, beserta keturunannya', '2026-01-13 18:57:30', '2026-01-14 19:33:30'),
(9, 4, 'Kita Pergi Hari Ini', 'Ziggy', '2022', 25, 'cover_buku/bCxXijYw1tO8UQaInuKuJBs1OziTB8Xd5ATCkCrA.jpg', 'Buku ini mengisahkan tentang lima orang anak yang dititipkan orang tuanya pada Kucing Luar Biasa bernama Nona Gigi, yang kemudian merawat dan membawa mereka berpetualang menyusuri Kota Terapung Kucing Luar Biasa. Diperjalanan menuju kota tersebut, mereka harus melalui perjalanan yang tidak biasa, mulai dari naik Kereta Air, bertemu Kolonel Jagung, sampai bermain di Sirkus Sendu.', '2026-01-13 19:19:01', '2026-01-13 20:06:55'),
(10, 4, 'The Star and I', 'Ilana Tan', '2012', 25, 'cover_buku/FUXb3HRUNH9pZpK5ZvKi0AZ9frInHQWGsi2AvA8q.jpg', 'Bercerita tentang seorang aktris bernama Olivia Mitchell. Ia bekerja di sebuah teater yang berada di New York. Selain itu, ia ingin sekali mengetahui keberadaan orang tua kandungnya di New York. Namun, mencari seseorang di besarnya kota megapolitan ini tentunya tak mudah.', '2026-01-13 19:20:50', '2026-01-13 19:20:50'),
(11, 1, 'K.H. Ahmad Dahlan: Biografi Singkat 1868-1923', 'Adi Nugroho', '2019', 25, 'cover_buku/gZkpYSrPLh7V5DoZkDlGMHnNTEz48nW5ddYMgVqp.jpg', 'Dalam sejarah bangsa Indonesia, ada peran gerakan organisasi sosial-keagamaan Muhammadiyah yang tak kalah penting. Melalui tridimensi gerakannya, yaitu keislaman, dakwah, dan pembaruan, Muhammadiyah terbukti mampu menyentuh semua bidang kehidupan dan memberikan dampak yang besar.', '2026-01-13 19:26:20', '2026-01-13 19:26:20'),
(12, 3, 'Putri Duyung', 'M. Rantissi', '2013', 25, 'cover_buku/uPNHEPURurd9kLNwW0YMXrJYVNo0og0fIwna0mXE.jpg', 'Mengisahkan tentang seorang ibu yang berubah wujud menjadi seekor ikan. Berawal dari kemarahan suaminya yang tidak kunjung reda akibat dari tidak teganya sang ibu melihat anaknya menangis meminta ikan untuk makan sore sang ayah, sehingga ia melanggar pesan suaminya untuk menyimpan sisa ikan itu.', '2026-01-13 19:38:54', '2026-01-13 19:38:54'),
(13, 3, 'Oh,Indahnya Hariku', 'Indiva Media Kreasi', '2020', 25, 'cover_buku/F94vsh2pBCdmi5MLasrXAsZZLfBtQa4DSQTFcG7L.jpg', 'Anak ajaib. Pertama mengenalnya ketika Mbak Qonita kelas 2 SD. Segala buku dilahapnya habis, tidak seperti anak seumurannya yang membaca buku karena factor gambar menarik yang ada di dalamnya. Lama tidak bersua, membaca tulisannya seolah benar-benar masuk ke dalam dunianya. Pengalamannya sebagai anak homeschooling dituturkan dengan santai, mengalir, dan seolah pembaca diajak hadir dalam hari-harinya. Melalui buku ini Mbak Qonita ingin menyampaikan bahwa homeschooling itu begitu asyik dan dapat membentuk karakternya menjadi matang pada usia dini. Empat jempol buat Mbak Qonita dan karya perdananya ini.', '2026-01-13 19:40:33', '2026-01-13 19:40:33'),
(14, 3, 'Lorong Waktu', 'Faridah Auliya N', '2020', 25, 'cover_buku/KDgjEB7On5N7cQ0ROkEXAiDanqzTX6N13lfLxnF3.jpg', '\" Hah?!\"\r\nAdalah satu kata terucap yang mewakili segala\r\nkebingunganku. Aku memang pulang, tapi tempat ini terasa\r\nasing untukku.\r\n\r\n   Ke mana perginya sawah hijau? Ke mana perginya tanah\r\nlapang? Ke mana perginya udara menyejukkan yang dulu bisa\r\naku hirup setiap waktu? Ke mana semua yang aku rindukan?\r\n\r\n  Azra tersedot ke dalam lorong waktu. Bagaimanakah\r\nkeberlanjutan kisahnya? Yuk, cari tahu dalam buku yang\r\nberisi sebelas cerpen ini. Selamat membaca, semoga\r\nterinspirasi.', '2026-01-13 20:05:15', '2026-01-14 21:23:36'),
(15, 2, 'Laskar Pelangi', 'Andrea Hirata', '2008', 25, 'cover_buku/GMshFcBULAGGePqDjhH9FgTH4b5TMIcbVgz9rlxy.jpg', 'Film ini mengisahkan tentang Ikal (Zulfanny), anak asli Belitong yang berusaha keras mengejar mimpi dengan bersekolah di salah satu SD yang hampir roboh bernama SD Muhammadiyah Gantong. Tahun 1974, Ikal kecil bersama ayahnya (Mathias Muchus) mendaftar ke sekolah SD Muhammadiyah Gantong. Sekolah tersebut dipimpin oleh Pak Harfan (Ikranagara) selaku kepala sekolah, serta dua guru, yakni Bu Muslimah (Cut Mini) dan Pak Bakri (Teuku Rifnu Wikana) yang akan mendidik anak-anak.', '2026-01-14 08:42:36', '2026-01-14 08:42:36'),
(16, 2, 'Laut Bercerita', 'Leila S. Chudori,', '2017', 0, 'cover_buku/urLfS3i3TOohGWIjuj5BgjQe8mbrkvclVdBBuOmd.jpg', 'Novel ini berkisah tentang persahabatan, cinta, keluarga, dan kehilangan para tokoh-tokohnya. Mengambil latar sosial kehidupan mahasiswa pada tahun 90-an dan 2000 membuat novel ini bisa membawa pembaca untuk melihat kembali peristiwa-peristiwa di masa lalu. Novel ini juga diadaptasi ke dalam film pendek berdurasi 30 menit.', '2026-01-18 23:18:17', '2026-01-18 23:59:28');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id_detail` int UNSIGNED NOT NULL,
  `peminjaman_id` int UNSIGNED NOT NULL,
  `buku_id` int UNSIGNED NOT NULL,
  `jumlah` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id_detail`, `peminjaman_id`, `buku_id`, `jumlah`, `created_at`, `updated_at`) VALUES
(2, 4, 2, 1, '2025-12-19 19:26:58', '2025-12-19 19:26:58'),
(4, 6, 1, 1, '2026-01-02 10:53:29', '2026-01-02 10:53:29'),
(7, 8, 7, 1, '2026-01-11 19:38:30', '2026-01-11 19:38:30'),
(12, 11, 6, 1, '2026-01-13 03:19:18', '2026-01-13 03:19:18'),
(13, 12, 8, 1, '2026-01-13 19:05:21', '2026-01-13 19:05:21'),
(14, 13, 14, 1, '2026-01-13 23:58:30', '2026-01-13 23:58:30'),
(15, 13, 8, 1, '2026-01-13 23:58:30', '2026-01-13 23:58:30'),
(17, 17, 8, 1, '2026-01-14 19:30:48', '2026-01-14 19:30:48'),
(18, 18, 14, 1, '2026-01-14 21:23:29', '2026-01-14 21:23:29'),
(19, 19, 16, 1, '2026-01-18 23:54:02', '2026-01-18 23:54:02');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `waktu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `judul`, `deskripsi`, `lokasi`, `tanggal_mulai`, `tanggal_selesai`, `waktu`, `gambar`, `status`, `created_at`, `updated_at`) VALUES
(1, 'LITERASI MENUJU INDONESIA CERDAS', 'Festival Literasi Litera: Menghidupkan Imajinasi, Memperluas Cakrawala\r\n\r\nFestival Literasi Litera adalah perayaan tahunan yang mengubah Perpustakaan Litera menjadi pusat kreativitas dan diskusi intelektual yang dinamis. Dengan suasana yang modern namun tetap hangat, event ini dirancang untuk merangkul semua kalangan—mulai dari anak-anak yang baru mengenal huruf hingga para akademisi dan pecinta buku setia.\r\n\r\nHighlight Kegiatan:\r\nTalkshow & Diskusi Panel: Menghadirkan penulis ternama dan tokoh literasi di panggung utama untuk membahas masa depan dunia perbukuan dan pentingnya literasi digital di era modern.\r\n\r\nWorkshop Kreatif: Area khusus di mana pengunjung dapat belajar langsung teknik menulis kreatif, ilustrasi buku, hingga pengelolaan arsip digital.\r\n\r\nZona Membaca Interaktif: Sudut santai bagi keluarga dan anak-anak untuk menikmati sesi storytelling yang interaktif, menumbuhkan kecintaan membaca sejak dini dalam suasana yang menyenangkan.\r\n\r\nPameran Koleksi Spesial: Menampilkan kurasi buku-buku langka dan karya lokal terbaik yang menjadi kebanggaan Perpustakaan Litera.', 'Perpustakan Litera Mojokerto - Jl. Majapahit No.45', '2026-01-15', '2026-01-15', '09.00 - 11.00', 'event/SM80VLoGrMUCbikXMZonu01k9crdPmQzDFvMbVVD.jpg', 'selesai', '2026-01-13 19:03:19', '2026-01-18 23:51:57');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Biografi', '2025-12-09 00:40:52', '2025-12-09 00:41:06'),
(2, 'Novel', '2025-12-10 18:33:50', '2026-01-13 18:57:46'),
(3, 'Cerita Anak', '2026-01-04 19:19:27', '2026-01-04 19:19:27'),
(4, 'Fiksi', '2026-01-13 19:16:46', '2026-01-13 19:16:46'),
(5, 'Sejarah', '2026-01-14 18:54:30', '2026-01-14 18:54:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_20_072057_create_admin_table', 1),
(5, '2025_11_20_072233_create_anggota_table', 1),
(6, '2025_11_20_072325_create_kategori_table', 1),
(7, '2025_11_20_072427_create_buku_table', 1),
(8, '2025_11_20_072533_create_peminjaman_table', 1),
(9, '2025_11_20_072620_create_detail_peminjaman_table', 1),
(10, '2025_11_20_072855_create_pengembalian_table', 1),
(13, '2025_12_09_082834_create_anggotas_table', 2),
(14, '2026_01_04_052650_create_events_table', 2),
(15, '2026_01_09_021620_add_id_anggota_to_users_table', 3),
(16, '2026_01_14_073633_create_ratings_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int UNSIGNED NOT NULL,
  `anggota_id` int UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `status` enum('dipinjam','dikembalikan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `anggota_id`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `created_at`, `updated_at`) VALUES
(4, 1, '2025-12-20', '2025-12-25', 'dikembalikan', '2025-12-19 19:26:58', '2025-12-30 08:17:48'),
(6, 1, '2026-01-03', '2026-01-05', 'dikembalikan', '2026-01-02 10:53:29', '2026-01-02 10:54:30'),
(8, 1, '2026-01-12', '2026-01-15', 'dikembalikan', '2026-01-11 19:38:30', '2026-01-13 02:49:57'),
(11, 8, '2026-01-13', '2026-01-15', 'dikembalikan', '2026-01-13 03:19:18', '2026-01-18 18:21:08'),
(12, 10, '2026-01-14', '2026-01-16', 'dipinjam', '2026-01-13 19:05:21', '2026-01-13 19:05:21'),
(13, 11, '2026-01-14', '2026-01-16', 'dikembalikan', '2026-01-13 23:58:30', '2026-01-13 23:59:17'),
(17, 12, '2026-01-15', '2026-01-17', 'dikembalikan', '2026-01-14 19:30:48', '2026-01-14 19:33:30'),
(18, 12, '2026-01-15', '2026-01-17', 'dikembalikan', '2026-01-14 21:23:29', '2026-01-14 21:23:36'),
(19, 13, '2026-01-19', '2026-01-21', 'dipinjam', '2026-01-18 23:54:02', '2026-01-18 23:54:02');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int UNSIGNED NOT NULL,
  `peminjaman_id` int UNSIGNED NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `denda` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id_pengembalian`, `peminjaman_id`, `tanggal_kembali`, `denda`, `created_at`, `updated_at`) VALUES
(2, 4, '2025-12-30', 11275, '2025-12-30 08:17:48', '2025-12-30 08:17:48'),
(3, 6, '2026-01-02', 0, '2026-01-02 10:54:30', '2026-01-02 10:54:30'),
(9, 8, '2026-01-13', 0, '2026-01-13 02:49:57', '2026-01-13 02:49:57'),
(10, 13, '2026-01-14', 0, '2026-01-13 23:59:17', '2026-01-13 23:59:17'),
(11, 17, '2026-01-15', 0, '2026-01-14 19:33:30', '2026-01-14 19:33:30'),
(12, 18, '2026-01-15', 0, '2026-01-14 21:23:36', '2026-01-14 21:23:36'),
(13, 11, '2026-01-19', 8000, '2026-01-18 18:21:08', '2026-01-18 18:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint UNSIGNED NOT NULL,
  `buku_id` int UNSIGNED NOT NULL,
  `anggota_id` int UNSIGNED NOT NULL,
  `skor` int NOT NULL,
  `ulasan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `buku_id`, `anggota_id`, `skor`, `ulasan`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 4, 'Informatif Sangat Membantu', '2026-01-14 05:22:35', '2026-01-14 05:22:35'),
(4, 2, 1, 5, 'Sangat Menginspiratif sosok perempuan yanv hebat', '2026-01-14 05:22:59', '2026-01-14 05:22:59'),
(6, 7, 1, 5, 'Cerita sangat seru menarik dan tidak bisa di duga duga', '2026-01-14 05:57:17', '2026-01-14 05:57:17'),
(8, 14, 11, 5, 'Cerita unik menarik', '2026-01-14 21:20:06', '2026-01-14 21:20:06'),
(9, 8, 12, 4, 'Cerita menarik', '2026-01-14 21:22:24', '2026-01-14 21:22:24'),
(10, 14, 12, 3, 'alur cerita tidak terlalu seru', '2026-01-14 21:24:09', '2026-01-14 21:24:09');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','anggota') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'anggota',
  `id_anggota` int UNSIGNED DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `id_anggota`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Litera', 'admin@gmail.com', '$2y$12$6Bt3RRJSPTFdK8AFKFNa0.tXclAXy08AOnQWlWHWHYgm6P8p7Yg4O', 'admin', NULL, 'aktif', NULL, '2025-11-29 12:17:40', '2026-01-18 18:14:04'),
(3, 'Revika Indrasari', 'revikaindra32@gmail.com', '$2y$12$9Nv3iNCnP2GWZ0zPpyUoIu/UgmG3CAANqLDunOmUazfZZwX1nS/9i', 'anggota', 1, 'aktif', NULL, '2026-01-08 19:28:46', '2026-01-11 20:33:51'),
(4, 'Aulia Rakmawati', 'aulia@gmail.com', '$2y$12$BFr/9g4OlliaT0nuCLrxbO2h3eCDiEwPkyiQwluX0U6vKcQ4x2c62', 'anggota', 8, 'aktif', NULL, '2026-01-13 02:52:17', '2026-01-13 02:52:17'),
(6, 'Adelia Helmi', 'adelia@gmail.com', '$2y$12$bb/GJLkJv3ZE2e9qvf1BNOKzqaK67xH9nMgxP32m2Pyx9BGDe1lR6', 'anggota', 10, 'aktif', NULL, '2026-01-13 18:58:46', '2026-01-13 19:06:31'),
(7, 'Indah Tri', 'indah@gmail.com', '$2y$12$BNGOdlVxJB21lDkupeYIneKIyfvdz0YEBscrYCRJTeUTjeB3evP32', 'anggota', 11, 'aktif', NULL, '2026-01-13 23:55:55', '2026-01-13 23:55:55'),
(8, 'Frizka Maia', 'frizka@gmail.com', '$2y$12$1WmNAJSM1QDdUb1e9dvSOudX.L7PIRBgURoK2DifwL2b3b0UCnV9W', 'anggota', 12, 'aktif', NULL, '2026-01-14 18:57:37', '2026-01-14 18:57:37'),
(9, 'Vika Anjani', 'vika@gmail.com', '$2y$12$RqhlJt3rIXuQJRaZ7Uj9TeMGSThI5t7tV433n2bugD/7YGIhEsKB.', 'anggota', 13, 'aktif', NULL, '2026-01-18 23:25:55', '2026-01-18 23:25:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `admin_email_unique` (`email`);

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `anggota_email_unique` (`email`);

--
-- Indexes for table `anggotas`
--
ALTER TABLE `anggotas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `buku_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `detail_peminjaman_peminjaman_id_foreign` (`peminjaman_id`),
  ADD KEY `detail_peminjaman_buku_id_foreign` (`buku_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `peminjaman_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD KEY `pengembalian_peminjaman_id_foreign` (`peminjaman_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ratings_buku_id_foreign` (`buku_id`),
  ADD KEY `ratings_anggota_id_foreign` (`anggota_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_id_anggota_foreign` (`id_anggota`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `anggotas`
--
ALTER TABLE `anggotas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id_detail` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `detail_peminjaman_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_peminjaman_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_peminjaman_id_foreign` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_id_anggota_foreign` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
