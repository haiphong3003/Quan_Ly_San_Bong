<?php
session_start();
require_once('../class/connect.php');
require_once('../config/config.php');

$response = array(
    'success' => false,
    'message' => ''
);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_dat_san'])) {
    $id_dat_san_from_post = (int)$_POST['id_dat_san'];
    $user_id = $_SESSION['user_id'];

    try {
        if (!$pdo_conn) {
            throw new Exception('Lỗi kết nối cơ sở dữ liệu.');
        }

        // Bước 1: Lấy thông tin đơn đặt sân và thông tin thanh toán
        $stmt_check = $pdo_conn->prepare("SELECT lds.*, 
                                                tt.ma_giao_dich AS vnp_txn_ref_from_payment_table, 
                                                tt.vnp_transaction_no,                             
                                                tt.ngay_thanh_toan, 
                                                tt.so_tien,
                                                tt.trang_thai_thanh_toan,
                                                vdt.id_vi,
                                                vdt.so_du
                                  FROM lich_dat_san lds
                                        LEFT JOIN thanh_toan tt ON lds.id_dat_san = tt.id_dat_san 
                                                                AND tt.trang_thai_thanh_toan = 'thanh_cong'
                                        LEFT JOIN vi_dien_tu vdt ON lds.user_id = vdt.user_id 
                                        WHERE lds.id_dat_san = :id_dat_san_param
                                        AND lds.user_id = :user_id");
        $stmt_check->bindParam(':id_dat_san_param', $id_dat_san_from_post, PDO::PARAM_INT);
        $stmt_check->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt_check->execute();
        $booking = $stmt_check->fetch(PDO::FETCH_ASSOC);

        error_log("DEBUG - Thông tin đặt sân: " . json_encode($booking));

        if (!$booking) {
            throw new Exception('Không tìm thấy yêu cầu đặt sân hoặc bạn không có quyền hủy yêu cầu này.');
        }

        // Kiểm tra trạng thái có cho phép hủy không - chỉ cho phép hủy khi đang chờ xác nhận
        if ($booking['trang_thai_dat_san'] !== 'cho_xac_nhan') {
            throw new Exception('Yêu cầu đặt sân này không thể hủy do đã được xác nhận hoặc đã bị hủy.');
        }
        
        $pdo_conn->beginTransaction();
        error_log("DEBUG - Bắt đầu transaction");

        // Bước 2: Cập nhật trạng thái đơn hàng thành đã hủy
        $stmt_update = $pdo_conn->prepare("UPDATE lich_dat_san
                                        SET trang_thai_dat_san = 'da_huy_boi_khach'
                                        WHERE id_dat_san = :id_dat_san_update AND user_id = :user_id");
        $stmt_update->bindParam(':id_dat_san_update', $id_dat_san_from_post, PDO::PARAM_INT);
        $stmt_update->bindParam(':user_id', $user_id, PDO::PARAM_INT);

        if (!$stmt_update->execute()) {
            throw new Exception('Không thể cập nhật trạng thái đặt sân.');
        }
        error_log("DEBUG - Đã cập nhật trạng thái đặt sân thành công");

        // Bước 3: Nếu đơn hàng đã thanh toán thành công, hoàn tiền vào ví điện tử
        if ($booking['trang_thai_thanh_toan'] == 'thanh_cong' && isset($booking['so_tien'])) {
            // Tạo ví điện tử nếu chưa có
            if (!$booking['id_vi']) {
                $stmt_create_wallet = $pdo_conn->prepare("
                    INSERT INTO vi_dien_tu (user_id, so_du, trang_thai)
                    VALUES (:user_id, 0, 'active')
                ");
                $stmt_create_wallet->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                if (!$stmt_create_wallet->execute()) {
                    throw new Exception('Không thể tạo ví điện tử.');
                }
                $booking['id_vi'] = $pdo_conn->lastInsertId();
                $booking['so_du'] = 0;
            }

            // Cập nhật số dư ví
            $so_du_moi = $booking['so_du'] + $booking['so_tien'];
            $stmt_update_wallet = $pdo_conn->prepare("
                UPDATE vi_dien_tu 
                SET so_du = :so_du_moi 
                WHERE id_vi = :id_vi
            ");
            $stmt_update_wallet->bindParam(':so_du_moi', $so_du_moi, PDO::PARAM_STR);
            $stmt_update_wallet->bindParam(':id_vi', $booking['id_vi'], PDO::PARAM_INT);
            
            if (!$stmt_update_wallet->execute()) {
                throw new Exception('Không thể cập nhật số dư ví.');
            }

            // Lưu lịch sử giao dịch ví
            $stmt_save_transaction = $pdo_conn->prepare("
                INSERT INTO lich_su_giao_dich_vi 
                (id_vi, loai_giao_dich, so_tien, so_du_truoc, so_du_sau, trang_thai, ma_giao_dich, mo_ta)
                VALUES 
                (:id_vi, 'hoan_tien', :so_tien, :so_du_truoc, :so_du_sau, 'thanh_cong', :ma_giao_dich, :mo_ta)
            ");

            $ma_giao_dich = 'HOAN' . time() . rand(1000, 9999);
            $mo_ta = "Hoàn tiền hủy đặt sân #" . $id_dat_san_from_post;

            $stmt_save_transaction->bindParam(':id_vi', $booking['id_vi'], PDO::PARAM_INT);
            $stmt_save_transaction->bindParam(':so_tien', $booking['so_tien'], PDO::PARAM_STR);
            $stmt_save_transaction->bindParam(':so_du_truoc', $booking['so_du'], PDO::PARAM_STR);
            $stmt_save_transaction->bindParam(':so_du_sau', $so_du_moi, PDO::PARAM_STR);
            $stmt_save_transaction->bindParam(':ma_giao_dich', $ma_giao_dich, PDO::PARAM_STR);
            $stmt_save_transaction->bindParam(':mo_ta', $mo_ta, PDO::PARAM_STR);

            if (!$stmt_save_transaction->execute()) {
                throw new Exception('Không thể lưu lịch sử giao dịch ví.');
            }
        }

        $pdo_conn->commit();
        error_log("DEBUG - Đã commit transaction thành công");

        $response['success'] = true;
        if ($booking['trang_thai_thanh_toan'] == 'thanh_cong') {
            $response['message'] = 'Hủy yêu cầu đặt sân thành công! Số tiền ' . number_format($booking['so_tien'], 0, ',', '.') . ' VNĐ đã được hoàn vào ví điện tử của bạn.';
        } else {
            $response['message'] = 'Hủy yêu cầu đặt sân thành công!';
        }

    } catch (Exception $e) {
        if ($pdo_conn && $pdo_conn->inTransaction()) {
            $pdo_conn->rollBack();
            error_log("DEBUG - Đã rollback transaction");
        }
        error_log("DEBUG - Exception: " . $e->getMessage());
        $response['message'] = $e->getMessage();
    }
} else {
    $response['message'] = 'Yêu cầu không hợp lệ!';
}

header('Content-Type: application/json');
echo json_encode($response);
?>