-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 28, 2025 lúc 12:46 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `football`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chusan`
--

CREATE TABLE `chusan` (
  `id` int(11) NOT NULL,
  `ten_chusan` varchar(255) NOT NULL,
  `sdt_chusan` varchar(20) NOT NULL,
  `dia_chi_chusan` text NOT NULL,
  `email_chusan` varchar(255) NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chusan`
--

INSERT INTO `chusan` (`id`, `ten_chusan`, `sdt_chusan`, `dia_chi_chusan`, `email_chusan`, `ghi_chu`, `ngay_tao`) VALUES
(1, 'Nguyễn Văn Minh', '0909123456', '123 Đường Láng, Đống Đa, Hà Nội', 'nguyenvanminh@gmail.com', 'Chủ sân uy tín, sở hữu nhiều sân bóng', '2025-04-23 13:23:07'),
(2, 'Trần Thị Bích', '0935123789', '45 Nguyễn Huệ, Quận 1, TP.HCM', 'tranbich@gmail.com', 'Chủ sân mới, đang phát triển hệ thống sân', '2025-04-23 13:23:07'),
(3, 'Lê Quốc Hùng', '0987654321', '78 Lê Lợi, Hải Châu, Đà Nẵng', 'lequochung@gmail.com', 'Chủ sân chuyên nghiệp, hợp tác lâu dài', '2025-04-23 13:23:07'),
(4, 'Phạm Minh Tuấn', '0912345678', '56 Trần Phú, Nha Trang, Khánh Hòa', 'phamminhtuan@gmail.com', 'Chủ sân có kinh nghiệm 5 năm', '2025-04-23 13:23:07'),
(5, 'Hoàng Thị Mai', '0978123456', '89 Phạm Văn Đồng, Cầu Giấy, Hà Nội', 'hoangmai@gmail.com', 'Chủ sân mới mở thêm chi nhánh', '2025-04-23 13:23:07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoan_tien`
--

CREATE TABLE `hoan_tien` (
  `id_hoan_tien` int(11) NOT NULL,
  `id_dat_san` int(11) NOT NULL,
  `ma_giao_dich_goc` varchar(255) NOT NULL COMMENT 'Mã giao dịch gốc từ VNPAY',
  `ma_giao_dich_hoan` varchar(255) DEFAULT NULL COMMENT 'Mã giao dịch hoàn tiền từ VNPAY',
  `so_tien_hoan` decimal(10,0) NOT NULL COMMENT 'Số tiền hoàn',
  `ngay_hoan` datetime NOT NULL COMMENT 'Ngày giờ hoàn tiền',
  `trang_thai` enum('thanh_cong','that_bai') NOT NULL DEFAULT 'that_bai' COMMENT 'Trạng thái hoàn tiền',
  `mo_ta` text DEFAULT NULL COMMENT 'Mô tả chi tiết về giao dịch hoàn tiền'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(255) NOT NULL,
  `ten_doi_bong` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sdt` varchar(20) NOT NULL,
  `nguoi_dai_dien` varchar(100) NOT NULL,
  `ghi_chu` text DEFAULT NULL,
  `ngay_dang_ky` date NOT NULL,
  `trang_thai_hop_dong` enum('cho','dang','da_xu_ly') DEFAULT 'cho',
  `hop_dong` varchar(255) DEFAULT NULL,
  `ngay_het_han` date DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `phan_loai` enum('VIP','ThuongXuyen','Moi') DEFAULT 'Moi',
  `trang_thai` varchar(20) DEFAULT 'Hoạt động'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`id`, `ten_dang_nhap`, `ten_doi_bong`, `email`, `sdt`, `nguoi_dai_dien`, `ghi_chu`, `ngay_dang_ky`, `trang_thai_hop_dong`, `hop_dong`, `ngay_het_han`, `ngay_tao`, `phan_loai`, `trang_thai`) VALUES
(1, 'phong', 'FC IUH', 'tranhohaiphong@gmail.com', '0854540236', 'Hải Phong', 'Hợp đồng 6 tháng', '2025-04-07', 'dang', 'Hợp đồng thuê sân 6 tháng', '2025-10-07', '2025-04-22 18:26:54', 'VIP', 'Hoạt động'),
(2, 'kien', 'FC Kiên Nguyễn', 'kiennguyen300803@gmail.com', '0908688473', 'Kiên Nguyễn', 'Đội mới', '2025-04-22', 'dang', 'Hợp đồng thuê sân 3 tháng', '2025-07-22', '2025-04-22 18:26:54', 'Moi', 'Hoạt động');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_dat_san`
--

CREATE TABLE `lich_dat_san` (
  `id_dat_san` int(11) NOT NULL,
  `ma_san` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL COMMENT 'ID người dùng nếu đã đăng nhập',
  `ten_nguoi_dat` varchar(255) NOT NULL,
  `sdt_nguoi_dat` varchar(20) NOT NULL,
  `email_nguoi_dat` varchar(255) DEFAULT NULL,
  `ngay_hen` date NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `tong_tien` decimal(12,2) DEFAULT NULL COMMENT 'Có thể tính toán khi đặt hoặc để trống',
  `ghi_chu` text DEFAULT NULL,
  `trang_thai_dat_san` enum('cho_xac_nhan','da_xac_nhan','da_huy_boi_khach','da_huy_boi_san','hoan_thanh','khong_den') NOT NULL DEFAULT 'cho_xac_nhan',
  `ngay_tao_dat_san` timestamp NOT NULL DEFAULT current_timestamp(),
  `ma_giao_dich` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_dat_san`
--

INSERT INTO `lich_dat_san` (`id_dat_san`, `ma_san`, `user_id`, `ten_nguoi_dat`, `sdt_nguoi_dat`, `email_nguoi_dat`, `ngay_hen`, `gio_bat_dau`, `gio_ket_thuc`, `tong_tien`, `ghi_chu`, `trang_thai_dat_san`, `ngay_tao_dat_san`, `ma_giao_dich`) VALUES
(1, 3, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-25', '00:14:00', '02:14:00', 400000.00, 'ádasd', 'hoan_thanh', '2025-05-23 21:18:40', ''),
(2, 3, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-24', '01:24:00', '03:24:00', 400000.00, '', 'da_huy_boi_san', '2025-05-23 21:24:49', ''),
(3, 3, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-30', '13:01:00', '15:01:00', 400000.00, '', 'hoan_thanh', '2025-05-23 22:02:00', ''),
(4, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-07', '16:30:00', '19:30:00', 1500000.00, '', 'da_huy_boi_san', '2025-05-24 01:30:55', ''),
(5, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-30', '19:31:00', '21:31:00', 1000000.00, '', 'da_huy_boi_san', '2025-05-24 01:31:13', ''),
(6, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-31', '14:25:00', '16:25:00', 1000000.00, '', 'da_huy_boi_san', '2025-05-25 00:25:45', ''),
(7, 10, NULL, 'Nguyễn Trung Kiên', '0908878473', 'kiennguyen30082003@gmail.com', '2025-05-25', '14:55:00', '16:55:00', 640000.00, '', 'da_huy_boi_san', '2025-05-25 00:55:10', ''),
(8, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-26', '13:02:00', '14:02:00', 320000.00, '', 'da_huy_boi_san', '2025-05-26 09:02:39', ''),
(9, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-27', '06:08:00', '19:08:00', 4160000.00, '', 'da_huy_boi_san', '2025-05-26 09:08:21', ''),
(10, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-29', '01:08:00', '16:08:00', 4800000.00, '', 'da_huy_boi_san', '2025-05-26 09:08:50', ''),
(11, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-01', '13:16:00', '15:16:00', 640000.00, '', 'da_huy_boi_san', '2025-05-26 09:17:01', ''),
(12, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '15:21:00', '17:21:00', 640000.00, '', 'da_huy_boi_san', '2025-05-26 09:21:13', ''),
(13, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '15:21:00', '17:21:00', 640000.00, '', 'da_huy_boi_san', '2025-05-26 09:26:36', ''),
(14, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '15:21:00', '17:21:00', 640000.00, '', 'da_huy_boi_san', '2025-05-26 09:33:35', ''),
(15, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '15:21:00', '17:21:00', 640000.00, '', 'hoan_thanh', '2025-05-26 09:35:46', ''),
(16, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '15:21:00', '17:21:00', 640000.00, '', 'da_huy_boi_san', '2025-05-26 09:43:32', ''),
(17, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '15:21:00', '17:21:00', 640000.00, '', 'hoan_thanh', '2025-05-26 09:47:48', ''),
(18, 8, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-05', '18:48:00', '20:48:00', 1500000.00, '', 'hoan_thanh', '2025-05-26 09:48:14', ''),
(19, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-05', '01:48:00', '04:48:00', 1200000.00, '', 'hoan_thanh', '2025-05-26 09:48:45', ''),
(20, 6, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-06', '00:07:00', '04:03:00', 1800000.00, '', 'hoan_thanh', '2025-05-26 10:03:29', ''),
(21, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-29', '15:17:00', '18:17:00', 1500000.00, '', 'da_huy_boi_khach', '2025-05-27 00:17:53', ''),
(22, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-07-12', '19:19:00', '20:19:00', 500000.00, '', '', '2025-05-27 00:19:40', '22_1748330826'),
(23, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-18', '16:28:00', '20:28:00', 2000000.00, '', '', '2025-05-27 00:28:21', '23_1748330909'),
(24, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-18', '16:28:00', '20:28:00', 2000000.00, '', '', '2025-05-27 00:30:04', '24_1748331007'),
(25, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-18', '16:28:00', '20:28:00', 2000000.00, '', '', '2025-05-27 00:30:36', '25_1748331037'),
(26, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-18', '16:28:00', '20:28:00', 2000000.00, '', 'hoan_thanh', '2025-05-27 00:39:26', '26_1748331116'),
(27, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-13', '17:39:00', '19:39:00', 1000000.00, '', 'da_huy_boi_khach', '2025-05-27 00:39:57', ''),
(28, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-30', '19:43:00', '21:43:00', 1000000.00, '', 'hoan_thanh', '2025-05-27 00:43:05', ''),
(29, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-12', '20:46:00', '22:46:00', 1000000.00, '', '', '2025-05-27 00:51:32', '1748332292_5864'),
(30, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-29', '14:51:00', '17:51:00', 960000.00, '', 'da_huy_boi_khach', '2025-05-27 00:52:34', '1748332310_2666'),
(31, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-26', '07:53:00', '10:53:00', 960000.00, '', 'hoan_thanh', '2025-05-27 00:54:09', '1748332414_2179'),
(32, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-07-17', '18:56:00', '20:57:00', 1200000.00, '', 'da_huy_boi_khach', '2025-05-27 00:58:21', '1748332636_7563'),
(33, 5, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-01', '17:30:00', '19:00:00', 1600000.00, '', 'hoan_thanh', '2025-05-27 01:00:39', '1748332808_4368'),
(34, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-07-04', '17:20:00', '20:20:00', 1500000.00, '', '', '2025-05-27 01:20:55', '1748334055_7238'),
(35, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-07-03', '19:21:00', '22:22:00', 2000000.00, '', 'da_huy_boi_khach', '2025-05-27 01:22:15', '1748334123_6389'),
(36, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-27', '20:49:00', '22:49:00', 1000000.00, '', 'da_huy_boi_khach', '2025-05-27 01:50:30', '1748335764_4974'),
(37, 11, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-08-07', '21:06:00', '23:06:00', 960000.00, '', 'da_huy_boi_khach', '2025-05-27 02:07:05', '1748336777_4346'),
(38, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-29', '13:29:00', '21:29:00', 3200000.00, '', 'da_huy_boi_khach', '2025-05-27 02:30:02', '1748338168_4209'),
(39, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-06', '21:36:00', '22:36:00', 320000.00, '', '', '2025-05-27 02:36:36', '1748338596_2374'),
(40, 10, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-06', '21:36:00', '22:36:00', 320000.00, '', 'da_huy_boi_khach', '2025-05-27 02:37:18', '1748338607_2614'),
(41, 7, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-04', '20:41:00', '21:41:00', 280000.00, '', 'da_huy_boi_khach', '2025-05-27 02:42:26', '1748338912_1086'),
(42, 13, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-08-15', '17:49:00', '21:49:00', 2000000.00, '', 'da_huy_boi_khach', '2025-05-27 02:50:05', '1748339375_8880'),
(43, 12, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-06', '20:56:00', '22:56:00', 1700000.00, '', 'da_huy_boi_khach', '2025-05-27 02:56:59', '1748339784_8434'),
(44, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-30', '05:10:00', '06:10:00', 400000.00, '', 'da_huy_boi_khach', '2025-05-27 03:10:47', '1748340617_3810'),
(45, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-05', '17:43:00', '22:38:00', 2000000.00, '', '', '2025-05-27 03:40:13', '1748342413_9720'),
(46, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-05', '17:43:00', '22:38:00', 2000000.00, '', 'da_huy_boi_khach', '2025-05-27 03:42:03', '1748342428_8167'),
(47, 9, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-13', '22:47:00', '23:47:00', 400000.00, '', 'da_huy_boi_khach', '2025-05-27 03:48:33', '1748342881_1648'),
(48, 8, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-07-11', '20:52:00', '23:52:00', 2250000.00, '', '', '2025-05-27 03:53:05', '1748343185_2000'),
(49, 8, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-07-11', '20:52:00', '23:52:00', 2250000.00, '', '', '2025-05-27 03:55:24', '1748343324_3172'),
(50, 8, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-06', '19:55:00', '21:55:00', 1500000.00, '', '', '2025-05-27 03:55:35', '1748343335_8265'),
(51, 8, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-06-06', '19:55:00', '21:55:00', 1500000.00, '', 'da_huy_boi_khach', '2025-05-27 03:56:23', '1748343343_5086'),
(52, 12, 9, 'kien2', '8923758275', 'zonline145z@gmail.com', '2025-05-30', '18:19:00', '20:16:00', 1700000.00, '', 'da_huy_boi_khach', '2025-05-27 04:16:31', '1748344565_5466'),
(65, 11, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '12:47:00', '13:50:00', 960000.00, '', 'hoan_thanh', '2025-05-27 15:48:22', '1748360866_9990'),
(66, 3, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '15:29:00', '19:29:00', 800000.00, '', '', '2025-05-27 16:26:10', '1748363170_2869'),
(67, 3, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '13:29:00', '15:27:00', 400000.00, '', '', '2025-05-27 16:27:07', '1748363227_8266'),
(68, 3, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '13:29:00', '15:27:00', 400000.00, '', '', '2025-05-27 16:27:08', '1748363228_8036'),
(69, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '12:49:00', '13:49:00', 320000.00, '', 'hoan_thanh', '2025-05-27 16:50:27', '1748364560_7597'),
(70, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '16:26:00', '18:28:00', 840000.00, '', '', '2025-05-27 17:22:47', '1748366567_6665'),
(71, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-06-01', '16:26:00', '18:28:00', 840000.00, '', '', '2025-05-27 17:22:51', '1748366571_5603'),
(72, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-06-01', '16:26:00', '18:28:00', 840000.00, '', '', '2025-05-27 17:22:51', '1748366571_3629'),
(73, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-06-01', '16:26:00', '18:28:00', 840000.00, '', '', '2025-05-27 17:22:54', '1748366574_6102'),
(74, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-06-01', '16:26:00', '18:28:00', 840000.00, '', '', '2025-05-27 17:24:17', '1748366657_4127'),
(75, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '17:31:00', '18:32:00', 560000.00, '', '', '2025-05-27 17:26:15', '1748366775_7844'),
(76, 7, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '17:31:00', '18:32:00', 560000.00, '', '', '2025-05-27 17:26:15', '1748366775_3368'),
(77, 9, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '02:34:00', '03:35:00', 800000.00, '', '', '2025-05-27 17:32:57', '1748367177_3246'),
(78, 9, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '01:34:00', '02:35:00', 800000.00, '', 'da_huy_boi_khach', '2025-05-27 17:35:52', '1748367218_6785'),
(79, 8, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-30', '18:44:00', '20:00:00', 1500000.00, '', '', '2025-05-27 17:38:50', '1748367530_6729'),
(80, 8, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-30', '18:44:00', '20:00:00', 1500000.00, '', '', '2025-05-27 17:38:52', '1748367532_6686'),
(81, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '15:50:00', '16:52:00', 640000.00, '', 'hoan_thanh', '2025-05-27 17:49:23', '1748368128_4816'),
(82, 11, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '15:58:00', '18:59:00', 1448000.00, '', 'hoan_thanh', '2025-05-27 18:59:09', 'WALLET_1748372349_3049'),
(83, 10, 12, 'phong2', '0854540236', '', '2025-05-29', '03:07:00', '04:07:00', 320000.00, '', 'hoan_thanh', '2025-05-27 19:05:30', '1748372697_3909'),
(84, 11, 12, 'phong2', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '07:19:00', '08:19:00', 480000.00, '', 'hoan_thanh', '2025-05-27 19:24:35', '1748373608_1753'),
(85, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '03:23:00', '08:18:00', 1573333.33, '', '', '2025-05-27 20:18:51', '1748377131_3104'),
(86, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '03:23:00', '08:18:00', 1573333.33, '', '', '2025-05-27 20:19:08', '1748377148_5977'),
(87, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '03:23:00', '08:18:00', 1573333.33, '', '', '2025-05-27 20:19:17', '1748377157_8446'),
(88, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '05:23:00', '07:24:00', 645333.33, '', '', '2025-05-27 20:21:51', '1748377311_1205'),
(89, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '05:23:00', '07:24:00', 645333.33, '', '', '2025-05-27 20:23:37', '1748377417_6915'),
(90, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '05:23:00', '07:24:00', 645333.33, '', '', '2025-05-27 20:26:18', '1748377578_4879'),
(91, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '05:23:00', '07:24:00', 645333.33, '', '', '2025-05-27 20:26:45', '1748377605_4999'),
(92, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '04:27:00', '05:29:00', 330666.67, '', '', '2025-05-27 20:28:02', '1748377682_9903'),
(93, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '04:27:00', '05:29:00', 330666.67, '', '', '2025-05-27 20:30:09', '1748377809_7664'),
(94, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '04:27:00', '05:29:00', 330666.67, '', '', '2025-05-27 20:30:25', '1748377825_6139'),
(95, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '04:27:00', '05:29:00', 330666.67, '', '', '2025-05-27 20:32:26', '1748377946_9409'),
(96, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '05:36:00', '07:37:00', 645333.33, '', '', '2025-05-27 20:34:26', '1748378066_8150'),
(97, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-29', '07:21:00', '08:21:00', 320000.00, '', 'hoan_thanh', '2025-05-27 22:23:14', '1748384494_6553'),
(98, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-06-02', '06:35:00', '07:36:00', 325333.33, '', '', '2025-05-27 22:36:09', '1748385369_5732'),
(99, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-06-02', '06:35:00', '07:36:00', 325333.33, '', '', '2025-05-27 22:36:20', '1748385380_2659'),
(100, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '09:36:00', '10:36:00', 320000.00, '', 'da_huy_boi_khach', '2025-05-27 22:37:43', '1748385424_6336'),
(101, 10, 1, 'phong', '0854540236', 'tranhohaiphong@gmail.com', '2025-05-28', '07:41:00', '10:41:00', 960000.00, '', 'cho_xac_nhan', '2025-05-27 22:42:41', '1748385676_7487');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_giao_dich_vi`
--

CREATE TABLE `lich_su_giao_dich_vi` (
  `id_giao_dich` int(11) NOT NULL,
  `id_vi` int(11) NOT NULL,
  `loai_giao_dich` enum('nap_tien','thanh_toan','hoan_tien','rut_tien') NOT NULL,
  `so_tien` decimal(15,2) NOT NULL,
  `so_du_truoc` decimal(15,2) NOT NULL,
  `so_du_sau` decimal(15,2) NOT NULL,
  `trang_thai` enum('cho_duyet','thanh_cong','that_bai','da_huy') NOT NULL DEFAULT 'cho_duyet',
  `ma_giao_dich` varchar(50) NOT NULL,
  `mo_ta` text DEFAULT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Đang đổ dữ liệu cho bảng `lich_su_giao_dich_vi`
--

INSERT INTO `lich_su_giao_dich_vi` (`id_giao_dich`, `id_vi`, `loai_giao_dich`, `so_tien`, `so_du_truoc`, `so_du_sau`, `trang_thai`, `ma_giao_dich`, `mo_ta`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 1, 'nap_tien', 20000.00, 0.00, 20000.00, 'thanh_cong', '20250527202027_9317', 'Nạp tiền qua VNPAY', '2025-05-27 20:20:27', '2025-05-27 23:08:16'),
(2, 1, 'nap_tien', 30000.00, 0.00, 30000.00, 'cho_duyet', '20250527202200_3321', 'Nạp tiền qua VNPAY', '2025-05-27 20:22:00', '2025-05-27 20:22:00'),
(3, 1, 'nap_tien', 30000.00, 0.00, 30000.00, 'cho_duyet', '20250527202216_8433', 'Nạp tiền qua VNPAY', '2025-05-27 20:22:16', '2025-05-27 20:22:16'),
(4, 1, 'hoan_tien', 1700000.00, 0.00, 1700000.00, 'thanh_cong', 'HOAN17483528647522', 'Hoàn tiền hủy đặt sân #57', '2025-05-27 20:34:24', '2025-05-27 20:34:24'),
(5, 6, 'hoan_tien', 640000.00, 0.00, 640000.00, 'thanh_cong', 'HOAN17483594866352', 'Hoàn tiền hủy đặt sân #64', '2025-05-27 22:24:46', '2025-05-27 22:24:46'),
(6, 6, 'hoan_tien', 960000.00, 640000.00, 1600000.00, 'thanh_cong', 'HOAN17483594963989', 'Hoàn tiền hủy đặt sân #59', '2025-05-27 22:24:56', '2025-05-27 22:24:56'),
(7, 6, 'hoan_tien', 960000.00, 1600000.00, 2560000.00, 'thanh_cong', 'HOAN17483595141075', 'Hoàn tiền hủy đặt sân #55', '2025-05-27 22:25:14', '2025-05-27 22:25:14'),
(8, 6, 'hoan_tien', 3360000.00, 2560000.00, 5920000.00, 'thanh_cong', 'HOAN17483596273869', 'Hoàn tiền hủy đặt sân #56', '2025-05-27 22:27:07', '2025-05-27 22:27:07'),
(9, 6, 'nap_tien', 100000.00, 5920000.00, 6020000.00, 'cho_duyet', '20250527225729_4430', 'Nạp tiền qua VNPAY', '2025-05-27 22:57:29', '2025-05-27 22:57:29'),
(10, 6, 'nap_tien', 200000.00, 5920000.00, 6120000.00, 'cho_duyet', '20250527225748_5441', 'Nạp tiền qua VNPAY', '2025-05-27 22:57:48', '2025-05-27 22:57:48'),
(11, 6, 'hoan_tien', 800000.00, 5920000.00, 6720000.00, 'thanh_cong', 'HOAN17483674365253', 'Hoàn tiền hủy đặt sân #78', '2025-05-28 00:37:16', '2025-05-28 00:37:16'),
(12, 6, 'hoan_tien', 320000.00, 5272000.00, 5592000.00, 'thanh_cong', 'HOAN17483854833848', 'Hoàn tiền hủy đặt sân #100', '2025-05-28 05:38:03', '2025-05-28 05:38:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhanvien`
--

CREATE TABLE `nhanvien` (
  `id` int(11) NOT NULL,
  `ho_ten` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sdt` varchar(20) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `dia_chi` text DEFAULT NULL,
  `vai_tro` varchar(50) NOT NULL,
  `ngay_bat_dau` date NOT NULL,
  `anh_nhanvien` varchar(255) DEFAULT NULL,
  `trang_thai` varchar(50) DEFAULT 'Đang làm việc'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhanvien`
--

INSERT INTO `nhanvien` (`id`, `ho_ten`, `email`, `sdt`, `ngay_sinh`, `dia_chi`, `vai_tro`, `ngay_bat_dau`, `anh_nhanvien`, `trang_thai`) VALUES
(1, 'Trần An', 'tran.an@example.com', '0901234567', '1990-01-01', 'Hà Nội', 'quanly', '2025-04-15', '1748256067_1745496648_person_2.jpg', 'Đang làm việc'),
(2, 'Nguyễn Bình', 'nguyen.binh@example.com', '0901234568', '1992-02-02', 'TP.HCM', 'hotro', '2025-04-15', '1748256081_1745496693_person_1.jpg', 'Đang làm việc'),
(3, 'Lê Cường', 'le.cuong@example.com', '0901234569', '1995-03-03', 'Đà Nẵng', 'taichinh', '2025-04-15', '1748256139_1745496729_person_7.jpg', 'Đang làm việc'),
(4, 'Phạm Dương', 'pham.duong@example.com', '0901234570', '1998-04-04', 'Cần Thơ', 'nhanvien_san', '2025-04-15', '1748256115_1745496711_person_5.jpg', 'Đang làm việc');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_bong`
--

CREATE TABLE `san_bong` (
  `ma_san` int(11) NOT NULL,
  `ten_san` varchar(100) NOT NULL,
  `vi_tri` varchar(255) NOT NULL,
  `gia_co_ban` decimal(10,2) NOT NULL,
  `hinh_anh` text DEFAULT NULL,
  `kich_thuoc` varchar(50) DEFAULT NULL,
  `tien_ich` text DEFAULT NULL,
  `lich_trong` text DEFAULT NULL,
  `chinh_sach_huy` text DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `chusan_id` int(11) DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `loai_san` varchar(10) DEFAULT NULL,
  `trang_thai` varchar(20) NOT NULL DEFAULT 'trong'
) ;

--
-- Đang đổ dữ liệu cho bảng `san_bong`
--

INSERT INTO `san_bong` (`ma_san`, `ten_san`, `vi_tri`, `gia_co_ban`, `hinh_anh`, `kich_thuoc`, `tien_ich`, `lich_trong`, `chinh_sach_huy`, `ngay_tao`, `chusan_id`, `lat`, `lng`, `loai_san`, `trang_thai`) VALUES
(3, 'Sân Khang An', '18A Đ. Phan Văn Trị, Phường 10, Quận Gò Vấp, TP.HCM', 200000.00, 'images/san1.jpg', '30m x 50m', 'Đèn chiếu sáng, lưới, phòng thay đồ', '8h-22h hàng ngày', 'Hủy trước 24h được hoàn 100%', '2025-04-17 10:14:19', 2, 10.83383813, 106.67244032, '11', 'trong'),
(4, 'Sân Trường Thành', '62, Vườn Lài, An Phú Đông,Quận 12, TP.HCM', 300000.00, 'images/san2.jpg', '20m x 40m', 'Đèn, nhà vệ sinh, quầy nước', '9h-21h hàng ngày', 'Hủy trước 12h được hoàn 50%', '2025-04-17 10:14:19', 1, 10.38815114, 107.10130035, '7', 'trong'),
(5, 'Sân Đất Cảnh', '143 Đ. Lê Đức Thọ, Phường 16, Quận Gò Vấp, TP.HCM', 800000.00, 'images/san3.jpg', '68m x 105m', 'Đèn LED, khán đài, phòng thay đồ, bãi đỗ xe', '7h-23h hàng ngày', 'Hủy trước 48h được hoàn 80%', '2025-04-17 10:14:19', 2, 10.85204427, 106.66796568, '5', 'trong'),
(6, 'Sân Bóng Sài Gòn ', '52 Đường Thị Mười, Tân Hưng Thuận, Quận 12, TP.HCM', 450000.00, 'images/san4.jpg', '28m x 48m', 'Đèn, lưới, nhà vệ sinh', '8h-22h hàng ngày', 'Hủy trước 24h được hoàn 100%', '2025-04-17 10:14:19', 2, 10.86062580, 106.63153790, '7', 'trong'),
(7, 'Sân Chảo Lửa', '30 Đ. Phan Thúc Duyện, Phường 4, Quận Tân Bình, TP.HCM', 280000.00, 'images/san5.jpg', '18m x 38m', 'Đèn, quầy nước', '10h-20h hàng ngày', 'Hủy trước 12h được hoàn 50%', '2025-04-17 10:14:19', 3, 10.80567671, 106.65898195, '9', 'trong'),
(8, 'Sân Bóng Đá Amitie', '28 Duyên Hải, Thảo Điền, Quận 2, TP.HCM', 750000.00, 'images/san6.jpg', '70m x 110m', 'Đèn, khán đài, phòng thay đồ, bãi đỗ xe', '6h-22h hàng ngày', 'Hủy trước 48h được hoàn 70%', '2025-04-17 10:14:19', 4, 10.80802478, 106.73841996, '11', 'trong'),
(9, 'Sân An Phú', '580 Đường số 18, Khu đô thị An Phú An Khánh, Quận Thủ Đức,TP.HCM', 400000.00, 'images/san7.jpg', '30m x 50m', 'Đèn, lưới, phòng thay đồ', '8h-21h hàng ngày', 'Hủy trước 24h được hoàn 100%', '2025-04-17 10:14:19', 4, 10.79832782, 106.74605887, '9', 'trong'),
(10, 'Sân Phong Sơn', '2 Nguyễn Kim, Phường 12, Quận 5, Hồ Chí Minh', 320000.00, 'images/san8.jpg', '20m x 40m', 'Đèn, nhà vệ sinh, quầy nước', '9h-20h hàng ngày', 'Hủy trước 12h được hoàn 50%', '2025-04-17 10:14:19', 4, 10.75832804, 106.66327129, '11', 'trong'),
(11, 'Sân Thống Nhất', '138 Đ. Đào Duy Từ, Phường 6, Quận 10, Hồ Chí Minh', 480000.00, 'images/san9.jpg', '29m x 49m', 'Đèn, lưới, bãi đỗ xe', '7h-22h hàng ngày', 'Hủy trước 24h được hoàn 100%', '2025-04-17 10:14:19', 5, 10.76081571, 106.69936835, '11', 'trong'),
(12, 'Sân Khánh Hội', 'Đ. Số 48, Phường 3, Quận 4, Hồ Chí Minh, Việt Nam', 850000.00, 'images/san10.jpg', '68m x 105m', 'Đèn LED, khán đài, phòng thay đồ, nhà vệ sinh', '6h-23h hàng ngày', 'Hủy trước 48h được hoàn 80%', '2025-04-17 10:14:19', 5, 10.75683298, 106.53330000, '11', 'bao_tri');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `id` int(11) NOT NULL,
  `ten_dang_nhap` varchar(50) NOT NULL,
  `ten_doi_bong` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(12) NOT NULL,
  `nguoi_dai_dien` varchar(255) DEFAULT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp(),
  `vai_tro` varchar(20) DEFAULT 'khachhang',
  `remember_token` varchar(255) DEFAULT NULL,
  `trang_thai` varchar(20) DEFAULT 'Hoạt động',
  `anh_dai_dien` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`id`, `ten_dang_nhap`, `ten_doi_bong`, `email`, `so_dien_thoai`, `nguoi_dai_dien`, `mat_khau`, `ngay_tao`, `vai_tro`, `remember_token`, `trang_thai`, `anh_dai_dien`) VALUES
(1, 'phong', 'FC IUH', 'tranhohaiphong@gmail.com', '0854540236', 'Hải Phong', '$2y$10$aFRp.r5hxbN.dGBORgDInObotP/hhHvX1TFxs3NPN4E.V.eBCfdOa', '2025-04-22 16:20:07', 'khachhang', NULL, 'Hoạt động', 'uploads/avatars/avatar_1_1748385236.jpg'),
(9, 'kien2', '', 'zonline145z@gmail.com', '8923758275', '', '$2y$10$V/uQ2iLFld6KjZvp9sDJt.dDXjZABk1Gy0YV1N8W2/6bYaDmD2I9W', '2025-04-22 16:54:08', 'admin', NULL, 'Hoạt động', NULL),
(12, 'phong2', 'FC IUH', '', '0854540236', 'Hải Phong', '$2y$10$qvL4qamOw1qCsbBmJmba6e/DDJ98MHJcc1VBG1qsME5UbUeETzgQm', '2025-04-26 09:19:45', 'admin', NULL, 'Hoạt động', 'uploads/avatars/avatar_12_1748385186.jpg'),
(15, 'kien', '', 'kien@gmail.com', '0987431526', 'Kiên', '$2y$10$a2/tLo3U7aXiExO4Y8qkM.WmUXJtOIN.Wdnrgdf1kT7MOoe.VGDX2', '2025-05-27 12:40:57', 'khachhang', NULL, 'Hoạt động', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanh_toan`
--

CREATE TABLE `thanh_toan` (
  `id` int(11) NOT NULL,
  `id_dat_san` int(11) NOT NULL,
  `ma_giao_dich` varchar(50) NOT NULL COMMENT 'vnp_TxnRef',
  `vnp_transaction_no` varchar(50) DEFAULT NULL COMMENT 'vnp_TransactionNo từ VNPAY',
  `so_tien` decimal(10,2) NOT NULL,
  `ngay_thanh_toan` datetime NOT NULL,
  `trang_thai_thanh_toan` enum('cho_thanh_toan','thanh_cong','that_bai','hoan_tien') NOT NULL DEFAULT 'cho_thanh_toan',
  `mo_ta` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thanh_toan`
--

INSERT INTO `thanh_toan` (`id`, `id_dat_san`, `ma_giao_dich`, `vnp_transaction_no`, `so_tien`, `ngay_thanh_toan`, `trang_thai_thanh_toan`, `mo_ta`, `created_at`, `updated_at`) VALUES
(1, 46, '1748342428_8167', '14983039', 2000000.00, '2025-05-27 17:42:03', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983039 | Thời gian: 2025-05-27 17:41:29', '2025-05-27 03:42:03', '2025-05-27 03:42:03'),
(4, 47, '1748342881_1648', '14983064', 400000.00, '2025-05-27 17:48:33', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983064 | Thời gian: 2025-05-27 17:49:01', '2025-05-27 03:48:33', '2025-05-27 03:48:33'),
(5, 51, '1748343343_5086', '14983096', 1500000.00, '2025-05-27 17:56:23', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983096 | Thời gian: 2025-05-27 17:56:52', '2025-05-27 03:56:23', '2025-05-27 03:56:23'),
(6, 52, '1748344565_5466', '14983144', 1700000.00, '2025-05-27 18:16:31', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983144 | Thời gian: 2025-05-27 18:17:00', '2025-05-27 04:16:31', '2025-05-27 04:16:31'),
(7, 55, '1748355718_7851', '14983358', 960000.00, '2025-05-27 21:22:38', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983358 | Thời gian: 2025-05-27 21:23:04', '2025-05-27 14:22:38', '2025-05-27 14:22:38'),
(9, 56, '1748356107_1718', '14983371', 3360000.00, '2025-05-27 21:29:15', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983371 | Thời gian: 2025-05-27 21:29:42', '2025-05-27 14:29:15', '2025-05-27 14:29:15'),
(10, 59, '1748358466_9756', '14983487', 960000.00, '2025-05-27 22:08:49', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983487 | Thời gian: 2025-05-27 22:09:17', '2025-05-27 15:08:49', '2025-05-27 15:08:49'),
(11, 64, '1748359222_5744', '14983523', 640000.00, '2025-05-27 22:21:29', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983523 | Thời gian: 2025-05-27 22:21:58', '2025-05-27 15:21:29', '2025-05-27 15:21:29'),
(12, 65, '1748360866_9990', '14983582', 960000.00, '2025-05-27 22:48:22', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983582 | Thời gian: 2025-05-27 22:48:50', '2025-05-27 15:48:22', '2025-05-27 15:48:22'),
(13, 69, '1748364560_7597', '14983683', 320000.00, '2025-05-27 23:50:27', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983683 | Thời gian: 2025-05-27 23:50:56', '2025-05-27 16:50:27', '2025-05-27 16:50:27'),
(14, 78, '1748367218_6785', '14983782', 800000.00, '2025-05-28 00:35:52', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983782 | Thời gian: 2025-05-28 00:36:21', '2025-05-27 17:35:52', '2025-05-27 17:35:52'),
(15, 81, '1748368128_4816', '14983803', 640000.00, '2025-05-28 00:49:23', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983803 | Thời gian: 2025-05-28 00:49:51', '2025-05-27 17:49:23', '2025-05-27 17:49:23'),
(16, 82, 'WALLET_1748372349_3049', NULL, 1448000.00, '2025-05-28 01:59:09', 'thanh_cong', 'Thanh toán qua ví điện tử | Thời gian: 2025-05-28 01:59:09', '2025-05-27 18:59:09', '2025-05-27 18:59:09'),
(17, 83, '1748372697_3909', '14983909', 320000.00, '2025-05-28 02:05:30', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983909 | Thời gian: 2025-05-28 02:05:59', '2025-05-27 19:05:30', '2025-05-27 19:05:30'),
(18, 84, '1748373608_1753', '14983929', 480000.00, '2025-05-28 02:24:35', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14983929 | Thời gian: 2025-05-28 02:22:30', '2025-05-27 19:24:35', '2025-05-27 19:24:35'),
(19, 97, '1748384494_6553', '14984074', 320000.00, '2025-05-28 05:23:14', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14984074 | Thời gian: 2025-05-28 05:23:41', '2025-05-27 22:23:14', '2025-05-27 22:23:14'),
(20, 100, '1748385424_6336', '14984077', 320000.00, '2025-05-28 05:37:43', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14984077 | Thời gian: 2025-05-28 05:38:12', '2025-05-27 22:37:43', '2025-05-27 22:37:43'),
(21, 101, '1748385676_7487', '14984080', 960000.00, '2025-05-28 05:42:41', 'thanh_cong', 'Thanh toán qua VNPAY | Ngân hàng: NCB | Mã GD Ngân hàng: VNP14984080 | Thời gian: 2025-05-28 05:43:08', '2025-05-27 22:42:41', '2025-05-27 22:42:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vi_dien_tu`
--

CREATE TABLE `vi_dien_tu` (
  `id_vi` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `so_du` decimal(15,2) DEFAULT 0.00,
  `trang_thai` enum('active','locked','closed') DEFAULT 'active',
  `ngay_tao` datetime DEFAULT current_timestamp(),
  `ngay_cap_nhat` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vi_dien_tu`
--

INSERT INTO `vi_dien_tu` (`id_vi`, `user_id`, `so_du`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 9, 1700000.00, 'active', '2025-05-27 20:20:18', '2025-05-27 20:34:24'),
(6, 1, 5592000.00, 'active', '2025-05-27 22:24:46', '2025-05-28 05:38:03'),
(7, 12, 0.00, 'active', '2025-05-28 02:04:45', '2025-05-28 02:04:45');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chusan`
--
ALTER TABLE `chusan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_chusan` (`email_chusan`);

--
-- Chỉ mục cho bảng `hoan_tien`
--
ALTER TABLE `hoan_tien`
  ADD PRIMARY KEY (`id_hoan_tien`),
  ADD KEY `fk_hoan_tien_dat_san` (`id_dat_san`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `lich_dat_san`
--
ALTER TABLE `lich_dat_san`
  ADD PRIMARY KEY (`id_dat_san`),
  ADD KEY `fk_lich_dat_san_san_bong` (`ma_san`),
  ADD KEY `fk_lich_dat_san_taikhoan` (`user_id`);

--
-- Chỉ mục cho bảng `lich_su_giao_dich_vi`
--
ALTER TABLE `lich_su_giao_dich_vi`
  ADD PRIMARY KEY (`id_giao_dich`),
  ADD UNIQUE KEY `ma_giao_dich` (`ma_giao_dich`),
  ADD KEY `id_vi` (`id_vi`),
  ADD KEY `idx_ma_giao_dich` (`ma_giao_dich`),
  ADD KEY `idx_trang_thai` (`trang_thai`),
  ADD KEY `idx_ngay_tao` (`ngay_tao`);

--
-- Chỉ mục cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `san_bong`
--
ALTER TABLE `san_bong`
  ADD PRIMARY KEY (`ma_san`),
  ADD KEY `fk_san_bong_chusan` (`chusan_id`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ten_dang_nhap` (`ten_dang_nhap`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `thanh_toan`
--
ALTER TABLE `thanh_toan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_ma_giao_dich` (`ma_giao_dich`),
  ADD KEY `id_dat_san` (`id_dat_san`);

--
-- Chỉ mục cho bảng `vi_dien_tu`
--
ALTER TABLE `vi_dien_tu`
  ADD PRIMARY KEY (`id_vi`),
  ADD UNIQUE KEY `unique_user_wallet` (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `chusan`
--
ALTER TABLE `chusan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `hoan_tien`
--
ALTER TABLE `hoan_tien`
  MODIFY `id_hoan_tien` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `lich_dat_san`
--
ALTER TABLE `lich_dat_san`
  MODIFY `id_dat_san` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT cho bảng `lich_su_giao_dich_vi`
--
ALTER TABLE `lich_su_giao_dich_vi`
  MODIFY `id_giao_dich` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `san_bong`
--
ALTER TABLE `san_bong`
  MODIFY `ma_san` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `thanh_toan`
--
ALTER TABLE `thanh_toan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `vi_dien_tu`
--
ALTER TABLE `vi_dien_tu`
  MODIFY `id_vi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `hoan_tien`
--
ALTER TABLE `hoan_tien`
  ADD CONSTRAINT `fk_hoan_tien_dat_san` FOREIGN KEY (`id_dat_san`) REFERENCES `lich_dat_san` (`id_dat_san`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `san_bong`
--
ALTER TABLE `san_bong`
  ADD CONSTRAINT `fk_san_bong_chusan` FOREIGN KEY (`chusan_id`) REFERENCES `chusan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
