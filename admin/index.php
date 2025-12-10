<?php
session_start();
require_once '../class/connect.php'; // Đảm bảo đường dẫn đúng

// Kiểm tra đăng nhập và quyền admin/nhanvien
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['vai_tro'], ['admin', 'nhanvien'])) {
    header("Location: ../login.php");
    exit();
}
if (!isset($pdo_conn) || !$pdo_conn instanceof PDO) {
    error_log("FATAL ERROR: PDO connection not available in thong-ke.php");
    die("Lỗi hệ thống: Không thể kết nối đến cơ sở dữ liệu.");
}

// Khởi tạo các biến cho bộ lọc và kết quả
$filter_ngay = $_GET['ngay'] ?? '';
$filter_thang = $_GET['thang'] ?? ''; // Format: YYYY-MM
$filter_nam = $_GET['nam'] ?? '';   // Format: YYYY

$doanh_thu_data = ['tong_doanh_thu' => 0, 'so_luong_don' => 0];
$san_dat_nhieu_nhat_data = [];

// --- Xử lý lấy dữ liệu thống kê ---
$success_message = '';
$error_message = '';

// 1. Thống kê doanh thu
$sql_doanh_thu = "SELECT SUM(tong_tien) as tong_doanh_thu, COUNT(*) as so_luong_don 
                  FROM lich_dat_san 
                  WHERE trang_thai_dat_san IN ('da_xac_nhan', 'hoan_thanh')";
$params_doanh_thu = [];
$filter_description = "Tất cả thời gian";

if (!empty($filter_ngay)) {
    $sql_doanh_thu .= " AND DATE(ngay_hen) = :ngay_hen";
    $params_doanh_thu[':ngay_hen'] = $filter_ngay;
    $filter_description = "Ngày: " . htmlspecialchars(date('d/m/Y', strtotime($filter_ngay)));
} elseif (!empty($filter_thang)) {
    $sql_doanh_thu .= " AND YEAR(ngay_hen) = :nam AND MONTH(ngay_hen) = :thang";
    $year_month = explode('-', $filter_thang);
    $params_doanh_thu[':nam'] = $year_month[0];
    $params_doanh_thu[':thang'] = $year_month[1];
    $filter_description = "Tháng: " . htmlspecialchars(date('m/Y', strtotime($filter_thang . '-01')));
} elseif (!empty($filter_nam)) {
    $sql_doanh_thu .= " AND YEAR(ngay_hen) = :nam";
    $params_doanh_thu[':nam'] = $filter_nam;
    $filter_description = "Năm: " . htmlspecialchars($filter_nam);
}

try {
    $stmt_doanh_thu = $pdo_conn->prepare($sql_doanh_thu);
    $stmt_doanh_thu->execute($params_doanh_thu);
    $result_doanh_thu = $stmt_doanh_thu->fetch(PDO::FETCH_ASSOC);
    if ($result_doanh_thu) {
        $doanh_thu_data['tong_doanh_thu'] = $result_doanh_thu['tong_doanh_thu'] ?? 0;
        $doanh_thu_data['so_luong_don'] = $result_doanh_thu['so_luong_don'] ?? 0;
    }
} catch (PDOException $e) {
    $error_message = "Lỗi thống kê doanh thu: " . $e->getMessage();
    error_log("Lỗi thống kê doanh thu: " . $e->getMessage());
}

// 2. Thống kê sân được đặt nhiều nhất
$sql_san_nhieu_nhat = "SELECT sb.ten_san, COUNT(lds.id_dat_san) as so_luot_dat
                       FROM lich_dat_san lds
                       JOIN san_bong sb ON lds.ma_san = sb.ma_san
                       WHERE lds.trang_thai_dat_san IN ('da_xac_nhan', 'hoan_thanh')";
