<?php
?>
<div class="site-navbar-wrap">
    <div class="site-navbar-top">
        <div class="container py-3">
            <div class="row align-items-center">
                <div class="col-6">
                    <a href="#" class="p-2 pl-0"><span class="icon-twitter"></span></a>
                    <a href="#" class="p-2 pl-0"><span class="icon-facebook"></span></a>
                    <a href="#" class="p-2 pl-0"><span class="icon-linkedin"></span></a>
                    <a href="#" class="p-2 pl-0"><span class="icon-instagram"></span></a>
                </div>
                <div class="col-6">
                    <div class="d-flex ml-auto">
                        <a href="#" class="d-flex align-items-center ml-auto mr-4">
                            <span class="icon-phone mr-2"></span>
                            <span class="d-none d-md-inline-block">0366.099.825</span>
                        </a>
                        <a href="#" class="d-flex align-items-center">
                            <span class="icon-envelope mr-2"></span>
                            <span class="d-none d-md-inline-block">top1datsan@gmail.com</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="site-navbar site-navbar-target js-sticky-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <h1 class="my-0 site-logo"><a href="index.php">TOP1<span style="color: red;">DATSAN</span></a></h1>
                </div>
                <div class="col-10">
                    <nav class="site-navigation text-right" role="navigation">
                        <div class="container">
                            <div class="d-inline-block d-lg-none ml-md-0 mr-auto py-3"><a href="#"
                                    class="site-menu-toggle js-menu-toggle text-white"><span
                                        class="icon-menu h3"></span></a></div>

                            <ul class="site-menu main-menu js-clone-nav d-none d-lg-block">
                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                                    <a href="index.php" class="nav-link">Trang Chủ</a>
                                </li>
                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'danh_sach_san.php' ? 'active' : ''; ?>">
                                    <a href="danh_sach_san.php" class="nav-link">Danh Sách Sân</a>
                                </li>
                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>">
                                    <a href="blog.php" class="nav-link">Tin Tức</a>
                                </li>
                                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">
                                    <a href="contact.php" class="nav-link">Liên Hệ</a>
                                </li>
                                <?php if (isset($_SESSION['user_id']) && isset($_SESSION['ten_dang_nhap'])): ?>
                                    <li class="has-children">
                                        <a href="#" class="nav-link">Chào, <?php echo htmlspecialchars($_SESSION['ten_dang_nhap']); ?></a>
                                        <ul class="dropdown arrow-top">
                                            <li><a href="khachhang/ho_so.php" class="nav-link">Hồ Sơ</a></li> 
                                            <!-- Giả sử trang profile của khách hàng là khachhang/index.php hoặc khachhang/profile.php -->
                                            <li><a href="khachhang/doimk.php" class="nav-link">Đổi Mật Khẩu</a></li>
                                            
                                            <?php 
                                            // KIỂM TRA VAI TRÒ ADMIN Ở ĐÂY
                                            if (isset($_SESSION['vai_tro']) && $_SESSION['vai_tro'] == 'admin'): 
                                            ?>
                                                <li><a href="admin/index.php" class="nav-link">Trang Admin</a></li>
                                            <?php endif; ?>

                                            <li><a href="logout.php" class="nav-link">Đăng Xuất</a></li>
                                        </ul>
                                    </li>
                                <?php else: ?>
                                    <!-- Nút Thành Viên sẽ được hiển thị riêng bên ngoài UL này cho desktop -->
                                    <!-- Và trong mobile menu sẽ có nút riêng -->
                                <?php endif; ?>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
            <!-- Nút đăng nhập/Thành viên cho màn hình lớn, đặt bên phải menu -->
            <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="d-none d-lg-block" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%);">
                <a href="login.php" class="user-btn">Thành Viên</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
