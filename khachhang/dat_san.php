<?php
session_start();
require_once('../class/connect.php'); // Đảm bảo đường dẫn đúng
require_once('../class/clslogin.php'); // Đảm bảo đường dẫn đúng

$ma_san_dat = isset($_GET['ma_san']) ? (int)$_GET['ma_san'] : 0;
$san_info = null;
$error_message = '';
$success_message = '';
$gia_co_ban_js = 0; // Biến để truyền giá cơ bản sang JavaScript
$wallet_balance = 0;

if ($ma_san_dat <= 0) {
        header("Location: danh_sach_san.php");
            exit();
        }

try {
    // Chỉ thực hiện truy vấn nếu $pdo_conn là đối tượng PDO hợp lệ
    if (isset($pdo_conn) && $pdo_conn instanceof PDO) {
        $stmt_san = $pdo_conn->prepare("SELECT * FROM san_bong WHERE ma_san = :ma_san");
        $stmt_san->bindParam(':ma_san', $ma_san_dat, PDO::PARAM_INT);
        $stmt_san->execute();
        $san_info = $stmt_san->fetch(PDO::FETCH_ASSOC);

        if (!$san_info) {
            header("Location: danh_sach_san.php"); // Sân không tồn tại
            exit();
        }

        // Lấy giá cơ bản để truyền sang JS
        $gia_co_ban_js = isset($san_info['gia_co_ban']) ? floatval($san_info['gia_co_ban']) : 0;
    } else {
        $error_message = "Lỗi kết nối cơ sở dữ liệu.";
    $san_info = null;
}

if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo_conn->prepare("SELECT so_du FROM vi_dien_tu WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();
        $wallet = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($wallet) {
            $wallet_balance = $wallet['so_du'];
        }
    } catch (PDOException $e) {
        error_log("Lỗi khi lấy số dư ví: " . $e->getMessage());
    }
}
} catch (PDOException $e) {
    error_log("Lỗi PDO khi lấy thông tin sân (dat_san.php): " . $e->getMessage());
    $error_message = "Không thể tải thông tin sân. Vui lòng thử lại.";
    $san_info = null;
}

