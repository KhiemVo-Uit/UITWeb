<?php ob_start(); ?>
<?php
// Chuẩn hoá dữ liệu để hiển thị form
$specData = [];
$specRaw = $product['specifications'] ?? '';
if (!empty($specRaw)) {
    $decoded = json_decode($specRaw, true);
    if (is_array($decoded)) {
        // Nếu là list (numeric keys) -> gom vào 1 nhóm mặc định
        $isList = array_keys($decoded) === range(0, count($decoded) - 1);
        $specData = $isList ? ['Thông số kỹ thuật' => $decoded] : $decoded;
    }
}
if (empty($specData)) {
    $specData = [
        'Màn hình' => [
            ['name' => 'Công nghệ màn hình', 'value' => ''],
            ['name' => 'Độ phân giải', 'value' => ''],
            ['name' => 'Màn hình rộng', 'value' => ''],
        ]
    ];
}

$featuresText = '';
$featuresRaw = $product['features'] ?? '';
if (!empty($featuresRaw)) {
    $decoded = json_decode($featuresRaw, true);
    if (is_array($decoded)) {
        // Nếu là mảng string -> ghép mỗi dòng 1 bullet
        $allStrings = true;
        foreach ($decoded as $v) {
            if (!is_string($v)) { $allStrings = false; break; }
        }
        $featuresText = $allStrings ? implode("\n", $decoded) : json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    } else {
        $featuresText = (string)$featuresRaw;
    }
} else {
    // fallback: nếu admin đang dùng description như mô tả chi tiết
    $featuresText = '';
}
?>


<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-<?= $product ? 'pencil' : 'plus-circle' ?>"></i>
                        <?= $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?>
                    </h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= BASE_URL ?>/admin/save-product" enctype="multipart/form-data">
                        <?= \Core\Csrf::field() ?>
                        <?php if ($product): ?>
                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên sản phẩm *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($product['name'] ?? $_SESSION['old']['name'] ?? '') ?>" 
                                   placeholder="Nhập tên sản phẩm" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="sku" class="form-label">SKU (Mã sản phẩm)</label>
                            <input type="text" class="form-control" id="sku" name="sku" 
                                   value="<?= htmlspecialchars($product['sku'] ?? $_SESSION['old']['sku'] ?? '') ?>" 
                                   placeholder="VD: PROD-001">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="category_id" class="form-label">Danh mục *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    <?php foreach (($categories ?? []) as $cat): ?>
                                        <?php
                                            $selectedId = $product['category_id'] ?? ($_SESSION['old']['category_id'] ?? '');
                                            $isSelected = ((string)$selectedId !== '' && (int)$selectedId === (int)$cat['id']);
                                        ?>
                                        <option value="<?= (int)$cat['id'] ?>" <?= $isSelected ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="supplier_name" class="form-label">Nhà cung cấp</label>
                                <input type="text" class="form-control" id="supplier_name" name="supplier_name"
                                       value="<?= htmlspecialchars($product['supplier_name'] ?? $_SESSION['old']['supplier_name'] ?? '') ?>"
                                       placeholder="VD: Apple / Samsung / ...">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="is_active" class="form-label">Trạng thái</label>
                                <?php $activeVal = (string)($product['is_active'] ?? ($_SESSION['old']['is_active'] ?? '1')); ?>
                                <select class="form-select" id="is_active" name="is_active">
                                    <option value="1" <?= $activeVal !== '0' ? 'selected' : '' ?>>Đang kinh doanh</option>
                                    <option value="0" <?= $activeVal === '0' ? 'selected' : '' ?>>Ngừng kinh doanh</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Mô tả</label>
                            <textarea class="form-control" id="description" name="description" rows="4" 
                                      placeholder="Mô tả chi tiết về sản phẩm"><?= htmlspecialchars($product['description'] ?? $_SESSION['old']['description'] ?? '') ?></textarea>
                        </div>
                        
                        
                        <!-- Mô tả chi tiết (TAB) -->
                        <div class="mb-3">
                            <label for="features_text" class="form-label">Mô tả sản phẩm (Tab)</label>
                            <textarea class="form-control" id="features_text" rows="6"
                                      placeholder="Gợi ý: mỗi dòng là 1 gạch đầu dòng (bullet).\nHoặc bạn có thể dán JSON (array/object) nếu muốn mô tả nâng cao."><?= htmlspecialchars($featuresText) ?></textarea>
                            <input type="hidden" name="features" id="features_json">
                            <div class="form-text">
                                Nội dung này sẽ hiển thị ở tab <strong>Mô tả sản phẩm</strong> trên trang chi tiết.
                            </div>
                        </div>

                        <!-- Thông số kỹ thuật (TAB) -->
                        <div class="mb-3">
                            <label class="form-label">Thông số kỹ thuật (Tab)</label>
                            <input type="hidden" name="specifications" id="specifications_json">

                            <div id="specGroups">
                                <?php foreach ($specData as $groupName => $items): ?>
                                    <div class="border rounded p-3 mb-3 spec-group">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="flex-grow-1">
                                                <label class="form-label mb-1">Tên nhóm</label>
                                                <input type="text" class="form-control form-control-sm spec-group-name"
                                                       value="<?= htmlspecialchars((string)$groupName) ?>" placeholder="VD: Màn hình, Camera sau, ...">
                                            </div>
                                            <button type="button" class="btn btn-outline-danger btn-sm ms-2 mt-4 btn-remove-group">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-sm align-middle mb-2">
                                                <thead class="table-light">
                                                <tr>
                                                    <th style="width: 45%;">Tên thông số</th>
                                                    <th style="width: 45%;">Giá trị</th>
                                                    <th class="text-end" style="width: 10%;">Xóa</th>
                                                </tr>
                                                </thead>
                                                <tbody class="spec-items">
                                                <?php foreach (($items ?? []) as $it): ?>
                                                    <?php
                                                    $n = is_array($it) ? ($it['name'] ?? ($it['label'] ?? '')) : '';
                                                    $v = is_array($it) ? ($it['value'] ?? ($it['content'] ?? '')) : '';
                                                    ?>
                                                    <tr class="spec-row">
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm spec-name"
                                                                   value="<?= htmlspecialchars((string)$n) ?>" placeholder="VD: Công nghệ màn hình">
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control form-control-sm spec-value"
                                                                   value="<?= htmlspecialchars((string)$v) ?>" placeholder="VD: Super Retina XDR OLED">
                                                        </td>
                                                        <td class="text-end">
                                                            <button type="button" class="btn btn-outline-secondary btn-sm btn-remove-row">
                                                                <i class="bi bi-x-lg"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <button type="button" class="btn btn-outline-primary btn-sm btn-add-row">
                                            <i class="bi bi-plus-lg me-1"></i>Thêm dòng
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button type="button" class="btn btn-primary btn-sm" id="btnAddGroup">
                                <i class="bi bi-plus-circle me-1"></i>Thêm nhóm thông số
                            </button>
                            <div class="form-text">
                                Mẹo: tạo nhóm giống ảnh mẫu (Màn hình / Bộ nhớ &amp; Lưu trữ / Pin &amp; sạc / ...). Khi hiển thị, hệ thống sẽ tự chia 2 cột.
                            </div>
                        </div>
