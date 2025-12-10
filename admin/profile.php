<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['ten_dang_nhap'])) {
  header("Location: login.php");
  exit();
}

// Kết nối cơ sở dữ liệu
include 'class/clslogin.php'; // Giả sử bạn có file này

// Lấy thông tin khách hàng
$ten_dang_nhap = $_SESSION['ten_dang_nhap'];
$query = "SELECT * FROM taikhoan WHERE ten_dang_nhap = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $ten_dang_nhap);
$stmt->execute();
$result = $stmt->get_result();
$khach_hang = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Hồ sơ tài khoản - top1datsan</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/bootstrap/bootstrap.css">
  <link rel="stylesheet" href="../css/jquery-ui.css">
  <link rel="stylesheet" href="../css/owl.carousel.min.css">
  <link rel="stylesheet" href="../css/owl.theme.default.min.css">
  <link rel="stylesheet" href="../css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="../css/bootstrap-datepicker.css">
  <link rel="stylesheet" href="../fonts/icomoon/style.css">
  <link rel="stylesheet" href="../fonts/flaticon/font/flaticon.css">
  <link rel="stylesheet" href="../css/aos.css">
  <link rel="stylesheet" href="../css/style.css">

  <style>
    .user-btn {
      display: inline-flex;
      align-items: center;
      background-color: #1a252f;
      color: white;
      padding: 8px 15px;
      border-radius: 20px;
      text-decoration: none;
      font-size: 14px;
      margin-left: 15px;
      transition: background-color 0.3s;
    }
    .user-btn:hover {
      background-color: #2c3e50;
      color: white;
    }
    .user-btn .icon-user, .user-btn .icon-sign-out {
      margin-right: 5px;
      font-size: 16px;
    }
    .profile-container {
      max-width: 600px;
      margin: 50px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .profile-container h2 {
      margin-bottom: 20px;
    }
    .profile-container .form-group {
      margin-bottom: 15px;
    }
    .logout-btn {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      display: inline-block;
      margin-top: 10px;
    }
    .logout-btn:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>
  <div class="site-wrap">
    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body">
        <a href="profile.php" class="user-btn"><span class="icon-user"></span> <?php echo htmlspecialchars($_SESSION['ten_dang_nhap']); ?></a>
        <a href="logout.php" class="user-btn logout-btn"><span class="icon-sign-out"></span> Đăng xuất</a>
      </div>
    </div>

    <header class="site-navbar py-4" role="banner">
      <div class="container">
        <div class="d-flex align-items-center">
          <div class="site-logo">
            <a href="index.php">
              <img src="../images/logo.png" alt="Logo">
            </a>
          </div>
          <div class="ml-auto d-flex align-items-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                <li><a href="index.php" class="nav-link">Trang Chủ</a></li>
                <li><a href="../danh_sach_san.php" class="nav-link">Thông tin sân</a></li>
                <li><a href="players.php" class="nav-link">Players</a></li>
                <li><a href="blog.php" class="nav-link">Blog</a></li>
                <li><a href="contact.php" class="nav-link">Contact</a></li>
              </ul>
            </nav>
            <a href="profile.php" class="user-btn d-none d-lg-inline-flex"><span class="icon-user"></span> <?php echo htmlspecialchars($_SESSION['ten_dang_nhap']); ?></a>
            <a href="logout.php" class="user-btn d-none d-lg-inline-flex logout-btn"><span class="icon-sign-out"></span> Đăng xuất</a>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right text-white"><span class="icon-menu h3 text-white"></span></a>
          </div>
        </div>
      </div>
    </header>

    <div class="container">
      <div class="profile-container">
        <h2>Hồ sơ tài khoản</h2>
        <div class="form-group">
          <label><strong>Tên đăng nhập:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['ten_dang_nhap']); ?></p>
        </div>
        <div class="form-group">
          <label><strong>Mã số thuế:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['ma_so_thue']); ?></p>
        </div>
        <div class="form-group">
          <label><strong>Email:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['email']); ?></p>
        </div>
        <div class="form-group">
          <label><strong>Số điện thoại:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['so_dien_thoai']); ?></p>
        </div>
        <div class="form-group">
          <label><strong>Người đại diện:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['nguoi_dai_dien']); ?></p>
        </div>
        <div class="form-group">
          <label><strong>Địa chỉ:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['dia_chi']); ?></p>
        </div>
        <div class="form-group">
          <label><strong>Ngày tạo tài khoản:</strong></label>
          <p><?php echo htmlspecialchars($khach_hang['ngay_tao']); ?></p>
        </div>
        <a href="edit_profile.php" class="btn btn-primary">Chỉnh sửa thông tin</a>
        <a href="logout.php" class="logout-btn">Đăng xuất</a>
      </div>
    </div>

    <footer class="footer-section">
      <div class="container">
        <div class="row text-center">
          <div class="col-md-12">
            <div class="pt-5">
              <p>
                Công ty KP © <script>document.write(new Date().getFullYear());</script> <i class="icon-heart" aria-hidden="true"></i> <a href="https://colorlib.com" target="_blank"></a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </footer>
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
</body>
</html>