<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card shadow">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock fs-1 text-primary"></i>
                    <h2 class="mt-2">Quên mật khẩu</h2>
                    <p class="text-muted mb-0">Nhập email để nhận link đặt lại mật khẩu</p>
                </div>

                <form method="POST" action="<?= BASE_URL ?>/auth/send-reset-link">
                    <?= \Core\Csrf::field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control form-control-lg" id="email" name="email"
                               placeholder="name@example.com" required>
                        <div class="form-text">
                            Vì lý do bảo mật, hệ thống sẽ luôn báo "đã gửi" dù email có tồn tại hay không.
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send"></i> Gửi link đặt lại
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
$title = 'Quên mật khẩu - Shop Online';
require_once APP_PATH . '/views/layouts/auth.php';
?>
