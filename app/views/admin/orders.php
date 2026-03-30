<?php ob_start(); ?>

<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4 p-3 rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-cart-check"></i> Quản lý đơn hàng</h2>
        <span class="badge bg-light text-dark fs-6">Tổng: <?= count($orders ?? []) ?></span>
    </div>

    <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Email</th>
                        <th>SĐT</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['fullname']) ?></td>
                            <td><?= htmlspecialchars($order['email']) ?></td>
                            <td><?= htmlspecialchars($order['phone']) ?></td>
                            <td><?= number_format($order['total_amount'], 0, ',', '.') ?> VNĐ</td>
                            <td style="min-width:160px;">
                                <form class="d-inline-block" data-order-id="<?= $order['id'] ?>">
                                    <select class="form-select form-select-sm status-select shadow-sm" data-order-id="<?= $order['id'] ?>" style="border-width: 2px; <?php 
                                        if($order['status'] == 'pending') echo 'border-color: #ffc107; background-color: #fff3cd;';
                                        elseif($order['status'] == 'paid') echo 'border-color: #198754; background-color: #d1e7dd;';
                                        else echo 'border-color: #dc3545; background-color: #f8d7da;';
                                    ?>">
                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>⏳ Chờ xử lý</option>
                                        <option value="paid" <?= $order['status'] == 'paid' ? 'selected' : '' ?>>✅ Đã thanh toán</option>
                                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>❌ Đã hủy</option>
                                    </select>
                                </form>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/orders/show/<?= $order['id'] ?>" class="btn btn-sm btn-primary shadow-sm me-1" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                                    <i class="bi bi-eye"></i> Chi tiết
                                </a>
                                <a href="<?= BASE_URL ?>/admin/delete-order/<?= $order['id'] ?>" 
                                   class="btn btn-sm btn-danger shadow-sm"
                                   onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này? Thao tác này không thể hoàn tác!')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-secondary">Chưa có đơn hàng nào</div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelects = document.querySelectorAll('.status-select');

    // CSRF token được render sẵn trong <meta name="csrf-token" ...> (layouts/admin.php)
    // Cần gửi token này lên server vì route /admin/update-order-status có verifyCsrf()
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const orderId = this.dataset.orderId;
            const status = this.value;
            if (!confirm('Bạn có chắc muốn cập nhật trạng thái đơn hàng này?')) {
                location.reload();
                return;
            }

            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('status', status);

            fetch('<?= BASE_URL ?>/admin/update-order-status', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': csrfToken
                },
                body: formData
            })
            .then(async (response) => {
                // Nếu server trả HTML (redirect/notice) thì response.json() sẽ lỗi -> rơi vào catch.
                // Đoạn này giúp bắt lỗi rõ ràng hơn.
                const ct = response.headers.get('content-type') || '';
                const data = ct.includes('application/json') ? await response.json() : {
                    success: false,
                    message: await response.text()
                };

                if (!response.ok) {
                    throw new Error(data.message || 'Có lỗi xảy ra');
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    // show bootstrap toast or simple alert
                    alert(data.message);
                } else {
                    alert('Lỗi: ' + data.message);
                    location.reload();
                }
            })
            .catch(error => {
                // Thường gặp nhất: thiếu CSRF -> 419 hoặc bị redirect về trang login
                alert(error?.message || 'Có lỗi xảy ra');
                console.error(error);
                location.reload();
            });
        });
    });
});
</script>

<?php 
$content = ob_get_clean();
$title = 'Quản lý đơn hàng - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
