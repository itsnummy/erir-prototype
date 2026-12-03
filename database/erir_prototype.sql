-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2026 at 03:52 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `erir_prototype`
--

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas_pemanggilan`
--

CREATE TABLE `aktivitas_pemanggilan` (
  `id` int(11) NOT NULL,
  `id_permohonan` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `jenis` varchar(60) NOT NULL,
  `detail` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aktivitas_pemanggilan`
--

INSERT INTO `aktivitas_pemanggilan` (`id`, `id_permohonan`, `id_user`, `jenis`, `detail`, `created_at`) VALUES
(1, 1, 1, 'PENERBITAN', 'Nomor surat 001/HRD/ERIR/Spang1/2026 diterbitkan.', '2026-11-11 10:41:09'),
(2, 1, 9, 'KONFIRMASI_CETAK_KIRIM', 'Cabang memastikan surat sudah dicetak dan dikirim melalui pos.', '2026-11-11 11:06:01'),
(3, 1, 1, 'HO_DITERIMA', 'ER/IR mengonfirmasi penerimaan berkas pemanggilan.', '2026-11-12 08:51:57'),
(4, 1, 9, 'KEHADIRAN', '{\"hasil\":\"Tidak Hadir\",\"waktu_hadir\":null,\"catatan\":\"\",\"sebelumnya\":null}', '2026-11-13 10:53:08'),
(5, 2, 9, 'PENGAJUAN', 'Permohonan Panggilan 2 diajukan.', '2026-11-13 10:54:00'),
(6, 2, 1, 'PENERBITAN', 'Nomor surat 002/HRD/ERIR/Spang2/2026 diterbitkan.', '2026-11-13 11:57:02'),
(7, 2, 9, 'KONFIRMASI_CETAK', 'Pemohon mengonfirmasi surat sudah dicetak.', '2026-11-16 13:37:02'),
(8, 3, 9, 'PENGAJUAN', 'Panggilan 1 disimpan; tanggal hadir dihitung dari tanggal kirim.', '2026-11-16 13:39:21'),
(9, 2, 9, 'BUKTI_PENGIRIMAN', 'Bukti kirim dan surat bertanda tangan sudah diunggah.', '2026-11-17 11:00:07'),
(10, 2, 1, 'HO_DITERIMA', 'Berkas fisik diterima ER/IR.', '2026-11-17 14:21:21'),
(11, 3, 1, 'PENERBITAN', 'Nomor surat 003/HRD/ERIR/Spang1/2026 diterbitkan.', '2026-11-17 14:21:46'),
(12, 4, 11, 'PENGAJUAN', 'Panggilan 1 disimpan; tanggal hadir dihitung dari tanggal kirim.', '2026-11-17 14:57:51'),
(13, 4, 1, 'PENERBITAN', 'Nomor surat 004/HRD/ERIR/Spang1/2026 diterbitkan.', '2026-11-17 14:59:35'),
(14, 4, 11, 'KONFIRMASI_CETAK', 'Pemohon mengonfirmasi surat sudah dicetak.', '2026-11-17 15:03:03'),
(15, 2, NULL, 'REMINDER_ESKALASI_KEHADIRAN_H1', 'Eskalasi kepada cabang dan ER/IR karena hasil kehadiran belum dikonfirmasi sampai H+1.', '2026-11-19 09:25:01'),
(16, 3, NULL, 'REMINDER_BUKTI_KIRIM', 'Pengingat kepada cabang untuk mengunggah scan surat bertanda tangan dan bukti kirim pos.', '2026-11-19 09:25:01'),
(17, 3, NULL, 'REMINDER_HARDCOPY_HO', 'Pengingat kepada cabang dan ER/IR mengenai tenggat pengiriman salinan surat bertanda tangan dan bukti kirim ke HO.', '2026-11-19 09:25:01'),
(18, 4, NULL, 'REMINDER_BUKTI_KIRIM', 'Pengingat kepada cabang untuk mengunggah scan surat bertanda tangan dan bukti kirim pos.', '2026-11-19 09:25:01'),
(19, 4, 11, 'BUKTI_PENGIRIMAN', 'Bukti kirim dan surat bertanda tangan sudah diunggah.', '2026-11-19 09:28:55'),
(20, 2, NULL, 'REMINDER_KONFIRMASI_TERLAMBAT', 'Batas konfirmasi kehadiran H+3 telah terlewati. Cabang dan ER/IR diminta menindaklanjuti.', '2026-11-23 09:10:01'),
(21, 3, NULL, 'REMINDER_KONFIRMASI_TERLAMBAT', 'Batas konfirmasi kehadiran H+3 telah terlewati. Cabang dan ER/IR diminta menindaklanjuti.', '2026-11-23 09:10:01'),
(22, 4, NULL, 'REMINDER_ESKALASI_KEHADIRAN_H1', 'Eskalasi kepada cabang dan ER/IR karena hasil kehadiran belum dikonfirmasi sampai H+1.', '2026-11-23 09:10:01'),
(23, 4, NULL, 'REMINDER_HARDCOPY_HO', 'Pengingat kepada cabang dan ER/IR mengenai tenggat pengiriman salinan surat bertanda tangan dan bukti kirim ke HO.', '2026-11-23 09:10:01'),
(24, 4, 1, 'HO_DITERIMA', 'Berkas fisik diterima ER/IR.', '2026-11-23 09:10:28'),
(25, 4, 11, 'KEHADIRAN', '{\"hasil\":\"Tidak Hadir\",\"waktu_hadir\":null,\"tanggal_panggilan\":\"2026-11-20\",\"waktu_konfirmasi\":\"2026-11-23 09:11:17\",\"terlambat\":true,\"catatan\":\"\"}', '2026-11-23 09:11:17'),
(26, 5, 11, 'PENGAJUAN', 'Panggilan 2 disimpan; tanggal hadir dihitung dari tanggal kirim.', '2026-11-23 09:12:36'),
(27, 5, 11, 'PENERBITAN', 'Nomor surat 005/HRD/ERIR/Spang2/2026 diterbitkan.', '2026-11-23 09:12:36'),
(28, 5, 11, 'KONFIRMASI_CETAK', 'Pemohon mengonfirmasi surat sudah dicetak.', '2026-11-23 09:13:32'),
(29, 5, 11, 'BUKTI_PENGIRIMAN', 'Bukti kirim dan surat bertanda tangan sudah diunggah.', '2026-11-23 09:14:00'),
(30, 5, 1, 'HO_DITERIMA', 'Berkas fisik diterima ER/IR.', '2026-11-23 09:14:35');

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` bigint(20) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aksi` varchar(100) NOT NULL,
  `entitas` varchar(60) NOT NULL,
  `id_entitas` int(11) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `id_user`, `aksi`, `entitas`, `id_entitas`, `detail`, `waktu`) VALUES
(1, 2, 'PENGAJUAN', 'transaksi_permohonan', 1, '', '2026-10-18 22:21:18'),
(2, 1, 'send_letter', 'surat_peringatan', 1, '', '2026-10-19 09:14:22'),
(3, 2, 'CETAK', 'transaksi_permohonan', 1, '', '2026-10-19 09:15:51'),
(4, 2, 'CETAK', 'transaksi_permohonan', 1, '', '2026-10-19 09:16:13'),
(5, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 1, '', '2026-10-19 09:18:18'),
(6, 2, 'PENGAJUAN', 'transaksi_permohonan', 2, '', '2026-10-19 09:19:49'),
(7, 1, 'TAMBAH_PASAL', 'pasal_peraturan', 5, '', '2026-10-19 09:43:59'),
(8, 1, 'TAMBAH_AYAT', 'ayat_pasal', 7, '', '2026-10-19 09:44:16'),
(9, 1, 'TAMBAH_AYAT', 'ayat_pasal', 8, '', '2026-10-19 09:44:30'),
(10, 1, 'TAMBAH_PASAL', 'pasal_peraturan', 6, '', '2026-10-19 09:44:46'),
(11, 1, 'TAMBAH_PASAL', 'pasal_peraturan', 7, '', '2026-10-19 09:45:04'),
(12, 1, 'TAMBAH_AYAT', 'ayat_pasal', 9, '', '2026-10-19 09:45:16'),
(13, 1, 'TAMBAH_AYAT', 'ayat_pasal', 10, '', '2026-10-19 09:45:35'),
(14, 1, 'TAMBAH_AYAT', 'ayat_pasal', 11, '', '2026-10-19 09:47:15'),
(15, 1, 'TAMBAH_AYAT', 'ayat_pasal', 12, '', '2026-10-19 09:47:35'),
(16, 1, 'TAMBAH_PASAL', 'pasal_peraturan', 8, '', '2026-10-19 09:47:55'),
(17, 1, 'TAMBAH_AYAT', 'ayat_pasal', 13, '', '2026-10-19 09:48:16'),
(18, 1, 'TAMBAH_AYAT', 'ayat_pasal', 14, '', '2026-10-19 09:48:27'),
(19, 1, 'TAMBAH_AYAT', 'ayat_pasal', 15, '', '2026-10-19 09:48:43'),
(20, 1, 'TAMBAH_PASAL', 'pasal_peraturan', 9, '', '2026-10-19 09:49:00'),
(21, 1, 'TAMBAH_AYAT', 'ayat_pasal', 16, '', '2026-10-19 09:49:17'),
(22, 1, 'TAMBAH_AYAT', 'ayat_pasal', 17, '', '2026-10-19 09:49:35'),
(23, 1, 'TAMBAH_AYAT', 'ayat_pasal', 18, '', '2026-10-19 09:50:44'),
(24, 1, 'send_letter', 'surat_peringatan', 2, '', '2026-10-19 10:16:45'),
(25, 2, 'PENGAJUAN', 'transaksi_permohonan', 3, '', '2026-10-19 10:28:41'),
(26, 1, 'send_letter', 'surat_peringatan', 1, '', '2026-10-19 10:36:15'),
(27, 1, 'send_letter', 'surat_peringatan', 2, '', '2026-10-19 10:37:12'),
(28, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 1, '', '2026-10-19 10:38:20'),
(29, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 2, '', '2026-10-19 10:38:25'),
(30, 1, 'send_letter', 'surat_peringatan', 1, '', '2026-10-19 10:38:55'),
(31, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 1, '', '2026-10-19 10:39:15'),
(32, 1, 'send_letter', 'surat_peringatan', 2, '', '2026-10-19 10:40:01'),
(33, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 2, '', '2026-10-19 10:40:10'),
(34, 1, 'send_letter', 'surat_peringatan', 3, '', '2026-10-19 11:07:48'),
(35, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 3, '', '2026-10-19 11:15:59'),
(36, 2, 'BUKA_CETAK', 'transaksi_permohonan', 2, '', '2026-10-19 11:25:05'),
(37, 2, 'KONFIRMASI_CETAK', 'transaksi_permohonan', 2, 'Pemohon Jakarta', '2026-10-19 11:25:16'),
(45, 2, 'PENGAJUAN', 'transaksi_permohonan', 5, '', '2026-10-19 14:05:12'),
(47, 1, 'send_letter', 'surat_peringatan', 6, '', '2026-10-26 10:11:19'),
(48, 2, 'BUKA_CETAK', 'transaksi_permohonan', 5, '', '2026-10-26 10:12:10'),
(49, 2, 'KONFIRMASI_CETAK', 'transaksi_permohonan', 5, 'Pemohon Jakarta', '2026-10-26 10:12:32'),
(50, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 5, '', '2026-10-26 10:29:37'),
(51, 9, 'PENGAJUAN', 'permohonan_pemanggilan', 1, '', '2026-11-10 09:40:13'),
(52, 1, 'PENERBITAN', 'permohonan_pemanggilan', 1, 'Nomor surat 001/HRD/ERIR/Spang1/2026 diterbitkan.', '2026-11-11 10:41:09'),
(53, 1, 'panggilan_approve', 'permohonan_pemanggilan', 1, '', '2026-11-11 10:41:09'),
(54, 9, 'KONFIRMASI_CETAK_KIRIM', 'permohonan_pemanggilan', 1, 'Cabang memastikan surat sudah dicetak dan dikirim melalui pos.', '2026-11-11 11:06:01'),
(55, 1, 'HO_DITERIMA', 'permohonan_pemanggilan', 1, 'ER/IR mengonfirmasi penerimaan berkas pemanggilan.', '2026-11-12 08:51:57'),
(56, 9, 'KEHADIRAN', 'permohonan_pemanggilan', 1, '{\"hasil\":\"Tidak Hadir\",\"waktu_hadir\":null,\"catatan\":\"\",\"sebelumnya\":null}', '2026-11-13 10:53:08'),
(57, 9, 'PENGAJUAN', 'permohonan_pemanggilan', 2, '', '2026-11-13 10:54:00'),
(58, 9, 'PENGAJUAN', 'permohonan_pemanggilan', 2, 'Permohonan Panggilan 2 diajukan.', '2026-11-13 10:54:00'),
(59, 1, 'PENERBITAN', 'permohonan_pemanggilan', 2, 'Nomor surat 002/HRD/ERIR/Spang2/2026 diterbitkan.', '2026-11-13 11:57:02'),
(60, 1, 'panggilan_approve', 'permohonan_pemanggilan', 2, '', '2026-11-13 11:57:02'),
(61, 9, 'KONFIRMASI_CETAK', 'permohonan_pemanggilan', 2, 'Pemohon mengonfirmasi surat sudah dicetak.', '2026-11-16 13:37:02'),
(62, 9, 'PENGAJUAN', 'permohonan_pemanggilan', 3, 'Panggilan 1 disimpan; tanggal hadir dihitung dari tanggal kirim.', '2026-11-16 13:39:21'),
(63, 9, 'BUKTI_PENGIRIMAN', 'permohonan_pemanggilan', 2, 'Bukti kirim dan surat bertanda tangan sudah diunggah.', '2026-11-17 11:00:07'),
(64, 10, 'PENGAJUAN', 'transaksi_permohonan', 6, '', '2026-11-17 13:56:29'),
(65, 1, 'save_letter', 'surat_peringatan', 7, '', '2026-11-17 14:00:28'),
(66, 1, 'HO_DITERIMA', 'permohonan_pemanggilan', 2, 'Berkas fisik diterima ER/IR.', '2026-11-17 14:21:21'),
(67, 1, 'PENERBITAN', 'permohonan_pemanggilan', 3, 'Nomor surat 003/HRD/ERIR/Spang1/2026 diterbitkan.', '2026-11-17 14:21:46'),
(68, 1, 'send_letter', 'surat_peringatan', 7, '', '2026-11-17 14:24:10'),
(69, 10, 'BUKA_CETAK', 'transaksi_permohonan', 6, '', '2026-11-17 14:27:45'),
(70, 10, 'KONFIRMASI_CETAK', 'transaksi_permohonan', 6, 'Cabang Bandung', '2026-11-17 14:28:03'),
(71, 11, 'PENGAJUAN', 'permohonan_pemanggilan', 4, 'Panggilan 1 disimpan; tanggal hadir dihitung dari tanggal kirim.', '2026-11-17 14:57:51'),
(72, 1, 'PENERBITAN', 'permohonan_pemanggilan', 4, 'Nomor surat 004/HRD/ERIR/Spang1/2026 diterbitkan.', '2026-11-17 14:59:35'),
(73, 11, 'KONFIRMASI_CETAK', 'permohonan_pemanggilan', 4, 'Pemohon mengonfirmasi surat sudah dicetak.', '2026-11-17 15:03:03'),
(74, NULL, 'REMINDER_ESKALASI_KEHADIRAN_H1', 'permohonan_pemanggilan', 2, 'Eskalasi kepada cabang dan ER/IR karena hasil kehadiran belum dikonfirmasi sampai H+1.', '2026-11-19 09:25:01'),
(75, NULL, 'REMINDER_BUKTI_KIRIM', 'permohonan_pemanggilan', 3, 'Pengingat kepada cabang untuk mengunggah scan surat bertanda tangan dan bukti kirim pos.', '2026-11-19 09:25:01'),
(76, NULL, 'REMINDER_HARDCOPY_HO', 'permohonan_pemanggilan', 3, 'Pengingat kepada cabang dan ER/IR mengenai tenggat pengiriman salinan surat bertanda tangan dan bukti kirim ke HO.', '2026-11-19 09:25:01'),
(77, NULL, 'REMINDER_BUKTI_KIRIM', 'permohonan_pemanggilan', 4, 'Pengingat kepada cabang untuk mengunggah scan surat bertanda tangan dan bukti kirim pos.', '2026-11-19 09:25:01'),
(78, 11, 'BUKTI_PENGIRIMAN', 'permohonan_pemanggilan', 4, 'Bukti kirim dan surat bertanda tangan sudah diunggah.', '2026-11-19 09:28:55'),
(79, 1, 'TERIMA_HARDCOPY', 'transaksi_permohonan', 6, '', '2026-11-23 09:09:55'),
(80, NULL, 'REMINDER_KONFIRMASI_TERLAMBAT', 'permohonan_pemanggilan', 2, 'Batas konfirmasi kehadiran H+3 telah terlewati. Cabang dan ER/IR diminta menindaklanjuti.', '2026-11-23 09:10:01'),
(81, NULL, 'REMINDER_KONFIRMASI_TERLAMBAT', 'permohonan_pemanggilan', 3, 'Batas konfirmasi kehadiran H+3 telah terlewati. Cabang dan ER/IR diminta menindaklanjuti.', '2026-11-23 09:10:01'),
(82, NULL, 'REMINDER_ESKALASI_KEHADIRAN_H1', 'permohonan_pemanggilan', 4, 'Eskalasi kepada cabang dan ER/IR karena hasil kehadiran belum dikonfirmasi sampai H+1.', '2026-11-23 09:10:01'),
(83, NULL, 'REMINDER_HARDCOPY_HO', 'permohonan_pemanggilan', 4, 'Pengingat kepada cabang dan ER/IR mengenai tenggat pengiriman salinan surat bertanda tangan dan bukti kirim ke HO.', '2026-11-23 09:10:01'),
(84, 1, 'HO_DITERIMA', 'permohonan_pemanggilan', 4, 'Berkas fisik diterima ER/IR.', '2026-11-23 09:10:28'),
(85, 11, 'KEHADIRAN', 'permohonan_pemanggilan', 4, '{\"hasil\":\"Tidak Hadir\",\"waktu_hadir\":null,\"tanggal_panggilan\":\"2026-11-20\",\"waktu_konfirmasi\":\"2026-11-23 09:11:17\",\"terlambat\":true,\"catatan\":\"\"}', '2026-11-23 09:11:17'),
(86, 11, 'PENGAJUAN', 'permohonan_pemanggilan', 5, 'Panggilan 2 disimpan; tanggal hadir dihitung dari tanggal kirim.', '2026-11-23 09:12:36'),
(87, 11, 'PENERBITAN', 'permohonan_pemanggilan', 5, 'Nomor surat 005/HRD/ERIR/Spang2/2026 diterbitkan.', '2026-11-23 09:12:36'),
(88, 11, 'KONFIRMASI_CETAK', 'permohonan_pemanggilan', 5, 'Pemohon mengonfirmasi surat sudah dicetak.', '2026-11-23 09:13:32'),
(89, 11, 'BUKTI_PENGIRIMAN', 'permohonan_pemanggilan', 5, 'Bukti kirim dan surat bertanda tangan sudah diunggah.', '2026-11-23 09:14:00'),
(90, 1, 'HO_DITERIMA', 'permohonan_pemanggilan', 5, 'Berkas fisik diterima ER/IR.', '2026-11-23 09:14:35');

