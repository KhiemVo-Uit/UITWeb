<?php ob_start(); ?>

<?php
// Rating helpers
$ratingStats = $ratingStats ?? ['average' => 0, 'total' => 0];
$ratingDistribution = $ratingDistribution ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$avgRating = (float)($ratingStats['average'] ?? 0);
$totalReviews = (int)($ratingStats['total'] ?? 0);
$avgFullStars = (int) floor($avgRating);
$avgHalfStar = ($avgRating - $avgFullStars) >= 0.5;
$avgEmptyStars = 5 - $avgFullStars - ($avgHalfStar ? 1 : 0);

$specifications = $specifications ?? [];
$canReview = $canReview ?? false;
$descriptions = $descriptions ?? [];

$hasOriginal = !empty($product['original_price']) && (float)$product['original_price'] > (float)$product['price'];
$price = (float)$product['price'];
$original = $hasOriginal ? (float)$product['original_price'] : 0;
$discountPercent = $hasOriginal && $original > 0 ? round((($original - $price) / $original) * 100) : 0;
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="bg-light py-2">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-primary">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/products" class="text-primary">Điện thoại</a></li>
            <?php if (!empty($category)): ?>
                <li class="breadcrumb-item">
                    <a href="<?= BASE_URL ?>/products?category=<?= urlencode($category['slug'] ?? '') ?>" class="text-primary">
                        <?= htmlspecialchars($category['name'] ?? 'Danh mục') ?>
                    </a>
                </li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </div>
</nav>