<div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="price" class="form-label">Giá bán (VNĐ) *</label>
                                <input type="number" class="form-control" id="price" name="price" 
                                       min="0" step="1000"
                                       value="<?= $product['price'] ?? $_SESSION['old']['price'] ?? '' ?>" 
                                       placeholder="100000" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="original_price" class="form-label">Giá gốc (VNĐ)</label>
                                <input type="number" class="form-control" id="original_price" name="original_price" 
                                       min="0" step="1000"
                                       value="<?= $product['original_price'] ?? $_SESSION['old']['original_price'] ?? '' ?>" 
                                       placeholder="(Không bắt buộc)">
                                <div class="form-text">Nếu có khuyến mãi: nhập giá gốc &gt;= giá bán.</div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="stock" class="form-label">Số lượng tồn kho *</label>
                                <input type="number" class="form-control" id="stock" name="stock" 
                                       min="0"
                                       value="<?= $product['stock'] ?? $_SESSION['old']['stock'] ?? '' ?>" 
                                       placeholder="10" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Ảnh đại diện</label>
                                <?php if (!empty($product['image_url'])): ?>
                                    <div class="mb-2">
                                        <img src="<?= product_image_url($product['image_url']) ?>" alt="preview" style="max-height: 120px;" class="img-thumbnail">
                                        <div class="form-text">Ảnh hiện tại. Chọn file mới để thay thế.</div>
                                    </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="<?= BASE_URL ?>/admin/products" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Hủy
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> 
                                <?= $product ? 'Cập nhật' : 'Thêm mới' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
