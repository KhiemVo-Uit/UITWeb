<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once CORE_PATH . '/Validator.php';
require_once APP_PATH . '/models/User.php';
require_once APP_PATH . '/models/Order.php';
require_once APP_PATH . '/models/UserAddress.php';

use App\Models\User;
use App\Models\Order;
use App\Models\UserAddress;

/**
 * User Controller - Admin User Management
 */
class UserController extends \BaseController
{
    private $userModel;
    private $orderModel;
    private $addressModel;
    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->userModel = new User();
        $this->orderModel = new Order();
        $this->addressModel = new UserAddress();
    }

    /**
     * Helper: validate và redirect nếu có lỗi
     */
    protected function validateOrRedirect($validator, $redirectUrl)
    {
        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $_SESSION['old'] = $_POST;
            unset($_SESSION['old']['password']);
            $this->redirect($redirectUrl);
        }
    }

    /**
     * Helper: thực thi thao tác DB có try/catch để xử lý lỗi thống nhất
     */
    protected function handleDatabaseOperation($operation, $successMessage, $redirectUrl)
    {
        try {
            $operation();
            $this->setFlash('success', $successMessage);
            $this->redirect($redirectUrl);
            
        } catch (\mysqli_sql_exception $e) {
            $message = APP_DEBUG ? 'Lỗi database: ' . $e->getMessage() : 'Có lỗi xảy ra. Vui lòng thử lại.';
            $this->setFlash('error', $message);
            
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Helper: tìm bản ghi theo id, không có thì redirect
     */
    protected function findOrRedirect($model, $id, $resourceName, $redirectUrl)
    {
        if (!$id) {
            $this->setFlash('error', "ID $resourceName không hợp lệ");
            $this->redirect($redirectUrl);
        }

        $resource = $model->find($id);
        if (!$resource) {
            $this->setFlash('error', "$resourceName không tồn tại");
            $this->redirect($redirectUrl);
        }

        return $resource;
    }

    
    /**
     * Upload / đổi avatar
     * Route: /user/upload-avatar
     */
    public function uploadAvatarAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);

        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'Vui lòng chọn ảnh hợp lệ');
            $this->redirect(BASE_URL . '/user/profile');
        }

        $file = $_FILES['avatar'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($file['size'] > $maxSize) {
            $this->setFlash('error', 'Ảnh quá lớn. Vui lòng chọn ảnh <= 2MB');
            $this->redirect(BASE_URL . '/user/profile');
        }

        $tmp = $file['tmp_name'];
        $info = @getimagesize($tmp);
        if ($info === false) {
            $this->setFlash('error', 'File không phải hình ảnh hợp lệ');
            $this->redirect(BASE_URL . '/user/profile');
        }

        $mime = $info['mime'] ?? '';
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        ];
        if (!isset($allowedMimes[$mime])) {
            $this->setFlash('error', 'Định dạng ảnh không hỗ trợ (chỉ JPG/PNG/GIF/WebP)');
            $this->redirect(BASE_URL . '/user/profile');
        }

        $ext = $allowedMimes[$mime];

        // Ensure upload directory exists (public/uploads/avatars)
        // NOTE: Web entrypoint is /public, so uploaded assets must be inside PUBLIC_PATH to be accessible.
        $uploadDir = PUBLIC_PATH . '/uploads/avatars';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        $filename = 'user_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($tmp, $destPath)) {
            $this->setFlash('error', 'Không thể lưu ảnh. Vui lòng thử lại');
            $this->redirect(BASE_URL . '/user/profile');
        }

        // Remove old avatar if it is stored in /uploads/avatars
        $user = $this->userModel->find($userId);
        $old = $user['avatar'] ?? null;
        if ($old && is_string($old) && substr($old, 0, 17) === '/uploads/avatars/') {
            // Try delete in public first (current location), fallback to legacy root/uploads if exists.
            $oldPathPublic = PUBLIC_PATH . $old;
            $oldPathLegacy = ROOT_PATH . $old;
            if (is_file($oldPathPublic)) {
                @unlink($oldPathPublic);
            } elseif (is_file($oldPathLegacy)) {
                @unlink($oldPathLegacy);
            }
        }

        $publicPath = '/uploads/avatars/' . $filename;

        try {
            $this->userModel->update($userId, ['avatar' => $publicPath]);
            $_SESSION['user']['avatar'] = $publicPath;

            $this->setFlash('success', 'Cập nhật ảnh đại diện thành công');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            // rollback file if db fail
            if (is_file($destPath)) {
                @unlink($destPath);
            }
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    /**
     * Tạo địa chỉ giao hàng
     * Route: /user/addresses/create
     */
    public function createAddressAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);

        $data = [
            'user_id' => $userId,
            'receiver_name' => trim((string)$this->getPost('receiver_name')),
            'receiver_phone' => trim((string)$this->getPost('receiver_phone')),
            'address_line' => trim((string)$this->getPost('address_line')),
            'ward' => trim((string)$this->getPost('ward', '')),
            'district' => trim((string)$this->getPost('district', '')),
            'city' => trim((string)$this->getPost('city')),
            'note' => trim((string)$this->getPost('note', '')),
            'is_default' => (int)($this->getPost('is_default', 0) ? 1 : 0),
        ];

        $validator = new \Validator($_POST);
        $validator->required('receiver_name', 'Vui lòng nhập người nhận')
            ->required('receiver_phone', 'Vui lòng nhập SĐT người nhận')
            ->required('address_line', 'Vui lòng nhập địa chỉ')
            ->required('city', 'Vui lòng nhập Tỉnh/Thành phố');

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect(BASE_URL . '/user/profile');
        }

        try {
            // If this is the first address, force default
            $existing = $this->addressModel->getByUser($userId);
            if (empty($existing)) {
                $data['is_default'] = 1;
            }

            $addressId = $this->addressModel->create($data);

            if ((int)$data['is_default'] === 1) {
                $this->addressModel->setDefault((int)$addressId, $userId);
            } else {
                $this->addressModel->ensureDefaultExists($userId);
            }

            // Sync legacy user.address for compatibility (use default address string)
            $default = $this->addressModel->getDefaultByUser($userId);
            if ($default) {
                $this->userModel->update($userId, [
                    'address' => $this->formatAddress($default)
                ]);
            }

            $this->setFlash('success', 'Đã thêm địa chỉ giao hàng');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    /**
     * Cập nhật địa chỉ giao hàng
     * Route: /user/addresses/update
     */
    public function updateAddressAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $addressId = (int)$this->getPost('address_id', 0);

        $owned = $this->addressModel->findOwned($addressId, $userId);
        if (!$owned) {
            $this->setFlash('error', 'Địa chỉ không tồn tại');
            $this->redirect(BASE_URL . '/user/profile');
        }

        $data = [
            'receiver_name' => trim((string)$this->getPost('receiver_name')),
            'receiver_phone' => trim((string)$this->getPost('receiver_phone')),
            'address_line' => trim((string)$this->getPost('address_line')),
            'ward' => trim((string)$this->getPost('ward', '')),
            'district' => trim((string)$this->getPost('district', '')),
            'city' => trim((string)$this->getPost('city')),
            'note' => trim((string)$this->getPost('note', '')),
            'is_default' => (int)($this->getPost('is_default', 0) ? 1 : 0),
        ];

        $validator = new \Validator($_POST);
        $validator->required('receiver_name', 'Vui lòng nhập người nhận')
            ->required('receiver_phone', 'Vui lòng nhập SĐT người nhận')
            ->required('address_line', 'Vui lòng nhập địa chỉ')
            ->required('city', 'Vui lòng nhập Tỉnh/Thành phố');

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect(BASE_URL . '/user/profile');
        }

        try {
            $this->addressModel->update($addressId, $data);

            if ((int)$data['is_default'] === 1) {
                $this->addressModel->setDefault($addressId, $userId);
            } else {
                $this->addressModel->ensureDefaultExists($userId);
            }

            // Sync legacy user.address
            $default = $this->addressModel->getDefaultByUser($userId);
            if ($default) {
                $this->userModel->update($userId, [
                    'address' => $this->formatAddress($default)
                ]);
            }

            $this->setFlash('success', 'Đã cập nhật địa chỉ');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    /**
     * Xóa địa chỉ giao hàng
     * Route: /user/addresses/delete
     */
    public function deleteAddressAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $addressId = (int)$this->getPost('address_id', 0);

        $owned = $this->addressModel->findOwned($addressId, $userId);
        if (!$owned) {
            $this->setFlash('error', 'Địa chỉ không tồn tại');
            $this->redirect(BASE_URL . '/user/profile');
        }

        try {
            $wasDefault = (int)($owned['is_default'] ?? 0) === 1;
            $this->addressModel->delete($addressId);

            if ($wasDefault) {
                $this->addressModel->ensureDefaultExists($userId);
            }

            // Sync legacy user.address
            $default = $this->addressModel->getDefaultByUser($userId);
            $this->userModel->update($userId, [
                'address' => $default ? $this->formatAddress($default) : null
            ]);

            $this->setFlash('success', 'Đã xóa địa chỉ');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    /**
     * Đặt địa chỉ mặc định
     * Route: /user/addresses/set-default
     */
    public function setDefaultAddressAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $addressId = (int)$this->getPost('address_id', 0);

        $owned = $this->addressModel->findOwned($addressId, $userId);
        if (!$owned) {
            $this->setFlash('error', 'Địa chỉ không tồn tại');
            $this->redirect(BASE_URL . '/user/profile');
        }

        try {
            $this->addressModel->setDefault($addressId, $userId);

            // Sync legacy user.address
            $default = $this->addressModel->getDefaultByUser($userId);
            if ($default) {
                $this->userModel->update($userId, [
                    'address' => $this->formatAddress($default)
                ]);
            }

            $this->setFlash('success', 'Đã đặt địa chỉ mặc định');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    /**
     * Helper: format full address into one line
     */
    private function formatAddress(array $address): string
    {
        $parts = [];
        if (!empty($address['address_line'])) $parts[] = $address['address_line'];
        if (!empty($address['ward'])) $parts[] = $address['ward'];
        if (!empty($address['district'])) $parts[] = $address['district'];
        if (!empty($address['city'])) $parts[] = $address['city'];
        return implode(', ', $parts);
    }


// ==================== ADMIN USERS CRUD ====================

    // ==================== CUSTOMER PROFILE ====================

    /**
     * Hiển thị trang hồ sơ khách hàng
     * Route: /user/profile
     */
    public function profileAction()
    {
        $this->requireAuth();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $user = $this->userModel->find($userId);

        if (!$user) {
            // Invalid session
            session_destroy();
            $this->redirect(BASE_URL . '/auth/login');
        }

        unset($user['password']);

        // Recent orders (mini history)
        $recentOrders = $this->orderModel->getLatestOrdersByUser($userId, 5);

        // Address book
        $addresses = $this->addressModel->getByUser($userId);
        $defaultAddress = $this->addressModel->getDefaultByUser($userId);

        $this->view('user/profile', [
            'user' => $user,
            'recentOrders' => $recentOrders,
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress
        ]);
    }

    /**
     * Cập nhật thông tin hồ sơ (họ tên/điện thoại/địa chỉ)
     * Route: /user/update-profile
     */
    public function updateProfileAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $fullname = trim((string)$this->getPost('fullname'));
        $phone = trim((string)$this->getPost('phone'));
        $dob = trim((string)$this->getPost('dob', ''));
        $gender = trim((string)$this->getPost('gender', ''));

        // Normalize optional fields
        $dob = $dob === '' ? null : $dob;
        $gender = $gender === '' ? null : $gender;

        $validator = new \Validator($_POST);
        $validator->required('fullname', 'Họ tên không được để trống')
            ->required('phone', 'Số điện thoại không được để trống')
            ->custom(fn() => !$this->userModel->phoneExists($phone, $userId), 'Số điện thoại đã tồn tại');

        // Kiểm tra dữ liệu đầu vào (validate) dob format if provided (YYYY-MM-DD)
        if ($dob !== null) {
            $dt = \DateTime::createFromFormat('Y-m-d', $dob);
            $isValidDob = $dt && $dt->format('Y-m-d') === $dob;
            if (!$isValidDob) {
                $_SESSION['errors'] = ['Ngày sinh không hợp lệ (định dạng YYYY-MM-DD)'];
                $this->redirect(BASE_URL . '/user/profile');
            }
        }

        // Kiểm tra dữ liệu đầu vào (validate) gender if provided
        if ($gender !== null) {
            $allowed = ['male', 'female', 'other'];
            if (!in_array($gender, $allowed, true)) {
                $_SESSION['errors'] = ['Giới tính không hợp lệ'];
                $this->redirect(BASE_URL . '/user/profile');
            }
        }

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect(BASE_URL . '/user/profile');
        }

        try {
            $this->userModel->update($userId, [
                'fullname' => $fullname,
                'phone' => $phone,
                'dob' => $dob,
                'gender' => $gender,
            ]);

            // Update session display name
            $_SESSION['user']['fullname'] = $fullname;

            $this->setFlash('success', 'Cập nhật thông tin thành công');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    /**
     * Change password
     * Route: /user/change-password
     */
    public function changePasswordAction()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/user/profile');
        }

        $this->verifyCsrf();

        $userId = (int)($_SESSION['user_id'] ?? 0);
        $currentPassword = (string)$this->getPost('current_password');
        $newPassword = (string)$this->getPost('new_password');
        $confirmPassword = (string)$this->getPost('confirm_password');

        $validator = new \Validator($_POST);
        $validator->required('current_password', 'Vui lòng nhập mật khẩu hiện tại')
            ->required('new_password', 'Vui lòng nhập mật khẩu mới')
            ->minLength('new_password', 6, 'Mật khẩu mới phải có ít nhất 6 ký tự')
            ->required('confirm_password', 'Vui lòng xác nhận mật khẩu mới')
            ->matches('confirm_password', 'new_password', 'Xác nhận mật khẩu không khớp');

        if ($validator->fails()) {
            $_SESSION['errors'] = $validator->getErrors();
            $this->redirect(BASE_URL . '/user/profile');
        }

        $user = $this->userModel->find($userId);
        if (!$user || empty($user['password']) || !password_verify($currentPassword, $user['password'])) {
            $_SESSION['errors'] = ['Mật khẩu hiện tại không đúng'];
            $this->redirect(BASE_URL . '/user/profile');
        }

        try {
            $this->userModel->updatePassword($userId, $newPassword);
            $this->setFlash('success', 'Đổi mật khẩu thành công');
            $this->redirect(BASE_URL . '/user/profile');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            $this->redirect(BASE_URL . '/user/profile');
        }
    }

    
    /**
     * Action xử lý route: `usersAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function usersAction()
    {
        $this->requireAdmin();
        $users = $this->userModel->all();
        $this->view('admin/users', ['users' => $users]);
    }

    /**
     * Action xử lý route: `addUserAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function addUserAction()
    {
        $this->requireAdmin();
        $this->view('admin/user-form', ['user' => null]);
    }

    /**
     * Action xử lý route: `editUserAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function editUserAction()
    {
        $this->requireAdmin();
        
        $id = $this->route_params['id'] ?? null;
        $user = $this->findOrRedirect($this->userModel, $id, 'Người dùng', BASE_URL . '/admin/users');
        
        unset($user['password']); // Remove password for security
        $this->view('admin/user-form', ['user' => $user]);
    }

    /**
     * Action xử lý route: `saveUserAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function saveUserAction()
    {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/users');
        }
        
        $id = $this->getPost('id');
        $email = $this->getPost('email');
        $phone = $this->getPost('phone');
        $fullname = $this->getPost('fullname');
        $address = $this->getPost('address');
        $role = $this->getPost('role');
        $password = $this->getPost('password');
        $redirectUrl = $id ? BASE_URL . '/admin/edit-user/' . $id : BASE_URL . '/admin/add-user';
        
        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('email', 'Email không được để trống')
                  ->email('email', 'Email không hợp lệ')
                  ->required('fullname', 'Họ tên không được để trống')
                  ->required('phone', 'Số điện thoại không được để trống')
                  ->required('address', 'Địa chỉ không được để trống')
                  ->custom(fn() => in_array($role, ['admin', 'customer']), 'Vai trò không hợp lệ')
                  ->custom(fn() => !$this->userModel->emailExists($email, $id), 'Email đã tồn tại')
                  ->custom(fn() => !$this->userModel->phoneExists($phone, $id), 'Số điện thoại đã tồn tại');
        
        if (!$id) {
            $validator->required('password', 'Mật khẩu không được để trống')
                      ->minLength('password', 6, 'Mật khẩu phải có ít nhất 6 ký tự');
        } else if (!empty($password)) {
            $validator->minLength('password', 6, 'Mật khẩu phải có ít nhất 6 ký tự');
        }
        
        $this->validateOrRedirect($validator, $redirectUrl);
        
        $data = [
            'email' => $email,
            'fullname' => $this->getPost('fullname'),
            'phone' => $phone,
            'address' => $this->getPost('address'),
            'role' => $role
        ];
        
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $operation = fn() => $id ? $this->userModel->update($id, $data) : $this->userModel->create($data);
        $message = $id ? 'Cập nhật người dùng thành công' : 'Thêm người dùng thành công';
        
        $this->handleDatabaseOperation($operation, $message, BASE_URL . '/admin/users');
        $this->redirect($redirectUrl);
    }

    /**
     * Action xử lý route: `deleteUserAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function deleteUserAction()
    {
        $this->requireAdmin();
        
        $id = $this->route_params['id'] ?? null;
        
        if ($id == $_SESSION['user_id']) {
            $this->setFlash('error', 'Không thể xóa tài khoản của chính bạn');
            $this->redirect(BASE_URL . '/admin/users');
        }
        
        $this->findOrRedirect($this->userModel, $id, 'Người dùng', BASE_URL . '/admin/users');
        
        // Check if user has orders
        if ($this->userModel->hasOrders($id)) {
            $this->setFlash('error', 'Không thể xóa người dùng đã có đơn hàng. Bạn có thể vô hiệu hóa tài khoản thay vì xóa.');
            $this->redirect(BASE_URL . '/admin/users');
        }
        
        $operation = fn() => $this->userModel->delete($id);
        $this->handleDatabaseOperation($operation, 'Xóa người dùng thành công', BASE_URL . '/admin/users');
        $this->redirect(BASE_URL . '/admin/users');
    }
}