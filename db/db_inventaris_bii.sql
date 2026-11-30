-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Nov 2026 pada 17.55
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventaris_bii`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `stok_minimum` int(11) DEFAULT 0,
  `lokasi` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`kode_barang`, `nama_barang`, `id_kategori`, `satuan`, `stok`, `stok_minimum`, `lokasi`, `keterangan`, `foto`, `created_at`) VALUES
('BRG-0001', 'Helm Keselamatan (Safety Helmet)', 3, 'Pcs', 41, 10, 'Rak C-1', 'Helm pelindung untuk pekerja konstruksi di lapangan.', 'safety_helmet.png', '2026-06-05 07:30:06'),
('BRG-0002', 'Sepatu Boot Safety', 3, 'Pasang', 35, 8, 'Rak C-2', 'Sepatu boot dengan pelindung jari kaki baja untuk proyek konstruksi.', 'safety_boots.png', '2026-06-05 07:30:06'),
('BRG-0003', 'Rompi Reflektif', 3, 'Pcs', 50, 12, 'Rak C-3', 'Rompi dengan visibilitas tinggi untuk keselamatan kerja.', 'safety_vest.png', '2026-06-05 07:30:06'),
('BRG-0004', 'Mesin Las Listrik', 2, 'Unit', 5, 2, 'Rak D-1', 'Mesin las portabel untuk pengerjaan struktur besi.', 'welding_machine.png', '2026-06-05 07:30:06'),
('BRG-0005', 'Genset Portabel 3000W', 2, 'Unit', 3, 1, 'Area D-2', 'Generator listrik cadangan untuk operasional proyek luar ruangan.', 'portable_generator.png', '2026-06-05 07:30:06'),
('BRG-0006', 'Mesin Bor Tangan', 2, 'Unit', 8, 2, 'Rak D-3', 'Mesin bor beton dan besi dengan daya listrik.', 'power_drill.png', '2026-06-05 07:30:06'),
('BRG-0007', 'Semen Portland 50kg', 4, 'Sak', 120, 20, 'Area E-1', 'Semen berkualitas tinggi untuk cor beton dan plasteran.', 'cement_bag.png', '2026-06-05 07:30:06'),
('BRG-0008', 'Besi Beton Ulir 12mm', 4, 'Batang', 80, 15, 'Area E-2', 'Besi beton struktural untuk penulangan kolom dan balok.', 'steel_rebar.png', '2026-06-05 07:30:06'),
('BRG-0009', 'Pasir Beton', 4, 'M3', 15, 5, 'Area E-3', 'Pasir kasar berkualitas tinggi khusus untuk pengecoran.', 'construction_sand.png', '2026-06-05 07:30:06'),
('BRG-0010', 'Tenda Lipat CSR 3x3m', 1, 'Unit', 10, 2, 'Gudang F-1', 'Tenda portabel untuk kegiatan penyuluhan dan pasar murah CSR.', 'canopy_tent.png', '2026-06-05 07:30:06'),
('BRG-0011', 'Sound System Portable', 1, 'Set', 4, 1, 'Gudang F-3', 'Speaker aktif nirkabel dengan mikrofon untuk acara sosial.', 'portable_speaker.png', '2026-06-05 07:30:06'),
('BRG-0012', 'Paket Sembako Rakyat', 5, 'Paket', 200, 30, 'Area G-1', 'Paket sembako (beras, minyak, gula, sarden) untuk warga pra-sejahtera.', 'food_package.png', '2026-06-05 07:30:06'),
('BRG-0013', 'Paket Alat Tulis Sekolah', 5, 'Paket', 150, 25, 'Rak G-2', 'Bantuan pendidikan berupa buku tulis, pena, pensil, dan tas sekolah.', 'school_stationery.png', '2026-06-05 07:30:06'),
('BRG-0014', 'Bibit Pohon Mangrove', 5, 'Batang', 500, 50, 'Area G-3', 'Bibit tanaman bakau untuk program CSR penghijauan pesisir Siak.', 'mangrove_sapling.png', '2026-06-05 07:30:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `nomor_transaksi` varchar(30) NOT NULL,
  `tanggal` date NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tujuan_penggunaan` varchar(150) NOT NULL,
  `penanggung_jawab` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_masuk`
--

CREATE TABLE `barang_masuk` (
  `nomor_transaksi` varchar(30) NOT NULL,
  `tanggal` date NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `penerima` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barang_masuk`
--

INSERT INTO `barang_masuk` (`nomor_transaksi`, `tanggal`, `kode_barang`, `jumlah`, `penerima`, `keterangan`, `created_at`) VALUES
('BM-20260605-0001', '2026-06-05', 'BRG-0001', 1, 'Administrator Utama', '', '2026-06-05 13:40:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_barang`
--

INSERT INTO `kategori_barang` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
(1, 'Perlengkapan Kegiatan', 'Perlengkapan operasional untuk menunjang pelaksanaan kegiatan di lapangan.', '2026-06-05 07:30:06'),
(2, 'Alat Kerja', 'Peralatan dan perkakas kerja untuk kegiatan konstruksi dan operasional.', '2026-06-05 07:30:06'),
(3, 'Alat Pelindung Diri (APD)', 'Peralatan keselamatan kerja wajib untuk melindungi personel di area kerja.', '2026-06-05 07:30:06'),
(4, 'Material Pembangunan', 'Bahan bangunan dan material fisik untuk kegiatan konstruksi.', '2026-06-05 07:30:06'),
(5, 'Barang Bantuan CSR', 'Barang bantuan sosial dan pemberdayaan masyarakat dalam rangka program CSR', '2026-06-05 07:30:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','petugas','pimpinan') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$Ht8okPvyimkEOkpk1FDUxeMC33YDLlCLuA/PZ.dEPodF9ayiOdjpe', 'Administrator Utama', 'admin', '2026-06-05 07:30:06'),
(2, 'petugas', '$2y$10$Ht8okPvyimkEOkpk1FDUxeMC33YDLlCLuA/PZ.dEPodF9ayiOdjpe', 'Petugas Gudang', 'petugas', '2026-06-05 07:30:06'),
(3, 'pimpinan', '$2y$10$Ht8okPvyimkEOkpk1FDUxeMC33YDLlCLuA/PZ.dEPodF9ayiOdjpe', 'Pimpinan Perusahaan', 'pimpinan', '2026-06-05 07:30:06');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode_barang`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`nomor_transaksi`),
  ADD KEY `kode_barang` (`kode_barang`);

--
-- Indeks untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD PRIMARY KEY (`nomor_transaksi`),
  ADD KEY `kode_barang` (`kode_barang`);

--
-- Indeks untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori_barang`
--
ALTER TABLE `kategori_barang`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_barang` (`id_kategori`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD CONSTRAINT `barang_keluar_ibfk_1` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `barang_masuk`
--
ALTER TABLE `barang_masuk`
  ADD CONSTRAINT `barang_masuk_ibfk_1` FOREIGN KEY (`kode_barang`) REFERENCES `barang` (`kode_barang`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
