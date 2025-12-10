<?php
session_start();
require_once('../class/clslogin.php');

// Kiểm tra đăng nhập và quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Khởi tạo đối tượng Login để kết nối cơ sở dữ liệu
$login = new Login();

// Thư mục lưu ảnh nhân viên
$uploadDir = '../images/nhanvien/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Xử lý thêm, chỉnh sửa, xóa nhân viên
if (isset($_POST['add_employee'])) {
    $ten = trim($_POST['ten']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $ngay_sinh = !empty($_POST['ngay_sinh']) ? $_POST['ngay_sinh'] : null;
    $dia_chi = !empty($_POST['dia_chi']) ? trim($_POST['dia_chi']) : null;
    $vai_tro = $_POST['vai_tro'];
    $ngay_bat_dau = $_POST['ngay_bat_dau'];
    $anh_nhanvien = null;

    if (isset($_FILES['anh_nhanvien']) && $_FILES['anh_nhanvien']['error'] == 0) {
        $fileName = time() . '_' . basename($_FILES['anh_nhanvien']['name']);
        $targetFile = $uploadDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['anh_nhanvien']['tmp_name'], $targetFile)) {
                $anh_nhanvien = $fileName;
            } else {
                $error = "Lỗi khi tải ảnh lên.";
            }
        } else {
            $error = "Chỉ chấp nhận file ảnh (jpg, jpeg, png, gif).";
        }
    }

    if (!isset($error)) {
        try {
            $stmt = $login->conn->prepare("INSERT INTO nhanvien (ho_ten, email, sdt, ngay_sinh, dia_chi, vai_tro, ngay_bat_dau, anh_nhanvien) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$ten, $email, $sdt, $ngay_sinh, $dia_chi, $vai_tro, $ngay_bat_dau, $anh_nhanvien]);
            $success = "Thêm nhân viên thành công!";
        } catch (PDOException $e) {
            error_log("Error in add_employee: " . $e->getMessage());
            $error = "Lỗi khi thêm nhân viên: " . $e->getMessage();
        }
    }
}

