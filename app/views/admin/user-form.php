<?php ob_start(); ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">
                        <i class="bi bi-<?= $user ? 'pencil' : 'person-plus' ?>"></i>
                        <?= $user ? 'Sửa người dùng' : 'Thêm người dùng mới' ?>
                    </h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= BASE_URL ?>/admin/save-user">
                        <?= \Core\Csrf::field() ?>
                        <?php if ($user): ?>
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="fullname" class="form-label">
                                <i class="bi bi-person"></i> Họ tên *
                            </label>
                            <input type="text" class="form-control" id="fullname" name="fullname" 
                                   value="<?= htmlspecialchars($user['fullname'] ?? $_SESSION['old']['fullname'] ?? '') ?>" 
                                   placeholder="Nguyễn Văn A" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Email *
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($user['email'] ?? $_SESSION['old']['email'] ?? '') ?>" 
                                       placeholder="email@example.com" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Số điện thoại *
                                </label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($user['phone'] ?? $_SESSION['old']['phone'] ?? '') ?>" 
                                       placeholder="0123456789" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="bi bi-geo-alt"></i> Địa chỉ
                            </label>
                            <textarea class="form-control" id="address" name="address" rows="2" 
                                      placeholder="Số nhà, đường, quận, thành phố"><?= htmlspecialchars($user['address'] ?? $_SESSION['old']['address'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">
                                    <i class="bi bi-shield-check"></i> Vai trò *
                                </label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="customer" <?= ($user['role'] ?? $_SESSION['old']['role'] ?? '') === 'customer' ? 'selected' : '' ?>>
                                        <i class="bi bi-person"></i> Khách hàng
                                    </option>
                                    <option value="admin" <?= ($user['role'] ?? $_SESSION['old']['role'] ?? '') === 'admin' ? 'selected' : '' ?>>
                                        <i class="bi bi-person-badge"></i> Admin
                                    </option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Mật khẩu 
                                    <?= $user ? '<small class="text-muted">(để trống nếu không đổi)</small>' : '*' ?>
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       minlength="6" placeholder="Ít nhất 6 ký tự" <?= $user ? '' : 'required' ?>>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="<?= BASE_URL ?>/admin/users" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Hủy
                            </a>
                            <button type="submit" class="btn btn-info text-white">
                                <i class="bi bi-check-circle"></i> 
                                <?= $user ? 'Cập nhật' : 'Thêm mới' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
unset($_SESSION['old']);
$content = ob_get_clean();
$title = ($user ? 'Sửa' : 'Thêm') . ' người dùng - Admin';
require_once APP_PATH . '/views/layouts/admin.php';
?>
