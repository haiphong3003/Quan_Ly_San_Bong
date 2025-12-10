<?php
session_start();

// Static blog posts data with promotions and a new event post
$blog_posts = [
    [
        'id' => 1,
        'title' => 'Giảm 20% chi phí thi công sân bóng mini cho đối tác B2B',
        'content' => 'TOP1DATSAN triển khai chương trình khuyến mãi giảm 20% chi phí thi công sân bóng đá mini cho các doanh nghiệp ký hợp đồng dài hạn. Liên hệ ngay qua hotline 0968 924242 hoặc email info@daithinhphat.com để nhận ưu đãi! Chương trình áp dụng đến hết 30/06/2025. Điều kiện: hợp đồng tối thiểu 12 tháng, áp dụng cho các sân bóng mini 5 người hoặc 7 người.',
        'category' => 'Khuyến mãi',
        'image' => 'images/km2.jpg',
        'created_at' => '2025-05-20',
        'status' => 'published'
    ],

    [
        'id' => 3,
        'title' => 'Ưu đãi đặt sân dài hạn cho doanh nghiệp',
        'content' => 'Đặt sân bóng mini cho công ty với hợp đồng từ 6 tháng trở lên, nhận ngay ưu đãi giảm 15% giá thuê và miễn phí treo banner quảng cáo tại sân! Liên hệ qua số 0909 567890 hoặc email contact@top1datsan.com để được tư vấn. Chương trình kéo dài đến 31/08/2025, áp dụng cho các sân tại TP.HCM và Hà Nội.',
        'category' => 'Khuyến mãi',
        'image' => 'images/km1.jpg',
        'created_at' => '2025-05-15',
        'status' => 'published'
    ],
    [
        'id' => 4,
        'title' => 'Trận giao hữu đỉnh cao: VinFast vs Viettel tại sân bóng mini TOP1DATSAN',
        'content' => 'Đừng bỏ lỡ trận bóng giao hữu giữa hai gã khổng lồ VinFast và Viettel, diễn ra vào ngày 15/06/2025 tại sân bóng mini TOP1DATSAN, TP.HCM. Đây là sự kiện đặc biệt trong chuỗi hoạt động kết nối doanh nghiệp theo mô hình B2B, hứa hẹn mang đến những pha bóng kịch tính và cơ hội giao lưu tuyệt vời. Trận đấu bắt đầu lúc 18:00, với sự tham gia của các nhân viên xuất sắc từ cả hai công ty. Vé miễn phí cho 100 khán giả đăng ký sớm! Để tham gia, liên hệ qua hotline 0909 567890 hoặc email event@top1datsan.com. Đừng quên mang theo tinh thần thể thao và cổ vũ nhiệt tình!',
        'category' => 'Sự kiện',
        'image' => 'images/gh.jpg',
        'created_at' => '2025-05-25',
        'status' => 'published'
    ],
];

// Get post by ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = null;
foreach ($blog_posts as $p) {
    if ($p['id'] == $id) {
        $post = $p;
        break;
    }
}
if (!$post) {
    header('Location: blog.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo htmlspecialchars($post['title']); ?> - TOP1DATSAN</title>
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
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #222831;
            color: #eeeeee;
        }
        .site-section {
            padding: 4em 0;
        }
        .section-title h2 {
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .1em;
            position: relative;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 60px;
            background-color: #ee1e46;
        }
        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .blog-content p {
            font-size: 1rem;
            color: #eeeeee;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .blog-meta {
            font-size: 0.9rem;
            color: #aaaaaa;
            margin-bottom: 20px;
        }
        .btn-back {
            background-color: #00adb5;
            border-color: #00adb5;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .btn-back:hover {
            background-color: #007f85;
        }
    </style>
</head>
<body>
    <div class="site-wrap">
        <?php include 'menu.php'; ?>

        <div class="site-section">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-md-12 section-title">
                        <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 blog-content">
                        <p class="blog-meta">
                            <strong>Danh mục:</strong> <?php echo htmlspecialchars($post['category']); ?> | 
                            <strong>Ngày đăng:</strong> <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                        </p>
                        <img src="<?php echo htmlspecialchars($post['image'] ?: 'images/default-blog.jpg'); ?>" alt="Ảnh bài viết" class="img-fluid">
                        <p><?php echo htmlspecialchars($post['content']); ?></p>
                        <a href="blog.php" class="btn btn-back">Quay lại</a>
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
</body>
</html>