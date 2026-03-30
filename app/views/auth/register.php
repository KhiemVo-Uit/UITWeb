<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill fs-1 text-success"></i>
                    <h2 class="mt-2">Đăng ký tài khoản</h2>
                    <p class="text-muted">Tạo tài khoản mới để bắt đầu mua sắm</p>
                </div>
                
                <form method="POST" action="<?= BASE_URL ?>/auth/do-register">
                    <?= \Core\Csrf::field() ?>
                    <div class="mb-3">
                        <label for="fullname" class="form-label">
                            <i class="bi bi-person"></i> Họ tên *
                        </label>
                        <input type="text" class="form-control" id="fullname" name="fullname" 
                               value="<?= htmlspecialchars($_SESSION['old']['fullname'] ?? '') ?>" 
                               placeholder="Nguyễn Văn A" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i> Email *
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>" 
                                   placeholder="email@example.com" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">
                                <i class="bi bi-telephone"></i> Số điện thoại *
                            </label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($_SESSION['old']['phone'] ?? '') ?>" 
                                   placeholder="0123456789" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">
                            <i class="bi bi-geo-alt"></i> Địa chỉ
                        </label>
                        <textarea class="form-control" id="address" name="address" rows="2" 
                                  placeholder="Số nhà, đường, quận, thành phố"><?= htmlspecialchars($_SESSION['old']['address'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i> Mật khẩu *
                            </label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Ít nhất 6 ký tự" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">
                                <i class="bi bi-lock-fill"></i> Xác nhận mật khẩu *
                            </label>
                            <input type="password" class="form-control" id="confirm_password" 
                                   name="confirm_password" placeholder="Nhập lại mật khẩu" required>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-person-check"></i> Đăng ký
                        </button>
                    </div>
                </form>
                
                <hr class="my-4">
                
                <p class="text-center mb-0">
                    Đã có tài khoản? 
                    <a href="<?= BASE_URL ?>/auth/login" class="text-decoration-none">
                        <strong>Đăng nhập ngay</strong>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php 
unset($_SESSION['old']);
$content = ob_get_clean();
$title = 'Đăng ký - Shop Online';
require_once APP_PATH . '/views/layouts/auth.php';
?>
