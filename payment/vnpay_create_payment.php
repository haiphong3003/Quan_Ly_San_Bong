<?php
session_start();
require_once(dirname(__FILE__) . '/../config/config.php');

// Kiểm tra xem có thông tin đặt sân trong session không
if (!isset($_SESSION['booking_info'])) {
    header('Location: ../danh_sach_san.php');
    exit();
}

$booking_info = $_SESSION['booking_info'];

// Tạo mã giao dịch
$txnRef = time() . "_" . rand(1000,9999);

try {
    // Lưu thông tin đặt sân vào CSDL với trạng thái chờ thanh toán
    $sql_insert = "INSERT INTO lich_dat_san 
                    (ma_san, user_id, ten_nguoi_dat, sdt_nguoi_dat, email_nguoi_dat, 
                    ngay_hen, gio_bat_dau, gio_ket_thuc, tong_tien, ghi_chu, 
                    trang_thai_dat_san, ma_giao_dich) 
                    VALUES 
                    (:ma_san, :user_id, :ten_nguoi_dat, :sdt_nguoi_dat, :email_nguoi_dat,
                    :ngay_hen, :gio_bat_dau, :gio_ket_thuc, :tong_tien, :ghi_chu,
                    'cho_thanh_toan', :ma_giao_dich)";

    $stmt = $pdo_conn->prepare($sql_insert);
    $stmt->execute([
        ':ma_san' => $booking_info['ma_san'],
        ':user_id' => $booking_info['user_id'],
        ':ten_nguoi_dat' => $booking_info['ten_nguoi_dat'],
        ':sdt_nguoi_dat' => $booking_info['sdt_nguoi_dat'],
        ':email_nguoi_dat' => $booking_info['email_nguoi_dat'],
        ':ngay_hen' => $booking_info['ngay_hen'],
        ':gio_bat_dau' => $booking_info['gio_bat_dau'],
        ':gio_ket_thuc' => $booking_info['gio_ket_thuc'],
        ':tong_tien' => $booking_info['tong_tien'],
        ':ghi_chu' => $booking_info['ghi_chu'],
        ':ma_giao_dich' => $txnRef
    ]);

    $booking_id = $pdo_conn->lastInsertId();

    // Cấu hình thanh toán VNPAY
    $vnp_TmnCode = VNPAY_TMN_CODE;
    $vnp_HashSecret = VNPAY_HASH_SECRET;
    $vnp_Url = VNPAY_URL;
    $vnp_Returnurl = VNPAY_RETURN_URL;

    $vnp_TxnRef = $txnRef;
    $vnp_OrderInfo = 'Thanh toan dat san ' . $booking_info['ma_san'];
    $vnp_OrderType = 'billpayment';
    $vnp_Amount = $booking_info['tong_tien'] * 100; // Nhân 100 vì VNPAY yêu cầu số tiền x100
    $vnp_Locale = 'vn';
    $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

    $inputData = array(
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $vnp_OrderInfo,
        "vnp_OrderType" => $vnp_OrderType,
        "vnp_ReturnUrl" => $vnp_Returnurl,
        "vnp_TxnRef" => $vnp_TxnRef
    );

    ksort($inputData);
    $query = "";
    $i = 0;
    $hashdata = "";
    foreach ($inputData as $key => $value) {
        if ($i == 1) {
            $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
        } else {
            $hashdata .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $query .= urlencode($key) . "=" . urlencode($value) . '&';
    }

    $vnp_Url = $vnp_Url . "?" . $query;
    if (isset($vnp_HashSecret)) {
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
    }

    // Xóa thông tin đặt sân khỏi session vì đã lưu vào CSDL
    unset($_SESSION['booking_info']);

    // Chuyển hướng đến trang thanh toán VNPAY
    header('Location: ' . $vnp_Url);
    exit();
} catch (PDOException $e) {
    error_log("Lỗi khi tạo đơn đặt sân: " . $e->getMessage());
    $_SESSION['error_message'] = "Có lỗi xảy ra khi xử lý đặt sân. Vui lòng thử lại.";
    header('Location: ../khachhang/dat_san.php?ma_san=' . $booking_info['ma_san']);
    exit();
}
?> 
