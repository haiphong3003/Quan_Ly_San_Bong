<?php
session_start();
require_once('../class/connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

try {
    // Lấy thông tin người dùng hiện tại
    $stmt = $pdo_conn->prepare("SELECT * FROM taikhoan WHERE id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user_info = $stmt->fetch(PDO::FETCH_ASSOC);

    // Xử lý form submit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ten_doi_bong = filter_input(INPUT_POST, 'ten_doi_bong', FILTER_SANITIZE_STRING);
        $nguoi_dai_dien = filter_input(INPUT_POST, 'nguoi_dai_dien', FILTER_SANITIZE_STRING);
        $so_dien_thoai = filter_input(INPUT_POST, 'so_dien_thoai', FILTER_SANITIZE_STRING);

        // Validate input
        $errors = [];
        if (empty($so_dien_thoai) || !preg_match('/^[0-9]{10}$/', $so_dien_thoai)) {
            $errors[] = "Số điện thoại không hợp lệ";
        }

        // Xử lý upload ảnh đại diện
        $anh_dai_dien = $user_info['anh_dai_dien']; // Giữ ảnh cũ nếu không upload ảnh mới
        if (isset($_FILES['anh_dai_dien']) && $_FILES['anh_dai_dien']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['anh_dai_dien'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB

            if (!in_array($file['type'], $allowed_types)) {
                $errors[] = "Chỉ chấp nhận file ảnh định dạng JPG, PNG hoặc GIF";
            } elseif ($file['size'] > $max_size) {
                $errors[] = "Kích thước file không được vượt quá 5MB";
            } else {
                $upload_dir = '../uploads/avatars/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $file_name = 'avatar_' . $user_id . '_' . time() . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;

                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    // Xóa ảnh cũ nếu có
                    if (!empty($user_info['anh_dai_dien']) && file_exists('../' . $user_info['anh_dai_dien'])) {
                        unlink('../' . $user_info['anh_dai_dien']);
                    }
                    $anh_dai_dien = 'uploads/avatars/' . $file_name;
                } else {
                    $errors[] = "Có lỗi xảy ra khi upload ảnh";
                }
            }
        }

        if (empty($errors)) {
            try {
                // Cập nhật thông tin
                $stmt = $pdo_conn->prepare("
                    UPDATE taikhoan 
                    SET ten_doi_bong = :ten_doi_bong,
                        nguoi_dai_dien = :nguoi_dai_dien,
                        so_dien_thoai = :so_dien_thoai,
                        anh_dai_dien = :anh_dai_dien
                    WHERE id = :user_id
                ");

                $stmt->bindParam(':ten_doi_bong', $ten_doi_bong);
                $stmt->bindParam(':nguoi_dai_dien', $nguoi_dai_dien);
                $stmt->bindParam(':so_dien_thoai', $so_dien_thoai);
                $stmt->bindParam(':anh_dai_dien', $anh_dai_dien);
                $stmt->bindParam(':user_id', $user_id);
                $stmt->execute();

                $success_message = "Cập nhật thông tin thành công!";

                // Refresh user info
                $stmt = $pdo_conn->prepare("SELECT * FROM taikhoan WHERE id = :user_id");
                $stmt->bindParam(':user_id', $user_id);
                $stmt->execute();
                $user_info = $stmt->fetch(PDO::FETCH_ASSOC);

            } catch (Exception $e) {
                $error_message = "Đã có lỗi xảy ra: " . $e->getMessage();
            }
        } else {
            $error_message = implode("<br>", $errors);
        }
    }
} catch (PDOException $e) {
    $error_message = "Đã có lỗi xảy ra: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa hồ sơ - Top 1 Đặt Sân</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <style>
        .profile-form {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .profile-form input[type="text"],
        .profile-form input[type="tel"],
        .profile-form input[type="email"] {
            color: #333;
            background-color: #fff;
        }
        .profile-form label {
            color: #333;
            font-weight: 600;
        }
        .form-control {
            color: #333 !important;
        }
        .form-control:disabled,
        .form-control[readonly] {
            background-color: #e9ecef;
            color: #495057 !important;
        }
        .current-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: block;
            object-fit: cover;
            border: 3px solid #007bff;
        }
        .avatar-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9ecef;
            font-size: 48px;
            color: #6c757d;
        }
        .form-text {
            color: #6c757d !important;
        }
        body {
            color: #333;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <?php include 'menu_khachhang.php'; ?>

    <div class="container">
        <div class="profile-form">
            <h2 class="text-center mb-4">Sửa thông tin hồ sơ</h2>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <!-- Hiển thị ảnh đại diện hiện tại hoặc chữ cái đầu của tên đăng nhập -->
                <?php if (!empty($user_info['anh_dai_dien'])): ?>
                    <img src="<?php echo '../' . htmlspecialchars($user_info['anh_dai_dien']); ?>" alt="Avatar" class="current-avatar">
                <?php else: ?>
                    <div class="avatar-placeholder">
                        <?php echo strtoupper(substr($user_info['ten_dang_nhap'], 0, 1)); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="anh_dai_dien">Ảnh đại diện mới</label>
                    <input type="file" class="form-control-file" id="anh_dai_dien" name="anh_dai_dien" accept="image/*">
                    <small class="form-text text-muted">Chọn ảnh định dạng JPG, PNG hoặc GIF (tối đa 5MB)</small>
                </div>

                <div class="form-group">
                    <label for="ten_dang_nhap">Tên đăng nhập</label>
                    <input type="text" class="form-control" id="ten_dang_nhap" value="<?php echo htmlspecialchars($user_info['ten_dang_nhap']); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="ten_doi_bong">Tên đội bóng</label>
                    <input type="text" class="form-control" id="ten_doi_bong" name="ten_doi_bong" value="<?php echo htmlspecialchars($user_info['ten_doi_bong']); ?>">
                </div>

                <div class="form-group">
                    <label for="nguoi_dai_dien">Người đại diện</label>
                    <input type="text" class="form-control" id="nguoi_dai_dien" name="nguoi_dai_dien" value="<?php echo htmlspecialchars($user_info['nguoi_dai_dien']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="so_dien_thoai">Số điện thoại</label>
                    <input type="tel" class="form-control" id="so_dien_thoai" name="so_dien_thoai" value="<?php echo htmlspecialchars($user_info['so_dien_thoai']); ?>" required pattern="[0-9]{10}">
                    <small class="form-text text-muted">Số điện thoại phải có 10 chữ số</small>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
                    <a href="ho_so.php" class="btn btn-secondary ml-2">Quay lại</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        // Preview ảnh trước khi upload
        document.getElementById('anh_dai_dien').onchange = function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.querySelector('.current-avatar') || document.querySelector('.avatar-placeholder');
                    if (img.tagName === 'DIV') {
                        // Nếu đang hiển thị placeholder, thay thế bằng img
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.alt = 'Avatar';
                        newImg.className = 'current-avatar';
                        img.parentNode.replaceChild(newImg, img);
                    } else {
                        // Nếu đã có img, chỉ cần cập nhật src
                        img.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html> 







