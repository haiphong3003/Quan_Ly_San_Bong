<?php
session_start();

// Static blog posts data with promotions and a new event post
$blog_posts = [
    [
        'id' => 1,
        'title' => 'Giảm 20% chi phí thi công sân bóng mini cho đối tác B2B',
        'content' => 'Top1DatSan triển khai chương trình khuyến mãi giảm 20% chi phí thi công sân bóng đá mini cho các doanh nghiệp ký hợp đồng dài hạn. Liên hệ ngay để nhận ưu đãi!',
        'category' => 'Khuyến mãi',
        'image' => 'images/km2.jpg',
        'created_at' => '2025-05-20',
        'status' => 'published'
    ],
    
    [
        'id' => 3,
        'title' => 'Ưu đãi đặt sân dài hạn cho doanh nghiệp',
        'content' => 'Đặt sân bóng mini cho công ty với hợp đồng từ 6 tháng trở lên, nhận ngay ưu đãi giảm 15% giá thuê và miễn phí treo banner quảng cáo!',
        'category' => 'Khuyến mãi',
        'image' => 'images/km1.jpg',
        'created_at' => '2025-05-15',
        'status' => 'published'
    ],
    [
        'id' => 4,
        'title' => 'Trận giao hữu đỉnh cao: VinFast vs Viettel tại sân bóng mini TOP1DATSAN',
        'content' => 'Đừng bỏ lỡ trận bóng giao hữu giữa hai gã khổng lồ VinFast và Viettel, diễn ra vào ngày 15/06/2025 tại sân bóng mini TOP1DATSAN, TP.HCM. Đây là sự kiện đặc biệt trong chuỗi hoạt động kết nối doanh nghiệp theo mô hình B2B, hứa hẹn mang đến những pha bóng kịch tính và cơ hội giao lưu tuyệt vời. Vé miễn phí cho 100 khán giả đăng ký sớm! Liên hệ: 0909 567890 hoặc email event@top1datsan.com.',
        'category' => 'Sự kiện',
        'image' => 'images/gh.jpg',
        'created_at' => '2025-05-25',
        'status' => 'published'
    ],
];

// Categories for filtering
$categories = ['Khuyến mãi', 'Sự kiện'];

// Filter and pagination
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 6;
$offset = ($page - 1) * $records_per_page;

// Filter posts by category
$filtered_posts = $blog_posts;
if (!empty($category_filter)) {
    $filtered_posts = array_filter($blog_posts, function ($post) use ($category_filter) {
        return $post['category'] === $category_filter;
    });
}

// Paginate filtered posts
$total_records = count($filtered_posts);
$total_pages = ceil($total_records / $records_per_page);
$paginated_posts = array_slice($filtered_posts, $offset, $records_per_page);

// Error message (if needed)
$error_message = empty($paginated_posts) && !empty($category_filter) ? 'Không tìm thấy bài viết nào phù hợp.' : '';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tin tức - TOP1DATSAN</title>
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
        .filter-form {
            margin-bottom: 30px;
            text-align: right;
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }
        .filter-form label {
            margin-right: 10px;
            font-weight: bold;
            color: #00adb5;
            align-self: center;
        }
        .filter-form select {
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #393e46;
            background-color: #393e46;
            color: #eeeeee;
            min-width: 200px;
        }
        .blog-card {
            background-color: #ffffff;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: #333;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .blog-card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .blog-card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .blog-card-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #1a1a1a;
        }
        .blog-card-text {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 0.5rem;
        }
        .blog-card-meta {
            font-size: 0.85rem;
            color: #777;
            margin-bottom: 1rem;
        }
        .blog-card-footer {
            margin-top: auto;
            padding-top: 15px;
        }
        .blog-card .btn-detail {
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
        .blog-card .btn-detail:hover {
            background-color: #007f85;
        }
        .pagination-container {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }
        .pagination .page-item .page-link {
            color: #eeeeee;
            background-color: #393e46;
            border-color: #4e545c;
        }
        .pagination .page-item.active .page-link {
            background-color: #ee1e46;
            border-color: #ee1e46;
            color: #ffffff;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #222831;
            border-color: #4e545c;
        }
        .pagination .page-item .page-link:hover {
            background-color: #4e545c;
            color: #ffffff;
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
                        <h2>Tin tức</h2>
                    </div>
                </div>

                <form action="blog.php" method="get" class="filter-form">
                    <div>
                        <label for="category">Lọc theo danh mục:</label>
                        <select name="category" id="category" onchange="this.form.submit()">
                            <option value="">Tất cả danh mục</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>" <?php echo ($category_filter == $category) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <?php if (empty($paginated_posts)): ?>
                    <div class="col-12 text-center">
                        <p>Không tìm thấy bài viết nào phù hợp.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($paginated_posts as $post): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="blog-card">
                                    <?php 
                                    $image_path = !empty($post['image']) ? htmlspecialchars($post['image']) : 'images/default-blog.jpg';
                                    ?>
                                    <img src="<?php echo $image_path; ?>" class="blog-card-img-top" alt="Ảnh bài viết <?php echo htmlspecialchars($post['title']); ?>">
                                    <div class="blog-card-body">
                                        <h5 class="blog-card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                                        <p class="blog-card-meta">
                                            <strong>Danh mục:</strong> <?php echo htmlspecialchars($post['category']); ?> | 
                                            <strong>Ngày đăng:</strong> <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                                        </p>
                                        <p class="blog-card-text"><?php echo htmlspecialchars(substr($post['content'], 0, 100)) . '...'; ?></p>
                                        <div class="blog-card-footer">
                                            <a href="single.php?id=<?php echo htmlspecialchars($post['id']); ?>" class="btn btn-detail">Xem chi tiết</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation" class="pagination-container">
                            <ul class="pagination">
                                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&category=<?php echo urlencode($category_filter); ?>" aria-label="Previous">
                                        <span aria-hidden="true">« Trước</span>
                                    </a>
                                </li>
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&category=<?php echo urlencode($category_filter); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&category=<?php echo urlencode($category_filter); ?>" aria-label="Next">
                                        <span aria-hidden="true">Tiếp »</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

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