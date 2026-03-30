<?php ob_start(); ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-3 me-3"></i>
                    <div>
                        <strong>Đơn hàng #<?= (int)$order['id'] ?> đã được tạo!</strong>
                        <p class="mb-0 small">Vui lòng chuyển khoản để hoàn tất thanh toán.</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg">
                <div class="card-header text-white text-center py-3" style="background: linear-gradient(135deg, #e50914 0%, #ff6b6b 100%);">
                    <h4 class="mb-0"><i class="bi bi-qr-code-scan"></i> Quét mã để thanh toán</h4>
                </div>
                <div class="card-body text-center p-4">
                    <div class="mb-4">
                        <img src="<?= APP_URL ?>/images/qr-viettel-pay.png" alt="QR Code Thanh toán" class="img-fluid rounded shadow" style="max-width: 280px;">
                    </div>

                    <div class="bg-light rounded p-3 mb-4">
                        <h5 class="text-danger mb-3"><i class="bi bi-bank"></i> Thông tin chuyển khoản</h5>
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td class="text-muted">Ngân hàng:</td>
                                <td class="fw-bold">MB Bank (ViettelPay)</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Số tài khoản:</td>
                                <td class="fw-bold">
                                    <span id="accountNumber">9704 2292 5758 9346</span>
                                    <button class="btn btn-sm btn-outline-primary ms-2" type="button" onclick="copyToClipboard('970422925758934')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Chủ tài khoản:</td>
                                <td class="fw-bold">VÕ HỒNG KHIÊM</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Số tiền:</td>
                                <td class="fw-bold text-danger fs-5"><?= number_format((float)$order['total_amount'], 0, ',', '.') ?> VNĐ</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nội dung CK:</td>
                                <td class="fw-bold">
                                    <span class="text-primary">DH<?= (int)$order['id'] ?></span>
                                    <button class="btn btn-sm btn-outline-primary ms-2" type="button" onclick="copyToClipboard('DH<?= (int)$order['id'] ?>')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="alert alert-warning border-0 text-start">
                        <h6 class="mb-2"><i class="bi bi-info-circle"></i> Hướng dẫn:</h6>
                        <ol class="mb-0 small">
                            <li>Mở ứng dụng ngân hàng hoặc ví điện tử</li>
                            <li>Quét mã QR hoặc chuyển khoản theo thông tin trên</li>
                            <li>Nhập đúng nội dung chuyển khoản: <strong class="text-primary">DH<?= (int)$order['id'] ?></strong></li>
                            <li>Đơn hàng sẽ được xác nhận sau khi nhận được thanh toán</li>
                        </ol>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="<?= BASE_URL ?>/orders/show/<?= (int)$order['id'] ?>" class="btn btn-primary btn-lg">
                            <i class="bi bi-eye"></i> Xem chi tiết đơn hàng
                        </a>
                        <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> Về trang chủ
                        </a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-receipt"></i> Tóm tắt đơn hàng</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Mã đơn hàng:</strong> #<?= (int)$order['id'] ?></p>
                    <p class="mb-1"><strong>Trạng thái:</strong> <span class="badge bg-warning">Chờ thanh toán</span></p>
                    <p class="mb-1"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['shipping_address'] ?? '') ?></p>
                    <p class="mb-0"><strong>Tổng tiền:</strong> <span class="text-danger fw-bold"><?= number_format((float)$order['total_amount'], 0, ',', '.') ?> VNĐ</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Đã sao chép: ' + text);
    });
}
</script>

<?php
$content = ob_get_clean();
$title = 'Thanh toán chuyển khoản - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>
