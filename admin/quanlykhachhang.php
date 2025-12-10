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

// Xử lý thêm khách hàng
if (isset($_POST['add_customer'])) {
    $ten_dang_nhap = trim($_POST['ten_dang_nhap']);
    $ten_doi_bong = trim($_POST['ten_doi_bong']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $nguoi_dai_dien = trim($_POST['nguoi_dai_dien']);
    $ghi_chu = !empty($_POST['ghi_chu']) ? trim($_POST['ghi_chu']) : null;
    $ngay_dang_ky = $_POST['ngay_dang_ky'];
    $trang_thai_hop_dong = $_POST['trang_thai_hop_dong'];
    $hop_dong = !empty($_POST['hop_dong']) ? trim($_POST['hop_dong']) : null;
    $ngay_het_han = !empty($_POST['ngay_het_han']) ? $_POST['ngay_het_han'] : null;
    $mat_khau = trim($_POST['mat_khau']);
    $phan_loai = $_POST['phan_loai'];
    $trang_thai = 'Hoạt động';

    try {
        // Thêm khách hàng sử dụng phương thức register (đã đồng bộ)
        $result = $login->register($ten_dang_nhap, $ten_doi_bong, $email, $sdt, $nguoi_dai_dien, $mat_khau, $trang_thai);
        if ($result !== true) {
            $error = $result;
        } else {
            // Cập nhật các cột bổ sung trong bảng khachhang
            $stmt = $login->conn->prepare("UPDATE khachhang SET ghi_chu = ?, ngay_dang_ky = ?, trang_thai_hop_dong = ?, hop_dong = ?, ngay_het_han = ?, phan_loai = ? WHERE ten_dang_nhap = ? OR email = ?");
            $stmt->execute([$ghi_chu, $ngay_dang_ky, $trang_thai_hop_dong, $hop_dong, $ngay_het_han, $phan_loai, $ten_dang_nhap, $email]);
            $success = "Thêm khách hàng thành công!";
        }
    } catch (PDOException $e) {
        $error = "Lỗi khi thêm khách hàng: " . $e->getMessage();
    }
}

// Xử lý chỉnh sửa khách hàng
if (isset($_POST['edit_customer'])) {
    $id = $_POST['id'];
    $ten_dang_nhap = trim($_POST['ten_dang_nhap']);
    $ten_doi_bong = trim($_POST['ten_doi_bong']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $nguoi_dai_dien = trim($_POST['nguoi_dai_dien']);
    $ghi_chu = !empty($_POST['ghi_chu']) ? trim($_POST['ghi_chu']) : null;
    $ngay_dang_ky = $_POST['ngay_dang_ky'];
    $trang_thai = $_POST['trang_thai'];
    $trang_thai_hop_dong = $_POST['trang_thai_hop_dong'];
    $hop_dong = !empty($_POST['hop_dong']) ? trim($_POST['hop_dong']) : null;
    $ngay_het_han = !empty($_POST['ngay_het_han']) ? $_POST['ngay_het_han'] : null;
    $phan_loai = $_POST['phan_loai'];

    try {
        // Lấy ten_dang_nhap và email cũ
        $stmt = $login->conn->prepare("SELECT ten_dang_nhap, email FROM khachhang WHERE id = ?");
        $stmt->execute([$id]);
        $old_customer = $stmt->fetch(PDO::FETCH_ASSOC);
        $old_ten_dang_nhap = $old_customer['ten_dang_nhap'];
        $old_email = $old_customer['email'];

        // Kiểm tra email hoặc ten_dang_nhap trùng lặp (trừ bản ghi hiện tại)
        $stmt = $login->conn->prepare("SELECT id FROM khachhang WHERE (email = ? OR ten_dang_nhap = ?) AND id != ? UNION SELECT id FROM taikhoan WHERE (email = ? OR ten_dang_nhap = ?) AND ten_dang_nhap != ? AND email != ?");
        $stmt->execute([$email, $ten_dang_nhap, $id, $email, $ten_dang_nhap, $old_ten_dang_nhap, $old_email]);
        if ($stmt->fetch()) {
            $error = "Email hoặc tên đăng nhập đã được sử dụng, vui lòng kiểm tra lại.";
        } else {
            // Cập nhật thông tin đồng bộ bằng phương thức updateUser
            $result = $login->updateUser($old_ten_dang_nhap, $old_email, $ten_dang_nhap, $ten_doi_bong, $email, $sdt, $nguoi_dai_dien, $trang_thai);
            if ($result !== true) {
                $error = $result;
            } else {
                // Cập nhật các cột bổ sung trong bảng khachhang
                $stmt = $login->conn->prepare("UPDATE khachhang SET ghi_chu = ?, ngay_dang_ky = ?, trang_thai_hop_dong = ?, hop_dong = ?, ngay_het_han = ?, phan_loai = ? WHERE ten_dang_nhap = ? OR email = ?");
                $stmt->execute([$ghi_chu, $ngay_dang_ky, $trang_thai_hop_dong, $hop_dong, $ngay_het_han, $phan_loai, $ten_dang_nhap, $email]);
                $success = "Cập nhật khách hàng thành công!";
            }
        }
    } catch (PDOException $e) {
        $error = "Lỗi khi cập nhật khách hàng: " . $e->getMessage();
    }
}

// Xử lý xóa khách hàng
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        // Lấy ten_dang_nhap và email từ khachhang
        $stmt = $login->conn->prepare("SELECT ten_dang_nhap, email FROM khachhang WHERE id = ?");
        $stmt->execute([$id]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer) {
            $ten_dang_nhap = $customer['ten_dang_nhap'];
            $email = $customer['email'];

            // Xóa đồng bộ bằng phương thức deleteUser
            $result = $login->deleteUser($ten_dang_nhap, $email);
            if ($result !== true) {
                $error = $result;
            } else {
                $success = "Xóa khách hàng thành công!";
            }
        } else {
            $error = "Không tìm thấy khách hàng để xóa.";
        }
    } catch (PDOException $e) {
        $error = "Lỗi khi xóa khách hàng: " . $e->getMessage();
    }
}

