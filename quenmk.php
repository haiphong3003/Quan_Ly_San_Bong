<?php
require_once 'class/clslogin.php';
$login = new Login();
session_start();

$message = '';
$showConfirmButton = false;

if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $result = $login->forgotPassword($email);

    if ($result === true) {
        $message = "Mật khẩu tạm thời đã được gửi tới email: " . htmlspecialchars($email) . ". Vui lòng kiểm tra hộp thư (bao gồm thư mục Spam) và bấm nút 'Xác nhận đã nhận mail' bên dưới để quay về trang đăng nhập.";
        $showConfirmButton = true;
    } else {
        $message = $result;
    }
}

if (isset($_POST['confirm_received'])) {
    $message = "Đã xác nhận nhận mail thành công! Đang chuyển hướng về trang đăng nhập...";
    header("refresh:3;url=http://localhost/top1datsan/login.php");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - Top1DatSan</title>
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
        .forgot-password-container {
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
        .btn-primary, .btn-success {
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
        .btn-primary:hover, .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .back-link {
            margin-top: 15px;
            display: block;
        }
        .back-link a {
            color: #666;
            font-size: 14px;
            text-decoration: none;
        }
        .back-link a:hover {
            color: #28a745;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="forgot-password-container">
        <div class="site-logo">
            <a href="index.php">
                <img src="images/logo_dki.jpg" alt="Logo">
            </a>
        </div>
        <h2>Quên mật khẩu</h2>

        <?php if (!isset($_POST['confirm_received'])): ?>
            <?php if (!$showConfirmButton): ?>
                <form method="post" id="forgotPasswordForm">
                    <div class="form-group">
                        <label for="email">Nhập Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Gửi mật khẩu tạm thời</button>
                </form>
            <?php else: ?>
                <form method="post">
                    <button type="submit" name="confirm_received" class="btn btn-success">Xác nhận đã nhận mail</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'thành công') !== false || strpos($message, 'gửi tới') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_POST['confirm_received'])): ?>
            <div class="back-link">
                <a href="http://localhost/top1datsan/login.php">Quay lại trang đăng nhập</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.getElementById('forgotPasswordForm')?.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Vui lòng nhập email hợp lệ!');
            }
        });
    </script>

    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <script src="js/main.js"></script>

    <?php include 'chatbox.php'; ?>
</body>
</html>