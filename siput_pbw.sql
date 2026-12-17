-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 04:47 AM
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
-- Database: `siput_pbw`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_pengguna` int(11) NOT NULL,
  `hak_akses` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_pengguna`, `hak_akses`) VALUES
(1, 'admin'),
(2, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pengarang` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun_terbit` int(11) DEFAULT NULL,
  `jumlah_tersedia` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `id_kategori`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `jumlah_tersedia`) VALUES
(1, 1, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 4),
(2, 1, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 3),
(3, 1, 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, 5),
(4, 1, 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Gramedia Pustaka Utama', 1982, 2),
(5, 1, 'Pulang', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2012, 3),
(6, 1, 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 4),
(7, 2, 'Calculus', 'James Stewart', 'Cengage Learning', 2015, 5),
(8, 2, 'Database System Concepts', 'Abraham Silberschatz', 'McGraw-Hill', 2019, 4),
(9, 2, 'Introduction to Algorithms', 'Thomas H. Cormen', 'MIT Press', 2009, 3),
(10, 2, 'Operating System Concepts', 'Abraham Silberschatz', 'Wiley', 2018, 4),
(11, 2, 'Computer Networking: A Top-Down Approach', 'James F. Kurose', 'Pearson', 2016, 3),
(12, 2, 'Artificial Intelligence: A Modern Approach', 'Stuart Russell', 'Pearson', 2020, 2),
(13, 3, 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 4),
(14, 3, 'The Pragmatic Programmer', 'Andrew Hunt', 'Addison-Wesley', 1999, 3),
(15, 3, 'Design Patterns', 'Erich Gamma', 'Addison-Wesley', 1994, 1),
(16, 3, 'Head First Java', 'Kathy Sierra', 'O\'Reilly Media', 2005, 5),
(17, 3, 'Eloquent JavaScript', 'Marijn Haverbeke', 'No Starch Press', 2018, 3),
(18, 3, 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'O\'Reilly Media', 2018, 4),
(19, 4, 'Cosmos', 'Carl Sagan', 'Random House', 1980, 3),
(20, 4, 'A Brief History of Time', 'Stephen Hawking', 'Bantam Books', 1988, 3),
(21, 4, 'The Selfish Gene', 'Richard Dawkins', 'Oxford University Press', 1976, 2),
(22, 4, 'Silent Spring', 'Rachel Carson', 'Houghton Mifflin', 1962, 2),
(23, 4, 'On the Origin of Species', 'Charles Darwin', 'John Murray', 1859, 3),
(24, 4, 'Astrophysics for People in a Hurry', 'Neil deGrasse Tyson', 'W. W. Norton', 2017, 4),
(25, 5, 'Sapiens', 'Yuval Noah Harari', 'Kepustakaan Populer Gramedia', 2017, 5),
(26, 5, 'Sejarah Indonesia Modern 1200-2008', 'M.C. Ricklefs', 'Serambi', 2008, 3),
(27, 5, 'Guns, Germs, and Steel', 'Jared Diamond', 'W. W. Norton', 1997, 2),
(28, 5, 'Sejarah Nasional Indonesia', 'Marwati Djoened Poesponegoro', 'Balai Pustaka', 2008, 3),
(29, 5, 'Nusantara: A History of Indonesia', 'Bernard H. M. Vlekke', 'W. van Hoeve', 1959, 0),
(30, 6, 'Kamus Besar Bahasa Indonesia', 'Badan Bahasa', 'Balai Pustaka', 2016, 4),
(31, 6, 'Atlas Dunia', 'Tim Redaksi', 'Erlangga', 2018, 3),
(32, 6, 'Oxford Advanced Learner\'s Dictionary', 'A. S. Hornby', 'Oxford University Press', 2015, 3),
(33, 6, 'Pedoman Umum Ejaan Bahasa Indonesia', 'Badan Bahasa', 'Badan Pengembangan dan Pembinaan Bahasa', 2016, 5),
(34, 6, 'Tesaurus Bahasa Indonesia', 'Eko Endarmoko', 'Gramedia Pustaka Utama', 2006, 2),
(35, 7, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Plata Publishing', 1997, 4),
(36, 7, 'The Lean Startup', 'Eric Ries', 'Crown Business', 2011, 3),
(37, 7, 'Zero to One', 'Peter Thiel', 'Crown Business', 2014, 3),
(38, 7, 'Principles of Economics', 'N. Gregory Mankiw', 'Cengage Learning', 2020, 4),
(39, 7, 'Good to Great', 'Jim Collins', 'HarperBusiness', 2001, 2),
(40, 7, 'Marketing Management', 'Philip Kotler', 'Pearson', 2016, 3),
(41, 8, 'Atomic Habits', 'James Clear', 'Avery', 2018, 5),
(42, 8, 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 5),
(43, 8, 'How to Win Friends and Influence People', 'Dale Carnegie', 'Simon & Schuster', 1936, 3),
(44, 8, 'Mindset', 'Carol S. Dweck', 'Random House', 2006, 3),
(45, 8, 'Deep Work', 'Cal Newport', 'Grand Central Publishing', 2016, 3),
(46, 8, 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 1989, 4),
(47, 1, 'Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, 4),
(48, 1, 'Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'Dee Lestari', 'Truedee Books', 2001, 3),
(49, 1, 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', 2002, 3),
(50, 1, 'Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006, 5),
(51, 1, 'Tenggelamnya Kapal Van Der Wijck', 'Hamka', 'Balai Pustaka', 1938, 3),
(52, 2, 'Statistika untuk Penelitian', 'Sugiyono', 'Alfabeta', 2017, 5),
(53, 2, 'Akuntansi Keuangan Menengah', 'Donald E. Kieso', 'Wiley', 2018, 2),
(54, 2, 'Discrete Mathematics and Its Applications', 'Kenneth H. Rosen', 'McGraw-Hill', 2018, 3),
(55, 2, 'Software Engineering', 'Ian Sommerville', 'Pearson', 2015, 4),
(56, 3, 'Refactoring', 'Martin Fowler', 'Addison-Wesley', 2018, 1),
(57, 3, 'You Don\'t Know JS', 'Kyle Simpson', 'O\'Reilly Media', 2015, 2),
(58, 3, 'Python Crash Course', 'Eric Matthes', 'No Starch Press', 2019, 4),
(59, 3, 'Code Complete', 'Steve McConnell', 'Microsoft Press', 2004, 0),
(60, 4, 'The Gene: An Intimate History', 'Siddhartha Mukherjee', 'Scribner', 2016, 3),
(61, 4, 'The Elegant Universe', 'Brian Greene', 'W. W. Norton', 1999, 2),
(62, 5, 'Homo Deus', 'Yuval Noah Harari', 'Harvill Secker', 2015, 3),
(63, 5, 'Indonesia Etc.', 'Elizabeth Pisani', 'Granta', 2014, 2),
(64, 7, 'Capital in the Twenty-First Century', 'Thomas Piketty', 'Harvard University Press', 2014, 1),
(65, 7, 'The Intelligent Investor', 'Benjamin Graham', 'Harper & Brothers', 1949, 3),
(66, 7, 'Freakonomics', 'Steven D. Levitt', 'William Morrow', 2005, 3),
(67, 8, 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2011, 3),
(68, 8, 'Grit', 'Angela Duckworth', 'Scribner', 2016, 3),
(69, 8, 'Man\'s Search for Meaning', 'Viktor E. Frankl', 'Beacon Press', 1946, 3),
(70, 8, 'Think and Grow Rich', 'Napoleon Hill', 'The Ralston Society', 1937, 3),
(71, 1, '3726 MDPL', 'Nurwina Sari', 'Romancius', 2024, 13);

-- --------------------------------------------------------

--
-- Table structure for table `detail_pinjam`
--

CREATE TABLE `detail_pinjam` (
  `id_detail` int(11) NOT NULL,
  `id_peminjaman` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `kondisi_kembali` varchar(20) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pinjam`
--

INSERT INTO `detail_pinjam` (`id_detail`, `id_peminjaman`, `id_buku`, `jumlah`, `kondisi_kembali`, `keterangan`) VALUES
(1, 1, 1, 1, 'baik', NULL),
(2, 2, 7, 1, 'baik', NULL),
(3, 2, 10, 1, 'baik', NULL),
(4, 3, 13, 1, 'baik', NULL),
(5, 4, 25, 1, 'baik', NULL),
(6, 5, 42, 1, 'baik', NULL),
(7, 5, 43, 1, 'baik', NULL),
(8, 6, 9, 1, 'baik', NULL),
(9, 7, 52, 1, 'baik', NULL),
(10, 7, 53, 1, 'rusak', 'Sampul robek'),
(11, 8, 47, 1, 'baik', NULL),
(12, 9, 35, 1, 'baik', NULL),
(13, 10, 20, 1, 'baik', NULL),
(14, 11, 29, 1, NULL, NULL),
(15, 12, 56, 1, NULL, 'Dipinjam dari reservasi'),
(16, 13, 15, 1, NULL, 'Dipinjam dari reservasi'),
(17, 14, 59, 1, NULL, 'Dipinjam dari reservasi'),
(18, 15, 59, 1, NULL, NULL),
(19, 16, 58, 1, NULL, NULL),
(20, 16, 57, 1, NULL, NULL),
(21, 17, 64, 1, NULL, NULL),
(22, 18, 41, 1, NULL, NULL),
(23, 18, 45, 1, NULL, NULL),
(24, 19, 71, 1, NULL, NULL),
(25, 20, 20, 1, NULL, NULL),
(26, 21, 53, 1, NULL, NULL),
(27, 22, 71, 1, 'baik', NULL),
(28, 23, 71, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jaminan`
--

CREATE TABLE `jaminan` (
  `id_jaminan` int(11) NOT NULL,
  `id_peminjaman` int(11) NOT NULL,
  `foto_jaminan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jaminan`
--

INSERT INTO `jaminan` (`id_jaminan`, `id_peminjaman`, `foto_jaminan`) VALUES
(1, 23, 'uploads/ktm/1797452497_dccd6d8a0250b7fec53e.png');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_buku`
--

CREATE TABLE `kategori_buku` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_buku`
--

INSERT INTO `kategori_buku` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Novel', 'Buku fiksi dan cerita'),
(2, 'Buku Kuliah', 'Buku pegangan mata kuliah'),
(3, 'Teknologi & Komputer', 'Pemrograman, rekayasa perangkat lunak, dan teknologi'),
(4, 'Sains', 'Buku ilmu pengetahuan alam'),
(5, 'Sejarah', 'Buku sejarah dan budaya'),
(6, 'Referensi', 'Kamus, atlas, dan ensiklopedia'),
(7, 'Ekonomi & Bisnis', 'Ekonomi, manajemen, dan kewirausahaan'),
(8, 'Pengembangan Diri', 'Motivasi, kebiasaan, dan filosofi hidup');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_pengguna` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `prodi` varchar(50) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_pengguna`, `nim`, `prodi`, `no_hp`) VALUES
(7, '2024110001', 'Teknik Informatika', '081234560001'),
(8, '2024110002', 'Teknik Informatika', '081234560002'),
(9, '2023120003', 'Sistem Informasi', '081234560003'),
(10, '2025130004', 'Manajemen', '081234560004'),
(11, '2022140005', 'Akuntansi', '081234560005'),
(12, '2024110006', 'Teknik Informatika', '081234560006'),
(13, '2023120007', 'Sistem Informasi', '081234560007'),
(14, '2024130008', 'Manajemen', '081234560008'),
(15, '2022110009', 'Teknik Informatika', '081234560009'),
(16, '2025150010', 'Psikologi', '081234560010'),
(17, '2023140011', 'Akuntansi', '081234560011'),
(18, '2024120012', 'Sistem Informasi', '081234560012'),
(19, '2022130013', 'Manajemen', '081234560013'),
(20, '2025110014', 'Teknik Informatika', '081234560014'),
(21, '2023150015', 'Psikologi', '081234560015');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `id_reservasi` int(11) DEFAULT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_jatuh_tempo` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_mahasiswa`, `id_petugas`, `id_reservasi`, `tgl_pinjam`, `tgl_jatuh_tempo`, `tgl_kembali`, `status`) VALUES
(1, 7, 3, NULL, '2026-10-05', '2026-10-12', '2026-10-11', 'dikembalikan'),
(2, 8, 4, NULL, '2026-10-10', '2026-10-17', '2026-10-17', 'dikembalikan'),
(3, 9, 3, NULL, '2026-10-20', '2026-10-27', '2026-11-02', 'dikembalikan'),
(4, 10, 5, NULL, '2026-11-02', '2026-11-09', '2026-11-08', 'dikembalikan'),
(5, 11, 6, NULL, '2026-11-05', '2026-11-12', '2026-11-12', 'dikembalikan'),
(6, 12, 3, NULL, '2026-11-10', '2026-11-17', '2026-11-16', 'dikembalikan'),
(7, 13, 4, NULL, '2026-11-14', '2026-11-21', '2026-11-25', 'dikembalikan'),
(8, 14, 5, NULL, '2026-11-18', '2026-11-25', '2026-11-24', 'dikembalikan'),
(9, 15, 6, NULL, '2026-11-22', '2026-11-29', '2026-11-29', 'dikembalikan'),
(10, 16, 3, NULL, '2026-11-26', '2026-12-03', '2026-12-05', 'dikembalikan'),
(11, 17, 4, NULL, '2026-12-01', '2026-12-08', NULL, 'terlambat'),
(12, 18, 4, 8, '2026-12-03', '2026-12-10', NULL, 'terlambat'),
(13, 11, 3, 2, '2026-12-04', '2026-12-11', NULL, 'terlambat'),
(14, 12, 5, 4, '2026-12-10', '2026-12-17', NULL, 'dipinjam'),
(15, 19, 6, NULL, '2026-12-09', '2026-12-16', NULL, 'dipinjam'),
(16, 20, 3, NULL, '2026-12-12', '2026-12-19', NULL, 'dipinjam'),
(17, 21, 4, NULL, '2026-12-14', '2026-12-21', NULL, 'dipinjam'),
(18, 9, 5, NULL, '2026-12-15', '2026-12-22', NULL, 'dipinjam'),
(19, 9, 3, NULL, '2026-12-14', '2026-12-17', NULL, 'dipinjam'),
(20, 9, 3, NULL, '2026-12-08', '2026-12-11', NULL, 'dipinjam'),
(21, 18, 3, NULL, '2026-12-10', '2026-12-14', NULL, 'dipinjam'),
(22, 10, 3, NULL, '2026-12-06', '2026-12-09', '2026-12-16', 'dikembalikan'),
(23, 14, 3, NULL, '2026-12-13', '2026-12-16', NULL, 'dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','petugas','mahasiswa') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `username`, `password`, `email`, `role`) VALUES
(1, 'Administrator', 'admin', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'admin@kampus.ac.id', 'admin'),
(2, 'Maya Anggraini', 'maya', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'maya@kampus.ac.id', 'admin'),
(3, 'Rina Wulandari', 'rina', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'rina@kampus.ac.id', 'petugas'),
(4, 'Agus Setiawan', 'agus', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'agus@kampus.ac.id', 'petugas'),
(5, 'Dian Kusuma', 'dian', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'dian@kampus.ac.id', 'petugas'),
(6, 'Hendra Gunawan', 'hendra', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'hendra@kampus.ac.id', 'petugas'),
(7, 'Budi Santoso', 'budi', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'budi@mahasiswa.kampus.ac.id', 'mahasiswa'),
(8, 'Siti Aminah', 'siti', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'siti@mahasiswa.kampus.ac.id', 'mahasiswa'),
(9, 'Andi Pratama', 'andi', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'andi@mahasiswa.kampus.ac.id', 'mahasiswa'),
(10, 'Dewi Lestari', 'dewi', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'dewi@mahasiswa.kampus.ac.id', 'mahasiswa'),
(11, 'Rizky Ramadhan', 'rizky', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'rizky@mahasiswa.kampus.ac.id', 'mahasiswa'),
(12, 'Putri Maharani', 'putri', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'putri@mahasiswa.kampus.ac.id', 'mahasiswa'),
(13, 'Fajar Nugroho', 'fajar', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'fajar@mahasiswa.kampus.ac.id', 'mahasiswa'),
(14, 'Nadia Safitri', 'nadia', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'nadia@mahasiswa.kampus.ac.id', 'mahasiswa'),
(15, 'Dimas Aditya', 'dimas', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'dimas@mahasiswa.kampus.ac.id', 'mahasiswa'),
(16, 'Aulia Rahma', 'aulia', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'aulia@mahasiswa.kampus.ac.id', 'mahasiswa'),
(17, 'Bagus Wicaksono', 'bagus', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'bagus@mahasiswa.kampus.ac.id', 'mahasiswa'),
(18, 'Citra Kirana', 'citra', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'citra@mahasiswa.kampus.ac.id', 'mahasiswa'),
(19, 'Eko Prasetyo', 'eko', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'eko@mahasiswa.kampus.ac.id', 'mahasiswa'),
(20, 'Farhan Hidayat', 'farhan', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'farhan@mahasiswa.kampus.ac.id', 'mahasiswa'),
(21, 'Intan Permata', 'intan', '$2y$10$FHqlYEjIeU/Wu4UfH6B2uemE0PZtnUZ3WpuA7gYcRzxVaQW1bBRpO', 'intan@mahasiswa.kampus.ac.id', 'mahasiswa');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_pengguna` int(11) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `shift` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_pengguna`, `nip`, `shift`) VALUES
(3, '198501012010', 'Pagi'),
(4, '199002152015', 'Siang'),
(5, '199207202018', 'Pagi'),
(6, '198811052012', 'Siang');

-- --------------------------------------------------------

--
-- Table structure for table `reservasi`
--

CREATE TABLE `reservasi` (
  `id_reservasi` int(11) NOT NULL,
  `id_mahasiswa` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `id_petugas` int(11) DEFAULT NULL,
  `tgl_reservasi` date NOT NULL,
  `batas_pengambilan` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservasi`
--

INSERT INTO `reservasi` (`id_reservasi`, `id_mahasiswa`, `id_buku`, `id_petugas`, `tgl_reservasi`, `batas_pengambilan`, `status`) VALUES
(1, 10, 29, NULL, '2026-12-14', NULL, 'menunggu'),
(2, 11, 15, 3, '2026-12-02', '2026-12-05', 'selesai'),
(3, 8, 21, 4, '2026-11-25', '2026-11-28', 'kedaluwarsa'),
(4, 12, 59, 5, '2026-12-08', '2026-12-11', 'selesai'),
(5, 15, 59, 3, '2026-12-15', '2026-12-18', 'siap diambil'),
(6, 16, 12, 6, '2026-12-14', '2026-12-18', 'siap diambil'),
(7, 9, 27, 3, '2026-11-20', '2026-11-23', 'batal'),
(8, 18, 56, 4, '2026-11-30', '2026-12-03', 'selesai'),
(9, 18, 71, NULL, '2026-12-16', NULL, 'menunggu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_peminjaman` (`id_peminjaman`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `jaminan`
--
ALTER TABLE `jaminan`
  ADD PRIMARY KEY (`id_jaminan`),
  ADD UNIQUE KEY `id_peminjaman` (`id_peminjaman`);

--
-- Indexes for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD UNIQUE KEY `id_reservasi` (`id_reservasi`),
  ADD KEY `id_mahasiswa` (`id_mahasiswa`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indexes for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD PRIMARY KEY (`id_reservasi`),
  ADD KEY `id_mahasiswa` (`id_mahasiswa`),
  ADD KEY `id_buku` (`id_buku`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `jaminan`
--
ALTER TABLE `jaminan`
  MODIFY `id_jaminan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori_buku`
--
ALTER TABLE `kategori_buku`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `reservasi`
--
ALTER TABLE `reservasi`
  MODIFY `id_reservasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_buku` (`id_kategori`) ON UPDATE CASCADE;

--
-- Constraints for table `detail_pinjam`
--
ALTER TABLE `detail_pinjam`
  ADD CONSTRAINT `detail_pinjam_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_pinjam_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON UPDATE CASCADE;

--
-- Constraints for table `jaminan`
--
ALTER TABLE `jaminan`
  ADD CONSTRAINT `jaminan_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_pengguna`) ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_pengguna`) ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_3` FOREIGN KEY (`id_reservasi`) REFERENCES `reservasi` (`id_reservasi`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `petugas`
--
ALTER TABLE `petugas`
  ADD CONSTRAINT `petugas_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reservasi`
--
ALTER TABLE `reservasi`
  ADD CONSTRAINT `reservasi_ibfk_1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_pengguna`) ON UPDATE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON UPDATE CASCADE,
  ADD CONSTRAINT `reservasi_ibfk_3` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_pengguna`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
