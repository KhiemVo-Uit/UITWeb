<?php

namespace App\Controllers;

require_once CORE_PATH . '/BaseController.php';
require_once APP_PATH . '/models/Product.php';
require_once APP_PATH . '/models/Category.php';
require_once APP_PATH . '/models/HomeBanner.php';

use App\Models\Product;
use App\Models\Category;
use App\Models\HomeBanner;

/**
 * Home Controller
 */
class HomeController extends \BaseController
{
    private $productModel;
    private $categoryModel;
    private $bannerModel;

    /**
     * Khởi tạo controller: gọi parent constructor và chuẩn bị các model/dịch vụ cần dùng.
     */
    public function __construct($route_params)
    {
        parent::__construct($route_params);
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->bannerModel = new HomeBanner();
    }

    /**
     * Home page
     */
    public function indexAction()
    {
        $products = $this->productModel->getInStock();
        // Only show products that actually have a discount set (original_price > price)
        $flashSaleProducts = $this->productModel->getFlashSaleProducts(5);

        // Parse specifications để lấy thông tin màn hình
        foreach ($products as &$product) {
            $product['screen_specs'] = $this->getScreenSpecs($product);
        }
        foreach ($flashSaleProducts as &$product) {
            $product['screen_specs'] = $this->getScreenSpecs($product);
        }

        // Flash sale countdown: count down to the next occurrence of FLASH_SALE_END_TIME (daily)
        $now = new \DateTime('now');
        $endTimeStr = (defined('FLASH_SALE_END_TIME') ? FLASH_SALE_END_TIME : '23:59:59');
        $end = new \DateTime($now->format('Y-m-d') . ' ' . $endTimeStr);
        if ($end <= $now) {
            $end->modify('+1 day');
        }
        // Pass milliseconds so JS can work without extra conversions
        $flashSaleEndTsMs = (int)($end->getTimestamp() * 1000);
        $flashSaleServerNowTsMs = (int)(microtime(true) * 1000);
        $categories = $this->categoryModel->getAllCategories();

        // Banner trang chủ (Admin cấu hình). Nếu DB chưa migrate hoặc chưa cấu hình -> fallback.
        $mainBanners = [];
        $sideBanners = [];
        try {
            $mainBanners = $this->bannerModel->getActiveByPosition('main');
            $sideBanners = $this->bannerModel->getActiveByPosition('side');
        } catch (\Exception $ignored) {
        }
        
        $this->view('home/index', [
            'products' => $products,
            'flashSaleProducts' => $flashSaleProducts,
            'flashSaleEndTsMs' => $flashSaleEndTsMs,
            'flashSaleServerNowTsMs' => $flashSaleServerNowTsMs,
            'categories' => $categories,
            'mainBanners' => $mainBanners,
            'sideBanners' => $sideBanners,
        ]);
    }

    /**
     * Lấy thông tin màn hình từ specifications, trả về array với resolution + size
     */
    private function getScreenSpecs($product)
    {
        if (empty($product['specifications'])) {
            return ['resolution' => '', 'size' => ''];
        }

        $specs = json_decode($product['specifications'], true);
        if (!is_array($specs) || empty($specs['Màn hình'])) {
            return ['resolution' => '', 'size' => ''];
        }

        $screenSpecs = $specs['Màn hình'];
        $size = '';
        $resolution = '';

        foreach ($screenSpecs as $spec) {
            if (isset($spec['name']) && isset($spec['value'])) {
                if ($spec['name'] === 'Kích thước') {
                    // Lấy chỉ số inch: "6.1 inch" -> "6.1\""
                    $size = preg_replace('/\s*inch\s*/', '"', $spec['value']);
                } elseif ($spec['name'] === 'Độ phân giải') {
                    $resolution = $spec['value'];
                }
            }
        }

        // Format độ phân giải: nếu là pixel (xxxx×yyyy) thì map thành text
        if (!empty($resolution)) {
            // Nếu là dạng pixel, map thành text tương ứng
            if (preg_match('/(\d+)×(\d+)/', $resolution, $m)) {
                $width = (int)$m[1];
                $height = (int)$m[2];
                $pixels = $width * $height;
                
                // Mapping pixel thành resolution name
                if ($pixels >= 2800000) { // ~2796×1290 trở lên
                    $resolution = 'QHD+';
                } elseif ($pixels >= 2900000) { // ~2960×1440
                    $resolution = '2K';
                } elseif ($pixels >= 2500000) { // ~2556×1179, 2778×1284
                    $resolution = 'FHD+';
                } elseif ($pixels >= 1440000) { // ~1.5K
                    $resolution = '1.5K';
                } elseif ($pixels >= 1000000) { // FHD
                    $resolution = 'FHD';
                } else {
                    $resolution = 'HD+';
                }
            }
        }

        return [
            'resolution' => $resolution,
            'size' => $size
        ];
    }
}