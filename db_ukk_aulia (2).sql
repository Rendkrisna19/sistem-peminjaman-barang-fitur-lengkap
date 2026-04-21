-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 08, 2026 at 06:44 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_ukk_aulia`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `get_notifikasi_user` (IN `p_id_user` INT, IN `p_limit` INT, IN `p_offset` INT)   BEGIN
    SELECT 
        n.*,
        u.nama as nama_user,
        CASE 
            WHEN n.tipe = 'peminjaman' AND n.id_referensi IS NOT NULL THEN
                (SELECT tanggal_pinjam FROM peminjaman WHERE id_peminjaman = n.id_referensi)
            WHEN n.tipe = 'pengembalian' AND n.id_referensi IS NOT NULL THEN
                (SELECT tanggal_dikembalikan FROM pengembalian WHERE id_pengembalian = n.id_referensi)
            ELSE NULL
        END as tanggal_terkait
    FROM notifikasi n
    JOIN users u ON n.id_user = u.id_user
    WHERE n.id_user = p_id_user
    ORDER BY n.created_at DESC
    LIMIT p_limit OFFSET p_offset;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `hitung_denda` (IN `p_id` INT, IN `p_tgl` DATE)   BEGIN
    DECLARE telat INT;
    DECLARE total_denda INT;

    SELECT DATEDIFF(p_tgl, tanggal_kembali)
    INTO telat
    FROM peminjaman WHERE id_peminjaman = p_id;

    IF telat > 0 THEN
        SET total_denda = telat * 5000;
    ELSE
        SET total_denda = 0;
    END IF;

    INSERT INTO pengembalian(id_peminjaman, tanggal_dikembalikan, denda)
    VALUES (p_id, p_tgl, total_denda);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `hitung_denda_kerusakan` (IN `p_id_peminjaman` INT, IN `p_kondisi` VARCHAR(20), OUT `p_total_denda` INT)   BEGIN
    DECLARE v_harga_alat INT;
    DECLARE v_jumlah INT;
    DECLARE v_denda_item INT;
    DECLARE done INT DEFAULT 0;
    DECLARE cur CURSOR FOR 
        SELECT a.harga_beli, dp.jumlah
        FROM detail_peminjaman dp
        JOIN alat a ON dp.id_alat = a.id_alat
        WHERE dp.id_peminjaman = p_id_peminjaman;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;
    
    SET p_total_denda = 0;
    
    -- Hitung denda berdasarkan kondisi
    IF p_kondisi = 'rusak_ringan' THEN
        -- Denda 25% dari harga alat
        OPEN cur;
        read_loop: LOOP
            FETCH cur INTO v_harga_alat, v_jumlah;
            IF done THEN
                LEAVE read_loop;
            END IF;
            SET v_denda_item = (v_harga_alat * 0.25) * v_jumlah;
            SET p_total_denda = p_total_denda + v_denda_item;
        END LOOP;
        CLOSE cur;
        
    ELSEIF p_kondisi = 'rusak_berat' THEN
        -- Denda 70% dari harga alat
        OPEN cur;
        read_loop: LOOP
            FETCH cur INTO v_harga_alat, v_jumlah;
            IF done THEN
                LEAVE read_loop;
            END IF;
            SET v_denda_item = (v_harga_alat * 0.7) * v_jumlah;
            SET p_total_denda = p_total_denda + v_denda_item;
        END LOOP;
        CLOSE cur;
        
    ELSEIF p_kondisi = 'hilang' THEN
        -- Denda 100% dari harga alat
        OPEN cur;
        read_loop: LOOP
            FETCH cur INTO v_harga_alat, v_jumlah;
            IF done THEN
                LEAVE read_loop;
            END IF;
            SET v_denda_item = v_harga_alat * v_jumlah;
            SET p_total_denda = p_total_denda + v_denda_item;
        END LOOP;
        CLOSE cur;
        
    ELSE -- kondisi 'baik'
        SET p_total_denda = 0;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `hitung_notifikasi_belum_dibaca` (IN `p_id_user` INT, OUT `p_total` INT)   BEGIN
    SELECT COUNT(*) INTO p_total
    FROM notifikasi
    WHERE id_user = p_id_user 
    AND is_dibaca = 0;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `kembalikan_alat_dengan_kondisi` (IN `p_id_peminjaman` INT, IN `p_tanggal_dikembalikan` DATE, IN `p_kondisi_alat` TEXT)   BEGIN
    DECLARE v_done INT DEFAULT 0;
    DECLARE v_alat_id INT;
    DECLARE v_kondisi VARCHAR(10);
    DECLARE v_temp TEXT;
    
    -- Buat pengembalian utama
    INSERT INTO pengembalian (id_peminjaman, tanggal_dikembalikan)
    VALUES (p_id_peminjaman, p_tanggal_dikembalikan);
    
    SET @last_id = LAST_INSERT_ID();
    
    -- Parse kondisi alat (format: '1:Baik,2:Rusak')
    SET v_temp = p_kondisi_alat;
    
    WHILE LENGTH(v_temp) > 0 DO
        SET @pair = SUBSTRING_INDEX(v_temp, ',', 1);
        SET v_alat_id = SUBSTRING_INDEX(@pair, ':', 1);
        SET v_kondisi = SUBSTRING_INDEX(@pair, ':', -1);
        
        -- Update kondisi di detail_peminjaman
        UPDATE detail_peminjaman
        SET kondisi_kembali = v_kondisi
        WHERE id_peminjaman = p_id_peminjaman
        AND id_alat = v_alat_id;
        
        -- Tambah stok hanya jika kondisi baik
        IF v_kondisi = 'Baik' THEN
            UPDATE alat a
            JOIN detail_peminjaman dp ON a.id_alat = dp.id_alat
            SET a.stok = a.stok + dp.jumlah
            WHERE dp.id_peminjaman = p_id_peminjaman
            AND dp.id_alat = v_alat_id;
        END IF;
        
        -- Catat log
        INSERT INTO log_aktivitas (id_user, aktivitas)
        SELECT id_user,
               CONCAT('Alat #', v_alat_id, ' dikembalikan - Kondisi: ', v_kondisi)
        FROM peminjaman 
        WHERE id_peminjaman = p_id_peminjaman;
        
        -- Hapus yang sudah diproses
        IF LENGTH(v_temp) = LENGTH(@pair) THEN
            SET v_temp = '';
        ELSE
            SET v_temp = SUBSTRING(v_temp, LENGTH(@pair) + 2);
        END IF;
    END WHILE;
    
    -- Update status peminjaman
    UPDATE peminjaman 
    SET status = 'selesai'
    WHERE id_peminjaman = p_id_peminjaman;
    
    -- Hitung denda
    CALL hitung_denda(p_id_peminjaman, p_tanggal_dikembalikan);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `tandai_notifikasi_dibaca` (IN `p_id_notifikasi` INT, IN `p_id_user` INT)   BEGIN
    UPDATE notifikasi 
    SET is_dibaca = 1
    WHERE id_notifikasi = p_id_notifikasi 
    AND id_user = p_id_user;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `alat`
--

CREATE TABLE `alat` (
  `id_alat` int NOT NULL,
  `id_kategori` int DEFAULT NULL,
  `nama_alat` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `stok` int DEFAULT NULL,
  `stok_rusak_ringan` int NOT NULL,
  `stok_rusak_berat` int NOT NULL,
  `stok_hilang` int NOT NULL,
  `kondisi` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga_beli` int NOT NULL,
  `foto_alat` varchar(300) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alat`
--

INSERT INTO `alat` (`id_alat`, `id_kategori`, `nama_alat`, `deskripsi`, `stok`, `stok_rusak_ringan`, `stok_rusak_berat`, `stok_hilang`, `kondisi`, `harga_beli`, `foto_alat`) VALUES
(1, 1, 'Laptop', NULL, 9, 0, 0, 0, 'baik', 5000000, '1775630617_586c77726719f51c5fa8.jpeg'),
(2, 1, 'Monitor External', NULL, 5, 0, 0, 0, 'baik', 1000000, '1775630629_85d9695673283f273309.jpeg'),
(3, 2, 'Router Wi-Fi', NULL, 9, 0, 0, 0, 'baik', 150000, '1775630641_2e94a3402d989a24850c.jpeg'),
(5, 1, 'Komputer', NULL, 1, 0, 0, 0, 'baik', 12000000, '1775630605_20e12d2da529e66ab636.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `detail_peminjaman`
--

CREATE TABLE `detail_peminjaman` (
  `id_detail` int NOT NULL,
  `id_peminjaman` int NOT NULL,
  `id_alat` int NOT NULL,
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_peminjaman`
--

