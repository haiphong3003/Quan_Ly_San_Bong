<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once(dirname(__FILE__) . '/../config/config.php');

// Kiểm tra xem có dữ liệu thanh toán từ VNPAY không
if (!isset($_GET['vnp_SecureHash']) || !isset($_GET['vnp_ResponseCode'])) {
    header('Location: ../khachhang/danh_sach_san.php');
    exit();
}

// VNPAY Config từ file cấu hình
$vnp_HashSecret = VNPAY_HASH_SECRET;

$vnp_SecureHash = $_GET['vnp_SecureHash'];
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
        $hashData = urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

// Lấy thông tin giao dịch từ VNPAY
$vnp_TxnRef = $_GET['vnp_TxnRef'] ?? '';
$vnp_TransactionNo = $_GET['vnp_TransactionNo'] ?? '';
$vnp_Amount = $_GET['vnp_Amount'] ?? 0;
$vnp_ResponseCode = $_GET['vnp_ResponseCode'] ?? '';
$vnp_TransactionStatus = $_GET['vnp_TransactionStatus'] ?? '';
$vnp_BankCode = $_GET['vnp_BankCode'] ?? '';
$vnp_BankTranNo = $_GET['vnp_BankTranNo'] ?? '';
$vnp_PayDate = $_GET['vnp_PayDate'] ?? '';

