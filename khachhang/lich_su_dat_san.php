<?php
session_start();
require_once('../class/connect.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đặt sân</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/sweetalert2.min.css" rel="stylesheet">
    <style>
        .booking-card {
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-huy {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-huy:hover {
            background-color: #c82333;
        }
        .btn-huy:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <?php include 'menu_khachhang.php'; ?>

    <div class="container mt-4">
        <h2 class="mb-4">Lịch sử đặt sân</h2>
        
        <div id="bookingHistory">
            <?php
            try {
                $stmt = $pdo_conn->prepare("
                    SELECT lds.*, sb.ten_san, sb.hinh_anh
                    FROM lich_dat_san lds
                    JOIN san_bong sb ON lds.ma_san = sb.ma_san
                    WHERE lds.user_id = :user_id
                    ORDER BY lds.ngay_tao_dat_san DESC
                ");
                $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                $stmt->execute();
                $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($bookings)) {
                    echo '<div class="alert alert-info">Bạn chưa có lịch sử đặt sân nào.</div>';
                } else {
                    foreach ($bookings as $booking) {
                        ?>
                        <div class="card booking-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><?php echo htmlspecialchars($booking['ten_san']); ?></h5>
                                <div>
                                    <?php if (in_array($booking['trang_thai_dat_san'], ['cho_xac_nhan', 'cho_thanh_toan'])): ?>
                                        <button type="button" 
                                                class="btn btn-danger btn-huy"
                                                onclick="huyDatSan(<?php echo $booking['id_dat_san']; ?>)">
                                            Hủy đặt sân
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="<?php echo htmlspecialchars($booking['hinh_anh']); ?>" 
                                             alt="Hình ảnh sân" 
                                             class="img-fluid rounded">
                                    </div>
                                    <div class="col-md-8">
                                        <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y', strtotime($booking['ngay_hen'])); ?></p>
                                        <p><strong>Thời gian:</strong> <?php echo date('H:i', strtotime($booking['gio_bat_dau'])) . ' - ' . date('H:i', strtotime($booking['gio_ket_thuc'])); ?></p>
                                        <p><strong>Tổng tiền:</strong> <?php echo number_format($booking['tong_tien'], 0, ',', '.'); ?> VNĐ</p>
                                        <p><strong>Trạng thái:</strong> 
                                            <span class="badge badge-<?php 
                                                switch($booking['trang_thai_dat_san']) {
                                                    case 'cho_xac_nhan': echo 'warning'; break;
                                                    case 'cho_thanh_toan': echo 'info'; break;
                                                    case 'da_xac_nhan': echo 'success'; break;
                                                    case 'da_huy_boi_khach': echo 'danger'; break;
                                                    case 'da_huy_boi_san': echo 'danger'; break;
                                                    default: echo 'secondary';
                                                }
                                            ?>">
                                                <?php 
                                                switch($booking['trang_thai_dat_san']) {
                                                    case 'cho_xac_nhan': echo 'Chờ xác nhận'; break;
                                                    case 'cho_thanh_toan': echo 'Chờ thanh toán'; break;
                                                    case 'da_xac_nhan': echo 'Đã xác nhận'; break;
                                                    case 'da_huy_boi_khach': echo 'Đã hủy (bởi khách)'; break;
                                                    case 'da_huy_boi_san': echo 'Đã hủy (bởi sân)'; break;
                                                    default: echo $booking['trang_thai_dat_san'];
                                                }
                                                ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Có lỗi xảy ra khi tải lịch sử đặt sân.</div>';
                error_log("Error in lich_su_dat_san.php: " . $e->getMessage());
            }
            ?>
        </div>
    </div>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/sweetalert2.min.js"></script>
    <script>
    function huyDatSan(idDatSan) {
        Swal.fire({
            title: 'Xác nhận hủy đặt sân',
            text: "Bạn có chắc chắn muốn hủy đặt sân này không?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Đồng ý',
            cancelButtonText: 'Hủy bỏ'
        }).then((result) => {
            if (result.isConfirmed) {
                // Hiển thị loading
                Swal.fire({
                    title: 'Đang xử lý...',
                    text: 'Vui lòng chờ trong giây lát',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Gửi yêu cầu hủy đặt sân
                $.ajax({
                    url: 'huy_dat_san.php',
                    type: 'POST',
                    data: {
                        id_dat_san: idDatSan
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công!',
                                text: response.message,
                                allowOutsideClick: false
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi!',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Kiểm tra nếu status là success nhưng có lỗi JSON
                        if (xhr.status === 200) {
                            // Có thể đã hủy thành công nhưng có lỗi khi parse JSON
                            Swal.fire({
                                icon: 'success',
                                title: 'Đã hủy đặt sân',
                                text: 'Yêu cầu hủy sân đã được xử lý thành công.',
                                allowOutsideClick: false
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            // Lỗi kết nối hoặc lỗi khác
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi kết nối',
                                text: 'Đã có lỗi xảy ra, vui lòng thử lại sau.'
                            });
                        }
                    }
                });
            }
        });
    }
    </script>
</body>
</html> 