// Lấy danh sách khách hàng
try {
    $stmt = $login->conn->prepare("SELECT id, ten_dang_nhap, ten_doi_bong, email, sdt, nguoi_dai_dien, ghi_chu, trang_thai, ngay_dang_ky, trang_thai_hop_dong, hop_dong, ngay_het_han, phan_loai FROM khachhang");
    $stmt->execute();
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Lỗi khi lấy danh sách khách hàng: " . $e->getMessage();
    $customers = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý khách hàng - Top 1 Đặt Sân</title>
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
        .badge-cho {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-dang {
            background-color: #28a745;
            color: white;
        }
        .badge-da_xu_ly {
            background-color: #6c757d;
            color: white;
        }
        .badge-hoat_dong {
            background-color: #28a745;
            color: white;
        }
        .badge-vo_hieu_hoa {
            background-color: #dc3545;
            color: white;
        }
        .table i {
            margin-right: 5px;
        }
        .btn-add-customer {
            background-color: #28a745;
            border: none;
            transition: background-color 0.3s;
        }
        .btn-add-customer:hover {
            background-color: #218838;
        }
        .category-vip {
            color: #FFD700;
        }
        .category-thuongxuyen {
            color: #007BFF;
        }
        .category-moi {
            color: #6C757D;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="text-center mb-4">
            <h4>TOP 1 ĐẶT SÂN</h4>
            <p>Trang quản trị</p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="nav-link" href="quanlysan.php">
                <i class="fas fa-futbol"></i> Quản lý sân
            </a>
            <a class="nav-link" href="quan-ly-dat-san.php">
                <i class="fas fa-calendar-alt"></i> Quản lý đặt sân
            </a>
            <a class="nav-link" href="quanlynhanvien.php">
                <i class="fas fa-user-tie"></i> Quản lý nhân viên
            </a>
            <a class="nav-link active" href="quanlykhachhang.php">
                <i class="fas fa-user-friends"></i> Quản lý khách hàng
            </a>
           
        </nav>
    </div>

    <div class="main-content">
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h4>Quản lý khách hàng</h4>
            <div class="dropdown">
                <div class="user-dropdown d-flex align-items-center" data-toggle="dropdown">
                    <i class="fas fa-user-circle mr-2"></i>
                    <?php echo htmlspecialchars($_SESSION['ten_dang_nhap']); ?>
                    <i class="fas fa-chevron-down ml-2"></i>
                </div>
                <div class="dropdown-menu dropdown-menu-right">
                    
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" onclick="confirmLogout()">
                        <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Danh sách khách hàng</h5>
                <button class="btn btn-primary btn-add-customer" data-toggle="modal" data-target="#addCustomerModal">
                    <i class="fas fa-plus"></i> Thêm khách hàng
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
                            <th>ID</th>
                            <th>Tên đăng nhập</th>
                            <th>Tên công ty</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Người đại diện</th>
                            <th>Phân loại</th>
                            <th>Trạng thái</th>
                            <th>Ngày đăng ký</th>
                            <th>Trạng thái hợp đồng</th>
                            <th>Hợp đồng</th>
                            <th>Ngày hết hạn</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($customers) || !is_array($customers)) { ?>
                            <tr>
                                <td colspan="13" class="text-center">Chưa có khách hàng</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($customers as $customer) { ?>
                                <?php if (!isset($customer['id'])) continue; ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($customer['id']); ?></td>
                                    <td><?php echo isset($customer['ten_dang_nhap']) ? htmlspecialchars($customer['ten_dang_nhap']) : 'N/A'; ?></td>
                                    <td><?php echo isset($customer['ten_doi_bong']) ? htmlspecialchars($customer['ten_doi_bong']) : 'N/A'; ?></td>
                                    <td><?php echo isset($customer['email']) ? htmlspecialchars($customer['email']) : 'N/A'; ?></td>
                                    <td><?php echo isset($customer['sdt']) ? htmlspecialchars($customer['sdt']) : 'N/A'; ?></td>
                                    <td><?php echo isset($customer['nguoi_dai_dien']) ? htmlspecialchars($customer['nguoi_dai_dien']) : 'N/A'; ?></td>
                                    <td>
                                        <span class="category-<?php echo strtolower($customer['phan_loai']); ?>">
                                            <?php 
                                                echo htmlspecialchars($customer['phan_loai']);
                                                if ($customer['phan_loai'] === 'VIP') {
                                                    echo ' <i class="fas fa-star"></i>';
                                                }
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($customer['trang_thai']); ?>">
                                            <?php echo htmlspecialchars($customer['trang_thai']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo isset($customer['ngay_dang_ky']) ? htmlspecialchars($customer['ngay_dang_ky']) : 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo isset($customer['trang_thai_hop_dong']) ? htmlspecialchars($customer['trang_thai_hop_dong']) : 'cho'; ?>">
                                            <?php echo isset($customer['trang_thai_hop_dong']) ? htmlspecialchars($customer['trang_thai_hop_dong']) : 'Chờ'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo isset($customer['hop_dong']) ? htmlspecialchars($customer['hop_dong']) : 'N/A'; ?></td>
                                    <td><?php echo isset($customer['ngay_het_han']) ? htmlspecialchars($customer['ngay_het_han']) : 'N/A'; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-btn"
                                                data-id="<?php echo htmlspecialchars($customer['id']); ?>"
                                                data-ten_dang_nhap="<?php echo isset($customer['ten_dang_nhap']) ? htmlspecialchars($customer['ten_dang_nhap']) : ''; ?>"
                                                data-ten_doi_bong="<?php echo isset($customer['ten_doi_bong']) ? htmlspecialchars($customer['ten_doi_bong']) : ''; ?>"
                                                data-email="<?php echo isset($customer['email']) ? htmlspecialchars($customer['email']) : ''; ?>"
                                                data-sdt="<?php echo isset($customer['sdt']) ? htmlspecialchars($customer['sdt']) : ''; ?>"
                                                data-nguoi_dai_dien="<?php echo isset($customer['nguoi_dai_dien']) ? htmlspecialchars($customer['nguoi_dai_dien']) : ''; ?>"
                                                data-ghi_chu="<?php echo isset($customer['ghi_chu']) ? htmlspecialchars($customer['ghi_chu']) : ''; ?>"
                                                data-ngay_dang_ky="<?php echo isset($customer['ngay_dang_ky']) ? htmlspecialchars($customer['ngay_dang_ky']) : ''; ?>"
                                                data-trang_thai="<?php echo isset($customer['trang_thai']) ? htmlspecialchars($customer['trang_thai']) : ''; ?>"
                                                data-trang_thai_hop_dong="<?php echo isset($customer['trang_thai_hop_dong']) ? htmlspecialchars($customer['trang_thai_hop_dong']) : ''; ?>"
                                                data-hop_dong="<?php echo isset($customer['hop_dong']) ? htmlspecialchars($customer['hop_dong']) : ''; ?>"
                                                data-ngay_het_han="<?php echo isset($customer['ngay_het_han']) ? htmlspecialchars($customer['ngay_het_han']) : ''; ?>"
                                                data-phan_loai="<?php echo isset($customer['phan_loai']) ? htmlspecialchars($customer['phan_loai']) : ''; ?>"
                                                data-toggle="modal" data-target="#editCustomerModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?delete=<?php echo htmlspecialchars($customer['id']); ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm khách hàng mới</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <div class="form-group">
                            <label>Tên đăng nhập</label>
                            <input type="text" name="ten_dang_nhap" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Tên công ty</label>
                            <input type="text" name="ten_doi_bong" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email liên hệ</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="sdt" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Người đại diện</label>
                            <input type="text" name="nguoi_dai_dien" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phân loại</label>
                            <select name="phan_loai" class="form-control" required>
                                <option value="Moi">Mới</option>
                                <option value="ThuongXuyen">Thường xuyên</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea name="ghi_chu" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Ngày đăng ký</label>
                            <input type="date" name="ngay_dang_ky" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái hợp đồng</label>
                            <select name="trang_thai_hop_dong" class="form-control" required>
                                <option value="cho">Chờ</option>
                                <option value="dang">Đang</option>
                                <option value="da_xu_ly">Đã xử lý</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hợp đồng</label>
                            <input type="text" name="hop_dong" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Ngày hết hạn</label>
                            <input type="date" name="ngay_het_han" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Mật khẩu tạm thời</label>
                            <input type="password" name="mat_khau" class="form-control" required>
                        </div>
                        <button type="submit" name="add_customer" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editCustomerModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa khách hàng</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="form-group">
                            <label>Tên đăng nhập</label>
                            <input type="text" name="ten_dang_nhap" id="edit_ten_dang_nhap" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Tên công ty</label>
                            <input type="text" name="ten_doi_bong" id="edit_ten_doi_bong" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email liên hệ</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="sdt" id="edit_sdt" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Người đại diện</label>
                            <input type="text" name="nguoi_dai_dien" id="edit_nguoi_dai_dien" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phân loại</label>
                            <select name="phan_loai" id="edit_phan_loai" class="form-control" required>
                                <option value="Moi">Mới</option>
                                <option value="ThuongXuyen">Thường xuyên</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea name="ghi_chu" id="edit_ghi_chu" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Ngày đăng ký</label>
                            <input type="date" name="ngay_dang_ky" id="edit_ngay_dang_ky" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="trang_thai" id="edit_trang_thai" class="form-control" required>
                                <option value="Hoạt động">Hoạt động</option>
                                <option value="Vô hiệu hóa">Vô hiệu hóa</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Trạng thái hợp đồng</label>
                            <select name="trang_thai_hop_dong" id="edit_trang_thai_hop_dong" class="form-control" required>
                                <option value="cho">Chờ</option>
                                <option value="dang">Đang</option>
                                <option value="da_xu_ly">Đã xử lý</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Hợp đồng</label>
                            <input type="text" name="hop_dong" id="edit_hop_dong" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Ngày hết hạn</label>
                            <input type="date" name="ngay_het_han" id="edit_ngay_het_han" class="form-control">
                        </div>
                        <button type="submit" name="edit_customer" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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
                $('#edit_id').val($(this).data('id'));
                $('#edit_ten_dang_nhap').val($(this).data('ten_dang_nhap'));
                $('#edit_ten_doi_bong').val($(this).data('ten_doi_bong'));
                $('#edit_email').val($(this).data('email'));
                $('#edit_sdt').val($(this).data('sdt'));
                $('#edit_nguoi_dai_dien').val($(this).data('nguoi_dai_dien'));
                $('#edit_ghi_chu').val($(this).data('ghi_chu'));
                $('#edit_ngay_dang_ky').val($(this).data('ngay_dang_ky'));
                $('#edit_trang_thai').val($(this).data('trang_thai'));
                $('#edit_trang_thai_hop_dong').val($(this).data('trang_thai_hop_dong'));
                $('#edit_hop_dong').val($(this).data('hop_dong'));
                $('#edit_ngay_het_han').val($(this).data('ngay_het_han'));
                $('#edit_phan_loai').val($(this).data('phan_loai'));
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