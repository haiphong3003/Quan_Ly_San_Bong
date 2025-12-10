<?php
session_start();
require_once('../class/clslogin.php');

// Kiểm tra đăng nhập và quyền khách hàng
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] != 'khachhang') {
    header("Location: ../login.php");
    exit();
}

// Khởi tạo đối tượng Login
$login = new Login();
$message = '';
$change_success = false;

// Xử lý đổi mật khẩu
if (isset($_POST['submit'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Kiểm tra các trường nhập liệu
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = "Vui lòng điền đầy đủ các trường!";
    } elseif ($new_password !== $confirm_password) {
        $message = "Mật khẩu mới và xác nhận mật khẩu không khớp!";
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $new_password)) {
        $message = "Mật khẩu mới phải có ít nhất 8 ký tự, bao gồm chữ cái và số!";
    } else {
        try {
            // Lấy thông tin người dùng
            $stmt = $login->conn->prepare("SELECT mat_khau FROM taikhoan WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Kiểm tra mật khẩu hiện tại
                $loginReflection = new ReflectionClass($login);
                $verifyPasswordMethod = $loginReflection->getMethod('verifyPassword');
                $verifyPasswordMethod->setAccessible(true);
                $isPasswordCorrect = $verifyPasswordMethod->invoke($login, $current_password, $user['mat_khau']);

                if (!$isPasswordCorrect) {
                    $message = "Mật khẩu hiện tại không đúng!";
                } else {
                    // Hash mật khẩu mới
                    $hashPasswordMethod = $loginReflection->getMethod('hashPassword');
                    $hashPasswordMethod->setAccessible(true);
                    $hashedNewPassword = $hashPasswordMethod->invoke($login, $new_password);

                    // Cập nhật mật khẩu mới vào database
                    $stmt = $login->conn->prepare("UPDATE taikhoan SET mat_khau = ? WHERE id = ?");
                    if ($stmt->execute([$hashedNewPassword, $_SESSION['user_id']])) {
                        $message = "Đổi mật khẩu thành công!";
                        $change_success = true;
                    } else {
                        $message = "Đổi mật khẩu thất bại. Vui lòng thử lại!";
                    }
                }
            } else {
                $message = "Không tìm thấy thông tin người dùng!";
            }
        } catch (PDOException $e) {
            $message = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu - Top1DatSan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/auth.css">
    <style>
        body {
            background-image: url('https://images.unsplash.com/photo-1570498834749-82d9d473311f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }
        .change-password-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
            position: relative;
            z-index: 2;
            color: #333;
        }
        .site-logo {
            margin-bottom: 20px;
        }
        .site-logo img {
            max-width: 120px;
        }
        h2 {
            color: #28a745;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            color: #28a745;
            font-size: 14px;
            font-weight: 500;
        }
        .form-input {
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s;
            width: 100%;
            color: #333;
        }
        .form-input:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
            outline: none;
        }
        .form-input::placeholder {
            color: #999;
        }
        .alert-danger, .alert-success {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .auth-button {
            background-color: #28a745;
            border-color: #28a745;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s;
            width: 100%;
            text-transform: uppercase;
            color: #fff;
        }
        .auth-button:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .auth-link {
            margin-top: 15px;
            display: block;
        }
        .auth-link a {
            color: #666;
            font-size: 14px;
            text-decoration: none;
        }
        .auth-link a:hover {
            color: #28a745;
            text-decoration: underline;
        }
        /* Show/Hide Password Styles */
        .password-container {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 16px;
        }
        .password-toggle:hover {
            color: #28a745;
        }
        /* Modal Styles */
        .success-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0);
            z-index: 1000;
            transition: background 0.3s ease-in-out;
        }
        .success-modal.show {
            background: rgba(0, 0, 0, 0.5);
        }
        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -60%);
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            opacity: 0;
            visibility: hidden;
            transition: all 0.5s ease-in-out;
        }
        .modal-content.show {
            transform: translate(-50%, -50%);
            opacity: 1;
            visibility: visible;
        }
        .success-icon {
            color: #28a745;
            font-size: 60px;
            margin-bottom: 20px;
            transform: scale(0.5);
            opacity: 0;
            transition: all 0.5s ease-in-out 0.2s;
        }
        .success-icon.show {
            transform: scale(1);
            opacity: 1;
        }
        .modal-title {
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease-in-out 0.3s;
        }
        .modal-title.show {
            transform: translateY(0);
            opacity: 1;
        }
        .modal-message {
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease-in-out 0.4s;
        }
        .modal-message.show {
            transform: translateY(0);
            opacity: 1;
        }
        .modal-button {
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            transform: scale(1);
            background: #28a745;
            color: white;
            border: none;
            margin-top: 20px;
        }
        .modal-button:hover {
            transform: scale(1.05);
            background: #218838;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }
        .success-icon.bounce {
            animation: bounce 1s ease;
        }
    </style>
</head>
<body>
    <!-- Modal Thông báo đổi mật khẩu thành công -->
    <div id="successModal" class="success-modal">
        <div class="modal-content">
            <i class="fas fa-check-circle success-icon"></i>
            <h2 class="modal-title text-2xl font-bold mb-4">Đổi mật khẩu thành công!</h2>
            <p class="modal-message text-gray-600 mb-6">Mật khẩu của bạn đã được cập nhật.</p>
            <button id="continueButton" class="modal-button">Quay lại trang chính</button>
        </div>
    </div>

    <div class="change-password-container">
        <div class="site-logo">
            <a href="index.php">
            </a>
        </div>
        <h2>Đổi mật khẩu</h2>
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'thành công') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <form id="changePasswordForm" method="POST" action="doimk.php" class="space-y-4">
            <div class="form-group">
                <label for="current_password">Mật khẩu hiện tại</label>
                <div class="password-container">
                    <input type="password" id="current_password" name="current_password" class="form-input" required>
                    <button type="button" class="password-toggle" id="toggleCurrentPassword">
                        <i id="currentPasswordIcon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <div class="password-container">
                    <input type="password" id="new_password" name="new_password" class="form-input" required>
                    <button type="button" class="password-toggle" id="toggleNewPassword">
                        <i id="newPasswordIcon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu mới</label>
                <div class="password-container">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                    <button type="button" class="password-toggle" id="toggleConfirmPassword">
                        <i id="confirmPasswordIcon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" name="submit" class="auth-button">Đổi mật khẩu</button>
        </form>
        <div class="auth-link">
            <a href="../index.php">Quay lại trang chủ </a>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        document.addEventListener('DOMContentLoaded', function () {
            const toggleCurrentPassword = document.getElementById('toggleCurrentPassword');
            const toggleNewPassword = document.getElementById('toggleNewPassword');
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const currentPassword = document.getElementById('current_password');
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            const currentPasswordIcon = document.getElementById('currentPasswordIcon');
            const newPasswordIcon = document.getElementById('newPasswordIcon');
            const confirmPasswordIcon = document.getElementById('confirmPasswordIcon');

            if (!toggleCurrentPassword || !toggleNewPassword || !toggleConfirmPassword) {
                console.error('Toggle buttons not found!');
                return;
            }

            toggleCurrentPassword.addEventListener('click', function () {
                const type = currentPassword.type === 'password' ? 'text' : 'password';
                currentPassword.type = type;
                currentPasswordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });

            toggleNewPassword.addEventListener('click', function () {
                const type = newPassword.type === 'password' ? 'text' : 'password';
                newPassword.type = type;
                newPasswordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });

            toggleConfirmPassword.addEventListener('click', function () {
                const type = confirmPassword.type === 'password' ? 'text' : 'password';
                confirmPassword.type = type;
                confirmPasswordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });
        });

        // Form Validation
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/;

            if (!passwordRegex.test(newPassword)) {
                e.preventDefault();
                alert('Mật khẩu mới phải có ít nhất 8 ký tự, bao gồm chữ cái và số!');
            } else if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Mật khẩu mới và xác nhận mật khẩu không khớp!');
            }
        });

        // Show Success Modal
        function showSuccessModal() {
            const modal = document.getElementById('successModal');
            const content = modal.querySelector('.modal-content');
            const icon = modal.querySelector('.success-icon');
            const title = modal.querySelector('.modal-title');
            const message = modal.querySelector('.modal-message');

            modal.style.display = 'block';

            setTimeout(() => {
                modal.classList.add('show');
                content.classList.add('show');
                setTimeout(() => {
                    icon.classList.add('show', 'bounce');
                    setTimeout(() => {
                        title.classList.add('show');
                        setTimeout(() => {
                            message.classList.add('show');
                        }, 100);
                    }, 100);
                }, 200);
            }, 10);
        }

        // Redirect to Index
        function redirectToIndex() {
            window.location.href = 'index.php';
        }

        // Handle Continue Button
        document.getElementById('continueButton')?.addEventListener('click', redirectToIndex);

        // Auto-redirect after 3 seconds if success
        <?php if ($change_success): ?>
            showSuccessModal();
            setTimeout(redirectToIndex, 3000);
        <?php endif; ?>
    </script>
</body>
</html>