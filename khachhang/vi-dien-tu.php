<?php
session_start();
require_once '../class/connect.php';
require_once '../config/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

// Lấy hoặc tạo ví cho user
try {
    $stmt = $pdo_conn->prepare("SELECT * FROM vi_dien_tu WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$wallet) {
        // Tạo ví mới nếu chưa có
        $stmt = $pdo_conn->prepare("INSERT INTO vi_dien_tu (user_id, so_du) VALUES (:user_id, 0)");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        $stmt = $pdo_conn->prepare("SELECT * FROM vi_dien_tu WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $wallet = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy lịch sử giao dịch
    $stmt = $pdo_conn->prepare("
        SELECT * FROM lich_su_giao_dich_vi 
        WHERE id_vi = :id_vi 
        ORDER BY ngay_tao DESC 
        LIMIT 10
    ");
    $stmt->bindParam(':id_vi', $wallet['id_vi'], PDO::PARAM_INT);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    error_log("Lỗi database: " . $e->getMessage());
    $error_message = "Đã có lỗi xảy ra. Vui lòng thử lại sau.";
}

// Xử lý nạp tiền
if (isset($_POST['nap_tien'])) {
    $so_tien = filter_input(INPUT_POST, 'so_tien', FILTER_VALIDATE_FLOAT);
    
    if ($so_tien && $so_tien > 0) {
        try {
            // Tạo mã giao dịch
            $ma_giao_dich = date('YmdHis') . "_" . rand(1000,9999);
            
            // Tạo URL thanh toán VNPAY
            $vnp_OrderInfo = 'Nap tien vao vi dien tu';
            $vnp_Amount = $so_tien * 100; // Convert to VND cents
            $inputData = array(
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $vnp_TmnCode,
                "vnp_Amount" => $vnp_Amount,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date('YmdHis'),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $_SERVER['REMOTE_ADDR'],
                "vnp_Locale" => "vn",
                "vnp_OrderInfo" => $vnp_OrderInfo,
                "vnp_OrderType" => "billpayment",
                "vnp_ReturnUrl" => $vnp_Returnurl,
                "vnp_TxnRef" => $ma_giao_dich,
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

            // Lưu thông tin giao dịch vào database
            $stmt = $pdo_conn->prepare("
                INSERT INTO lich_su_giao_dich_vi 
                (id_vi, loai_giao_dich, so_tien, so_du_truoc, so_du_sau, ma_giao_dich, mo_ta) 
                VALUES 
                (:id_vi, 'nap_tien', :so_tien, :so_du_truoc, :so_du_sau, :ma_giao_dich, :mo_ta)
            ");

            $so_du_truoc = $wallet['so_du'];
            $so_du_sau = $so_du_truoc + $so_tien;
            $mo_ta = "Nạp tiền qua VNPAY";

            $stmt->bindParam(':id_vi', $wallet['id_vi'], PDO::PARAM_INT);
            $stmt->bindParam(':so_tien', $so_tien, PDO::PARAM_STR);
            $stmt->bindParam(':so_du_truoc', $so_du_truoc, PDO::PARAM_STR);
            $stmt->bindParam(':so_du_sau', $so_du_sau, PDO::PARAM_STR);
            $stmt->bindParam(':ma_giao_dich', $ma_giao_dich, PDO::PARAM_STR);
            $stmt->bindParam(':mo_ta', $mo_ta, PDO::PARAM_STR);
            $stmt->execute();

            // Chuyển hướng đến trang thanh toán VNPAY
            header('Location: ' . $vnp_Url);
            exit();
        } catch(PDOException $e) {
            error_log("Lỗi database: " . $e->getMessage());
            $error_message = "Đã có lỗi xảy ra khi xử lý giao dịch. Vui lòng thử lại sau.";
        }
    } else {
        $error_message = "Vui lòng nhập số tiền hợp lệ.";
    }
}

$page_title = 'Ví điện tử - TOP1DATSAN';
$base_url = '..';
$additional_css = ['/css/wallet.css'];
require_once '../includes/header.php';
?>

<div class="container wallet-container">
    <?php if ($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <!-- Thông tin số dư -->
    <div class="balance-card">
        <h3>Số dư ví</h3>
        <h2 class="display-4"><?php echo number_format($wallet['so_du'], 0, ',', '.'); ?> VNĐ</h2>
        <p>Cập nhật lần cuối: <?php echo date('d/m/Y H:i', strtotime($wallet['ngay_cap_nhat'])); ?></p>
    </div>

    <!-- Form nạp tiền -->
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="card-title">Nạp tiền vào ví</h4>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="so_tien">Số tiền muốn nạp (VNĐ)</label>
                    <input type="number" class="form-control" id="so_tien" name="so_tien" min="10000" step="10000" required>
                    <small class="form-text text-muted">Số tiền tối thiểu là 10,000 VNĐ</small>
                </div>
                <button type="submit" name="nap_tien" class="btn btn-primary">
                    <i class="fas fa-wallet"></i> Nạp tiền qua VNPAY
                </button>
            </form>
        </div>
    </div>

    <!-- Lịch sử giao dịch -->
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Lịch sử giao dịch</h4>
            <?php if (empty($transactions)): ?>
                <p class="text-muted">Chưa có giao dịch nào.</p>
            <?php else: ?>
                <?php foreach ($transactions as $transaction): ?>
                    <div class="transaction-item <?php echo $transaction['loai_giao_dich']; ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1">
                                    <?php
                                    switch($transaction['loai_giao_dich']) {
                                        case 'nap_tien':
                                            echo '<i class="fas fa-plus-circle text-success"></i> Nạp tiền';
                                            break;
                                        case 'thanh_toan':
                                            echo '<i class="fas fa-shopping-cart text-danger"></i> Thanh toán';
                                            break;
                                        case 'hoan_tien':
                                            echo '<i class="fas fa-undo text-warning"></i> Hoàn tiền';
                                            break;
                                        case 'rut_tien':
                                            echo '<i class="fas fa-minus-circle text-danger"></i> Rút tiền';
                                            break;
                                    }
                                    ?>
                                </h5>
                                <small class="text-muted">
                                    Mã GD: <?php echo htmlspecialchars($transaction['ma_giao_dich']); ?>
                                </small>
                            </div>
                            <div class="text-right">
                                <h5 class="mb-1 <?php echo $transaction['loai_giao_dich'] == 'nap_tien' || $transaction['loai_giao_dich'] == 'hoan_tien' ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo ($transaction['loai_giao_dich'] == 'nap_tien' || $transaction['loai_giao_dich'] == 'hoan_tien' ? '+' : '-') . number_format($transaction['so_tien'], 0, ',', '.'); ?> VNĐ
                                </h5>
                                <small class="text-muted">
                                    <?php echo date('d/m/Y H:i', strtotime($transaction['ngay_tao'])); ?>
                                </small>
                            </div>
                        </div>
                        <?php if ($transaction['mo_ta']): ?>
                            <small class="text-muted d-block mt-2"><?php echo htmlspecialchars($transaction['mo_ta']); ?></small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?> 