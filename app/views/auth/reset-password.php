<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-key fs-1 text-primary"></i>
                    <h2 class="mt-2">Đặt lại mật khẩu</h2>
                    <p class="text-muted mb-0">Tạo mật khẩu mới cho tài khoản</p>
                </div>

                <form method="POST" action="<?= BASE_URL ?>/auth/do-reset-password">
                    <?= \Core\Csrf::field() ?>
                    <input type="hidden" name="email" value="<?= htmlspecialchars($email ?? '') ?>">
                    <input type="hidden" name="selector" value="<?= htmlspecialchars($selector ?? '') ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control form-control-lg" value="<?= htmlspecialchars($email ?? '') ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Mật khẩu mới
                        </label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Nhập mật khẩu mới" required>
                        <div class="form-text">Tối thiểu 6 ký tự.</div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">
                            <i class="bi bi-lock-fill"></i> Xác nhận mật khẩu
                        </label>
                        <input type="password" class="form-control form-control-lg" id="confirm_password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check2-circle"></i> Cập nhật mật khẩu
                        </button>
                    </div>
                </form>

                <hr class="my-4">

                <p class="text-center mb-0">
                    <a href="<?= BASE_URL ?>/auth/login" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Quay lại đăng nhập
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Đặt lại mật khẩu - Shop Online';
require_once APP_PATH . '/views/layouts/auth.php';
?>