$params_san_nhieu_nhat = [];
if (!empty($filter_ngay)) {
    $sql_san_nhieu_nhat .= " AND DATE(lds.ngay_hen) = :ngay_hen_san";
    $params_san_nhieu_nhat[':ngay_hen_san'] = $filter_ngay;
} elseif (!empty($filter_thang)) {
    $year_month_san = explode('-', $filter_thang);
    $sql_san_nhieu_nhat .= " AND YEAR(lds.ngay_hen) = :nam_san AND MONTH(lds.ngay_hen) = :thang_san";
    $params_san_nhieu_nhat[':nam_san'] = $year_month_san[0];
    $params_san_nhieu_nhat[':thang_san'] = $year_month_san[1];
} elseif (!empty($filter_nam)) {
    $sql_san_nhieu_nhat .= " AND YEAR(lds.ngay_hen) = :nam_san";
    $params_san_nhieu_nhat[':nam_san'] = $filter_nam;
}

$sql_san_nhieu_nhat .= " GROUP BY lds.ma_san, sb.ten_san
                         ORDER BY so_luot_dat DESC
                         LIMIT 5";
try {
    $stmt_san_nhieu_nhat = $pdo_conn->prepare($sql_san_nhieu_nhat);
    $stmt_san_nhieu_nhat->execute($params_san_nhieu_nhat);
    $san_dat_nhieu_nhat_data = $stmt_san_nhieu_nhat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Lỗi thống kê sân đặt nhiều nhất: " . $e->getMessage();
    error_log("Lỗi thống kê sân đặt nhiều nhất: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê - Top 1 Đặt Sân</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background-color: #343a40;
            padding-top: 20px;
            color: white;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
            margin: 5px 0;
            transition: background-color 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .admin-header {
            background-color: #fff;
            padding: 15px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .dashboard-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .user-dropdown {
            cursor: pointer;
        }
        .nav-link.active {
            background-color: #495057;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 4px;
            margin-top: 5px;
        }
        .dropdown-menu.show {
            display: block;
        }
        .dropdown-item {
            padding: 8px 20px;
            color: #333;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        .dropdown-divider {
            border-top: 1px solid #e9ecef;
            margin: 4px 0;
        }
        .modal-body form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table th {
            background-color: #28a745;
            color: white;
            font-weight: 600;
        }
        .table tr {
            transition: background-color 0.3s;
        }
        .table tr:hover {
            background-color: #f1f8e9;
        }
        .table i {
            margin-right: 5px;
        }
        .btn-add-san_bong {
            background-color: #28a745;
            border: none;
            transition: background-color 0.3s;
        }
        .btn-add-san_bong:hover {
            background-color: #218838;
        }
        .pagination {
            margin-top: 20px;
            justify-content: center;
        }
        .pagination .page-item.active .page-link {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }
        .pagination .page-link {
            color: #28a745;
        }
        .pagination .page-link:hover {
            background-color: #e9ecef;
            color: #28a745;
        }
        .stat-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-left: 4px solid #28a745;
            background: linear-gradient(to right, #f1f8e9, #fff);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card .title {
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            color: #28a745;
        }
        .stat-card .value {
            font-size: 2rem;
            font-weight: 800;
            color: #2c3e50;
        }
        .stat-card .icon {
            font-size: 3rem;
            color: #28a745;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <h4>TOP 1 ĐẶT SÂN</h4>
            <p>Admin Panel</p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a class="nav-link" href="quanlysan.php"><i class="fas fa-futbol"></i> Quản lý sân</a>
            <a class="nav-link" href="quan-ly-dat-san.php"><i class="fas fa-calendar-alt"></i> Quản lý đặt sân</a>
            <a class="nav-link" href="quanlynhanvien.php"><i class="fas fa-user-tie"></i> Quản lý nhân viên</a>
            <a class="nav-link" href="quanlykhachhang.php"><i class="fas fa-user-friends"></i> Quản lý khách hàng</a>
        
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="admin-header d-flex justify-content-between align-items-center">
         
            <div class="dropdown">
                <div class="user-dropdown d-flex align-items-center" data-toggle="dropdown">
                    <i class="fas fa-user-circle mr-2"></i>
                    <?php echo htmlspecialchars($_SESSION['ten_dang_nhap']); ?>
                    <i class="fas fa-chevron-down ml-2"></i>
                </div>
                <div class="dropdown-menu dropdown-menu-right">
                    
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" onclick="confirmLogout()"><i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất</a>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="dashboard-card">
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <!-- Bộ lọc -->
            <h5 class="mb-3">Bộ Lọc Thống Kê</h5>
            <form action="thong-ke.php" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filter_ngay" class="form-label">Theo Ngày</label>
                    <input type="date" class="form-control" id="filter_ngay" name="ngay" value="<?php echo htmlspecialchars($filter_ngay); ?>">
                </div>
                <div class="col-md-3">
                    <label for="filter_thang" class="form-label">Theo Tháng</label>
                    <input type="month" class="form-control" id="filter_thang" name="thang" value="<?php echo htmlspecialchars($filter_thang); ?>">
                </div>
                <div class="col-md-3">
                    <label for="filter_nam" class="form-label">Theo Năm</label>
                    <input type="number" class="form-control" id="filter_nam" name="nam" placeholder="YYYY" min="2020" max="<?php echo date('Y'); ?>" value="<?php echo htmlspecialchars($filter_nam); ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Lọc</button>
                    <a href="thong-ke.php" class="btn btn-secondary w-100 mt-2">Xóa Lọc</a>
                </div>
            </form>
            <p class="mt-2 medium text-danger">Lưu ý: Ưu tiên lọc: Ngày > Tháng > Năm. Để xem theo Tháng/Năm, bỏ chọn Ngày.</p>
        </div>

        <!-- Thống kê Doanh thu -->
        <div class="row">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="title">Tổng Doanh Thu (<?php echo htmlspecialchars($filter_description); ?>)</div>
                            <div class="value"><?php echo number_format($doanh_thu_data['tong_doanh_thu'], 0, ',', '.'); ?> VNĐ</div>
                        </div>
                        <div class="icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="title">Số Lượng Đơn Đặt (<?php echo htmlspecialchars($filter_description); ?>)</div>
                            <div class="value"><?php echo number_format($doanh_thu_data['so_luong_don']); ?></div>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thống kê Sân được đặt nhiều nhất -->
        <div class="dashboard-card">
            <h5>Top Sân Được Đặt Nhiều Nhất (<?php echo htmlspecialchars($filter_description); ?>)</h5>
            <?php if (!empty($san_dat_nhieu_nhat_data)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Hạng</th>
                                <th>Tên Sân</th>
                                <th>Số Lượt Đặt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($san_dat_nhieu_nhat_data as $index => $san_item): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($san_item['ten_san']); ?></td>
                                    <td><?php echo htmlspecialchars($san_item['so_luot_dat']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center">Không có dữ liệu thống kê sân cho khoảng thời gian này.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Toggle dropdown
            $('.user-dropdown').click(function(e) {
                e.preventDefault();
                $(this).next('.dropdown-menu').toggleClass('show');
            });

            // Close dropdown when clicking outside
            $(document).click(function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').removeClass('show');
                }
            });

            // Script cho bộ lọc thời gian
            const ngayInput = document.getElementById('filter_ngay');
            const thangInput = document.getElementById('filter_thang');
            const namInput = document.getElementById('filter_nam');

            if (ngayInput && thangInput && namInput) {
                ngayInput.addEventListener('change', function() {
                    if (this.value) {
                        thangInput.value = '';
                        namInput.value = '';
                    }
                });
                thangInput.addEventListener('change', function() {
                    if (this.value) {
                        ngayInput.value = '';
                    }
                });
                namInput.addEventListener('change', function() {
                    if (this.value && !thangInput.value) {
                        ngayInput.value = '';
                    }
                });
            }
        });

        // Hàm xác nhận đăng xuất
        function confirmLogout() {
            Swal.fire({
                title: 'Xác nhận đăng xuất',
                text: "Bạn có chắc chắn muốn đăng xuất?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Đồng ý',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Đăng xuất thành công!',
                        text: 'Hẹn gặp lại bạn...',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '../logout.php';
                    });
                }
            });
        }
    </script>
</body>
</html>