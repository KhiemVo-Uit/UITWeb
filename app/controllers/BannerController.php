<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH . '/models/HomeBanner.php';

use App\Models\HomeBanner;

/**
 * BannerController (Admin)
 *
 * Quản lý banner trang chủ: Main carousel + Side banners.
 */
class BannerController extends \BaseController
{
    private $bannerModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->bannerModel = new HomeBanner();
    }

    /**
     * Hook chạy trước action: thường dùng để kiểm tra đăng nhập/quyền (admin/customer).
     */
    protected function before()
    {
        $this->requireAdmin();
    }

    /**
     * GET /admin/banners (trang quản trị banner)
     */
    public function indexAction()
    {
        $main = [];
        $side = [];

        try {
            $main = $this->bannerModel->getByPosition('main');
            $side = $this->bannerModel->getByPosition('side');
        } catch (\Exception $e) {
            // Nếu DB chưa migrate, vẫn hiển thị trang và gợi ý chạy SQL
        }

        // Chuẩn hoá theo slot để view dễ render
        $mainBySlot = [];
        foreach ($main as $row) {
            $mainBySlot[(int)$row['slot']] = $row;
        }
        $sideBySlot = [];
        foreach ($side as $row) {
            $sideBySlot[(int)$row['slot']] = $row;
        }

        $this->view('admin/banners', [
            'mainBySlot' => $mainBySlot,
            'sideBySlot' => $sideBySlot,
        ]);
    }

    /**
     * POST /admin/banners/save (lưu thay đổi banner)
     */
    public function saveAction()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/banners');
            return;
        }

        $this->verifyCsrf();

        // Nếu DB chưa migrate sẽ throw -> bắt để show message
        try {
            $this->handleSave('main', 1, 'main_1');
            $this->handleSave('main', 2, 'main_2');
            $this->handleSave('main', 3, 'main_3');

            $this->handleSave('side', 1, 'side_1');
            $this->handleSave('side', 2, 'side_2');

            $this->setFlash('success', 'Cập nhật banner trang chủ thành công');
        } catch (\mysqli_sql_exception $e) {
            $msg = APP_DEBUG ? ('Lỗi database: ' . $e->getMessage()) : 'Database chưa được migrate. Vui lòng chạy file SQL banner.';
            $this->setFlash('error', $msg);
        } catch (\Exception $e) {
            $this->setFlash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }

        $this->redirect(BASE_URL . '/admin/banners');
    }

    /**
     * Xử lý lưu banner theo vị trí/slot: nhận dữ liệu, upload ảnh (nếu có), upsert DB.
     */
    private function handleSave(string $position, int $slot, string $prefix): void
    {
        $link = trim((string)($_POST[$prefix . '_link'] ?? ''));
        $title = trim((string)($_POST[$prefix . '_title'] ?? ''));
        $isActive = isset($_POST[$prefix . '_active']) ? 1 : 0;

        // Lấy record cũ (để giữ image nếu admin không upload mới)
        $current = null;
        try {
            $rows = $this->bannerModel->getByPosition($position);
            foreach ($rows as $r) {
                if ((int)$r['slot'] === $slot) {
                    $current = $r;
                    break;
                }
            }
        } catch (\Exception $ignored) {
        }

        $currentImage = (string)($current['image_url'] ?? '');

        $image = $this->handleBannerUpload($prefix . '_image', $currentImage);

        // Nếu chưa có ảnh (cả mới lẫn cũ), thì vẫn cho lưu link/title/active.
        $this->bannerModel->upsert($position, $slot, [
            'image_url' => $image,
            'link_url' => $link,
            'title' => $title,
            'is_active' => $isActive,
        ]);
    }

    /**
     * Upload banner về /images/banner
     * - Trả về filename (hoặc giữ current nếu không upload)
     */
    private function handleBannerUpload(string $fileKey, string $current = ''): string
    {
        if (empty($_FILES[$fileKey]) || !isset($_FILES[$fileKey]['tmp_name']) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
            return $current;
        }

        $tmpPath = $_FILES[$fileKey]['tmp_name'];
        $origName = $_FILES[$fileKey]['name'] ?? '';

        if (@getimagesize($tmpPath) === false) {
            throw new \Exception('File upload không phải là ảnh hợp lệ');
        }

        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            throw new \Exception('Chỉ hỗ trợ ảnh JPG/PNG/WEBP');
        }

        $dir = ROOT_PATH . '/images/banner';
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($origName, PATHINFO_FILENAME));
        $safeBase = trim($safeBase, '-') ?: 'banner';
        $filename = $safeBase . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $dir . '/' . $filename;

        if (!move_uploaded_file($tmpPath, $dest)) {
            throw new \Exception('Không thể lưu ảnh upload');
        }

        return $filename;
    }
}