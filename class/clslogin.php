<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/src/SMTP.php';
require_once __DIR__ . '/../phpmailer/src/Exception.php';

class Login {
    public $conn;

    public function __construct() {
        $host = 'localhost';
        $username = 'root';
        $password = '';
        $dbname = 'football';
        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            error_log("Kết nối CSDL thành công");
        } catch (PDOException $e) {
            error_log("Kết nối CSDL thất bại: " . $e->getMessage());
            die("Kết nối thất bại: " . $e->getMessage());
        }
    }

    private function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    private function verifyPassword($password, $hashedPassword) {
        return password_verify($password, $hashedPassword);
    }

    private function generateTempPassword() {
        $chars = 'admirals';
        $tempPassword = '';
        for ($i = 0; $i < 8; $i++) {
            $tempPassword .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $tempPassword;
    }

    public function register($username, $teamName, $email, $phone, $representativeName, $password, $status = 'Hoạt động') {
        try {
            if (empty($username) || strlen($username) < 2) {
                return "Tên đăng nhập phải có ít nhất 2 ký tự";
            }
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return "Vui lòng nhập địa chỉ email hợp lệ";
            }
            if (empty($phone) || !preg_match('/^\d{10,12}$/', $phone)) {
                return "Số điện thoại phải có 10-12 chữ số";
            }
            if (empty($password) || !preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
                return "Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ cái và số";
            }

            // Kiểm tra trùng lặp ở cả hai bảng
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM taikhoan WHERE ten_dang_nhap = ? OR email = ? UNION SELECT COUNT(*) FROM khachhang WHERE ten_dang_nhap = ? OR email = ?");
            $stmt->execute([$username, $email, $username, $email]);
            if ($stmt->fetchColumn() > 0) {
                return "Tên đăng nhập hoặc email đã được sử dụng";
            }

            // Thêm vào bảng taikhoan
            $hashedPassword = $this->hashPassword($password);
            $sql = "INSERT INTO taikhoan (ten_dang_nhap, ten_doi_bong, email, so_dien_thoai, nguoi_dai_dien, mat_khau, ngay_tao, vai_tro, trang_thai) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), 'khachhang', ?)";
            $stmt = $this->conn->prepare($sql);
            $result = $stmt->execute([$username, $teamName, $email, $phone, $representativeName, $hashedPassword, $status]);

            if ($result) {
                // Đồng bộ vào bảng khachhang
                $sqlKhachHang = "INSERT INTO khachhang (ten_dang_nhap, ten_doi_bong, email, sdt, nguoi_dai_dien, trang_thai, ngay_tao) 
                                 VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmtKhachHang = $this->conn->prepare($sqlKhachHang);
                $resultKhachHang = $stmtKhachHang->execute([$username, $teamName, $email, $phone, $representativeName, $status]);

                if ($resultKhachHang) {
                    error_log("Đăng ký thành công và đồng bộ cho user: " . $username);
                    return true;
                } else {
                    // Nếu thất bại, xóa bản ghi vừa thêm trong taikhoan để đảm bảo đồng bộ
                    $this->conn->prepare("DELETE FROM taikhoan WHERE ten_dang_nhap = ?")->execute([$username]);
                    $error = $stmtKhachHang->errorInfo();
                    error_log("Đồng bộ thất bại với khachhang. Lỗi: " . print_r($error, true));
                    return "Lỗi khi đồng bộ với bảng khachhang: " . $error[2];
                }
            } else {
                $error = $stmt->errorInfo();
                error_log("Đăng ký thất bại. Lỗi: " . print_r($error, true));
                return "Lỗi khi đăng ký: " . $error[2];
            }
        } catch (PDOException $e) {
            error_log("PDO Exception: " . $e->getMessage());
            return "Lỗi khi đăng ký: " . $e->getMessage();
        }
    }

    public function login($username, $password, $remember = false) {
        if (empty($username)) {
            return "Vui lòng nhập email hoặc tên đăng nhập";
        }
        if (empty($password)) {
            return "Vui lòng nhập mật khẩu";
        }

        try {
            $stmt = $this->conn->prepare("SELECT * FROM taikhoan WHERE ten_dang_nhap = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return "Email hoặc tên đăng nhập không tồn tại";
            }
            if (!$this->verifyPassword($password, $user['mat_khau'])) {
                return "Mật khẩu không đúng";
            }
            if ($user['trang_thai'] === 'Vô hiệu hóa') {
                return "Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.";
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['ten_dang_nhap'] = $user['ten_dang_nhap'];
            $_SESSION['ten_doi_bong'] = $user['ten_doi_bong'];
            $_SESSION['vai_tro'] = $user['vai_tro'];

            if ($remember) {
                $token = bin2hex(random_bytes(16));
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), "/");
                $stmt = $this->conn->prepare("UPDATE taikhoan SET remember_token = ? WHERE id = ?");
                $stmt->execute([$token, $user['id']]);
            }

            return true;
        } catch (PDOException $e) {
            error_log("Lỗi đăng nhập: " . $e->getMessage());
            return "Lỗi khi đăng nhập: " . $e->getMessage();
        }
    }

    public function checkRememberToken() {
        if (isset($_COOKIE['remember_token'])) {
            $stmt = $this->conn->prepare("SELECT * FROM taikhoan WHERE remember_token = ? AND trang_thai = 'Hoạt động'");
            $stmt->execute([$_COOKIE['remember_token']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['ten_dang_nhap'] = $user['ten_dang_nhap'];
                $_SESSION['ten_doi_bong'] = $user['ten_doi_bong'];
                $_SESSION['vai_tro'] = $user['vai_tro'];
                return true;
            }
        }
        return false;
    }

    public function logout() {
        session_unset();
        session_destroy();
        if (isset($_COOKIE['remember_token'])) {
            $stmt = $this->conn->prepare("UPDATE taikhoan SET remember_token = NULL WHERE remember_token = ?");
            $stmt->execute([$_COOKIE['remember_token']]);
            setcookie('remember_token', '', time() - 3600, "/");
        }
        header("Location: index.php");
        exit();
    }

    public function forgotPassword($email) {
        try {
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                error_log("Email không hợp lệ: " . $email);
                return "Vui lòng nhập địa chỉ email hợp lệ";
            }

            $stmt = $this->conn->prepare("SELECT * FROM taikhoan WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                error_log("Email không tồn tại trong bảng taikhoan: " . $email);
                return "Email không tồn tại trong hệ thống.";
            }

            if ($user['trang_thai'] === 'Vô hiệu hóa') {
                error_log("Tài khoản bị vô hiệu hóa: " . $email);
                return "Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.";
            }

            error_log("Tìm thấy email: " . $email . ", user ID: " . $user['id']);

            $tempPassword = $this->generateTempPassword();
            $hashedTempPassword = $this->hashPassword($tempPassword);

            $stmt = $this->conn->prepare("UPDATE taikhoan SET mat_khau = ? WHERE email = ?");
            if (!$stmt->execute([$hashedTempPassword, $email])) {
                $error = $stmt->errorInfo();
                error_log("Lỗi cập nhật mật khẩu tạm thời: " . print_r($error, true));
                return "Không thể tạo mật khẩu tạm thời.";
            }

            error_log("Mật khẩu tạm thời đã lưu: " . $tempPassword . " cho email: " . $email);

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'tranhohaiphong@gmail.com';
                $mail->Password = 'ibua cyyu gcby wnms';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->CharSet = 'UTF-8';

                $mail->SMTPDebug = 3;
                $mail->Debugoutput = function($str, $level) {
                    error_log("PHPMailer Debug [$level]: $str");
                };

                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );

                $mail->setFrom('tranhohaiphong@gmail.com', 'Top1DatSan');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Mật khẩu tạm thời';
                $mail->Body = "
                    <h2>Mật khẩu tạm thời</h2>
                    <p>Xin chào,</p>
                    <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Dưới đây là mật khẩu tạm thời:</p>
                    <p><strong>$tempPassword</strong></p>
                    <p>Vui lòng quay lại trang Quên mật khẩu, bấm 'Xác nhận đã nhận mail' để chuyển hướng về trang đăng nhập, sau đó dùng mật khẩu này để đăng nhập.</p>
                    <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng liên hệ chúng tôi ngay.</p>
                    <p>Trân trọng,<br>Top1DatSan</p>
                ";

                $mail->send();
                error_log("Gửi mail thành công tới: " . $email . " với mật khẩu tạm thời: " . $tempPassword);
                return true;
            } catch (Exception $e) {
                error_log("Gửi mail thất bại tới: " . $email . ". Lỗi: " . $mail->ErrorInfo);
                return "Gửi email thất bại: " . $mail->ErrorInfo;
            }
        } catch (PDOException $e) {
            error_log("PDO Exception: " . $e->getMessage());
            return "Lỗi hệ thống: " . $e->getMessage();
        }
    }

    public function updateUser($oldTenDangNhap, $oldEmail, $username, $teamName, $email, $phone, $representativeName, $status) {
        try {
            $stmt = $this->conn->prepare("UPDATE taikhoan SET ten_dang_nhap = ?, ten_doi_bong = ?, email = ?, so_dien_thoai = ?, nguoi_dai_dien = ?, trang_thai = ? WHERE ten_dang_nhap = ? OR email = ?");
            $result = $stmt->execute([$username, $teamName, $email, $phone, $representativeName, $status, $oldTenDangNhap, $oldEmail]);

            if ($result) {
                $stmtKhachHang = $this->conn->prepare("UPDATE khachhang SET ten_dang_nhap = ?, ten_doi_bong = ?, email = ?, sdt = ?, nguoi_dai_dien = ?, trang_thai = ? WHERE ten_dang_nhap = ? OR email = ?");
                $resultKhachHang = $stmtKhachHang->execute([$username, $teamName, $email, $phone, $representativeName, $status, $oldTenDangNhap, $oldEmail]);

                if ($resultKhachHang) {
                    error_log("Cập nhật đồng bộ thành công cho user: " . $username);
                    return true;
                } else {
                    $error = $stmtKhachHang->errorInfo();
                    error_log("Đồng bộ cập nhật thất bại với khachhang. Lỗi: " . print_r($error, true));
                    return "Lỗi khi đồng bộ cập nhật với bảng khachhang: " . $error[2];
                }
            } else {
                $error = $stmt->errorInfo();
                error_log("Cập nhật thất bại với taikhoan. Lỗi: " . print_r($error, true));
                return "Lỗi khi cập nhật bảng taikhoan: " . $error[2];
            }
        } catch (PDOException $e) {
            error_log("PDO Exception: " . $e->getMessage());
            return "Lỗi khi cập nhật: " . $e->getMessage();
        }
    }

    public function deleteUser($tenDangNhap, $email) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM taikhoan WHERE ten_dang_nhap = ? OR email = ?");
            $result = $stmt->execute([$tenDangNhap, $email]);

            if ($result) {
                $stmtKhachHang = $this->conn->prepare("DELETE FROM khachhang WHERE ten_dang_nhap = ? OR email = ?");
                $resultKhachHang = $stmtKhachHang->execute([$tenDangNhap, $email]);

                if ($resultKhachHang) {
                    error_log("Xóa đồng bộ thành công cho user: " . $tenDangNhap);
                    return true;
                } else {
                    $error = $stmtKhachHang->errorInfo();
                    error_log("Đồng bộ xóa thất bại với khachhang. Lỗi: " . print_r($error, true));
                    return "Lỗi khi đồng bộ xóa với bảng khachhang: " . $error[2];
                }
            } else {
                $error = $stmt->errorInfo();
                error_log("Xóa thất bại với taikhoan. Lỗi: " . print_r($error, true));
                return "Lỗi khi xóa bảng taikhoan: " . $error[2];
            }
        } catch (PDOException $e) {
            error_log("PDO Exception: " . $e->getMessage());
            return "Lỗi khi xóa: " . $e->getMessage();
        }
    }

    public function displayLoginStatus() {
        if (isset($_SESSION['ten_dang_nhap']) || $this->checkRememberToken()) {
            $username = htmlspecialchars($_SESSION['ten_dang_nhap'], ENT_QUOTES, 'UTF-8');
            return $username;
        } else {
            return '<a href="login.php" class="btn btn-login">Đăng nhập</a>';
        }
    }
}
?>