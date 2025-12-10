<?php
// Cấu hình kết nối cơ sở dữ liệu
$host = 'localhost';
$username = 'root';
$password = ''; // Mật khẩu root của bạn, nếu có
$dbname = 'football';
$charset = 'utf8mb4'; // Hoặc utf8 nếu utf8mb4 gây lỗi với phiên bản MySQL cũ

// Data Source Name
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Rất quan trọng để bắt lỗi
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Mặc định fetch kiểu mảng kết hợp
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Tắt emulate prepares để an toàn hơn
];

try {
    // Đảm bảo biến này được đặt tên là $pdo_conn
    // Biến này sẽ có scope global sau khi file này được include/require
    $pdo_conn = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    // Ghi log lỗi chi tiết hơn thay vì chỉ die()
    error_log("Lỗi kết nối PDO trong connect.php: " . $e->getMessage());
    // Hiển thị thông báo lỗi thân thiện hơn cho người dùng cuối
    die("Không thể kết nối đến cơ sở dữ liệu. Vui lòng kiểm tra cấu hình và thử lại sau. Chi tiết lỗi đã được ghi lại.");
}
?>