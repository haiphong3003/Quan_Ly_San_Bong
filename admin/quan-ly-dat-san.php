<?php
session_start();
require_once '../class/connect.php'; 

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['vai_tro'], ['admin', 'nhanvien'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($pdo_conn) || !$pdo_conn instanceof PDO) {
    error_log("FATAL ERROR: PDO connection not available in quan-ly-dat-san.php");
    die("Lỗi hệ thống: Không thể kết nối đến cơ sở dữ liệu. Vui lòng liên hệ quản trị viên.");
}

$success_message = '';
$error_message = '';

if (isset($_GET['action']) && isset($_GET['id_dat_san'])) {
    $action = $_GET['action'];
    $id_dat_san = filter_var($_GET['id_dat_san'], FILTER_VALIDATE_INT);

    if ($id_dat_san) {
        $new_status = '';
        if ($action == 'xac_nhan') {
            $new_status = 'da_xac_nhan';
        } elseif ($action == 'tu_choi') {
            $new_status = 'da_huy_boi_san'; 
        } elseif ($action == 'huy_san') {
            $new_status = 'da_huy_boi_san';
        } elseif ($action == 'hoan_thanh') {
            $new_status = 'hoan_thanh';
        }

        if (!empty($new_status)) {
            try {
                $stmt_update = $pdo_conn->prepare("UPDATE lich_dat_san SET trang_thai_dat_san = :new_status WHERE id_dat_san = :id_dat_san");
                $stmt_update->bindParam(':new_status', $new_status, PDO::PARAM_STR);
                $stmt_update->bindParam(':id_dat_san', $id_dat_san, PDO::PARAM_INT);
                
                if ($stmt_update->execute()) {
                    $_SESSION['success_message_ql_dat_san'] = "Cập nhật trạng thái đặt sân ID: " . htmlspecialchars($id_dat_san) . " thành công.";
                } else {
                    $_SESSION['error_message_ql_dat_san'] = "Lỗi khi cập nhật trạng thái đặt sân ID: " . htmlspecialchars($id_dat_san) . ".";
                }
            } catch (PDOException $e) {
                $_SESSION['error_message_ql_dat_san'] = "Lỗi hệ thống: " . $e->getMessage();
                error_log("Lỗi cập nhật lich_dat_san: " . $e->getMessage());
            }
        } else {
            $_SESSION['error_message_ql_dat_san'] = "Hành động không hợp lệ.";
        }
    } else {
        $_SESSION['error_message_ql_dat_san'] = "ID đặt sân không hợp lệ.";
    }
    header("Location: quan-ly-dat-san.php"); 
    exit();
}

if (isset($_SESSION['success_message_ql_dat_san'])) {
    $success_message = $_SESSION['success_message_ql_dat_san'];
    unset($_SESSION['success_message_ql_dat_san']);
}
if (isset($_SESSION['error_message_ql_dat_san'])) {
    $error_message = $_SESSION['error_message_ql_dat_san'];
    unset($_SESSION['error_message_ql_dat_san']);
}

// Phân trang
$limit = 15; // Số bản ghi trên mỗi trang
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Xác định kiểu sắp xếp
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'newest';

