<?php
session_start();
require_once '../class/connect.php';
require_once '../config/config.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$page_title = 'Lịch sử đặt sân - TOP1DATSAN';
$base_url = '..';
require_once '../includes/header.php';
?>

<div class="container py-5">
    <h2 class="text-center mb-4">Lịch sử đặt sân</h2>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Mã đặt sân</th>
                                    <th>Tên sân</th>
                                    <th>Ngày đặt</th>
                                    <th>Thời gian</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    $stmt = $pdo_conn->prepare("
                                        SELECT lds.*, sb.ten_san 
                                        FROM lich_dat_san lds
                                        JOIN san_bong sb ON lds.ma_san = sb.ma_san
                                        WHERE lds.user_id = :user_id
                                        ORDER BY lds.ngay_dat DESC
                                    ");
                                    $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
                                    $stmt->execute();
                                    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    foreach ($bookings as $booking) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($booking['ma_dat_san']) . "</td>";
                                        echo "<td>" . htmlspecialchars($booking['ten_san']) . "</td>";
                                        echo "<td>" . date('d/m/Y', strtotime($booking['ngay_hen'])) . "</td>";
                                        echo "<td>" . date('H:i', strtotime($booking['gio_bat_dau'])) . " - " . 
                                             date('H:i', strtotime($booking['gio_ket_thuc'])) . "</td>";
                                        echo "<td>" . number_format($booking['tong_tien'], 0, ',', '.') . " VNĐ</td>";
                                        echo "<td>";
                                        switch($booking['trang_thai_dat_san']) {
                                            case 'cho_xac_nhan':
                                                echo '<span class="badge badge-warning">Chờ xác nhận</span>';
                                                break;
                                            case 'da_xac_nhan':
                                                echo '<span class="badge badge-success">Đã xác nhận</span>';
                                                break;
                                            case 'da_huy':
                                                echo '<span class="badge badge-danger">Đã hủy</span>';
                                                break;
                                            case 'hoan_thanh':
                                                echo '<span class="badge badge-info">Hoàn thành</span>';
                                                break;
                                            default:
                                                echo '<span class="badge badge-secondary">Không xác định</span>';
                                        }
                                        echo "</td>";
                                        echo "<td>";
                                        if ($booking['trang_thai_dat_san'] == 'cho_xac_nhan') {
                                            echo '<button class="btn btn-sm btn-danger" onclick="huyDatSan(' . $booking['ma_dat_san'] . ')">Hủy đặt sân</button>';
                                        }
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } catch(PDOException $e) {
                                    echo "<tr><td colspan='7' class='text-center text-danger'>Đã có lỗi xảy ra</td></tr>";
                                    error_log("Lỗi database: " . $e->getMessage());
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function huyDatSan(maDatSan) {
    if (confirm('Bạn có chắc chắn muốn hủy đặt sân này?')) {
        // Gửi request hủy đặt sân
        fetch('../api/huy_dat_san.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                ma_dat_san: maDatSan
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Hủy đặt sân thành công');
                location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra khi hủy đặt sân');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi hủy đặt sân');
        });
    }
}
</script>

<?php
require_once '../includes/footer.php';
?> 