// Xử lý khi form được submit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $ten_nguoi_dat = trim($_POST['ten_nguoi_dat']);
    $sdt_nguoi_dat = trim($_POST['sdt_nguoi_dat']);
    $email_nguoi_dat = trim($_POST['email_nguoi_dat']);
    $ngay_hen_input = $_POST['ngay_hen'];
    $gio_bat_dau_input = $_POST['gio_bat_dau'];
    $gio_ket_thuc_input = $_POST['gio_ket_thuc'];
    $ghi_chu = isset($_POST['ghi_chu_them']) ? trim($_POST['ghi_chu_them']) : '';
    $payment_method = $_POST['payment_method'];

    // Validate payment method
    if (!in_array($payment_method, ['vnpay', 'wallet'])) {
        $error_message = "Vui lòng chọn phương thức thanh toán hợp lệ.";
    }

    // Tính thời gian đặt sân
    $start_time = strtotime($gio_bat_dau_input);
    $end_time = strtotime($gio_ket_thuc_input);
    $duration_hours = ($end_time - $start_time) / 3600;

    if ($duration_hours < 1) {
        $error_message = "Thời gian đặt sân phải ít nhất 1 tiếng.";
    } else {
        try {
            if (isset($pdo_conn) && $pdo_conn instanceof PDO) {
                // Kiểm tra xung đột lịch đặt sân
                $sql_check_conflict = "SELECT COUNT(*) FROM lich_dat_san 
                                   WHERE ma_san = :ma_san 
                                   AND ngay_hen = :ngay_hen
                                   AND (
                                        (:gio_bat_dau < gio_ket_thuc AND :gio_ket_thuc > gio_bat_dau) 
                                   )
                                   AND trang_thai_dat_san IN ('cho_xac_nhan', 'da_xac_nhan')";
                
                $stmt_check_conflict = $pdo_conn->prepare($sql_check_conflict);
                $stmt_check_conflict->bindParam(':ma_san', $ma_san_dat, PDO::PARAM_INT);
                $stmt_check_conflict->bindParam(':ngay_hen', $ngay_hen_input, PDO::PARAM_STR);
                $stmt_check_conflict->bindParam(':gio_bat_dau', $gio_bat_dau_input, PDO::PARAM_STR);
                $stmt_check_conflict->bindParam(':gio_ket_thuc', $gio_ket_thuc_input, PDO::PARAM_STR);
                $stmt_check_conflict->execute();
                $conflict_count = $stmt_check_conflict->fetchColumn();

                if ($conflict_count > 0) {
                    $error_message = "Khung giờ này đã được đặt. Vui lòng chọn khung giờ khác.";
                } else {
                    // Lưu thông tin đặt sân vào session
                    $_SESSION['booking_info'] = [
                        'ma_san' => $ma_san_dat,
                        'user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
                        'ten_nguoi_dat' => $ten_nguoi_dat,
                        'sdt_nguoi_dat' => $sdt_nguoi_dat,
                        'email_nguoi_dat' => $email_nguoi_dat,
                        'ngay_hen' => $ngay_hen_input,
                        'gio_bat_dau' => $gio_bat_dau_input,
                        'gio_ket_thuc' => $gio_ket_thuc_input,
                        'tong_tien' => $san_info['gia_co_ban'] * $duration_hours,
                        'ghi_chu' => $ghi_chu,
                        'payment_method' => $payment_method
                    ];

                    // Chuyển hướng dựa trên phương thức thanh toán
                    if ($payment_method == 'vnpay') {
                        header('Location: ../payment/vnpay_create_payment.php');
                        exit();
                    } else if ($payment_method == 'wallet') {
                        header('Location: ../payment/wallet_payment.php');
                        exit();
                    }
                }
            } else {
                throw new Exception("Lỗi kết nối cơ sở dữ liệu");
            }
        } catch (PDOException $e) {
            error_log("Lỗi PDO trong dat_san.php: " . $e->getMessage());
            $error_message = "Có lỗi xảy ra, vui lòng thử lại sau.";
        } catch (Exception $e) {
            error_log("Lỗi trong dat_san.php: " . $e->getMessage());
            $error_message = $e->getMessage();
        }
    }
}

// Lấy thông tin người dùng nếu đã đăng nhập để điền sẵn
$user_ten_form = '';
$user_sdt_form = '';
$user_email_form = '';
if (isset($_SESSION['user_id']) && isset($pdo_conn) && $pdo_conn instanceof PDO) {
    try {
        $stmt_user = $pdo_conn->prepare("SELECT ten_dang_nhap, so_dien_thoai, email FROM taikhoan WHERE id = :user_id");
        $stmt_user->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt_user->execute();
        $user_data_session = $stmt_user->fetch(PDO::FETCH_ASSOC);
        if ($user_data_session) {
            $user_ten_form = $user_data_session['ten_dang_nhap']; 
            $user_sdt_form = $user_data_session['so_dien_thoai'];
            $user_email_form = $user_data_session['email'];
        }
    } catch (PDOException $e) {
        error_log("Lỗi PDO khi lấy thông tin user cho form (dat_san.php): " . $e->getMessage());
    }
}

