<?php
session_start();
require_once('../class/clslogin.php');

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Khởi tạo đối tượng Login
$login = new Login();

// Xử lý thêm sân bóng
if (isset($_POST['add_san_bong'])) {
    $ten_san = trim($_POST['ten_san']);
    $vi_tri = trim($_POST['vi_tri']);
    $loai_san = $_POST['loai_san'];
    $trang_thai = $_POST['trang_thai'];
    $gia_co_ban = floatval($_POST['gia_co_ban']);

    $hinh_anh = !empty($_POST['hinh_anh']) ? trim($_POST['hinh_anh']) : null;
    $kich_thuoc = trim($_POST['kich_thuoc']);
    $tien_ich = trim($_POST['tien_ich']);
    $chinh_sach_huy = trim($_POST['chinh_sach_huy']);
    $chusan_id = intval($_POST['chusan_id']);

    $valid_loai_san = ['5', '7', '9', '11'];
    $valid_trang_thai = ['trong', 'bao_tri']; // Chỉ chấp nhận "trong" và "bao_tri"
    if (!in_array($loai_san, $valid_loai_san)) {
        $error = "Loại sân không hợp lệ!";
    } elseif (!in_array($trang_thai, $valid_trang_thai)) {
        $error = "Trạng thái không hợp lệ!";
    } else {
        try {
            $stmt = $login->conn->prepare("INSERT INTO san_bong (ten_san, vi_tri, loai_san, trang_thai, gia_co_ban, hinh_anh, kich_thuoc, tien_ich, chinh_sach_huy, chusan_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$ten_san, $vi_tri, $loai_san, $trang_thai, $gia_co_ban, $hinh_anh, $kich_thuoc, $tien_ich, $chinh_sach_huy, $chusan_id]);
            $success = "Thêm sân bóng thành công!";
        } catch (PDOException $e) {
            $error = "Lỗi khi thêm sân bóng: " . $e->getMessage();
        }
    }
}

// Xử lý chỉnh sửa sân bóng
if (isset($_POST['edit_san_bong'])) {
    $ma_san = $_POST['ma_san'];
    $ten_san = trim($_POST['ten_san']);
    $vi_tri = trim($_POST['vi_tri']);
    $loai_san = $_POST['loai_san'];
    $trang_thai = $_POST['trang_thai'];
    $gia_co_ban = floatval($_POST['gia_co_ban']);
    $hinh_anh = !empty($_POST['hinh_anh']) ? trim($_POST['hinh_anh']) : null;
    $kich_thuoc = trim($_POST['kich_thuoc']);
    $tien_ich = trim($_POST['tien_ich']);
    $chinh_sach_huy = trim($_POST['chinh_sach_huy']);
    $chusan_id = intval($_POST['chusan_id']);

    $valid_loai_san = ['5', '7', '9', '11'];
    $valid_trang_thai = ['trong', 'bao_tri']; // Chỉ chấp nhận "trong" và "bao_tri"
    if (!in_array($loai_san, $valid_loai_san)) {
        $error = "Loại sân không hợp lệ!";
    } elseif (!in_array($trang_thai, $valid_trang_thai)) {
        $error = "Trạng thái không hợp lệ!";
    } else {
        try {
            $stmt = $login->conn->prepare("UPDATE san_bong SET ten_san = ?, vi_tri = ?, loai_san = ?, trang_thai = ?, gia_co_ban = ?, hinh_anh = ?, kich_thuoc = ?, tien_ich = ?, chinh_sach_huy = ?, chusan_id = ? WHERE ma_san = ?");
            $stmt->execute([$ten_san, $vi_tri, $loai_san, $trang_thai, $gia_co_ban, $hinh_anh, $kich_thuoc, $tien_ich, $chinh_sach_huy, $chusan_id, $ma_san]);
            $success = "Cập nhật sân bóng thành công!";
        } catch (PDOException $e) {
            $error = "Lỗi khi cập nhật sân bóng: " . $e->getMessage();
        }
    }
}

// Xử lý xóa sân bóng
if (isset($_GET['delete'])) {
    $ma_san = $_GET['delete'];
    try {
        $stmt = $login->conn->prepare("DELETE FROM san_bong WHERE ma_san = ?");
        $stmt->execute([$ma_san]);
        $success = "Xóa sân bóng thành công!";
    } catch (PDOException $e) {
        $error = "Lỗi khi xóa sân bóng: " . $e->getMessage();
    }
}

// Phân trang
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

try {
    $stmt = $login->conn->prepare("SELECT COUNT(*) FROM san_bong");
    $stmt->execute();
    $total_san_bongs = $stmt->fetchColumn();
    $total_pages = ceil($total_san_bongs / $limit);
} catch (PDOException $e) {
    $error = "Lỗi khi lấy tổng số sân bóng: " . $e->getMessage();
    $total_san_bongs = 0;
    $total_pages = 1;
}

try {
    $stmt = $login->conn->prepare("SELECT s.*, c.ten_chusan FROM san_bong s JOIN chusan c ON s.chusan_id = c.id ORDER BY s.ma_san LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    $san_bongs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Lỗi khi lấy danh sách sân bóng: " . $e->getMessage();
    $san_bongs = [];
}

try {
    $stmt = $login->conn->prepare("SELECT id, ten_chusan FROM chusan");
    $stmt->execute();
    $chusans = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Lỗi khi lấy danh sách chủ sân: " . $e->getMessage();
    $chusans = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sân - Top 1 Đặt Sân</title>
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
        .badge-trong {
            background-color: #28a745;
            color: white;
        }
        .badge-bao_tri {
            background-color: #dc3545;
            color: white;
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
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <h4>TOP 1 ĐẶT SÂN</h4>
            <p> Trang quản trị </p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a class="nav-link active" href="quanlysan.php"><i class="fas fa-futbol"></i> Quản lý sân</a>
            <a class="nav-link" href="quan-ly-dat-san.php"><i class="fas fa-calendar-alt"></i> Quản lý đặt sân</a>
            <a class="nav-link" href="quanlynhanvien.php"><i class="fas fa-user-tie"></i> Quản lý nhân viên</a>
            <a class="nav-link" href="quanlykhachhang.php"><i class="fas fa-user-friends"></i> Quản lý khách hàng</a>
     
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h4>Quản lý sân bóng</h4>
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

        <!-- Quản lý sân bóng -->
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Danh sách sân bóng</h5>
                <button class="btn btn-primary btn-add-san_bong" data-toggle="modal" data-target="#addSan_bongModal">
                    <i class="fas fa-plus"></i> Thêm sân bóng
                </button>
            </div>

            <?php if (isset($success)) { ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php } ?>
            <?php if (isset($error)) { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Mã sân</th>
                            <th>Tên sân</th>
                            <th>Địa chỉ</th>
                            <th>Loại sân</th>
                            <th>Trạng thái</th>
                            <th>Giá cơ bản</th>
                            <th>Kích thước</th>
                            <th>Tiện ích</th>
                            <th>Chủ sân</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($san_bongs) || !is_array($san_bongs)) { ?>
                            <tr><td colspan="11" class="text-center">Không có sân bóng nào được đăng ký</td></tr>
                        <?php } else { ?>
                            <?php foreach ($san_bongs as $san_bong) { ?>
                                <?php if (!isset($san_bong['ma_san'])) continue; ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($san_bong['ma_san']); ?></td>
                                    <td><?php echo htmlspecialchars($san_bong['ten_san'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($san_bong['vi_tri'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php 
                                            $loai_san = $san_bong['loai_san'] ?? null;
                                            $valid_loai_san = ['5', '7', '9', '11'];
                                            if ($loai_san && in_array($loai_san, $valid_loai_san)) {
                                                echo htmlspecialchars("Sân $loai_san");
                                            } else {
                                                echo htmlspecialchars("Không xác định");
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php
                                            if ($san_bong['trang_thai'] == 'trong') echo 'trong';
                                            else echo 'bao_tri';
                                        ?>">
                                            <?php echo htmlspecialchars($san_bong['trang_thai'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($san_bong['gia_co_ban'] ?? 0, 2); ?></td>
                                    <td><?php echo htmlspecialchars($san_bong['kich_thuoc'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($san_bong['tien_ich'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($san_bong['ten_chusan'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($san_bong['ngay_tao'] ?? 'N/A'); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-btn"
                                                data-ma_san="<?php echo htmlspecialchars($san_bong['ma_san']); ?>"
                                                data-ten_san="<?php echo htmlspecialchars($san_bong['ten_san'] ?? ''); ?>"
                                                data-vi_tri="<?php echo htmlspecialchars($san_bong['vi_tri'] ?? ''); ?>"
                                                data-loai_san="<?php echo htmlspecialchars($san_bong['loai_san'] ?? ''); ?>"
                                                data-trang_thai="<?php echo htmlspecialchars($san_bong['trang_thai'] ?? ''); ?>"
                                                data-gia_co_ban="<?php echo htmlspecialchars($san_bong['gia_co_ban'] ?? ''); ?>"
                                                data-hinh_anh="<?php echo htmlspecialchars($san_bong['hinh_anh'] ?? ''); ?>"
                                                data-kich_thuoc="<?php echo htmlspecialchars($san_bong['kich_thuoc'] ?? ''); ?>"
                                                data-tien_ich="<?php echo htmlspecialchars($san_bong['tien_ich'] ?? ''); ?>"
                                                data-chinh_sach_huy="<?php echo htmlspecialchars($san_bong['chinh_sach_huy'] ?? ''); ?>"
                                                data-chusan_id="<?php echo htmlspecialchars($san_bong['chusan_id'] ?? ''); ?>"
                                                data-toggle="modal" data-target="#editSan_bongModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?delete=<?php echo htmlspecialchars($san_bong['ma_san']); ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa sân bóng này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <?php if ($total_pages > 1) { ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                <span aria-hidden="true">«</span>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                            <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php } ?>
                        <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                                <span aria-hidden="true">»</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php } ?>
        </div>
    </div>

    <!-- Modal Thêm sân bóng -->
    <div class="modal fade" id="addSan_bongModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm sân bóng mới</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <div class="form-group">
                            <label>Tên sân</label>
                            <input type="text" name="ten_san" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <textarea name="vi_tri" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Loại sân</label>
                            <select name="loai_san" class="form-control" required>
                                <option value="5">Sân 5</option>
                                <option value="7">Sân 7</option>
                                <option value="9">Sân 9</option>
                                <option value="11">Sân 11</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="trang_thai" class="form-control" required>
                                <option value="trong">Trống</option>
                                <option value="bao_tri">Bảo trì</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Giá cơ bản (VNĐ)</label>
                            <input type="number" name="gia_co_ban" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Hình ảnh (đường dẫn)</label>
                            <input type="text" name="hinh_anh" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Kích thước</label>
                            <input type="text" name="kich_thuoc" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Tiện ích (đèn, phòng thay đồ, v.v.)</label>
                            <textarea name="tien_ich" class="form-control" required placeholder="Ví dụ: Đèn LED, phòng thay đồ, nhà vệ sinh"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Chính sách hủy</label>
                            <input type="text" name="chinh_sach_huy" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Chủ sân</label>
                            <select name="chusan_id" class="form-control" required>
                                <?php foreach ($chusans as $chusan) { ?>
                                    <option value="<?php echo htmlspecialchars($chusan['id']); ?>">
                                        <?php echo htmlspecialchars($chusan['ten_chusan']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <button type="submit" name="add_san_bong" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Chỉnh sửa sân bóng -->
    <div class="modal fade" id="editSan_bongModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa sân bóng</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="ma_san" id="edit_ma_san">
                        <div class="form-group">
                            <label>Tên sân</label>
                            <input type="text" name="ten_san" id="edit_ten_san" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <textarea name="vi_tri" id="edit_vi_tri" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Loại sân</label>
                            <select name="loai_san" id="edit_loai_san" class="form-control" required>
                                <option value="5">Sân 5</option>
                                <option value="7">Sân 7</option>
                                <option value="9">Sân 9</option>
                                <option value="11">Sân 11</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="trang_thai" id="edit_trang_thai" class="form-control" required>
                                <option value="trong">Trống</option>
                                <option value="bao_tri">Bảo trì</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Giá cơ bản (VNĐ)</label>
                            <input type="number" name="gia_co_ban" id="edit_gia_co_ban" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Hình ảnh (đường dẫn)</label>
                            <input type="text" name="hinh_anh" id="edit_hinh_anh" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Kích thước</label>
                            <input type="text" name="kich_thuoc" id="edit_kich_thuoc" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Tiện ích (đèn, phòng thay đồ, v.v.)</label>
                            <textarea name="tien_ich" id="edit_tien_ich" class="form-control" required placeholder="Ví dụ: Đèn LED, phòng thay đồ, nhà vệ sinh"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Chính sách hủy</label>
                            <input type="text" name="chinh_sach_huy" id="edit_chinh_sach_huy" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Chủ sân</label>
                            <select name="chusan_id" id="edit_chusan_id" class="form-control" required>
                                <?php foreach ($chusans as $chusan) { ?>
                                    <option value="<?php echo htmlspecialchars($chusan['id']); ?>">
                                        <?php echo htmlspecialchars($chusan['ten_chusan']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <button type="submit" name="edit_san_bong" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.user-dropdown').click(function(e) {
                e.preventDefault();
                $(this).next('.dropdown-menu').toggleClass('show');
            });

            $(document).click(function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').removeClass('show');
                }
            });

            $('.edit-btn').click(function() {
                $('#edit_ma_san').val($(this).data('ma_san'));
                $('#edit_ten_san').val($(this).data('ten_san'));
                $('#edit_vi_tri').val($(this).data('vi_tri'));
                $('#edit_loai_san').val($(this).data('loai_san'));
                $('#edit_trang_thai').val($(this).data('trang_thai'));
                $('#edit_gia_co_ban').val($(this).data('gia_co_ban'));
                $('#edit_hinh_anh').val($(this).data('hinh_anh'));
                $('#edit_kich_thuoc').val($(this).data('kich_thuoc'));
                $('#edit_tien_ich').val($(this).data('tien_ich'));
                $('#edit_chinh_sach_huy').val($(this).data('chinh_sach_huy'));
                $('#edit_chusan_id').val($(this).data('chusan_id'));
            });
        });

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