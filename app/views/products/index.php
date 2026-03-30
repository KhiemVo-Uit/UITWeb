<?php ob_start(); ?>
<?php
// Read current filters from query
$viewMode = $_GET['view'] ?? 'grid';
$sort = $_GET['sort'] ?? '';
$search = $_GET['search'] ?? '';
$minPrice = $_GET['min_price'] ?? 0;
$maxPrice = $_GET['max_price'] ?? 50000000;
$inStock = $_GET['in_stock'] ?? '';
$selectedCategory = $_GET['category'] ?? '';

// Get all categories for sidebar filter
$allCategories = $categories ?? [];

/**
 * Build URL for /products while keeping current query params
 */
function buildProductsUrl(array $overrides = []): string
{
    $params = $_GET;
    foreach ($overrides as $k => $v) {
        if ($v === null || $v === '') unset($params[$k]);
        else $params[$k] = $v;
    }
    if (isset($overrides['sort']) || isset($overrides['search']) || isset($overrides['min_price']) || isset($overrides['max_price']) || isset($overrides['in_stock']) || isset($overrides['category'])) {
        unset($params['page']);
    }
    $qs = http_build_query($params);
    return BASE_URL . '/products' . ($qs ? ('?' . $qs) : '');
}
?>

<div class="bg-white">
    <div class="container-fluid py-3">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-danger text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-funnel-fill me-2"></i>Bộ lọc tìm kiếm</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="<?= BASE_URL ?>/products" id="filterForm">
                            <!-- Search -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">
                                    <i class="bi bi-search me-1"></i>Tìm kiếm
                                </label>
                                <input type="text" name="search" class="form-control" 
                                    placeholder="Nhập tên sản phẩm..." value="<?= htmlspecialchars($search) ?>">
                            </div>

                            <!-- Categories -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">
                                    <i class="bi bi-grid me-1"></i>Danh mục
                                </label>
                                <div class="list-group list-group-flush">
                                    <a href="<?= buildProductsUrl(['category' => null]) ?>" 
                                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= empty($selectedCategory) ? 'active' : '' ?>">
                                        Tất cả danh mục
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                    <?php foreach ($allCategories as $cat): ?>
                                        <a href="<?= buildProductsUrl(['category' => $cat['slug']]) ?>" 
                                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= $selectedCategory === $cat['slug'] ? 'active' : '' ?>">
                                            <?= htmlspecialchars($cat['name']) ?>
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Price Range Slider -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">
                                    <i class="bi bi-cash-stack me-1"></i>Khoảng giá
                                </label>
                                <div class="bg-light rounded p-4">
                                    <!-- Price Display -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted d-block">Giá từ</small>
                                                <span class="h5 text-danger fw-bold" id="minPriceDisplay"><?= number_format($minPrice, 0, ',', '.') ?>₫</span>
                                            </div>
                                            <i class="bi bi-arrow-right text-muted"></i>
                                            <div class="text-end">
                                                <small class="text-muted d-block">Giá đến</small>
                                                <span class="h5 text-danger fw-bold" id="maxPriceDisplay"><?= number_format($maxPrice, 0, ',', '.') ?>₫</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Slider -->
                                    <div class="price-slider-container mt-4 mb-4">
                                        <div class="price-slider-track"></div>
                                        <input type="range" id="minPriceRange"
                                            min="0" max="50000000" step="500000" 
                                            value="<?= (int)$minPrice ?>">
                                        <input type="range" id="maxPriceRange"
                                            min="0" max="50000000" step="500000" 
                                            value="<?= (int)$maxPrice ?>">
                                    </div>

                                    <!-- Input Fields -->
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" class="form-control form-control-sm text-center fw-bold" 
                                                id="minPriceInput" name="min_price" placeholder="Từ" 
                                                value="<?= (int)$minPrice ?>" min="0" max="50000000">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" class="form-control form-control-sm text-center fw-bold" 
                                                id="maxPriceInput" name="max_price" placeholder="Đến" 
                                                value="<?= (int)$maxPrice ?>" min="0" max="50000000">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Quick price buttons -->
                                <div class="d-grid gap-2 mt-3">
                                    <small class="text-muted text-center">Chọn nhanh:</small>
                                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm px-2 quick-price" data-min="0" data-max="5000000">
                                            <i class="bi bi-lightning-charge me-1"></i>Dưới 5tr
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm px-2 quick-price" data-min="5000000" data-max="10000000">
                                            <i class="bi bi-lightning-charge me-1"></i>5-10tr
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm px-2 quick-price" data-min="10000000" data-max="20000000">
                                            <i class="bi bi-lightning-charge me-1"></i>10-20tr
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm px-2 quick-price" data-min="20000000" data-max="50000000">
                                            <i class="bi bi-lightning-charge me-1"></i>Trên 20tr
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Stock Filter -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">
                                    <i class="bi bi-box-seam me-1"></i>Tình trạng
                                </label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="in_stock" value="1" 
                                        id="inStockCheck" <?= $inStock ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="inStockCheck">
                                        Chỉ hiện sản phẩm còn hàng
                                    </label>
                                </div>
                            </div>

                            <!-- Hidden fields -->
                            <?php if (!empty($sort)): ?>
                                <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
                            <?php endif; ?>
                            <?php if (!empty($selectedCategory)): ?>
                                <input type="hidden" name="category" value="<?= htmlspecialchars($selectedCategory) ?>">
                            <?php endif; ?>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-search me-1"></i>Áp dụng bộ lọc
                                </button>
                                <a href="<?= BASE_URL ?>/products" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Xóa bộ lọc
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Products Area -->
            <div class="col-lg-9 col-md-8">
                <!-- Header & Sort -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <h4 class="mb-1 text-danger fw-bold">
                                    <i class="bi bi-phone me-2"></i><?= htmlspecialchars($categoryName ?? 'Tất cả sản phẩm') ?>
                                </h4>
                                <small class="text-muted">
                                    <?php if (isset($totalItems)): ?>
                                        Tìm thấy <strong class="text-danger"><?= (int)$totalItems ?></strong> sản phẩm
                                    <?php endif; ?>
                                </small>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-md-end gap-2 flex-wrap">
                                    <!-- Sort Options -->
                                    <span class="text-muted small">Sắp xếp:</span>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= buildProductsUrl(['sort' => null]) ?>" 
                                           class="btn <?= empty($sort) ? 'btn-danger' : 'btn-outline-secondary' ?>">
                                            Phổ biến
                                        </a>
                                        <a href="<?= buildProductsUrl(['sort' => 'newest']) ?>" 
                                           class="btn <?= $sort === 'newest' ? 'btn-danger' : 'btn-outline-secondary' ?>">
                                            Mới nhất
                                        </a>
                                        <a href="<?= buildProductsUrl(['sort' => 'price_asc']) ?>" 
                                           class="btn <?= $sort === 'price_asc' ? 'btn-danger' : 'btn-outline-secondary' ?>">
                                            Giá <i class="bi bi-arrow-up"></i>
                                        </a>
                                        <a href="<?= buildProductsUrl(['sort' => 'price_desc']) ?>" 
                                           class="btn <?= $sort === 'price_desc' ? 'btn-danger' : 'btn-outline-secondary' ?>">
                                            Giá <i class="bi bi-arrow-down"></i>
                                        </a>
                                    </div>
                                    <!-- View Toggle -->
                                    <div class="btn-group btn-group-sm ms-2" role="group">
                                        <button id="btnViewGrid" class="btn <?= $viewMode !== 'list' ? 'btn-danger' : 'btn-outline-secondary' ?>" type="button">
                                            <i class="bi bi-grid-3x3-gap-fill"></i>
                                        </button>
                                        <button id="btnViewList" class="btn <?= $viewMode === 'list' ? 'btn-danger' : 'btn-outline-secondary' ?>" type="button">
                                            <i class="bi bi-list-ul"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($products)): ?>
                    <!-- Products Grid View -->
                    <div id="productsGrid" class="row row-cols-2 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-3 <?= $viewMode === 'list' ? 'd-none' : '' ?>">
                        <?php foreach ($products as $product): ?>
                            <?php
                            $hasDiscount = isset($product['original_price']) && $product['original_price'] > $product['price'];
                            $discountPercent = $hasDiscount ? round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) : 0;
                            $ratingVal = (float)($product['rating_avg'] ?? ($product['rating'] ?? 0));
                            $ratingCount = (int)($product['rating_count'] ?? 0);
                            ?>
                            <div class="col">
                                <div class="card h-100 border-0 shadow-sm product-card position-relative">
                                    <!-- Discount Badge -->
                                    <?php if ($hasDiscount): ?>
                                        <span class="position-absolute top-0 start-0 badge bg-danger m-2 z-1">
                                            -<?= $discountPercent ?>%
                                        </span>
                                    <?php endif; ?>
                                    
                                    <!-- Stock Badge -->
                                    <?php if ((int)$product['stock'] == 0): ?>
                                        <span class="position-absolute top-0 end-0 badge bg-secondary m-2 z-1">Hết hàng</span>
                                    <?php elseif ((int)$product['stock'] < 5): ?>
                                        <span class="position-absolute top-0 end-0 badge bg-warning text-dark m-2 z-1">Sắp hết</span>
                                    <?php endif; ?>

                                    <!-- Product Image -->
                                    <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="text-decoration-none">
                                        <div class="bg-light text-center p-3" style="height: 200px;">
                                            <?php if (!empty($product['image_url'])): ?>
                                                <img src="<?= htmlspecialchars(product_image_url($product['image_url'])) ?>"
                                                    class="img-fluid h-100" style="object-fit: contain; max-height: 100%;"
                                                    alt="<?= htmlspecialchars($product['name']) ?>">
                                            <?php else: ?>
                                                <div class="h-100 d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </a>

                                    <!-- Product Info -->
                                    <div class="card-body p-3">
                                        <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="text-decoration-none">
                                            <h6 class="card-title text-dark mb-2 fw-semibold" 
                                                style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 48px;">
                                                <?= htmlspecialchars($product['name']) ?>
                                            </h6>
                                        </a>

                                        <!-- Rating -->
                                        <div class="mb-2">
                                            <span class="text-warning">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <?php if ($i <= floor($ratingVal)): ?>
                                                        <i class="bi bi-star-fill small"></i>
                                                    <?php elseif ($i - $ratingVal < 1 && $i - $ratingVal > 0): ?>
                                                        <i class="bi bi-star-half small"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-star small"></i>
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                            </span>
                                            <small class="text-muted">(<?= $ratingCount ?>)</small>
                                        </div>

                                        <!-- Price -->
                                        <div class="mb-2">
                                            <span class="text-danger fw-bold fs-5">
                                                <?= number_format($product['price'], 0, ',', '.') ?>₫
                                            </span>
                                            <?php if ($hasDiscount): ?>
                                                <br>
                                                <small class="text-muted text-decoration-line-through">
                                                    <?= number_format($product['original_price'], 0, ',', '.') ?>₫
                                                </small>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Promo Tags -->
                                        <div class="d-flex flex-wrap gap-1 mb-2">
                                            <span class="badge bg-light text-danger border border-danger" style="font-size: 0.7rem;">Freeship</span>
                                            <?php if ($hasDiscount): ?>
                                                <span class="badge bg-light text-success border border-success" style="font-size: 0.7rem;">Giảm giá</span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Add to Cart Button -->
                                        <?php if ((int)$product['stock'] > 0): ?>
                                            <button class="btn btn-danger btn-sm w-100 add-to-cart" data-product-id="<?= $product['id'] ?>">
                                                <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                                <i class="bi bi-x-circle me-1"></i>Hết hàng
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Products List View -->
                    <div id="productsList" class="<?= $viewMode === 'list' ? '' : 'd-none' ?>">
                        <?php foreach ($products as $product): ?>
                            <?php
                            $hasDiscount = isset($product['original_price']) && $product['original_price'] > $product['price'];
                            $discountPercent = $hasDiscount ? round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) : 0;
                            $ratingVal = (float)($product['rating_avg'] ?? ($product['rating'] ?? 0));
                            $ratingCount = (int)($product['rating_count'] ?? 0);
                            ?>
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="row g-0">
                                    <div class="col-4 col-md-3 position-relative">
                                        <?php if ($hasDiscount): ?>
                                            <span class="position-absolute top-0 start-0 badge bg-danger m-2 z-1">-<?= $discountPercent ?>%</span>
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="text-decoration-none">
                                            <div class="bg-light text-center p-3 h-100 d-flex align-items-center justify-content-center" style="min-height: 180px;">
                                                <?php if (!empty($product['image_url'])): ?>
                                                    <img src="<?= htmlspecialchars(product_image_url($product['image_url'])) ?>"
                                                        class="img-fluid" style="max-height: 150px; object-fit: contain;"
                                                        alt="<?= htmlspecialchars($product['name']) ?>">
                                                <?php else: ?>
                                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-8 col-md-9">
                                        <div class="card-body h-100 d-flex flex-column">
                                            <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="text-decoration-none">
                                                <h5 class="card-title text-dark fw-bold mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                                            </a>
                                            
                                            <!-- Rating -->
                                            <div class="mb-2">
                                                <span class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <?php if ($i <= floor($ratingVal)): ?>
                                                            <i class="bi bi-star-fill"></i>
                                                        <?php elseif ($i - $ratingVal < 1 && $i - $ratingVal > 0): ?>
                                                            <i class="bi bi-star-half"></i>
                                                        <?php else: ?>
                                                            <i class="bi bi-star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                </span>
                                                <small class="text-muted ms-1">(<?= $ratingCount ?> đánh giá)</small>
                                                <?php if ((int)$product['stock'] > 0): ?>
                                                    <span class="badge bg-success ms-2">Còn hàng</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary ms-2">Hết hàng</span>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Price -->
                                            <div class="mb-2">
                                                <span class="text-danger fw-bold fs-4"><?= number_format($product['price'], 0, ',', '.') ?>₫</span>
                                                <?php if ($hasDiscount): ?>
                                                    <span class="text-muted text-decoration-line-through ms-2"><?= number_format($product['original_price'], 0, ',', '.') ?>₫</span>
                                                    <span class="badge bg-danger ms-1">-<?= $discountPercent ?>%</span>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Features -->
                                            <ul class="list-unstyled small text-muted mb-3">
                                                <li><i class="bi bi-check-circle text-success me-1"></i>Hàng chính hãng 100%</li>
                                                <li><i class="bi bi-check-circle text-success me-1"></i>Bảo hành 12 tháng</li>
                                                <li><i class="bi bi-check-circle text-success me-1"></i>Freeship toàn quốc</li>
                                            </ul>

                                            <!-- Actions -->
                                            <div class="mt-auto">
                                                <?php if ((int)$product['stock'] > 0): ?>
                                                    <button class="btn btn-danger add-to-cart" data-product-id="<?= $product['id'] ?>">
                                                        <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ hàng
                                                    </button>
                                                    <a href="<?= BASE_URL ?>/products/show/<?= $product['id'] ?>" class="btn btn-outline-danger ms-2">
                                                        <i class="bi bi-eye me-1"></i>Xem chi tiết
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn btn-secondary" disabled>
                                                        <i class="bi bi-x-circle me-1"></i>Hết hàng
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if (isset($totalPages) && $totalPages > 1): ?>
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($currentPage > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?= buildProductsUrl(['page' => $currentPage - 1]) ?>">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == 1 || $i == $totalPages || abs($i - $currentPage) <= 2): ?>
                                        <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                                            <a class="page-link <?= ($i == $currentPage) ? 'bg-danger border-danger' : '' ?>" href="<?= buildProductsUrl(['page' => $i]) ?>"><?= $i ?></a>
                                        </li>
                                    <?php elseif (abs($i - $currentPage) == 3): ?>
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?= buildProductsUrl(['page' => $currentPage + 1]) ?>">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                <?php else: ?>
                    <!-- Empty State -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox text-muted" style="font-size: 5rem;"></i>
                            <h4 class="mt-3 fw-bold text-muted">Không tìm thấy sản phẩm</h4>
                            <p class="text-muted mb-4">Hãy thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                            <a href="<?= BASE_URL ?>/products" class="btn btn-danger btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Xem tất cả sản phẩm
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Price Range Slider Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const minRange = document.getElementById('minPriceRange');
    const maxRange = document.getElementById('maxPriceRange');
    const minInput = document.getElementById('minPriceInput');
    const maxInput = document.getElementById('maxPriceInput');
    const minDisplay = document.getElementById('minPriceDisplay');
    const maxDisplay = document.getElementById('maxPriceDisplay');

    function formatPrice(value) {
        return parseInt(value).toLocaleString('vi-VN') + '₫';
    }

    function updateDisplay() {
        let minVal = parseInt(minRange.value);
        let maxVal = parseInt(maxRange.value);
        
        // Ensure min doesn't exceed max
        if (minVal > maxVal) {
            if (this === minRange) {
                minRange.value = maxVal;
                minVal = maxVal;
            } else {
                maxRange.value = minVal;
                maxVal = minVal;
            }
        }
        
        minDisplay.textContent = formatPrice(minVal);
        maxDisplay.textContent = formatPrice(maxVal);
        minInput.value = minVal;
        maxInput.value = maxVal;
    }

    if (minRange && maxRange) {
        minRange.addEventListener('input', updateDisplay);
        maxRange.addEventListener('input', updateDisplay);
        
        minInput.addEventListener('change', function() {
            minRange.value = this.value;
            updateDisplay.call(minInput);
        });
        
        maxInput.addEventListener('change', function() {
            maxRange.value = this.value;
            updateDisplay.call(maxInput);
        });
    }

    // Quick price buttons
    document.querySelectorAll('.quick-price').forEach(btn => {
        btn.addEventListener('click', function() {
            const min = this.dataset.min;
            const max = this.dataset.max;
            if (minRange) minRange.value = min;
            if (maxRange) maxRange.value = max;
            updateDisplay();
            
            // Highlight selected button
            document.querySelectorAll('.quick-price').forEach(b => b.classList.remove('btn-danger', 'text-white'));
            document.querySelectorAll('.quick-price').forEach(b => b.classList.add('btn-outline-secondary'));
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-danger', 'text-white');
        });
    });

    // Product card hover effect
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.transition = 'transform 0.2s ease, box-shadow 0.2s ease';
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
});
</script>

<?php
$content = ob_get_clean();
$title = ($categoryName ?? 'Sản phẩm') . ' - Cục Gạch Store';
require_once APP_PATH . '/views/layouts/main.php';
?>
