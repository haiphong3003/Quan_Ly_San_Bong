<?php
session_start();
require_once(dirname(__FILE__) . '/../config/config.php');

// Kiểm tra xem có thông tin đặt sân trong session không
if (!isset($_SESSION['booking_info'])) {
    header('Location: ../danh_sach_san.php');
    exit();
}

$booking_info = $_SESSION['booking_info'];
$error_message = '';
$success = false;

try {
    // Kiểm tra số dư ví điện tử của người dùng
    $stmt = $pdo_conn->prepare("SELECT so_du FROM vi_dien_tu WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $booking_info['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$wallet) {
        throw new Exception("Không tìm thấy thông tin ví điện tử của bạn.");
    }

    if ($wallet['so_du'] < $booking_info['tong_tien']) {
        throw new Exception("Số dư trong ví không đủ để thực hiện giao dịch này.");
    }

    // Bắt đầu transaction
    $pdo_conn->beginTransaction();

    try {
        // Tạo mã giao dịch
        $txnRef = "WALLET_" . time() . "_" . rand(1000,9999);

        // Lưu thông tin đặt sân
        $sql_insert = "INSERT INTO lich_dat_san 
                        (ma_san, user_id, ten_nguoi_dat, sdt_nguoi_dat, email_nguoi_dat, 
                        ngay_hen, gio_bat_dau, gio_ket_thuc, tong_tien, ghi_chu, 
                        trang_thai_dat_san, ma_giao_dich) 
                        VALUES 
                        (:ma_san, :user_id, :ten_nguoi_dat, :sdt_nguoi_dat, :email_nguoi_dat,
                        :ngay_hen, :gio_bat_dau, :gio_ket_thuc, :tong_tien, :ghi_chu,
                        'cho_xac_nhan', :ma_giao_dich)";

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

        // Trừ tiền từ ví điện tử
        $stmt = $pdo_conn->prepare("UPDATE vi_dien_tu SET so_du = so_du - :amount WHERE user_id = :user_id");
        $stmt->execute([
            ':amount' => $booking_info['tong_tien'],
            ':user_id' => $booking_info['user_id']
        ]);

        // Lưu lịch sử giao dịch
        $stmt = $pdo_conn->prepare("INSERT INTO thanh_toan 
                                (id_dat_san, ma_giao_dich, so_tien, 
                                ngay_thanh_toan, trang_thai_thanh_toan, mo_ta)
                                VALUES 
                                (:id_dat_san, :ma_giao_dich, :so_tien, 
                                NOW(), :trang_thai_thanh_toan, :mo_ta)");
        
        $mo_ta = "Thanh toán qua ví điện tử | Thời gian: " . date('Y-m-d H:i:s');
        
        $stmt->execute([
            ':id_dat_san' => $booking_id,
            ':ma_giao_dich' => $txnRef,
            ':so_tien' => $booking_info['tong_tien'],
            ':trang_thai_thanh_toan' => 'thanh_cong',
            ':mo_ta' => $mo_ta
        ]);

        $pdo_conn->commit();
        $success = true;
        
        // Lấy số dư còn lại sau khi thanh toán
        $stmt = $pdo_conn->prepare("SELECT so_du FROM vi_dien_tu WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $booking_info['user_id'], PDO::PARAM_INT);
        $stmt->execute();
        $remaining_balance = $stmt->fetchColumn();
        
        unset($_SESSION['booking_info']);

    } catch (Exception $e) {
        $pdo_conn->rollBack();
        throw $e;
    }
} catch (Exception $e) {
    $error_message = $e->getMessage();
    error_log("Lỗi thanh toán ví điện tử: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán - Top 1 Đặt Sân</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .payment-result {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }
        .payment-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .success .payment-icon {
            color: #28a745;
        }
        .error .payment-icon {
            color: #dc3545;
        }
        .transaction-details {
            margin: 2rem 0;
            text-align: left;
        }
        .btn {
            margin: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-result <?php echo $success ? 'success' : 'error'; ?>">
            <div class="payment-icon">
                <?php if ($success): ?>
                    <i class="fas fa-check-circle"></i>
                <?php else: ?>
                    <i class="fas fa-times-circle"></i>
                <?php endif; ?>
            </div>
            
            <?php if ($success): ?>
                <h2>Thanh toán thành công!</h2>
                <p>Yêu cầu đặt sân của bạn đã được gửi thành công. Chúng tôi sẽ liên hệ xác nhận sớm!</p>
                <div class="wallet-info mt-3">
                    <p class="text-success">
                        <i class="fas fa-wallet"></i>
                        Số dư còn lại: <strong><?php echo number_format($remaining_balance, 0, ',', '.'); ?> VNĐ</strong>
                    </p>
                </div>
            <?php else: ?>
                <h2>Thanh toán thất bại!</h2>
                <p><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>

            <div class="mt-4">
                <a href="../khachhang/lich_su_dat_san.php" class="btn btn-primary">Xem lịch sử đặt sân</a>
                <a href="../danh_sach_san.php" class="btn btn-secondary">Đặt sân mới</a>
            </div>
        </div>
    </div>
</body>
</html> 