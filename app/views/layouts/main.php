<?php
$isLoggedIn = isset($_SESSION['user_id']);
$isCustomer = $isLoggedIn && $_SESSION['user']['role'] === 'customer';
$isAdmin = $isLoggedIn && $_SESSION['user']['role'] === 'admin';
$userName = $_SESSION['user']['fullname'] ?? 'User';

// Tính số lượng giỏ hàng
require_once APP_PATH . '/models/Cart.php';
$cartModel = new \App\Models\Cart();
$cartCount = 0;
if ($isLoggedIn) {
    $cartCount = $cartModel->getCartCount($_SESSION['user_id']);
} else {
    $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

// Lấy categories từ database
require_once APP_PATH . '/models/Category.php';
$categoryModel = new \App\Models\Category();
$categories = $categoryModel->all();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= BASE_URL ?>">
    <meta name="csrf-token" content="<?= \Core\Csrf::token() ?>">
    <title><?= $title ?? 'Cục Gạch Store - Thế giới điện thoại' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">


    <!-- Main Header -->
    <header class="bg-header py-2 sticky-top shadow-sm">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-2 col-md-3 col-6">
                    <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>/">
                        <img src="<?= APP_URL ?>/images/logo.png" 
                            alt="Cục Gạch Store" 
                            style="height: 60px; width: auto; object-fit: contain; image-rendering: -webkit-optimize-contrast;">
                    </a>
                </div>
                <div class="col-lg-6 col-md-5 d-none d-md-block">
                    <form action="<?= BASE_URL ?>/products" method="GET" class="position-relative">
                        <input type="text" name="search" class="form-control search-box py-2 ps-4" placeholder="Bạn tìm gì hôm nay?">
                        <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y pe-3">
                            <i class="bi bi-search text-muted"></i>
                        </button>
                    </form>
                </div>
                <div class="col-lg-4 col-md-4 col-6 text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <?php if ($isLoggedIn): ?>
                            <div class="dropdown me-3">
                                <a class="text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle fs-5 me-1"></i> <span class="d-none d-lg-inline"><?= htmlspecialchars($userName) ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php if ($isAdmin): ?>
                                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/dashboard"><i class="bi bi-speedometer2 me-2"></i>Quản trị</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/profile"><i class="bi bi-person me-2"></i>Tài khoản</a></li>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/orders"><i class="bi bi-bag me-2"></i>Đơn hàng</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/auth/login" class="text-white text-decoration-none me-3">
                                <i class="bi bi-person fs-5 me-1"></i> <span class="d-none d-lg-inline">Đăng nhập</span>
                            </a>
                        <?php endif; ?>

                        <a href="<?= BASE_URL ?>/cart" class="text-white text-decoration-none position-relative">
                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="cart-count-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; <?= $cartCount > 0 ? '' : 'display: none;' ?>">
                                <?= $cartCount ?>
                            </span>
                            <span class="d-none d-lg-inline ms-1">Giỏ hàng</span>
                        </a>

                        <?php if (!$isLoggedIn): ?>
                            <a href="<?= BASE_URL ?>/orders/track-order" class="text-white text-decoration-none ms-3" title="Tra cứu đơn hàng">
                                <i class="bi bi-search fs-5"></i>
                                <span class="d-none d-lg-inline ms-1">Tra cứu</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg bg-dark py-0 d-none d-lg-block">
        <div class="container">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav w-100 justify-content-between">
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <li class="nav-item">
                                <a class="nav-link py-2" href="<?= BASE_URL ?>/products?category=<?= htmlspecialchars($category['slug']) ?>">
                                    <?php if ($category['slug'] === 'iphone'): ?>
                                        <i class="bi bi-apple me-1"></i>
                                    <?php else: ?>
                                        <i class="bi bi-phone me-1"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars(strtoupper($category['name'])) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <!-- Toast container for AJAX notifications -->
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i>
                        <span id="toastMessage">Thêm vào giỏ hàng thành công!</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <div class="container mt-3">
            <?php if (isset($_SESSION['flash'])): ?>
                <?php foreach ($_SESSION['flash'] as $type => $message): ?>
                    <?php 
                        $bootstrapType = $type === 'error' ? 'danger' : $type;
                        $bootstrapType = $type === 'success' ? 'success' : $bootstrapType;
                    ?>
                    <div class="alert alert-<?= $bootstrapType ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; ?>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['errors'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <?php foreach ($_SESSION['errors'] as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>
        </div>

        <?= $content ?? '' ?>
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <!-- Cột 1: Logo và thông tin công ty -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="mb-3">
                        <img src="<?= APP_URL ?>/images/logo.png" alt="Cục Gạch Store" style="height: 70px; width: auto;">
                    </div>
                    <p class="text-white-50 mb-2" style="font-size: 0.9rem;">
                        Cửa hàng điện thoại uy tín, chất lượng hàng đầu Việt Nam.
                    </p>
                    <p class="mb-1">
                        <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                        <span class="small text-white-50">Khu phố 6, P.Linh Trung, Tp.Thủ Đức, TP.HCM</span>
                    </p>
                    <p class="mb-1">
                        <i class="bi bi-envelope-fill text-warning me-2"></i>
                        <span class="small text-white-50">contact@cucgachstore.com</span>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-clock-fill text-warning me-2"></i>
                        <span class="small text-white-50">8:00 - 22:00 (Hàng ngày)</span>
                    </p>
                </div>

                <!-- Cột 2: Tổng đài hỗ trợ -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-warning text-uppercase" style="font-size: 0.9rem;">
                        <i class="bi bi-headset me-1"></i>Hỗ trợ
                    </h6>
                    <div class="small">
                        <p class="mb-2">
                            <i class="bi bi-telephone-fill text-success me-2"></i>
                            <strong class="text-white">1800.1060</strong>
                        </p>
                        <p class="text-white-50 mb-2" style="font-size: 0.8rem;">Gọi mua (7:30-22:00)</p>
                        
                        <p class="mb-2">
                            <i class="bi bi-shield-check text-info me-2"></i>
                            <strong class="text-white">1800.1064</strong>
                        </p>
                        <p class="text-white-50 mb-0" style="font-size: 0.8rem;">Bảo hành (8:00-21:00)</p>
                    </div>
                </div>

                <!-- Cột 3: Về công ty & Chính sách -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-warning text-uppercase" style="font-size: 0.9rem;">
                        <i class="bi bi-info-circle me-1"></i>Thông tin
                    </h6>
                    <div class="d-flex flex-column gap-2 small">
                        <a href="#" class="text-white-50 text-decoration-none hover-link">
                            <i class="bi bi-chevron-right text-warning me-1" style="font-size: 0.7rem;"></i>Giới thiệu công ty
                        </a>
                        <a href="#" class="text-white-50 text-decoration-none hover-link">
                            <i class="bi bi-chevron-right text-warning me-1" style="font-size: 0.7rem;"></i>Chính sách bảo hành
                        </a>
                        <a href="#" class="text-white-50 text-decoration-none hover-link">
                            <i class="bi bi-chevron-right text-warning me-1" style="font-size: 0.7rem;"></i>Chính sách đổi trả
                        </a>
                        <a href="#" class="text-white-50 text-decoration-none hover-link">
                            <i class="bi bi-chevron-right text-warning me-1" style="font-size: 0.7rem;"></i>Chính sách giao hàng
                        </a>
                        <a href="#" class="text-white-50 text-decoration-none hover-link">
                            <i class="bi bi-chevron-right text-warning me-1" style="font-size: 0.7rem;"></i>Chính sách bảo mật
                        </a>
                    </div>
                </div>

                <!-- Cột 4: Kết nối -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-warning text-uppercase" style="font-size: 0.9rem;">
                        <i class="bi bi-share me-1"></i>Kết nối
                    </h6>
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <a href="#" class="social-icon-sm" style="background: #1877f2; color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s;" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-icon-sm" style="background: #ff0000; color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s;" title="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="#" class="social-icon-sm" style="background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s;" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-icon-sm" style="background: #25d366; color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s;" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="#" class="social-icon-sm" style="background: #0088cc; color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: all 0.3s;" title="Telegram">
                            <i class="bi bi-telegram"></i>
                        </a>
                    </div>
                                        
                    <div class="mt-3">
                        <h6 class="fw-bold mb-2 text-white" style="font-size: 0.85rem;">Thanh toán</h6>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <div class="bg-white rounded p-1" style="width: 45px; height: 28px; display: flex; align-items: center; justify-content: center;" title="Visa">
                                <i class="bi bi-credit-card text-primary" style="font-size: 1.2rem;"></i>
                            </div>
                            <div class="bg-white rounded p-1" style="width: 45px; height: 28px; display: flex; align-items: center; justify-content: center;" title="MasterCard">
                                <i class="bi bi-credit-card-2-front text-warning" style="font-size: 1.2rem;"></i>
                            </div>
                            <div class="bg-white rounded p-1" style="width: 45px; height: 28px; display: flex; align-items: center; justify-content: center;" title="Momo">
                                <i class="bi bi-wallet2 text-danger" style="font-size: 1.2rem;"></i>
                            </div>
                            <div class="bg-white rounded p-1" style="width: 45px; height: 28px; display: flex; align-items: center; justify-content: center;" title="ZaloPay">
                                <i class="bi bi-wallet-fill text-info" style="font-size: 1.2rem;"></i>
                            </div>
                            <div class="bg-white rounded p-1" style="width: 45px; height: 28px; display: flex; align-items: center; justify-content: center;" title="ATM">
                                <i class="bi bi-bank text-success" style="font-size: 1.2rem;"></i>
                            </div>
                            <div class="bg-white rounded p-1" style="width: 45px; height: 28px; display: flex; align-items: center; justify-content: center;" title="COD">
                                <i class="bi bi-cash-coin text-secondary" style="font-size: 1.2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-3 border-secondary opacity-25">
            
            <!-- Copyright -->
            <div class="text-center">
                <p class="mb-0 small text-white-50">
                    &copy; <?= date('Y') ?> <strong class="text-warning">Cục Gạch Store</strong>. All rights reserved. | Made with <i class="bi bi-heart-fill text-danger"></i> by Group 11
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to Top Button -->
    <button id="scrollToTop" class="scroll-to-top" title="Lên đầu trang">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