if ($success_message && isset($booking_id)) {
    // Remove this section as we'll handle it in vnpay_return.php
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Đặt Sân - <?php echo $san_info ? htmlspecialchars($san_info['ten_san']) : 'Thông tin sân'; ?></title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="../fonts/icomoon/style.css">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/jquery-ui.css">
    <link rel="stylesheet" href="../css/owl.carousel.min.css">
    <link rel="stylesheet" href="../css/owl.theme.default.min.css">
    <link rel="stylesheet" href="../css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="../css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="../fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="../css/aos.css">
    <link rel="stylesheet" href="../css/style.css">
    <?php 
    $base_url = '..';
    include '../includes/chatbot.php'; 
    ?>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Chatbot CSS -->
    <link rel="stylesheet" href="../css/chatbot.css">
    <style>
        body { background-color: #ffffff !important; }
        header.site-navbar { background-color: #ffffff !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important; position: relative; }
        header.site-navbar .site-logo a, header.site-navbar .site-logo a span { color: #000000 !important; }
        header.site-navbar .site-logo a span span { color: #ee1e46 !important; }
        header.site-navbar .site-menu > li > a.nav-link { color: #000000 !important; }
        header.site-navbar .site-menu > li > a.nav-link:hover { color: #ee1e46 !important; }
        header.site-navbar .site-menu > li.active > a.nav-link { color: #ee1e46 !important; }
        header.site-navbar .user-btn, header.site-navbar .user-btn .icon-user { color: #000000 !important; }
        header.site-navbar .user-btn:hover { color: #ee1e46 !important; }
        header.site-navbar .dropdown-menu a { color: #000000 !important; }
        header.site-navbar .dropdown-menu a:hover { background-color: #f8f9fa; color: #ee1e46 !important; }
        header.site-navbar .site-menu-toggle > span.icon-menu { color: #000000 !important; }
        .booking-form-section { background-color: #ffffff !important; padding: 20px; }
        .booking-form-section h2, .booking-form-section h3, .booking-form-section p, .booking-form-section label { color: #000000 !important; }
        .booking-form-section .form-control { background-color: #ffffff !important; color: #000000 !important; border: 1px solid #ced4da !important; }
        .booking-form-section .form-control::placeholder { color: #6c757d !important; opacity: 1; }
        .booking-form-section .btn-primary { background-color: #dc3545 !important; border-color: #dc3545 !important; color: #ffffff !important; }
        .booking-form-section .btn-primary:hover { background-color: #c82333 !important; border-color: #bd2130 !important; }
        .alert-danger { color: #721c24 !important; background-color: #f8d7da !important; border-color: #f5c6cb !important; }
        .alert-success { color: #155724 !important; background-color: #d4edda !important; border-color: #c3e6cb !important; }
        .san-image-container { text-align: center; margin-bottom: 20px; }
        .san-image-container img { max-width: 100%; max-height: 350px; border-radius: 8px; object-fit: cover; border: 1px solid #ddd; }
        .back-to-list-btn-container { text-align: center; margin-top: 20px; }
        .estimated-price-container { text-align: right; margin-top: 10px; margin-bottom: 20px; font-size: 1.1rem; font-weight: bold; color: #28a745; }
    </style>
</head>
<body>
    <div class="site-wrap">
        <?php include 'menu_khachhang.php'; ?>

        <div class="site-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8"> 
                        <div class="booking-form-section p-4 shadow"> 
                            <h2 class="mb-4 text-center">Thông tin đặt sân</h2>

                            <?php if ($san_info): ?>
                                <?php if (!empty($san_info['hinh_anh'])): ?>
                                    <?php 
                                    $hinh_anh_path = 'images/' . basename($san_info['hinh_anh']);
                                    ?>
                                    <div class="san-image-container">
                                        <img src="<?php echo '../' . htmlspecialchars($hinh_anh_path); ?>" 
                                             alt="Hình ảnh <?php echo htmlspecialchars($san_info['ten_san']); ?>">
                                    </div>
                                <?php endif; ?>
                                <h3 class="mb-1 text-center"><?php echo htmlspecialchars($san_info['ten_san']); ?></h3>
                                <p class="text-center mb-3">
                                    Loại sân: <?php echo htmlspecialchars($san_info['loai_san']); ?> | 
                                    Giá: <span id="base-price-display"><?php echo number_format($san_info['gia_co_ban'], 0, ',', '.'); ?></span> VNĐ/giờ
                                </p>
                            <?php else: ?>
                                <p class="text-danger text-center">Không tìm thấy thông tin sân.</p>
                            <?php endif; ?>

                            <?php if ($error_message): ?>
                                <div class="alert alert-danger"><?php echo $error_message; ?></div>
                            <?php endif; ?>
                            
                            <?php if ($success_message): ?>
                                <div class="alert alert-success"><?php echo $success_message; ?></div>
                                <div class="back-to-list-btn-container">
                                    <a href="danh_sach_san.php" class="btn btn-info">Quay lại danh sách sân</a>
                                </div>
                            <?php endif; ?>

                            <?php if ($san_info && !$success_message): ?>
                            <form action="dat_san.php?ma_san=<?php echo $ma_san_dat; ?>" method="post">
                                <div class="form-group">
                                    <label for="ten_nguoi_dat">Họ và tên người đặt <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ten_nguoi_dat" name="ten_nguoi_dat" value="<?php echo htmlspecialchars($user_ten_form); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="sdt_nguoi_dat">Số điện thoại <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="sdt_nguoi_dat" name="sdt_nguoi_dat" value="<?php echo htmlspecialchars($user_sdt_form); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="email_nguoi_dat">Email (nếu có)</label>
                                    <input type="email" class="form-control" id="email_nguoi_dat" name="email_nguoi_dat" value="<?php echo htmlspecialchars($user_email_form); ?>">
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label for="ngay_hen">Ngày hẹn <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="ngay_hen" name="ngay_hen" required min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label for="gio_bat_dau">Giờ bắt đầu <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" id="gio_bat_dau" name="gio_bat_dau" required>
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label for="gio_ket_thuc">Giờ kết thúc <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" id="gio_ket_thuc" name="gio_ket_thuc" required>
                                    </div>
                                </div>
                                <div class="form-group estimated-price-container" id="estimatedPriceContainer" style="display: none;">
                                    Tổng tiền ước tính: <span id="estimatedPrice">0</span> VNĐ
                                </div>
                                <div class="form-group">
                                    <label for="ghi_chu_them">Ghi chú thêm</label>
                                    <textarea class="form-control" id="ghi_chu_them" name="ghi_chu_them" rows="3" placeholder="Yêu cầu đặc biệt (nếu có)"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Phương thức thanh toán <span class="text-danger">*</span></label>
                                    <div class="payment-methods">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="payment_method" id="vnpay" value="vnpay" required>
                                            <label class="form-check-label" for="vnpay">
                                                <img src="../images/vnpay-logo.png" alt="VNPAY" style="height: 30px; margin-right: 10px;">
                                                Thanh toán qua VNPAY
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="payment_method" id="wallet" value="wallet" required>
                                            <label class="form-check-label" for="wallet">
                                                <i class="fas fa-wallet" style="color: #28a745; margin-right: 10px;"></i>
                                                Ví điện tử
                                                <span class="ml-2" id="walletBalance">
                                                    (Số dư: <?php echo number_format($wallet_balance, 0, ',', '.'); ?> VNĐ)
                                                </span>
                                                <?php if ($wallet_balance < ($san_info['gia_co_ban'] ?? 0)): ?>
                                                <a href="../khachhang/vi-dien-tu.php?action=nap_tien" class="btn btn-sm btn-warning ml-2">
                                                    <i class="fas fa-plus-circle"></i> Nạp thêm
                                                </a>
                                                <?php endif; ?>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const walletRadio = document.getElementById('wallet');
                                        const estimatedPriceSpan = document.getElementById('estimatedPrice');
                                        const walletBalance = <?php echo $wallet_balance; ?>;
                                        
                                        function checkWalletBalance() {
                                            if (walletRadio.checked) {
                                                const estimatedPrice = parseInt(estimatedPriceSpan.textContent.replace(/\./g, ''));
                                                if (walletBalance < estimatedPrice) {
                                                    alert('Số dư trong ví không đủ để thực hiện giao dịch này. Vui lòng nạp thêm tiền hoặc chọn phương thức thanh toán khác.');
                                                    walletRadio.checked = false;
                                                }
                                            }
                                        }

                                        walletRadio.addEventListener('change', checkWalletBalance);
                                        
                                        // Kiểm tra khi giá thay đổi
                                        const observer = new MutationObserver(function(mutations) {
                                            mutations.forEach(function(mutation) {
                                                if (mutation.type === 'characterData') {
                                                    checkWalletBalance();
                                                }
                                            });
                                        });

                                        observer.observe(estimatedPriceSpan, { 
                                            characterData: true, 
                                            subtree: true 
                                        });
                                    });
                                </script>
                                <button type="submit" name="submit" class="btn btn-primary btn-block">XÁC NHẬN ĐẶT SÂN</button>
                            </form>
                            <?php elseif (!$san_info && !$success_message): ?>
                                <div class="text-center mt-4">
                                    <a href="../scss/danh_sach_san.php" class="btn btn-secondary">Quay lại danh sách sân</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php // include '../footer.php'; ?>
    </div>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/jquery-migrate-3.0.1.min.js"></script>
    <script src="../js/jquery-ui.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/owl.carousel.min.js"></script>
    <script src="../js/jquery.stellar.min.js"></script>
    <script src="../js/jquery.countdown.min.js"></script>
    <script src="../js/bootstrap-datepicker.min.js"></script>
    <script src="../js/jquery.easing.1.3.js"></script>
    <script src="../js/aos.js"></script>
    <script src="../js/jquery.fancybox.min.js"></script>
    <script src="../js/jquery.sticky.js"></script>
    <script src="../js/main.js"></script>
    <!-- Chatbot JS -->
    <script src="../js/chatbot.js"></script>
    <script>
        const basePricePerHour = <?php echo $gia_co_ban_js; ?>;

        document.addEventListener('DOMContentLoaded', function() {
            const gioBatDauInput = document.getElementById('gio_bat_dau');
            const gioKetThucInput = document.getElementById('gio_ket_thuc');
            const estimatedPriceContainer = document.getElementById('estimatedPriceContainer');
            const estimatedPriceSpan = document.getElementById('estimatedPrice');

            if(gioBatDauInput && gioKetThucInput && estimatedPriceContainer && estimatedPriceSpan) {
                function calculateAndDisplayPrice() {
                    let displayPrice = false;
                    if (gioBatDauInput.value && gioKetThucInput.value) {
                        const startTime = gioBatDauInput.value; 
                        const endTime = gioKetThucInput.value;   

                        const startMinutes = parseInt(startTime.split(':')[0]) * 60 + parseInt(startTime.split(':')[1]);
                        const endMinutes = parseInt(endTime.split(':')[0]) * 60 + parseInt(endTime.split(':')[1]);

                        if (endMinutes <= startMinutes) {
                            estimatedPriceContainer.style.display = 'none';
                            return; 
                        }

                        const durationMinutes = endMinutes - startMinutes;
                        if (durationMinutes < 60) { 
                            estimatedPriceContainer.style.display = 'none';
                            return; 
                        }
                        
                        const durationHours = Math.ceil(durationMinutes / 60);
                        
                        if (basePricePerHour > 0 && durationHours > 0) {
                            const totalPrice = basePricePerHour * durationHours;
                            estimatedPriceSpan.textContent = totalPrice.toLocaleString('vi-VN'); 
                            displayPrice = true;
                        }
                    }
                    
                    if (displayPrice) {
                        estimatedPriceContainer.style.display = 'block';
                    } else {
                        estimatedPriceContainer.style.display = 'none';
                    }
                }

                function validateTimeAndPrice() {
                    let validTime = true; // Giả sử thời gian hợp lệ ban đầu
                    if (gioBatDauInput.value && gioKetThucInput.value) {
                        const startTime = gioBatDauInput.value; 
                        const endTime = gioKetThucInput.value;   

                        const startMinutes = parseInt(startTime.split(':')[0]) * 60 + parseInt(startTime.split(':')[1]);
                        const endMinutes = parseInt(endTime.split(':')[0]) * 60 + parseInt(endTime.split(':')[1]);

                        if (endMinutes <= startMinutes) {
                            alert('Giờ kết thúc phải sau giờ bắt đầu.');
                            gioKetThucInput.value = ''; 
                            validTime = false;
                        } else if ((endMinutes - startMinutes) < 60) { 
                            alert('Thời gian đặt sân phải ít nhất 1 tiếng.');
                            gioKetThucInput.value = ''; 
                            validTime = false;
                        }
                        
                        if (!validTime) {
                             estimatedPriceContainer.style.display = 'none'; 
                        }
                    }
                    calculateAndDisplayPrice(); 
                }

                gioKetThucInput.addEventListener('change', validateTimeAndPrice);
                gioBatDauInput.addEventListener('change', validateTimeAndPrice); 
            }
        });
    </script>
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>