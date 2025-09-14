-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Bulan Mei 2025 pada 21.37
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
-- Database: `perpustakaan_smk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` year(4) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `file_pdf` varchar(255) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `kategori_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `penerbit`, `tahun_terbit`, `deskripsi`, `stok`, `file_pdf`, `cover`, `created_at`, `updated_at`, `kategori_id`) VALUES
(1, 'Bahasa Indonesia Kelas X', 'Suherli, Maman Suryaman, Aji Septiaji, Istiqomah', 'Pusat Kurikulum dan Perbukuan, Balitbang, Kemendikbud', '2017', 'Buku Bahasa Indonesia Kelas X', 10, '1747797358_74e9bef4a9efb049c938.pdf', '1747797358_92f39c93d31b185490d1.jpeg', '2025-05-21 03:15:58', '2025-05-22 19:30:22', 7),
(3, 'Pendidikan Pancasila dan Kewarganegaraan Kelas X', 'Nuryadi, Tolib', 'Pusat Kurikulum dan Perbukuan, Balitbang, Kemendikbud', '2017', 'Buku Pendidikan Pancasila dan Kewarganegaraan Kelas X\r\n', 10, '1747818499_df7517d50cbd8c7b44a2.pdf', '1747818499_765cb97cbddc89a5929b.jpg', '2025-05-21 09:08:19', '2025-05-21 18:25:38', 7),
(4, 'Bahasa Inggris Kelas X', 'Utami Widiati, Zuliati Rohmah, Furaidah', 'Pusat Kurikulum dan Perbukuan, Balitbang, Kemendikbud', '2017', 'Buku Bahasa Inggris Kelas X', 21, '1747822530_4327184449aca112a078.pdf', '1747822530_20eeda17ca8c02468f24.png', '2025-05-21 10:15:30', '2025-05-22 18:22:37', 7),
(5, 'Pendidikan Jasmani, Olahraga, dan Kesehatan Kelas X', 'Sudrajat Wiradihardja, Syarifudin', 'Pusat Kurikulum dan Perbukuan, Balitbang, Kemendikbud', '2017', 'Buku Pendidikan Jasmani, Olahraga, dan Kesehatan Kelas X', 16, '1747822673_ec5fe61ec6d96752c255.pdf', '1747822673_c0b953f354d32633b742.png', '2025-05-21 10:17:53', '2025-05-21 18:25:45', 7),
(6, 'Seni Budaya Semester 2 Kelas X', 'Zackaria Soetedja, Dewi Suryati, Milasari, Agus Supriatna', 'Pusat Kurikulum dan Perbukuan, Balitbang, Kemendikbud', '2017', 'Buku Seni Budaya Semester 2 Kelas X', 12, '1747822822_2e29190ebeb7cdf801d1.pdf', '1747822822_1368fe7df2fe1068ce1a.png', '2025-05-21 10:20:22', '2025-05-21 18:25:51', 7),
(7, 'Matematika Kelas X', 'Bornok Sinaga, Pardomuan N.J.M Sinambela, Andri Kristianto Sitanggang, Tri Andri Hutapea, Sudianto M', 'Pusat Kurikulum dan Perbukuan, Balitbang, Kemendikbud', '2017', 'Buku Matematika Kelas X', 9, '1747822945_742f9a00ab90b1c892e5.pdf', '1747822945_49737710bc309b2b3c86.png', '2025-05-21 10:22:25', '2025-05-21 18:25:53', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `history_baca`
--

CREATE TABLE `history_baca` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tanggal_baca` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_buku`
--

CREATE TABLE `kategori_buku` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_buku`
--

INSERT INTO `kategori_buku` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Fiksi', '2025-05-21 18:25:22', '2025-05-21 18:25:22'),
(2, 'Non-Fiksi', '2025-05-21 18:25:22', '2025-05-21 18:25:22'),
(3, 'Sains', '2025-05-21 18:25:22', '2025-05-21 18:25:22'),
(4, 'Sejarah', '2025-05-21 18:25:22', '2025-05-21 18:25:22'),
(5, 'Teknologi', '2025-05-21 18:25:22', '2025-05-21 18:25:22'),
(6, 'Biografi', '2025-05-21 18:25:22', '2025-05-21 18:25:22'),
(7, 'Sekolah', '2025-05-21 18:25:22', '2025-05-21 18:25:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `status` enum('diajukan','dipinjam','dikembalikan','ditolak','selesai') DEFAULT 'diajukan',
  `denda` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `buku_id`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `denda`, `created_at`, `updated_at`) VALUES
(1, 5, 1, '2025-05-22', '2025-05-29', 'selesai', 0, '2025-05-22 05:51:02', '2025-05-22 08:08:50'),
(2, 4, 4, '2025-05-14', '2025-05-21', 'selesai', 2000, '2025-05-22 15:55:04', '2025-05-22 18:22:37'),
(4, 10, 1, '2025-05-20', '2025-05-21', 'selesai', 2000, '2025-05-22 19:23:55', '2025-05-22 19:30:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `bukti_pengembalian` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `peminjaman_id`, `tanggal_kembali`, `bukti_pengembalian`, `created_at`) VALUES
(1, 1, '2025-05-22', NULL, '2025-05-22 07:43:32'),
(2, 2, '2025-05-22', NULL, '2025-05-22 16:12:52'),
(3, 4, '2025-05-22', NULL, '2025-05-22 19:29:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `peran` enum('petugas','anggota') NOT NULL,
  `nis` varchar(8) DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'nonaktif',
  `no_hp` varchar(15) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `peran`, `nis`, `status`, `no_hp`, `created_at`, `updated_at`) VALUES
(3, 'Agus Santoso', 'petugas@example.com', '$2y$10$Xo8qvDLaZvYQ/OnAF7aEHuyPIdWrdA9Epmaz.9QtQcFzPCcvI1tEW', 'petugas', NULL, 'aktif', '0896567876543', '2025-05-20 08:04:26', '2025-05-22 22:41:33'),
(4, 'Rina Wulandari', 'anggota@example.com', '$2y$10$TQRp35XOO/eIG7jRBaqtyejzBVfUMjjcHog9Ff2KOnoILOxfcbkL.', 'anggota', '12345678', 'aktif', '0896567876563', '2025-05-20 08:04:26', '2025-05-22 22:41:44'),
(5, 'Sinta Marisca', 'anggota2@example.com', '$2y$10$TQRp35XOO/eIG7jRBaqtyejzBVfUMjjcHog9Ff2KOnoILOxfcbkL.', 'anggota', '87654321', 'aktif', '0816567876522', '2025-05-21 13:46:42', '2025-05-22 22:41:51'),
(10, 'Tino Suprapto', 'anggota3@example.com', '$2y$10$tAzHbEyjufRpPsxjWJBDNuVxpxypE.rtt0XH.iPOxxR65JeB1xtze', 'anggota', '12345670', 'aktif', '082214244368', '2025-05-22 19:20:24', '2025-05-22 19:21:48');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kategori_buku` (`kategori_id`);

--
-- Indeks untuk tabel `history_baca`
--
ALTER TABLE `history_baca`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indeks untuk tabel `kategori_buku`
--
ALTER TABLE `kategori_buku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_id` (`peminjaman_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `history_baca`
--
ALTER TABLE `history_baca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_buku`
--
ALTER TABLE `kategori_buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `fk_kategori_buku` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_buku` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `history_baca`
--
ALTER TABLE `history_baca`
  ADD CONSTRAINT `history_baca_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `history_baca_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