-- --------------------------------------------------------

--
-- Table structure for table `ayat_pasal`
--

CREATE TABLE `ayat_pasal` (
  `id_ayat` int(11) NOT NULL,
  `id_pasal` int(11) NOT NULL,
  `poin_ayat` varchar(20) DEFAULT NULL,
  `isi_ayat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ayat_pasal`
--

INSERT INTO `ayat_pasal` (`id_ayat`, `id_pasal`, `poin_ayat`, `isi_ayat`) VALUES
(1, 1, '1', 'Setiap karyawan wajib hadir tepat waktu.'),
(2, 1, '2', 'Ketidakhadiran wajib disertai pemberitahuan.'),
(3, 2, '1', 'Karyawan wajib menaati tata tertib perusahaan.'),
(4, 2, '2', 'Karyawan wajib mematuhi instruksi kerja yang sah.'),
(5, 3, '1', 'Karyawan wajib melaksanakan tanggung jawab pekerjaannya.'),
(6, 4, '1', 'Ketentuan kehadiran versi 2025.'),
(7, 5, '1', 'Setiap karyawan dilarang mengambil, menguasai, atau menggunakan barang, uang, maupun aset milik perusahaan atau pihak lain tanpa izin yang sah.'),
(8, 5, '2', 'Setiap karyawan dilarang melakukan tindakan pencurian, baik secara langsung maupun dengan melibatkan pihak lain di lingkungan kerja.'),
(9, 7, '1', 'Setiap karyawan dilarang memberikan informasi, keterangan, atau pernyataan palsu dengan tujuan memperoleh keuntungan pribadi maupun kelompok.'),
(10, 7, '2', 'Setiap karyawan dilarang melakukan tindakan penipuan terhadap perusahaan, pelanggan, rekan kerja, atau pihak lain yang berkaitan dengan kegiatan operasional perusahaan.'),
(11, 5, '3', 'Setiap karyawan wajib menjaga keamanan aset perusahaan dan melaporkan kepada atasan apabila mengetahui adanya dugaan tindakan pencurian.'),
(12, 7, '3', 'Setiap karyawan dilarang menyalahgunakan kepercayaan, jabatan, atau kewenangan untuk memperoleh keuntungan yang dapat merugikan perusahaan maupun pihak lain.'),
(13, 8, '1', 'Setiap karyawan wajib melakukan pencatatan kehadiran sesuai dengan waktu dan kondisi kehadiran yang sebenarnya.'),
(14, 8, '2', 'Setiap karyawan dilarang melakukan manipulasi data kehadiran, termasuk menitipkan absensi kepada karyawan lain atau melakukan absensi atas nama orang lain.'),
(15, 8, '3', 'Setiap karyawan dilarang mengubah, memalsukan, atau memberikan informasi tidak benar terkait jam masuk, jam pulang, lembur, maupun ketidakhadiran.'),
(16, 9, '1', 'Setiap karyawan wajib menjaga ketertiban, keamanan, serta hubungan kerja yang harmonis di lingkungan perusahaan.'),
(17, 9, '2', 'Setiap karyawan dilarang melakukan tindakan provokasi, ancaman, pertengkaran, atau keributan yang dapat mengganggu kelancaran kegiatan operasional perusahaan.'),
(18, 9, '3', 'Setiap karyawan dilarang melakukan tindakan kekerasan fisik maupun verbal terhadap sesama karyawan, atasan, pelanggan, atau pihak lain di lingkungan kerja.');

-- --------------------------------------------------------

--
-- Table structure for table `cabang`
--

CREATE TABLE `cabang` (
  `kode_cabang` varchar(12) NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `sbu` varchar(50) DEFAULT 'OTOMOTIF',
  `nik_kepala_cabang` varchar(20) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cabang`
--

INSERT INTO `cabang` (`kode_cabang`, `nama_cabang`, `sbu`, `nik_kepala_cabang`, `kota`) VALUES
('BDG', 'Bandung', 'Jawa Barat', '3000009', 'Bandung'),
('DPK', 'Depok', 'Jawa Barat', '3000010', 'Depok'),
('HO', 'Head Office', 'HO', NULL, 'Jakarta'),
('JKT', 'Jakarta', 'DKI Jakarta', '3000011', 'Jakarta');

-- --------------------------------------------------------

--
-- Table structure for table `departemen`
--

CREATE TABLE `departemen` (
  `kode_dept` varchar(12) NOT NULL,
  `nama_dept` varchar(100) NOT NULL,
  `nik_kepala_departemen` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departemen`
--

INSERT INTO `departemen` (`kode_dept`, `nama_dept`, `nik_kepala_departemen`) VALUES
('ACC', 'Accounting', '3000004'),
('ADM', 'Administrasi', '3000005'),
('MGT', 'Manajemen', '3000008'),
('SLS', 'Sales', '3000006'),
('SRV', 'Service', '3000007');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pelanggaran`
--

CREATE TABLE `detail_pelanggaran` (
  `id_detail` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `id_tiket` int(11) NOT NULL,
  `urutan_poin` int(11) NOT NULL,
  `isi_pelanggaran` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_pelanggaran`
--

INSERT INTO `detail_pelanggaran` (`id_detail`, `id_surat`, `id_tiket`, `urutan_poin`, `isi_pelanggaran`) VALUES
(5, 1, 1, 1, 'Karyawan tidak hadir tepat waktu dalam waktu 1 minggu'),
(6, 2, 2, 1, 'Absensi tidak baik'),
(7, 3, 3, 1, 'sxxz'),
(8, 3, 3, 2, 'cxzcxz'),
(9, 4, 4, 1, 'Tidak hadir tanpa keterangan pada 5 Agustus 2025 dan diberikan SP1.'),
(13, 6, 5, 1, 'Pelanggaran 1'),
(14, 6, 5, 2, 'P 2'),
(15, 6, 5, 3, 'P 3'),
(17, 7, 6, 1, 'Melakukan Pelanggaran Privasi Data Perusahaan');

-- --------------------------------------------------------

--
-- Table structure for table `dok_per`
--

CREATE TABLE `dok_per` (
  `id_peraturan` varchar(20) NOT NULL,
  `nama_peraturan` varchar(150) NOT NULL,
  `berlaku_mulai` date NOT NULL,
  `berlaku_selesai` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dok_per`
--

INSERT INTO `dok_per` (`id_peraturan`, `nama_peraturan`, `berlaku_mulai`, `berlaku_selesai`) VALUES
('PP2025', 'Peraturan Perusahaan 2025 (arsip)', '2025-01-01', '2025-12-31'),
('PP2026', 'Peraturan Perusahaan 2026', '2026-01-01', '2026-12-31');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_surat`
--

CREATE TABLE `jenis_surat` (
  `id_jenis_surat` int(11) NOT NULL,
  `jenis_surat` varchar(20) NOT NULL,
  `nama_ket` varchar(100) DEFAULT NULL,
  `mb` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_surat`
--

INSERT INTO `jenis_surat` (`id_jenis_surat`, `jenis_surat`, `nama_ket`, `mb`) VALUES
(1, 'ST', 'Surat Teguran', 3),
(2, 'SP1', 'Surat Peringatan Pertama', 6),
(3, 'SP2', 'Surat Peringatan Kedua', 6),
(4, 'SP3', 'Surat Peringatan Ketiga', 6),
(5, 'SPERTAKHIR', 'Surat Peringatan Pertama dan Terakhir', 6);

-- --------------------------------------------------------

--
-- Table structure for table `kalender_libur`
--

CREATE TABLE `kalender_libur` (
  `tanggal` date NOT NULL,
  `keterangan` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `nik_ktp` varchar(20) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kode_cabang` varchar(12) NOT NULL,
  `kode_dept` varchar(12) NOT NULL,
  `jabatan` varchar(80) DEFAULT NULL,
  `golongan` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `jenis_unit` enum('Cabang','HO') NOT NULL DEFAULT 'Cabang',
  `atasan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`nik_ktp`, `nik`, `nama`, `kode_cabang`, `kode_dept`, `jabatan`, `golongan`, `alamat`, `no_hp`, `jenis_unit`, `atasan`) VALUES
('3000000', 'K0001', 'Andi Pratama', 'JKT', 'SLS', 'Sales Executive', 'III', 'Jl Strawberry No 12, Jakarta Selatan.', '0812345678', 'Cabang', '3000014'),
('3000001', 'K0002', 'Bunga Lestari', 'JKT', 'SRV', 'Service Advisor', 'III', 'Jl. Markisa No 70, Bekasi.', '089999999999', 'Cabang', '3000011'),
('3000002', 'K0003', 'Citra Ayu', 'BDG', 'ADM', 'Admin', 'II', 'Jl Rambutan No 9A, Jakarta Timur.', '08191919191919', 'Cabang', '3000009'),
('3000003', 'K0004', 'Dimas Setiawan', 'DPK', 'SLS', 'Sales Executive', 'II', 'Jl Pisang No 8C, Depok.', '08212345678', 'Cabang', '3000013'),
('3000004', 'K0005', 'Diah Pitaloka', 'HO', 'ACC', 'Department Head Accounting', NULL, 'Alamat kantor HO', '', 'HO', '3000008'),
('3000005', 'K0006', 'Rizky Billar', 'HO', 'ADM', 'Department Head Administrasi', NULL, 'Alamat kantor HO', '', 'HO', '3000008'),
('3000006', 'K0007', 'Gibran Rakabuming ', 'HO', 'SLS', 'Department Head Sales', NULL, 'Alamat kantor HO', '', 'HO', '3000008'),
('3000007', 'K0008', 'Kika Malika', 'HO', 'SRV', 'Department Head Service', NULL, 'Alamat kantor HO', '', 'HO', '3000008'),
('3000008', 'K0009', 'Awan Sutisno', 'HO', 'MGT', 'General Manajer', NULL, 'Alamat kantor HO', '', 'HO', NULL),
('3000009', 'K0010', 'Tono Hartono', 'BDG', 'MGT', 'Kepala Cabang', NULL, 'Alamat kantor BDG', '', 'Cabang', '3000008'),
('3000010', 'K0011', 'Yuni Ayumi', 'DPK', 'MGT', 'Kepala Cabang', NULL, 'Alamat kantor DPK', '', 'Cabang', '3000008'),
('3000011', 'K0012', 'Rina Karina', 'JKT', 'MGT', 'Kepala Cabang', NULL, 'Alamat kantor JKT', '', 'Cabang', '3000008'),
('3000012', 'K0013', 'Deni Sumargo', 'BDG', 'SLS', 'Sales Supervisor', NULL, 'Alamat kantor BDG', '', 'Cabang', '3000009'),
('3000013', 'K0014', 'Eka Sutarni', 'DPK', 'SLS', 'Sales Supervisor', NULL, 'Alamat kantor DPK', '', 'Cabang', '3000010'),
('3000014', 'K0015', 'Budi Sudirohusodo', 'JKT', 'SLS', 'Sales Supervisor', NULL, 'Alamat kantor JKT', '', 'Cabang', '3000011'),
('3000015', 'K0016', 'Kaia Winata', 'HO', 'ACC', 'Staff Accounting', NULL, 'Alamat kantor HO', '', 'HO', '3000004');

-- --------------------------------------------------------

--
-- Table structure for table `konfigurasi_sistem`
--

CREATE TABLE `konfigurasi_sistem` (
  `kunci` varchar(60) NOT NULL,
  `nilai` varchar(250) NOT NULL,
  `keterangan` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konfigurasi_sistem`
--

INSERT INTO `konfigurasi_sistem` (`kunci`, `nilai`, `keterangan`) VALUES
('deadline_hari_kerja', '5', 'Batas pengembalian hardcopy'),
('email_mode', 'simulasi', 'Prototipe tidak mengirim email sungguhan'),
('toleransi_hari_kerja', '1', 'Masa toleransi setelah deadline');

-- --------------------------------------------------------

--
-- Table structure for table `lampiran_pemanggilan`
--

CREATE TABLE `lampiran_pemanggilan` (
  `id_lampiran` int(11) NOT NULL,
  `id_permohonan` int(11) NOT NULL,
  `nama_file_asli` varchar(255) NOT NULL,
  `path_file` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `ukuran_file` bigint(20) NOT NULL,
  `jenis` varchar(30) NOT NULL DEFAULT 'Pendukung'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lampiran_pemanggilan`
--

INSERT INTO `lampiran_pemanggilan` (`id_lampiran`, `id_permohonan`, `nama_file_asli`, `path_file`, `mime_type`, `ukuran_file`, `jenis`) VALUES
(1, 1, 'CPS.jpeg', '50e3bd033ddb7d400549884b8fd0638ffaca785b.jpg', 'image/jpeg', 157988, 'Pendukung'),
(2, 2, 'CPS.jpeg', '50e3bd033ddb7d400549884b8fd0638ffaca785b.jpg', 'image/jpeg', 157988, 'Pendukung'),
(3, 3, 'pemanggilan_template.jpeg', '213b891bb9a68066f13bfb44e1a1f1df6014cb56.jpg', 'image/jpeg', 14652, 'Pendukung'),
(4, 2, 'pemanggilan_template.jpeg', '5cc224c0698d4bcabc291bc79fd8cad9cfd50d3d.jpg', 'image/jpeg', 14652, 'Scan surat bertanda tangan'),
(5, 2, 'pemanggilan_template.jpeg', '24b73e8eb1aa35123434cf96740dbc8ca7c73ccf.jpg', 'image/jpeg', 14652, 'Bukti kirim pos'),
(6, 4, 'pemanggilan_template.jpeg', '56a767c0d346371af7fce1f2f5ddc0cbf0fda36f.jpg', 'image/jpeg', 14652, 'Pendukung'),
(7, 4, 'Google_Cloud_Storage_logo.png', 'b29c3aeb3dde1ae02090d0539367ee03c62ac2be.png', 'image/png', 4189, 'Scan surat bertanda tangan'),
(8, 4, 'Google_Cloud_Storage_logo.png', '98f9472b7128e18c378a92a9546e9739e99283c2.png', 'image/png', 4189, 'Bukti kirim pos'),
(9, 5, 'pemanggilan_template.jpeg', '56a767c0d346371af7fce1f2f5ddc0cbf0fda36f.jpg', 'image/jpeg', 14652, 'Pendukung'),
(10, 5, 'Google_Cloud_Storage_logo.png', 'c21e230e860c4eaf654d564ba91b4a6da3c4b3c2.png', 'image/png', 4189, 'Scan surat bertanda tangan'),
(11, 5, 'Google_Cloud_Storage_logo.png', 'c8e8f181f3787906da6a2b359a5b79d2354a793b.png', 'image/png', 4189, 'Bukti kirim pos');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi_email`
--

CREATE TABLE `notifikasi_email` (
  `id` int(11) NOT NULL,
  `id_tiket` int(11) DEFAULT NULL,
  `tujuan` varchar(200) NOT NULL,
  `subjek` varchar(200) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('SIMULASI','TERKIRIM','GAGAL') DEFAULT 'SIMULASI',
  `created_at` datetime DEFAULT current_timestamp(),
  `id_pemanggilan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi_email`
--

INSERT INTO `notifikasi_email` (`id`, `id_tiket`, `tujuan`, `subjek`, `pesan`, `status`, `created_at`, `id_pemanggilan`) VALUES
(1, 1, 'erir@example.local', 'Pengajuan baru TKT-2026-00001', 'Terdapat pengajuan baru untuk diproses.', 'SIMULASI', '2026-10-18 22:21:18', NULL),
(2, 1, 'cabang@example.local', 'Konfirmasi tiket TKT-2026-00001', 'Nomor tiket Anda: TKT-2026-00001', 'SIMULASI', '2026-10-18 22:21:18', NULL),
(3, 1, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00001', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-27. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 09:14:22', NULL),
(4, 2, 'erir@example.local', 'Pengajuan baru TKT-2026-00002', 'Terdapat pengajuan baru untuk diproses.', 'SIMULASI', '2026-10-19 09:19:49', NULL),
(5, 2, 'cabang@example.local', 'Konfirmasi tiket TKT-2026-00002', 'Nomor tiket Anda: TKT-2026-00002', 'SIMULASI', '2026-10-19 09:19:49', NULL),
(6, 2, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00002', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-26. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 10:16:45', NULL),
(7, 3, 'erir@example.local', 'Pengajuan baru TKT-2026-00003', 'Terdapat pengajuan baru untuk diproses.', 'SIMULASI', '2026-10-19 10:28:41', NULL),
(8, 3, 'cabang@example.local', 'Konfirmasi tiket TKT-2026-00003', 'Nomor tiket Anda: TKT-2026-00003', 'SIMULASI', '2026-10-19 10:28:41', NULL),
(9, 1, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00001', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-26. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 10:36:15', NULL),
(10, 2, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00002', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-26. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 10:37:12', NULL),
(11, 1, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00001', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-26. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 10:38:55', NULL),
(12, 2, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00002', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-26. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 10:40:01', NULL),
(13, 3, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00003', 'Surat dapat dicetak di menu Cetak SP. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-10-26. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-19 11:07:48', NULL),
(14, 5, 'erir@example.local', 'Pengajuan baru TKT-2026-00005', 'Terdapat pengajuan baru untuk diproses.', 'SIMULASI', '2026-10-19 14:05:12', NULL),
(15, 5, 'cabang@example.local', 'Konfirmasi tiket TKT-2026-00005', 'Nomor tiket Anda: TKT-2026-00005', 'SIMULASI', '2026-10-19 14:05:12', NULL),
(16, 5, 'cabang@example.local', 'Surat siap dicetak: TKT-2026-00005', 'Surat dapat dicetak di menu Cetak dan Riwayat Pembinaan. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-11-02. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-10-26 10:11:19', NULL),
(17, NULL, 'erir@example.local', '[PG-1] Konfirmasi penerbitan 001/PG1/AT-JKT/11/2026', 'Bunga Lestari / NIK K0002 / Panggilan 1\nPermohonan telah dikonfirmasi ER/IR. Nomor: 001/PG1/AT-JKT/11/2026\nWAJIB: cetak surat TANPA KOP SURAT, kirim kepada karyawan MELALUI POS, lalu segera kirim bukti kirim pos dan salinan surat ke HO/ERIR. Klik Konfirmasi Cetak dan Kirim Pos sekali setelah kedua proses selesai.\nJadwal hadir: 2026-11-13 07:30:00. Setelah jadwal terlewati, cabang wajib mengisi Hadir / Tidak Hadir. Reminder koordinasi dikirim H+2 hari kerja setelah tanggal hadir. Kelanjutan paling awal H+4 hari kerja, setelah hasil Tidak Hadir dan konfirmasi penerimaan berkas ER/IR. Jeda ini bukan masa berlaku sejak pengiriman.', 'SIMULASI', '2026-11-11 10:41:09', 1),
(18, NULL, 'cabang@example.local', '[PG-1] Konfirmasi penerbitan 001/PG1/AT-JKT/11/2026', 'Bunga Lestari / NIK K0002 / Panggilan 1\nPermohonan telah dikonfirmasi ER/IR. Nomor: 001/PG1/AT-JKT/11/2026\nWAJIB: cetak surat TANPA KOP SURAT, kirim kepada karyawan MELALUI POS, lalu segera kirim bukti kirim pos dan salinan surat ke HO/ERIR. Klik Konfirmasi Cetak dan Kirim Pos sekali setelah kedua proses selesai.\nJadwal hadir: 2026-11-13 07:30:00. Setelah jadwal terlewati, cabang wajib mengisi Hadir / Tidak Hadir. Reminder koordinasi dikirim H+2 hari kerja setelah tanggal hadir. Kelanjutan paling awal H+4 hari kerja, setelah hasil Tidak Hadir dan konfirmasi penerimaan berkas ER/IR. Jeda ini bukan masa berlaku sejak pengiriman.', 'SIMULASI', '2026-11-11 10:41:09', 1),
(19, NULL, 'cabang_jakarta@example.local', '[PG-1] Konfirmasi penerbitan 001/PG1/AT-JKT/11/2026', 'Bunga Lestari / NIK K0002 / Panggilan 1\nPermohonan telah dikonfirmasi ER/IR. Nomor: 001/PG1/AT-JKT/11/2026\nWAJIB: cetak surat TANPA KOP SURAT, kirim kepada karyawan MELALUI POS, lalu segera kirim bukti kirim pos dan salinan surat ke HO/ERIR. Klik Konfirmasi Cetak dan Kirim Pos sekali setelah kedua proses selesai.\nJadwal hadir: 2026-11-13 07:30:00. Setelah jadwal terlewati, cabang wajib mengisi Hadir / Tidak Hadir. Reminder koordinasi dikirim H+2 hari kerja setelah tanggal hadir. Kelanjutan paling awal H+4 hari kerja, setelah hasil Tidak Hadir dan konfirmasi penerimaan berkas ER/IR. Jeda ini bukan masa berlaku sejak pengiriman.', 'SIMULASI', '2026-11-11 10:41:09', 1),
(20, NULL, 'erir@example.local', '[PG-1] Konfirmasi cetak dan kirim pos', 'Bunga Lestari / NIK K0002 / Panggilan 1\nCabang memastikan surat sudah dicetak dan dikirim melalui pos.', 'SIMULASI', '2026-11-11 11:06:01', 1),
(21, NULL, 'cabang@example.local', '[PG-1] Konfirmasi cetak dan kirim pos', 'Bunga Lestari / NIK K0002 / Panggilan 1\nCabang memastikan surat sudah dicetak dan dikirim melalui pos.', 'SIMULASI', '2026-11-11 11:06:01', 1),
(22, NULL, 'cabang_jakarta@example.local', '[PG-1] Konfirmasi cetak dan kirim pos', 'Bunga Lestari / NIK K0002 / Panggilan 1\nCabang memastikan surat sudah dicetak dan dikirim melalui pos.', 'SIMULASI', '2026-11-11 11:06:01', 1),
(23, NULL, 'erir@example.local', '[PG-1] Hasil kehadiran: Tidak Hadir', 'Bunga Lestari / NIK K0002 / Panggilan 1\nTidak Hadir', 'SIMULASI', '2026-11-13 10:53:08', 1),
(24, NULL, 'cabang@example.local', '[PG-1] Hasil kehadiran: Tidak Hadir', 'Bunga Lestari / NIK K0002 / Panggilan 1\nTidak Hadir', 'SIMULASI', '2026-11-13 10:53:08', 1),
(25, NULL, 'cabang_jakarta@example.local', '[PG-1] Hasil kehadiran: Tidak Hadir', 'Bunga Lestari / NIK K0002 / Panggilan 1\nTidak Hadir', 'SIMULASI', '2026-11-13 10:53:08', 1),
(26, NULL, 'erir@example.local', '[PG-2] Permohonan pemanggilan', 'Bunga Lestari / NIK K0002 / Panggilan 2\nPermohonan tersimpan dan menunggu konfirmasi ER/IR.', 'SIMULASI', '2026-11-13 10:54:00', 2),
(27, NULL, 'cabang@example.local', '[PG-2] Permohonan pemanggilan', 'Bunga Lestari / NIK K0002 / Panggilan 2\nPermohonan tersimpan dan menunggu konfirmasi ER/IR.', 'SIMULASI', '2026-11-13 10:54:00', 2),
(28, NULL, 'cabang_jakarta@example.local', '[PG-2] Permohonan pemanggilan', 'Bunga Lestari / NIK K0002 / Panggilan 2\nPermohonan tersimpan dan menunggu konfirmasi ER/IR.', 'SIMULASI', '2026-11-13 10:54:00', 2),
(29, NULL, 'erir@example.local', '[PG-2] Konfirmasi penerbitan 001/PG2/AT-JKT/11/2026', 'Bunga Lestari / NIK K0002 / Panggilan 2\nPermohonan telah diverifikasi ER/IR. Nomor: 001/PG2/AT-JKT/11/2026\nWAJIB: cetak surat TANPA KOP SURAT, kirim kepada karyawan MELALUI POS, lalu segera kirim bukti kirim pos dan salinan surat ke HO/ERIR. Konfirmasi Cetak dan Kirim Pos setelah kedua proses selesai.\nJadwal hadir: 16 Nov 2026, 07:00. Batas konfirmasi cabang: 18 Nov 2026 (H+2 hari kerja). Jika tidak hadir, surat berikutnya wajib terbit paling lambat 19 Nov 2026 (H+3 hari kerja).', 'SIMULASI', '2026-11-13 11:57:02', 2),
(30, NULL, 'cabang@example.local', '[PG-2] Konfirmasi penerbitan 001/PG2/AT-JKT/11/2026', 'Bunga Lestari / NIK K0002 / Panggilan 2\nPermohonan telah diverifikasi ER/IR. Nomor: 001/PG2/AT-JKT/11/2026\nWAJIB: cetak surat TANPA KOP SURAT, kirim kepada karyawan MELALUI POS, lalu segera kirim bukti kirim pos dan salinan surat ke HO/ERIR. Konfirmasi Cetak dan Kirim Pos setelah kedua proses selesai.\nJadwal hadir: 16 Nov 2026, 07:00. Batas konfirmasi cabang: 18 Nov 2026 (H+2 hari kerja). Jika tidak hadir, surat berikutnya wajib terbit paling lambat 19 Nov 2026 (H+3 hari kerja).', 'SIMULASI', '2026-11-13 11:57:02', 2),
(31, NULL, 'cabang_jakarta@example.local', '[PG-2] Konfirmasi penerbitan 001/PG2/AT-JKT/11/2026', 'Bunga Lestari / NIK K0002 / Panggilan 2\nPermohonan telah diverifikasi ER/IR. Nomor: 001/PG2/AT-JKT/11/2026\nWAJIB: cetak surat TANPA KOP SURAT, kirim kepada karyawan MELALUI POS, lalu segera kirim bukti kirim pos dan salinan surat ke HO/ERIR. Konfirmasi Cetak dan Kirim Pos setelah kedua proses selesai.\nJadwal hadir: 16 Nov 2026, 07:00. Batas konfirmasi cabang: 18 Nov 2026 (H+2 hari kerja). Jika tidak hadir, surat berikutnya wajib terbit paling lambat 19 Nov 2026 (H+3 hari kerja).', 'SIMULASI', '2026-11-13 11:57:02', 2),
(32, NULL, 'erir@example.local', '[PG-2] Cetak dikonfirmasi', 'Bunga Lestari / NIK K0002 / Panggilan 2\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-16 13:37:02', 2),
(33, NULL, 'cabang@example.local', '[PG-2] Cetak dikonfirmasi', 'Bunga Lestari / NIK K0002 / Panggilan 2\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-16 13:37:02', 2),
(34, NULL, 'cabang_jakarta@example.local', '[PG-2] Cetak dikonfirmasi', 'Bunga Lestari / NIK K0002 / Panggilan 2\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-16 13:37:02', 2),
(35, NULL, 'erir@example.local', '[PG-3] Permohonan panggilan pertama', 'Andi Pratama / NIK K0001 / Panggilan 1\nPermohonan tersimpan dan menunggu verifikasi ER/IR.', 'SIMULASI', '2026-11-16 13:39:21', 3),
(36, NULL, 'cabang@example.local', '[PG-3] Permohonan panggilan pertama', 'Andi Pratama / NIK K0001 / Panggilan 1\nPermohonan tersimpan dan menunggu verifikasi ER/IR.', 'SIMULASI', '2026-11-16 13:39:21', 3),
(37, NULL, 'cabang_jakarta@example.local', '[PG-3] Permohonan panggilan pertama', 'Andi Pratama / NIK K0001 / Panggilan 1\nPermohonan tersimpan dan menunggu verifikasi ER/IR.', 'SIMULASI', '2026-11-16 13:39:21', 3),
(38, NULL, 'erir@example.local', '[PG-2] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Bunga Lestari / NIK K0002 / Panggilan 2\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 001/PG2/AT-JKT/11/2026\nCabang: Jakarta\nWaktu unggah: 17 Nov 2026, 11:00 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=2&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-16 (H+3 hari kalender).', 'SIMULASI', '2026-11-17 11:00:07', 2),
(39, NULL, 'cabang@example.local', '[PG-2] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Bunga Lestari / NIK K0002 / Panggilan 2\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 001/PG2/AT-JKT/11/2026\nCabang: Jakarta\nWaktu unggah: 17 Nov 2026, 11:00 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=2&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-16 (H+3 hari kalender).', 'SIMULASI', '2026-11-17 11:00:07', 2),
(40, NULL, 'cabang_jakarta@example.local', '[PG-2] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Bunga Lestari / NIK K0002 / Panggilan 2\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 001/PG2/AT-JKT/11/2026\nCabang: Jakarta\nWaktu unggah: 17 Nov 2026, 11:00 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=2&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-16 (H+3 hari kalender).', 'SIMULASI', '2026-11-17 11:00:07', 2),
(41, 6, 'erir@example.local', 'Pengajuan baru TKT-2026-00006', 'Terdapat pengajuan baru untuk diproses.', 'SIMULASI', '2026-11-17 13:56:29', NULL),
(42, 6, 'cabang_bandung@example.local', 'Konfirmasi tiket TKT-2026-00006', 'Nomor tiket Anda: TKT-2026-00006', 'SIMULASI', '2026-11-17 13:56:29', NULL),
(43, NULL, 'erir@example.local', '[PG-2] Berkas diterima HO', 'Bunga Lestari / NIK K0002 / Panggilan 2\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-17 14:21:21', 2),
(44, NULL, 'cabang@example.local', '[PG-2] Berkas diterima HO', 'Bunga Lestari / NIK K0002 / Panggilan 2\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-17 14:21:21', 2),
(45, NULL, 'cabang_jakarta@example.local', '[PG-2] Berkas diterima HO', 'Bunga Lestari / NIK K0002 / Panggilan 2\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-17 14:21:21', 2),
(46, NULL, 'erir@example.local', '[PG-3] Surat terbit 002/PG1/AT-JKT/11/2026', 'Andi Pratama / NIK K0001 / Panggilan 1\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-19 (H+3 hari kalender). Konfirmasi kehadiran hanya 2026-11-19 mulai pukul 12.00 WIB.', 'SIMULASI', '2026-11-17 14:21:46', 3),
(47, NULL, 'cabang@example.local', '[PG-3] Surat terbit 002/PG1/AT-JKT/11/2026', 'Andi Pratama / NIK K0001 / Panggilan 1\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-19 (H+3 hari kalender). Konfirmasi kehadiran hanya 2026-11-19 mulai pukul 12.00 WIB.', 'SIMULASI', '2026-11-17 14:21:46', 3),
(48, NULL, 'cabang_jakarta@example.local', '[PG-3] Surat terbit 002/PG1/AT-JKT/11/2026', 'Andi Pratama / NIK K0001 / Panggilan 1\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-19 (H+3 hari kalender). Konfirmasi kehadiran hanya 2026-11-19 mulai pukul 12.00 WIB.', 'SIMULASI', '2026-11-17 14:21:46', 3),
(49, 6, 'cabang_bandung@example.local', 'Surat siap dicetak: TKT-2026-00006', 'Surat dapat dicetak di menu Cetak dan Riwayat Pembinaan. Kirim hardcopy bertanda tangan ke HO paling lambat 2026-11-24. Email/PDF asli belum dikirim karena mode simulasi.', 'SIMULASI', '2026-11-17 14:24:10', NULL),
(50, NULL, 'erir@example.local', '[PG-4] Permohonan panggilan pertama', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nPermohonan tersimpan dan menunggu verifikasi ER/IR.', 'SIMULASI', '2026-11-17 14:57:51', 4),
(51, NULL, 'cabang_depok@example.local', '[PG-4] Permohonan panggilan pertama', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nPermohonan tersimpan dan menunggu verifikasi ER/IR.', 'SIMULASI', '2026-11-17 14:57:51', 4),
(52, NULL, 'erir@example.local', '[PG-4] Surat terbit 003/PG1/AT-DPK/11/2026', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-20 (H+3 hari kalender). Konfirmasi kehadiran hanya 2026-11-20 mulai pukul 12.00 WIB.', 'SIMULASI', '2026-11-17 14:59:35', 4),
(53, NULL, 'cabang_depok@example.local', '[PG-4] Surat terbit 003/PG1/AT-DPK/11/2026', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-20 (H+3 hari kalender). Konfirmasi kehadiran hanya 2026-11-20 mulai pukul 12.00 WIB.', 'SIMULASI', '2026-11-17 14:59:35', 4),
(54, NULL, 'erir@example.local', '[PG-4] Cetak dikonfirmasi', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-17 15:03:03', 4),
(55, NULL, 'cabang_depok@example.local', '[PG-4] Cetak dikonfirmasi', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-17 15:03:03', 4),
(56, NULL, 'cabang@example.local', '[PG-2] H+1: segera pastikan kehadiran dan tindak lanjut panggilan', 'Bunga Lestari / NIK K0002 / Jakarta / Jadwal 2026-11-16.\nKonfirmasi belum diisi. ER/IR perlu menghubungi cabang untuk memastikan kondisi sebenarnya agar panggilan kedua tidak tertunda. Belum dikonfirmasi tidak berarti Tidak Hadir.\nPastikan hasil kehadiran pada hari panggilan. Jangan menetapkan Tidak Hadir sebelum batas waktu hadir terlewati. Input susulan tersedia sampai 2026-11-19 23:59:59 WIB (H+3 hari kalender); target pengisian tetap pada hari H. \nindex.php?page=laporan_pemanggilan&tab=semua#konfirmasi-2', 'SIMULASI', '2026-11-19 09:25:01', 2),
(57, NULL, 'cabang_jakarta@example.local', '[PG-2] H+1: segera pastikan kehadiran dan tindak lanjut panggilan', 'Bunga Lestari / NIK K0002 / Jakarta / Jadwal 2026-11-16.\nKonfirmasi belum diisi. ER/IR perlu menghubungi cabang untuk memastikan kondisi sebenarnya agar panggilan kedua tidak tertunda. Belum dikonfirmasi tidak berarti Tidak Hadir.\nPastikan hasil kehadiran pada hari panggilan. Jangan menetapkan Tidak Hadir sebelum batas waktu hadir terlewati. Input susulan tersedia sampai 2026-11-19 23:59:59 WIB (H+3 hari kalender); target pengisian tetap pada hari H. \nindex.php?page=laporan_pemanggilan&tab=semua#konfirmasi-2', 'SIMULASI', '2026-11-19 09:25:01', 2),
(58, NULL, 'erir@example.local', '[PG-2] H+1: segera pastikan kehadiran dan tindak lanjut panggilan', 'Bunga Lestari / NIK K0002 / Jakarta / Jadwal 2026-11-16.\nKonfirmasi belum diisi. ER/IR perlu menghubungi cabang untuk memastikan kondisi sebenarnya agar panggilan kedua tidak tertunda. Belum dikonfirmasi tidak berarti Tidak Hadir.\nPastikan hasil kehadiran pada hari panggilan. Jangan menetapkan Tidak Hadir sebelum batas waktu hadir terlewati. Input susulan tersedia sampai 2026-11-19 23:59:59 WIB (H+3 hari kalender); target pengisian tetap pada hari H. \nindex.php?page=laporan_pemanggilan&tab=semua#konfirmasi-2', 'SIMULASI', '2026-11-19 09:25:01', 2),
(59, NULL, 'cabang@example.local', '[PG-3] Lengkapi bukti pengiriman', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nUnggah scan surat bertanda tangan dan bukti kirim.\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-19 09:25:01', 3),
(60, NULL, 'cabang_jakarta@example.local', '[PG-3] Lengkapi bukti pengiriman', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nUnggah scan surat bertanda tangan dan bukti kirim.\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-19 09:25:01', 3),
(61, NULL, 'cabang@example.local', '[PG-3] Tenggat pengiriman berkas HO', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nTenggat kirim salinan surat bertanda tangan dan bukti kirim ke HO: 2026-11-19 (H+3 hari kalender dari tanggal kirim).\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-19 09:25:01', 3),
(62, NULL, 'cabang_jakarta@example.local', '[PG-3] Tenggat pengiriman berkas HO', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nTenggat kirim salinan surat bertanda tangan dan bukti kirim ke HO: 2026-11-19 (H+3 hari kalender dari tanggal kirim).\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-19 09:25:01', 3),
(63, NULL, 'erir@example.local', '[PG-3] Tenggat pengiriman berkas HO', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nTenggat kirim salinan surat bertanda tangan dan bukti kirim ke HO: 2026-11-19 (H+3 hari kalender dari tanggal kirim).\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-19 09:25:01', 3),
(64, NULL, 'cabang_depok@example.local', '[PG-4] Lengkapi bukti pengiriman', 'Dimas Setiawan / NIK K0004 / Depok / Jadwal 2026-11-20.\nUnggah scan surat bertanda tangan dan bukti kirim.\nindex.php?page=laporan_pemanggilan&detail=4&tampilkan=1', 'SIMULASI', '2026-11-19 09:25:01', 4),
(65, NULL, 'erir@example.local', '[PG-4] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 003/PG1/AT-DPK/11/2026\nCabang: Depok\nWaktu unggah: 19 Nov 2026, 09:28 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=4&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-20 (H+3 hari kalender).', 'SIMULASI', '2026-11-19 09:28:55', 4),
(66, NULL, 'cabang_depok@example.local', '[PG-4] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 003/PG1/AT-DPK/11/2026\nCabang: Depok\nWaktu unggah: 19 Nov 2026, 09:28 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=4&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-20 (H+3 hari kalender).', 'SIMULASI', '2026-11-19 09:28:55', 4),
(67, NULL, 'cabang@example.local', '[PG-2] Batas H+3 konfirmasi kehadiran terlewati', 'Bunga Lestari / NIK K0002 / Jakarta / Jadwal 2026-11-16.\nKonfirmasi terlambat. Batas input: 2026-11-19 23:59:59 WIB. ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\nindex.php?page=laporan_pemanggilan&detail=2&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 2),
(68, NULL, 'cabang_jakarta@example.local', '[PG-2] Batas H+3 konfirmasi kehadiran terlewati', 'Bunga Lestari / NIK K0002 / Jakarta / Jadwal 2026-11-16.\nKonfirmasi terlambat. Batas input: 2026-11-19 23:59:59 WIB. ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\nindex.php?page=laporan_pemanggilan&detail=2&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 2),
(69, NULL, 'erir@example.local', '[PG-2] Batas H+3 konfirmasi kehadiran terlewati', 'Bunga Lestari / NIK K0002 / Jakarta / Jadwal 2026-11-16.\nKonfirmasi terlambat. Batas input: 2026-11-19 23:59:59 WIB. ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\nindex.php?page=laporan_pemanggilan&detail=2&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 2),
(70, NULL, 'cabang@example.local', '[PG-3] Batas H+3 konfirmasi kehadiran terlewati', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nKonfirmasi terlambat. Batas input: 2026-11-22 23:59:59 WIB. ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 3),
(71, NULL, 'cabang_jakarta@example.local', '[PG-3] Batas H+3 konfirmasi kehadiran terlewati', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nKonfirmasi terlambat. Batas input: 2026-11-22 23:59:59 WIB. ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 3),
(72, NULL, 'erir@example.local', '[PG-3] Batas H+3 konfirmasi kehadiran terlewati', 'Andi Pratama / NIK K0001 / Jakarta / Jadwal 2026-11-19.\nKonfirmasi terlambat. Batas input: 2026-11-22 23:59:59 WIB. ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\nindex.php?page=laporan_pemanggilan&detail=3&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 3),
(73, NULL, 'cabang_depok@example.local', '[PG-4] H+1: segera pastikan kehadiran dan tindak lanjut panggilan', 'Dimas Setiawan / NIK K0004 / Depok / Jadwal 2026-11-20.\nKonfirmasi belum diisi. ER/IR perlu menghubungi cabang untuk memastikan kondisi sebenarnya agar panggilan kedua tidak tertunda. Belum dikonfirmasi tidak berarti Tidak Hadir.\nPastikan hasil kehadiran pada hari panggilan. Jangan menetapkan Tidak Hadir sebelum batas waktu hadir terlewati. Input susulan tersedia sampai 2026-11-23 23:59:59 WIB (H+3 hari kalender); target pengisian tetap pada hari H. \nindex.php?page=laporan_pemanggilan&tab=semua#konfirmasi-4', 'SIMULASI', '2026-11-23 09:10:01', 4),
(74, NULL, 'erir@example.local', '[PG-4] H+1: segera pastikan kehadiran dan tindak lanjut panggilan', 'Dimas Setiawan / NIK K0004 / Depok / Jadwal 2026-11-20.\nKonfirmasi belum diisi. ER/IR perlu menghubungi cabang untuk memastikan kondisi sebenarnya agar panggilan kedua tidak tertunda. Belum dikonfirmasi tidak berarti Tidak Hadir.\nPastikan hasil kehadiran pada hari panggilan. Jangan menetapkan Tidak Hadir sebelum batas waktu hadir terlewati. Input susulan tersedia sampai 2026-11-23 23:59:59 WIB (H+3 hari kalender); target pengisian tetap pada hari H. \nindex.php?page=laporan_pemanggilan&tab=semua#konfirmasi-4', 'SIMULASI', '2026-11-23 09:10:01', 4),
(75, NULL, 'cabang_depok@example.local', '[PG-4] Tenggat pengiriman berkas HO', 'Dimas Setiawan / NIK K0004 / Depok / Jadwal 2026-11-20.\nTenggat kirim salinan surat bertanda tangan dan bukti kirim ke HO: 2026-11-20 (H+3 hari kalender dari tanggal kirim).\nindex.php?page=laporan_pemanggilan&detail=4&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 4),
(76, NULL, 'erir@example.local', '[PG-4] Tenggat pengiriman berkas HO', 'Dimas Setiawan / NIK K0004 / Depok / Jadwal 2026-11-20.\nTenggat kirim salinan surat bertanda tangan dan bukti kirim ke HO: 2026-11-20 (H+3 hari kalender dari tanggal kirim).\nindex.php?page=laporan_pemanggilan&detail=4&tampilkan=1', 'SIMULASI', '2026-11-23 09:10:01', 4),
(77, NULL, 'erir@example.local', '[PG-4] Berkas diterima HO', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-23 09:10:28', 4),
(78, NULL, 'cabang_depok@example.local', '[PG-4] Berkas diterima HO', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-23 09:10:28', 4),
(79, NULL, 'erir@example.local', '[PG-4] Hasil kehadiran: Tidak Hadir', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nTidak Hadir. Pemohon dapat membuat surat kedua tanpa verifikasi ER/IR.', 'SIMULASI', '2026-11-23 09:11:17', 4),
(80, NULL, 'cabang_depok@example.local', '[PG-4] Hasil kehadiran: Tidak Hadir', 'Dimas Setiawan / NIK K0004 / Panggilan 1\nTidak Hadir. Pemohon dapat membuat surat kedua tanpa verifikasi ER/IR.', 'SIMULASI', '2026-11-23 09:11:17', 4),
(81, NULL, 'erir@example.local', '[PG-5] Surat terbit 005/HRD/ERIR/Spang2/2026', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-26 (H+3 hari kalender dari tanggal kirim). Target konfirmasi kehadiran pada hari panggilan; dibuka 2026-11-26 12:00:00 WIB sampai 2026-11-29 23:59:59 WIB (H+3 hari kalender dari jadwal panggilan).', 'SIMULASI', '2026-11-23 09:12:36', 5),
(82, NULL, 'cabang_depok@example.local', '[PG-5] Surat terbit 005/HRD/ERIR/Spang2/2026', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nCetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan bukti kirim ke HO paling lambat 2026-11-26 (H+3 hari kalender dari tanggal kirim). Target konfirmasi kehadiran pada hari panggilan; dibuka 2026-11-26 12:00:00 WIB sampai 2026-11-29 23:59:59 WIB (H+3 hari kalender dari jadwal panggilan).', 'SIMULASI', '2026-11-23 09:12:36', 5),
(83, NULL, 'erir@example.local', '[PG-5] Cetak dikonfirmasi', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-23 09:13:32', 5),
(84, NULL, 'cabang_depok@example.local', '[PG-5] Cetak dikonfirmasi', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nLanjutkan penandatanganan dan unggah scan surat bertanda tangan beserta bukti kirim.', 'SIMULASI', '2026-11-23 09:13:32', 5),
(85, NULL, 'erir@example.local', '[PG-5] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 005/HRD/ERIR/Spang2/2026\nCabang: Depok\nWaktu unggah: 23 Nov 2026, 09:14 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=5&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-26 (H+3 hari kalender).', 'SIMULASI', '2026-11-23 09:14:00', 5),
(86, NULL, 'cabang_depok@example.local', '[PG-5] Bukti Kirim dan Surat TTD Sudah Diunggah', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nBukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: 005/HRD/ERIR/Spang2/2026\nCabang: Depok\nWaktu unggah: 23 Nov 2026, 09:14 WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=5&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta bukti kirim ke HO paling lambat 2026-11-26 (H+3 hari kalender).', 'SIMULASI', '2026-11-23 09:14:00', 5),
(87, NULL, 'erir@example.local', '[PG-5] Berkas diterima HO', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-23 09:14:35', 5),
(88, NULL, 'cabang_depok@example.local', '[PG-5] Berkas diterima HO', 'Dimas Setiawan / NIK K0004 / Panggilan 2\nER/IR menerima salinan surat bertanda tangan dan bukti kirim.', 'SIMULASI', '2026-11-23 09:14:35', 5);

-- --------------------------------------------------------

--
-- Table structure for table `pasal_peraturan`
--

CREATE TABLE `pasal_peraturan` (
  `id_pasal` int(11) NOT NULL,
  `id_peraturan` varchar(20) NOT NULL,
  `nomor_pasal` varchar(50) DEFAULT NULL,
  `tentang_pasal` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasal_peraturan`
--

INSERT INTO `pasal_peraturan` (`id_pasal`, `id_peraturan`, `nomor_pasal`, `tentang_pasal`) VALUES
(1, 'PP2026', 'Pasal 10', 'Kedisiplinan dan kehadiran'),
(2, 'PP2026', 'Pasal 12', 'Kepatuhan terhadap tata tertib'),
(3, 'PP2026', 'Pasal 18', 'Tanggung jawab pekerjaan'),
(4, 'PP2025', 'Pasal 9', 'Kedisiplinan berdasarkan ketentuan lama'),
(5, 'PP2026', 'Pasal 1', 'Larangan Pencurian dan Pengambilan Barang Tanpa Hak'),
(7, 'PP2026', 'Pasal 2', 'Larangan Penipuan dan Penyampaian Informasi Tidak Benar'),
(8, 'PP2026', 'Pasal 3', 'Larangan Manipulasi dan Pemalsuan Data Kehadiran'),
(9, 'PP2026', 'Pasal 4', 'Larangan Tindakan yang Mengganggu Ketertiban dan Keharmonisan Kerja');

-- --------------------------------------------------------

--
-- Table structure for table `permohonan_pemanggilan`
--

CREATE TABLE `permohonan_pemanggilan` (
  `id_permohonan` int(11) NOT NULL,
  `nik_ktp` varchar(20) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `id_riwayat_nik` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `kode_cabang` varchar(12) NOT NULL,
  `nama_cabang` varchar(100) NOT NULL,
  `id_user_pemohon` int(11) NOT NULL,
  `id_permohonan_sebelumnya` int(11) DEFAULT NULL,
  `tingkat` smallint(5) UNSIGNED NOT NULL,
  `tanggal_mangkir_mulai` date DEFAULT NULL,
  `tanggal_mangkir_selesai` date DEFAULT NULL,
  `alasan_pemanggilan` text NOT NULL,
  `waktu_pemanggilan` datetime NOT NULL,
  `tempat_pemanggilan` varchar(255) NOT NULL,
  `nama_penandatangan` varchar(100) NOT NULL,
  `jabatan_penandatangan` varchar(100) NOT NULL,
  `status_permohonan` enum('Diajukan','Disetujui','Ditolak','Dibatalkan') NOT NULL DEFAULT 'Diajukan',
  `id_user_validator` int(11) DEFAULT NULL,
  `catatan_validasi` text DEFAULT NULL,
  `tgl_validasi` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `tanggal_surat` date DEFAULT NULL,
  `tanggal_kirim` date DEFAULT NULL,
  `catatan_pengiriman` text DEFAULT NULL,
  `kesiapan_at` datetime DEFAULT NULL,
  `hasil_kehadiran` enum('Hadir','Tidak Hadir') DEFAULT NULL,
  `waktu_hadir` datetime DEFAULT NULL,
  `id_pemeriksa` int(11) DEFAULT NULL,
  `selesai_at` datetime DEFAULT NULL,
  `id_revisi_dari` int(11) DEFAULT NULL,
  `cc_kepada` varchar(200) DEFAULT NULL,
  `ho_diterima_at` datetime DEFAULT NULL,
  `cetak_dikonfirmasi_at` datetime DEFAULT NULL,
  `pengiriman_dikonfirmasi_at` datetime DEFAULT NULL,
  `kota_surat` varchar(100) DEFAULT NULL,
  `alamat_surat` text DEFAULT NULL,
  `hari_kerja` tinyint(4) NOT NULL DEFAULT 6,
  `versi_alur` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permohonan_pemanggilan`
--

INSERT INTO `permohonan_pemanggilan` (`id_permohonan`, `nik_ktp`, `nik`, `id_riwayat_nik`, `nama`, `jabatan`, `kode_cabang`, `nama_cabang`, `id_user_pemohon`, `id_permohonan_sebelumnya`, `tingkat`, `tanggal_mangkir_mulai`, `tanggal_mangkir_selesai`, `alasan_pemanggilan`, `waktu_pemanggilan`, `tempat_pemanggilan`, `nama_penandatangan`, `jabatan_penandatangan`, `status_permohonan`, `id_user_validator`, `catatan_validasi`, `tgl_validasi`, `created_at`, `tanggal_surat`, `tanggal_kirim`, `catatan_pengiriman`, `kesiapan_at`, `hasil_kehadiran`, `waktu_hadir`, `id_pemeriksa`, `selesai_at`, `id_revisi_dari`, `cc_kepada`, `ho_diterima_at`, `cetak_dikonfirmasi_at`, `pengiriman_dikonfirmasi_at`, `kota_surat`, `alamat_surat`, `hari_kerja`, `versi_alur`) VALUES
(1, '3000001', 'K0002', 2, 'Bunga Lestari', 'Service Advisor', 'JKT', 'Jakarta', 9, NULL, 1, '2026-11-01', '2026-11-06', 'Karyawan tidak hadir selama 5 hari berturut turut', '2026-11-13 07:30:00', 'Kantor Cabang Jakarta', 'Rina Kepala Cabang', 'Supervisor', 'Disetujui', 1, NULL, '2026-11-11 10:41:09', '2026-11-10 09:40:13', NULL, '2026-11-11', NULL, NULL, 'Tidak Hadir', NULL, NULL, NULL, NULL, '', '2026-11-12 08:51:57', '2026-11-11 00:00:00', '2026-11-11 00:00:00', NULL, NULL, 6, 1),
(2, '3000001', 'K0002', 2, 'Bunga Lestari', 'Service Advisor', 'JKT', 'Jakarta', 9, 1, 2, '2026-11-01', '2026-11-06', 'menindaklanjuti pemanggilan pertama', '2026-11-16 07:00:00', 'Kantor Cabang Jakarta', 'Rina Kepala Cabang', 'Supervisor', 'Disetujui', 1, NULL, '2026-11-13 11:57:02', '2026-11-13 10:54:00', '2026-11-13', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '2026-11-17 14:21:21', '2026-11-16 13:37:02', '2026-11-17 11:00:07', NULL, NULL, 6, 1),
(3, '3000000', 'K0001', 1, 'Andi Pratama', 'Sales Executive', 'JKT', 'Jakarta', 9, NULL, 1, '2026-11-09', '2026-11-13', 'Tidak Hadir Selama 5 Hari', '2026-11-19 00:00:00', 'Jakarta', 'Rina Karina', 'Kepala Cabang', 'Disetujui', 1, NULL, '2026-11-17 14:21:46', '2026-11-16 13:39:21', '2026-11-16', '2026-11-16', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Jakarta', 'Jl Strawberry No 12, Jakarta Selatan.', 6, 2),
(4, '3000003', 'K0004', 4, 'Dimas Setiawan', 'Sales Executive', 'DPK', 'Depok', 11, NULL, 1, '2026-11-09', '2026-11-13', 'gghh', '2026-11-20 00:00:00', 'Depok', 'Yuni Ayumi', 'Kepala Cabang', 'Disetujui', 1, NULL, '2026-11-17 14:59:35', '2026-11-17 14:57:50', '2026-11-17', '2026-11-17', NULL, NULL, 'Tidak Hadir', NULL, NULL, '2026-11-23 09:11:17', NULL, NULL, '2026-11-23 09:10:28', '2026-11-17 15:03:03', '2026-11-19 09:28:55', 'Depok', 'Jl Pisang No 8C, Depok.', 6, 2),
(5, '3000003', 'K0004', 4, 'Dimas Setiawan', 'Sales Executive', 'DPK', 'Depok', 11, 4, 2, '2026-11-09', '2026-11-13', 'gghh', '2026-11-26 00:00:00', 'Depok', 'Yuni Ayumi', 'Kepala Cabang', 'Disetujui', 11, NULL, '2026-11-23 09:12:36', '2026-11-23 09:12:36', '2026-11-23', '2026-11-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-23 09:14:35', '2026-11-23 09:13:32', '2026-11-23 09:14:00', 'Depok', 'Jl Pisang No 8C, Depok.', 6, 2);

-- --------------------------------------------------------

--
-- Table structure for table `reminder_pemanggilan`
--

CREATE TABLE `reminder_pemanggilan` (
  `id_permohonan` int(11) NOT NULL,
  `jenis` varchar(40) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reminder_pemanggilan`
--

INSERT INTO `reminder_pemanggilan` (`id_permohonan`, `jenis`, `created_at`) VALUES
(2, 'ESKALASI_KEHADIRAN_H1', '2026-11-19 09:25:01'),
(2, 'KONFIRMASI_TERLAMBAT', '2026-11-23 09:10:01'),
(3, 'BUKTI_KIRIM', '2026-11-19 09:25:01'),
(3, 'HARDCOPY_HO', '2026-11-19 09:25:01'),
(3, 'KONFIRMASI_TERLAMBAT', '2026-11-23 09:10:01'),
(4, 'BUKTI_KIRIM', '2026-11-19 09:25:01'),
(4, 'ESKALASI_KEHADIRAN_H1', '2026-11-23 09:10:01'),
(4, 'HARDCOPY_HO', '2026-11-23 09:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_nik_karyawan`
--

CREATE TABLE `riwayat_nik_karyawan` (
  `id_riwayat_nik` int(11) NOT NULL,
  `nik_ktp` varchar(20) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kode_cabang` varchar(12) NOT NULL,
  `kode_dept` varchar(12) NOT NULL,
  `jabatan` varchar(80) DEFAULT NULL,
  `golongan` varchar(20) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status_nik` enum('Aktif','Lama') NOT NULL DEFAULT 'Aktif',
  `catatan` varchar(255) DEFAULT NULL,
  `atasan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_nik_karyawan`
--

INSERT INTO `riwayat_nik_karyawan` (`id_riwayat_nik`, `nik_ktp`, `nik`, `nama`, `kode_cabang`, `kode_dept`, `jabatan`, `golongan`, `tanggal_mulai`, `tanggal_selesai`, `status_nik`, `catatan`, `atasan`) VALUES
(1, '3000000', 'K0001', 'Andi Pratama', 'JKT', 'SLS', 'Sales Executive', 'III', NULL, NULL, 'Aktif', 'Salinan data asal; tanggal kepegawaian belum tersedia.', '3000014'),
(2, '3000001', 'K0002', 'Bunga Lestari', 'JKT', 'SRV', 'Service Advisor', 'III', NULL, NULL, 'Aktif', 'Salinan data asal; tanggal kepegawaian belum tersedia.', '3000011'),
(3, '3000002', 'K0003', 'Citra Ayu', 'BDG', 'ADM', 'Admin', 'II', NULL, NULL, 'Aktif', 'Salinan data asal; tanggal kepegawaian belum tersedia.', '3000009'),
(4, '3000003', 'K0004', 'Dimas Setiawan', 'DPK', 'SLS', 'Sales Executive', 'II', NULL, NULL, 'Aktif', 'Salinan data asal; tanggal kepegawaian belum tersedia.', '3000013'),
(8, '3000000', 'K1001', 'Andi Pratama', 'JKT', 'SLS', 'Sales Executive', 'III', '2022-01-01', '2023-12-31', 'Lama', 'DATA CONTOH untuk demo NIK lama, bukan data historis terverifikasi.', '3000014'),
(9, '3000000', 'K1002', 'Andi Pratama', 'JKT', 'SLS', 'Sales Executive', 'III', '2024-01-01', '2025-12-31', 'Lama', 'DATA CONTOH untuk demo NIK lama, bukan data historis terverifikasi.', '3000014');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_pembatalan_surat`
--

CREATE TABLE `riwayat_pembatalan_surat` (
  `id` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `alasan_batal` text NOT NULL,
  `tgl_batal` datetime DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_perubahan_surat`
--

CREATE TABLE `riwayat_perubahan_surat` (
  `id` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `nomor_revisi` int(11) NOT NULL,
  `alasan_revisi` text NOT NULL,
  `tgl_revisi` datetime DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_perubahan_surat`
--

INSERT INTO `riwayat_perubahan_surat` (`id`, `id_surat`, `nomor_revisi`, `alasan_revisi`, `tgl_revisi`, `id_user`) VALUES
(1, 1, 1, 'ganti masa berlaku', '2026-10-19 10:36:15', 1),
(2, 2, 1, 'ganti mb', '2026-10-19 10:37:12', 1),
(3, 1, 2, 'ganti', '2026-10-19 10:38:55', 1),
(4, 2, 2, 'ganti', '2026-10-19 10:40:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sequence_nomor_pemanggilan`
--

CREATE TABLE `sequence_nomor_pemanggilan` (
  `tingkat` smallint(5) UNSIGNED NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `nomor_terakhir` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sequence_nomor_pemanggilan`
--

INSERT INTO `sequence_nomor_pemanggilan` (`tingkat`, `tahun`, `nomor_terakhir`) VALUES
(0, 2026, 5);

-- --------------------------------------------------------

--
-- Table structure for table `sequence_nomor_surat`
--

CREATE TABLE `sequence_nomor_surat` (
  `id_jenis_surat` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `nomor_terakhir` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sequence_nomor_surat`
--

INSERT INTO `sequence_nomor_surat` (`id_jenis_surat`, `tahun`, `nomor_terakhir`) VALUES
(1, 2026, 2),
(2, 2026, 1),
(3, 2026, 1),
(4, 2026, 1);

-- --------------------------------------------------------

--
-- Table structure for table `surat_dasar_pasal`
--

CREATE TABLE `surat_dasar_pasal` (
  `id` int(11) NOT NULL,
  `id_surat` int(11) NOT NULL,
  `id_ayat` int(11) NOT NULL,
  `no_urut` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_dasar_pasal`
--

INSERT INTO `surat_dasar_pasal` (`id`, `id_surat`, `id_ayat`, `no_urut`) VALUES
(3, 2, 1, 1),
(4, 3, 1, 1),
(5, 3, 7, 2),
(6, 4, 6, 1),
(10, 6, 1, 1),
(11, 6, 7, 2),
(13, 7, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `surat_pemanggilan`
--

CREATE TABLE `surat_pemanggilan` (
  `id_surat` int(11) NOT NULL,
  `id_permohonan` int(11) NOT NULL,
  `no_surat` varchar(100) NOT NULL,
  `no_urut` int(11) NOT NULL,
  `tahun_surat` smallint(6) NOT NULL,
  `tgl_terbit` date NOT NULL,
  `status_surat` enum('Terbit','Dibatalkan') NOT NULL DEFAULT 'Terbit'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_pemanggilan`
--

INSERT INTO `surat_pemanggilan` (`id_surat`, `id_permohonan`, `no_surat`, `no_urut`, `tahun_surat`, `tgl_terbit`, `status_surat`) VALUES
(1, 1, '001/HRD/ERIR/Spang1/2026', 1, 2026, '2026-11-11', 'Terbit'),
(2, 2, '002/HRD/ERIR/Spang2/2026', 2, 2026, '2026-11-13', 'Terbit'),
(3, 3, '003/HRD/ERIR/Spang1/2026', 3, 2026, '2026-11-17', 'Terbit'),
(4, 4, '004/HRD/ERIR/Spang1/2026', 4, 2026, '2026-11-17', 'Terbit'),
(5, 5, '005/HRD/ERIR/Spang2/2026', 5, 2026, '2026-11-23', 'Terbit');

-- --------------------------------------------------------

--
-- Table structure for table `surat_peringatan`
--

CREATE TABLE `surat_peringatan` (
  `id_surat` int(11) NOT NULL,
  `id_tiket` int(11) NOT NULL,
  `id_jenis_surat` int(11) NOT NULL,
  `no_urut` int(11) NOT NULL,
  `kode_cabang` varchar(12) DEFAULT NULL,
  `kode_dept` varchar(12) DEFAULT NULL,
  `bulan_surat` int(11) NOT NULL,
  `tahun_surat` int(11) NOT NULL,
  `no_surat` varchar(100) NOT NULL,
  `tgl_terbit` date DEFAULT NULL,
  `tgl_mulai` date DEFAULT NULL,
  `tgl_selesai` date DEFAULT NULL,
  `status_surat` enum('Draf','Terbit','Revisi','Dibatalkan') DEFAULT 'Draf',
  `cc_kepada` varchar(200) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_peringatan`
--

INSERT INTO `surat_peringatan` (`id_surat`, `id_tiket`, `id_jenis_surat`, `no_urut`, `kode_cabang`, `kode_dept`, `bulan_surat`, `tahun_surat`, `no_surat`, `tgl_terbit`, `tgl_mulai`, `tgl_selesai`, `status_surat`, `cc_kepada`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'JKT', 'SLS', 10, 2026, '001/ST/AT-JKT/10/2026', '2026-10-01', '2026-10-01', '2026-10-17', 'Terbit', 'GM HRD', '2026-10-19 09:14:22', '2026-10-19 10:38:55'),
(2, 2, 2, 1, 'JKT', 'SLS', 10, 2026, '001/SP1/AT-JKT/10/2026', '2026-10-18', '2026-10-18', '2026-10-28', 'Terbit', 'GM HRD', '2026-10-19 10:16:45', '2026-10-19 10:40:00'),
(3, 3, 3, 1, 'JKT', 'SLS', 10, 2026, '001/SP2/AT-JKT/10/2026', '2026-10-19', '2026-10-19', '2027-04-19', 'Terbit', 'GM', '2026-10-19 11:07:48', '2026-10-19 11:07:48'),
(4, 4, 2, 1, 'JKT', 'SLS', 8, 2025, 'DEMO/001/SP1/K1001/2025', '2025-08-07', '2025-08-07', '2026-02-07', 'Terbit', 'DATA CONTOH', '2025-08-07 10:00:00', '2025-08-07 10:00:00'),
(6, 5, 4, 1, 'JKT', 'SLS', 12, 2026, '001/SP3/AT-JKT/12/2026', '2026-10-26', '2026-12-01', '2027-06-01', 'Terbit', 'GM HRD', '2026-10-26 10:11:19', '2026-10-26 10:11:19'),
(7, 6, 1, 2, 'BDG', 'ADM', 11, 2026, '002/ST/AT-BDG/11/2026', '2026-11-17', '2026-11-17', '2027-02-17', 'Terbit', '', '2026-11-17 14:00:28', '2026-11-17 14:24:10');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_permohonan`
--

CREATE TABLE `transaksi_permohonan` (
  `id_tiket` int(11) NOT NULL,
  `kode_tiket` varchar(32) DEFAULT NULL,
  `nik_terlapor` varchar(20) NOT NULL,
  `id_riwayat_nik` int(11) DEFAULT NULL,
  `id_user_pemohon` int(11) NOT NULL,
  `jenis_usulan` int(11) DEFAULT NULL,
  `ket_pemohon` text DEFAULT NULL,
  `tgl_kejadian` date NOT NULL,
  `tgl_pengajuan` datetime DEFAULT current_timestamp(),
  `tgl_diproses` datetime DEFAULT NULL,
  `tgl_simpan_kirim` datetime DEFAULT NULL,
  `tgl_cetak` datetime DEFAULT NULL,
  `tgl_terima` datetime DEFAULT NULL,
  `status_tiket` enum('Belum Diproses','Diproses','Pengajuan TTD','Diterima','Dibatalkan') DEFAULT 'Belum Diproses',
  `id_user_erir` int(11) DEFAULT NULL,
  `bukti_pendukung` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_permohonan`
--

INSERT INTO `transaksi_permohonan` (`id_tiket`, `kode_tiket`, `nik_terlapor`, `id_riwayat_nik`, `id_user_pemohon`, `jenis_usulan`, `ket_pemohon`, `tgl_kejadian`, `tgl_pengajuan`, `tgl_diproses`, `tgl_simpan_kirim`, `tgl_cetak`, `tgl_terima`, `status_tiket`, `id_user_erir`, `bukti_pendukung`, `created_at`, `updated_at`) VALUES
(1, 'TKT-2026-00001', '3000000', 1, 2, 1, 'nbbjm', '2026-10-18', '2026-10-18 22:21:18', '2026-10-19 09:14:22', '2026-10-19 10:38:55', '2026-10-19 09:15:51', '2026-10-19 10:39:15', 'Diterima', 1, NULL, '2026-10-18 22:21:18', '2026-11-16 13:04:11'),
(2, 'TKT-2026-00002', '3000000', 1, 2, 2, 'Absensi tidak baik', '2026-10-19', '2026-10-19 09:19:49', '2026-10-19 10:16:45', '2026-10-19 10:40:00', '2026-10-19 11:25:16', '2026-10-19 10:40:10', 'Diterima', 1, NULL, '2026-10-19 09:19:49', '2026-11-16 13:04:11'),
(3, 'TKT-2026-00003', '3000000', 1, 2, 3, 'Tidak pernah absen', '2026-10-22', '2026-10-19 10:28:41', '2026-10-19 11:07:48', '2026-10-19 11:07:48', NULL, '2026-10-19 11:15:59', 'Diterima', 1, NULL, '2026-10-19 10:28:41', '2026-11-16 13:04:11'),
(4, 'DEMO-TKT-2025-ANDI-K1001', '3000000', 8, 2, 2, 'Tidak hadir tanpa keterangan pada 5 Agustus 2025.', '2025-08-05', '2025-08-06 09:00:00', '2025-08-07 09:00:00', '2025-08-07 10:00:00', '2025-08-08 09:00:00', '2025-08-12 09:00:00', 'Diterima', 1, NULL, '2025-08-06 09:00:00', '2026-11-16 13:04:11'),
(5, 'TKT-2026-00005', '3000000', 1, 2, 4, 'tidak hadir', '2026-10-19', '2026-10-19 14:05:12', '2026-10-26 10:11:19', '2026-10-26 10:11:19', '2026-10-26 10:12:32', '2026-10-26 10:29:37', 'Diterima', 1, NULL, '2026-10-19 14:05:12', '2026-11-16 13:04:11'),
(6, 'TKT-2026-00006', '3000002', 3, 10, 1, 'Melanggar Etika Privasi Data', '2026-11-15', '2026-11-17 13:56:29', '2026-11-17 14:00:28', '2026-11-17 14:24:10', '2026-11-17 14:28:03', '2026-11-23 09:09:55', 'Diterima', 1, 'da1e89c803c7ab4f1fffcba8.png', '2026-11-17 13:56:29', '2026-11-23 09:09:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(180) DEFAULT NULL,
  `role` enum('ERIR','CABANG','PIMPINAN') NOT NULL,
  `kode_cabang` varchar(12) DEFAULT NULL,
  `nik_pemohon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password_hash`, `nama`, `email`, `role`, `kode_cabang`, `nik_pemohon`) VALUES
(1, 'erir', '$2y$10$d9rgvwPFMWZwznUWYdv2l.lWi2lV.jFkZpmerYmz7eKyQ6TiiOxvO', 'ER/IR Administrator', 'erir@example.local', 'ERIR', NULL, NULL),
(2, 'cabang', '$2y$10$QfK7qO1tQ1c.Uqjoj21zjeHQJrNI91y/kDlxXwky24xkyE5rAVfqu', 'Pemohon Jakarta', 'cabang@example.local', 'CABANG', 'JKT', NULL),
(3, 'pimpinan', '$2y$10$BMxjXzO5T2JD7nGKhoFWd.s8ZYobp2v8ICFMOOlDE7HwKqy2pmQKi', 'Kepala Cabang', 'pimpinan@example.local', 'PIMPINAN', 'JKT', NULL),
(4, 'bandung', '$2y$10$R/KiWcvn1alu0oKVRNjWgOVcRJocMSUCze/yE.o/IDyLDAAN/3Nce', 'Pemohon Bandung', 'bandung@example.local', 'CABANG', 'BDG', NULL),
(9, 'cab_jkt', '$2y$10$qoIZYyPhLtJ8MSEgp7oGVe8SWzt3vYo6Bgcv4/Thla8wvyJc5KhTu', 'Cabang Jakarta', 'cabang_jakarta@example.local', 'CABANG', 'JKT', NULL),
(10, 'cab_bdg', '$2y$10$rrm9pBRctnL/gHI24B5w5uRC9IR9tfOtQAtW1cK5CwZjsoHaRtHSa', 'Cabang Bandung', 'cabang_bandung@example.local', 'CABANG', 'BDG', NULL),
(11, 'cab_dpk', '$2y$10$CNC1glY0KDyxREj1rizIku0ahPJ/Bb0raL5zwbHAnM57h05pO2p8S', 'Cabang Depok', 'cabang_depok@example.local', 'CABANG', 'DPK', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aktivitas_pemanggilan`
--
ALTER TABLE `aktivitas_pemanggilan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_permohonan` (`id_permohonan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ayat_pasal`
--
ALTER TABLE `ayat_pasal`
  ADD PRIMARY KEY (`id_ayat`),
  ADD KEY `id_pasal` (`id_pasal`);

--
-- Indexes for table `cabang`
--
ALTER TABLE `cabang`
  ADD PRIMARY KEY (`kode_cabang`),
  ADD KEY `fk_cabang_kepala` (`nik_kepala_cabang`);

--
-- Indexes for table `departemen`
--
ALTER TABLE `departemen`
  ADD PRIMARY KEY (`kode_dept`),
  ADD KEY `fk_departemen_kepala` (`nik_kepala_departemen`);

--
-- Indexes for table `detail_pelanggaran`
--
ALTER TABLE `detail_pelanggaran`
  ADD PRIMARY KEY (`id_detail`),
  ADD UNIQUE KEY `uniq_poin` (`id_surat`,`urutan_poin`),
  ADD KEY `id_tiket` (`id_tiket`);

--
-- Indexes for table `dok_per`
--
ALTER TABLE `dok_per`
  ADD PRIMARY KEY (`id_peraturan`);

--
-- Indexes for table `jenis_surat`
--
ALTER TABLE `jenis_surat`
  ADD PRIMARY KEY (`id_jenis_surat`),
  ADD UNIQUE KEY `jenis_surat` (`jenis_surat`);

--
-- Indexes for table `kalender_libur`
--
ALTER TABLE `kalender_libur`
  ADD PRIMARY KEY (`tanggal`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`nik_ktp`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `kode_cabang` (`kode_cabang`),
  ADD KEY `kode_dept` (`kode_dept`),
  ADD KEY `fk_karyawan_atasan_index` (`atasan`);

--
-- Indexes for table `konfigurasi_sistem`
--
ALTER TABLE `konfigurasi_sistem`
  ADD PRIMARY KEY (`kunci`);

--
-- Indexes for table `lampiran_pemanggilan`
--
ALTER TABLE `lampiran_pemanggilan`
  ADD PRIMARY KEY (`id_lampiran`),
  ADD KEY `id_permohonan` (`id_permohonan`);

--
-- Indexes for table `notifikasi_email`
--
ALTER TABLE `notifikasi_email`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tiket` (`id_tiket`);

--
-- Indexes for table `pasal_peraturan`
--
ALTER TABLE `pasal_peraturan`
  ADD PRIMARY KEY (`id_pasal`),
  ADD KEY `id_peraturan` (`id_peraturan`);

--
-- Indexes for table `permohonan_pemanggilan`
--
ALTER TABLE `permohonan_pemanggilan`
  ADD PRIMARY KEY (`id_permohonan`),
  ADD KEY `histori` (`nik_ktp`,`nik`),
  ADD KEY `kode_cabang` (`kode_cabang`),
  ADD KEY `id_user_pemohon` (`id_user_pemohon`),
  ADD KEY `id_user_validator` (`id_user_validator`),
  ADD KEY `id_permohonan_sebelumnya` (`id_permohonan_sebelumnya`);

--
-- Indexes for table `reminder_pemanggilan`
--
ALTER TABLE `reminder_pemanggilan`
  ADD PRIMARY KEY (`id_permohonan`,`jenis`);

--
-- Indexes for table `riwayat_nik_karyawan`
--
ALTER TABLE `riwayat_nik_karyawan`
  ADD PRIMARY KEY (`id_riwayat_nik`),
  ADD UNIQUE KEY `uq_riwayat_nik` (`nik`),
  ADD UNIQUE KEY `uq_riwayat_identitas` (`id_riwayat_nik`,`nik_ktp`),
  ADD KEY `idx_riwayat_ktp` (`nik_ktp`),
  ADD KEY `fk_riwayat_nik_cabang` (`kode_cabang`),
  ADD KEY `fk_riwayat_nik_dept` (`kode_dept`),
  ADD KEY `idx_atasan` (`atasan`);

--
-- Indexes for table `riwayat_pembatalan_surat`
--
ALTER TABLE `riwayat_pembatalan_surat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_surat` (`id_surat`);

--
-- Indexes for table `riwayat_perubahan_surat`
--
ALTER TABLE `riwayat_perubahan_surat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_surat` (`id_surat`);

--
-- Indexes for table `sequence_nomor_pemanggilan`
--
ALTER TABLE `sequence_nomor_pemanggilan`
  ADD PRIMARY KEY (`tingkat`,`tahun`);

--
-- Indexes for table `sequence_nomor_surat`
--
ALTER TABLE `sequence_nomor_surat`
  ADD PRIMARY KEY (`id_jenis_surat`,`tahun`);

--
-- Indexes for table `surat_dasar_pasal`
--
ALTER TABLE `surat_dasar_pasal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_dasar` (`id_surat`,`id_ayat`),
  ADD KEY `id_ayat` (`id_ayat`);

--
-- Indexes for table `surat_pemanggilan`
--
ALTER TABLE `surat_pemanggilan`
  ADD PRIMARY KEY (`id_surat`),
  ADD UNIQUE KEY `id_permohonan` (`id_permohonan`),
  ADD UNIQUE KEY `no_surat` (`no_surat`);

--
-- Indexes for table `surat_peringatan`
--
ALTER TABLE `surat_peringatan`
  ADD PRIMARY KEY (`id_surat`),
  ADD UNIQUE KEY `id_tiket` (`id_tiket`),
  ADD UNIQUE KEY `no_surat` (`no_surat`),
  ADD KEY `id_jenis_surat` (`id_jenis_surat`);

--
-- Indexes for table `transaksi_permohonan`
--
ALTER TABLE `transaksi_permohonan`
  ADD PRIMARY KEY (`id_tiket`),
  ADD UNIQUE KEY `kode_tiket` (`kode_tiket`),
  ADD KEY `nik_terlapor` (`nik_terlapor`),
  ADD KEY `id_user_pemohon` (`id_user_pemohon`),
  ADD KEY `jenis_usulan` (`jenis_usulan`),
  ADD KEY `id_user_erir` (`id_user_erir`),
  ADD KEY `idx_permohonan_riwayat_nik` (`id_riwayat_nik`,`nik_terlapor`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `kode_cabang` (`kode_cabang`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aktivitas_pemanggilan`
--
ALTER TABLE `aktivitas_pemanggilan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `ayat_pasal`
--
ALTER TABLE `ayat_pasal`
  MODIFY `id_ayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `detail_pelanggaran`
--
ALTER TABLE `detail_pelanggaran`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `lampiran_pemanggilan`
--
ALTER TABLE `lampiran_pemanggilan`
  MODIFY `id_lampiran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `notifikasi_email`
--
ALTER TABLE `notifikasi_email`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `pasal_peraturan`
--
ALTER TABLE `pasal_peraturan`
  MODIFY `id_pasal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `permohonan_pemanggilan`
--
ALTER TABLE `permohonan_pemanggilan`
  MODIFY `id_permohonan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `riwayat_nik_karyawan`
--
ALTER TABLE `riwayat_nik_karyawan`
  MODIFY `id_riwayat_nik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `riwayat_pembatalan_surat`
--
ALTER TABLE `riwayat_pembatalan_surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_perubahan_surat`
--
ALTER TABLE `riwayat_perubahan_surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `surat_dasar_pasal`
--
ALTER TABLE `surat_dasar_pasal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `surat_pemanggilan`
--
ALTER TABLE `surat_pemanggilan`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `surat_peringatan`
--
ALTER TABLE `surat_peringatan`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transaksi_permohonan`
--
ALTER TABLE `transaksi_permohonan`
  MODIFY `id_tiket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aktivitas_pemanggilan`
--
ALTER TABLE `aktivitas_pemanggilan`
  ADD CONSTRAINT `aktivitas_pemanggilan_ibfk_1` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan_pemanggilan` (`id_permohonan`),
  ADD CONSTRAINT `aktivitas_pemanggilan_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `ayat_pasal`
--
ALTER TABLE `ayat_pasal`
  ADD CONSTRAINT `ayat_pasal_ibfk_1` FOREIGN KEY (`id_pasal`) REFERENCES `pasal_peraturan` (`id_pasal`);

--
-- Constraints for table `cabang`
--
ALTER TABLE `cabang`
  ADD CONSTRAINT `fk_cabang_kepala` FOREIGN KEY (`nik_kepala_cabang`) REFERENCES `karyawan` (`nik_ktp`);

--
-- Constraints for table `departemen`
--
ALTER TABLE `departemen`
  ADD CONSTRAINT `fk_departemen_kepala` FOREIGN KEY (`nik_kepala_departemen`) REFERENCES `karyawan` (`nik_ktp`);

--
-- Constraints for table `detail_pelanggaran`
--
ALTER TABLE `detail_pelanggaran`
  ADD CONSTRAINT `detail_pelanggaran_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_peringatan` (`id_surat`),
  ADD CONSTRAINT `detail_pelanggaran_ibfk_2` FOREIGN KEY (`id_tiket`) REFERENCES `transaksi_permohonan` (`id_tiket`);

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `fk_karyawan_atasan` FOREIGN KEY (`atasan`) REFERENCES `karyawan` (`nik_ktp`),
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`kode_cabang`) REFERENCES `cabang` (`kode_cabang`),
  ADD CONSTRAINT `karyawan_ibfk_2` FOREIGN KEY (`kode_dept`) REFERENCES `departemen` (`kode_dept`);

--
-- Constraints for table `lampiran_pemanggilan`
--
ALTER TABLE `lampiran_pemanggilan`
  ADD CONSTRAINT `lampiran_pemanggilan_ibfk_1` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan_pemanggilan` (`id_permohonan`);

--
-- Constraints for table `notifikasi_email`
--
ALTER TABLE `notifikasi_email`
  ADD CONSTRAINT `notifikasi_email_ibfk_1` FOREIGN KEY (`id_tiket`) REFERENCES `transaksi_permohonan` (`id_tiket`);

--
-- Constraints for table `pasal_peraturan`
--
ALTER TABLE `pasal_peraturan`
  ADD CONSTRAINT `pasal_peraturan_ibfk_1` FOREIGN KEY (`id_peraturan`) REFERENCES `dok_per` (`id_peraturan`);

--
-- Constraints for table `permohonan_pemanggilan`
--
ALTER TABLE `permohonan_pemanggilan`
  ADD CONSTRAINT `permohonan_pemanggilan_ibfk_1` FOREIGN KEY (`nik_ktp`) REFERENCES `karyawan` (`nik_ktp`),
  ADD CONSTRAINT `permohonan_pemanggilan_ibfk_2` FOREIGN KEY (`kode_cabang`) REFERENCES `cabang` (`kode_cabang`),
  ADD CONSTRAINT `permohonan_pemanggilan_ibfk_3` FOREIGN KEY (`id_user_pemohon`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `permohonan_pemanggilan_ibfk_4` FOREIGN KEY (`id_user_validator`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `permohonan_pemanggilan_ibfk_5` FOREIGN KEY (`id_permohonan_sebelumnya`) REFERENCES `permohonan_pemanggilan` (`id_permohonan`);

--
-- Constraints for table `reminder_pemanggilan`
--
ALTER TABLE `reminder_pemanggilan`
  ADD CONSTRAINT `reminder_pemanggilan_ibfk_1` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan_pemanggilan` (`id_permohonan`);

--
-- Constraints for table `riwayat_nik_karyawan`
--
ALTER TABLE `riwayat_nik_karyawan`
  ADD CONSTRAINT `fk_riwayat_nik_atasan` FOREIGN KEY (`atasan`) REFERENCES `karyawan` (`nik_ktp`),
  ADD CONSTRAINT `fk_riwayat_nik_cabang` FOREIGN KEY (`kode_cabang`) REFERENCES `cabang` (`kode_cabang`),
  ADD CONSTRAINT `fk_riwayat_nik_dept` FOREIGN KEY (`kode_dept`) REFERENCES `departemen` (`kode_dept`),
  ADD CONSTRAINT `fk_riwayat_nik_karyawan` FOREIGN KEY (`nik_ktp`) REFERENCES `karyawan` (`nik_ktp`);

--
-- Constraints for table `riwayat_pembatalan_surat`
--
ALTER TABLE `riwayat_pembatalan_surat`
  ADD CONSTRAINT `riwayat_pembatalan_surat_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_peringatan` (`id_surat`);

--
-- Constraints for table `riwayat_perubahan_surat`
--
ALTER TABLE `riwayat_perubahan_surat`
  ADD CONSTRAINT `riwayat_perubahan_surat_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_peringatan` (`id_surat`);

--
-- Constraints for table `sequence_nomor_surat`
--
ALTER TABLE `sequence_nomor_surat`
  ADD CONSTRAINT `sequence_nomor_surat_ibfk_1` FOREIGN KEY (`id_jenis_surat`) REFERENCES `jenis_surat` (`id_jenis_surat`);

--
-- Constraints for table `surat_dasar_pasal`
--
ALTER TABLE `surat_dasar_pasal`
  ADD CONSTRAINT `surat_dasar_pasal_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_peringatan` (`id_surat`),
  ADD CONSTRAINT `surat_dasar_pasal_ibfk_2` FOREIGN KEY (`id_ayat`) REFERENCES `ayat_pasal` (`id_ayat`);

--
-- Constraints for table `surat_pemanggilan`
--
ALTER TABLE `surat_pemanggilan`
  ADD CONSTRAINT `surat_pemanggilan_ibfk_1` FOREIGN KEY (`id_permohonan`) REFERENCES `permohonan_pemanggilan` (`id_permohonan`);

--
-- Constraints for table `surat_peringatan`
--
ALTER TABLE `surat_peringatan`
  ADD CONSTRAINT `surat_peringatan_ibfk_1` FOREIGN KEY (`id_tiket`) REFERENCES `transaksi_permohonan` (`id_tiket`),
  ADD CONSTRAINT `surat_peringatan_ibfk_2` FOREIGN KEY (`id_jenis_surat`) REFERENCES `jenis_surat` (`id_jenis_surat`);

--
-- Constraints for table `transaksi_permohonan`
--
ALTER TABLE `transaksi_permohonan`
  ADD CONSTRAINT `fk_permohonan_riwayat_nik` FOREIGN KEY (`id_riwayat_nik`,`nik_terlapor`) REFERENCES `riwayat_nik_karyawan` (`id_riwayat_nik`, `nik_ktp`),
  ADD CONSTRAINT `transaksi_permohonan_ibfk_1` FOREIGN KEY (`nik_terlapor`) REFERENCES `karyawan` (`nik_ktp`),
  ADD CONSTRAINT `transaksi_permohonan_ibfk_2` FOREIGN KEY (`id_user_pemohon`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `transaksi_permohonan_ibfk_3` FOREIGN KEY (`jenis_usulan`) REFERENCES `jenis_surat` (`id_jenis_surat`),
  ADD CONSTRAINT `transaksi_permohonan_ibfk_4` FOREIGN KEY (`id_user_erir`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`kode_cabang`) REFERENCES `cabang` (`kode_cabang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
