<?php
session_start();
require_once 'class/clslogin.php';
$login = new Login();

$registration_success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("POST Data: " . print_r($_POST, true));

    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $teamName = isset($_POST['teamName']) ? trim($_POST['teamName']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $representativeName = isset($_POST['representativeName']) ? trim($_POST['representativeName']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($email) || empty($phone) || empty($password)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc";
    } else {
        $result = $login->register($username, $teamName, $email, $phone, $representativeName, $password);
        
        if ($result === true) {
            error_log("Registration successful for user: " . $username);
            $registration_success = true;
        } else {
            $error = $result;
            error_log("Registration failed: " . $error);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Tài Khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/auth.css">
    <style>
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
        .modal-buttons {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.5s ease-in-out 0.5s;
        }
        .modal-buttons.show {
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
        }
        .modal-button:hover {
            transform: scale(1.05);
        }
        .login-button {
            background: #28a745;
            color: white;
            border: none;
        }
        .login-button:hover {
            background: #218838;
        }
        .register-again-button {
            background: #f8f9fa;
            color: #333;
            border: 1px solid #ddd;
        }
        .register-again-button:hover {
            background: #e2e6ea;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-20px);}
            60% {transform: translateY(-10px);}
        }
        .success-icon.bounce {
            animation: bounce 1s ease;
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
        }
        .password-toggle:hover {
            color: #28a745;
        }
    </style>
</head>
<body>
    <!-- Thông báo thành công -->
    <div id="successModal" class="success-modal">
        <div class="modal-content">
            <i class="fas fa-check-circle success-icon"></i>
            <h2 class="modal-title text-2xl font-bold mb-4">Đăng ký thành công!</h2>
            <p class="modal-message text-gray-600 mb-6">Tài khoản của bạn đã được tạo thành công.</p>
            <div class="modal-buttons">
                <button onclick="window.location.href='login.php'" class="modal-button login-button">
                    Đăng nhập ngay
                </button>
                <button onclick="resetFormAndCloseModal()" class="modal-button register-again-button">
                    Đăng ký tài khoản khác
                </button>
            </div>
        </div>
    </div>

    <!-- Form đăng ký -->
    <div id="formContainer" class="auth-container register-container">
        <div class="register-grid">
            <!-- Phần hình ảnh -->
            <div class="image-container">
                <img src="https://images.unsplash.com/photo-1556056504-5c7696c4c28d" alt="Sân bóng đá" class="w-full h-full object-cover">
            </div>
            <!-- Phần form -->
            <div class="space-y-4">
                <div class="auth-header">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Đăng Ký Tài Khoản</h2>
                </div>
                <?php if (!empty($error)): ?>
                    <div class="text-red-500 mb-4"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form id="registrationForm" method="POST" action="regis.php" onsubmit="return validateForm()" class="space-y-4">
                    <!-- Tên đăng nhập -->
                    <div class="form-group">
                        <label for="username">Tên đăng nhập</label>
                        <input type="text" id="username" name="username" class="form-input">
                        <p id="usernameError" class="error"></p>
                    </div>
                    <!-- Tên đội bóng -->
                    <div class="form-group">
                        <label for="teamName">Tên đội bóng (Có thể để trống)</label>
                        <input type="text" id="teamName" name="teamName" class="form-input">
                        <p id="teamNameError" class="error"></p>
                    </div>
                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input">
                        <p id="emailError" class="error"></p>
                    </div>
                    <!-- Số điện thoại -->
                    <div class="form-group">
                        <label for="phone">Số điện thoại</label>
                        <input type="tel" id="phone" name="phone" class="form-input">
                        <p id="phoneError" class="error"></p>
                    </div>
                    <!-- Tên người đại diện -->
                    <div class="form-group">
                        <label for="representativeName">Tên người đại diện (tùy chọn)</label>
                        <input type="text" id="representativeName" name="representativeName" class="form-input">
                        <p id="representativeNameError" class="error"></p>
                    </div>
                    <!-- Mật khẩu -->
                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" class="form-input">
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i id="passwordIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                        <p id="passwordError" class="error"></p>
                    </div>
                    <!-- Xác nhận mật khẩu -->
                    <div class="form-group">
                        <label for="confirmPassword">Xác nhận mật khẩu</label>
                        <div class="password-container">
                            <input type="password" id="confirmPassword" name="confirmPassword" class="form-input">
                            <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                <i id="confirmPasswordIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                        <p id="confirmPasswordError" class="error"></p>
                    </div>
                    <!-- Nút -->
                    <div class="flex gap-4">
                        <button type="submit" id="submitBtn" class="auth-button" name="submit">
                            Đăng ký
                        </button>
                    </div>
                    <!-- Liên kết đăng nhập -->
                    <div class="auth-link">
                        Đã có tài khoản? <a href="login.php">Đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const passwordIcon = document.getElementById('passwordIcon');
        const confirmPasswordIcon = document.getElementById('confirmPasswordIcon');

        togglePassword.addEventListener('click', function () {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            passwordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        });

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPassword.type === 'password' ? 'text' : 'password';
            confirmPassword.type = type;
            confirmPasswordIcon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
        });

        // Show Success Modal
        function showSuccessModal() {
            const modal = document.getElementById('successModal');
            const content = modal.querySelector('.modal-content');
            const icon = modal.querySelector('.success-icon');
            const title = modal.querySelector('.modal-title');
            const message = modal.querySelector('.modal-message');
            const buttons = modal.querySelector('.modal-buttons');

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
                            setTimeout(() => {
                                buttons.classList.add('show');
                            }, 100);
                        }, 100);
                    }, 100);
                }, 200);
            }, 10);
        }

        // Reset Form and Close Modal
        function resetFormAndCloseModal() {
            const modal = document.getElementById('successModal');
            const content = modal.querySelector('.modal-content');
            const icon = modal.querySelector('.success-icon');
            const title = modal.querySelector('.modal-title');
            const message = modal.querySelector('.modal-message');
            const buttons = modal.querySelector('.modal-buttons');

            buttons.classList.remove('show');
            message.classList.remove('show');
            title.classList.remove('show');
            icon.classList.remove('show', 'bounce');
            content.classList.remove('show');
            modal.classList.remove('show');

            setTimeout(() => {
                modal.style.display = 'none';
                resetForm();
            }, 500);
        }

        // Close Modal on Background Click
        document.getElementById('successModal').addEventListener('click', function(event) {
            if (event.target === this) {
                resetFormAndCloseModal();
            }
        });

        // Form Validation
        function validateForm() {
            const errors = {};
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (!username || username.length < 2) {
                errors.username = "Tên đăng nhập phải có ít nhất 2 ký tự";
            }
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errors.email = "Vui lòng nhập địa chỉ email hợp lệ";
            }
            if (!phone || !/^\d{10,12}$/.test(phone)) {
                errors.phone = "Số điện thoại phải có 10-12 chữ số";
            }
            if (!password || !/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/.test(password)) {
                errors.password = "Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ cái và số";
            }
            if (password !== confirmPassword) {
                errors.confirmPassword = "Mật khẩu không khớp";
            }

            Object.keys(errors).forEach(key => {
                document.getElementById(`${key}Error`).textContent = errors[key] || '';
                const input = document.getElementById(key);
                if (input) {
                    input.className = `form-input ${errors[key] ? 'input-error' : ''}`;
                }
            });

            return Object.keys(errors).length === 0;
        }

        // Reset Form
        function resetForm() {
            document.getElementById('registrationForm').reset();
            const errorElements = document.querySelectorAll('.error');
            errorElements.forEach(el => el.textContent = '');
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => input.className = 'form-input');
            // Reset password fields to password type
            password.type = 'password';
            confirmPassword.type = 'password';
            passwordIcon.className = 'fas fa-eye';
            confirmPasswordIcon.className = 'fas fa-eye';
        }

        // Show Modal on Successful Registration
        <?php if ($registration_success): ?>
            showSuccessModal();
        <?php endif; ?>
    </script>

    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <script src="js/main.js"></script>

    <?php include 'chatbox.php'; ?>
</body>
</html>