(function () {
    function el(html) {
        var t = document.createElement('template');
        t.innerHTML = html.trim();
        return t.content.firstChild;
    }

    function addRow(groupEl, nameVal = '', valueVal = '') {
        var tbody = groupEl.querySelector('.spec-items');
        var row = el(`
            <tr class="spec-row">
                <td><input type="text" class="form-control form-control-sm spec-name" placeholder="VD: Công nghệ màn hình"></td>
                <td><input type="text" class="form-control form-control-sm spec-value" placeholder="VD: Super Retina XDR OLED"></td>
                <td class="text-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm btn-remove-row"><i class="bi bi-x-lg"></i></button>
                </td>
            </tr>
        `);
        row.querySelector('.spec-name').value = nameVal || '';
        row.querySelector('.spec-value').value = valueVal || '';
        tbody.appendChild(row);
    }

    function addGroup(groupName = 'Nhóm mới') {
        var container = document.getElementById('specGroups');
        var group = el(`
            <div class="border rounded p-3 mb-3 spec-group">
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-grow-1">
                        <label class="form-label mb-1">Tên nhóm</label>
                        <input type="text" class="form-control form-control-sm spec-group-name" placeholder="VD: Màn hình, Camera sau, ...">
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-sm ms-2 mt-4 btn-remove-group">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-2">
                        <thead class="table-light">
                            <tr>
                                <th style="width:45%;">Tên thông số</th>
                                <th style="width:45%;">Giá trị</th>
                                <th class="text-end" style="width:10%;">Xóa</th>
                            </tr>
                        </thead>
                        <tbody class="spec-items"></tbody>
                    </table>
                </div>

                <button type="button" class="btn btn-outline-primary btn-sm btn-add-row">
                    <i class="bi bi-plus-lg me-1"></i>Thêm dòng
                </button>
            </div>
        `);
        group.querySelector('.spec-group-name').value = groupName || '';
        container.appendChild(group);
        addRow(group); // default 1 row
    }

    document.addEventListener('click', function (e) {
        var addRowBtn = e.target.closest('.btn-add-row');
        if (addRowBtn) {
            var groupEl = addRowBtn.closest('.spec-group');
            if (groupEl) addRow(groupEl);
        }

        var removeRowBtn = e.target.closest('.btn-remove-row');
        if (removeRowBtn) {
            var row = removeRowBtn.closest('.spec-row');
            if (row) row.remove();
        }

        var removeGroupBtn = e.target.closest('.btn-remove-group');
        if (removeGroupBtn) {
            var g = removeGroupBtn.closest('.spec-group');
            if (g) g.remove();
        }
    });

    var btnAddGroup = document.getElementById('btnAddGroup');
    if (btnAddGroup) {
        btnAddGroup.addEventListener('click', function () {
            addGroup('Nhóm mới');
        });
    }

    // Serialize before submit
    var form = document.querySelector('form[action$="/admin/save-product"]');
    if (form) {
        form.addEventListener('submit', function () {
            // Specifications -> JSON object: { groupName: [ {name,value}, ... ] }
            var specObj = {};
            document.querySelectorAll('#specGroups .spec-group').forEach(function (groupEl) {
                var gname = (groupEl.querySelector('.spec-group-name')?.value || '').trim();
                if (!gname) return;

                var items = [];
                groupEl.querySelectorAll('.spec-row').forEach(function (row) {
                    var n = (row.querySelector('.spec-name')?.value || '').trim();
                    var v = (row.querySelector('.spec-value')?.value || '').trim();
                    if (!n && !v) return;
                    items.push({ name: n, value: v });
                });

                if (items.length) specObj[gname] = items;
            });

            document.getElementById('specifications_json').value = JSON.stringify(specObj);

            // Features -> JSON array (lines) OR raw JSON if user pasted JSON
            var raw = (document.getElementById('features_text')?.value || '').trim();
            var featuresOut = [];
            if (raw) {
                var first = raw[0];
                if (first === '[' || first === '{') {
                    try {
                        var parsed = JSON.parse(raw);
                        document.getElementById('features_json').value = JSON.stringify(parsed);
                        return;
                    } catch (err) {
                        // fall through to line-split
                    }
                }
                raw.split(/\r?\n/).forEach(function (line) {
                    var t = line.trim();
                    if (t) featuresOut.push(t);
                });
            }
            document.getElementById('features_json').value = JSON.stringify(featuresOut);
        });
    }
})();
</script>

<?php 
unset($_SESSION['old']);
$content = ob_get_clean();
$title = ($product ? 'Sửa' : 'Thêm') . ' sản phẩm - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
