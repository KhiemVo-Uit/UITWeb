<?php ob_start(); ?>

<div class="container mt-4">
    <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-bag-check"></i> Đơn hàng của bạn</h2>
    </div>

    <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td><?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</td>
                            <td>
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
                                <span class="badge text-white shadow-sm" style="<?= $badgeStyle ?>"><?= $text ?></span>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/orders/show/<?= $order['id'] ?>" class="btn btn-sm btn-primary shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                    <i class="bi bi-eye"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <p class="lead">Bạn chưa có đơn hàng nào</p>
            <a href="<?= BASE_URL ?>/products" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
$title = 'Đơn hàng - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>
