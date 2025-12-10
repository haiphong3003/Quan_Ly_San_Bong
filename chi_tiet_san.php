<?php
session_start(); // Bắt đầu session
include 'class/connect.php';

// Hàm kiểm tra đăng nhập và chuyển hướng
function checkLoginAndRedirect() {
    if (!isset($_SESSION['user_id'])) {
        // Lưu URL hiện tại vào session
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        echo "<script>
            alert('Vui lòng đăng nhập để đặt sân!');
            window.location.href = 'login.php';
        </script>";
        exit();
    }
}

// Kiểm tra nếu có action đặt sân
if (isset($_POST['action']) && $_POST['action'] == 'dat_san') {
    checkLoginAndRedirect();
}

// Lấy mã sân từ URL
$ma_san = isset($_GET['ma_san']) ? (int)$_GET['ma_san'] : 0;

// Lưu sân vào session
if ($ma_san > 0) {
    if (!isset($_SESSION['recent_san'])) {
        $_SESSION['recent_san'] = [];
    }

    // Lấy thông tin sân để lưu tên và hình ảnh
    $stmt = $pdo_conn->prepare("SELECT ma_san, ten_san, hinh_anh FROM san_bong WHERE ma_san = ?");
    $stmt->execute([$ma_san]);
    $san = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($san) {
        // Thêm sân vào lịch sử, tránh trùng lặp
        $new_san = [
            'ma_san' => $san['ma_san'],
            'ten_san' => $san['ten_san'],
            'hinh_anh' => !empty($san['hinh_anh']) ? $san['hinh_anh'] : 'images/default-san.jpg'
        ];

        // Xóa sân hiện tại khỏi danh sách nếu đã tồn tại
        foreach ($_SESSION['recent_san'] as $key => $item) {
            if ($item['ma_san'] == $ma_san) {
                unset($_SESSION['recent_san'][$key]);
            }
        }

        // Thêm sân mới vào đầu danh sách
        array_unshift($_SESSION['recent_san'], $new_san);

        // Giới hạn danh sách chỉ lưu 5 sân
        $_SESSION['recent_san'] = array_slice($_SESSION['recent_san'], 0, 5);
    }
}

// Lấy thông tin sân
$stmt = $pdo_conn->prepare("SELECT * FROM san_bong WHERE ma_san = ?");
$stmt->execute([$ma_san]);
$san = $stmt->fetch(PDO::FETCH_ASSOC);

// Kiểm tra nếu không tìm thấy sân
if (!$san) {
    header("Location: danh_sach_san.php");
    exit();
}

// Kiểm tra trạng thái bảo trì
if ($san['trang_thai'] === 'bao_tri') {
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Top1DatSan — Thông Báo</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <script>
            Swal.fire({
                title: 'Sân Đang Bảo Trì',
                text: 'Sân bóng hiện đang trong trạng thái bảo trì, không thể xem chi tiết. Bạn sẽ được chuyển về danh sách sân sau 3 giây.',
                icon: 'warning',
                confirmButtonText: 'Quay lại ngay',
                timer: 3000,
                timerProgressBar: true,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            }).then((result) => {
                window.location.href = 'danh_sach_san.php';
            });
        </script>
    </body>
    </html>
    <?php
    exit();
}

// Validate and sanitize coordinates
$lat = isset($san['lat']) && trim($san['lat']) !== '' && is_numeric(str_replace(',', '.', $san['lat'])) ? floatval(str_replace(',', '.', $san['lat'])) : null;
$lng = isset($san['lng']) && trim($san['lng']) !== '' && is_numeric(str_replace(',', '.', $san['lng'])) ? floatval(str_replace(',', '.', $san['lng'])) : null;

