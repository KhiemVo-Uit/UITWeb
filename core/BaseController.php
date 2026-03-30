<?php

/**
 * Lớp Controller gốc (BaseController)
 */
abstract class BaseController
{
    protected $route_params = [];

    /**
     * Khởi tạo đối tượng: thiết lập cấu hình ban đầu (nếu lớp có dùng constructor).
     */
    public function __construct($route_params)
    {
        $this->route_params = $route_params;
    }

    /**
     * Hàm magic __call: tự động gọi các hàm *Action và chạy before()/after()
     */
    public function __call($name, $args)
    {
        $method = $name . 'Action';

        if (method_exists($this, $method)) {
            if ($this->before() !== false) {
                call_user_func_array([$this, $method], $args);
                $this->after();
            }
        } else {
            throw new Exception("Method $method not found in controller " . get_class($this));
        }
    }

    /**
     * Hook chạy trước mỗi action (thường dùng kiểm tra đăng nhập/quyền truy cập)
     */
    protected function before()
    {
    }

    /**
     * Hook chạy sau mỗi action (thường dùng dọn dẹp, logging...)
     */
    protected function after()
    {
    }

    /**
     * Render (hiển thị) file view và truyền dữ liệu sang view
     */
    protected function view($view, $data = [])
    {
        extract($data);

        $file = APP_PATH . '/views/' . $view . '.php';

        if (is_readable($file)) {
            require $file;
        } else {
            throw new Exception("View $view not found");
        }
    }

    /**
     * Trả về phản hồi JSON (thường dùng cho Ajax/API)
     */
    protected function json($data, $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    /**
     * Chuyển hướng (redirect) sang URL khác
     */
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Lấy dữ liệu từ $_POST (có hỗ trợ giá trị mặc định)
     */
    protected function getPost($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }

        return $_POST[$key] ?? $default;
    }

    /**
     * Lấy dữ liệu từ $_GET (có hỗ trợ giá trị mặc định)
     */
    protected function getQuery($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }

        return $_GET[$key] ?? $default;
    }

    /**
     * Kiểm tra người dùng đã đăng nhập hay chưa
     */
    protected function isAuthenticated()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Lấy thông tin người dùng hiện tại từ session
     */
    protected function getCurrentUser()
    {
        if (!$this->isAuthenticated()) {
            return null;
        }

        return $_SESSION['user'] ?? null;
    }

    /**
     * Bắt buộc đăng nhập (chưa đăng nhập thì lưu URL và chuyển đến /auth/login)
     */
    protected function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $this->redirect(BASE_URL . '/auth/login');
        }
    }

    /**
     * Bắt buộc quyền admin (không đủ quyền thì đá về trang chủ)
     */
    protected function requireAdmin()
    {
        $this->requireAuth();

        $user = $this->getCurrentUser();
        if (!$user || $user['role'] !== 'admin') {
            $this->redirect(BASE_URL . '/');
        }
    }



    /**
     * Xác định request hiện tại có mong đợi JSON hay không (Accept header / Ajax)
     */
    protected function wantsJson(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        if (strpos($accept, 'application/json') !== false) {
            return true;
        }
        $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        return strtolower($xrw) === 'xmlhttprequest';
    }

    /**
     * Kiểm tra CSRF token cho các request thay đổi dữ liệu (POST/PUT/DELETE...)
     *
     * Trong project này chủ yếu dùng POST cho thao tác ghi dữ liệu
     */
    protected function verifyCsrf(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'GET' || $method === 'HEAD' || $method === 'OPTIONS') {
            return;
        }

        $token = \Core\Csrf::getFromRequest();
        if (!\Core\Csrf::verify($token)) {
            if ($this->wantsJson()) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.'], 419);
            }

            $this->setFlash('error', 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.');
            $back = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/');
            $this->redirect($back);
        }
    }
    /**
     * Ghi flash message (thông báo 1 lần) vào session
     */
    protected function setFlash($key, $message)
    {
        $_SESSION['flash'][$key] = $message;
    }

    /**
     * Lấy và xoá flash message khỏi session
     */
    protected function getFlash($key)
    {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }
}