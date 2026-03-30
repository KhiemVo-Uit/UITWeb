<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once CORE_PATH . '/Validator.php';
require_once CORE_PATH . '/Mailer.php';
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/PasswordReset.php';
require_once APP_PATH . '/models/RememberToken.php';

use App\Models\User;
use App\Models\PasswordReset;
use App\Models\RememberToken;

/**
 * Controller xác thực (đăng nhập/đăng ký/quên mật khẩu)
 */
class AuthController extends \BaseController
{
    private $userModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->userModel = new User();
    }

    /**
     * Hiển thị form đăng nhập
     */
    public function loginAction()
    {
        if ($this->isAuthenticated()) {
            $this->redirect(BASE_URL . '/');
        }

        $this->view('auth/login');
    }

    /**
     * Xử lý đăng nhập (POST): validate, kiểm tra mật khẩu, tạo session/cookie
     */
    public function doLoginAction()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect(BASE_URL . '/auth/login');
    }

    $this->verifyCsrf();

    $email = $this->getPost('email');
    $password = $this->getPost('password');
    $remember = $this->getPost('remember');

    // Kiểm tra dữ liệu đầu vào (validate)
    $validator = new \Validator($_POST);
    $validator->required('email', 'Email không được để trống')
        ->required('password', 'Password không được để trống');

    if ($validator->fails()) {
        $_SESSION['errors'] = $validator->getErrors();
        $this->redirect(BASE_URL . '/auth/login');
    }

    // Kiểm tra thông tin đăng nhập (email/mật khẩu)
    if ($this->userModel->verifyPassword($email, $password)) {
        $user = $this->userModel->findByEmail($email);

        // Lưu thông tin người dùng vào session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = [
            'id' => $user['id'],
            'email' => $user['email'],
            'fullname' => $user['fullname'],
            'role' => $user['role']
        ];

        // 'Ghi nhớ đăng nhập': lưu cookie + token vào DB để tự đăng nhập lần sau
        if ($remember) {
            \Core\Auth::createRememberMeForUser((int)$user['id']);
        }

        // Gộp giỏ hàng tạm (guest) đang lưu trong session vào giỏ của user
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            require_once APP_PATH . '/models/Cart.php';
            $cartModel = new \App\Models\Cart();
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $cartModel->addToCart($user['id'], $pid, $qty);
            }
            unset($_SESSION['cart']);
        }

        $this->setFlash('success', 'Đăng nhập thành công!');

        if ($user['role'] === 'admin') {
            $this->redirect(BASE_URL . '/admin/dashboard');
            return;
        }

        if (isset($_SESSION['redirect_after_login'])) {
            $url = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            $this->redirect($url);
            return;
        }

        $this->redirect(BASE_URL . '/');
        return;
    }

    $this->setFlash('error', 'Email hoặc password không đúng');
    $this->redirect(BASE_URL . '/auth/login');
}

    /**
     * Hiển thị form đăng ký
     */
    public function registerAction()
    {
        if ($this->isAuthenticated()) {
            $this->redirect(BASE_URL . '/');
        }

        $this->view('auth/register');
    }

    /**
     * Xử lý đăng ký (POST): validate, kiểm tra trùng, tạo user
     */
    public function doRegisterAction()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect(BASE_URL . '/auth/register');
    }

    $this->verifyCsrf();

    $email = $this->getPost('email');
    $password = $this->getPost('password');
    $confirmPassword = $this->getPost('confirm_password');
    $fullname = $this->getPost('fullname');
    $phone = $this->getPost('phone');
    $address = $this->getPost('address');

        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('email', 'Email không được để trống')
            ->email('email', 'Email không hợp lệ')
            ->required('fullname', 'Họ tên không được để trống')
            ->required('phone', 'Số điện thoại không được để trống')
            ->required('password', 'Password không được để trống')
            ->minLength('password', 6, 'Password phải có ít nhất 6 ký tự')
            ->required('confirm_password', 'Xác nhận password không được để trống')
            ->matches('confirm_password', 'password', 'Password xác nhận không khớp');

        // Check unique email and phone
        if ($this->userModel->emailExists($email)) {
            $validator->custom(fn() => false, 'Email đã tồn tại');
        }
        if ($this->userModel->phoneExists($phone)) {
            $validator->custom(fn() => false, 'Số điện thoại đã tồn tại');
        }

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $_SESSION['old'] = $_POST;
            $this->redirect(BASE_URL . '/auth/register');
        }

        // Create user
        try {
            $userId = $this->userModel->createUser([
                'email' => $email,
                'password' => $password,
                'fullname' => $fullname,
                'phone' => $phone,
                'address' => $address,
                'role' => 'customer'
            ]);

            $this->setFlash('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
            $this->redirect(BASE_URL . '/auth/login');

        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/auth/register');
        }
    }

    /**
     * Đăng xuất: xoá cookie remember-me và huỷ session
     */
    public function logoutAction()
    {
        // Clear remember-me (if any)
        \Core\Auth::forgetRememberMe();

        // Clear session
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']
            );
        }
        session_destroy();

        $this->redirect(BASE_URL . '/');
    }

    /**
     * Hiển thị form quên mật khẩu
     */
    public function forgotPasswordAction()
    {
        if ($this->isAuthenticated()) {
            $this->redirect(BASE_URL . '/');
        }

        $this->view('auth/forgot-password');
    }

    /**
     * Xử lý gửi link đặt lại mật khẩu
     */
    public function sendResetLinkAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }


        $this->verifyCsrf();
        $email = trim((string)$this->getPost('email'));

        $validator = new \Validator($_POST);
        $validator->required('email', 'Email không được để trống')
            ->email('email', 'Email không hợp lệ');

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }

        // Always respond with success message (avoid leaking which emails exist)
        $user = $this->userModel->findByEmail($email);
        $userId = $user ? (int)$user['id'] : null;

        // Create reset token
        $selector = \Core\Auth::randomToken(9);
        $token = \Core\Auth::randomToken(32);
        $tokenHash = hash('sha256', $token);

        $minutes = defined('PASSWORD_RESET_EXPIRY_MINUTES') ? (int)PASSWORD_RESET_EXPIRY_MINUTES : 30;
        $expiresAt = (new \DateTime('+' . $minutes . ' minutes'))->format('Y-m-d H:i:s');

        $resetModel = new PasswordReset();
        $resetModel->createRequest($userId, $email, $selector, $tokenHash, $expiresAt);

        $resetUrl = BASE_URL . '/auth/reset-password?email=' . urlencode($email)
            . '&selector=' . urlencode($selector)
            . '&token=' . urlencode($token);

        $subject = 'Đặt lại mật khẩu';
        $body = '<p>Bạn (hoặc ai đó) vừa yêu cầu đặt lại mật khẩu cho tài khoản: <b>' . htmlspecialchars($email) . '</b></p>'
            . '<p>Nhấn vào link dưới đây để đặt lại mật khẩu (link có hiệu lực ' . $minutes . ' phút):</p>'
            . '<p><a href="' . htmlspecialchars($resetUrl) . '">' . htmlspecialchars($resetUrl) . '</a></p>'
            . '<p>Nếu bạn không yêu cầu, hãy bỏ qua email này.</p>';

        \Core\Mailer::send($email, $subject, $body);

        $this->setFlash('success', 'Nếu email tồn tại trong hệ thống, link đặt lại mật khẩu đã được gửi.');

        // Demo-friendly: show reset link in debug mode
        if (defined('APP_DEBUG') && APP_DEBUG) {
            $this->setFlash('info', 'Demo link đặt lại mật khẩu: ' . $resetUrl);
        }

        $this->redirect(BASE_URL . '/auth/login');
    }

    /**
     * Hiển thị form đặt lại mật khẩu
     */
    public function resetPasswordAction()
    {
        if ($this->isAuthenticated()) {
            $this->redirect(BASE_URL . '/');
        }

        $email = trim((string)$this->getQuery('email'));
        $selector = trim((string)$this->getQuery('selector'));
        $token = trim((string)$this->getQuery('token'));

        if ($email === '' || $selector === '' || $token === '') {
            $this->setFlash('error', 'Link đặt lại mật khẩu không hợp lệ.');
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }

        $resetModel = new PasswordReset();
        $row = $resetModel->findValid($email, $selector);

        if (!$row || !hash_equals((string)$row['token_hash'], hash('sha256', $token))) {
            $this->setFlash('error', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }

        $this->view('auth/reset-password', [
            'email' => $email,
            'selector' => $selector,
            'token' => $token,
        ]);
    }

    /**
     * Xử lý đặt lại mật khẩu
     */
    public function doResetPasswordAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }


        $this->verifyCsrf();
        $email = trim((string)$this->getPost('email'));
        $selector = trim((string)$this->getPost('selector'));
        $token = trim((string)$this->getPost('token'));
        $password = (string)$this->getPost('password');
        $confirm = (string)$this->getPost('confirm_password');

        $validator = new \Validator($_POST);
        $validator->required('password', 'Mật khẩu không được để trống')
            ->minLength('password', 6, 'Mật khẩu phải có ít nhất 6 ký tự')
            ->required('confirm_password', 'Xác nhận mật khẩu không được để trống')
            ->matches('confirm_password', 'password', 'Mật khẩu xác nhận không khớp');

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect(BASE_URL . '/auth/reset-password?email=' . urlencode($email) . '&selector=' . urlencode($selector) . '&token=' . urlencode($token));
        }

        $resetModel = new PasswordReset();
        $row = $resetModel->findValid($email, $selector);

        if (!$row || !hash_equals((string)$row['token_hash'], hash('sha256', $token))) {
            $this->setFlash('error', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }

        // Cập nhật/đổi mật khẩu user
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            $this->setFlash('error', 'Không tìm thấy tài khoản để đặt lại mật khẩu.');
            $this->redirect(BASE_URL . '/auth/forgot-password');
        }

        $this->userModel->updatePassword((int)$user['id'], $password);
        $resetModel->markUsed((int)$row['id']);

        // Security: revoke remember-me tokens
        $rememberModel = new RememberToken();
        $rememberModel->deleteByUserId((int)$user['id']);

        $this->setFlash('success', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập lại.');
        $this->redirect(BASE_URL . '/auth/login');
    }
}