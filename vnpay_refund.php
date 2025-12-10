<?php
if (!defined('VNPAY_TMN_CODE')) {
    $configFile = __DIR__ . '/config/config.php';
        if (file_exists($configFile)) {
            require_once $configFile;
        } else {
        error_log("VNPAY Config Error: Config file not found at " . $configFile . " from vnpay_refund.php");
        }
        }

function vnpay_refund($vnp_TxnRef, $vnp_TransactionDate, $vnp_Amount, $vnp_TransactionNo_param = null, $vnp_TransactionType = '02') {
    if (!defined('VNPAY_TMN_CODE') || !defined('VNPAY_HASH_SECRET') || !defined('VNPAY_API_URL')) {
        $configFileCheck = __DIR__ . '/config/config.php';
        if (file_exists($configFileCheck) && (include_once $configFileCheck)) {
            if (!defined('VNPAY_TMN_CODE') || !defined('VNPAY_HASH_SECRET') || !defined('VNPAY_API_URL')) {
                error_log("VNPAY Config Error: Constants not defined after re-including config from vnpay_refund function.");
                return ['vnp_ResponseCode' => 'SDK_ERR_CONFIG', 'vnp_Message' => 'Lỗi cấu hình VNPAY nghiêm trọng.'];
    }
            } else {
            error_log("VNPAY Config Error: TMN Code, Hash Secret, or API URL is not defined AND config file is missing or unreadable from vnpay_refund function.");
            return ['vnp_ResponseCode' => 'SDK_ERR_CONFIG', 'vnp_Message' => 'Lỗi cấu hình VNPAY. Vui lòng liên hệ quản trị viên.'];
            }
        }

    try {
        error_log("VNPAY Refund Input - TxnRef: " . $vnp_TxnRef . ", Date: " . $vnp_TransactionDate . ", Amount: " . $vnp_Amount . ", TransactionNo: " . ($vnp_TransactionNo_param ?? 'N/A') . ", Type: " . $vnp_TransactionType);
        
        $vnp_RequestId = date("YmdHis") . rand(1000, 9999); // Tăng độ dài random
        $vnp_Version = '2.1.0';
        $vnp_Command = 'refund';
        $vnp_OrderInfo = 'Hoan tien cho don hang ' . $vnp_TxnRef;

        $inputData = array(
            "vnp_RequestId" => $vnp_RequestId,
            "vnp_Version" => $vnp_Version,
            "vnp_Command" => $vnp_Command,
            "vnp_TmnCode" => VNPAY_TMN_CODE,
            "vnp_TransactionType" => $vnp_TransactionType,
            "vnp_TxnRef" => $vnp_TxnRef,
            "vnp_Amount" => (int)($vnp_Amount * 100), // Đảm bảo là số nguyên
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_TransactionNo" => $vnp_TransactionNo_param ?? "", // Sử dụng tham số truyền vào
            "vnp_TransactionDate" => $vnp_TransactionDate, // Format YYYYMMDDHHMMSS
            "vnp_CreateBy" => $_SESSION['ten_dang_nhap'] ?? "SystemUser", // Lấy từ session nếu có
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_IpAddr" => $_SERVER['REMOTE_ADDR'] ?? "127.0.0.1", // Cung cấp giá trị mặc định nếu REMOTE_ADDR không có (ví dụ: chạy từ CLI)
        );
        
        // Loại bỏ các trường có giá trị rỗng KHỎI $inputData TRƯỚC KHI TẠO HASH (nếu VNPAY yêu cầu)
        // Tuy nhiên, theo tài liệu API hoàn tiền, vnp_TransactionNo="" (chuỗi rỗng) vẫn được gửi nếu không có.
        // Nếu VNPAY yêu cầu bỏ hoàn toàn key nếu giá trị rỗng, bạn cần thêm logic filter ở đây.
        // Ví dụ: $inputData = array_filter($inputData, function($value) { return $value !== null && $value !== ''; });
        // Nhưng hãy cẩn thận, một số trường có thể được phép là chuỗi rỗng.

        error_log("VNPAY Request Data (before sort): " . json_encode($inputData));
        ksort($inputData);
        
        $query = "";
        $hashdata = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            // Chỉ hash các trường có giá trị (theo một số tài liệu VNPAY)
            // Tuy nhiên, an toàn nhất là hash tất cả các trường được gửi đi.
            // Nếu giá trị là rỗng, một số API VNPAY vẫn yêu cầu hash với giá trị rỗng đó.
            // Kiểm tra kỹ tài liệu API hoàn tiền cụ thể bạn đang dùng.
            // if ($value === "" || $value === null) continue; // Bỏ qua nếu VNPAY yêu cầu không hash trường rỗng

            if ($i == 1) {
                $hashdata .= '&' . urlencode((string)$key) . "=" . urlencode((string)$value);
            } else {
                $hashdata .= urlencode((string)$key) . "=" . urlencode((string)$value);
                $i = 1;
            }
            $query .= urlencode((string)$key) . "=" . urlencode((string)$value) . '&';
        }
        $vnpSecureHash = hash_hmac('sha512', $hashdata, VNPAY_HASH_SECRET);
        $query .= 'vnp_SecureHash=' . $vnpSecureHash;

        $apiUrl = VNPAY_API_URL; // Sử dụng URL từ config
        error_log("VNPAY API URL: " . $apiUrl);
        error_log("VNPAY Query String for POST: " . $query);

        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $apiUrl, // Gửi request đến URL API
            CURLOPT_POST => 1,
            CURLOPT_POSTFIELDS => $query, // Dữ liệu gửi đi trong body của POST
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false, // Tắt cho môi trường dev/sandbox, BẬT (true) cho production
            CURLOPT_SSL_VERIFYHOST => false, // Tắt cho môi trường dev/sandbox, BẬT (2) cho production
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_TIMEOUT => 40,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded' // Header này quan trọng
            )
        ));

        $response_curl = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            $errno = curl_errno($ch);
            curl_close($ch);
            error_log("VNPAY CURL Error [$errno]: " . $error);
            throw new Exception("Lỗi kết nối đến VNPAY [$errno]: " . $error);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        error_log("VNPAY HTTP Response Code: " . $httpCode);
        error_log("VNPAY Raw Response: " . $response_curl);

        $result = array();
        if ($response_curl) {
            // Thử parse như query string trước (phổ biến với merchant.html)
            parse_str($response_curl, $parsed_params);
            if (!empty($parsed_params) && isset($parsed_params['vnp_ResponseCode'])) {
                $result = $parsed_params;
                error_log("VNPAY Parsed Response (Query String): " . json_encode($result));
                } else {
                // Thử parse như JSON (phổ biến với các API endpoint dạng /api/)
                $json_decoded = json_decode($response_curl, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($json_decoded['vnp_ResponseCode'])) {
                    $result = $json_decoded;
                    error_log("VNPAY Parsed Response (JSON): " . json_encode($result));
        } else {
                    error_log("VNPAY Invalid Response Format (neither query string nor valid JSON with vnp_ResponseCode): " . $response_curl);
                    // Nếu không parse được, vẫn trả về raw response để có thể debug, nhưng thêm mã lỗi tùy chỉnh
                    return ['vnp_ResponseCode' => 'SDK_ERR_PARSE', 'vnp_Message' => 'Không thể phân tích phản hồi từ VNPAY.', 'vnp_RawResponse' => $response_curl];
        }
            }
        } else {
             error_log("VNPAY Empty Response from cURL");
             return ['vnp_ResponseCode' => 'SDK_ERR_EMPTY_RESPONSE', 'vnp_Message' => 'Không nhận được phản hồi từ VNPAY.'];
        }

        if (isset($result['vnp_ResponseCode']) && $result['vnp_ResponseCode'] != '00') {
            // Log lỗi chi tiết từ VNPAY trước khi throw exception
            error_log("VNPAY Refund Failed - TxnRef: " . $vnp_TxnRef . ", ResponseCode: " . $result['vnp_ResponseCode'] . ", Message: " . ($result['vnp_Message'] ?? 'N/A'));
            // Không throw exception ở đây nữa, để huy_dat_san.php tự xử lý dựa trên vnp_ResponseCode
        } else if (!isset($result['vnp_ResponseCode'])) {
            // Trường hợp parse được nhưng không có vnp_ResponseCode
             error_log("VNPAY Refund Warning - TxnRef: " . $vnp_TxnRef . ". Response does not contain vnp_ResponseCode. Full response: " . json_encode($result));
        } else {
            error_log("VNPAY Refund Success - TxnRef: " . $vnp_TxnRef . ", Response: " . json_encode($result));
        }
        return $result;

    } catch (Exception $e) {
        error_log("VNPAY Refund Exception: " . $e->getMessage());
        // Trả về một mảng lỗi để huy_dat_san.php có thể xử lý thay vì throw Exception ra ngoài luôn
        return ['vnp_ResponseCode' => 'SDK_EXCEPTION', 'vnp_Message' => $e->getMessage()];
    }
} 
?>