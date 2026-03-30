<?php
ob_start();
?>

<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h3 class="mb-0 fw-bold"><i class="bi bi-images text-primary"></i> Quản lý Banner trang chủ</h3>
            <p class="text-muted mb-0">Admin có thể thay đổi banner chính (carousel) và banner phụ (side) hiển thị trên trang chủ.</p>
        </div>
        <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/">
            <i class="bi bi-arrow-left"></i> Về trang chủ
        </a>
    </div>

    <div class="alert alert-info">
        <div class="fw-semibold mb-1"><i class="bi bi-folder2-open"></i> Ảnh upload sẽ được lưu vào thư mục <code>/images/banner</code></div>
        <div class="small">
            Gợi ý kích thước:
            <ul class="mb-0">
                <li><strong>Main carousel</strong>: <code>1760×484</code> (tỷ lệ ~ 6:1)</li>
                <li><strong>Side banner</strong>: <code>880×234</code> (tỷ lệ ~ 3.1:1)</li>
            </ul>
        </div>
    </div>

    <form action="<?= BASE_URL ?>/admin/banners/save" method="POST" enctype="multipart/form-data">
        <?= \Core\Csrf::field() ?>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabMain" type="button" role="tab">
                    <i class="bi bi-sliders"></i> Banner chính (Carousel)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSide" type="button" role="tab">
                    <i class="bi bi-columns-gap"></i> Banner phụ (Side)
                </button>
            </li>
        </ul>

        <div class="tab-content border border-top-0 rounded-bottom p-3 bg-white">

            <!-- MAIN -->
            <div class="tab-pane fade show active" id="tabMain" role="tabpanel">
                <div class="row g-3">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <?php $row = $mainBySlot[$i] ?? null; ?>
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <div class="fw-bold"><i class="bi bi-image"></i> Main banner #<?= $i ?></div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="main_<?= $i ?>_active"
                                            name="main_<?= $i ?>_active" <?= (!empty($row) && (int)$row['is_active'] === 1) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="main_<?= $i ?>_active">Hiển thị</label>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <div class="border rounded-3 overflow-hidden bg-light" style="height: 120px;">
                                                <?php if (!empty($row['image_url'])): ?>
                                                    <img src="<?= htmlspecialchars(banner_image_url($row['image_url'])) ?>" alt="preview" style="width:100%;height:100%;object-fit:cover;">
                                                <?php else: ?>
                                                    <div class="h-100 d-flex align-items-center justify-content-center text-muted">
                                                        Chưa có ảnh
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="small text-muted mt-2">Kích thước gợi ý: <code>1760×484</code></div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="mb-2">
                                                <label class="form-label">Ảnh banner (JPG/PNG/WEBP)</label>
                                                <input type="file" class="form-control" name="main_<?= $i ?>_image" accept="image/*">
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-md-7">
                                                    <label class="form-label">Link khi click (tuỳ chọn)</label>
                                                    <input type="text" class="form-control" name="main_<?= $i ?>_link"
                                                        value="<?= htmlspecialchars($row['link_url'] ?? '') ?>" placeholder="Ví dụ: <?= BASE_URL ?>/products">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label">Tiêu đề/ALT (tuỳ chọn)</label>
                                                    <input type="text" class="form-control" name="main_<?= $i ?>_title"
                                                        value="<?= htmlspecialchars($row['title'] ?? '') ?>" placeholder="Banner <?= $i ?>">
                                                </div>
                                            </div>
                                            <?php if (!empty($row['image_url'])): ?>
                                                <div class="mt-2 small text-muted">Đang dùng: <code><?= htmlspecialchars($row['image_url']) ?></code></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- SIDE -->
            <div class="tab-pane fade" id="tabSide" role="tabpanel">
                <div class="row g-3">
                    <?php for ($i = 1; $i <= 2; $i++): ?>
                        <?php $row = $sideBySlot[$i] ?? null; ?>
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <div class="fw-bold"><i class="bi bi-image"></i> Side banner #<?= $i ?></div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="side_<?= $i ?>_active"
                                            name="side_<?= $i ?>_active" <?= (!empty($row) && (int)$row['is_active'] === 1) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="side_<?= $i ?>_active">Hiển thị</label>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 align-items-center">
                                        <div class="col-md-4">
                                            <div class="border rounded-3 overflow-hidden bg-light" style="height: 120px;">
                                                <?php if (!empty($row['image_url'])): ?>
                                                    <img src="<?= htmlspecialchars(banner_image_url($row['image_url'])) ?>" alt="preview" style="width:100%;height:100%;object-fit:cover;">
                                                <?php else: ?>
                                                    <div class="h-100 d-flex align-items-center justify-content-center text-muted">
                                                        Chưa có ảnh
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="small text-muted mt-2">Kích thước gợi ý: <code>880×234</code></div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="mb-2">
                                                <label class="form-label">Ảnh banner (JPG/PNG/WEBP)</label>
                                                <input type="file" class="form-control" name="side_<?= $i ?>_image" accept="image/*">
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-md-7">
                                                    <label class="form-label">Link khi click (tuỳ chọn)</label>
                                                    <input type="text" class="form-control" name="side_<?= $i ?>_link"
                                                        value="<?= htmlspecialchars($row['link_url'] ?? '') ?>" placeholder="Ví dụ: <?= BASE_URL ?>/products">
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label">Tiêu đề/ALT (tuỳ chọn)</label>
                                                    <input type="text" class="form-control" name="side_<?= $i ?>_title"
                                                        value="<?= htmlspecialchars($row['title'] ?? '') ?>" placeholder="Side <?= $i ?>">
                                                </div>
                                            </div>
                                            <?php if (!empty($row['image_url'])): ?>
                                                <div class="mt-2 small text-muted">Đang dùng: <code><?= htmlspecialchars($row['image_url']) ?></code></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

        </div>

        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Lưu thay đổi
            </button>
            <a href="<?= BASE_URL ?>/admin/banners" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise"></i> Tải lại
            </a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
$title = 'Admin - Quản lý Banner';
require_once APP_PATH . '/views/layouts/admin.php';
?>
