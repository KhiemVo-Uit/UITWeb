<?php ob_start(); ?>

<!-- BREADCRUMB -->
<nav aria-label="breadcrumb" class="bg-light py-3 border-bottom">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-primary text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giỏ hàng</li>
        </ol>
    </div>
</nav>

<div class="container py-4">
    <!-- HEADER -->
    <div class="d-flex align-items-center mb-4">
        <h1 class="h3 fw-bold mb-0">Giỏ hàng của bạn</h1>
        <span class="badge bg-secondary ms-3 rounded-pill"><?= !empty($cartItems) ? count($cartItems) : 0 ?> sản phẩm</span>
    </div>

    <?php if (!empty($cartItems)): ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>SKU</th>
                        <th>Giá</th>
                        <th style="width:140px;">Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr data-product-id="<?= $item['product_id'] ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="product-img-frame" style="width:100px; height:100px; overflow:hidden; border-radius:8px; border:1px solid #e0e0e0; flex-shrink:0;">
                                        <?php if (!empty($item['image_url'])): ?>
                                            <img src="<?= htmlspecialchars(product_image_url($item['image_url'])) ?>"
                                                alt="<?= htmlspecialchars($item['name']) ?>"
                                                style="width:100%; height:100%; object-fit:cover;">
                                        <?php else: ?>
                                            <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="width:100%; height:100%; font-size:12px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Product Details -->
                                    <div>
                                        <a href="<?= BASE_URL ?>/products/show/<?= $item['product_id'] ?>" class="text-decoration-none text-dark fw-bold mb-1 d-block text-truncate" title="<?= htmlspecialchars($item['name']) ?>">
                                            <?= htmlspecialchars($item['name']) ?>
                                        </a>
                                        <div class="small text-muted mb-2">
                                            <?php if (!empty($item['options'])): ?>
                                                <span class="d-block"><?= htmlspecialchars($item['options']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($item['sku'] ?? 'N/A') ?></td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</td>
                            <td>
                                <input type="number" class="form-control form-control-sm quantity-input" 
                                       value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" data-product-id="<?= $item['product_id'] ?>">
                            </td>
                            <td class="subtotal"><?= number_format($item['subtotal'], 0, ',', '.') ?> VNĐ</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger remove-from-cart" data-product-id="<?= $item['product_id'] ?>">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"></td>
                        <td class="text-end fw-bold">Tổng cộng:</td>
                        <td class="total-amount fw-bold text-danger"><strong><?= number_format($cartTotal, 0, ',', '.') ?> VNĐ</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="<?= BASE_URL ?>/products" class="btn btn-secondary">Tiếp tục mua sắm</a>
            <a href="<?= BASE_URL ?>/orders/checkout" class="btn btn-primary shadow" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">Thanh toán</a>
        </div>

    <?php else: ?>
        <!-- EMPTY STATE -->
        <div class="row justify-content-center py-5">
            <div class="col-md-6 text-center">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" alt="Empty Cart" class="img-fluid mb-4" style="max-height: 200px; opacity: 0.8;">
                <h3 class="fw-bold mb-3">Giỏ hàng của bạn đang trống</h3>
                <p class="text-muted mb-4">Có vẻ như bạn chưa chọn sản phẩm nào. Hãy dạo một vòng cửa hàng để tìm món bạn thích nhé!</p>
                <a href="<?= BASE_URL ?>/products" class="btn btn-danger px-5 py-2 fw-bold rounded-pill">
                    <i class="bi bi-cart-plus me-2"></i>Mua sắm ngay
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php 
$content = ob_get_clean();
$title = 'Giỏ hàng - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>