<div class="container py-4">
    <!-- Product Main Section -->
    <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="product-gallery">
                    <div class="position-relative">
                        <?php if (!empty($product['image_url'])): ?>
                            <img src="<?= htmlspecialchars(product_image_url($product['image_url'])) ?>" 
                                 class="img-fluid rounded-3 w-100" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 id="mainImage"
                                 style="max-height: 450px; object-fit: contain;">
                        <?php else: ?>
                            <div class="no-image-placeholder d-flex align-items-center justify-content-center bg-light rounded-3" style="height: 400px;">
                                <i class="bi bi-image text-muted" style="font-size: 5rem;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Badges -->
                        <div class="product-badges position-absolute top-0 start-0 p-3">
                            <?php if ((int)$product['stock'] < 10 && (int)$product['stock'] > 0): ?>
                                <span class="badge bg-warning text-dark mb-1 d-block">Sắp hết hàng</span>
                            <?php endif; ?>
                            <span class="badge bg-primary mb-1 d-block"><i class="bi bi-patch-check-fill"></i> Chính hãng</span>
                        </div>
                    </div>
                    
                    <!-- Thumbnail Gallery -->
                    <div class="d-flex gap-2 mt-3 justify-content-center">
                        <div class="border border-2 border-primary rounded p-1" style="width: 60px; cursor: pointer;">
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?= htmlspecialchars(product_image_url($product['image_url'])) ?>" class="img-fluid rounded" alt="thumb">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-7">
                <div class="product-info">
                    <h1 class="product-title h3 fw-bold mb-2 text-dark"><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <!-- Rating & SKU -->
                    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                        <div class="rating">
                            <?php for ($i = 0; $i < $avgFullStars; $i++): ?><i class="bi bi-star-fill text-warning"></i><?php endfor; ?>
                            <?php if ($avgHalfStar): ?><i class="bi bi-star-half text-warning"></i><?php endif; ?>
                            <?php for ($i = 0; $i < $avgEmptyStars; $i++): ?><i class="bi bi-star text-warning"></i><?php endfor; ?>
                            <span class="ms-1 text-muted small"><?= '(' . number_format($avgRating, 1) . ' - ' . $totalReviews . ' đánh giá)' ?></span>
                        </div>
                        <span class="text-muted">|</span>
                        <span class="text-muted small">SKU: <?= htmlspecialchars($product['sku'] ?? 'N/A') ?></span>
                        <span class="text-muted">|</span>
                        <?php if ((int)$product['stock'] > 0): ?>
                            <span class="text-success small"><i class="bi bi-check-circle-fill"></i> Còn hàng (<?= (int)$product['stock'] ?>)</span>
                        <?php else: ?>
                            <span class="text-danger small"><i class="bi bi-x-circle-fill"></i> Hết hàng</span>
                        <?php endif; ?>
                    </div>

                    <!-- Price Box -->
                    <div class="bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3 p-3 mb-4">
                        <div class="d-flex align-items-end gap-3 flex-wrap">
                            <span class="h2 fw-bold mb-0 text-danger">
                                <?= number_format($price, 0, ',', '.') ?>₫
                            </span>
                            <?php if ($hasOriginal): ?>
                                <span class="old-price text-muted text-decoration-line-through h5 mb-1">
                                    <?= number_format($original, 0, ',', '.') ?>₫
                                </span>
                                <span class="badge bg-danger fs-6">-<?= $discountPercent ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-2">
                            <small class="text-primary"><i class="bi bi-credit-card"></i> Trả góp 0% - Chỉ từ <?= number_format(($price / 12), 0, ',', '.') ?>₫/tháng</small>
                        </div>
                    </div>

                    <!-- Promotions -->
                    <div class="bg-primary bg-opacity-10 border border-primary rounded-3 p-3 mb-4">
                        <h6 class="text-primary mb-2"><i class="bi bi-gift-fill"></i> ƯU ĐÃI ĐẶC BIỆT</h6>
                        <ul class="list-unstyled mb-0 small">
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Giảm thêm <strong class="text-danger">500.000₫</strong> khi thanh toán Online</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Tặng gói bảo hành VIP 12 tháng trị giá 1.000.000₫</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i>Tặng ốp lưng chính hãng trị giá 300.000₫</li>
                            <li><i class="bi bi-check2 text-success me-2"></i>Thu cũ đổi mới - Trợ giá đến <strong class="text-danger">2.000.000₫</strong></li>
                        </ul>
                    </div>

                    <!-- Quantity & Buttons -->
                    <?php if ((int)$product['stock'] > 0): ?>
                        <div class="purchase-section">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <label class="fw-bold">Số lượng:</label>
                                <div class="quantity-selector d-flex align-items-center">
                                    <button class="btn btn-outline-secondary btn-sm px-3" type="button" onclick="changeQty(-1)">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" class="form-control text-center mx-1" id="quantity" 
                                        value="1" min="1" max="<?= (int)$product['stock'] ?>" style="width: 60px;">
                                    <button class="btn btn-outline-secondary btn-sm px-3" type="button" onclick="changeQty(1)">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex">
                                <button type="button" class="btn btn-danger btn-lg flex-grow-1 buy-now py-3" data-product-id="<?= (int)$product['id'] ?>">
                                    <i class="bi bi-lightning-fill"></i> MUA NGAY
                                    <small class="d-block fw-normal">Giao hàng miễn phí hoặc nhận tại shop</small>
                                </button>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex mt-2">
                                <button type="button" class="btn btn-primary flex-grow-1 add-to-cart-detail" data-product-id="<?= (int)$product['id'] ?>">
                                    <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                </button>
                                <button type="button" class="btn btn-outline-secondary flex-grow-1">
                                    <i class="bi bi-credit-card"></i> Trả góp 0%
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                            <div>
                                <strong>Sản phẩm tạm hết hàng</strong>
                                <p class="mb-0 small">Vui lòng quay lại sau hoặc liên hệ để được tư vấn.</p>
                            </div>
                        </div>
                        <button class="btn btn-primary w-100" type="button" disabled>
                            <i class="bi bi-bell"></i> Thông báo khi có hàng
                        </button>
                    <?php endif; ?>

                    <!-- Store Info -->
                    <div class="store-info mt-4 pt-3 border-top">
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <i class="bi bi-shield-check text-primary fs-4"></i>
                                <small class="d-block text-muted">Bảo hành 12 tháng</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-truck text-success fs-4"></i>
                                <small class="d-block text-muted">Giao hàng toàn quốc</small>
                            </div>
                            <div class="col-4">
                                <i class="bi bi-arrow-repeat text-info fs-4"></i>
                                <small class="d-block text-muted">Đổi trả 7 ngày</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Tabs Section - Thông số, Mô tả, Đánh giá -->
<?php
// Chuẩn hoá thông số kỹ thuật theo dạng nhóm (giống UITWeb-main1):
// - Nếu $specifications là mảng có key dạng nhóm => dùng trực tiếp
// - Nếu $specifications là danh sách label/value => gom vào 1 nhóm
$specGroupData = [];
$specGroups = [];

if (!empty($specifications) && is_array($specifications)) {
    $isAssoc = array_keys($specifications) !== range(0, count($specifications) - 1);

    if ($isAssoc) {
        $specGroupData = $specifications;
    } else {
        $tmp = [];
        foreach ($specifications as $spec) {
            if (!is_array($spec)) continue;
            $label = $spec['label'] ?? ($spec['name'] ?? '');
            $value = $spec['value'] ?? ($spec['content'] ?? '');
            $label = trim((string)$label);
            $value = trim((string)$value);
            if ($label === '' && $value === '') continue;
            $tmp[] = ['name' => $label, 'value' => $value];
        }
        $specGroupData = !empty($tmp) ? ['Thông số kỹ thuật' => $tmp] : [];
    }

    $specGroups = !empty($specGroupData) ? array_keys($specGroupData) : [];
}

