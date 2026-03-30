<?php ob_start(); ?>

<div class="container mt-4">
    <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-receipt"></i> Chi tiết đơn hàng #<?= $order['id'] ?></h2>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Thông tin đơn hàng</h5>
                    <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                    <?php
                    $statusText = [
                        'pending' => '⏳ Chờ xử lý',
                        'paid' => '✅ Đã thanh toán',
                        'cancelled' => '❌ Đã hủy'
                    ];
                    $text = $statusText[$order['status']] ?? $order['status'];
                    if($order['status'] === 'paid') {
                        $badgeStyle = 'background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);';
                    } elseif($order['status'] === 'cancelled') {
                        $badgeStyle = 'background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);';
                    } else {
                        $badgeStyle = 'background: linear-gradient(135deg, #FFA500 0%, #FF6347 100%);';
                    }
                    ?>
                    <p><strong>Trạng thái:</strong> <span class="badge text-white shadow-sm fs-6" style="<?= $badgeStyle ?>"><?= $text ?></span></p>
                    <p><strong>Địa chỉ giao hàng:</strong> <?= htmlspecialchars($order['shipping_address'] ?? 'N/A') ?></p>
                    <?php if ($order['note']): ?>
                        <p><strong>Ghi chú:</strong> <?= nl2br(htmlspecialchars($order['note'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-3">
                <?php 
                $isAdmin = isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
                $backUrl = $isAdmin ? BASE_URL . '/admin/orders' : BASE_URL . '/orders';
                ?>
                <a href="<?= $backUrl ?>" class="btn btn-outline-secondary me-2">&larr; Quay lại</a>
                <?php if (!$isAdmin && $order['status'] === 'pending'): ?>
                    <a href="<?= BASE_URL ?>/orders/cancel/<?= $order['id'] ?>" 
                       class="btn btn-danger shadow"
                       style="background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); border: none;"
                       onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')"><i class="bi bi-x-circle"></i> Hủy đơn hàng</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Sản phẩm</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>SKU</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td><?= htmlspecialchars($item['sku'] ?? 'N/A') ?></td>
                                        <td><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td><?= number_format($item['subtotal'], 0, ',', '.') ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td><strong><?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
$title = 'Đơn hàng #' . $order['id'] . ' - Shop Online';

// Use admin layout if user is admin, otherwise use main layout
$isAdmin = isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin';
$layoutFile = $isAdmin ? '/views/layouts/admin.php' : '/views/layouts/main.php';
require_once APP_PATH . $layoutFile;
?>
