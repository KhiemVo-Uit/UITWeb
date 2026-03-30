<?php ob_start(); ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <i class="bi bi-box-seam"></i> Quản lý sản phẩm
        </h1>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/admin/products/trash" class="btn btn-outline-secondary">
                <i class="bi bi-trash"></i> Thùng rác
                <?php if (isset($trashCount) && (int)$trashCount > 0): ?>
                    <span class="badge bg-secondary ms-1"><?= (int)$trashCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>/admin/add-product" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Thêm sản phẩm
            </a>
        </div>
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
                                <th>Trạng thái</th>
                                <th>Giá</th>
                                <th>Tồn kho</th>
                                <th>Nhà cung cấp</th>
                                <th>Ngày tạo</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= $product['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($product['name']) ?></strong>
                                    </td>
                                    <td>
                                        <code><?= htmlspecialchars($product['sku'] ?? 'N/A') ?></code>
                                    </td>
                                    <td>
                                        <?php $isActive = (int)($product['is_active'] ?? 1); ?>
                                        <span class="badge bg-<?= $isActive ? 'success' : 'secondary' ?>">
                                            <?= $isActive ? 'Đang bán' : 'Ngừng bán' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-success fw-bold">
                                            <?= number_format($product['price'], 0, ',', '.') ?> VNĐ
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                                            <?= $product['stock'] ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($product['supplier_name'] ?? 'N/A') ?></td>
                                    <td><?= date('d/m/Y', strtotime($product['created_at'])) ?></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                            <a href="<?= BASE_URL ?>/admin/edit-product/<?= (int)$product['id'] ?>" class="btn btn-sm btn-primary" title="Sửa">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- Nhập hàng -->
                                            <form action="<?= BASE_URL ?>/admin/update-stock" method="POST" class="d-inline-flex" style="gap:6px; align-items:center">
                                                <?= \Core\Csrf::field() ?>
                                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                                <input type="number" name="quantity" min="1" class="form-control form-control-sm" style="width:90px" placeholder="+SL">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Nhập hàng">
                                                    <i class="bi bi-box-arrow-in-down"></i>
                                                </button>
                                            </form>

                                            <!-- Ngừng/Mở bán -->
                                            <form action="<?= BASE_URL ?>/admin/toggle-selling" method="POST" class="d-inline">
                                                <?= \Core\Csrf::field() ?>
                                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                                <input type="hidden" name="is_active" value="<?= $isActive ? 0 : 1 ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="<?= $isActive ? 'Ngừng bán' : 'Mở bán' ?>" onclick="return confirm('Bạn chắc chắn muốn <?= $isActive ? 'ngừng bán' : 'mở bán' ?> sản phẩm này?')">
                                                    <i class="bi bi-power"></i>
                                                </button>
                                            </form>

                                            <!-- Xóa mềm (POST + CSRF) -->
                                            <form action="<?= BASE_URL ?>/admin/delete-product/<?= (int)$product['id'] ?>" method="POST" class="d-inline">
                                                <?= \Core\Csrf::field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Đưa vào thùng rác"
                                                        onclick="return confirm('Xóa mềm: đưa sản phẩm vào thùng rác?')">
                                                    <i class="bi bi-trash"></i>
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
            <i class="bi bi-info-circle"></i> Chưa có sản phẩm nào
        </div>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
$title = 'Quản lý sản phẩm - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