try {
    if ($secureHash == $vnp_SecureHash) {
        // Check if payment is successful
        if ($vnp_ResponseCode == '00' && $vnp_TransactionStatus == '00') {
            // Start transaction
            $pdo_conn->beginTransaction();
            
            try {
                // Update booking status
                $stmt = $pdo_conn->prepare("UPDATE lich_dat_san 
                                        SET trang_thai_dat_san = 'cho_xac_nhan',
                                            ngay_tao_dat_san = NOW()
                                        WHERE ma_giao_dich = :txn_ref");
                $stmt->bindParam(':txn_ref', $vnp_TxnRef, PDO::PARAM_STR);
                $stmt->execute();

                // Get booking ID
                $stmt = $pdo_conn->prepare("SELECT id_dat_san FROM lich_dat_san WHERE ma_giao_dich = :txn_ref");
                $stmt->bindParam(':txn_ref', $vnp_TxnRef, PDO::PARAM_STR);
                $stmt->execute();
                $booking_id = $stmt->fetchColumn();

                if (!$booking_id) {
                    throw new Exception("Không tìm thấy thông tin đặt sân với mã giao dịch: " . $vnp_TxnRef);
                }

                // Save payment information
                $stmt = $pdo_conn->prepare("INSERT INTO thanh_toan 
                                        (id_dat_san, ma_giao_dich, vnp_transaction_no, so_tien, 
                                        ngay_thanh_toan, trang_thai_thanh_toan, mo_ta)
                                        VALUES 
                                        (:id_dat_san, :ma_giao_dich, :vnp_transaction_no, :so_tien, 
                                        NOW(), :trang_thai_thanh_toan, :mo_ta)");
                
                $mo_ta = sprintf(
                    "Thanh toán qua VNPAY | Ngân hàng: %s | Mã GD Ngân hàng: %s | Thời gian: %s",
                    $vnp_BankCode,
                    $vnp_BankTranNo,
                    date('Y-m-d H:i:s', strtotime($vnp_PayDate))
                );

                $stmt->execute([
                    ':id_dat_san' => $booking_id,
                    ':ma_giao_dich' => $vnp_TxnRef,
                    ':vnp_transaction_no' => $vnp_TransactionNo,
                    ':so_tien' => $vnp_Amount/100, // Chuyển về VNĐ
                    ':trang_thai_thanh_toan' => 'thanh_cong',
                    ':mo_ta' => $mo_ta
                ]);

                $pdo_conn->commit();
                $message = "Yêu cầu đặt sân của bạn đã được gửi thành công. Chúng tôi sẽ liên hệ xác nhận sớm!";
                $status = "success";
            } catch (Exception $e) {
                $pdo_conn->rollBack();
                error_log("Payment processing error: " . $e->getMessage());
                $message = "Lỗi xử lý thanh toán: " . $e->getMessage();
                $status = "error";
            }
        } else {
            // Payment failed
            try {
                // Update booking status
                $stmt = $pdo_conn->prepare("UPDATE lich_dat_san 
                                        SET trang_thai_dat_san = 'da_huy_boi_khach',
                                            ngay_tao_dat_san = NOW()
                                        WHERE ma_giao_dich = :txn_ref");
                $stmt->bindParam(':txn_ref', $vnp_TxnRef, PDO::PARAM_STR);
                $stmt->execute();

                // Get booking ID
                $stmt = $pdo_conn->prepare("SELECT id_dat_san FROM lich_dat_san WHERE ma_giao_dich = :txn_ref");
                $stmt->bindParam(':txn_ref', $vnp_TxnRef, PDO::PARAM_STR);
                $stmt->execute();
                $booking_id = $stmt->fetchColumn();

                if ($booking_id) {
                    // Save failed payment information
                    $stmt = $pdo_conn->prepare("INSERT INTO thanh_toan 
                                            (id_dat_san, ma_giao_dich, vnp_transaction_no, so_tien, 
                                            ngay_thanh_toan, trang_thai_thanh_toan, mo_ta)
                                            VALUES 
                                            (:id_dat_san, :ma_giao_dich, :vnp_transaction_no, :so_tien, 
                                            NOW(), :trang_thai_thanh_toan, :mo_ta)");
                    
                    $mo_ta = sprintf(
                        "Thanh toán thất bại qua VNPAY | Mã lỗi: %s | Ngân hàng: %s | Thời gian: %s",
                        $vnp_ResponseCode,
                        $vnp_BankCode,
                        date('Y-m-d H:i:s', strtotime($vnp_PayDate))
                    );

                    $stmt->execute([
                        ':id_dat_san' => $booking_id,
                        ':ma_giao_dich' => $vnp_TxnRef,
                        ':vnp_transaction_no' => $vnp_TransactionNo,
                        ':so_tien' => $vnp_Amount/100,
                        ':trang_thai_thanh_toan' => 'that_bai',
                        ':mo_ta' => $mo_ta
                    ]);
                }
            } catch (Exception $e) {
                error_log("Error saving failed payment: " . $e->getMessage());
            }
            
            $message = "Thanh toán thất bại! Mã lỗi: " . $vnp_ResponseCode;
            $status = "error";
        }
    } else {
        $message = "Chữ ký không hợp lệ!";
        $status = "error";
        error_log("Invalid VNPAY signature for transaction: " . $vnp_TxnRef);
    }
} catch (Exception $e) {
    $message = "Lỗi xử lý thanh toán: " . $e->getMessage();
    $status = "error";
    error_log("Payment processing error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán VNPAY</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-result {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .success {
            border: 2px solid #28a745;
        }
        .error {
            border: 2px solid #dc3545;
        }
        .payment-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .success .payment-icon {
            color: #28a745;
        }
        .error .payment-icon {
            color: #dc3545;
        }
        .transaction-details {
            margin-top: 20px;
            text-align: left;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-result <?php echo $status; ?>">
            <div class="payment-icon">
                <?php if ($status == 'success'): ?>
                    ✓
                <?php else: ?>
                    ✕
                <?php endif; ?>
            </div>
            <h2><?php echo $message; ?></h2>
            
            <div class="transaction-details">
                <p><strong>Mã giao dịch:</strong> <?php echo htmlspecialchars($vnp_TxnRef); ?></p>
                <p><strong>Số tiền:</strong> <?php echo number_format($vnp_Amount/100, 0, ',', '.'); ?> VNĐ</p>
                <?php if ($status == 'success'): ?>
                    <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($vnp_BankCode); ?></p>
                    <p><strong>Thời gian:</strong> <?php echo date('d/m/Y H:i:s', strtotime($vnp_PayDate)); ?></p>
                <?php endif; ?>
            </div>

            <div class="mt-4">
                <a href="../khachhang/ho_so.php" class="btn btn-primary">Xem hồ sơ</a>
                <a href="../danh_sach_san.php" class="btn btn-secondary">Đặt sân mới</a>
            </div>
        </div>
    </div>
</body>
</html> 