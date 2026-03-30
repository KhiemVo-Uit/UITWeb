<?php ob_start(); ?>

<div class="container mt-4">
    <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, #0061ff 0%, #60efff 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-qr-code-scan"></i> Thanh toán ZaloPay</h2>
        <div class="text-white-50 mt-1">Đơn hàng #<?= (int)($order['id'] ?? 0) ?> • Vui lòng quét QR trong thời gian cho phép</div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Thông tin đơn hàng</h5>
                </div>
                <div class="card-body">
                    <div class="small text-muted mb-2">Mã giao dịch (app_trans_id): <span class="text-dark"><?= htmlspecialchars($appTransId ?? '') ?></span></div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">SL</th>
                                    <th class="text-end">Tạm tính</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($order['items'] ?? []) as $it): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($it['name'] ?? '') ?></td>
                                        <td class="text-center"><?= (int)($it['quantity'] ?? 0) ?></td>
                                        <td class="text-end"><?= number_format((float)($it['subtotal'] ?? 0), 0, ',', '.') ?> VNĐ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td></td>
                                    <td class="text-end fw-bold">Tổng:</td>
                                    <td class="text-end fw-bold text-danger"><?= number_format((float)($order['total_amount'] ?? 0), 0, ',', '.') ?> VNĐ</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="alert alert-warning mt-3 mb-0">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history fs-4"></i>
                            <div>
                                <div class="fw-bold">Thời gian còn lại:</div>
                                <div id="countdown" class="fs-5 text-danger">--:--</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <a href="<?= BASE_URL ?>/orders/show/<?= (int)($order['id'] ?? 0) ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Về đơn hàng
                        </a>
                        <a href="<?= htmlspecialchars($orderUrl ?? '') ?>" target="_blank" class="btn btn-primary">
                            <i class="bi bi-box-arrow-up-right"></i> Mở trang thanh toán
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow border-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-qr-code"></i> Quét mã QR</h5>
                    <span id="payStatusBadge" class="badge bg-secondary">Đang chờ thanh toán</span>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6 text-center">
                            <?php
                                // Dùng dịch vụ tạo QR để hiển thị nhanh. Vì ZaloPay cần internet để thanh toán nên cách này phù hợp demo.
                                // Nếu bạn muốn QR chạy hoàn toàn offline: cần thêm thư viện tạo QR local (qrcode.js hoặc php library).
                                $qrSrc = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=' . urlencode($orderUrl ?? '');
                            ?>
                            <img src="<?= htmlspecialchars($qrSrc) ?>" alt="ZaloPay QR" class="img-fluid border rounded p-2 bg-white" style="max-width: 280px;">
                            <div class="text-muted small mt-2">Mở ZaloPay trên điện thoại → Quét QR</div>
                        </div>

                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <div class="fw-bold mb-1"><i class="bi bi-info-circle"></i> Lưu ý</div>
                                <ul class="mb-0">
                                    <li>QR sẽ hết hạn sau <strong>15 phút</strong>.</li>
                                    <li>Sau khi thanh toán, trang sẽ tự cập nhật và chuyển về đơn hàng.</li>
                                    <li>Nếu bạn đang dùng chế độ <strong>MOCK</strong>, chỉ cần mở “Mở trang thanh toán” để giả lập thành công.</li>
                                </ul>
                            </div>

                            <div id="statusBox" class="alert alert-secondary mb-0">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></div>
                                    <div>Đang kiểm tra trạng thái thanh toán...</div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button id="btnReload" class="btn btn-outline-primary">
                                    <i class="bi bi-arrow-repeat"></i> Kiểm tra lại
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    const expireTs = <?= (int)($expireTs ?? 0) ?>;
    const serverNow = <?= (int)($serverNow ?? time()) ?>;
    const orderId = <?= (int)($order['id'] ?? 0) ?>;
    const statusUrl = "<?= BASE_URL ?>/payment/zalopay/status?order_id=" + orderId;
    const orderDetailUrl = "<?= BASE_URL ?>/orders/show/" + orderId;

    // ===== Countdown (đồng bộ tương đối theo server) =====
    const countdownEl = document.getElementById('countdown');
    let clientNow = Math.floor(Date.now()/1000);
    // chênh lệch giữa client và server
    const drift = clientNow - serverNow;

    function renderCountdown() {
        const now = Math.floor(Date.now()/1000) - drift;
        let left = expireTs - now;

        if (left <= 0) {
            countdownEl.textContent = "00:00";
            onExpired();
            return false;
        }
        const mm = Math.floor(left / 60);
        const ss = left % 60;
        countdownEl.textContent = String(mm).padStart(2,'0') + ":" + String(ss).padStart(2,'0');
        return true;
    }

    let expiredHandled = false;
    function onExpired(){
        if (expiredHandled) return;
        expiredHandled = true;
        const statusBox = document.getElementById('statusBox');
        const badge = document.getElementById('payStatusBadge');
        badge.className = "badge bg-danger";
        badge.textContent = "Hết hạn";
        statusBox.className = "alert alert-danger mb-0";
        statusBox.innerHTML = "<div><strong>QR đã hết hạn.</strong> Vui lòng quay lại trang thanh toán để tạo lại yêu cầu.</div>";
    }

    renderCountdown();
    setInterval(() => { renderCountdown(); }, 1000);

    // ===== Poll status =====
    const badge = document.getElementById('payStatusBadge');
    const statusBox = document.getElementById('statusBox');
    async function checkStatus() {
        try {
            const res = await fetch(statusUrl, { cache: "no-store" });
            const data = await res.json();

            if (!data.ok) throw new Error(data.message || "status not ok");

            const st = (data.status || 'pending').toLowerCase();

            if (st === 'paid') {
                badge.className = "badge bg-success";
                badge.textContent = "Đã thanh toán";
                statusBox.className = "alert alert-success mb-0";
                statusBox.innerHTML = "<div><strong>Thanh toán thành công!</strong> Đang chuyển về trang đơn hàng...</div>";
                setTimeout(() => { window.location.href = orderDetailUrl; }, 1200);
                return;
            }

            if (st === 'cancelled') {
                badge.className = "badge bg-danger";
                badge.textContent = "Đã hủy";
                statusBox.className = "alert alert-danger mb-0";
                statusBox.innerHTML = "<div><strong>Đơn hàng đã bị hủy.</strong></div>";
                return;
            }

            // pending
            badge.className = "badge bg-secondary";
            badge.textContent = "Đang chờ thanh toán";
            statusBox.className = "alert alert-secondary mb-0";
            statusBox.innerHTML = "<div class='d-flex align-items-center gap-2'><div class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></div><div>Chưa ghi nhận thanh toán. Vui lòng quét QR và thanh toán.</div></div>";
        } catch (e) {
            // giữ yên UI, chỉ báo lỗi nhẹ
            statusBox.className = "alert alert-warning mb-0";
            statusBox.innerHTML = "<div><strong>Không thể kiểm tra trạng thái.</strong> Hãy thử lại.</div>";
        }
    }

    document.getElementById('btnReload').addEventListener('click', checkStatus);

    // Tự poll mỗi 3s, nhưng dừng nếu hết hạn
    checkStatus();
    setInterval(() => {
        if (expiredHandled) return;
        checkStatus();
    }, 3000);
})();
</script>

<?php 
$content = ob_get_clean();
$title = 'Thanh toán ZaloPay - UIT Mobile';
require_once APP_PATH . '/views/layouts/main.php';