if (isset($_POST['edit_employee'])) {
    $id = intval($_POST['id']);
    $ten = trim($_POST['ten']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $ngay_sinh = !empty($_POST['ngay_sinh']) ? $_POST['ngay_sinh'] : null;
    $dia_chi = !empty($_POST['dia_chi']) ? trim($_POST['dia_chi']) : null;
    $vai_tro = $_POST['vai_tro'];
    $ngay_bat_dau = $_POST['ngay_bat_dau'];
    $anh_nhanvien = $_POST['old_anh_nhanvien'];

    if (isset($_FILES['anh_nhanvien']) && $_FILES['anh_nhanvien']['error'] == 0) {
        $fileName = time() . '_' . basename($_FILES['anh_nhanvien']['name']);
        $targetFile = $uploadDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['anh_nhanvien']['tmp_name'], $targetFile)) {
                if ($anh_nhanvien && file_exists($uploadDir . $anh_nhanvien)) {
                    unlink($uploadDir . $anh_nhanvien);
                }
                $anh_nhanvien = $fileName;
            } else {
                $error = "Lỗi khi tải ảnh lên.";
            }
        } else {
            $error = "Chỉ chấp nhận file ảnh (jpg, jpeg, png, gif).";
        }
    }

    if (!isset($error)) {
        try {
            $stmt = $login->conn->prepare("UPDATE nhanvien SET ho_ten = ?, email = ?, sdt = ?, ngay_sinh = ?, dia_chi = ?, vai_tro = ?, ngay_bat_dau = ?, anh_nhanvien = ? WHERE id = ?");
            $stmt->execute([$ten, $email, $sdt, $ngay_sinh, $dia_chi, $vai_tro, $ngay_bat_dau, $anh_nhanvien, $id]);
            $success = "Cập nhật nhân viên thành công!";
        } catch (PDOException $e) {
            error_log("Error in edit_employee: " . $e->getMessage());
            $error = "Lỗi khi cập nhật nhân viên: " . $e->getMessage();
        }
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $login->conn->prepare("SELECT anh_nhanvien FROM nhanvien WHERE id = ?");
        $stmt->execute([$id]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($employee['anh_nhanvien'] && file_exists($uploadDir . $employee['anh_nhanvien'])) {
            unlink($uploadDir . $employee['anh_nhanvien']);
        }
        $stmt = $login->conn->prepare("DELETE FROM nhanvien WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Xóa nhân viên thành công!";
    } catch (PDOException $e) {
        error_log("Error in delete_employee: " . $e->getMessage());
        $error = "Lỗi khi xóa nhân viên: " . $e->getMessage();
    }
}

try {
    $stmt = $login->conn->prepare("SELECT id, ho_ten, email, sdt, ngay_sinh, dia_chi, vai_tro, ngay_bat_dau, anh_nhanvien, trang_thai FROM nhanvien");
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error in fetch_employees: " . $e->getMessage());
    $error = "Lỗi khi lấy danh sách nhân viên: " . $e->getMessage();
    $employees = [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý nhân viên - Top 1 Đặt Sân</title>
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <!-- Custom CSS -->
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
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
        .employee-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
        .table thead {
            background-color: #28a745;
            color: #fff;
        }
        .table th, .table td {
            border-color: #28a745;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(40, 167, 69, 0.05);
        }
        .btn-primary, .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-primary:hover, .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .btn-warning {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-warning:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .modal-header {
            background-color: #28a745;
            color: #fff;
            border-bottom: none;
        }
        .modal-content {
            border: 1px solid #28a745;
        }
        .modal-footer .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
        }
        #calendar {
            max-width: 1100px;
            margin: 0 auto;
            min-height: 600px;
        }
        .fc-timegrid-slot {
            height: 2em;
        }
        .fc-timegrid-event {
            font-size: 12px;
            padding: 2px 4px;
            border-radius: 4px;
            margin: 2px;
        }
        .fc-timegrid-col {
            min-width: 100px;
        }
        #no-schedule-message {
            text-align: center;
            color: #721c24;
            margin-top: 20px;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <h4>TOP 1 ĐẶT SÂN</h4>
            <p>Trang quản trị</p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a class="nav-link" href="quanlysan.php"><i class="fas fa-futbol"></i> Quản lý sân</a>
            <a class="nav-link" href="quan-ly-dat-san.php"><i class="fas fa-calendar-alt"></i> Quản lý đặt sân</a>
            <a class="nav-link active" href="quanlynhanvien.php"><i class="fas fa-user-tie"></i> Quản lý nhân viên</a>
            <a class="nav-link" href="quanlykhachhang.php"><i class="fas fa-user-friends"></i> Quản lý khách hàng</a>
       
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h4>Quản lý nhân viên</h4>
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

        <!-- Employee Management -->
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Danh sách nhân viên</h5>
                <button class="btn btn-primary" data-toggle="modal" data-target="#addEmployeeModal">
                    <i class="fas fa-plus"></i> Thêm nhân viên
                </button>
            </div>

            <!-- Hiển thị thông báo thành công hoặc lỗi -->
            <?php if (isset($success)) { ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php } ?>
            <?php if (isset($error)) { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <!-- Bảng danh sách nhân viên -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ảnh</th>
                            <th>Tên nhân viên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Ngày sinh</th>
                            <th>Địa chỉ</th>
                            <th>Vai trò</th>
                            <th>Ngày bắt đầu</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($employees)) { ?>
                            <tr><td colspan="11" class="text-center">Chưa có nhân viên</td></tr>
                        <?php } else { ?>
                            <?php foreach ($employees as $employee) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($employee['id']); ?></td>
                                    <td>
                                        <?php if (!empty($employee['anh_nhanvien'])) { ?>
                                            <img src="<?php echo htmlspecialchars($uploadDir . $employee['anh_nhanvien']); ?>" class="employee-img" alt="Ảnh nhân viên">
                                        <?php } else { ?>
                                            <span>Chưa có ảnh</span>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($employee['ho_ten']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['sdt']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['ngay_sinh'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($employee['dia_chi'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($employee['vai_tro']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['ngay_bat_dau']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['trang_thai']); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-btn"
                                                data-id="<?php echo htmlspecialchars($employee['id']); ?>"
                                                data-ten="<?php echo htmlspecialchars($employee['ho_ten']); ?>"
                                                data-email="<?php echo htmlspecialchars($employee['email']); ?>"
                                                data-sdt="<?php echo htmlspecialchars($employee['sdt']); ?>"
                                                data-ngay_sinh="<?php echo htmlspecialchars($employee['ngay_sinh'] ?? ''); ?>"
                                                data-dia_chi="<?php echo htmlspecialchars($employee['dia_chi'] ?? ''); ?>"
                                                data-vai_tro="<?php echo htmlspecialchars($employee['vai_tro']); ?>"
                                                data-ngay_bat_dau="<?php echo htmlspecialchars($employee['ngay_bat_dau']); ?>"
                                                data-anh_nhanvien="<?php echo htmlspecialchars($employee['anh_nhanvien'] ?? ''); ?>"
                                                data-toggle="modal" data-target="#editEmployeeModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info schedule-btn"
                                                data-id="<?php echo htmlspecialchars($employee['id']); ?>"
                                                data-start-date="<?php echo htmlspecialchars($employee['ngay_bat_dau']); ?>"
                                                data-toggle="modal" data-target="#scheduleModal">
                                            <i class="fas fa-calendar-alt"></i>
                                        </button>
                                        <a href="?delete=<?php echo htmlspecialchars($employee['id']); ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa nhân viên này?')">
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

    <!-- Modal Thêm nhân viên -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm nhân viên mới</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Tên nhân viên</label>
                            <input type="text" name="ten" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="sdt" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="ngay_sinh" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <input type="text" name="dia_chi" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Vai trò</label>
                            <select name="vai_tro" class="form-control" required>
                                <option value="quanly">Quản lý sân</option>
                                <option value="hotro">Hỗ trợ khách hàng</option>
                                <option value="taichinh">Tài chính</option>
                                <option value="nhanvien_san">Nhân viên sân</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Ngày bắt đầu</label>
                            <input type="date" name="ngay_bat_dau" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Ảnh nhân viên</label>
                            <input type="file" name="anh_nhanvien" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" name="add_employee" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Chỉnh sửa nhân viên -->
    <div class="modal fade" id="editEmployeeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa nhân viên</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="edit_id">
                        <input type="hidden" name="old_anh_nhanvien" id="edit_old_anh_nhanvien">
                        <div class="form-group">
                            <label>Tên nhân viên</label>
                            <input type="text" name="ten" id="edit_ten" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="sdt" id="edit_sdt" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Ngày sinh</label>
                            <input type="date" name="ngay_sinh" id="edit_ngay_sinh" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <input type="text" name="dia_chi" id="edit_dia_chi" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Vai trò</label>
                            <select name="vai_tro" id="edit_vai_tro" class="form-control" required>
                                <option value="quanly">Quản lý sân</option>
                                <option value="hotro">Hỗ trợ khách hàng</option>
                                <option value="taichinh">Tài chính</option>
                                <option value="nhanvien_san">Nhân viên sân</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Ngày bắt đầu</label>
                            <input type="date" name="ngay_bat_dau" id="edit_ngay_bat_dau" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Ảnh nhân viên</label>
                            <input type="file" name="anh_nhanvien" class="form-control" accept="image/*">
                            <small>Hiện tại: <span id="current_anh_nhanvien"></span></small>
                        </div>
                        <button type="submit" name="edit_employee" class="btn btn-primary">Lưu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Lịch làm việc -->
    <div class="modal fade" id="scheduleModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lịch làm việc nhân viên</h5>
                    <button type="button" class="close" data-dismiss="modal">×</button>
                </div>
                <div class="modal-body">
                    <div id="calendar"></div>
                    <div id="no-schedule-message">Nhân viên này chưa có lịch làm việc.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/vi.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Xử lý dropdown người dùng
            $('.user-dropdown').click(function(e) {
                e.preventDefault();
                $(this).next('.dropdown-menu').toggleClass('show');
            });

            $(document).click(function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').removeClass('show');
                }
            });

            // Xử lý nút chỉnh sửa nhân viên
            $('.edit-btn').click(function() {
                $('#edit_id').val($(this).data('id'));
                $('#edit_ten').val($(this).data('ten'));
                $('#edit_email').val($(this).data('email'));
                $('#edit_sdt').val($(this).data('sdt'));
                $('#edit_ngay_sinh').val($(this).data('ngay_sinh'));
                $('#edit_dia_chi').val($(this).data('dia_chi'));
                $('#edit_vai_tro').val($(this).data('vai_tro'));
                $('#edit_ngay_bat_dau').val($(this).data('ngay_bat_dau'));
                $('#edit_old_anh_nhanvien').val($(this).data('anh_nhanvien'));
                $('#current_anh_nhanvien').text($(this).data('anh_nhanvien') ? $(this).data('anh_nhanvien') : 'Chưa có ảnh');
            });

            // Định nghĩa các ca làm việc
            const ca = {
                'sang': ['08:00:00', '12:00:00', 'Ca Sáng', '#007bff', '#0056b3'],
                'chieu': ['12:00:00', '17:00:00', 'Ca Chiều', '#ffc107', '#e0a800'],
                'toi': ['17:00:00', '23:00:00', 'Ca Tối', '#dc3545', '#c82333'],
                'ca_ngay': ['08:00:00', '23:00:00', 'Ca Cả Ngày', '#28a745', '#218838']
            };

            // Mẫu ca cố định (theo ngày trong tuần, ví dụ)
            const caPattern = [
                'sang',    // Thứ 2
                'chieu',   // Thứ 3
                'toi',     // Thứ 4
                'ca_ngay', // Thứ 5
                'sang',    // Thứ 6
                'chieu',   // Thứ 7
                'toi'      // Chủ nhật
            ];

            // Hàm tạo lịch tự động
            function generateSchedule(employeeId, startDate, fetchInfo) {
                const events = [];
                const timezoneOffset = '+07:00';
                const start = new Date(fetchInfo.startStr);
                const end = new Date(fetchInfo.endStr);

                // Đảm bảo startDate không nhỏ hơn ngày bắt đầu của nhân viên
                const employeeStartDate = new Date(startDate);
                if (start < employeeStartDate) {
                    start.setTime(employeeStartDate.getTime());
                }

                // Tạo sự kiện cho mỗi ngày trong khoảng thời gian hiển thị
                for (let date = new Date(start); date <= end; date.setDate(date.getDate() + 1)) {
                    const dayOfWeek = date.getDay(); // 0 (Chủ nhật) đến 6 (Thứ 7)
                    const selectedCa = caPattern[dayOfWeek === 0 ? 6 : dayOfWeek - 1]; // Ánh xạ ngày trong tuần với ca
                    const times = ca[selectedCa];
                    const dateStr = date.toISOString().split('T')[0];

                    events.push({
                        id: `${employeeId}-${selectedCa}-${dateStr}`,
                        title: times[2],
                        start: `${dateStr}T${times[0]}${timezoneOffset}`,
                        end: `${dateStr}T${times[1]}${timezoneOffset}`,
                        ca: selectedCa,
                        backgroundColor: times[3],
                        borderColor: times[4]
                    });
                }

                return events;
            }

            // Khởi tạo FullCalendar
            let calendar = null;
            function initializeCalendar(employeeId, startDate) {
                console.log('Khởi tạo lịch cho ID:', employeeId, 'với ngày bắt đầu:', startDate);
                const calendarEl = document.getElementById('calendar');
                if (calendar) {
                    calendar.destroy();
                }

                calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'timeGridDay',
                    locale: 'vi',
                    timeZone: 'Asia/Ho_Chi_Minh',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'timeGridDay,timeGridWeek,dayGridMonth'
                    },
                    slotMinTime: '08:00:00',
                    slotMaxTime: '23:00:00',
                    slotDuration: '01:00:00',
                    initialDate: startDate,
                    editable: true,
                    selectable: false,
                    allDaySlot: false,
                    events: function(fetchInfo, successCallback, failureCallback) {
                        const events = generateSchedule(employeeId, startDate, fetchInfo);
                        if (events.length === 0) {
                            $('#no-schedule-message').show();
                            successCallback([]);
                        } else {
                            $('#no-schedule-message').hide();
                            successCallback(events);
                        }
                    },
                    eventDrop: function(info) {
                        const newStart = info.event.start;
                        const newDate = newStart.toISOString().split('T')[0];
                        // Lấy giờ và phút từ newStart
                        const hour = newStart.getHours();
                        const minute = newStart.getMinutes();
                        const timeInMinutes = hour * 60 + minute; // Chuyển thành phút để so sánh chính xác

                        let newCa;

                        // Xác định ca mới dựa trên khung giờ kéo đến
                        const sangStart = 8 * 60; // 8:00
                        const sangEnd = 12 * 60; // 12:00
                        const chieuStart = 12 * 60; // 12:00
                        const chieuEnd = 17 * 60; // 17:00
                        const toiStart = 17 * 60; // 17:00
                        const toiEnd = 23 * 60; // 23:00

                        if (timeInMinutes >= sangStart && timeInMinutes < sangEnd) {
                            newCa = 'sang';
                        } else if (timeInMinutes >= chieuStart && timeInMinutes < chieuEnd) {
                            newCa = 'chieu';
                        } else if (timeInMinutes >= toiStart && timeInMinutes <= toiEnd) {
                            newCa = 'toi';
                        } else {
                            newCa = 'ca_ngay'; // Mặc định là Ca Cả Ngày nếu ngoài khung
                        }

                        const caTimes = ca[newCa];

                        // Cập nhật sự kiện trên giao diện
                        info.event.setExtendedProp('ca', newCa);
                        info.event.setProp('title', caTimes[2]);
                        const start = `${newDate}T${caTimes[0]}+07:00`;
                        const end = `${newDate}T${caTimes[1]}+07:00`;
                        info.event.setStart(start);
                        info.event.setEnd(end);
                        info.event.setProp('backgroundColor', caTimes[3]);
                        info.event.setProp('borderColor', caTimes[4]);

                        // Cập nhật ID để tránh trùng lặp
                        info.event.setProp('id', `${employeeId}-${newCa}-${newDate}`);

                        Swal.fire('Thành công', 'Đã cập nhật ca làm việc thành công', 'success');
                    },
                    eventClick: function(info) {
                        Swal.fire({
                            title: 'Xác nhận xóa',
                            text: `Bạn có muốn xóa ca '${info.event.title}' không?`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Đồng ý',
                            cancelButtonText: 'Hủy'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                info.event.remove();
                                Swal.fire('Thành công', 'Đã xóa ca làm việc thành công', 'success');
                            }
                        });
                    },
                    eventDidMount: function(info) {
                        console.log('Sự kiện hiển thị:', info.event.title, info.event.start, info.event.end);
                    },
                    datesSet: function(info) {
                        console.log('Lịch hiển thị:', info.start, info.end);
                    },
                    height: 600,
                    eventContent: function(arg) {
                        return { html: `<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 12px; color: black;">${arg.event.title}</div>` };
                    }
                });
                calendar.render();
                console.log('Lịch đã hiển thị');
            }

            // Xử lý nút xem lịch làm việc
            $('.schedule-btn').click(function() {
                const employeeId = $(this).data('id');
                const startDate = $(this).data('start-date');
                console.log('Mở lịch cho ID:', employeeId, 'với ngày bắt đầu:', startDate);
                $('#no-schedule-message').hide();

                // Khởi tạo lịch ngay lập tức
                initializeCalendar(employeeId, startDate);

                // Mở modal
                $('#scheduleModal').modal('show');
            });

            // Đóng modal thì hủy lịch
            $('#scheduleModal').on('hidden.bs.modal', function () {
                if (calendar) {
                    calendar.destroy();
                    calendar = null;
                }
                $('#no-schedule-message').hide();
            });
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