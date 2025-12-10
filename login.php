<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'class/clslogin.php';

// Add debug logging
error_log("Login page loaded");

// Kiểm tra nếu người dùng đã đăng nhập, chuyển hướng theo vai trò
if (isset($_SESSION['user_id']) && isset($_SESSION['vai_tro'])) {
    if ($_SESSION['vai_tro'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        // Kiểm tra nếu có URL chuyển hướng được lưu trong session
        if (isset($_SESSION['redirect_url'])) {
            $redirect_url = $_SESSION['redirect_url'];
            unset($_SESSION['redirect_url']); // Xóa URL sau khi sử dụng
            header("Location: " . $redirect_url);
        } else {
            header("Location: index.php");
        }
    }
    exit();
}

$login = new Login();
$error = '';
$username = '';
$login_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $remember = isset($_POST['remember']) && $_POST['remember'] === 'on';

    if (!empty($username) && !empty($password)) {
        $result = $login->login($username, $password, $remember);
        if ($result === true) {
            $login_success = true;
            $vai_tro = $_SESSION['vai_tro'];
            
            // Chuyển hướng dựa trên vai trò và URL được lưu
            if ($vai_tro === 'admin') {
                header("Location: admin/index.php");
            } else {
                if (isset($_SESSION['redirect_url'])) {
                    $redirect_url = $_SESSION['redirect_url'];
                    unset($_SESSION['redirect_url']);
                    header("Location: " . $redirect_url);
                } else {
                    header("Location: index.php");
                }
            }
            exit();
        } else {
            $error = $result;
        }
    } else {
        $error = "Vui lòng điền đầy đủ thông tin";
    }
}

// Lấy lỗi từ session (nếu có) và xóa sau khi sử dụng
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Lưu username để điền lại form nếu có lỗi
$username = isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '';

// Hiển thị thông báo đăng ký thành công (nếu có)
$register_success = isset($_SESSION['register_success']);
if ($register_success) {
    unset($_SESSION['register_success']);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đăng nhập - Top1DatSan</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        .login-container {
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
        .form-control {
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s;
            width: 100%;
            color: #333 !important;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
        }
        .form-control::placeholder {
            color: #999 !important;
        }
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .form-check-input {
            margin-right: 10px;
        }
        .form-check-label {
            color: #666;
            font-size: 14px;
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
        .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s;
            width: 100%;
            text-transform: uppercase;
            color: #fff !important;
        }
        .btn-primary:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .register-link {
            margin-top: 15px;
            display: block;
        }
        .register-link a {
            color: #666;
            font-size: 14px;
            text-decoration: none;
        }
        .register-link a:hover {
            color: #28a745;
            text-decoration: underline;
        }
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
        .input-group {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            z-index: 10;
        }
        .toggle-password:hover {
            color: #28a745;
        }
    </style>
</head>
<body>
    <div id="successModal" class="success-modal">
        <div class="modal-content">
            <i class="fas fa-check-circle success-icon"></i>
            <h2 class="modal-title text-2xl font-bold mb-4">Đăng nhập thành công!</h2>
            <p class="modal-message text-gray-600 mb-6">Chào mừng bạn đến với Top1DatSan!</p>
            <button id="continueButton" class="modal-button">Tiếp tục</button>
        </div>
    </div>

    <div class="login-container">
        <div class="site-logo">
            <a href="index.php">
                <img src="images/logo_dki.jpg" alt="Logo">
            </a>
        </div>
        <h2>Đăng nhập</h2>
        <?php if ($register_success): ?>
            <div class="alert alert-success">Đăng ký thành công! Vui lòng đăng nhập.</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Email hoặc Tên đăng nhập</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <i class="fas fa-eye toggle-password" id="togglePassword" title="Hiện/Ẩn mật khẩu"></i>
                </div>
            </div>
            <div class="form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
            </div>
            <button type="submit" class="btn btn-primary">Đăng nhập</button>
            <p><a href="quenmk.php">Quên mật khẩu?</a></p>
            <div class="register-link">
                <a href="regis.php">Chưa có tài khoản, đăng ký ngay</a>
            </div>
        </form>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = password.type === 'password' ? 'text' : 'password';
            password.type = type;
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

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

        function redirectByRole() {
            const vaiTro = '<?php echo isset($vai_tro) ? $vai_tro : ''; ?>';
            switch (vaiTro) {
                case 'admin':
                    window.location.href = 'admin/index.php';
                    break;
           
                case 'khachhang':
                default:
                    window.location.href = 'index.php';
                    break;
            }
        }

        document.getElementById('continueButton')?.addEventListener('click', redirectByRole);

        <?php if ($login_success): ?>
            showSuccessModal();
            setTimeout(redirectByRole, 3000);
        <?php endif; ?>
    </script>

    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>