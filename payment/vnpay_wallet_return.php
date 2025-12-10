<?php
session_start();
require_once '../class/connect.php';
require_once '../config/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$error_message = '';
$success_message = '';

try {
    if (isset($_GET['vnp_ResponseCode'])) {
        $vnp_ResponseCode = $_GET['vnp_ResponseCode'];
        $vnp_TxnRef = $_GET['vnp_TxnRef'];
        $vnp_Amount = $_GET['vnp_Amount'];
        $vnp_OrderInfo = $_GET['vnp_OrderInfo'];
        $vnp_TransactionNo = $_GET['vnp_TransactionNo'];
        $vnp_BankCode = $_GET['vnp_BankCode'];
        $vnp_PayDate = $_GET['vnp_PayDate'];

        // Kiểm tra chữ ký
        $inputData = array();
        foreach ($_GET as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        
        // Xác thực chữ ký
        if ($secureHash == $_GET['vnp_SecureHash']) {
            // Tìm giao dịch trong database
            $stmt = $pdo_conn->prepare("
                SELECT lsgd.*, vdt.so_du, vdt.user_id 
                FROM lich_su_giao_dich_vi lsgd
                JOIN vi_dien_tu vdt ON lsgd.id_vi = vdt.id_vi
                WHERE lsgd.ma_giao_dich = :ma_giao_dich
                AND lsgd.trang_thai = 'cho_duyet'
            ");
            $stmt->bindParam(':ma_giao_dich', $vnp_TxnRef, PDO::PARAM_STR);
            $stmt->execute();
            $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($transaction) {
                $pdo_conn->beginTransaction();

                try {
                    if ($vnp_ResponseCode == '00') {
                        // Cập nhật số dư ví
                        $so_tien = $vnp_Amount / 100; // Chuyển về VND
                        $so_du_moi = $transaction['so_du'] + $so_tien;
                        
                        $stmt = $pdo_conn->prepare("
                            UPDATE vi_dien_tu 
                            SET so_du = :so_du_moi 
                            WHERE id_vi = :id_vi
                        ");
                        $stmt->bindParam(':so_du_moi', $so_du_moi, PDO::PARAM_STR);
                        $stmt->bindParam(':id_vi', $transaction['id_vi'], PDO::PARAM_INT);
                        $stmt->execute();

                        // Cập nhật trạng thái giao dịch
                        $stmt = $pdo_conn->prepare("
                            UPDATE lich_su_giao_dich_vi 
                            SET trang_thai = 'thanh_cong',
                                mo_ta = CONCAT(mo_ta, ' - Thanh toán thành công qua ', :bank_code)
                            WHERE id_giao_dich = :id_giao_dich
                        ");
                        $stmt->bindParam(':bank_code', $vnp_BankCode, PDO::PARAM_STR);
                        $stmt->bindParam(':id_giao_dich', $transaction['id_giao_dich'], PDO::PARAM_INT);
                        $stmt->execute();

                        $pdo_conn->commit();
                        $success_message = "Nạp tiền thành công! Số dư của bạn đã được cập nhật.";
                    } else {
                        // Cập nhật trạng thái giao dịch thất bại
                        $stmt = $pdo_conn->prepare("
                            UPDATE lich_su_giao_dich_vi 
                            SET trang_thai = 'that_bai',
                                mo_ta = CONCAT(mo_ta, ' - Giao dịch thất bại: ', :response_code)
                            WHERE id_giao_dich = :id_giao_dich
                        ");
                        $stmt->bindParam(':response_code', $vnp_ResponseCode, PDO::PARAM_STR);
                        $stmt->bindParam(':id_giao_dich', $transaction['id_giao_dich'], PDO::PARAM_INT);
                        $stmt->execute();

                        $pdo_conn->commit();
                        $error_message = "Giao dịch thất bại! Vui lòng thử lại sau.";
                    }
                } catch (Exception $e) {
                    $pdo_conn->rollBack();
                    error_log("Lỗi xử lý giao dịch: " . $e->getMessage());
                    $error_message = "Đã có lỗi xảy ra trong quá trình xử lý giao dịch.";
                }
            } else {
                $error_message = "Không tìm thấy thông tin giao dịch!";
            }
        } else {
            $error_message = "Chữ ký không hợp lệ!";
        }
    } else {
        $error_message = "Không nhận được thông tin từ VNPAY!";
    }
} catch (Exception $e) {
    error_log("Lỗi xử lý callback VNPAY: " . $e->getMessage());
    $error_message = "Đã có lỗi xảy ra. Vui lòng thử lại sau.";
}

// Lưu thông báo vào session và chuyển hướng về trang ví
if ($error_message) {
    $_SESSION['error_message'] = $error_message;
} else {
    $_SESSION['success_message'] = $success_message;
}

header("Location: ../khachhang/vi-dien-tu.php");
exit(); 