<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once CORE_PATH . '/Validator.php';
require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/Category.php';
require_once APP_PATH . '/models/Review.php';
require_once APP_PATH . '/models/FlashSale.php';

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\FlashSale;

/**
 * Product Controller
 */
class ProductController extends \BaseController
{
    private $productModel;
    private $categoryModel;
    private $reviewModel;
    private $flashSaleModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->reviewModel = new Review();
        $this->flashSaleModel = new FlashSale();
    }

    /**
     * Danh mục cho form admin
     */
    protected function getAllCategories(): array
    {
        try {
            return $this->categoryModel->getAllCategories();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Upload ảnh sản phẩm (nếu có) và trả về filename để lưu DB
     */
    protected function handleProductImageUpload(?string $currentImage = null): ?string
    {
        if (empty($_FILES['image']) || !isset($_FILES['image']['tmp_name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return $currentImage;
        }

        $tmpPath = $_FILES['image']['tmp_name'];
        $origName = $_FILES['image']['name'] ?? '';

        // Kiểm tra ảnh hợp lệ
        if (@getimagesize($tmpPath) === false) {
            throw new \Exception('File upload không phải là ảnh hợp lệ');
        }

        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            throw new \Exception('Chỉ hỗ trợ ảnh JPG/PNG/WEBP');
        }

        $dir = ROOT_PATH . '/images/products';
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($origName, PATHINFO_FILENAME));
        $safeBase = trim($safeBase, '-') ?: 'product';
        $filename = $safeBase . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $dir . '/' . $filename;

        if (!move_uploaded_file($tmpPath, $dest)) {
            throw new \Exception('Không thể lưu ảnh upload');
        }

        // Lưu DB dạng filename => helper product_image_url sẽ map vào /images/products/
        return $filename;
    }

    /**
     * List all products
     */
    public function indexAction()
    {
        $page = (int) $this->getQuery('page', 1);
        if ($page < 1)
            $page = 1;

        $category = $this->getQuery('category', '');
        $search = trim((string) $this->getQuery('search', ''));
        $sort = (string) $this->getQuery('sort', '');
        $minPrice = $this->getQuery('min_price', '');
        $maxPrice = $this->getQuery('max_price', '');
        $inStock = $this->getQuery('in_stock', '');

        $perPage = ITEMS_PER_PAGE;

        $categoryId = null;
        $categoryName = 'Tất cả sản phẩm';

        // Get category if specified
        if (!empty($category)) {
            $cat = $this->productModel->getCategoryBySlug($category);
            if ($cat) {
                $categoryId = (int) $cat['id'];
                $categoryName = $cat['name'];
            } else {
                $this->redirect(BASE_URL . '/products');
            }
        }

        // Normalize filters
        $allowedSort = ['', 'price_asc', 'price_desc', 'newest'];
        if (!in_array($sort, $allowedSort, true)) {
            $sort = '';
        }

        $filters = [
            'category_id' => $categoryId,
            'search' => $search,
            'sort' => $sort,
            'min_price' => ($minPrice === '' ? null : (float) $minPrice),
            'max_price' => ($maxPrice === '' ? null : (float) $maxPrice),
            'in_stock' => ($inStock !== ''), // checkbox value "1" => true
        ];

        $totalProducts = $this->productModel->countFiltered($filters);
        $products = $this->productModel->paginateFiltered($page, $perPage, $filters);
        $totalPages = (int) ceil($totalProducts / $perPage);

        $this->view('products/index', [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalProducts,
            'categoryName' => $categoryName,
            'categorySlug' => $category
        ]);
    }

    /**
     * Hiển thị chi tiết 1 sản phẩm
     */
    public function showAction()
    {
        $id = $this->route_params['id'] ?? null;

        if (!$id) {
            $this->redirect(BASE_URL . '/products');
        }

        // Ẩn sản phẩm đã bị xóa mềm / ngừng bán
        $product = $this->productModel->findSellable((int) $id);

        if (!$product) {
            $this->setFlash('error', 'Sản phẩm không tồn tại');
            $this->redirect(BASE_URL . '/products');
        }

        // Get category info for breadcrumb
        $category = null;
        if (!empty($product['category_id'])) {
            try {
                $category = $this->categoryModel->find((int)$product['category_id']);
            } catch (\Exception $e) {
                $category = null;
            }
        }

        // Reviews
        $productId = (int) $id;
        $reviews = [];
        $ratingStats = ['average' => 0, 'total' => 0];
        $ratingDistribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $userReview = null;
        $canReview = false;

        try {
            $reviews = $this->reviewModel->getByProductId($productId);
            $ratingStats = $this->reviewModel->getAverageRating($productId);
            $ratingDistribution = $this->reviewModel->getRatingStats($productId);

            if (isset($_SESSION['user_id'])) {
                $userReview = $this->reviewModel->getUserReview((int) $_SESSION['user_id'], $productId);
                // Chỉ cho phép đánh giá khi đã mua hàng (đã thanh toán)
                $canReview = !$userReview && $this->reviewModel->hasUserPurchased((int) $_SESSION['user_id'], $productId);
            }
        } catch (\Exception $ignored) {
            // Nếu DB chưa có bảng reviews hoặc chưa migrate, trang sản phẩm vẫn hiển thị bình thường.
        }

        // Thông số kỹ thuật & mô tả chi tiết (lưu dạng JSON trong cột products.specifications / products.features)
        $specifications = [];
        $descriptions = [];

        if (array_key_exists('specifications', $product)) {
            $rawSpecs = (string) ($product['specifications'] ?? '');
            $decoded = json_decode($rawSpecs, true);
            $specifications = is_array($decoded) ? $decoded : [];
        }

        if (array_key_exists('features', $product)) {
            $rawFeatures = (string) ($product['features'] ?? '');
            $decoded = json_decode($rawFeatures, true);
            $descriptions = is_array($decoded) ? $decoded : [];
        }

        $this->view('products/show', [
            'product' => $product,
            'category' => $category,
            'reviews' => $reviews,
            'ratingStats' => $ratingStats,
            'ratingDistribution' => $ratingDistribution,
            'userReview' => $userReview,
            'canReview' => $canReview,
            'specifications' => $specifications,
            'descriptions' => $descriptions,
        ]);
    }

    /**
     * Search products
     */
    public function searchAction()
    {
        $keyword = trim((string)$this->getQuery('q', ''));

        if ($keyword === '') {
            $this->redirect(BASE_URL . '/products');
            return;
        }

        // Reuse the existing product listing page (it already supports ?search=)
        $this->redirect(BASE_URL . '/products?search=' . urlencode($keyword));
        return;
    }

    // ==================== ADMIN METHODS ====================

    // (Require admin) is inherited from BaseController via $this->requireAdmin()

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

    // ==================== ADMIN PRODUCTS CRUD ====================

    /**
     * Trang quản trị sản phẩm (admin): list, phân trang, filter theo trạng thái.
     */
    public function productsAction()
    {
        $this->requireAdmin();
        $products = $this->productModel->getAdminProducts(false);
        $trashCount = $this->productModel->countTrash();
        $this->view('admin/products', [
            'products' => $products,
            'trashCount' => $trashCount
        ]);
    }

    /**
     * Thùng rác sản phẩm
     */
    public function productsTrashAction()
    {
        $this->requireAdmin();
        $products = $this->productModel->getTrashProducts();
        $this->view('admin/products-trash', ['products' => $products]);
    }

    /**
     * Action xử lý route: `addProductAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function addProductAction()
    {
        $this->requireAdmin();
        $categories = $this->categoryModel->getAllCategories();
        $this->view('admin/product-form', ['product' => null, 'categories' => $categories]);
    }

    /**
     * Action xử lý route: `editProductAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function editProductAction()
    {
        $this->requireAdmin();
        $id = $this->route_params['id'] ?? null;
        $product = $this->findOrRedirect($this->productModel, $id, 'Sản phẩm', BASE_URL . '/admin/products');
        $categories = $this->categoryModel->getAllCategories();
        $this->view('admin/product-form', ['product' => $product, 'categories' => $categories]);
    }

    /**
     * Lưu ảnh sản phẩm (nếu có upload)
     */
    private function handleImageUpload(?string $currentImage = null): ?string
    {
        if (empty($_FILES['image']) || empty($_FILES['image']['name'])) {
            return $currentImage;
        }

        $file = $_FILES['image'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \Exception('Upload ảnh thất bại. Vui lòng thử lại.');
        }

        // Kiểm tra dữ liệu đầu vào (validate) mime
        $tmpPath = $file['tmp_name'];
        $info = @getimagesize($tmpPath);
        if ($info === false) {
            throw new \Exception('File tải lên không phải hình ảnh hợp lệ.');
        }

        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($info['mime'], $allowedMime, true)) {
            throw new \Exception('Chỉ hỗ trợ ảnh JPG/PNG/WEBP.');
        }

        $ext = match ($info['mime']) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg'
        };

        $dir = ROOT_PATH . '/images/products';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $safeName = 'p_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $dir . '/' . $safeName;

        if (!move_uploaded_file($tmpPath, $dest)) {
            throw new \Exception('Không thể lưu ảnh sản phẩm.');
        }

        // Lưu DB dạng filename để helper product_image_url tự map
        return $safeName;
    }
    /**
     * Hàm `normalizeJsonPost`: xử lý một bước nghiệp vụ trong lớp hiện tại.
     */
    protected function normalizeJsonPost(string $field): string
    {
        $raw = trim((string) $this->getPost($field, ''));

        if ($raw === '') {
            return ($field === 'specifications') ? '{}' : '[]';
        }

        $first = $raw[0] ?? '';
        if ($first === '{' || $first === '[') {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }

        if ($field === 'features') {
            $lines = preg_split('/\r?\n/', $raw) ?: [];
            $out = [];
            foreach ($lines as $line) {
                $t = trim((string) $line);
                if ($t !== '')
                    $out[] = $t;
            }
            return json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $specObj = [];
        $lines = preg_split('/\r?\n/', $raw) ?: [];
        foreach ($lines as $line) {
            $t = trim((string) $line);
            if ($t === '')
                continue;
            if (strpos($t, ':') !== false) {
                [$k, $v] = array_map('trim', explode(':', $t, 2));
                if ($k !== '' || $v !== '') {
                    $specObj['Thông số'][] = ['name' => $k, 'value' => $v];
                }
            }
        }

        return json_encode($specObj, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Action xử lý route: `saveProductAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function saveProductAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/products');
        }

        $this->verifyCsrf();

        $id = $this->getPost('id');
        $redirectUrl = $id ? BASE_URL . '/admin/edit-product/' . $id : BASE_URL . '/admin/add-product';

        // Kiểm tra dữ liệu đầu vào (validate)
        $validator = new \Validator($_POST);
        $validator->required('name', 'Tên sản phẩm không được để trống')
            ->required('category_id', 'Vui lòng chọn danh mục')
            ->custom(fn($data) => isset($data['category_id']) && is_numeric($data['category_id']) && (int) $data['category_id'] > 0, 'Danh mục không hợp lệ')
            ->custom(fn($data) => isset($data['price']) && is_numeric($data['price']) && $data['price'] >= 0, 'Giá sản phẩm không hợp lệ')
            ->custom(fn($data) => isset($data['stock']) && is_numeric($data['stock']) && $data['stock'] >= 0, 'Số lượng không hợp lệ')
            ->custom(
                fn($data) => empty($data['original_price']) || (is_numeric($data['original_price']) && $data['original_price'] >= (float) $data['price']),
                'Giá gốc phải lớn hơn hoặc bằng giá bán'
            );

        $this->validateOrRedirect($validator, $redirectUrl);

        $data = [
            'category_id' => (int) $this->getPost('category_id'),
            'name' => $this->getPost('name'),
            'sku' => $this->getPost('sku'),
            'description' => $this->getPost('description'),
            // Chi tiết sản phẩm (JSON)
            'specifications' => $this->normalizeJsonPost('specifications'),
            'features' => $this->normalizeJsonPost('features'),
            'price' => $this->getPost('price'),
            'original_price' => ($this->getPost('original_price') !== '' ? $this->getPost('original_price') : null),
            'stock' => (int) $this->getPost('stock'),
            'supplier_name' => $this->getPost('supplier_name'),
            'is_active' => ($this->getPost('is_active') === '0' ? 0 : 1)
        ];

        // Ảnh: nếu có upload thì cập nhật
        $currentImage = null;
        if ($id) {
            $existing = $this->productModel->find($id);
            $currentImage = $existing['image_url'] ?? null;
        }

        $operation = function () use ($id, &$data, $currentImage) {
            $data['image_url'] = $this->handleImageUpload($currentImage);

            if ($id) {
                return $this->productModel->update($id, $data);
            }

            // Mặc định sản phẩm mới: đang kinh doanh, chưa bị xóa mềm
            if (!isset($data['is_active']))
                $data['is_active'] = 1;
            if (!array_key_exists('deleted_at', $data))
                $data['deleted_at'] = null;
            return $this->productModel->create($data);
        };

        $message = $id ? 'Cập nhật sản phẩm thành công' : 'Thêm sản phẩm thành công';

        $this->handleDatabaseOperation($operation, $message, BASE_URL . '/admin/products');
        $this->redirect($redirectUrl);
    }

    /**
     * Action xử lý route: `deleteProductAction` (controller sẽ gọi model và render view/JSON tương ứng).
     */
    public function deleteProductAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/products');
            return;
        }

        $this->verifyCsrf();

        $id = $this->route_params['id'] ?? null;
        $this->findOrRedirect($this->productModel, $id, 'Sản phẩm', BASE_URL . '/admin/products');

        // XÓA MỀM (đưa vào thùng rác)
        $operation = fn() => $this->productModel->softDelete((int) $id);
        $this->handleDatabaseOperation($operation, 'Đã đưa sản phẩm vào thùng rác', BASE_URL . '/admin/products');
        $this->redirect(BASE_URL . '/admin/products');
    }

    /**
     * Khôi phục sản phẩm từ thùng rác
     */
    public function restoreProductAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/products/trash');
            return;
        }

        $this->verifyCsrf();
        $id = $this->route_params['id'] ?? null;
        $this->findOrRedirect($this->productModel, $id, 'Sản phẩm', BASE_URL . '/admin/products/trash');

        $operation = fn() => $this->productModel->restore((int) $id);
        $this->handleDatabaseOperation($operation, 'Khôi phục sản phẩm thành công', BASE_URL . '/admin/products/trash');
        $this->redirect(BASE_URL . '/admin/products/trash');
    }

    /**
     * Xóa vĩnh viễn (chỉ admin)
     */
    public function forceDeleteProductAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/products/trash');
            return;
        }

        $this->verifyCsrf();
        $id = $this->route_params['id'] ?? null;
        $this->findOrRedirect($this->productModel, $id, 'Sản phẩm', BASE_URL . '/admin/products/trash');

        // Không cho phép xóa vĩnh viễn nếu đã từng phát sinh đơn hàng
        if ($this->productModel->isUsedInOrders((int) $id)) {
            $this->setFlash('error', 'Không thể xóa vĩnh viễn sản phẩm đã có trong đơn hàng');
            $this->redirect(BASE_URL . '/admin/products/trash');
        }

        $operation = fn() => $this->productModel->delete((int) $id);
        $this->handleDatabaseOperation($operation, 'Đã xóa vĩnh viễn sản phẩm', BASE_URL . '/admin/products/trash');
        $this->redirect(BASE_URL . '/admin/products/trash');
    }

    /**
     * Nhập hàng: cộng thêm số lượng tồn kho
     */
    public function updateStockAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/products');
        }

        $this->verifyCsrf();

        $productId = (int) $this->getPost('product_id');
        $qty = (int) $this->getPost('quantity');
        if ($productId <= 0 || $qty <= 0) {
            $this->setFlash('error', 'Số lượng nhập hàng không hợp lệ');
            $this->redirect(BASE_URL . '/admin/products');
        }

        $this->findOrRedirect($this->productModel, $productId, 'Sản phẩm', BASE_URL . '/admin/products');

        $operation = fn() => $this->productModel->increaseStock($productId, $qty);
        $this->handleDatabaseOperation($operation, 'Cập nhật tồn kho thành công', BASE_URL . '/admin/products');
        $this->redirect(BASE_URL . '/admin/products');
    }

    /**
     * Ngừng/Mở kinh doanh
     */
    public function toggleSellingAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/products');
        }

        $this->verifyCsrf();

        $productId = (int) $this->getPost('product_id');
        $isActive = (int) $this->getPost('is_active');
        $this->findOrRedirect($this->productModel, $productId, 'Sản phẩm', BASE_URL . '/admin/products');

        $operation = fn() => $this->productModel->setActive($productId, $isActive);
        $msg = $isActive ? 'Đã mở bán sản phẩm' : 'Đã ngừng kinh doanh sản phẩm';
        $this->handleDatabaseOperation($operation, $msg, BASE_URL . '/admin/products');
        $this->redirect(BASE_URL . '/admin/products');
    }

    // ==================== ADMIN: FLASH SALE ====================

    /**
     * Trang quản lý Flash Sale theo ngày
     * URL: /admin/flashsale?date=YYYY-MM-DD
     */
    public function flashsaleAction()
    {
        $this->requireAdmin();

        $date = (string)$this->getQuery('date', date('Y-m-d'));
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$dt || $dt->format('Y-m-d') !== $date) {
            $date = date('Y-m-d');
        }

        $items = [];
        $dbReady = true;
        $dbError = null;

        try {
            $items = $this->flashSaleModel->getItemsForDate($date);
        } catch (\mysqli_sql_exception $e) {
            $dbReady = false;
            $dbError = APP_DEBUG ? $e->getMessage() : 'Bảng flash_sale_items chưa tồn tại. Vui lòng chạy file SQL upgrade_flashsale_admin.sql.';
        } catch (\Exception $e) {
            $dbReady = false;
            $dbError = APP_DEBUG ? $e->getMessage() : 'Không thể tải dữ liệu Flash Sale. Vui lòng thử lại.';
        }

        // Danh sách sản phẩm để chọn (ẩn thùng rác)
        $products = $this->productModel->getAdminProducts(false);

        $selectedProductIds = [];
        foreach ($items as $it) {
            $selectedProductIds[(int)$it['product_id']] = true;
        }

        $this->view('admin/flashsale', [
            'date' => $date,
            'items' => $items,
            'products' => $products,
            'selectedProductIds' => $selectedProductIds,
            'dbReady' => $dbReady,
            'dbError' => $dbError,
        ]);
    }

    /**
     * Thêm sản phẩm vào Flash Sale theo ngày
     * POST: date, product_id, sort_order
     */
    public function flashsaleAddAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/flashsale');
            return;
        }

        $this->verifyCsrf();

        $date = (string)$this->getPost('date', date('Y-m-d'));
        $dt = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$dt || $dt->format('Y-m-d') !== $date) {
            $date = date('Y-m-d');
        }

        $productId = (int)$this->getPost('product_id', 0);
        $sortOrder = (int)$this->getPost('sort_order', 0);

        if ($productId <= 0) {
            $this->setFlash('error', 'Vui lòng chọn sản phẩm hợp lệ');
            $this->redirect(BASE_URL . '/admin/flashsale?date=' . urlencode($date));
        }

        // Ensure product exists
        $this->findOrRedirect($this->productModel, $productId, 'Sản phẩm', BASE_URL . '/admin/flashsale?date=' . urlencode($date));

        $operation = function () use ($date, $productId, $sortOrder) {
            return $this->flashSaleModel->upsertItem($date, $productId, $sortOrder);
        };

        $this->handleDatabaseOperation($operation, 'Đã thêm sản phẩm vào Flash Sale', BASE_URL . '/admin/flashsale?date=' . urlencode($date));
        $this->redirect(BASE_URL . '/admin/flashsale?date=' . urlencode($date));
    }

    /**
     * Xóa item Flash Sale
     */
    public function flashsaleDeleteAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/flashsale');
            return;
        }

        $this->verifyCsrf();

        $id = (int)($this->route_params['id'] ?? 0);
        $date = (string)$this->getQuery('date', date('Y-m-d'));

        if ($id <= 0) {
            $this->setFlash('error', 'ID Flash Sale không hợp lệ');
            $this->redirect(BASE_URL . '/admin/flashsale?date=' . urlencode($date));
        }

        $operation = function () use ($id) {
            return $this->flashSaleModel->deleteItem($id);
        };

        $this->handleDatabaseOperation($operation, 'Đã xóa khỏi Flash Sale', BASE_URL . '/admin/flashsale?date=' . urlencode($date));
        $this->redirect(BASE_URL . '/admin/flashsale?date=' . urlencode($date));
    }

    /**
     * Lưu thứ tự + bật/tắt items Flash Sale
     */
    public function flashsaleSaveAction()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/admin/flashsale');
            return;
        }

        $this->verifyCsrf();

        $date = (string)$this->getPost('date', date('Y-m-d'));
        $sortOrders = (array)$this->getPost('sort_order', []);
        $activeIds = (array)$this->getPost('active', []);

        if (empty($sortOrders)) {
            $this->setFlash('info', 'Không có thay đổi để lưu');
            $this->redirect(BASE_URL . '/admin/flashsale?date=' . urlencode($date));
        }

        $operation = function () use ($sortOrders, $activeIds) {
            return $this->flashSaleModel->bulkUpdate($sortOrders, $activeIds);
        };

        $this->handleDatabaseOperation($operation, 'Đã cập nhật Flash Sale', BASE_URL . '/admin/flashsale?date=' . urlencode($date));
        $this->redirect(BASE_URL . '/admin/flashsale?date=' . urlencode($date));
    }
}