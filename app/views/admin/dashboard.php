<?php ob_start(); ?>

<div class="container-fluid">
    <h1 class="mb-4">
        <i class="bi bi-speedometer2"></i> Dashboard
    </h1>

    <div class="row g-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-lg h-100" style="transition: transform 0.3s, box-shadow 0.3s;"
                onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 24px rgba(102,126,234,0.3)'"
                onmouseout="this.style.transform=''; this.style.boxShadow=''">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-box-seam fs-1 text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Sản phẩm</h6>
                            <h2 class="mb-0"><?= $totalProducts ?></h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>/admin/products" class="btn btn-sm w-100 shadow-sm text-white"
                            style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                            <i class="bi bi-arrow-right"></i> Quản lý
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-lg h-100" style="transition: transform 0.3s, box-shadow 0.3s;"
                onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 24px rgba(17,153,142,0.3)'"
                onmouseout="this.style.transform=''; this.style.boxShadow=''">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3"
                                style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                <i class="bi bi-cart-check fs-1 text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Đơn hàng</h6>
                            <h2 class="mb-0"><?= $totalOrders ?></h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-sm w-100 shadow-sm text-white"
                            style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none;">
                            <i class="bi bi-arrow-right"></i> Quản lý
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-lg h-100" style="transition: transform 0.3s, box-shadow 0.3s;"
                onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 24px rgba(250,139,255,0.3)'"
                onmouseout="this.style.transform=''; this.style.boxShadow=''">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3"
                                style="background: linear-gradient(135deg, #FA8BFF 0%, #2BD2FF 90%);">
                                <i class="bi bi-people fs-1 text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Người dùng</h6>
                            <h2 class="mb-0"><?= $totalUsers ?></h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>/admin/users" class="btn btn-sm w-100 shadow-sm text-white"
                            style="background: linear-gradient(135deg, #FA8BFF 0%, #2BD2FF 90%); border: none;">
                            <i class="bi bi-arrow-right"></i> Quản lý
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-lg h-100" style="transition: transform 0.3s, box-shadow 0.3s;"
                onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 12px 24px rgba(255,165,0,0.3)'"
                onmouseout="this.style.transform=''; this.style.boxShadow=''">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-3 p-3"
                                style="background: linear-gradient(135deg, #FFA500 0%, #FF6347 100%);">
                                <i class="bi bi-clock-history fs-1 text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Chờ xử lý</h6>
                            <h2 class="mb-0"><?= $pendingOrders ?></h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-sm w-100 shadow-sm text-white"
                            style="background: linear-gradient(135deg, #FFA500 0%, #FF6347 100%); border: none;">
                            <i class="bi bi-arrow-right"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Doanh thu + Thông báo nhanh -->
    <div class="row g-4 mt-2">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-graph-up"></i> Biểu đồ doanh thu</h5>
                        <small class="text-muted">Theo tuần hoặc theo tháng (đơn hàng trạng thái
                            <code>paid</code>)</small>
                    </div>
                    <div class="d-flex gap-2">
                        <select id="revenueMode" class="form-select form-select-sm" style="width: 160px;">
                            <option value="month" selected>Theo tháng</option>
                            <option value="week">Theo tuần</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="bi bi-bell"></i> Thông báo nhanh</h5>
                    <small class="text-muted">Đơn hàng mới & người dùng mới</small>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-2">Đơn hàng mới</h6>
                            <a class="small" href="<?= BASE_URL ?>/admin/orders">Xem tất cả</a>
                        </div>
                        <?php if (!empty($latestOrders)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($latestOrders as $o): ?>
                                    <li class="list-group-item px-0">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="fw-semibold">#<?= (int) $o['id'] ?> -
                                                    <?= htmlspecialchars($o['fullname'] ?? 'N/A') ?>
                                                </div>
                                                <div class="small text-muted"><?= htmlspecialchars($o['created_at'] ?? '') ?>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-semibold"><?= number_format((float) $o['total_amount']) ?> đ
                                                </div>
                                                <?php
                                                $st = $o['status'] ?? '';
                                                $badge = $st === 'paid' ? 'success' : ($st === 'pending' ? 'warning' : 'secondary');
                                                ?>
                                                <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($st) ?></span>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-muted small">Chưa có đơn hàng.</div>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-2">Khách hàng mới</h6>
                            <a class="small" href="<?= BASE_URL ?>/admin/users">Xem tất cả</a>
                        </div>
                        <?php if (!empty($latestCustomers)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($latestCustomers as $u): ?>
                                    <li class="list-group-item px-0">
                                        <div class="fw-semibold"><?= htmlspecialchars($u['fullname'] ?? 'N/A') ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($u['email'] ?? '') ?> •
                                            <?= htmlspecialchars($u['created_at'] ?? '') ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-muted small">Chưa có khách hàng mới.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js (chỉ load ở dashboard) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const month = <?= json_encode($revenueByMonth ?? ['labels' => [], 'data' => []], JSON_UNESCAPED_UNICODE) ?>;
        const week = <?= json_encode($revenueByWeek ?? ['labels' => [], 'data' => []], JSON_UNESCAPED_UNICODE) ?>;

        const ctx = document.getElementById('revenueChart');
        if (!ctx || !window.Chart) return;

        function buildDataset(mode) {
            const src = mode === 'week' ? week : month;
            return {
                labels: src.labels || [],
                datasets: [{
                    label: 'Doanh thu (đ)',
                    data: src.data || [],
                    tension: 0.25
                }]
            };
        }

        const chart = new Chart(ctx, {
            type: 'line',
            data: buildDataset('month'),
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: (c) => {
                                const v = Number(c.parsed.y || 0);
                                return ' ' + new Intl.NumberFormat('vi-VN').format(v) + ' đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: (v) => new Intl.NumberFormat('vi-VN').format(v)
                        }
                    }
                }
            }
        });

        const modeSelect = document.getElementById('revenueMode');
        if (modeSelect) {
            modeSelect.addEventListener('change', function () {
                const mode = this.value === 'week' ? 'week' : 'month';
                chart.data = buildDataset(mode);
                chart.update();
            });
        }
    })();
</script>

<?php
$content = ob_get_clean();
$title = 'Dashboard Admin - Shop Online';
require_once APP_PATH . '/views/layouts/admin.php';
?>