$halfCount  = (int)ceil(count($specGroups) / 2);
$leftGroups = array_slice($specGroups, 0, $halfCount);
$rightGroups = array_slice($specGroups, $halfCount);

// Chuẩn hoá mô tả:
// - Nếu $descriptions là list các block (có content/image_url/image_position) => hiển thị dạng block
// - Nếu $descriptions là list chuỗi => hiển thị dạng bullet
$isDescBlocks = false;
$descBlocks = [];
$descLines = [];

if (!empty($descriptions) && is_array($descriptions)) {
    $first = reset($descriptions);
    if (is_array($first) && (isset($first['content']) || isset($first['image_url']) || isset($first['image_position']))) {
        $isDescBlocks = true;
        $descBlocks = $descriptions;
    } else {
        $descLines = $descriptions;
    }
}
?>

<div class="bg-white rounded-3 shadow-sm mb-4 overflow-hidden">
    <ul class="nav nav-pills nav-fill bg-light border-bottom" id="productTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-0 py-3 fw-semibold" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab" aria-controls="specs" aria-selected="true">
                <i class="bi bi-sliders me-2"></i>Thông số kỹ thuật
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-0 py-3 fw-semibold" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab" aria-controls="desc" aria-selected="false">
                <i class="bi bi-card-text me-2"></i>Mô tả sản phẩm
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-0 py-3 fw-semibold" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">
                <i class="bi bi-star me-2"></i>Đánh giá (<?= $totalReviews ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content p-4" id="productTabContent">
        <!-- Specifications Tab -->
        <div class="tab-pane fade show active" id="specs" role="tabpanel" aria-labelledby="specs-tab" tabindex="0">
            <?php if (!empty($specGroups)): ?>
                <div class="specs-table">
                    <div class="row">
                        <div class="col-lg-6">
                            <?php foreach ($leftGroups as $group): ?>
                                <div class="mb-4">
                                    <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom border-primary border-opacity-25">
                                        <i class="bi bi-caret-right-fill me-1"></i><?= htmlspecialchars((string)$group) ?>
                                    </h6>
                                    <table class="table table-sm table-striped mb-0">
                                        <tbody>
                                        <?php foreach (($specGroupData[$group] ?? []) as $spec): ?>
                                            <?php
                                            $name = is_array($spec) ? ($spec['name'] ?? ($spec['label'] ?? '')) : '';
                                            $val  = is_array($spec) ? ($spec['value'] ?? ($spec['content'] ?? '')) : '';
                                            if (trim((string)$name) === '' && trim((string)$val) === '') continue;
                                            ?>
                                            <tr>
                                                <td class="text-muted py-2" style="width: 45%;"><?= htmlspecialchars((string)$name) ?></td>
                                                <td class="fw-medium py-2"><?= htmlspecialchars((string)$val) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="col-lg-6">
                            <?php foreach ($rightGroups as $group): ?>
                                <div class="mb-4">
                                    <h6 class="fw-bold text-primary mb-3 pb-2 border-bottom border-primary border-opacity-25">
                                        <i class="bi bi-caret-right-fill me-1"></i><?= htmlspecialchars((string)$group) ?>
                                    </h6>
                                    <table class="table table-sm table-striped mb-0">
                                        <tbody>
                                        <?php foreach (($specGroupData[$group] ?? []) as $spec): ?>
                                            <?php
                                            $name = is_array($spec) ? ($spec['name'] ?? ($spec['label'] ?? '')) : '';
                                            $val  = is_array($spec) ? ($spec['value'] ?? ($spec['content'] ?? '')) : '';
                                            if (trim((string)$name) === '' && trim((string)$val) === '') continue;
                                            ?>
                                            <tr>
                                                <td class="text-muted py-2" style="width: 45%;"><?= htmlspecialchars((string)$name) ?></td>
                                                <td class="fw-medium py-2"><?= htmlspecialchars((string)$val) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-0">Chưa có thông số kỹ thuật cho sản phẩm này.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Description Tab -->
        <div class="tab-pane fade" id="desc" role="tabpanel" aria-labelledby="desc-tab" tabindex="0">
            <?php if (!empty($product['description'])): ?>
                <div class="mb-4">
                    <h5 class="fw-bold mb-2">Giới thiệu</h5>
                    <div class="text-secondary"><?= nl2br(htmlspecialchars((string)$product['description'])) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($isDescBlocks && !empty($descBlocks)): ?>
                <div class="product-description-blocks">
                    <?php foreach ($descBlocks as $index => $desc): ?>
                        <?php
                        if (!is_array($desc)) continue;
                        $title = (string)($desc['title'] ?? '');
                        $contentText = (string)($desc['content'] ?? '');
                        $img = (string)($desc['image_url'] ?? '');
                        $pos = (string)($desc['image_position'] ?? 'top');
                        ?>
                        <div class="desc-block mb-5 <?= $index > 0 ? 'pt-4 border-top' : '' ?>">
                            <?php if ($pos === 'top' && $img !== ''): ?>
                                <div class="text-center mb-4">
                                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" class="img-fluid rounded-3 shadow-sm" style="max-height: 400px;">
                                </div>
                                <?php if ($title !== ''): ?><h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($title) ?></h4><?php endif; ?>
                                <div class="desc-content text-muted"><?= nl2br(htmlspecialchars($contentText)) ?></div>

                            <?php elseif ($pos === 'left' && $img !== ''): ?>
                                <div class="row align-items-center">
                                    <div class="col-lg-5 mb-3 mb-lg-0">
                                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" class="img-fluid rounded-3 shadow-sm">
                                    </div>
                                    <div class="col-lg-7">
                                        <?php if ($title !== ''): ?><h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($title) ?></h4><?php endif; ?>
                                        <div class="desc-content text-muted"><?= nl2br(htmlspecialchars($contentText)) ?></div>
                                    </div>
                                </div>

                            <?php elseif ($pos === 'right' && $img !== ''): ?>
                                <div class="row align-items-center">
                                    <div class="col-lg-7 order-2 order-lg-1">
                                        <?php if ($title !== ''): ?><h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($title) ?></h4><?php endif; ?>
                                        <div class="desc-content text-muted"><?= nl2br(htmlspecialchars($contentText)) ?></div>
                                    </div>
                                    <div class="col-lg-5 mb-3 mb-lg-0 order-1 order-lg-2">
                                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" class="img-fluid rounded-3 shadow-sm">
                                    </div>
                                </div>

                            <?php elseif ($pos === 'bottom' && $img !== ''): ?>
                                <?php if ($title !== ''): ?><h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($title) ?></h4><?php endif; ?>
                                <div class="desc-content text-muted mb-4"><?= nl2br(htmlspecialchars($contentText)) ?></div>
                                <div class="text-center">
                                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($title) ?>" class="img-fluid rounded-3 shadow-sm" style="max-height: 400px;">
                                </div>

                            <?php else: ?>
                                <?php if ($title !== ''): ?><h4 class="fw-bold text-primary mb-3"><?= htmlspecialchars($title) ?></h4><?php endif; ?>
                                <div class="desc-content text-muted"><?= nl2br(htmlspecialchars($contentText)) ?></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php elseif (!empty($descLines)): ?>
                <h5 class="fw-bold mb-2">Điểm nổi bật</h5>
                <ul class="mb-0">
                    <?php foreach ($descLines as $line): ?>
                        <?php if (trim((string)$line) === '') continue; ?>
                        <li><?= htmlspecialchars((string)$line) ?></li>
                    <?php endforeach; ?>
                </ul>

            <?php elseif (empty($product['description'])): ?>
                <div class="text-center py-5">
                    <i class="bi bi-card-text text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-0">Chưa có mô tả cho sản phẩm này.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Reviews -->
<div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                <!-- Rating overview -->
                <div class="row g-3 align-items-center mb-4">
                    <div class="col-md-4 text-center">
                        <div class="display-5 fw-bold text-warning mb-1"><?= number_format($avgRating, 1) ?></div>
                        <div class="mb-1">
                            <?php for ($i = 0; $i < $avgFullStars; $i++): ?><i class="bi bi-star-fill text-warning fs-5"></i><?php endfor; ?>
                            <?php if ($avgHalfStar): ?><i class="bi bi-star-half text-warning fs-5"></i><?php endif; ?>
                            <?php for ($i = 0; $i < $avgEmptyStars; $i++): ?><i class="bi bi-star text-warning fs-5"></i><?php endfor; ?>
                        </div>
                        <small class="text-muted"><?= $totalReviews ?> đánh giá</small>
                    </div>
                    <div class="col-md-8">
                        <?php for ($star = 5; $star >= 1; $star--):
                            $count = (int)($ratingDistribution[$star] ?? 0);
                            $percent = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                        ?>
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-2" style="width: 70px;"><?= $star ?> <i class="bi bi-star-fill text-warning small"></i></span>
                                <div class="progress flex-grow-1" style="height: 10px;">
                                    <div class="progress-bar bg-warning" style="width: <?= $percent ?>%"></div>
                                </div>
                                <span class="ms-2 text-muted" style="width: 40px;"><?= $count ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Reviews list -->
                <div class="review-list mb-4">
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <div>
                                        <strong><?= htmlspecialchars($review['fullname'] ?? 'Người dùng') ?></strong>
                                        <span class="badge bg-success ms-2"><i class="bi bi-patch-check"></i> Đã xác thực</span>
                                    </div>
                                    <small class="text-muted"><?= !empty($review['created_at']) ? date('d/m/Y H:i', strtotime($review['created_at'])) : '' ?></small>
                                </div>
                                <div class="mb-2">
                                    <?php for ($i = 0; $i < (int)($review['rating'] ?? 0); $i++): ?><i class="bi bi-star-fill text-warning"></i><?php endfor; ?>
                                    <?php for ($i = (int)($review['rating'] ?? 0); $i < 5; $i++): ?><i class="bi bi-star text-warning"></i><?php endfor; ?>
                                </div>
                                <?php if (!empty($review['title'])): ?>
                                    <div class="fw-semibold mb-1"><?= htmlspecialchars($review['title']) ?></div>
                                <?php endif; ?>
                                <div class="text-secondary"><?= nl2br(htmlspecialchars($review['comment'] ?? '')) ?></div>

                                <?php if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)($review['user_id'] ?? 0)): ?>
                                    <div class="mt-2">
                                        <form method="POST" action="<?= BASE_URL ?>/reviews/delete/<?= (int)$review['id'] ?>" class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
                                            <?= \Core\Csrf::field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-3 text-muted">
                            <i class="bi bi-chat-square-text" style="font-size: 2rem;"></i>
                            <div class="mt-2">Chưa có đánh giá nào cho sản phẩm này.</div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Write review -->
                <div class="write-review pt-3 border-top">
                    <h6 class="fw-bold mb-3"><i class="bi bi-pencil-square me-2"></i>Viết đánh giá của bạn</h6>

                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <div class="alert alert-light border mb-0">
                            <i class="bi bi-info-circle text-primary me-1"></i>
                            Bạn cần <a href="<?= BASE_URL ?>/auth/login" class="text-primary fw-bold">đăng nhập</a> để có thể đánh giá sản phẩm.
                        </div>
                    <?php elseif (!empty($userReview)): ?>
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle me-1"></i>
                            Bạn đã đánh giá sản phẩm này (<?= (int)($userReview['rating'] ?? 0) ?> sao). Cảm ơn bạn!
                        </div>
                    <?php elseif (!$canReview): ?>
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-shield-lock me-1"></i>
                            Bạn chỉ có thể đánh giá sau khi <strong>đã mua và thanh toán</strong> sản phẩm này.
                        </div>
                    <?php else: ?>
                        <form action="<?= BASE_URL ?>/reviews/store" method="POST">
                            <?= \Core\Csrf::field() ?>
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Đánh giá của bạn <span class="text-danger">*</span></label>
                                <div class="star-rating-input">
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" <?= $i == 5 ? 'checked' : '' ?>>
                                        <label for="star<?= $i ?>" title="<?= $i ?> sao"><i class="bi bi-star-fill"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tiêu đề</label>
                                <input type="text" class="form-control" name="title" maxlength="200" placeholder="Tóm tắt đánh giá của bạn">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nhận xét <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="comment" rows="4" required
                                          placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send me-1"></i> Gửi đánh giá
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="<?= BASE_URL ?>/products" class="btn btn-outline-secondary">&larr; Quay lại danh sách sản phẩm</a>
    </div>
</div>

<style>
.star-rating-input {
    display: inline-flex;
    flex-direction: row-reverse;
    gap: 6px;
}
.star-rating-input input { display:none; }
.star-rating-input label {
    cursor: pointer;
    font-size: 1.4rem;
    color: #e0e0e0;
}
.star-rating-input input:checked ~ label,
.star-rating-input label:hover,
.star-rating-input label:hover ~ label {
    color: #ffc107;
}
</style>

<script>
function changeQty(delta) {
    const input = document.getElementById('quantity');
    if (!input) return;
    const min = parseInt(input.min || '1', 10);
    const max = parseInt(input.max || '9999', 10);
    let val = parseInt(input.value || '1', 10);
    val += delta;
    if (val < min) val = min;
    if (val > max) val = max;
    input.value = val;
}
</script>

<?php
$content = ob_get_clean();
$title = htmlspecialchars($product['name']) . ' - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>
