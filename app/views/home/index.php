<?php
ob_start();
?>

<div class="container mt-4">
    <div class="row g-3">
        <!-- Main Slider -->
        <div class="col-lg-8">
            <div id="mainCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel">
                <?php
                // Nếu Admin chưa cấu hình banner thì fallback về hình mẫu để trang chủ không bị trống
                if (empty($mainBanners)) {
                    $mainBanners = [
                        ['image_url' => 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/H1_1440x242_9f7fd6da3d.png', 'link_url' => '', 'title' => 'Banner 1'],
                        ['image_url' => 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/H1_1440x242_4fe55c8c4f.png', 'link_url' => '', 'title' => 'Banner 2'],
                        ['image_url' => 'https://cdn2.fptshop.com.vn/unsafe/1920x0/filters:format(webp):quality(75)/H1_1440x242_e83181dba4.png', 'link_url' => '', 'title' => 'Banner 3'],
                    ];
                }
                $mainBanners = array_values($mainBanners);
                ?>

                <div class="carousel-indicators">
                    <?php foreach ($mainBanners as $idx => $b): ?>
                        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="<?= $idx ?>"
                            class="<?= $idx === 0 ? 'active' : '' ?>"></button>
                    <?php endforeach; ?>
                </div>

                <div class="carousel-inner">
                    <?php foreach ($mainBanners as $idx => $b): ?>
                        <?php
                        $img = (string) ($b['image_url'] ?? '');
                        $href = trim((string) ($b['link_url'] ?? ''));
                        $alt = trim((string) ($b['title'] ?? 'Banner'));
                        ?>
                        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                            <div class="banner-wrapper position-relative">
                                <img src="<?= htmlspecialchars(banner_image_url($img)) ?>" class="d-block w-100"
                                    style="height:242px;object-fit:cover;" alt="<?= htmlspecialchars($alt) ?>">
                                <div class="banner-overlay">
                                    <?php if ($href !== ''): ?>
                                        <a href="<?= htmlspecialchars($href) ?>" class="btn btn-primary btn-banner-view">
                                            <i class="bi bi-arrow-right-circle"></i> Xem chi tiết
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= BASE_URL ?>/products" class="btn btn-primary btn-banner-view">
                                            <i class="bi bi-bag-check"></i> Mua ngay
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev"
                    style="width: 40px; height: 40px; background: rgba(255,255,255,0.9); border-radius: 50%; top: 50%; transform: translateY(-50%); left: 10px; opacity: 1;">
                    <i class="bi bi-chevron-left text-dark fs-5"></i>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next"
                    style="width: 40px; height: 40px; background: rgba(255,255,255,0.9); border-radius: 50%; top: 50%; transform: translateY(-50%); right: 10px; opacity: 1;">
                    <i class="bi bi-chevron-right text-dark fs-5"></i>
                </button>
            </div>
        </div>
        <!-- Side Banners -->
        <div class="col-lg-4 d-none d-lg-block">
            <div class="row g-3">
                <?php
                if (empty($sideBanners)) {
                    $sideBanners = [
                        ['image_url' => 'https://cdnv2.tgdd.vn/mwg-static/tgdd/Banner/74/22/74228274a53553f3d5607795ed32b019.png', 'link_url' => '', 'title' => 'Side 1'],
                        ['image_url' => 'https://cdnv2.tgdd.vn/mwg-static/tgdd/Banner/05/f1/05f12c8aca8a859ace2dca446dd36cbe.png', 'link_url' => '', 'title' => 'Side 2'],
                    ];
                }
                $sideBanners = array_values(array_slice($sideBanners, 0, 2));
                ?>
                <?php foreach ($sideBanners as $idx => $b): ?>
                    <?php
                    $img = (string) ($b['image_url'] ?? '');
                    $href = trim((string) ($b['link_url'] ?? ''));
                    $alt = trim((string) ($b['title'] ?? ('Side ' . ($idx + 1))));
                    ?>
                    <div class="col-12">
                        <div class="banner-wrapper position-relative rounded-3 overflow-hidden shadow-sm">
                            <img src="<?= htmlspecialchars(banner_image_url($img)) ?>" class="img-fluid w-100"
                                style="height: 117px; object-fit: cover;" alt="<?= htmlspecialchars($alt) ?>">
                            <div class="banner-overlay">
                                <?php if ($href !== ''): ?>
                                    <a href="<?= htmlspecialchars($href) ?>" class="btn btn-primary btn-sm btn-banner-view">
                                        <i class="bi bi-arrow-right-circle"></i> Xem ngay
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/products" class="btn btn-primary btn-sm btn-banner-view">
                                        <i class="bi bi-bag-check"></i> Mua ngay
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Flash Sale Section -->
    <div class="mt-5 shadow-sm rounded-3 overflow-hidden">
        <div class="flash-sale-header d-flex align-items-center justify-content-between">
            <h4 class="mb-0 fw-bold"><i class="bi bi-lightning-fill"></i> FLASH SALE ONLINE</h4>
            <div class="d-flex align-items-center" id="flashSaleCountdown"
                data-end-ts-ms="<?= (int) ($flashSaleEndTsMs ?? 0) ?>"
                data-server-now-ts-ms="<?= (int) ($flashSaleServerNowTsMs ?? 0) ?>">
                <span class="me-2 small">Kết thúc trong:</span>
                <span class="badge bg-dark p-2" id="fsHours">00</span> :
                <span class="badge bg-dark p-2 mx-1" id="fsMinutes">00</span> :
                <span class="badge bg-dark p-2" id="fsSeconds">00</span>
            </div>
        </div>
        <div class="bg-white p-4">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                <?php if (!empty($flashSaleProducts)): ?>
                    <?php foreach ($flashSaleProducts as $product): ?>
                        <div class="col">
                            <div class="card h-100 product-card">
                                <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="text-decoration-none">
                                    <div class="product-img-wrapper">
                                        <?php
                                        $discountPercent = null;
                                        if (isset($product['original_price']) && $product['original_price'] > $product['price']) {
                                            $discountPercent = (int) round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
                                        }
                                        ?>
                                        <?php if ($discountPercent !== null): ?>
                                            <span class="badge-promo">Giảm <?= $discountPercent ?>%</span>
                                        <?php endif; ?>
                                        <span class="badge-installment">Góp 0%</span>
                                        <?php if (!empty($product['image_url'])): ?>
                                            <img src="<?= htmlspecialchars(product_image_url($product['image_url'])) ?>"
                                                class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                                        <?php else: ?>
                                            <div class="h-100 d-flex align-items-center justify-content-center bg-light rounded"
                                                style="height: 180px;">
                                                <i class="bi bi-image fs-1 text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                                <div class="card-body p-3">
                                    <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>"
                                        class="text-decoration-none text-dark">
                                        <h6 class="card-title mb-1 text-truncate-2 fw-bold"
                                            style="font-size: 0.9rem; height: 2.4rem; overflow: hidden;">
                                            <?= htmlspecialchars($product['name']) ?>
                                        </h6>
                                    </a>
                                    <?php if (!empty($product['screen_info'])): ?>
                                        <p class="text-muted small mb-2" style="font-size: 0.8rem;">
                                            <?= htmlspecialchars($product['screen_info']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (!empty($product['screen_specs']) && is_array($product['screen_specs'])): ?>
                                        <div class="d-flex gap-2 mb-2">
                                            <?php if (!empty($product['screen_specs']['resolution'])): ?>
                                                <span class="badge bg-light text-secondary" style="font-size: 0.65rem; padding: 0.25rem 0.5rem; border: 1px solid #dee2e6;">
                                                    <?= htmlspecialchars($product['screen_specs']['resolution']) ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if (!empty($product['screen_specs']['size'])): ?>
                                                <span class="badge bg-light text-secondary" style="font-size: 0.65rem; padding: 0.25rem 0.5rem; border: 1px solid #dee2e6;">
                                                    <?= htmlspecialchars($product['screen_specs']['size']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="mb-2">
                                        <span
                                            class="text-danger fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</span>
                                        <?php if (isset($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                            <small class="text-muted text-decoration-line-through d-block"
                                                style="font-size: 0.8rem;">
                                                <?= number_format($product['original_price'], 0, ',', '.') ?>₫
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                    <!-- <div class="d-flex align-items-center small text-warning mb-3">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                        <span class="text-muted ms-1">(45)</span>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            Hiện chưa có sản phẩm Flash Sale.
                            <br>
                            Bạn có thể vào <strong>Admin &rarr; Flash Sale</strong> để chọn sản phẩm hiển thị theo ngày,
                            hoặc vào <strong>Admin &rarr; Sản phẩm</strong> và đặt <strong>Giá gốc</strong> (original_price)
                            lớn hơn <strong>Giá bán</strong> (price) để hiển thị giảm giá.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="mt-5">
        <div class="section-title">
            <h2>Sản phẩm mới nhất</h2>
            <a href="<?= BASE_URL ?>/products" class="text-decoration-none small">Xem tất cả <i
                    class="bi bi-chevron-right"></i></a>
        </div>

        <!-- Products Grid -->
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-4 g-4">
            <?php if (!empty($products)): ?>
                <?php foreach (array_slice($products, 0, 8) as $product): ?>
                    <div class="col">
                        <div class="card h-100 product-card shadow-sm">
                            <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="text-decoration-none">
                                <div class="product-img-wrapper">
                                    <?php
                                    $newDiscountPercent = null;
                                    if (isset($product['original_price']) && $product['original_price'] > $product['price']) {
                                        $newDiscountPercent = (int) round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
                                    }
                                    ?>
                                    <?php if ($newDiscountPercent !== null): ?>
                                        <span class="badge-promo">Giảm <?= $newDiscountPercent ?>%</span>
                                    <?php endif; ?>
                                    <?php if ($product['stock'] < 5 && $product['stock'] > 0): ?>
                                        <span class="badge bg-warning position-absolute top-0 start-0 m-2"
                                            style="font-size: 0.6rem;">Sắp hết</span>
                                    <?php endif; ?>
                                    <?php if (!empty($product['image_url'])): ?>
                                        <img src="<?= htmlspecialchars(product_image_url($product['image_url'])) ?>"
                                            class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                                    <?php else: ?>
                                        <div class="h-100 d-flex align-items-center justify-content-center bg-light rounded"
                                            style="height: 180px;">
                                            <i class="bi bi-image fs-1 text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <div class="card-body p-3">
                                <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>"
                                    class="text-decoration-none text-dark">
                                    <h6 class="card-title mb-1 text-truncate fw-bold" style="font-size: 0.95rem;">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </h6>
                                </a>
                                <?php if (!empty($product['screen_info'])): ?>
                                    <p class="text-muted small mb-2" style="font-size: 0.8rem;">
                                        <?= htmlspecialchars($product['screen_info']) ?>
                                    </p>
                                <?php endif; ?>
                                <?php if (!empty($product['screen_specs']) && is_array($product['screen_specs'])): ?>
                                    <div class="d-flex gap-2 mb-2">
                                        <?php if (!empty($product['screen_specs']['resolution'])): ?>
                                            <span class="badge bg-light text-secondary" style="font-size: 0.65rem; padding: 0.25rem 0.5rem; border: 1px solid #dee2e6;">
                                                <?= htmlspecialchars($product['screen_specs']['resolution']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($product['screen_specs']['size'])): ?>
                                            <span class="badge bg-light text-secondary" style="font-size: 0.65rem; padding: 0.25rem 0.5rem; border: 1px solid #dee2e6;">
                                                <?= htmlspecialchars($product['screen_specs']['size']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="mb-2">
                                    <span
                                        class="text-danger fw-bold fs-5"><?= number_format($product['price'], 0, ',', '.') ?>₫</span>
                                    <?php if (isset($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                        <small class="text-muted text-decoration-line-through d-block" style="font-size: 0.85rem;">
                                            <?= number_format($product['original_price'], 0, ',', '.') ?>₫
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        (function () {
            const el = document.getElementById('flashSaleCountdown');
            if (!el) return;

            const endTs = parseInt(el.getAttribute('data-end-ts-ms') || '0', 10);
            const serverNowTs = parseInt(el.getAttribute('data-server-now-ts-ms') || '0', 10);
            if (!endTs || !serverNowTs) return;

            const hEl = document.getElementById('fsHours');
            const mEl = document.getElementById('fsMinutes');
            const sEl = document.getElementById('fsSeconds');
            if (!hEl || !mEl || !sEl) return;

            // Use server time to reduce client clock skew.
            const offset = serverNowTs - Date.now();

            const pad2 = (n) => String(Math.max(0, n)).padStart(2, '0');

            function tick() {
                const now = Date.now() + offset;
                let diff = endTs - now;
                if (diff < 0) diff = 0;

                const totalSeconds = Math.floor(diff / 1000);
                const hours = Math.floor(totalSeconds / 3600);
                const minutes = Math.floor((totalSeconds % 3600) / 60);
                const seconds = totalSeconds % 60;

                hEl.textContent = pad2(hours);
                mEl.textContent = pad2(minutes);
                sEl.textContent = pad2(seconds);
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>

    <!-- Why Choose Us -->
    <div class="mt-5 py-5 bg-white rounded-3 shadow-sm">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <i class="bi bi-truck fs-1 text-danger mb-3"></i>
                <h6 class="fw-bold">Giao hàng hỏa tốc</h6>
                <p class="text-muted small">Nhận hàng trong 2 giờ</p>
            </div>

            <!-- Feature 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-shield-check display-4 text-danger"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Bảo hành chính hãng</h6>
                    <p class="text-muted small mb-0">Lỗi là đổi mới</p>
                </div>
            </div>
            <div class="col-md-3">
                <i class="bi bi-arrow-repeat fs-1 text-danger mb-3"></i>
                <h6 class="fw-bold">Đổi trả dễ dàng</h6>
                <p class="text-muted small">Trong vòng 7 ngày</p>
            </div>

            <!-- Feature 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-headset display-4 text-danger"></i>
                    </div>
                    <h6 class="fw-bold mb-2">Hỗ trợ tận tâm</h6>
                    <p class="text-muted small mb-0">Phục vụ 24/7</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'UIT Mobile - Thế giới điện thoại';
require_once APP_PATH . '/views/layouts/main.php';
?>