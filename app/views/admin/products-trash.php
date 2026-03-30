<?php ob_start(); ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <i class="bi bi-trash"></i> Thùng rác sản phẩm
        </h1>
        <a href="<?= BASE_URL ?>/admin/products" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <?php if (!empty($products)): ?>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tên sản phẩm</th>
                                <th>SKU</th>
                                <th>Giá</th>
                                <th>Tồn kho</th>
                                <th>Ngày xóa</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= (int)$product['id'] ?></td>
                                    <td><strong><?= htmlspecialchars($product['name'] ?? '') ?></strong></td>
                                    <td><code><?= htmlspecialchars($product['sku'] ?? 'N/A') ?></code></td>
                                    <td class="text-success fw-bold"><?= number_format((float)$product['price'], 0, ',', '.') ?> VNĐ</td>
                                    <td><span class="badge bg-<?= ((int)($product['stock'] ?? 0)) > 0 ? 'success' : 'danger' ?>"><?= (int)($product['stock'] ?? 0) ?></span></td>
                                    <td><?= !empty($product['deleted_at']) ? date('d/m/Y H:i', strtotime($product['deleted_at'])) : 'N/A' ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1 justify-content-end">
                                            <form action="<?= BASE_URL ?>/admin/restore-product/<?= (int)$product['id'] ?>" method="POST" class="d-inline">
                                                <?= \Core\Csrf::field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Khôi phục"
                                                    onclick="return confirm('Khôi phục sản phẩm này?')">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            </form>
                                            <form action="<?= BASE_URL ?>/admin/force-delete-product/<?= (int)$product['id'] ?>" method="POST" class="d-inline">
                                                <?= \Core\Csrf::field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa vĩnh viễn"
                                                    onclick="return confirm('XÓA VĨNH VIỄN sản phẩm này? Hành động không thể hoàn tác!')">
                                                    <i class="bi bi-x-octagon"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Thùng rác đang trống.
        </div>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
$title = 'Thùng rác sản phẩm - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
