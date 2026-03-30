<?php ob_start(); ?>

<div class="container mt-4">
    <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-credit-card"></i> Thanh toán</h2>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <h5 class="card-title mb-0"><i class="bi bi-cart-check"></i> Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['name']) ?></td>
                                        <td class="text-center"><?= $item['quantity'] ?></td>
                                        <td class="text-end"><?= number_format($item['subtotal'], 0, ',', '.') ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td></td>
                                    <td class="text-end fw-bold">Tổng cộng:</td>
                                    <td class="text-end fw-bold text-danger"><?= number_format($cartTotal, 0, ',', '.') ?> VNĐ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Thông tin giao hàng</h5>
                    <form method="POST" action="<?= BASE_URL ?>/orders/process-checkout">
                        <?= \Core\Csrf::field() ?>
                        <?php if (!empty($user)): ?>
                            <div class="mb-3">
                                <p class="mb-1">Người đặt hàng: <strong><?= htmlspecialchars($user['fullname'] ?? 'N/A') ?></strong></p>
                                <?php if (!empty($user['phone'])): ?>
                                    <p class="mb-0">Số điện thoại: <?= htmlspecialchars($user['phone']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($user['email'])): ?>
                                    <p class="mb-0">Email: <?= htmlspecialchars($user['email']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại: *</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="gender" class="form-label">Giới tính: *</label>
                                <select id="gender" name="gender" class="form-select" required>
                                    <option value="">-- Chọn giới tính --</option>
                                    <option value="male">Nam</option>
                                    <option value="female">Nữ</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Địa chỉ giao hàng: *</label>

                            <?php
                                // Build formatted addresses for dropdown
                                $formatAddress = function($a){
                                    $parts = [];
                                    if (!empty($a['receiver_name'])) $parts[] = $a['receiver_name'];
                                    if (!empty($a['receiver_phone'])) $parts[] = $a['receiver_phone'];
                                    $line = [];
                                    if (!empty($a['address_line'])) $line[] = $a['address_line'];
                                    if (!empty($a['ward'])) $line[] = $a['ward'];
                                    if (!empty($a['district'])) $line[] = $a['district'];
                                    if (!empty($a['city'])) $line[] = $a['city'];
                                    return implode(' • ', $parts) . ' — ' . implode(', ', $line);
                                };

                                $defaultText = '';
                                if (!empty($defaultAddress)) {
                                    $defaultText = $formatAddress($defaultAddress);
                                } elseif (!empty($user['address'])) {
                                    $defaultText = $user['address'];
                                }
                            ?>

                            <?php if (!empty($user) && !empty($userAddresses)): ?>
                                <div class="mb-2">
                                    <label class="form-label small text-muted mb-1">Chọn địa chỉ đã lưu</label>
                                    <select id="address_select" class="form-select">
                                        <?php foreach ($userAddresses as $a): ?>
                                            <?php
                                                $text = $formatAddress($a);
                                                $selected = (!empty($defaultAddress) && (int)$a['id'] === (int)$defaultAddress['id'])
                                                    ? 'selected'
                                                    : '';
                                            ?>
                                            <option value="<?= htmlspecialchars($text) ?>" <?= $selected ?>><?= htmlspecialchars($text) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">
                                        Bạn có thể quản lý sổ địa chỉ tại <a href="<?= BASE_URL ?>/user/profile">Hồ sơ</a>.
                                    </div>
                                </div>
                            <?php elseif (!empty($user) && empty($userAddresses)): ?>
                                <div class="alert alert-light border small mb-2">
                                    Bạn chưa có địa chỉ giao hàng đã lưu. Vui lòng thêm ở <a href="<?= BASE_URL ?>/user/profile">Hồ sơ</a>.
                                </div>
                            <?php endif; ?>

                            <textarea id="shipping_address" name="shipping_address" rows="3" class="form-control" required><?= htmlspecialchars($defaultText) ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Ghi chú:</label>
                            <textarea id="note" name="note" rows="3" class="form-control"></textarea>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-credit-card"></i> Phương thức thanh toán: *</label>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check payment-option p-3 border rounded h-100" onclick="document.getElementById('payment_cod').checked = true; updatePaymentSelection()">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment_cod" value="cod" checked>
                                        <label class="form-check-label w-100" for="payment_cod">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-cash-coin fs-3 text-success me-2"></i>
                                                <div>
                                                    <strong>Thanh toán khi nhận hàng</strong>
                                                    <small class="d-block text-muted">Thanh toán tiền mặt khi nhận hàng (COD)</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-check payment-option p-3 border rounded h-100" onclick="document.getElementById('payment_bank').checked = true; updatePaymentSelection()">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment_bank" value="bank_transfer">
                                        <label class="form-check-label w-100" for="payment_bank">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-qr-code fs-3 text-primary me-2"></i>
                                                <div>
                                                    <strong>Chuyển khoản ngân hàng</strong>
                                                    <small class="d-block text-muted">Quét mã QR để thanh toán</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-check payment-option p-3 border rounded" onclick="document.getElementById('payment_zalopay').checked = true; updatePaymentSelection()">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment_zalopay" value="zalopay">
                                        <label class="form-check-label w-100" for="payment_zalopay">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-wallet2 fs-3 text-warning me-2"></i>
                                                <div>
                                                    <strong>Thanh toán qua ZaloPay</strong>
                                                    <small class="d-block text-muted">Bạn sẽ được chuyển sang trang thanh toán của ZaloPay</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= BASE_URL ?>/cart" class="btn btn-outline-secondary">Quay lại giỏ hàng</a>
                            <button type="submit" class="btn btn-primary shadow" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">Đặt hàng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
$title = 'Thanh toán - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>

<style>
.payment-option {
    cursor: pointer;
    transition: all 0.3s ease;
}
.payment-option:hover {
    border-color: #667eea !important;
    background-color: #f8f9fa;
}
.payment-option.payment-active {
    border-color: #667eea !important;
    background-color: #f0f4ff;
}
</style>

<script>
function updatePaymentSelection() {
    document.querySelectorAll('.payment-option').forEach(el => {
        el.classList.remove('payment-active');
    });
    const checked = document.querySelector('input[name="payment_method"]:checked');
    if (checked && checked.closest('.payment-option')) {
        checked.closest('.payment-option').classList.add('payment-active');
    }
}
document.addEventListener('DOMContentLoaded', updatePaymentSelection);
</script>


<script>
document.addEventListener('DOMContentLoaded', function(){
    const sel = document.getElementById('address_select');
    const ta = document.getElementById('shipping_address');
    if(sel && ta){
        sel.addEventListener('change', function(){
            ta.value = sel.value || ta.value;
        });
        // initialize
        if(sel.value){
            ta.value = sel.value;
        }
    }
});
</script>
