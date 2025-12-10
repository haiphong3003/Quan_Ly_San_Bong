<?php
require_once 'class/clslogin.php';
$login = new Login();
session_start();

$message = '';
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if (isset($_POST['submit'])) {
    $newPassword = trim($_POST['new_password']);
    $result = $login->resetPassword($token, $newPassword);

    if ($result === true) {
        $message = "Mật khẩu đã được đặt lại thành công. <a href='login.php'>Đăng nhập ngay</a>";
    } else {
        $message = $result;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .reset-password-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .message {
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <h2 class="text-center mb-4">Đổi mật khẩu</h2>
        <form method="post" id="resetPasswordForm">
            <div class="mb-3">
                <label for="new_password" class="form-label">Mật khẩu mới:</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Cập nhật mật khẩu</button>
        </form>
        <?php if ($message): ?>
            <div class="message alert <?php echo strpos($message, 'thành công') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
            const password = document.getElementById('new_password').value;
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/;
            if (!passwordRegex.test(password)) {
                e.preventDefault();
                alert('Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ cái và số!');
            }
        });
    </script>
</body>
</html>