INSERT INTO `detail_peminjaman` (`id_detail`, `id_peminjaman`, `id_alat`, `jumlah`) VALUES
(15, 13, 1, 1),
(16, 14, 1, 1),
(24, 15, 1, 1),
(25, 16, 1, 1),
(26, 17, 1, 1),
(27, 18, 1, 1);

--
-- Triggers `detail_peminjaman`
--
DELIMITER $$
CREATE TRIGGER `trg_cek_stok_sebelum_pinjam` BEFORE INSERT ON `detail_peminjaman` FOR EACH ROW BEGIN
    DECLARE v_stok_sekarang INT;
    DECLARE v_jumlah_pinjam INT DEFAULT 0;
    
    -- Cek stok alat saat ini
    SELECT stok INTO v_stok_sekarang
    FROM alat 
    WHERE id_alat = NEW.id_alat;
    
    -- Hitung total yang sedang dipinjam (status 'disetujui' atau 'dipinjam')
    SELECT COALESCE(SUM(dp.jumlah), 0) INTO v_jumlah_pinjam
    FROM detail_peminjaman dp
    JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman
    WHERE dp.id_alat = NEW.id_alat
    AND p.status IN ('disetujui', 'dipinjam');
    
    -- Jika stok tidak cukup, batalkan insert
    IF (v_stok_sekarang - v_jumlah_pinjam) < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok alat tidak mencukupi untuk peminjaman ini';
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_update_stok_detail` AFTER UPDATE ON `detail_peminjaman` FOR EACH ROW BEGIN
    DECLARE v_status_peminjaman VARCHAR(20);
    
    -- Cek status peminjaman
    SELECT status INTO v_status_peminjaman
    FROM peminjaman
    WHERE id_peminjaman = NEW.id_peminjaman;
    
    -- Jika peminjaman aktif (disetujui/dipinjam), update stok
    IF v_status_peminjaman IN ('disetujui', 'dipinjam') THEN
        -- Kembalikan stok lama
        UPDATE alat 
        SET stok = stok + OLD.jumlah
        WHERE id_alat = OLD.id_alat;
        
        -- Kurangi stok baru
        UPDATE alat 
        SET stok = stok - NEW.jumlah
        WHERE id_alat = NEW.id_alat;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pengembalian`
--

CREATE TABLE `detail_pengembalian` (
  `id_detail_pengembalian` int NOT NULL,
  `id_pengembalian` int NOT NULL,
  `id_alat` int NOT NULL,
  `jumlah` int NOT NULL,
  `kondisi_baik` int NOT NULL,
  `kondisi_rusak_ringan` int NOT NULL,
  `kondisi_rusak_berat` int NOT NULL,
  `kondisi_hilang` int NOT NULL,
  `denda_kerusakan` int NOT NULL DEFAULT '0',
  `detail_unit` text COLLATE utf8mb4_general_ci,
  `status_pengembalian` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'selesai',
  `keterangan` text COLLATE utf8mb4_general_ci,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pengembalian`
--

INSERT INTO `detail_pengembalian` (`id_detail_pengembalian`, `id_pengembalian`, `id_alat`, `jumlah`, `kondisi_baik`, `kondisi_rusak_ringan`, `kondisi_rusak_berat`, `kondisi_hilang`, `denda_kerusakan`, `detail_unit`, `status_pengembalian`, `keterangan`, `updated_at`) VALUES
(13, 12, 1, 1, 1, 0, 0, 0, 0, NULL, 'selesai', '', '2026-04-07 22:06:32'),
(14, 13, 1, 1, 1, 0, 0, 0, 0, NULL, 'selesai', '', '2026-04-07 22:21:04'),
(15, 14, 1, 1, 1, 0, 0, 0, 0, NULL, 'selesai', '', '2026-04-08 10:16:50'),
(16, 15, 1, 1, 1, 0, 0, 0, 0, NULL, 'selesai', '', '2026-04-08 10:16:55'),
(17, 16, 1, 1, 1, 0, 0, 0, 0, NULL, 'selesai', '', '2026-04-08 10:21:47');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Elektronika'),
(2, 'Jaringan'),
(3, 'Perkakas');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `aktivitas` text COLLATE utf8mb4_general_ci,
  `waktu` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu`) VALUES
