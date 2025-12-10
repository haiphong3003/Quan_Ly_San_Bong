<?php
session_start();
require_once('../class/connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_info = null;
$booking_history = [];
$total_bookings = 0;
$is_vip = false;
$error_message = '';

// Cấu hình phân trang
$items_per_page = 6;
$current_page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($current_page - 1) * $items_per_page;

try {
    // Lấy thông tin người dùng
    $stmt = $pdo_conn->prepare("SELECT * FROM taikhoan WHERE id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user_info = $stmt->fetch(PDO::FETCH_ASSOC);

    // Lấy thông tin ví điện tử
    $stmt = $pdo_conn->prepare("SELECT * FROM vi_dien_tu WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $wallet_info = $stmt->fetch(PDO::FETCH_ASSOC);

    // Lấy lịch sử giao dịch ví gần nhất
    if ($wallet_info) {
        $stmt = $pdo_conn->prepare("
            SELECT * FROM lich_su_giao_dich_vi 
            WHERE id_vi = :id_vi 
            ORDER BY ngay_tao DESC 
            LIMIT 5
        ");
        $stmt->bindParam(':id_vi', $wallet_info['id_vi'], PDO::PARAM_INT);
        $stmt->execute();
        $recent_transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng số lần đặt sân
    $stmt = $pdo_conn->prepare("SELECT COUNT(*) FROM lich_dat_san WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $total_bookings = $stmt->fetchColumn();

    // Xác định khách VIP (đặt sân > 5 lần)
    $is_vip = $total_bookings > 5;

    // Xây dựng câu query cơ bản
    $base_query = "
        FROM lich_dat_san lds
        JOIN san_bong sb ON lds.ma_san = sb.ma_san
        WHERE lds.user_id = :user_id
    ";
    
    $where_conditions = [];
    $params = [':user_id' => $user_id];

    // Thêm điều kiện tìm kiếm
    if (!empty($_GET['search_term'])) {
        $where_conditions[] = "sb.ten_san LIKE :search_term";
        $params[':search_term'] = '%' . $_GET['search_term'] . '%';
    }

    if (!empty($_GET['search_date'])) {
        $where_conditions[] = "DATE(lds.ngay_hen) = :search_date";
        $params[':search_date'] = $_GET['search_date'];
    }

    if (!empty($_GET['search_status'])) {
        $where_conditions[] = "lds.trang_thai_dat_san = :search_status";
        $params[':search_status'] = $_GET['search_status'];
    }

    // Ghép các điều kiện WHERE
    $where_clause = implode(" AND ", $where_conditions);
    if (!empty($where_clause)) {
        $base_query .= " AND " . $where_clause;
    }

    // Đếm tổng số bản ghi
    $count_query = "SELECT COUNT(*) " . $base_query;
    $stmt = $pdo_conn->prepare($count_query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    $total_records = (int)$stmt->fetchColumn();
    $total_pages = max(1, ceil($total_records / $items_per_page));
    $current_page = min($current_page, $total_pages);

    // Tính lại offset sau khi đã điều chỉnh current_page
    $offset = ($current_page - 1) * $items_per_page;

    // Query lấy dữ liệu với phân trang
    $query = "SELECT lds.*, sb.ten_san, sb.hinh_anh " . $base_query . " 
              ORDER BY 
                CASE lds.trang_thai_dat_san
                    WHEN 'cho_xac_nhan' THEN 1
                    WHEN 'da_xac_nhan' THEN 2
                    WHEN 'hoan_thanh' THEN 3
                    WHEN 'da_huy_boi_khach' THEN 4
                    WHEN 'da_huy_boi_san' THEN 5
                    ELSE 6
                END,
                lds.ngay_hen DESC,
                lds.gio_bat_dau DESC,
                lds.id_dat_san DESC
              LIMIT :offset, :limit";

    $stmt = $pdo_conn->prepare($query);
    
    // Bind các tham số tìm kiếm
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    // Bind các tham số phân trang
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
    
    $stmt->execute();
    $booking_history = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    $error_message = "Đã có lỗi xảy ra khi lấy thông tin. Vui lòng thử lại sau.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ của tôi - Top 1 Đặt Sân</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="../fonts/icomoon/style.css">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/jquery-ui.css">
    <link rel="stylesheet" href="../css/owl.carousel.min.css">
    <link rel="stylesheet" href="../css/owl.theme.default.min.css">
    <link rel="stylesheet" href="../css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="../css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="../fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="../css/aos.css">
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .profile-section {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            border-radius: 8px;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 10px;
            background: linear-gradient(45deg, #007bff, #6610f2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .profile-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        .edit-profile-btn {
            display: inline-block;
            padding: 8px 20px;
            background: #007bff;
            color: #fff;
            border-radius: 25px;
            text-decoration: none;
            margin-top: 10px;
            transition: all 0.3s ease;
        }
        .edit-profile-btn:hover {
            background: #0056b3;
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
        }
        .edit-profile-btn i {
            margin-right: 5px;
        }
        .vip-badge {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(45deg, #ffd700, #ffa500);
            color: #000;
            border-radius: 25px;
            font-weight: bold;
            margin-top: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .vip-badge i {
            margin-right: 5px;
            color: #fff;
        }
        .booking-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
            transition: transform 0.3s ease;
            height: 100%; /* Ensure all cards have the same height */
        }
        
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .booking-card .card-header {
            background: #f8f9fa;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .booking-card .card-body {
            padding: 15px;
        }

        .san-image {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
        }

        .san-image img {
            transition: transform 0.3s ease;
        }

        .san-image:hover img {
            transform: scale(1.05);
        }

        .booking-info {
            margin-top: 15px;
        }

        .booking-info p {
            margin-bottom: 8px;
            color: #666;
        }

        .booking-info strong {
            color: #333;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-cho_xac_nhan { background: #ffc107; color: #000; }
        .status-da_xac_nhan { background: #28a745; color: #fff; }
        .status-da_huy { background: #dc3545; color: #fff; }
        .status-hoan_thanh { background: #17a2b8; color: #fff; }
        .profile-info {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .profile-info h4 {
            color: #2c3e50;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }
        .profile-info p {
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 15px;
        }
        .profile-info strong {
            color: #1a237e;
            font-weight: 600;
        }
        .search-section {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .search-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-form .form-group {
            flex: 1;
            min-width: 200px;
        }

        .search-form input,
        .search-form select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .search-form .btn-search {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-form .btn-search:hover {
            background: #0056b3;
        }

        .search-form .btn-reset {
            background: #6c757d;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-form .btn-reset:hover {
            background: #5a6268;
        }

        .booking-card .card-header h5 {
            color: #2c3e50;
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-shadow: 1px 1px 1px rgba(0,0,0,0.1);
        }

        .booking-card .card-header h5:hover {
            color: #3498db;
            transition: color 0.3s ease;
        }

        .btn-huy {
            padding: 5px 15px;
            font-size: 0.85rem;
            background-color: #dc3545;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        .btn-huy:hover {
            background-color: #c82333;
            transform: translateY(-1px);
        }

        .btn-huy:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        .card-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Thêm style cho phần ví điện tử */
        .wallet-section {
            background: linear-gradient(45deg, #2c3e50, #3498db);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .wallet-balance {
            font-size: 1.8rem;
            font-weight: bold;
            margin: 8px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .wallet-actions {
            margin-top: 20px;
        }

        .wallet-transaction {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: transform 0.3s ease;
        }

        .wallet-transaction:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .transaction-amount.positive {
            color: #2ecc71;
        }

        .transaction-amount.negative {
            color: #e74c3c;
        }

        .wallet-btn {
            background: white;
            color: #2c3e50;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
            margin-right: 10px;
        }

        .wallet-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            color: #2c3e50;
            text-decoration: none;
        }

        /* Thêm style cho phân trang */
        .pagination-container {
            margin-top: 2rem;
        }
        .page-link {
            color: #2c3e50;
            border-color: #dee2e6;
            margin: 0 2px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .page-link:hover {
            color: #fff;
            background-color: #3498db;
            border-color: #3498db;
        }
        .page-item.active .page-link {
            background-color: #2c3e50;
            border-color: #2c3e50;
        }
        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
            clear: both;
        }
        .col-md-4 {
            position: relative;
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }
    </style>
</head>
<body>
    <div class="site-wrap">
        <?php include 'menu_khachhang.php'; ?>

        <div class="site-section">
            <div class="container-fluid px-4">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-3">
                        <!-- Thông tin cá nhân -->
                        <div class="profile-section">
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <?php 
                                    if (!empty($user_info['anh_dai_dien'])) {
                                        echo '<img src="../' . htmlspecialchars($user_info['anh_dai_dien']) . '" alt="Avatar" class="img-fluid rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">';
                                    } else {
                                        echo strtoupper(substr($user_info['ten_dang_nhap'], 0, 1));
                                    }
                                    ?>
                                </div>
                                <h2><?php echo htmlspecialchars($user_info['ten_dang_nhap']); ?></h2>
                                <p class="text-muted"><?php echo !empty($user_info['ten_doi_bong']) ? htmlspecialchars($user_info['ten_doi_bong']) : 'Chưa có tên đội bóng'; ?></p>
                                <a href="sua_ho_so.php" class="edit-profile-btn">
                                    <i class="icon-pencil"></i> Sửa hồ sơ
                                </a>
                                <?php if ($is_vip): ?>
                                    <div class="vip-badge">
                                        <i class="icon-star"></i> Khách hàng VIP
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Ví điện tử -->
                            <div class="wallet-section">
                                <h3>Ví điện tử</h3>
                                <div class="wallet-balance">
                                    <?php if ($wallet_info): ?>
                                        <?php echo number_format($wallet_info['so_du'], 0, ',', '.'); ?> VNĐ
                                    <?php else: ?>
                                        0 VNĐ
                                    <?php endif; ?>
                                </div>
                                <div class="wallet-actions">
                                    <?php if ($wallet_info): ?>
                                        <a href="vi-dien-tu.php?action=nap_tien" class="wallet-btn">
                                            <i class="icon-plus"></i> Nạp tiền
                                        </a>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($recent_transactions)): ?>
                                    <div class="recent-transactions mt-4">
                                        <h5>Giao dịch gần đây</h5>
                                        <?php foreach ($recent_transactions as $transaction): ?>
                                            <div class="wallet-transaction">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <?php
                                                        switch($transaction['loai_giao_dich']) {
                                                            case 'nap_tien':
                                                                echo '<i class="icon-plus-circle"></i> Nạp tiền';
                                                                break;
                                                            case 'thanh_toan':
                                                                echo '<i class="icon-shopping-cart"></i> Thanh toán';
                                                                break;
                                                            case 'hoan_tien':
                                                                echo '<i class="icon-refresh"></i> Hoàn tiền';
                                                                break;
                                                        }
                                                        ?>
                                                    </div>
                                                    <div class="transaction-amount <?php echo ($transaction['loai_giao_dich'] == 'nap_tien' || $transaction['loai_giao_dich'] == 'hoan_tien') ? 'positive' : 'negative'; ?>">
                                                        <?php echo ($transaction['loai_giao_dich'] == 'nap_tien' || $transaction['loai_giao_dich'] == 'hoan_tien' ? '+' : '-') . number_format($transaction['so_tien'], 0, ',', '.'); ?> VNĐ
                                                    </div>
                                                </div>
                                                <small class="text-white-50"><?php echo date('d/m/Y H:i', strtotime($transaction['ngay_tao'])); ?></small>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="profile-section">
                            <h4>Lịch sử đặt sân</h4>
                            
                            <!-- Thêm phần tìm kiếm -->
                            <div class="search-section">
                                <form class="search-form" method="GET" action="">
                                    <div class="form-group">
                                        <input type="text" 
                                               name="search_term" 
                                               placeholder="Tìm theo tên sân..."
                                               value="<?php echo isset($_GET['search_term']) ? htmlspecialchars($_GET['search_term']) : ''; ?>">
                                    </div>
                                    <div class="form-group">
                                        <input type="date" 
                                               name="search_date" 
                                               value="<?php echo isset($_GET['search_date']) ? htmlspecialchars($_GET['search_date']) : ''; ?>">
                                    </div>
                                    <div class="form-group">
                                        <select name="search_status">
                                            <option value="">-- Tất cả trạng thái --</option>
                                            <option value="cho_xac_nhan" <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == 'cho_xac_nhan') ? 'selected' : ''; ?>>Chờ xác nhận</option>
                                            <option value="da_xac_nhan" <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == 'da_xac_nhan') ? 'selected' : ''; ?>>Đã xác nhận</option>
                                            <option value="da_huy_boi_khach" <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == 'da_huy_boi_khach') ? 'selected' : ''; ?>>Đã hủy</option>
                                            <option value="hoan_thanh" <?php echo (isset($_GET['search_status']) && $_GET['search_status'] == 'hoan_thanh') ? 'selected' : ''; ?>>Hoàn thành</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-search">Tìm kiếm</button>
                                    <a href="ho_so.php" class="btn-reset">Đặt lại</a>
                                </form>
                            </div>

                            <div class="row">
                                <?php if (empty($booking_history)): ?>
                                    <div class="col-12">
                                        <p class="text-center">Bạn chưa có lịch sử đặt sân nào.</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($booking_history as $booking): ?>
                                        <div class="col-md-4">
                                            <div class="booking-card">
                                                <div class="card-header d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0"><?php echo htmlspecialchars($booking['ten_san']); ?></h5>
                                                    <?php
                                                    $status_class = '';
                                                    $status_text = '';
                                                    switch($booking['trang_thai_dat_san']) {
                                                        case 'cho_xac_nhan':
                                                            $status_class = 'status-cho_xac_nhan';
                                                            $status_text = 'Chờ xác nhận';
                                                            echo '<button type="button" class="btn-huy" onclick="huyDatSan('.$booking['id_dat_san'].')">
                                                                    Hủy yêu cầu
                                                                  </button>';
                                                            break;
                                                        case 'da_xac_nhan':
                                                            $status_class = 'status-da_xac_nhan';
                                                            $status_text = 'Đã xác nhận';
                                                            break;
                                                        case 'da_huy_boi_khach':
                                                        case 'da_huy_boi_san':
                                                            $status_class = 'status-da_huy';
                                                            $status_text = 'Đã hủy';
                                                            break;
                                                        case 'hoan_thanh':
                                                            $status_class = 'status-hoan_thanh';
                                                            $status_text = 'Hoàn thành';
                                                            break;
                                                        default:
                                                            $status_class = '';
                                                            $status_text = ucfirst($booking['trang_thai_dat_san']);
                                                    }
                                                    ?>
                                                    <span class="status-badge <?php echo $status_class; ?>">
                                                        <?php echo $status_text; ?>
                                                    </span>
                                                </div>
                                                <div class="card-body">
                                                    <?php
                                                    $hinh_anh_path = !empty($booking['hinh_anh']) ? '../images/' . basename($booking['hinh_anh']) : '../images/default-san.jpg';
                                                    ?>
                                                    <div class="san-image mb-3">
                                                        <img src="<?php echo htmlspecialchars($hinh_anh_path); ?>" 
                                                             alt="Hình ảnh <?php echo htmlspecialchars($booking['ten_san']); ?>"
                                                             class="img-fluid rounded"
                                                             style="width: 100%; height: 200px; object-fit: cover;">
                                                    </div>
                                                    <div class="booking-info">
                                                        <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y', strtotime($booking['ngay_hen'])); ?></p>
                                                        <p><strong>Thời gian:</strong> <?php echo date('H:i', strtotime($booking['gio_bat_dau'])) . ' - ' . date('H:i', strtotime($booking['gio_ket_thuc'])); ?></p>
                                                        <div class="total-price">
                                                            <strong>Tổng tiền:</strong> <?php echo number_format($booking['tong_tien'], 0, ',', '.'); ?> VNĐ
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <!-- Phân trang -->
                            <?php if ($total_pages > 1): ?>
                            <div class="pagination-container mt-4">
                                <nav aria-label="Điều hướng trang">
                                    <ul class="pagination justify-content-center">
                                        <?php if ($current_page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo ($current_page - 1); ?><?php echo !empty($_GET['search_term']) ? '&search_term=' . htmlspecialchars($_GET['search_term']) : ''; ?><?php echo !empty($_GET['search_date']) ? '&search_date=' . htmlspecialchars($_GET['search_date']) : ''; ?><?php echo !empty($_GET['search_status']) ? '&search_status=' . htmlspecialchars($_GET['search_status']) : ''; ?>" aria-label="Trang trước">
                                                    <span aria-hidden="true">&laquo;</span>
                                                    <span class="sr-only">Trang trước</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php
                                        // Hiển thị tối đa 5 nút trang
                                        $start_page = max(1, $current_page - 2);
                                        $end_page = min($total_pages, $start_page + 4);
                                        $start_page = max(1, $end_page - 4);

                                        for ($i = $start_page; $i <= $end_page; $i++):
                                        ?>
                                            <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($_GET['search_term']) ? '&search_term=' . htmlspecialchars($_GET['search_term']) : ''; ?><?php echo !empty($_GET['search_date']) ? '&search_date=' . htmlspecialchars($_GET['search_date']) : ''; ?><?php echo !empty($_GET['search_status']) ? '&search_status=' . htmlspecialchars($_GET['search_status']) : ''; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($current_page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo ($current_page + 1); ?><?php echo !empty($_GET['search_term']) ? '&search_term=' . htmlspecialchars($_GET['search_term']) : ''; ?><?php echo !empty($_GET['search_date']) ? '&search_date=' . htmlspecialchars($_GET['search_date']) : ''; ?><?php echo !empty($_GET['search_status']) ? '&search_status=' . htmlspecialchars($_GET['search_status']) : ''; ?>" aria-label="Trang sau">
                                                    <span aria-hidden="true">&raquo;</span>
                                                    <span class="sr-only">Trang sau</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/jquery-migrate-3.0.1.min.js"></script>
    <script src="../js/jquery-ui.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/jquery.stellar.min.js"></script>
    <script src="../js/jquery.countdown.min.js"></script>
    <script src="../js/bootstrap-datepicker.min.js"></script>
    <script src="../js/jquery.easing.1.3.js"></script>
    <script src="../js/aos.js"></script>
    <script src="../js/jquery.fancybox.min.js"></script>
    <script src="../js/jquery.sticky.js"></script>
    <script src="../js/main.js"></script>

    <script>
    function huyDatSan(idDatSan) {
        if (!idDatSan) {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: 'Không tìm thấy thông tin đặt sân!'
            });
            return;
        }

        Swal.fire({
            title: 'Xác nhận hủy?',
            text: 'Bạn có chắc chắn muốn hủy yêu cầu đặt sân này?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Có, hủy đặt sân',
            cancelButtonText: 'Không, giữ lại'
        }).then((result) => {
            if (result.isConfirmed) {
                // Disable nút hủy để tránh click nhiều lần
                const btn = document.querySelector(`button[onclick="huyDatSan(${idDatSan})"]`);
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Đang xử lý...';
                }

                // Gửi request hủy đặt sân
                $.ajax({
                    url: 'huy_dat_san.php',
                    type: 'POST',
                    data: {
                        id_dat_san: idDatSan
                    },
                    dataType: 'json'
                })
                .done(function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: response.message || 'Có lỗi xảy ra, vui lòng thử lại!'
                        });
                        if (btn) {
                            btn.disabled = false;
                            btn.textContent = 'Hủy yêu cầu';
                        }
                    }
                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi kết nối!',
                        text: 'Không thể kết nối đến máy chủ. Vui lòng thử lại sau!'
                    });
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Hủy yêu cầu';
                    }
                });
            }
        });
    }
    </script>

    <!-- Thêm thư viện SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html> 

