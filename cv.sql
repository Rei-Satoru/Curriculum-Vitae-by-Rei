-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Nov 2025 pada 13.29
-- Versi server: 11.5.2-MariaDB-log
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `cv`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `biodata`
--

CREATE TABLE `biodata` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `gelar` text DEFAULT NULL,
  `tempat_tanggal_lahir` text DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `pengalaman` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `gelar`, `tempat_tanggal_lahir`, `alamat`, `email`, `telepon`, `deskripsi`, `pengalaman`, `foto`) VALUES
(1, 'Rei', 'S1 Teknik Informatika', 'Xianzhou Luofu, 10 Desember 1995', 'Jl. Astral Express No. 01, Xianzhou Luofu, China', 'dan.naga@gmail.com', '08123456789', 'Mahasiswa alumni program studi Teknik Informatika Universitas Pendidikan Vidyadhara dengan IPK 3.90.\r\n\r\nMempunyai segudang pengalaman dan bekerja sebagai Asisten Ahli pada Program Studi Ilmu Komputer Sumeru Academia University.', '9 Tahun', 'profile.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `skill` text DEFAULT NULL,
  `level` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `keahlian`
--

INSERT INTO `keahlian` (`id`, `biodata_id`, `skill`, `level`) VALUES
(1, 1, 'HTML', '★★★★★★★★★✰'),
(2, 1, 'CSS', '★★★★★★★★✰✰'),
(3, 1, 'Python', '★★★★★★★✰✰✰'),
(4, 1, 'JavaScript', '★★★★★★✰✰✰✰'),
(5, 1, 'C++', '★★★★★✰✰✰✰✰');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `jenjang` varchar(50) DEFAULT NULL,
  `institusi` varchar(100) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `biodata_id`, `jenjang`, `institusi`, `tahun_mulai`, `tahun_selesai`) VALUES
(1, 1, 'TK', 'TK Astral', '2000', '2001'),
(2, 1, 'SD', 'SD Xianzhou 1', '2001', '2007'),
(3, 1, 'SMP', 'SMP Luofu 2', '2007', '2010'),
(4, 1, 'SMA', 'SMA 3 Vidyadhara', '2010', '2013'),
(5, 1, 'Perguruan Tinggi - S1', 'Universitas Pendidikan Vidyadhara', '2013', '2017');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `posisi` varchar(100) DEFAULT NULL,
  `tempat` varchar(100) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `jabatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `biodata_id`, `posisi`, `tempat`, `tahun_mulai`, `tahun_selesai`, `jabatan`) VALUES
(1, 1, 'Magang', 'PT Liyue Logistik', '2014', '2015', 'IT Suport & Fullstack Developer'),
(2, 1, 'Kerja Praktik', 'PT Inazuma Nihon', '2015', '2016', 'AI Engineer & UI UX Designer'),
(3, 1, 'Komisaris', 'Sumeru Corporation', '2018', '2023', 'Software Developer, Network Administrator & IT Consultant');

-- --------------------------------------------------------

--
-- Struktur dari tabel `portofolio`
--

CREATE TABLE `portofolio` (
  `id` int(11) NOT NULL,
  `biodata_id` int(11) DEFAULT NULL,
  `nama_proyek` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `portofolio`
--

INSERT INTO `portofolio` (`id`, `biodata_id`, `nama_proyek`, `deskripsi`, `link`, `foto`) VALUES
(1, 1, 'Wajah Roblox', 'Teknologi mengubah wajah asli menjadi wajah roblox dengan AI', 'https://github.com', 'portofolio 1.jpg'),
(2, 1, 'Perancangan dan Implementasi Website Curriculum Vitae Berbasis Framework CodeIgniter', 'Proyek ini bertujuan untuk merancang dan membangun website Curriculum Vitae berbasis framework CodeIgniter dengan menerapkan arsitektur MVC agar informasi pribadi dan portofolio dapat ditampilkan secara dinamis, responsif, dan mudah dikelola.', 'https://github.com/Rei-Satoru/Curriculum-Vitae-by-Rei', 'portofolio 2.jpg'),
(3, 1, '2 orang', 'Teknologi kloning versi downgrade', 'https://github.com', 'portofolio 3.jpg');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indeks untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indeks untuk tabel `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- Indeks untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `biodata_id` (`biodata_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `keahlian`
--
ALTER TABLE `keahlian`
  ADD CONSTRAINT `keahlian_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Ketidakleluasaan untuk tabel `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD CONSTRAINT `pendidikan_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD CONSTRAINT `pengalaman_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);

--
-- Ketidakleluasaan untuk tabel `portofolio`
--
ALTER TABLE `portofolio`
  ADD CONSTRAINT `portofolio_ibfk_1` FOREIGN KEY (`biodata_id`) REFERENCES `biodata` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
