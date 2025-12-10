<?php
// Define environment
define('ENVIRONMENT', getenv('ENVIRONMENT') ?: 'production');

// Load environment variables if .env file exists
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}

// Database configuration
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_name = getenv('DB_NAME') ?: 'football';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: '';

try {
    error_log("Attempting to connect to database: host=$db_host, dbname=$db_name, user=$db_user");
    $pdo_conn = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8",
        $db_user,
        $db_pass,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
    error_log("Database connection successful");
} catch(PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    error_log("Connection details: host=$db_host, dbname=$db_name, user=$db_user");
    if (ENVIRONMENT === 'development') {
        die("Database connection error: " . $e->getMessage());
    } else {
        die("An error occurred. Please try again later.");
    }
}

// VNPAY Configuration
define('VNPAY_TMN_CODE', getenv('VNPAY_TMN_CODE') ?: 'N9BGBBQW');
define('VNPAY_HASH_SECRET', getenv('VNPAY_HASH_SECRET') ?: '443ISWHFPUYN6X9P7VDIY4OAG2PTXIJZ');
define('VNPAY_URL', getenv('VNPAY_URL') ?: 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
define('VNPAY_RETURN_URL', getenv('VNPAY_RETURN_URL') ?: 'http://localhost/top1datsan/payment/vnpay_return.php');
define('VNPAY_API_URL', getenv('VNPAY_API_URL') ?: 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction');

// Set timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Enable error reporting in development environment
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Định nghĩa base URL cho website
$base_url = '/top1datsan';

// Các cấu hình khác có thể được thêm vào đây
?>
