<?php
session_start();
require_once 'class/connect.php'; // Đảm bảo đường dẫn đúng

$error_message = '';
$danh_sach_san = [];
$loai_san_filter = isset($_GET['loai_san']) ? trim($_GET['loai_san']) : '';
$quan_filter = isset($_GET['quan']) ? trim($_GET['quan']) : '';

// Phân trang
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 6; // Số sân hiển thị trên mỗi trang
$offset = ($page - 1) * $records_per_page;

try {
    if (isset($pdo_conn) && $pdo_conn instanceof PDO) {
        // SQL để đếm tổng số bản ghi
        $sql_count = "SELECT COUNT(*) FROM san_bong";
        $sql_data = "SELECT * FROM san_bong";
        $params_data = [];
        $params_count = [];
        $where_clauses = [];

        // Lọc theo loại sân
        if (!empty($loai_san_filter)) {
            $where_clauses[] = "loai_san = :loai_san_filter";
            $params_data[':loai_san_filter'] = $loai_san_filter;
            $params_count[':loai_san_filter'] = $loai_san_filter;
        }

        // Lọc theo quận
        if (!empty($quan_filter)) {
            $where_clauses[] = "vi_tri LIKE :quan_filter";
            $params_data[':quan_filter'] = '%' . $quan_filter . '%';
            $params_count[':quan_filter'] = '%' . $quan_filter . '%';
        }

        // Thêm điều kiện WHERE nếu có bộ lọc
        if (!empty($where_clauses)) {
            $sql_count .= " WHERE " . implode(" AND ", $where_clauses);
            $sql_data .= " WHERE " . implode(" AND ", $where_clauses);
        }

        // Lấy tổng số bản ghi
        $stmt_count = $pdo_conn->prepare($sql_count);
        $stmt_count->execute($params_count);
        $total_records = $stmt_count->fetchColumn();
        $total_pages = ceil($total_records / $records_per_page);

        // Lấy dữ liệu sân bóng với phân trang
        $sql_data .= " ORDER BY ma_san DESC LIMIT :limit OFFSET :offset";
        $stmt_data = $pdo_conn->prepare($sql_data);
        $stmt_data->bindParam(':limit', $records_per_page, PDO::PARAM_INT);
        $stmt_data->bindParam(':offset', $offset, PDO::PARAM_INT);

        if (!empty($loai_san_filter)) {
            $stmt_data->bindParam(':loai_san_filter', $loai_san_filter, PDO::PARAM_STR);
        }
        if (!empty($quan_filter)) {
            $stmt_data->bindParam(':quan_filter', $params_data[':quan_filter'], PDO::PARAM_STR);
        }

        $stmt_data->execute();
        $danh_sach_san = $stmt_data->fetchAll(PDO::FETCH_ASSOC);

        // Danh sách quận
        $danh_sach_quan = [
            'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5', 'Quận 6', 'Quận 7',
            'Quận 8', 'Quận 9', 'Quận 10', 'Quận 11', 'Quận 12', 'Quận Bình Thạnh',
            'Quận Gò Vấp', 'Quận Phú Nhuận', 'Quận Tân Bình', 'Quận Tân Phú', 'Quận Thủ Đức'
        ];
    } else {
        $error_message = "Không thể kết nối đến cơ sở dữ liệu.";
    }
} catch (PDOException $e) {
    $error_message = "Lỗi khi tải danh sách sân: " . $e->getMessage();
    error_log("Lỗi PDO: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Danh Sách Sân - TOP1DATSAN</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- Thêm SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #222831;
            color: #eeeeee;
        }
        .site-section {
            padding: 4em 0;
        }
        .section-title h2 {
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .1em;
            position: relative;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 60px;
            background-color: #ee1e46;
        }
        .filter-form {
            margin-bottom: 30px;
            text-align: right;
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }
        .filter-form label {
            margin-right: 10px;
            font-weight: bold;
            color: #00adb5;
            align-self: center;
        }
        .filter-form select {
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #393e46;
            background-color: #393e46;
            color: #eeeeee;
            min-width: 200px;
        }
        .san-card {
            background-color: #ffffff;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: #333;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .san-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .san-card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .san-card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .san-card-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #1a1a1a;
        }
        .san-card-text {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 0.5rem;
        }
        .san-card-price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #ee1e46;
            margin-bottom: 1rem;
        }
        .san-card-status {
            display: inline-block;
            padding: 0.3em 0.6em;
            font-size: 0.8rem;
            font-weight: bold;
            border-radius: 4px;
            margin-right: 10px;
            color: #fff;
        }
        .status-trong { background-color: #28a745; }
        .status-dat_da { background-color: #dc3545; }
        .status-bao_tri { background-color: #ffc107; color: #333; }
        .san-card-footer {
            margin-top: auto;
            padding-top: 15px;
        }
        .san-card .btn-detail {
            background-color: #00adb5;
            border-color: #00adb5;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .san-card .btn-detail:hover {
            background-color: #007f85;
        }
        .san-card .btn-detail.disabled {
            background-color: #6c757d;
            border-color: #6c757d;
            cursor: not-allowed;
        }
        .pagination-container {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }
        .pagination .page-item .page-link {
            color: #eeeeee;
            background-color: #393e46;
            border-color: #4e545c;
        }
        .pagination .page-item.active .page-link {
            background-color: #ee1e46;
            border-color: #ee1e46;
            color: #ffffff;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #222831;
            border-color: #4e545c;
        }
        .pagination .page-item .page-link:hover {
            background-color: #4e545c;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="site-wrap">
        <?php include 'menu.php'; ?>

        <div class="site-section">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-md-12 text-center section-title">
                        <h2>Danh Sách Sân</h2>
                    </div>
                </div>

                <form action="danh_sach_san.php" method="get" class="filter-form">
                    <div>
                        <label for="loai_san">Lọc theo loại sân:</label>
                        <select name="loai_san" id="loai_san" onchange="this.form.submit()">
                            <option value="">Tất cả loại sân</option>
                            <option value="5" <?php echo ($loai_san_filter == '5') ? 'selected' : ''; ?>>Sân 5 người</option>
                            <option value="7" <?php echo ($loai_san_filter == '7') ? 'selected' : ''; ?>>Sân 7 người</option>
                            <option value="9" <?php echo ($loai_san_filter == '9') ? 'selected' : ''; ?>>Sân 9 người</option>
                            <option value="11" <?php echo ($loai_san_filter == '11') ? 'selected' : ''; ?>>Sân 11 người</option>
                        </select>
                    </div>
                    <div>
                        <label for="quan">Lọc theo quận:</label>
                        <select name="quan" id="quan" onchange="this.form.submit()">
                            <option value="">Tất cả quận</option>
                            <?php foreach ($danh_sach_quan as $quan): ?>
                                <option value="<?php echo htmlspecialchars($quan); ?>" <?php echo ($quan_filter == $quan) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($quan); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <?php if (empty($danh_sach_san) && !$error_message): ?>
                    <div class="col-12 text-center">
                        <p>Không tìm thấy sân bóng nào phù hợp.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($danh_sach_san as $san): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="san-card">
                                    <?php 
                                    $hinh_anh_path = !empty($san['hinh_anh']) ? htmlspecialchars($san['hinh_anh']) : 'images/default-san.jpg';
                                    ?>
                                    <img src="<?php echo $hinh_anh_path; ?>" class="san-card-img-top" alt="Ảnh sân <?php echo htmlspecialchars($san['ten_san']); ?>">
                                    <div class="san-card-body">
                                        <h5 class="san-card-title"><?php echo htmlspecialchars($san['ten_san']); ?></h5>
                                        <p class="san-card-text"><strong>Vị trí:</strong> <?php echo htmlspecialchars($san['vi_tri']); ?></p>
                                        <p class="san-card-text"><strong>Loại sân:</strong> 
                                            <?php 
                                            $loai_san_display = [
                                                '5' => '5 người',
                                                '7' => '7 người',
                                                '9' => '9 người',
                                                '11' => '11 người'
                                            ];
                                            echo htmlspecialchars($loai_san_display[$san['loai_san']] ?? $san['loai_san']);
                                            ?>
                                        </p>
                                        <p class="san-card-price"><?php echo number_format($san['gia_co_ban'], 0, ',', '.'); ?> VNĐ/giờ</p>
                                        <div class="san-card-footer">
                                            <span class="san-card-status status-<?php echo htmlspecialchars($san['trang_thai']); ?>">
                                                <?php 
                                                $trang_thai_display = [
                                                    'trong' => 'Trống',
                                                    'dat_da' => 'Đã đặt',
                                                    'bao_tri' => 'Bảo trì'
                                                ];
                                                echo htmlspecialchars($trang_thai_display[$san['trang_thai']] ?? ucfirst($san['trang_thai']));
                                                ?>
                                            </span>
                                            <!-- Kiểm tra trạng thái bảo trì để quyết định hiển thị nút -->
                                            <?php if ($san['trang_thai'] === 'bao_tri'): ?>
                                                <button class="btn btn-detail disabled" onclick="showMaintenanceAlert()">Xem chi tiết</button>
                                            <?php else: ?>
                                                <a href="chi_tiet_san.php?ma_san=<?php echo htmlspecialchars($san['ma_san']); ?>" class="btn btn-detail">Xem chi tiết</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Phân trang -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation" class="pagination-container">
                            <ul class="pagination">
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&loai_san=<?php echo urlencode($loai_san_filter); ?>&quan=<?php echo urlencode($quan_filter); ?>" aria-label="Previous">
                                        <span aria-hidden="true">« Trước</span>
                                    </a>
                                </li>
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&loai_san=<?php echo urlencode($loai_san_filter); ?>&quan=<?php echo urlencode($quan_filter); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&loai_san=<?php echo urlencode($loai_san_filter); ?>&quan=<?php echo urlencode($quan_filter); ?>" aria-label="Next">
                                        <span aria-hidden="true">Tiếp »</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/jquery-migrate-3.0.1.min.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/bootstrap-datepicker.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/jquery.fancybox.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Hàm hiển thị thông báo khi sân đang bảo trì
        function showMaintenanceAlert() {
            Swal.fire({
                title: 'Sân Đang Bảo Trì',
                text: 'Sân bóng hiện đang trong trạng thái bảo trì, không thể xem chi tiết. Vui lòng quay lại sau!',
                icon: 'warning',
                confirmButtonText: 'Đóng'
            });
        }
    </script>
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>