<?php
session_start();
require_once 'config/config.php';

// Simulated database data (replace with actual database queries)
$recentMatch = [
    'team1' => ['name' => 'FC Doanh Nghiệp A', 'logo' => 'images/logo_1.png', 'score' => 4, 'players' => [
        ['name' => 'Nguyễn Văn A', 'goals' => 2],
        ['name' => 'Trần Văn B', 'goals' => 1],
        ['name' => 'Lê Minh C', 'goals' => 1]
    ]],
    'team2' => ['name' => 'FC Doanh Nghiệp B', 'logo' => 'images/logo_2.png', 'score' => 1, 'players' => [
        ['name' => 'Phạm Văn D', 'goals' => 1],
        ['name' => 'Hoàng Văn E', 'goals' => 0],
        ['name' => 'Đỗ Minh F', 'goals' => 0]
    ]]
];

$upcomingMatch = [
    'team1' => ['name' => 'FC Doanh Nghiệp A', 'logo' => 'images/logo_1.png'],
    'team2' => ['name' => 'FC Doanh Nghiệp B', 'logo' => 'images/logo_2.png'],
    'date' => '2025-05-30 19:00:00',
    'location' => 'Sân Bóng Quận 7',
    'tournament' => 'Giải Doanh Nghiệp 2025'
];

$standings = [
    ['name' => 'FC Doanh Nghiệp A', 'wins' => 5, 'draws' => 1, 'losses' => 0, 'points' => 16],
    ['name' => 'FC Doanh Nghiệp B', 'wins' => 4, 'draws' => 1, 'losses' => 1, 'points' => 13],
    ['name' => 'FC Công Ty C', 'wins' => 3, 'draws' => 2, 'losses' => 1, 'points' => 11],
    ['name' => 'FC Công Ty D', 'wins' => 2, 'draws' => 1, 'losses' => 3, 'points' => 7]
];

$posts = [
    ['title' => 'Hướng dẫn đặt sân cho doanh nghiệp', 'date' => '2025-04-24', 'image' => 'images/img_1.jpg', 'excerpt' => 'Tìm hiểu cách sử dụng hệ thống để đặt sân nhanh chóng và hiệu quả cho đội bóng công ty của bạn.'],
    ['title' => 'Lợi ích của bóng đá đối với nhân viên', 'date' => '2025-04-24', 'image' => 'images/img_3.jpg', 'excerpt' => 'Bóng đá không chỉ là môn thể thao, mà còn giúp tăng cường sức khỏe và tinh thần đồng đội.']
];