(1, 1, 'Login ke sistem', '2026-04-05 09:07:50'),
(2, 1, 'Menambah user baru: aditya', '2026-04-05 09:14:05'),
(3, 1, 'Mengedit user: aditya', '2026-04-05 09:50:58'),
(4, 1, 'Mengedit user: Niha Agustina', '2026-04-05 09:52:13'),
(5, 1, 'Menambah user baru: Ditniaa', '2026-04-05 09:54:23'),
(6, 1, 'Logout dari sistem', '2026-04-05 10:07:54'),
(7, 1, 'Login ke sistem', '2026-04-05 10:08:41'),
(8, 1, 'Logout dari sistem', '2026-04-05 10:08:44'),
(9, 1, 'Login ke sistem', '2026-04-05 10:21:34'),
(10, 1, 'Login ke sistem', '2026-04-05 13:37:38'),
(11, 1, 'Mengedit user: Niha Agustina', '2026-04-05 13:52:45'),
(12, 1, 'Menambah kategori baru: Elektronika', '2026-04-05 14:23:34'),
(13, 1, 'Menambah alat baru: Laptop', '2026-04-05 14:24:56'),
(14, 1, 'Mengedit alat: Laptop', '2026-04-05 14:25:19'),
(15, 1, 'Menambah alat baru: Monitor External', '2026-04-05 14:27:12'),
(16, 1, 'Menambah kategori baru: Jaringan', '2026-04-05 14:28:57'),
(17, 1, 'Menambah alat baru: Router Wi-Fi', '2026-04-05 14:32:07'),
(18, 1, 'Menambah alat baru: Keyboard', '2026-04-05 14:35:33'),
(19, 1, 'Mengedit alat: Router Wi-Fi', '2026-04-05 14:38:45'),
(20, 1, 'Mengupdate stok alat Router Wi-Fi: dikurangi 2 unit', '2026-04-05 14:39:23'),
(21, 1, 'Mengedit user: aditya', '2026-04-05 14:45:36'),
(22, 1, 'Logout dari sistem', '2026-04-05 14:45:41'),
(23, 2, 'Login ke sistem', '2026-04-05 14:45:54'),
(24, 2, 'Logout dari sistem', '2026-04-05 14:46:18'),
(25, 1, 'Login ke sistem', '2026-04-05 14:46:36'),
(26, 1, 'Login ke sistem', '2026-04-05 18:59:29'),
(27, 1, 'Mengedit alat: Router Wi-Fi', '2026-04-05 19:16:10'),
(28, 1, 'Menambah user baru: Aries', '2026-04-05 19:42:04'),
(29, 1, 'Mengupdate stok alat Keyboard: ditambah 5 unit', '2026-04-05 20:05:29'),
(30, 1, 'Mengedit alat: Keyboard', '2026-04-05 20:18:16'),
(31, 1, 'Logout dari sistem', '2026-04-05 21:02:44'),
(32, 4, 'Login ke sistem', '2026-04-05 21:02:55'),
(33, 1, 'Login ke sistem', '2026-04-05 21:07:17'),
(34, 1, 'Mengedit user: aditya', '2026-04-05 21:08:05'),
(35, 1, 'Logout dari sistem', '2026-04-05 21:08:09'),
(36, 2, 'Login ke sistem', '2026-04-05 21:08:17'),
(37, 4, 'Peminjaman #1 disetujui - stok alat dikurangi', '2026-04-05 21:08:27'),
(38, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 1', '2026-04-05 21:08:27'),
(39, 2, 'Logout dari sistem', '2026-04-05 21:08:32'),
(40, 1, 'Login ke sistem', '2026-04-05 21:08:41'),
(41, 1, 'Memproses peminjaman ID: 1', '2026-04-05 21:08:52'),
(42, 1, 'Logout dari sistem', '2026-04-05 21:43:35'),
(43, 2, 'Login ke sistem', '2026-04-05 21:43:53'),
(44, 2, 'Logout dari sistem', '2026-04-05 21:49:33'),
(45, 4, 'Login ke sistem', '2026-04-05 21:49:47'),
(46, 2, 'Login ke sistem', '2026-04-05 21:50:48'),
(47, 2, 'Pengembalian #1 - Peminjaman #1 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-05 21:51:51'),
(48, 2, 'Logout dari sistem', '2026-04-05 21:56:53'),
(49, 4, 'Login ke sistem', '2026-04-05 21:57:03'),
(50, 1, 'Login ke sistem', '2026-04-05 22:04:00'),
(51, 1, 'Logout dari sistem', '2026-04-05 22:05:16'),
(52, 2, 'Login ke sistem', '2026-04-05 22:05:40'),
(53, 2, 'Logout dari sistem', '2026-04-05 22:05:46'),
(54, 4, 'Login ke sistem', '2026-04-05 22:05:56'),
(55, 1, 'Login ke sistem', '2026-04-05 22:11:56'),
(56, 1, 'Logout dari sistem', '2026-04-05 23:48:05'),
(57, 2, 'Login ke sistem', '2026-04-05 23:48:17'),
(58, 2, 'Logout dari sistem', '2026-04-05 23:48:26'),
(59, 4, 'Login ke sistem', '2026-04-05 23:48:57'),
(60, 1, 'Login ke sistem', '2026-04-06 02:12:02'),
(61, 1, 'Logout dari sistem', '2026-04-06 02:12:18'),
(62, 2, 'Login ke sistem', '2026-04-06 02:12:28'),
(63, 4, 'Peminjaman #2 disetujui - stok alat dikurangi', '2026-04-06 02:12:35'),
(64, 2, 'Menyetujui peminjaman ID: 2', '2026-04-06 02:12:35'),
(65, 2, 'Logout dari sistem', '2026-04-06 02:17:17'),
(66, 4, 'Login ke sistem', '2026-04-06 02:17:25'),
(67, 2, 'Login ke sistem', '2026-04-06 02:40:48'),
(68, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 2', '2026-04-06 02:41:10'),
(69, 2, 'Logout dari sistem', '2026-04-06 02:41:52'),
(70, 4, 'Login ke sistem', '2026-04-06 02:42:05'),
(71, 2, 'Login ke sistem', '2026-04-06 02:43:30'),
(72, 2, 'Logout dari sistem', '2026-04-06 02:44:42'),
(73, 1, 'Login ke sistem', '2026-04-06 02:44:54'),
(74, 1, 'Menambahkan pengembalian #2 untuk peminjaman #2', '2026-04-06 02:46:04'),
(75, 1, 'Logout dari sistem', '2026-04-06 02:49:04'),
(76, 4, 'Login ke sistem', '2026-04-06 02:49:24'),
(77, 2, 'Login ke sistem', '2026-04-06 02:57:40'),
(78, 2, 'Logout dari sistem', '2026-04-06 02:57:50'),
(79, 4, 'Login ke sistem', '2026-04-06 03:06:42'),
(80, 2, 'Login ke sistem', '2026-04-06 03:09:29'),
(81, 4, 'Peminjaman #4 disetujui - stok alat dikurangi', '2026-04-06 03:09:38'),
(82, 2, 'Menyetujui peminjaman ID: 4', '2026-04-06 03:09:38'),
(83, 2, 'Logout dari sistem', '2026-04-06 03:09:44'),
(84, 4, 'Login ke sistem', '2026-04-06 03:09:53'),
(85, 2, 'Login ke sistem', '2026-04-06 03:10:29'),
(86, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 4', '2026-04-06 03:10:39'),
(87, 2, 'Logout dari sistem', '2026-04-06 03:10:45'),
(88, 4, 'Login ke sistem', '2026-04-06 03:10:53'),
(89, 2, 'Login ke sistem', '2026-04-06 03:11:32'),
(90, 2, 'Pengembalian #3 - Peminjaman #4 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-06 03:11:50'),
(91, 2, 'Logout dari sistem', '2026-04-06 03:11:56'),
(92, 4, 'Login ke sistem', '2026-04-06 03:12:05'),
(93, 1, 'Login ke sistem', '2026-04-06 03:12:40'),
(94, 1, 'Logout dari sistem', '2026-04-06 03:12:59'),
(95, 1, 'Login ke sistem', '2026-04-06 03:24:40'),
(96, 1, 'Logout dari sistem', '2026-04-06 03:25:06'),
(97, 4, 'Login ke sistem', '2026-04-06 03:27:02'),
(98, 1, 'Login ke sistem', '2026-04-06 03:43:02'),
(99, 1, 'Mengedit user: Ditniaa', '2026-04-06 04:00:05'),
(100, 1, 'Logout dari sistem', '2026-04-06 04:00:12'),
(101, 3, 'Login ke sistem', '2026-04-06 04:00:29'),
(102, 2, 'Login ke sistem', '2026-04-06 04:01:33'),
(103, 3, 'Peminjaman #5 disetujui - stok alat dikurangi', '2026-04-06 04:01:45'),
(104, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 5', '2026-04-06 04:01:45'),
(105, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 5', '2026-04-06 04:01:56'),
(106, 2, 'Logout dari sistem', '2026-04-06 04:02:03'),
(107, 3, 'Login ke sistem', '2026-04-06 04:02:12'),
(108, 2, 'Login ke sistem', '2026-04-06 04:04:03'),
(109, 2, 'Pengembalian #4 - Peminjaman #5 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-06 04:04:20'),
(110, 2, 'Logout dari sistem', '2026-04-06 04:04:31'),
(111, 1, 'Login ke sistem', '2026-04-06 04:04:56'),
(112, 1, 'Logout dari sistem', '2026-04-06 05:22:05'),
(113, 2, 'Login ke sistem', '2026-04-06 05:22:29'),
(114, 2, 'Logout dari sistem', '2026-04-06 05:26:40'),
(115, 1, 'Login ke sistem', '2026-04-06 05:58:11'),
(116, 1, 'Logout dari sistem', '2026-04-06 06:51:51'),
(117, 1, 'Login ke sistem', '2026-04-06 06:52:09'),
(118, 1, 'Mengedit alat: Keyboard', '2026-04-06 06:53:04'),
(119, 1, 'Logout dari sistem', '2026-04-06 07:18:55'),
(120, 4, 'Login ke sistem', '2026-04-06 07:19:12'),
(121, 2, 'Login ke sistem', '2026-04-06 07:21:54'),
(122, 4, 'Peminjaman #6 disetujui - stok alat dikurangi', '2026-04-06 07:22:07'),
(123, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 6', '2026-04-06 07:22:07'),
(124, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 6', '2026-04-06 07:22:13'),
(125, 2, 'Logout dari sistem', '2026-04-06 07:22:17'),
(126, 1, 'Login ke sistem', '2026-04-06 07:22:28'),
(127, 1, 'Logout dari sistem', '2026-04-06 07:22:53'),
(128, 1, 'Login ke sistem', '2026-04-06 07:24:27'),
(129, 1, 'Login ke sistem', '2026-04-07 00:09:19'),
(130, 1, 'Login ke sistem', '2026-04-07 00:49:45'),
(131, 1, 'Menambah user baru: anis', '2026-04-07 00:54:15'),
(132, 1, 'Mengedit user: Aulia Destriani', '2026-04-07 01:03:02'),
(133, 1, 'Logout dari sistem', '2026-04-07 01:04:21'),
(134, 3, 'Login ke sistem', '2026-04-07 01:06:12'),
(135, 1, 'Login ke sistem', '2026-04-07 01:07:37'),
(136, 1, 'Logout dari sistem', '2026-04-07 01:13:49'),
(137, 5, 'Login ke sistem', '2026-04-07 01:14:04'),
(138, 3, 'Login ke sistem', '2026-04-07 01:17:52'),
(139, 2, 'Login ke sistem', '2026-04-07 01:22:27'),
(140, 3, 'Peminjaman #7 disetujui - stok alat dikurangi', '2026-04-07 01:23:08'),
(141, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 7', '2026-04-07 01:23:08'),
(142, 3, 'Peminjaman #8 disetujui - stok alat dikurangi', '2026-04-07 01:24:29'),
(143, 2, 'Menyetujui peminjaman ID: 8', '2026-04-07 01:24:29'),
(144, 2, 'Logout dari sistem', '2026-04-07 01:25:25'),
(145, 1, 'Login ke sistem', '2026-04-07 01:26:30'),
(146, 1, 'Menambah kategori baru: Perkakas', '2026-04-07 01:29:19'),
(147, 1, 'Logout dari sistem', '2026-04-07 01:30:48'),
(148, 5, 'Login ke sistem', '2026-04-07 01:31:06'),
(149, 1, 'Login ke sistem', '2026-04-07 02:14:42'),
(150, 1, 'Logout dari sistem', '2026-04-07 02:17:02'),
(151, 3, 'Login ke sistem', '2026-04-07 02:17:21'),
(152, 2, 'Login ke sistem', '2026-04-07 02:19:22'),
(153, 5, 'Peminjaman #9 disetujui - stok alat dikurangi', '2026-04-07 02:20:01'),
(154, 2, 'Menyetujui peminjaman ID: 9', '2026-04-07 02:20:01'),
(155, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 7', '2026-04-07 02:20:15'),
(156, 2, 'Logout dari sistem', '2026-04-07 02:20:48'),
(157, 5, 'Login ke sistem', '2026-04-07 02:21:15'),
(158, 1, 'Login ke sistem', '2026-04-07 02:42:22'),
(159, 1, 'Menambahkan pengembalian #5 untuk peminjaman #7', '2026-04-07 02:43:48'),
(160, 1, 'Logout dari sistem', '2026-04-07 02:45:46'),
(161, 2, 'Login ke sistem', '2026-04-07 02:46:16'),
(162, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 8', '2026-04-07 03:01:41'),
(163, 2, 'Logout dari sistem', '2026-04-07 03:03:16'),
(164, 3, 'Login ke sistem', '2026-04-07 03:03:43'),
(165, 2, 'Login ke sistem', '2026-04-07 03:08:09'),
(166, 3, 'Peminjaman #10 disetujui - stok alat dikurangi', '2026-04-07 03:13:54'),
(167, 2, 'Menyetujui peminjaman ID: 10', '2026-04-07 03:13:54'),
(168, 2, 'Logout dari sistem', '2026-04-07 03:14:46'),
(169, 2, 'Login ke sistem', '2026-04-07 03:15:48'),
(170, 2, 'Logout dari sistem', '2026-04-07 03:38:39'),
(171, 1, 'Login ke sistem', '2026-04-07 03:38:52'),
(172, 1, 'Menambahkan pengembalian #6 untuk peminjaman #6', '2026-04-07 03:45:07'),
(173, 1, 'Menambahkan pengembalian #7 untuk peminjaman #8', '2026-04-07 03:46:12'),
(174, 1, 'Mengedit peminjaman ID: 2', '2026-04-07 03:47:37'),
(175, 1, 'Memproses peminjaman ID: 9', '2026-04-07 03:56:36'),
(176, 1, 'Logout dari sistem', '2026-04-07 04:05:46'),
(177, 2, 'Login ke sistem', '2026-04-07 04:05:56'),
(178, 2, 'Logout dari sistem', '2026-04-07 04:11:40'),
(179, 1, 'Login ke sistem', '2026-04-07 04:14:33'),
(180, 1, 'Logout dari sistem', '2026-04-07 04:34:35'),
(181, 1, 'Login ke sistem', '2026-04-07 13:54:50'),
(182, 1, 'Menambahkan pengembalian #8 untuk peminjaman #9', '2026-04-07 14:13:31'),
(183, 3, 'Peminjaman #7 disetujui - stok alat dikurangi', '2026-04-07 14:13:40'),
(184, 1, 'Menghapus data pengembalian ID: 5', '2026-04-07 14:13:40'),
(185, 1, 'Logout dari sistem', '2026-04-07 14:15:34'),
(186, 2, 'Login ke sistem', '2026-04-07 14:15:46'),
(187, 2, 'Logout dari sistem', '2026-04-07 14:16:10'),
(188, 4, 'Login ke sistem', '2026-04-07 14:16:20'),
(189, 1, 'Login ke sistem', '2026-04-07 14:17:17'),
(190, 4, 'Peminjaman #11 disetujui - stok alat dikurangi', '2026-04-07 14:17:48'),
(191, 1, 'Menyetujui peminjaman ID: 11', '2026-04-07 14:17:48'),
(192, 1, 'Menambahkan pengembalian #9 untuk peminjaman #7', '2026-04-07 14:18:18'),
(193, 1, 'Logout dari sistem', '2026-04-07 14:18:40'),
(194, 3, 'Login ke sistem', '2026-04-07 14:19:18'),
(195, 1, 'Login ke sistem', '2026-04-07 14:23:02'),
(196, 3, 'Peminjaman #12 disetujui - stok alat dikurangi', '2026-04-07 14:23:40'),
(197, 1, 'Menyetujui peminjaman ID: 12', '2026-04-07 14:23:40'),
(198, 1, 'Memproses peminjaman ID: 12', '2026-04-07 14:23:46'),
(199, 1, 'Memproses peminjaman ID: 11', '2026-04-07 14:23:50'),
(200, 1, 'Logout dari sistem', '2026-04-07 14:24:20'),
(201, 2, 'Login ke sistem', '2026-04-07 14:24:34'),
(202, 1, 'Login ke sistem', '2026-04-07 14:25:36'),
(203, 1, 'Menambahkan pengembalian #10 untuk peminjaman #12', '2026-04-07 14:25:47'),
(204, 1, 'Menambahkan pengembalian #11 untuk peminjaman #11', '2026-04-07 14:25:53'),
(205, 1, 'Menghapus alat: Keyboard', '2026-04-07 14:28:02'),
(206, 1, 'Logout dari sistem', '2026-04-07 14:33:28'),
(207, 3, 'Login ke sistem', '2026-04-07 14:34:09'),
(208, 3, 'Peminjaman #13 disetujui - stok alat dikurangi', '2026-04-07 14:34:48'),
(209, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 13', '2026-04-07 14:34:48'),
(210, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 13', '2026-04-07 14:34:55'),
(211, 1, 'Login ke sistem', '2026-04-07 14:43:54'),
(212, 2, 'Pengembalian #12 - Peminjaman #13 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-07 15:06:32'),
(213, 2, 'Logout dari sistem', '2026-04-07 15:14:03'),
(214, 3, 'Login ke sistem', '2026-04-07 15:14:12'),
(215, 3, 'Peminjaman #14 disetujui - stok alat dikurangi', '2026-04-07 15:14:36'),
(216, 1, 'Menyetujui peminjaman ID: 14', '2026-04-07 15:14:36'),
(217, 1, 'Memproses peminjaman ID: 14', '2026-04-07 15:14:39'),
(218, 2, 'Login ke sistem', '2026-04-07 15:15:00'),
(219, 1, 'Logout dari sistem', '2026-04-07 15:15:19'),
(220, 3, 'Login ke sistem', '2026-04-07 15:15:24'),
(221, 2, 'Pengembalian #13 - Peminjaman #14 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-07 15:21:04'),
(222, 1, 'Login ke sistem', '2026-04-07 15:29:10'),
(223, 1, 'Mengedit user: Amanda Jeksa', '2026-04-07 15:34:21'),
(224, 2, 'Logout dari sistem', '2026-04-07 15:35:17'),
(225, 2, 'Login ke sistem', '2026-04-07 15:35:38'),
(226, 2, 'Logout dari sistem', '2026-04-07 15:41:19'),
(227, 1, 'Logout dari sistem', '2026-04-07 15:53:06'),
(228, 4, 'Login ke sistem', '2026-04-07 15:53:21'),
(229, 4, 'Login ke sistem', '2026-04-08 02:33:59'),
(230, 3, 'Login ke sistem', '2026-04-08 02:34:34'),
(231, 2, 'Login ke sistem', '2026-04-08 02:35:46'),
(232, 4, 'Peminjaman #15 disetujui - stok alat dikurangi', '2026-04-08 03:07:56'),
(233, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 15', '2026-04-08 03:07:56'),
(234, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 15', '2026-04-08 03:08:04'),
(235, 4, 'Peminjaman #16 disetujui - stok alat dikurangi', '2026-04-08 03:09:08'),
(236, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 16', '2026-04-08 03:09:08'),
(237, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 16', '2026-04-08 03:09:15'),
(238, 2, 'Pengembalian #14 - Peminjaman #15 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-08 03:16:50'),
(239, 2, 'Pengembalian #15 - Peminjaman #16 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-08 03:16:55'),
(240, 2, 'REJECT_LOAN: Menolak peminjaman ID: 17', '2026-04-08 03:18:37'),
(241, 4, 'Peminjaman #18 disetujui - stok alat dikurangi', '2026-04-08 03:20:21'),
(242, 2, 'MENYETUJUI_PEMINJAMAN: Menyetujui peminjaman ID: 18', '2026-04-08 03:20:21'),
(243, 2, 'PROCESS_LOAN: Memproses peminjaman ID: 18', '2026-04-08 03:20:43'),
(244, 2, 'Pengembalian #16 - Peminjaman #18 | Terlambat: 0 hari (Denda: Rp0) | Denda Kerusakan: Rp0 | Total Denda: Rp0', '2026-04-08 03:21:47'),
(245, 1, 'Login ke sistem', '2026-04-08 06:33:20'),
(246, 1, 'Menambah alat baru: Komputer', '2026-04-08 06:43:25'),
(247, 1, 'Mengedit alat: Laptop', '2026-04-08 06:43:37'),
(248, 1, 'Mengedit alat: Monitor External', '2026-04-08 06:43:49'),
(249, 1, 'Mengedit alat: Router Wi-Fi', '2026-04-08 06:44:01'),
(250, 1, 'Logout dari sistem', '2026-04-08 06:44:12'),
(251, 3, 'Login ke sistem', '2026-04-08 06:44:17'),
(252, 3, 'Login ke sistem', '2026-04-08 06:44:18');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int NOT NULL,
  `id_user` int NOT NULL,
  `judul` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `isi` text COLLATE utf8mb4_general_ci NOT NULL,
  `tipe` enum('info','peminjaman','pengembalian','denda','peringatan') COLLATE utf8mb4_general_ci DEFAULT 'info',
  `id_referensi` int DEFAULT NULL COMMENT 'ID referensi (id_peminjaman, id_pengembalian, dll)',
  `is_dibaca` tinyint(1) DEFAULT '0' COMMENT '0=belum dibaca, 1=sudah dibaca',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notifikasi`, `id_user`, `judul`, `isi`, `tipe`, `id_referensi`, `is_dibaca`, `created_at`, `updated_at`) VALUES
(1, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 sedang menunggu persetujuan.', 'peminjaman', 1, 1, '2026-04-05 21:06:20', '2026-04-05 21:50:11'),
(2, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 1, 1, '2026-04-05 21:08:27', '2026-04-05 21:50:11'),
(3, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 13-04-2026.', 'peminjaman', 1, 1, '2026-04-05 21:08:52', '2026-04-05 21:50:11'),
(4, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 06-04-2026.', 'pengembalian', 1, 1, '2026-04-05 21:51:51', '2026-04-05 21:59:57'),
(5, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 1, 1, '2026-04-05 21:51:51', '2026-04-05 21:59:54'),
(6, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 2, 1, '2026-04-06 01:40:38', '2026-04-06 02:07:35'),
(7, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 2, 1, '2026-04-06 02:12:35', '2026-04-06 02:17:34'),
(8, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 2, 1, '2026-04-06 02:41:10', '2026-04-06 02:42:26'),
(9, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 06-04-2026.', 'pengembalian', 2, 1, '2026-04-06 02:46:04', '2026-04-06 02:49:40'),
(10, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 2, 1, '2026-04-06 02:46:04', '2026-04-06 02:49:47'),
(11, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 sedang menunggu persetujuan.', 'peminjaman', 3, 1, '2026-04-06 02:50:22', '2026-04-06 03:06:56'),
(12, 4, 'Peminjaman Ditolak', 'Maaf, pengajuan peminjaman alat Anda dengan tanggal pinjam 06-04-2026 telah DITOLAK. Keterangan: praktikum', 'peminjaman', 3, 1, '2026-04-06 02:50:51', '2026-04-06 03:06:56'),
(13, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 sedang menunggu persetujuan.', 'peminjaman', 4, 1, '2026-04-06 03:09:06', '2026-04-06 03:10:02'),
(14, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 4, 1, '2026-04-06 03:09:38', '2026-04-06 03:10:02'),
(15, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 13-04-2026.', 'peminjaman', 4, 1, '2026-04-06 03:10:39', '2026-04-06 03:12:13'),
(16, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 06-04-2026.', 'pengembalian', 3, 1, '2026-04-06 03:11:50', '2026-04-06 03:12:13'),
(17, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 4, 1, '2026-04-06 03:11:50', '2026-04-06 03:12:13'),
(18, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 5, 1, '2026-04-06 04:01:07', '2026-04-06 04:02:52'),
(19, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 5, 1, '2026-04-06 04:01:45', '2026-04-06 04:02:36'),
(20, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 5, 1, '2026-04-06 04:01:56', '2026-04-06 04:02:22'),
(21, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 06-04-2026.', 'pengembalian', 4, 1, '2026-04-06 04:04:20', '2026-04-07 02:18:48'),
(22, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 5, 0, '2026-04-06 04:04:20', '2026-04-06 04:04:20'),
(23, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 sedang menunggu persetujuan.', 'peminjaman', 6, 0, '2026-04-06 07:21:20', '2026-04-06 07:21:20'),
(24, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 06-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 6, 0, '2026-04-06 07:22:07', '2026-04-06 07:22:07'),
(25, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 13-04-2026.', 'peminjaman', 6, 0, '2026-04-06 07:22:13', '2026-04-06 07:22:13'),
(26, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 7, 0, '2026-04-07 01:19:16', '2026-04-07 01:19:16'),
(27, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 8, 1, '2026-04-07 01:20:26', '2026-04-07 02:18:21'),
(28, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 7, 1, '2026-04-07 01:23:08', '2026-04-07 02:18:32'),
(29, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 8, 0, '2026-04-07 01:24:29', '2026-04-07 01:24:29'),
(30, 5, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 9, 1, '2026-04-07 01:43:26', '2026-04-07 01:57:12'),
(31, 5, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 9, 1, '2026-04-07 02:20:01', '2026-04-07 02:21:28'),
(32, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 7, 0, '2026-04-07 02:20:15', '2026-04-07 02:20:15'),
(33, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 5, 1, '2026-04-07 02:43:48', '2026-04-07 03:06:10'),
(34, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 7, 0, '2026-04-07 02:43:48', '2026-04-07 02:43:48'),
(35, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 8, 0, '2026-04-07 03:01:41', '2026-04-07 03:01:41'),
(36, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 10, 0, '2026-04-07 03:04:31', '2026-04-07 03:04:31'),
(37, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 10, 0, '2026-04-07 03:13:54', '2026-04-07 03:13:54'),
(38, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 6, 0, '2026-04-07 03:45:07', '2026-04-07 03:45:07'),
(39, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 6, 0, '2026-04-07 03:45:07', '2026-04-07 03:45:07'),
(40, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 7, 0, '2026-04-07 03:46:12', '2026-04-07 03:46:12'),
(41, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 8, 0, '2026-04-07 03:46:12', '2026-04-07 03:46:12'),
(42, 5, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 9, 0, '2026-04-07 03:56:35', '2026-04-07 03:56:35'),
(43, 5, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 8, 0, '2026-04-07 14:13:31', '2026-04-07 14:13:31'),
(44, 5, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 9, 0, '2026-04-07 14:13:31', '2026-04-07 14:13:31'),
(45, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 7, 0, '2026-04-07 14:13:40', '2026-04-07 14:13:40'),
(46, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 11, 0, '2026-04-07 14:16:50', '2026-04-07 14:16:50'),
(47, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 11, 0, '2026-04-07 14:17:48', '2026-04-07 14:17:48'),
(48, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 9, 0, '2026-04-07 14:18:18', '2026-04-07 14:18:18'),
(49, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 7, 0, '2026-04-07 14:18:18', '2026-04-07 14:18:18'),
(50, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 12, 0, '2026-04-07 14:22:48', '2026-04-07 14:22:48'),
(51, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 12, 0, '2026-04-07 14:23:40', '2026-04-07 14:23:40'),
(52, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 12, 0, '2026-04-07 14:23:46', '2026-04-07 14:23:46'),
(53, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 11, 0, '2026-04-07 14:23:50', '2026-04-07 14:23:50'),
(54, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 10, 0, '2026-04-07 14:25:47', '2026-04-07 14:25:47'),
(55, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 12, 0, '2026-04-07 14:25:47', '2026-04-07 14:25:47'),
(56, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 11, 0, '2026-04-07 14:25:53', '2026-04-07 14:25:53'),
(57, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 11, 0, '2026-04-07 14:25:53', '2026-04-07 14:25:53'),
(58, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 13, 0, '2026-04-07 14:34:28', '2026-04-07 14:34:28'),
(59, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 13, 0, '2026-04-07 14:34:48', '2026-04-07 14:34:48'),
(60, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 13, 0, '2026-04-07 14:34:55', '2026-04-07 14:34:55'),
(61, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 12, 0, '2026-04-07 15:06:31', '2026-04-07 15:06:31'),
(62, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 13, 0, '2026-04-07 15:06:32', '2026-04-07 15:06:32'),
(63, 3, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 sedang menunggu persetujuan.', 'peminjaman', 14, 0, '2026-04-07 15:14:26', '2026-04-07 15:14:26'),
(64, 3, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 07-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 14, 0, '2026-04-07 15:14:36', '2026-04-07 15:14:36'),
(65, 3, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 14-04-2026.', 'peminjaman', 14, 0, '2026-04-07 15:14:39', '2026-04-07 15:14:39'),
(66, 3, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 07-04-2026.', 'pengembalian', 13, 0, '2026-04-07 15:21:04', '2026-04-07 15:21:04'),
(67, 3, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 14, 0, '2026-04-07 15:21:04', '2026-04-07 15:21:04'),
(68, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 sedang menunggu persetujuan.', 'peminjaman', 15, 0, '2026-04-08 02:36:40', '2026-04-08 02:36:40'),
(69, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 sedang menunggu persetujuan.', 'peminjaman', 16, 0, '2026-04-08 02:39:55', '2026-04-08 02:39:55'),
(70, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 15, 0, '2026-04-08 03:07:56', '2026-04-08 03:07:56'),
(71, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 15-04-2026.', 'peminjaman', 15, 0, '2026-04-08 03:08:04', '2026-04-08 03:08:04'),
(72, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 16, 0, '2026-04-08 03:09:08', '2026-04-08 03:09:08'),
(73, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 15-04-2026.', 'peminjaman', 16, 0, '2026-04-08 03:09:15', '2026-04-08 03:09:15'),
(74, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 08-04-2026.', 'pengembalian', 14, 0, '2026-04-08 03:16:50', '2026-04-08 03:16:50'),
(75, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 15, 0, '2026-04-08 03:16:50', '2026-04-08 03:16:50'),
(76, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 08-04-2026.', 'pengembalian', 15, 0, '2026-04-08 03:16:55', '2026-04-08 03:16:55'),
(77, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 16, 0, '2026-04-08 03:16:55', '2026-04-08 03:16:55'),
(78, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 sedang menunggu persetujuan.', 'peminjaman', 17, 0, '2026-04-08 03:17:14', '2026-04-08 03:17:14'),
(79, 4, 'Peminjaman Ditolak', 'Maaf, pengajuan peminjaman alat Anda dengan tanggal pinjam 08-04-2026 telah DITOLAK. Keterangan: ', 'peminjaman', 17, 0, '2026-04-08 03:18:37', '2026-04-08 03:18:37'),
(80, 4, 'Peminjaman Baru Diajukan', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 sedang menunggu persetujuan.', 'peminjaman', 18, 0, '2026-04-08 03:20:07', '2026-04-08 03:20:07'),
(81, 4, 'Peminjaman Disetujui', 'Peminjaman alat Anda dengan tanggal pinjam 08-04-2026 telah DISETUJUI. Silakan ambil alat sesuai jadwal.', 'peminjaman', 18, 0, '2026-04-08 03:20:21', '2026-04-08 03:20:21'),
(82, 4, 'Alat Sedang Dipinjam', 'Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: 15-04-2026.', 'peminjaman', 18, 0, '2026-04-08 03:20:43', '2026-04-08 03:20:43'),
(83, 4, 'Pengembalian Berhasil', 'Alat telah berhasil dikembalikan pada tanggal 08-04-2026.', 'pengembalian', 16, 0, '2026-04-08 03:21:47', '2026-04-08 03:21:47'),
(84, 4, 'Peminjaman Selesai', 'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.', 'peminjaman', 18, 0, '2026-04-08 03:21:47', '2026-04-08 03:21:47');

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_denda`
--

CREATE TABLE `pembayaran_denda` (
  `id_pembayaran` int NOT NULL,
  `id_pengembalian` int NOT NULL,
  `id_user` int NOT NULL,
  `jumlah_dibayar` int NOT NULL,
  `sisa_denda` int NOT NULL DEFAULT '0',
  `metode_pembayaran` enum('tunai','transfer','lainnya') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tunai',
  `keterangan` text COLLATE utf8mb4_general_ci,
  `status` enum('lunas','sebagian','belum_dibayar') COLLATE utf8mb4_general_ci DEFAULT 'lunas',
  `dibayar_oleh` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_general_ci,
  `status` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `id_user`, `tanggal_pinjam`, `tanggal_kembali`, `keterangan`, `status`, `created_at`) VALUES
(13, 3, '2026-04-07', '2026-04-14', 'efef', 'selesai', '2026-04-07 14:34:28'),
(14, 3, '2026-04-07', '2026-04-14', 'cscs', 'selesai', '2026-04-07 15:14:26'),
(15, 4, '2026-04-08', '2026-04-15', '', 'selesai', '2026-04-08 02:36:40'),
(16, 4, '2026-04-08', '2026-04-15', '', 'selesai', '2026-04-08 02:39:55'),
(17, 4, '2026-04-08', '2026-04-15', '', 'ditolak', '2026-04-08 03:17:14'),
(18, 4, '2026-04-08', '2026-04-15', '', 'selesai', '2026-04-08 03:20:07');

--
-- Triggers `peminjaman`
--
DELIMITER $$
CREATE TRIGGER `trg_kurangi_stok_setujui` AFTER UPDATE ON `peminjaman` FOR EACH ROW BEGIN
    -- Ketika status berubah menjadi 'disetujui' atau 'dipinjam'
    IF (NEW.status = 'disetujui' OR NEW.status = 'dipinjam') 
       AND OLD.status != NEW.status 
       AND OLD.status NOT IN ('disetujui', 'dipinjam') THEN
        
        -- Kurangi stok untuk semua alat dalam detail peminjaman
        UPDATE alat a
        JOIN detail_peminjaman dp ON a.id_alat = dp.id_alat
        SET a.stok = a.stok - dp.jumlah
        WHERE dp.id_peminjaman = NEW.id_peminjaman
        AND a.stok >= dp.jumlah; -- Pastikan stok cukup
        
        -- Catat aktivitas
        INSERT INTO log_aktivitas (id_user, aktivitas)
        VALUES (NEW.id_user, 
                CONCAT('Peminjaman #', NEW.id_peminjaman, 
                       ' disetujui - stok alat dikurangi'));
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_notifikasi_peminjaman_baru` AFTER INSERT ON `peminjaman` FOR EACH ROW BEGIN
    INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
    VALUES (
        NEW.id_user,
        'Peminjaman Baru Diajukan',
        CONCAT('Peminjaman alat Anda dengan tanggal pinjam ', 
               DATE_FORMAT(NEW.tanggal_pinjam, '%d-%m-%Y'), 
               ' sedang menunggu persetujuan.'),
        'peminjaman',
        NEW.id_peminjaman
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_notifikasi_peringatan_tenggat` AFTER UPDATE ON `peminjaman` FOR EACH ROW BEGIN
    -- Notifikasi H-1 sebelum tanggal kembali (jika masih dipinjam)
    IF NEW.status = 'dipinjam' AND 
       DATEDIFF(NEW.tanggal_kembali, CURDATE()) = 1 THEN
        INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
        VALUES (
            NEW.id_user,
            'Peringatan: Batas Waktu Pengembalian',
            CONCAT('Ingat! Besok (', DATE_FORMAT(NEW.tanggal_kembali, '%d-%m-%Y'), 
                   ') adalah batas waktu pengembalian alat. Harap segera kembalikan.'),
            'peringatan',
            NEW.id_peminjaman
        );
    END IF;
    
    -- Notifikasi jika terlambat
    IF NEW.status = 'dipinjam' AND 
       NEW.tanggal_kembali < CURDATE() THEN
        INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
        VALUES (
            NEW.id_user,
            'PERINGATAN: Terlambat Mengembalikan',
            CONCAT('Anda TELAT mengembalikan alat. Batas waktu: ', 
                   DATE_FORMAT(NEW.tanggal_kembali, '%d-%m-%Y'), 
                   '. Denda akan dikenakan sebesar Rp 5.000 per hari. Segera kembalikan alat!'),
            'peringatan',
            NEW.id_peminjaman
        );
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_notifikasi_status_peminjaman` AFTER UPDATE ON `peminjaman` FOR EACH ROW BEGIN
    -- Notifikasi hanya jika status berubah
    IF OLD.status != NEW.status THEN
        -- Notifikasi untuk peminjam
        IF NEW.status = 'disetujui' THEN
            INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
            VALUES (
                NEW.id_user,
                'Peminjaman Disetujui',
                CONCAT('Peminjaman alat Anda dengan tanggal pinjam ', 
                       DATE_FORMAT(NEW.tanggal_pinjam, '%d-%m-%Y'), 
                       ' telah DISETUJUI. Silakan ambil alat sesuai jadwal.'),
                'peminjaman',
                NEW.id_peminjaman
            );
        ELSEIF NEW.status = 'dipinjam' THEN
            INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
            VALUES (
                NEW.id_user,
                'Alat Sedang Dipinjam',
                CONCAT('Alat peminjaman Anda sedang dalam masa peminjaman. Harap kembalikan sebelum tanggal: ', 
                       DATE_FORMAT(NEW.tanggal_kembali, '%d-%m-%Y'), '.'),
                'peminjaman',
                NEW.id_peminjaman
            );
        ELSEIF NEW.status = 'ditolak' THEN
            INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
            VALUES (
                NEW.id_user,
                'Peminjaman Ditolak',
                CONCAT('Maaf, pengajuan peminjaman alat Anda dengan tanggal pinjam ', 
                       DATE_FORMAT(NEW.tanggal_pinjam, '%d-%m-%Y'), 
                       ' telah DITOLAK. Keterangan: ', COALESCE(NEW.keterangan, '-')),
                'peminjaman',
                NEW.id_peminjaman
            );
        ELSEIF NEW.status = 'selesai' THEN
            INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
            VALUES (
                NEW.id_user,
                'Peminjaman Selesai',
                'Proses peminjaman alat Anda telah selesai. Terima kasih telah menggunakan layanan kami.',
                'peminjaman',
                NEW.id_peminjaman
            );
        END IF;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int NOT NULL,
  `id_peminjaman` int DEFAULT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `denda_telat` int NOT NULL DEFAULT '0',
  `total_denda` int DEFAULT '0',
  `status_pembayaran` enum('lunas','sebagian','belum_dibayar') COLLATE utf8mb4_general_ci DEFAULT 'belum_dibayar',
  `keterangan` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id_pengembalian`, `id_peminjaman`, `tanggal_dikembalikan`, `denda_telat`, `total_denda`, `status_pembayaran`, `keterangan`, `created_at`) VALUES
(12, 13, '2026-04-07', 0, 0, 'belum_dibayar', '', '2026-04-07 15:06:31'),
(13, 14, '2026-04-07', 0, 0, 'belum_dibayar', '', '2026-04-07 15:21:04'),
(14, 15, '2026-04-08', 0, 0, 'belum_dibayar', '', '2026-04-08 03:16:50'),
(15, 16, '2026-04-08', 0, 0, 'belum_dibayar', '', '2026-04-08 03:16:55'),
(16, 18, '2026-04-08', 0, 0, 'belum_dibayar', '', '2026-04-08 03:21:47');

--
-- Triggers `pengembalian`
--
DELIMITER $$
CREATE TRIGGER `trg_notifikasi_pengembalian_denda` AFTER INSERT ON `pengembalian` FOR EACH ROW BEGIN
    DECLARE v_id_user INT;
    DECLARE v_nama_user VARCHAR(100);
    
    -- Ambil id_user dari peminjaman
    SELECT id_user INTO v_id_user
    FROM peminjaman 
    WHERE id_peminjaman = NEW.id_peminjaman;
    
    -- Notifikasi jika ada denda
    IF NEW.total_denda > 0 THEN
        INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
        VALUES (
            v_id_user,
            'Denda Pengembalian',
            CONCAT('Pengembalian alat Anda dikenakan denda sebesar Rp ', 
                   FORMAT(NEW.total_denda, 0), 
                   '. Silakan segera melakukan pembayaran denda.'),
            'denda',
            NEW.id_pengembalian
        );
    END IF;
    
    -- Notifikasi pengembalian berhasil
    INSERT INTO notifikasi (id_user, judul, isi, tipe, id_referensi)
    VALUES (
        v_id_user,
        'Pengembalian Berhasil',
        CONCAT('Alat telah berhasil dikembalikan pada tanggal ', 
               DATE_FORMAT(NEW.tanggal_dikembalikan, '%d-%m-%Y'), '.'),
        'pengembalian',
        NEW.id_pengembalian
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id_role` int NOT NULL,
  `nama_role` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id_role`, `nama_role`) VALUES
(1, 'admin'),
(2, 'petugas'),
(3, 'peminjam');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `id_role` int DEFAULT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nisn` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kelas` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto_profil` varchar(300) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `email` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_general_ci DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `id_role`, `nama`, `username`, `password`, `nisn`, `kelas`, `foto_profil`, `no_hp`, `alamat`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Aulia Destriani', 'Auliaa', '$2y$10$apvVu4cdzGPeiPyp6a4qzeLwLaGHu4BAcN1JVypzt8gmYSkWgAGVG', '1308200714', '', 'uploads/foto_profil/user_1_1775523781.jpeg', '083894060683', 'Sumedang', 'aulia@gmail.com', 'aktif', '2026-04-04 01:57:59', '2026-04-07 01:03:02'),
(2, 2, 'Amanda Jeksa', 'Amandaa', '$2y$10$deFeoq1s5Yu8pK8ECuaGfe7yf.GArqs/2PAzSa1/51iVV15KIyz7m', '12345678910', 'XII RPL 1', 'uploads/foto_profil/user_2_1775576060.jpeg', '08123456676', 'Jakarta', 'amanda@gmail.com', 'aktif', '2026-04-05 09:14:05', '2026-04-07 15:34:21'),
(3, 3, NULL, 'Alexaa', '$2y$10$OuweMxceQG26t502jNJVROTaQ2sM/A1rCJHyNwYa1fx1N35rhyNza', '123456789010', 'XII RPL 2', 'uploads/foto_profil/user_1775382863_cd5b0d41.jpeg', '080098767865', 'Sumedang', 'alexa@gmail.com', 'aktif', '2026-04-05 09:54:23', '2026-04-07 14:33:46'),
(4, 3, 'Anita', 'anita', '$2y$10$hXKvMv0xub9FsxP8oQA0fuXnaOhRnSSSBY5eUtfgMoS0CYnqkaihi', '12345678910112', 'XII RPL 1', 'uploads/foto_peminjam/peminjam_4_1775441409.jpeg', '012345678910', 'Sumedang', 'anita@gmail.com', 'aktif', '2026-04-05 19:42:04', '2026-04-07 00:59:09'),
(5, 3, 'anis', 'anis', '$2y$10$Mjbhv6OaAS1ejhNzoK0jGeo4hpx77NjeS2ntrZPLhJyaA8p/T61c6', '1234567890', 'XII RPL 1', NULL, '', 'Sumedang', 'anis@gmail.com', 'aktif', '2026-04-07 00:54:15', '2026-04-07 00:54:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id_alat`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_peminjaman` (`id_peminjaman`),
  ADD KEY `fk_detail_alat` (`id_alat`);

--
-- Indexes for table `detail_pengembalian`
--
ALTER TABLE `detail_pengembalian`
  ADD PRIMARY KEY (`id_detail_pengembalian`),
  ADD KEY `id_pengembalian` (`id_pengembalian`),
  ADD KEY `id_alat` (`id_alat`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `tipe` (`tipe`),
  ADD KEY `is_dibaca` (`is_dibaca`);

--
-- Indexes for table `pembayaran_denda`
--
ALTER TABLE `pembayaran_denda`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pengembalian` (`id_pengembalian`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD KEY `id_peminjaman` (`id_peminjaman`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat`
--
ALTER TABLE `alat`
  MODIFY `id_alat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `detail_pengembalian`
--
ALTER TABLE `detail_pengembalian`
  MODIFY `id_detail_pengembalian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=253;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `pembayaran_denda`
--
ALTER TABLE `pembayaran_denda`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Constraints for table `detail_peminjaman`
--
ALTER TABLE `detail_peminjaman`
  ADD CONSTRAINT `fk_detail_alat` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`),
  ADD CONSTRAINT `fk_detail_peminjaman` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`);

--
-- Constraints for table `detail_pengembalian`
--
ALTER TABLE `detail_pengembalian`
  ADD CONSTRAINT `detail_pengembalian_ibfk_1` FOREIGN KEY (`id_pengembalian`) REFERENCES `pengembalian` (`id_pengembalian`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pengembalian_ibfk_2` FOREIGN KEY (`id_alat`) REFERENCES `alat` (`id_alat`);

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `pembayaran_denda`
--
ALTER TABLE `pembayaran_denda`
  ADD CONSTRAINT `pembayaran_denda_ibfk_1` FOREIGN KEY (`id_pengembalian`) REFERENCES `pengembalian` (`id_pengembalian`),
  ADD CONSTRAINT `pembayaran_denda_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
