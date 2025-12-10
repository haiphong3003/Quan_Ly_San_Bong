<?php
// Đảm bảo $base_url được định nghĩa
if (!isset($base_url)) {
    require_once __DIR__ . '/../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo isset($page_title) ? $page_title : 'TOP1DATSAN'; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/fonts/icomoon/style.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/aos.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Chatbot -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/chatbot.css">
    
    <?php if (isset($additional_css)): ?>
        <?php foreach ($additional_css as $css): ?>
            <link rel="stylesheet" href="<?php echo $base_url . $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>
</body>
</html> 