// Hàm kiểm tra đăng nhập và chuyển hướng
function checkLoginAndRedirect() {
    if (!isset($_SESSION['user_id'])) {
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
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <title>Trang Chủ - TOP1DATSAN</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="fonts/icomoon/style.css">
  <link rel="stylesheet" href="css/bootstrap/bootstrap.css">
  <link rel="stylesheet" href="css/jquery-ui.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="css/bootstrap-datepicker.css">
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
  <link rel="stylesheet" href="css/aos.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/custom-style.css">
  <link rel="stylesheet" href="css/chatbox-style.css">
</head>

<body>
  <div class="site-wrap">
    <?php include 'menu.php'; ?>

    <div class="hero overlay" style="background-image: url('images/bg_3.jpg');">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-5 ml-auto">
            <h1 class="text-white">TOP1DATSAN</h1>
            <p>Hệ thống đặt sân bóng mini chuyên nghiệp dành cho doanh nghiệp, quản lý lịch sân, đội bóng và thanh toán dễ dàng.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="features-section">
      <div class="container">
        <h2 class="heading">Giải pháp quản lý sân bóng toàn diện</h2>
        <div class="row">
          <div class="col-md-4 col-lg-4 mb-4">
            <div class="feature-card">
              <img src="images/icon1.png" alt="Icon" class="img-fluid">
              <h4>Đặt sân online 24/7</h4>
              <p>Tạo website đặt sân bóng online để thu hút khách hàng doanh nghiệp và đội bóng.</p>
              <a href="danh_sach_san.php" class="btn btn-primary booking-btn">Đặt sân ngay</a>
            </div>
          </div>
          <div class="col-md-4 col-lg-4 mb-4">
            <div class="feature-card">
              <img src="images/icon3.png" alt="Icon" class="img-fluid">
              <h4>Quản lý sân bóng chuyên nghiệp</h4>
              <p>Thống kê lịch sân, tối ưu hóa doanh thu và quản lý lịch đặt sân hiệu quả.</p>
            </div>
          </div>
          <div class="col-md-4 col-lg-4 mb-4">
            <div class="feature-card">
              <img src="images/icon2.png" alt="Icon" class="img-fluid">
              <h4>Quản lý khách hàng</h4>
              <p>Hỗ trợ chăm sóc và quản lý khách hàng doanh nghiệp, đội bóng tiềm năng.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="widget-next-match">
              <div class="widget-title">
                <h3 class="text-white">Trận Đấu Sắp Tới</h3>
              </div>
              <div class="widget-body mb-3">
                <div class="widget-vs">
                  <div class="d-flex align-items-center justify-content-around justify-content-between w-100">
                    <div class="team-1 text-center">
                      <img src="<?php echo htmlspecialchars($upcomingMatch['team1']['logo']); ?>" alt="Team 1 Logo">
                      <h3><?php echo htmlspecialchars($upcomingMatch['team1']['name']); ?></h3>
                    </div>
                    <div>
                      <span class="vs"><span>VS</span></span>
                    </div>
                    <div class="team-2 text-center">
                      <img src="<?php echo htmlspecialchars($upcomingMatch['team2']['logo']); ?>" alt="Team 2 Logo">
                      <h3><?php echo htmlspecialchars($upcomingMatch['team2']['name']); ?></h3>
                    </div>
                  </div>
                </div>
              </div>
              <div class="text-center widget-vs-contents mb-4">
                <h4><?php echo htmlspecialchars($upcomingMatch['tournament']); ?></h4>
                <p class="mb-5">
                  <span class="d-block"><?php echo date('d/m/Y', strtotime($upcomingMatch['date'])); ?></span>
                  <span class="d-block"><?php echo date('H:i', strtotime($upcomingMatch['date'])); ?></span>
                  <strong class="text-primary"><?php echo htmlspecialchars($upcomingMatch['location']); ?></strong>
                </p>
                <div id="date-countdown2" data-date="<?php echo htmlspecialchars($upcomingMatch['date']); ?>" class="pb-1"></div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="widget-next-match">
              <table class="table custom-table">
                <thead>
                  <tr>
                    <th>STT</th>
                    <th>Đội</th>
                    <th>Thắng</th>
                    <th>Hòa</th>
                    <th>Thua</th>
                    <th>Điểm</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($standings as $index => $team): ?>
                    <tr>
                      <td><?php echo $index + 1; ?></td>
                      <td><strong class="text-white"><?php echo htmlspecialchars($team['name']); ?></strong></td>
                      <td><?php echo $team['wins']; ?></td>
                      <td><?php echo $team['draws']; ?></td>
                      <td><?php echo $team['losses']; ?></td>
                      <td><?php echo $team['points']; ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container site-section">
      <div class="row">
        <div class="col-6 title-section">
          <h2 class="heading">Bài Viết Nổi Bật</h2>
        </div>
      </div>
      <div class="row">
        <?php foreach ($posts as $post): ?>
          <div class="col-lg-6">
            <div class="custom-media d-flex">
              <div class="img mr-4">
                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image" class="img-fluid">
              </div>
              <div class="text">
                <span class="meta"><?php echo htmlspecialchars($post['date']); ?></span>
                <h3 class="mb-4"><a href="blog.php"><?php echo htmlspecialchars($post['title']); ?></a></h3>
                <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
                <p><a href="blog.php">Đọc thêm</a></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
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
  <script src="js/jquery.mb.YTPlayer.min.js"></script>
  <script src="js/main.js"></script>

  <?php include 'chatboT.php'; ?>
  </body>
</html>