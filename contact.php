<?php
session_start();
require_once 'class/connect.php'; // Ensure the path is correct
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Liên Hệ - TOP1DATSAN</title>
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
            left: 50%;
            transform: translateX(-50%);
            height: 3px;
            width: 60px;
            background-color: #ee1e46;
        }
        .contact-form .form-control {
            background-color: #393e46;
            border: 1px solid #4e545c;
            color: #eeeeee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .contact-form .form-control::placeholder {
            color: #aaaaaa;
        }
        .contact-form .btn-primary {
            background-color: #00adb5;
            border-color: #00adb5;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .contact-form .btn-primary:hover {
            background-color: #007f85;
            border-color: #007f85;
        }
        .contact-info ul li {
            margin-bottom: 20px;
        }
        .contact-info strong {
            color: #00adb5;
            font-weight: bold;
        }
        .contact-info a {
            color: #eeeeee;
            text-decoration: none;
        }
        .contact-info a:hover {
            color: #ee1e46;
        }
        @media (max-width: 767px) {
            .contact-info {
                margin-top: 30px;
            }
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
                        <h2>Liên Hệ</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-7">
                        <form action="#" class="contact-form">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Họ và Tên" required>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Chủ đề" required>
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" cols="30" rows="10" placeholder="Viết nội dung..." required></textarea>
                            </div>
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary py-3 px-5" value="Gửi Tin Nhắn">
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4 ml-auto contact-info">
                        <ul class="list-unstyled">
                            <li>
                                <strong>Địa chỉ:</strong><br>
                                273 South Riverview Rd.<br>
                                New York, NY 10011
                            </li>
                            <li>
                                <strong>Email:</strong><br>
                                <a href="mailto:info@unslate.co">info@unslate.co</a>
                            </li>
                            <li>
                                <strong>Điện thoại:</strong><br>
                                <a href="tel:+123456789012">+12 345 6789 012</a>
                            </li>
                        </ul>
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