<?php ob_start(); ?>

<div class="container mt-4">
    <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-search"></i> Tra cứu đơn hàng</h2>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <h5 class="card-title mb-0"><i class="bi bi-info-circle"></i> Thông tin tra cứu</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Nhập số điện thoại và mã đơn hàng để xem chi tiết đơn hàng của bạn.
                    </p>

                    <?php if (isset($_SESSION['flash']['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($_SESSION['flash']['error']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/orders/search-order">
                        <?= \Core\Csrf::field() ?>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Số điện thoại: *</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                class="form-control" 
                                placeholder="Nhập số điện thoại đặt hàng"
                                required
                            >
                            <small class="form-text text-muted">VD: 0912345678</small>
                        </div>

                        <div class="mb-4">
                            <label for="order_id" class="form-label">Mã đơn hàng: *</label>
                            <input 
                                type="text" 
                                id="order_id" 
                                name="order_id" 
                                class="form-control" 
                                placeholder="Nhập mã đơn hàng"
                                required
                            >
                            <small class="form-text text-muted">Mã đơn hàng được gửi trong email xác nhận</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary shadow" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 10px;">
                                <i class="bi bi-search me-2"></i>Tra cứu
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Lưu ý:</strong> Chúng tôi sẽ gửi mã đơn hàng đến số điện thoại của bạn ngay sau khi đặt hàng thành công.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
$title = 'Tra cứu đơn hàng - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>