// Lấy tổng số bản ghi
try {
    $stmt_count = $pdo_conn->prepare("SELECT COUNT(*) 
              FROM lich_dat_san lds");
    $stmt_count->execute();
    $total_records = $stmt_count->fetchColumn();
    $total_pages = ceil($total_records / $limit);
} catch (PDOException $e) {
    $error_message = "Lỗi khi lấy tổng số đặt sân: " . $e->getMessage();
    $total_records = 0;
    $total_pages = 1;
}

// Lấy danh sách đặt sân cho trang hiện tại
try {
    $sql = "SELECT lds.*, sb.ten_san, tk.ten_dang_nhap as ten_tai_khoan_dat, tk.email as email_tai_khoan_dat
            FROM lich_dat_san lds
            JOIN san_bong sb ON lds.ma_san = sb.ma_san
            LEFT JOIN taikhoan tk ON lds.user_id = tk.id ";
    
    // Thêm điều kiện sắp xếp
    if ($sort_by == 'newest') {
        $sql .= "ORDER BY lds.id_dat_san DESC";
    } else if ($sort_by == 'status') {
        $sql .= "ORDER BY 
                CASE lds.trang_thai_dat_san
                    WHEN 'cho_xac_nhan' THEN 1
                    WHEN 'da_xac_nhan' THEN 2
                    WHEN 'da_huy_boi_khach' THEN 3
                    WHEN 'da_huy_boi_san' THEN 4
                    WHEN 'da_tu_choi' THEN 5
                    WHEN 'hoan_thanh' THEN 6
                    ELSE 7
                END, lds.ngay_hen ASC, lds.gio_bat_dau ASC";
    } else if ($sort_by == 'date') {
        $sql .= "ORDER BY lds.ngay_hen ASC, lds.gio_bat_dau ASC";
    }
    
    $sql .= " LIMIT :limit OFFSET :offset";
    $stmt_dat_san = $pdo_conn->prepare($sql);
    $stmt_dat_san->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt_dat_san->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt_dat_san->execute();
    $bookings = $stmt_dat_san->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Lỗi khi lấy danh sách đặt sân: " . $e->getMessage();
    $bookings = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đặt sân - Top 1 Đặt Sân</title>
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
        .badge-cho_xac_nhan {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-da_xac_nhan {
            background-color: #28a745;
            color: white;
        }
        .badge-da_huy_boi_khach {
            background-color: #dc3545;
            color: white;
        }
        .badge-da_huy_boi_san {
            background-color: #6c757d;
            color: white;
        }
        .badge-da_tu_choi {
            background-color: #6c757d;
            color: white;
        }
        .badge-hoan_thanh {
            background-color: #17a2b8;
            color: white;
        }
        .badge-khong_den {
            background-color: #343a40;
            color: white;
        }
        .table i {
            margin-right: 5px;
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
            <a class="nav-link active" href="quan-ly-dat-san.php"><i class="fas fa-calendar-alt"></i> Quản lý đặt sân</a>
            <a class="nav-link" href="quanlynhanvien.php"><i class="fas fa-user-tie"></i> Quản lý nhân viên</a>
            <a class="nav-link" href="quanlykhachhang.php"><i class="fas fa-user-friends"></i> Quản lý khách hàng</a>
          
         
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h4>Quản lý đặt sân</h4>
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

        <!-- Quản lý đặt sân -->
        <div class="dashboard-card">
            <h5>Danh sách đặt sân</h5>

            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <!-- Thêm nút lọc -->
            <div class="mb-3">
                <div class="btn-group" role="group" aria-label="Sắp xếp">
                    <a href="?sort_by=newest" class="btn <?php echo ($sort_by == 'newest') ? 'btn-success' : 'btn-outline-success'; ?>">
                        <i class="fas fa-clock"></i> Mới nhất
                    </a>
                    <a href="?sort_by=status" class="btn <?php echo ($sort_by == 'status') ? 'btn-success' : 'btn-outline-success'; ?>">
                        <i class="fas fa-filter"></i> Theo trạng thái
                    </a>
                    <a href="?sort_by=date" class="btn <?php echo ($sort_by == 'date') ? 'btn-success' : 'btn-outline-success'; ?>">
                        <i class="fas fa-calendar"></i> Theo ngày hẹn
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách Hàng</th>
                            <th>SĐT</th>
                            <th>Sân</th>
                            <th>Ngày Hẹn</th>
                            <th>Thời Gian</th>
                            <th>Tổng Tiền</th>
                            <th>Trạng Thái</th>
                            <th>Ngày Đặt</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bookings) || !is_array($bookings)): ?>
                            <tr><td colspan="10" class="text-center">Chưa có yêu cầu đặt sân nào.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bookings as $dat_san_item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($dat_san_item['id_dat_san']); ?></td>
                                    <td><?php echo htmlspecialchars($dat_san_item['user_id'] && !empty($dat_san_item['ten_tai_khoan_dat']) ? $dat_san_item['ten_tai_khoan_dat'] : $dat_san_item['ten_nguoi_dat']); ?></td>
                                    <td><?php echo htmlspecialchars($dat_san_item['sdt_nguoi_dat']); ?></td>
                                    <td><?php echo htmlspecialchars($dat_san_item['ten_san']); ?></td>
                                    <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($dat_san_item['ngay_hen']))); ?></td>
                                    <td><?php echo htmlspecialchars(date('H:i', strtotime($dat_san_item['gio_bat_dau']))) . ' - ' . htmlspecialchars(date('H:i', strtotime($dat_san_item['gio_ket_thuc']))); ?></td>
                                    <td><?php echo $dat_san_item['tong_tien'] ? number_format($dat_san_item['tong_tien'], 0, ',', '.') . ' VNĐ' : 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php
                                            $status_class = str_replace(' ', '_', strtolower(htmlspecialchars($dat_san_item['trang_thai_dat_san'])));
                                            echo $status_class;
                                        ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($dat_san_item['trang_thai_dat_san']))); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($dat_san_item['ngay_tao_dat_san']))); ?></td>
                                    <td>
                                        <?php if ($dat_san_item['trang_thai_dat_san'] == 'cho_xac_nhan'): ?>
                                            <a href="#" 
                                               onclick="confirmAction('xac_nhan', <?php echo htmlspecialchars($dat_san_item['id_dat_san']); ?>)"
                                               class="btn btn-sm btn-success" 
                                               title="Xác nhận đặt sân này">
                                                <i class="fas fa-check"></i> Xác nhận
                                            </a>
                                            <a href="#" 
                                               onclick="confirmAction('tu_choi', <?php echo htmlspecialchars($dat_san_item['id_dat_san']); ?>)"
                                               class="btn btn-sm btn-danger" 
                                               title="Từ chối đặt sân này">
                                                <i class="fas fa-times"></i> Từ chối
                                            </a>
                                        <?php elseif ($dat_san_item['trang_thai_dat_san'] == 'da_xac_nhan'): ?>
                                            <a href="#" 
                                               onclick="confirmAction('huy_san', <?php echo htmlspecialchars($dat_san_item['id_dat_san']); ?>)"
                                               class="btn btn-sm btn-warning" 
                                               title="Hủy đặt sân này (do sân)">
                                                <i class="fas fa-ban"></i> Hủy (Sân)
                                            </a>
                                            <a href="#" 
                                               onclick="confirmAction('hoan_thanh', <?php echo htmlspecialchars($dat_san_item['id_dat_san']); ?>)"
                                               class="btn btn-sm btn-info" 
                                               title="Đánh dấu đã hoàn thành">
                                                <i class="fas fa-flag-checkered"></i> Hoàn thành
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Không có hành động</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <!-- Nút Previous -->
                        <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&sort_by=<?php echo $sort_by; ?>" aria-label="Previous">
                                <span aria-hidden="true">«</span>
                            </a>
                        </li>
                        <!-- Các số trang -->
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&sort_by=<?php echo $sort_by; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <!-- Nút Next -->
                        <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&sort_by=<?php echo $sort_by; ?>" aria-label="Next">
                                <span aria-hidden="true">»</span>
                            </a>
                        </li>
                    </ul>
                </nav>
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
        });

        // Hàm xác nhận các hành động
        function confirmAction(action, id) {
            let title, text, confirmButtonText, icon;
            
            switch(action) {
                case 'xac_nhan':
                    title = 'Xác nhận đặt sân';
                    text = 'Bạn có chắc chắn muốn xác nhận đơn đặt sân này?';
                    confirmButtonText = 'Xác nhận';
                    icon = 'question';
                    break;
                case 'tu_choi':
                    title = 'Từ chối đặt sân';
                    text = 'Bạn có chắc chắn muốn từ chối đơn đặt sân này?';
                    confirmButtonText = 'Từ chối';
                    icon = 'warning';
                    break;
                case 'huy_san':
                    title = 'Hủy đặt sân';
                    text = 'Bạn có chắc chắn muốn hủy đơn đặt sân này?';
                    confirmButtonText = 'Hủy sân';
                    icon = 'warning';
                    break;
                case 'hoan_thanh':
                    title = 'Hoàn thành đặt sân';
                    text = 'Xác nhận đơn đặt sân này đã hoàn thành?';
                    confirmButtonText = 'Hoàn thành';
                    icon = 'info';
                    break;
            }

            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Đóng'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Chuyển hướng sau khi xác nhận
                    window.location.href = `quan-ly-dat-san.php?action=${action}&id_dat_san=${id}`;
                }
            });
        }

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