// Kiểm tra nếu tọa độ không hợp lệ, sử dụng mặc định
if ($lat === null || $lng === null || $lat == 0 || $lng == 0 || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
    $lat = 10.7769; // Mặc định TP.HCM
    $lng = 106.7009;
    $show_error = true;
} else {
    $show_error = false;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Top1DatSan — Chi Tiết Sân Bóng</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #222831; color: #eeeeee; }
        .site-section { padding: 4em 0; }
        .section-title h2 { color: #ffffff; font-weight: bold; text-transform: uppercase; letter-spacing: .1em; position: relative; padding-bottom: 20px; margin-bottom: 30px; }
        .section-title h2:after { content: ''; position: absolute; bottom: 0; left: 0; height: 3px; width: 60px; background-color: #ee1e46; }
        .san-card { background-color: #ffffff; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; color: #333; overflow: hidden; padding: 30px; }
        .san-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .san-card-img { width: 100%; height: 300px; object-fit: cover; border-radius: 8px; }
        .san-card-title { font-size: 1.8rem; font-weight: bold; margin-bottom: 1.2rem; color: #1a1a1a; }
        .san-card-text { font-size: 1.1rem; color: #555; margin-bottom: 0.9rem; }
        .san-card-price { font-size: 1.4rem; font-weight: bold; color: #ee1e46; margin-bottom: 1.2rem; }
        .san-card-status { display: inline-block; padding: 0.4em 0.8em; font-size: 1rem; font-weight: bold; border-radius: 4px; color: #fff; }
        .status-trong { background-color: #28a745; }
        .status-dat_da { background-color: #dc3545; }
        .status-bao_tri { background-color: #ffc107; color: #333; }
        .san-card-footer { margin-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .san-card-footer .status-container { margin-right: 20px; }
        .san-card .btn-detail { background-color: #00adb5; border-color: #00adb5; color: #ffffff; font-weight: bold; text-transform: uppercase; letter-spacing: .05em; padding: 12px 25px; border-radius: 5px; transition: background-color 0.3s ease; font-size: 1rem; }
        .san-card .btn-detail:hover { background-color: #007f85; }
        .button-group { display: flex; gap: 10px; }
        #map { height: 300px !important; width: 100% !important; margin-top: 20px; }
        .map-error { background-color: #fff; color: #dc3545; padding: 15px; text-align: center; border-radius: 8px; margin-top: 20px; }
        .map-title { font-size: 1.3rem; font-weight: bold; color: #333; margin-top: 30px; margin-bottom: 10px; }
        .map-footer { margin-top: 20px; text-align: center; }
        .recent-san-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .recent-san-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .recent-san-card a {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .recent-san-list {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="site-wrap">
        <?php include 'menu.php'; ?>

        <div class="site-section">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-md-12 text-center section-title">
                        <h2>Chi Tiết Sân Bóng</h2>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-12">
                        <div class="san-card">
                            <!-- Thông tin sân và ảnh -->
                            <div class="row">
                                <!-- Thông tin chi tiết bên trái -->
                                <div class="col-md-6">
                                    <h5 class="san-card-title"><?php echo htmlspecialchars($san['ten_san']); ?></h5>
                                    <p class="san-card-text"><strong>Vị trí:</strong> <?php echo htmlspecialchars($san['vi_tri']); ?></p>
                                    <p class="san-card-text"><strong>Loại sân:</strong> 
                                        <?php 
                                        $loai_san_display = [
                                            '5' => '5 người',
                                            '7' => '7 người',
                                            '9' => '9 người',
                                            '11' => '11 người'
                                        ];
                                        echo htmlspecialchars($loai_san_display[$san['loai_san']] ?? $san['loai_san']);
                                        ?>
                                    </p>
                                    <p class="san-card-text"><strong>Kích thước:</strong> <?php echo htmlspecialchars($san['kich_thuoc']); ?></p>
                                    <p class="san-card-text"><strong>Tiện ích:</strong> <?php echo htmlspecialchars($san['tien_ich']); ?></p>
                                    <p class="san-card-text"><strong>Lịch trống:</strong> <?php echo htmlspecialchars($san['lich_trong']); ?></p>
                                    <p class="san-card-price"><?php echo number_format($san['gia_co_ban'], 0, ',', '.'); ?> VNĐ/giờ</p>
                                    <p class="san-card-text"><strong>Chính sách hủy:</strong> <?php echo htmlspecialchars($san['chinh_sach_huy']); ?></p>
                                    <div class="san-card-footer">
                                        <div class="status-container">
                                            <span class="san-card-status status-<?php echo htmlspecialchars($san['trang_thai']); ?>">
                                                <?php 
                                                $trang_thai_display = [
                                                    'trong' => 'Trống',
                                                    'dat_da' => 'Đã đặt',
                                                    'bao_tri' => 'Bảo trì'
                                                ];
                                                echo htmlspecialchars($trang_thai_display[$san['trang_thai']] ?? ucfirst($san['trang_thai']));
                                                ?>
                                            </span>
                                        </div>
                                        <div class="button-group">
                                            <a href="danh_sach_san.php" class="btn btn-detail">Quay lại danh sách sân</a>
                                            <?php if (isset($_SESSION['user_id'])): ?>
                                                <a href="khachhang/dat_san.php?ma_san=<?php echo $san['ma_san']; ?>" class="btn btn-detail booking-btn">Đặt sân</a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" onclick="requireLogin()" class="btn btn-detail booking-btn">Đặt sân</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- Ảnh sân bên phải -->
                                <div class="col-md-6">
                                    <?php 
                                    $hinh_anh_path = !empty($san['hinh_anh']) ? htmlspecialchars($san['hinh_anh']) : 'images/default-san.jpg';
                                    ?>
                                    <img src="<?php echo $hinh_anh_path; ?>" class="san-card-img" alt="Ảnh sân <?php echo htmlspecialchars($san['ten_san']); ?>">
                                </div>
                            </div>

                            <!-- Bản đồ -->
                            <div class="row">
                                <div class="col-12">
                                    <?php if ($show_error): ?>
                                        <div class="map-error">
                                            Tọa độ không hợp lệ hoặc không được cung cấp. Hiển thị vị trí mặc định (TP. Hồ Chí Minh).
                                        </div>
                                    <?php endif; ?>
                                    <div class="map-title">Đây là bản đồ chi tiết ở sân, chỉ đường</div>
                                    <div id="map"></div>
                                    <div class="map-footer">
                                        <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $lat; ?>,<?php echo $lng; ?>" target="_blank" class="btn btn-detail">Chỉ đường</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Danh sách sân đã xem gần đây -->
                <div class="row mt-5">
                    <div class="col-md-12 text-center section-title">
                        <h2>Sân Đã Xem Gần Đây</h2>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-12">
                        <div class="recent-san-list" style="display: flex; flex-wrap: wrap; gap: 20px;">
                            <?php
                            if (isset($_SESSION['recent_san']) && count($_SESSION['recent_san']) > 1) {
                                foreach ($_SESSION['recent_san'] as $recent_san) {
                                    // Bỏ qua sân hiện tại
                                    if ($recent_san['ma_san'] != $ma_san) {
                                        ?>
                                        <div class="recent-san-card" style="flex: 1 1 200px; max-width: 200px; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                            <a href="chi_tiet_san.php?ma_san=<?php echo $recent_san['ma_san']; ?>">
                                                <img src="<?php echo htmlspecialchars($recent_san['hinh_anh']); ?>" alt="<?php echo htmlspecialchars($recent_san['ten_san']); ?>" style="width: 100%; height: 100px; object-fit: cover;">
                                                <div style="padding: 10px; text-align: center;">
                                                    <h6 style="font-size: 1rem; color: #333; margin: 0;"><?php echo htmlspecialchars($recent_san['ten_san']); ?></h6>
                                                </div>
                                            </a>
                                        </div>
                                        <?php
                                    }
                                }
                            } else {
                                ?>
                                <p style="color: #ffffff; text-align: center; width: 100%;">Chưa có sân nào được xem gần đây.</p>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </div>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/jquery-migrate-3.0.1.min.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/bootstrap-datepicker.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/jquery.fancybox.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/main.js"></script>
    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script>
        // Kiểm tra xem div map có tồn tại không
        if (!document.getElementById('map')) {
            console.error('Div #map không tồn tại trong DOM');
        } else {
            console.log('Div #map đã được tìm thấy');
        }

        // Log tọa độ
        console.log('Raw lat:', '<?php echo $san['lat'] ?? 'Không có'; ?>', 'Raw lng:', '<?php echo $san['lng'] ?? 'Không có'; ?>');
        console.log('Parsed lat:', <?php echo $lat ?: 'null'; ?>, 'Parsed lng:', <?php echo $lng ?: 'null'; ?>);

        // Khởi tạo bản đồ
        try {
            var map = L.map('map', {
                center: [<?php echo $lat; ?>, <?php echo $lng; ?>],
                zoom: 15
            });

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(map);

            L.marker([<?php echo $lat; ?>, <?php echo $lng; ?>]).addTo(map)
                .bindPopup('<?php echo htmlspecialchars($san['ten_san']); ?><br><?php echo htmlspecialchars($san['vi_tri']); ?>')
                .openPopup();

            // Đảm bảo bản đồ hiển thị đúng sau khi DOM tải xong
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    map.invalidateSize();
                    console.log('Map invalidated');
                }, 100);
            });

            console.log('Bản đồ đã được khởi tạo thành công');
        } catch (error) {
            console.error('Lỗi khi khởi tạo bản đồ:', error);
        }

        // Thêm hàm kiểm tra đăng nhập
        function requireLogin() {
            // Lưu URL hiện tại vào session thông qua AJAX
            var currentUrl = window.location.href;
            
            // Sử dụng fetch để lưu URL vào session
            fetch('save_redirect.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'redirect_url=' + encodeURIComponent(currentUrl)
            }).then(() => {
                // Hiển thị thông báo và chuyển hướng
                Swal.fire({
                    title: 'Yêu cầu đăng nhập',
                    text: 'Bạn cần đăng nhập để đặt sân!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Đăng nhập ngay',
                    cancelButtonText: 'Để sau'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'login.php';
                    }
                });
            });
        }
    </script>

    <?php include 'chatbox.php'; ?>
</body>
</html>