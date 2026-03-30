<?php ob_start(); ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
            <i class="bi bi-lightning-charge"></i> Flash Sale theo ngày
        </h1>
        <div>
            <a href="<?= BASE_URL ?>/" class="btn btn-outline-secondary">
                <i class="bi bi-globe"></i> Xem trang chủ
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="<?= BASE_URL ?>/admin/flashsale" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label mb-1">Chọn ngày</label>
                    <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">
                        <i class="bi bi-search"></i> Xem
                    </button>
                </div>
                <div class="col">
                    <div class="small text-muted mt-2">
                        Gợi ý: Danh sách bên dưới sẽ được hiển thị ở mục <strong>Flash Sale</strong> ngoài trang chủ trong ngày bạn chọn.
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (!($dbReady ?? true)): ?>
        <div class="alert alert-warning">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <div>
                    <div class="fw-bold mb-1">Chưa thể dùng Flash Sale Admin</div>
                    <div class="mb-2"><?= htmlspecialchars($dbError ?? 'Thiếu bảng flash_sale_items') ?></div>
                    <div class="small">
                        Hãy chạy file SQL trong thư mục <code>db/upgrade_flashsale_admin.sql</code> để tạo bảng.
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="fw-bold"><i class="bi bi-plus-circle"></i> Thêm sản phẩm vào Flash Sale</div>
                    <div class="small text-muted">Chọn sản phẩm và thứ tự hiển thị (sort_order)</div>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= BASE_URL ?>/admin/flashsale/add" class="vstack gap-3">
                        <?= \Core\Csrf::field() ?>
                        <input type="hidden" name="date" value="<?= htmlspecialchars($date ?? date('Y-m-d')) ?>">

                        <div>
                            <label class="form-label">Sản phẩm</label>
                            <select name="product_id" class="form-select" required <?= !($dbReady ?? true) ? 'disabled' : '' ?>>
                                <option value="">-- Chọn sản phẩm --</option>
                                <?php foreach (($products ?? []) as $p): ?>
                                    <?php
                                        $pId = (int)($p['id'] ?? 0);
                                        $isSelected = !empty($selectedProductIds[$pId]);
                                        $isTrash = !empty($p['deleted_at']);
                                        $isActive = (int)($p['is_active'] ?? 1) === 1;
                                        $labelBits = [];
                                        if ($isSelected) $labelBits[] = 'đã thêm';
                                        if ($isTrash) $labelBits[] = 'thùng rác';
                                        if (!$isActive) $labelBits[] = 'ngừng bán';
                                        $suffix = empty($labelBits) ? '' : ' (' . implode(', ', $labelBits) . ')';
                                    ?>
                                    <option value="<?= $pId ?>" <?= $isSelected ? 'disabled' : '' ?>>
                                        #<?= $pId ?> - <?= htmlspecialchars($p['name'] ?? 'Sản phẩm') ?><?= htmlspecialchars($suffix) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Sản phẩm đã thêm sẽ bị khóa để tránh trùng lặp.</div>
                        </div>

                        <div>
                            <label class="form-label">Thứ tự hiển thị (sort_order)</label>
                            <input type="number" name="sort_order" class="form-control" value="0" min="0" <?= !($dbReady ?? true) ? 'disabled' : '' ?>>
                            <div class="form-text">Số nhỏ lên trước (0,1,2...).</div>
                        </div>

                        <button class="btn btn-success" <?= !($dbReady ?? true) ? 'disabled' : '' ?>>
                            <i class="bi bi-plus-lg"></i> Thêm
                        </button>
                    </form>

                    <hr>
                    <div class="small text-muted">
                        Lưu ý: Flash Sale chỉ là <strong>khu vực hiển thị</strong>. Muốn có badge giảm giá thì vào <strong>Admin → Sản phẩm</strong> và đặt <code>original_price &gt; price</code>.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <div class="fw-bold"><i class="bi bi-list-check"></i> Danh sách Flash Sale (<?= htmlspecialchars($date ?? date('Y-m-d')) ?>)</div>
                    <div class="small text-muted">Hiển thị trên trang chủ theo thứ tự sort_order</div>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($items)): ?>
                        <div class="p-4">
                            <div class="alert alert-info mb-0">
                                Chưa có sản phẩm Flash Sale cho ngày này.
                            </div>
                        </div>
                    <?php else: ?>
                        <form method="post" action="<?= BASE_URL ?>/admin/flashsale/save">
                            <?= \Core\Csrf::field() ?>
                            <input type="hidden" name="date" value="<?= htmlspecialchars($date ?? date('Y-m-d')) ?>">

                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 90px;">Bật</th>
                                            <th style="width: 120px;">Sort</th>
                                            <th>Sản phẩm</th>
                                            <th style="width: 170px;">Giá</th>
                                            <th style="width: 90px;">Tồn</th>
                                            <th class="text-end" style="width: 160px;">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items as $it): ?>
                                            <?php
                                                $id = (int)($it['id'] ?? 0);
                                                $pId = (int)($it['product_id'] ?? 0);
                                                $price = (float)($it['price'] ?? 0);
                                                $op = isset($it['original_price']) ? (float)$it['original_price'] : null;
                                                $discount = null;
                                                if ($op !== null && $op > 0 && $op > $price) {
                                                    $discount = (int)round((($op - $price) / $op) * 100);
                                                }
                                                $isActive = (int)($it['is_active'] ?? 1) === 1;
                                                $productActive = (int)($it['product_active'] ?? 1) === 1;
                                                $isTrash = !empty($it['deleted_at']);
                                            ?>
                                            <tr class="<?= (!$productActive || $isTrash) ? 'table-warning' : '' ?>">
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="active[]" value="<?= $id ?>" <?= $isActive ? 'checked' : '' ?>>
                                                        <label class="form-check-label small">On</label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" name="sort_order[<?= $id ?>]" class="form-control form-control-sm" value="<?= (int)($it['sort_order'] ?? 0) ?>" min="0">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div style="width: 56px; height: 56px;" class="bg-light rounded overflow-hidden d-flex align-items-center justify-content-center">
                                                            <?php if (!empty($it['image_url'])): ?>
                                                                <img src="<?= htmlspecialchars(product_image_url($it['image_url'])) ?>" alt="img" style="width: 100%; height: 100%; object-fit: cover;">
                                                            <?php else: ?>
                                                                <i class="bi bi-image text-muted"></i>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">#<?= $pId ?> - <?= htmlspecialchars($it['name'] ?? '') ?></div>
                                                            <div class="small text-muted">
                                                                <?php if ($isTrash): ?>
                                                                    <span class="badge bg-secondary">Thùng rác</span>
                                                                <?php elseif (!$productActive): ?>
                                                                    <span class="badge bg-secondary">Ngừng bán</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-success">Đang bán</span>
                                                                <?php endif; ?>

                                                                <?php if ($discount !== null): ?>
                                                                    <span class="badge bg-danger ms-1">Giảm <?= $discount ?>%</span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-light text-dark border ms-1">Chưa giảm giá</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-danger"><?= number_format($price, 0, ',', '.') ?>₫</div>
                                                    <?php if ($op !== null && $op > $price): ?>
                                                        <div class="small text-muted text-decoration-line-through"><?= number_format($op, 0, ',', '.') ?>₫</div>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= (int)($it['stock'] ?? 0) ?></td>
                                                <td class="text-end">
                                                    <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/admin/edit-product/<?= $pId ?>" title="Sửa sản phẩm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form method="POST" action="<?= BASE_URL ?>/admin/flashsale/delete/<?= $id ?>?date=<?= urlencode($date ?? date('Y-m-d')) ?>" class="d-inline">
                                                        <?= \Core\Csrf::field() ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa item này khỏi Flash Sale?')" title="Xóa">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="p-3 d-flex justify-content-end gap-2">
                                <button class="btn btn-primary" <?= !($dbReady ?? true) ? 'disabled' : '' ?>>
                                    <i class="bi bi-save"></i> Lưu thay đổi
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Flash Sale - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
