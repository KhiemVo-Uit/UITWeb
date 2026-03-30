<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-shop fs-1 text-primary"></i>
                    <h2 class="mt-2">Đăng nhập</h2>
                    <p class="text-muted">Vui lòng đăng nhập để tiếp tục</p>
                </div>
                
                <form method="POST" action="<?= BASE_URL ?>/auth/do-login">
                    <?= \Core\Csrf::field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email" 
                               placeholder="name@example.com" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Mật khẩu
                        </label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" 
                               placeholder="Nhập mật khẩu" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>
                        <a href="<?= BASE_URL ?>/auth/forgot-password" class="text-decoration-none small">
                            Quên mật khẩu?
                        </a>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                        </button>
                    </div>
                </form>
                
                <hr class="my-4">
                
                <p class="text-center mb-0">
                    Chưa có tài khoản? 
                    <a href="<?= BASE_URL ?>/auth/register" class="text-decoration-none">
                        <strong>Đăng ký ngay</strong>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
$title = 'Đăng nhập - Shop Online';
require_once APP_PATH . '/views/layouts/auth.php';
?>
