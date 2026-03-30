<?php ob_start(); ?>

<div class="container mt-4">
    <div class="p-3 rounded mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h2 class="m-0 text-white"><i class="bi bi-person-circle"></i> Hồ sơ của tôi</h2>
        <small class="text-white-50">Quản lý thông tin cá nhân, sổ địa chỉ và bảo mật tài khoản</small>
    </div>

    <div class="row g-4">
        <!-- Left: avatar + quick info -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <?php
                        $avatar = $user['avatar'] ?? '';
                        $avatarUrl = $avatar ? (BASE_URL . $avatar) : '';
                    ?>
                    <div class="profile-avatar-wrap mx-auto mb-3">
                        <?php if (!empty($avatarUrl)): ?>
                            <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar" class="profile-avatar-img">
                        <?php else: ?>
                            <div class="profile-avatar-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h5 class="mb-1"><?= htmlspecialchars($user['fullname'] ?? 'N/A') ?></h5>
                    <div class="text-muted small mb-3"><?= htmlspecialchars($user['email'] ?? '') ?></div>

                    <form id="avatarForm" method="POST" action="<?= BASE_URL ?>/user/upload-avatar" enctype="multipart/form-data" class="d-inline">
                        <?= \Core\Csrf::field() ?>
                        <input id="avatarInput" type="file" name="avatar" accept="image/*" class="d-none">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('avatarInput').click()">
                            <i class="bi bi-camera"></i> Đổi ảnh đại diện
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-start small">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-telephone me-2 text-muted"></i>
                            <div><strong>SĐT:</strong> <?= htmlspecialchars($user['phone'] ?? '—') ?></div>
                        </div>

                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-calendar3 me-2 text-muted"></i>
                            <div><strong>Ngày sinh:</strong> <?= !empty($user['dob']) ? htmlspecialchars($user['dob']) : '—' ?></div>
                        </div>

                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-gender-ambiguous me-2 text-muted"></i>
                            <div>
                                <strong>Giới tính:</strong>
                                <?php
                                    $g = $user['gender'] ?? '';
                                    $gText = $g === 'male' ? 'Nam' : ($g === 'female' ? 'Nữ' : ($g === 'other' ? 'Khác' : '—'));
                                ?>
                                <?= htmlspecialchars($gText) ?>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <i class="bi bi-geo-alt me-2 text-muted mt-1"></i>
                            <div>
                                <strong>Địa chỉ mặc định:</strong><br>
                                <?php if (!empty($defaultAddress)): ?>
                                    <span><?= htmlspecialchars($defaultAddress['receiver_name'] ?? '') ?> • <?= htmlspecialchars($defaultAddress['receiver_phone'] ?? '') ?></span><br>
                                    <span><?= htmlspecialchars($defaultAddress['address_line'] ?? '') ?></span>
                                    <?php if (!empty($defaultAddress['ward'])): ?>, <?= htmlspecialchars($defaultAddress['ward']) ?><?php endif; ?>
                                    <?php if (!empty($defaultAddress['district'])): ?>, <?= htmlspecialchars($defaultAddress['district']) ?><?php endif; ?>
                                    <?php if (!empty($defaultAddress['city'])): ?>, <?= htmlspecialchars($defaultAddress['city']) ?><?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Chưa có địa chỉ giao hàng. Vui lòng thêm ở tab “Thông tin cá nhân”.</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="fw-bold"><i class="bi bi-receipt"></i> 5 đơn gần nhất</div>
                            <div class="text-muted small">Xem nhanh lịch sử mua hàng</div>
                        </div>
                        <a href="<?= BASE_URL ?>/orders" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
                    </div>

                    <div class="mt-3">
                        <?php if (empty($recentOrders)): ?>
                            <div class="text-muted small">Bạn chưa có đơn hàng nào.</div>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $o): ?>
                                <div class="d-flex align-items-start justify-content-between py-2 border-bottom">
                                    <div>
                                        <div class="fw-semibold">#<?= (int)$o['id'] ?></div>
                                        <div class="text-muted small">
                                            <?= htmlspecialchars($o['created_at'] ?? '') ?>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold text-danger"><?= number_format((float)($o['total_amount'] ?? 0), 0, ',', '.') ?> VNĐ</div>
                                        <a class="small" href="<?= BASE_URL ?>/orders/show/<?= (int)$o['id'] ?>">Chi tiết</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: tabs -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-info" data-bs-toggle="tab" data-bs-target="#pane-info" type="button" role="tab">
                                <i class="bi bi-person-lines-fill"></i> Thông tin cá nhân
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-orders" data-bs-toggle="tab" data-bs-target="#pane-orders" type="button" role="tab">
                                <i class="bi bi-bag-check"></i> Đơn hàng gần đây
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-security" data-bs-toggle="tab" data-bs-target="#pane-security" type="button" role="tab">
                                <i class="bi bi-shield-lock"></i> Bảo mật
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-4" id="profileTabsContent">
                        <!-- Personal info -->
                        <div class="tab-pane fade show active" id="pane-info" role="tabpanel" aria-labelledby="tab-info">
                            <h5 class="mb-3">Cập nhật thông tin</h5>

                            <form method="POST" action="<?= BASE_URL ?>/user/update-profile" class="row g-3">
                                <?= \Core\Csrf::field() ?>
                                <div class="col-md-6">
                                    <label class="form-label">Họ tên</label>
                                    <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Số điện thoại</label>
                                    <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Ngày sinh</label>
                                    <input type="date" name="dob" class="form-control" value="<?= htmlspecialchars($user['dob'] ?? '') ?>">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Giới tính</label>
                                    <select name="gender" class="form-select">
                                        <option value="">-- Chọn --</option>
                                        <option value="male" <?= ($user['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
                                        <option value="female" <?= ($user['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
                                        <option value="other" <?= ($user['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-save"></i> Lưu thay đổi
                                    </button>
                                </div>
                            </form>

                            <hr class="my-4">

                            <!-- Address book -->
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h5 class="m-0">Sổ địa chỉ giao hàng</h5>
                                <span class="text-muted small">Bạn có thể lưu nhiều địa chỉ</span>
                            </div>

                            <?php if (empty($addresses)): ?>
                                <div class="alert alert-light border small mb-3">
                                    Chưa có địa chỉ nào. Hãy thêm địa chỉ đầu tiên ở form phía dưới.
                                </div>
                            <?php else: ?>
                                <div class="row g-3 mb-3">
                                    <?php foreach ($addresses as $a): ?>
                                        <div class="col-12">
                                            <div class="border rounded p-3">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <div class="fw-semibold">
                                                            <?= htmlspecialchars($a['receiver_name'] ?? '') ?>
                                                            <span class="text-muted">• <?= htmlspecialchars($a['receiver_phone'] ?? '') ?></span>
                                                            <?php if ((int)($a['is_default'] ?? 0) === 1): ?>
                                                                <span class="badge bg-success ms-2">Mặc định</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="small">
                                                            <?= htmlspecialchars($a['address_line'] ?? '') ?>
                                                            <?php if (!empty($a['ward'])): ?>, <?= htmlspecialchars($a['ward']) ?><?php endif; ?>
                                                            <?php if (!empty($a['district'])): ?>, <?= htmlspecialchars($a['district']) ?><?php endif; ?>
                                                            <?php if (!empty($a['city'])): ?>, <?= htmlspecialchars($a['city']) ?><?php endif; ?>
                                                        </div>
                                                        <?php if (!empty($a['note'])): ?>
                                                            <div class="text-muted small mt-1"><?= htmlspecialchars($a['note']) ?></div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="d-flex gap-2">
                                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#editAddr<?= (int)$a['id'] ?>">
                                                            <i class="bi bi-pencil"></i> Sửa
                                                        </button>

                                                        <?php if ((int)($a['is_default'] ?? 0) !== 1): ?>
                                                            <form method="POST" action="<?= BASE_URL ?>/user/addresses/set-default" class="d-inline">
                                                                <?= \Core\Csrf::field() ?>
                                                                <input type="hidden" name="address_id" value="<?= (int)$a['id'] ?>">
                                                                <button class="btn btn-sm btn-outline-primary" type="submit">
                                                                    <i class="bi bi-star"></i> Đặt mặc định
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>

                                                        <form method="POST" action="<?= BASE_URL ?>/user/addresses/delete" class="d-inline" onsubmit="return confirm('Xóa địa chỉ này?');">
                                                            <?= \Core\Csrf::field() ?>
                                                            <input type="hidden" name="address_id" value="<?= (int)$a['id'] ?>">
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">
                                                                <i class="bi bi-trash"></i> Xóa
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <div class="collapse mt-3" id="editAddr<?= (int)$a['id'] ?>">
                                                    <form method="POST" action="<?= BASE_URL ?>/user/addresses/update" class="row g-2">
                                                        <?= \Core\Csrf::field() ?>
                                                        <input type="hidden" name="address_id" value="<?= (int)$a['id'] ?>">

                                                        <div class="col-md-6">
                                                            <label class="form-label small mb-1">Người nhận</label>
                                                            <input type="text" name="receiver_name" class="form-control" value="<?= htmlspecialchars($a['receiver_name'] ?? '') ?>" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small mb-1">SĐT người nhận</label>
                                                            <input type="tel" name="receiver_phone" class="form-control" value="<?= htmlspecialchars($a['receiver_phone'] ?? '') ?>" required>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label small mb-1">Địa chỉ (số nhà, đường...)</label>
                                                            <input type="text" name="address_line" class="form-control" value="<?= htmlspecialchars($a['address_line'] ?? '') ?>" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label small mb-1">Phường/Xã</label>
                                                            <input type="text" name="ward" class="form-control" value="<?= htmlspecialchars($a['ward'] ?? '') ?>">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label small mb-1">Quận/Huyện</label>
                                                            <input type="text" name="district" class="form-control" value="<?= htmlspecialchars($a['district'] ?? '') ?>">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label small mb-1">Tỉnh/TP</label>
                                                            <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($a['city'] ?? '') ?>" required>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label small mb-1">Ghi chú</label>
                                                            <input type="text" name="note" class="form-control" value="<?= htmlspecialchars($a['note'] ?? '') ?>">
                                                        </div>
                                                        <div class="col-12 d-flex align-items-center justify-content-between">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefault<?= (int)$a['id'] ?>" <?= (int)($a['is_default'] ?? 0) === 1 ? 'checked' : '' ?>>
                                                                <label class="form-check-label small" for="isDefault<?= (int)$a['id'] ?>">Đặt làm mặc định</label>
                                                            </div>
                                                            <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-save"></i> Lưu</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="border rounded p-3">
                                <h6 class="mb-3"><i class="bi bi-plus-circle"></i> Thêm địa chỉ mới</h6>
                                <form method="POST" action="<?= BASE_URL ?>/user/addresses/create" class="row g-2">
                                    <?= \Core\Csrf::field() ?>
                                    <div class="col-md-6">
                                        <label class="form-label small mb-1">Người nhận</label>
                                        <input type="text" name="receiver_name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small mb-1">SĐT người nhận</label>
                                        <input type="tel" name="receiver_phone" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small mb-1">Địa chỉ (số nhà, đường...)</label>
                                        <input type="text" name="address_line" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Phường/Xã</label>
                                        <input type="text" name="ward" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Quận/Huyện</label>
                                        <input type="text" name="district" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small mb-1">Tỉnh/TP</label>
                                        <input type="text" name="city" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small mb-1">Ghi chú</label>
                                        <input type="text" name="note" class="form-control" placeholder="Ví dụ: Giao giờ hành chính...">
                                    </div>
                                    <div class="col-12 d-flex align-items-center justify-content-between">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_default" value="1" id="newIsDefault">
                                            <label class="form-check-label small" for="newIsDefault">Đặt làm mặc định</label>
                                        </div>
                                        <button class="btn btn-success" type="submit">
                                            <i class="bi bi-check2-circle"></i> Thêm địa chỉ
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Recent orders -->
                        <div class="tab-pane fade" id="pane-orders" role="tabpanel" aria-labelledby="tab-orders">
                            <h5 class="mb-3">5 đơn hàng gần đây</h5>

                            <?php if (empty($recentOrders)): ?>
                                <div class="alert alert-light border">Bạn chưa có đơn hàng nào.</div>
                            <?php else: ?>
                                <?php
                                    $statusText = [
                                        'pending' => 'Chờ xử lý',
                                        'paid' => 'Đã thanh toán',
                                        'cancelled' => 'Đã hủy'
                                    ];
                                ?>
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Mã đơn</th>
                                                <th>Ngày đặt</th>
                                                <th>Trạng thái</th>
                                                <th class="text-end">Tổng tiền</th>
                                                <th class="text-end">Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentOrders as $o): ?>
                                                <?php
                                                    $st = $o['status'] ?? 'pending';
                                                    $text = $statusText[$st] ?? $st;
                                                    $badge = $st === 'paid' ? 'success' : ($st === 'cancelled' ? 'danger' : 'warning');
                                                ?>
                                                <tr>
                                                    <td>#<?= (int)$o['id'] ?></td>
                                                    <td><?= htmlspecialchars($o['created_at'] ?? '') ?></td>
                                                    <td><span class="badge bg-<?= $badge ?>"><?= htmlspecialchars($text) ?></span></td>
                                                    <td class="text-end fw-semibold text-danger"><?= number_format((float)($o['total_amount'] ?? 0), 0, ',', '.') ?> VNĐ</td>
                                                    <td class="text-end">
                                                        <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/orders/show/<?= (int)$o['id'] ?>">
                                                            Chi tiết
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <a href="<?= BASE_URL ?>/orders" class="btn btn-outline-secondary">Xem toàn bộ đơn hàng</a>
                            <?php endif; ?>
                        </div>

                        <!-- Security -->
                        <div class="tab-pane fade" id="pane-security" role="tabpanel" aria-labelledby="tab-security">
                            <h5 class="mb-3">Đổi mật khẩu</h5>

                            <form method="POST" action="<?= BASE_URL ?>/user/change-password" class="row g-3">
                                <?= \Core\Csrf::field() ?>
                                <div class="col-12">
                                    <label class="form-label">Mật khẩu hiện tại</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mật khẩu mới</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Xác nhận mật khẩu mới</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-warning" type="submit">
                                        <i class="bi bi-shield-lock"></i> Cập nhật mật khẩu
                                    </button>
                                </div>
                            </form>

                            <div class="alert alert-light border small mt-3 mb-0">
                                Gợi ý: Mật khẩu nên có tối thiểu 8 ký tự và kết hợp chữ + số để an toàn hơn.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-avatar-wrap{
    width: 120px; height: 120px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(102, 126, 234, 0.35);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    display:flex; align-items:center; justify-content:center;
    background: #f8f9fa;
}
.profile-avatar-img{
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.profile-avatar-placeholder{
    width: 100%;
    height: 100%;
    display:flex; align-items:center; justify-content:center;
    font-size: 48px;
    color: #6c757d;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const input = document.getElementById('avatarInput');
    const form = document.getElementById('avatarForm');
    if(input && form){
        input.addEventListener('change', function(){
            if(input.files && input.files.length > 0){
                form.submit();
            }
        });
    }
});
</script>

<?php 
$content = ob_get_clean();
$title = 'Hồ sơ - Shop Online';
require_once APP_PATH . '/views/layouts/main.php';
?>
