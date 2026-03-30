<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * Product Model
 */
class Product extends \BaseModel
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    // Note: BaseModel::create/update will only accept fields in $fillable
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'price',
        'original_price', // giá gốc (nếu có khuyến mãi)
        'rating', // điểm trung bình (reviews_migration)
        'rating_count', // tổng số đánh giá (cache)
        'stock',
        'image_url',
        // Chi tiết sản phẩm (JSON) - tuỳ chọn
        'specifications',
        'features',
        // Admin nâng cao
        'supplier_name',
        'is_active',
        'deleted_at'
    ];

    /**
     * Điều kiện "public" (khách hàng nhìn thấy):
     * - Không nằm trong thùng rác (deleted_at IS NULL)
     * - Đang kinh doanh (is_active = 1)
     */
    private function publicWhere(string $alias = ''): string
    {
        $prefix = $alias !== '' ? ($alias . '.') : '';
        // Lưu ý: cột is_active / deleted_at được bổ sung ở migration.
        return "{$prefix}deleted_at IS NULL AND {$prefix}is_active = 1";
    }

    /**
     * Kiểm tra sản phẩm còn được phép bán (không bị xóa mềm + không ngừng kinh doanh)
     */
    public function isSellable(int $productId): bool
    {
        $sql = "SELECT id FROM {$this->table} WHERE id = ? AND {$this->publicWhere()} LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return !empty($res);
    }

    /**
     * Get products that are currently on sale (original_price > price).
     *
     * This is used for the Flash Sale section on the homepage so it stays
     * consistent with product list/detail pages (which already use
     * price + original_price).
     */
    public function getFlashSaleProducts(int $limit = 5): array
    {
        $limit = max(1, (int)$limit);

        // 1) Nếu Admin đã cấu hình danh sách Flash Sale cho ngày hôm nay, ưu tiên dùng danh sách đó
        // (Nếu bảng chưa migrate thì sẽ throw -> rơi xuống fallback bên dưới)
        try {
            $today = (new \DateTime('now'))->format('Y-m-d');
            $sql = "SELECT p.*
                    FROM flash_sale_items f
                    JOIN {$this->table} p ON p.id = f.product_id
                    WHERE f.sale_date = ?
                      AND f.is_active = 1
                      AND p.deleted_at IS NULL
                      AND p.is_active = 1
                      AND p.stock > 0
                    ORDER BY f.sort_order ASC, f.id ASC
                    LIMIT ?";

            $stmt = $this->db->prepare($sql);
            $stmt->bind_param('si', $today, $limit);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

            if (!empty($rows)) {
                return $rows;
            }
        } catch (\mysqli_sql_exception $e) {
            // Bỏ qua: chưa có bảng flash_sale_items hoặc lỗi SQL -> fallback hành vi cũ
        } catch (\Exception $e) {
            // Bỏ qua
        }

        // 2) Fallback hành vi cũ: tự động lấy các sản phẩm có giảm giá nhiều nhất (original_price > price)
        $sql = "SELECT * FROM {$this->table}
                WHERE {$this->publicWhere()}
                  AND stock > 0
                  AND original_price IS NOT NULL
                  AND original_price > price
                ORDER BY ((original_price - price) / original_price) DESC, created_at DESC
                LIMIT ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Tìm sản phẩm theo SKU/mã
     */
    public function findBySku($sku)
    {
        return $this->findOneBy('sku', $sku);
    }

    /**
     * Get products with pagination (kept for backward compatibility)
     */
    public function paginate($page = 1, $perPage = ITEMS_PER_PAGE, $categoryId = null)
    {
        return $this->paginateFiltered($page, $perPage, [
            'category_id' => $categoryId,
            'search' => '',
            'sort' => '',
            'min_price' => null,
            'max_price' => null,
            'in_stock' => false,
        ]);
    }

    /**
     * Pagination with filters (category/search/sort/price range/in stock)
     */
    public function paginateFiltered($page = 1, $perPage = ITEMS_PER_PAGE, array $filters = [])
{
    $offset = ($page - 1) * $perPage;

    // 1) Lấy danh sách sản phẩm theo filter/pagination (KHÔNG join reviews để nhẹ)
    $sql = "SELECT p.* FROM {$this->table} p WHERE {$this->publicWhere('p')}";
    $types = '';
    $params = [];

    // Category
    if (!empty($filters['category_id'])) {
        $sql .= " AND p.category_id = ?";
        $types .= 'i';
        $params[] = (int)$filters['category_id'];
    }

    // Search
    if (!empty($filters['search'])) {
        $sql .= " AND (p.name LIKE ? OR p.sku LIKE ? OR p.description LIKE ?)";
        $types .= 'sss';
        $term = '%' . $filters['search'] . '%';
        $params[] = $term;
        $params[] = $term;
        $params[] = $term;
    }

    // Price range (applies to current price)
    if (isset($filters['min_price']) && $filters['min_price'] !== null) {
        $sql .= " AND p.price >= ?";
        $types .= 'd';
        $params[] = (float)$filters['min_price'];
    }

    if (isset($filters['max_price']) && $filters['max_price'] !== null) {
        $sql .= " AND p.price <= ?";
        $types .= 'd';
        $params[] = (float)$filters['max_price'];
    }

    // In stock
    if (!empty($filters['in_stock'])) {
        $sql .= " AND p.stock > 0";
    }

    // Sorting
    $sort = $filters['sort'] ?? '';
    switch ($sort) {
        case 'price_asc':
            $sql .= " ORDER BY p.price ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY p.price DESC";
            break;
        case 'newest':
        default:
            $sql .= " ORDER BY p.created_at DESC";
            break;
    }

    // Pagination
    $sql .= " LIMIT ? OFFSET ?";
    $types .= 'ii';
    $params[] = (int)$perPage;
    $params[] = (int)$offset;

    $stmt = $this->db->prepare($sql);
    if ($types !== '') {
        $this->bindParams($stmt, $types, $params);
    }
    $stmt->execute();

    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    if (empty($rows)) {
        return [];
    }

    // 2) Dùng cache products.rating + products.rating_count nếu có.
    //    Nếu cache chưa có (rating_count = 0) thì mới JOIN (query) bảng reviews để lấy AVG/COUNT cho nhóm sản phẩm đang hiển thị,
    //    sau đó cập nhật cache để lần sau load nhanh hơn.
    $hasRating = $this->hasColumn('products', 'rating');
    $hasRatingCount = $this->hasColumn('products', 'rating_count');

    $needRefreshIds = [];
    foreach ($rows as $r) {
        $cnt = $hasRatingCount ? (int)($r['rating_count'] ?? 0) : 0;
        $avg = $hasRating ? (float)($r['rating'] ?? 0) : 0;

        // refresh khi chưa có cache (hoặc cache rỗng)
        if (!$hasRating || !$hasRatingCount || $cnt <= 0) {
            $needRefreshIds[] = (int)$r['id'];
        }
    }

    $liveMap = [];
    if (!empty($needRefreshIds)) {
        $placeholders = implode(',', array_fill(0, count($needRefreshIds), '?'));
        $sqlRv = "SELECT product_id,
                         ROUND(AVG(rating), 1) AS avg_rating,
                         COUNT(*) AS review_count
                  FROM reviews
                  WHERE is_approved = 1
                    AND product_id IN ($placeholders)
                  GROUP BY product_id";

        $stmtRv = $this->db->prepare($sqlRv);
        $typesRv = str_repeat('i', count($needRefreshIds));
        $paramsRv = $needRefreshIds;
        $this->bindParams($stmtRv, $typesRv, $paramsRv);
        $stmtRv->execute();
        $resRv = $stmtRv->get_result();

        while ($row = $resRv->fetch_assoc()) {
            $pid = (int)$row['product_id'];
            $liveMap[$pid] = [
                'avg' => $row['avg_rating'] !== null ? (float)$row['avg_rating'] : 0.0,
                'count' => (int)($row['review_count'] ?? 0),
            ];
        }

        // 3) Update cache vào products (nếu đủ cột)
        if ($hasRating && $hasRatingCount && !empty($liveMap)) {
            $upd = $this->db->prepare("UPDATE {$this->table} SET rating = ?, rating_count = ? WHERE id = ?");
            foreach ($liveMap as $pid => $v) {
                $avg = (float)$v['avg'];
                $cnt = (int)$v['count'];
                // Chỉ update khi có ít nhất 1 đánh giá
                if ($cnt > 0) {
                    $upd->bind_param('dii', $avg, $cnt, $pid);
                    $upd->execute();
                }
            }
        }
    }

    // 4) Chuẩn hoá output cho View:
    //    - rating_avg: điểm hiển thị
    //    - rating_count: số đánh giá hiển thị
    foreach ($rows as &$p) {
        $pid = (int)$p['id'];

        $cachedAvg = $hasRating ? (float)($p['rating'] ?? 0) : 0.0;
        $cachedCnt = $hasRatingCount ? (int)($p['rating_count'] ?? 0) : 0;

        if ($cachedCnt > 0) {
            $p['rating_avg'] = $cachedAvg;
            $p['rating_count'] = $cachedCnt;
        } elseif (isset($liveMap[$pid]) && (int)$liveMap[$pid]['count'] > 0) {
            $p['rating_avg'] = (float)$liveMap[$pid]['avg'];
            $p['rating_count'] = (int)$liveMap[$pid]['count'];

            // đảm bảo p.rating/p.rating_count phản ánh cache mới khi view dùng fallback
            if ($hasRating) {
                $p['rating'] = $p['rating_avg'];
            }
            if ($hasRatingCount) {
                $p['rating_count'] = $p['rating_count'];
            }
        } else {
            $p['rating_avg'] = 0.0;
            $p['rating_count'] = 0;
        }
    }
    unset($p);

    return $rows;
}

    /**
     * Count total products with filters (for pagination)
     */
    public function countFiltered(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE {$this->publicWhere()}";
        $types = '';
        $params = [];

        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $types .= 'i';
            $params[] = (int)$filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR sku LIKE ? OR description LIKE ?)";
            $types .= 'sss';
            $term = '%' . $filters['search'] . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== null) {
            $sql .= " AND price >= ?";
            $types .= 'd';
            $params[] = (float)$filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== null) {
            $sql .= " AND price <= ?";
            $types .= 'd';
            $params[] = (float)$filters['max_price'];
        }

        if (!empty($filters['in_stock'])) {
            $sql .= " AND stock > 0";
        }

        $stmt = $this->db->prepare($sql);
        if ($types !== '') {
            $this->bindParams($stmt, $types, $params);
        }
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Helper: bind dynamic params for mysqli prepared statements
     */
    private function bindParams($stmt, string $types, array &$params): void
    {
        $bind = [];
        $bind[] = $types;

        foreach ($params as $k => &$val) {
            $bind[] = &$val;
        }

        call_user_func_array([$stmt, 'bind_param'], $bind);
    }


/**
 * Helper: check if a column exists (avoid SQL errors on older DBs)
 */
private function hasColumn(string $table, string $column): bool
{
    try {
        $stmt = $this->db->prepare("SHOW COLUMNS FROM `{$table}` LIKE ?");
        $stmt->bind_param('s', $column);
        $stmt->execute();
        $res = $stmt->get_result();
        return (bool)$res->fetch_assoc();
    } catch (\Exception $e) {
        return false;
    }
}

    /**
     * Get products by category (legacy, kept)
     */
    public function getByCategory($categoryId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->publicWhere()} AND category_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get category by slug
     */
    public function getCategoryBySlug($slug)
    {
        $sql = "SELECT * FROM categories WHERE slug = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Count products by category (legacy)
     */
    public function countByCategory($categoryId)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE {$this->publicWhere()} AND category_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }

    /**
     * Search products (legacy)
     */
    public function search($keyword, $limit = null)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE {$this->publicWhere()} 
                  AND (name LIKE ? 
                    OR sku LIKE ? 
                    OR description LIKE ?)";

        if ($limit !== null) {
            $sql .= " LIMIT ?";
        }

        $stmt = $this->db->prepare($sql);
        $searchTerm = '%' . $keyword . '%';

        if ($limit !== null) {
            $stmt->bind_param('sssi', $searchTerm, $searchTerm, $searchTerm, $limit);
        } else {
            $stmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get products in stock
     */
    public function getInStock()
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->publicWhere()} AND stock > 0 ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Cập nhật tồn kho
     */
    public function updateStock($productId, $quantity)
    {
        $sql = "UPDATE {$this->table} SET stock = stock + ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $quantity, $productId);
        return $stmt->execute();
    }

    /**
     * Check if product has enough stock
     */
    public function hasStock($productId, $quantity)
    {
        $product = $this->findSellable($productId);
        return $product && (int)$product['stock'] >= (int)$quantity;
    }

    /**
     * Find sản phẩm "được phép bán" (public) theo id
     */
    public function findSellable(int $id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? AND {$this->publicWhere()} LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Decrease stock
     */
    public function decreaseStock($productId, $quantity)
    {
        return $this->updateStock($productId, -$quantity);
    }

    /**
     * Increase stock
     */
    public function increaseStock($productId, $quantity)
    {
        return $this->updateStock($productId, $quantity);
    }

    /**
     * Check if product is used in orders
     */
    public function isUsedInOrders($productId)
    {
        $sql = "SELECT COUNT(*) as count FROM order_items WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    /**
     * Check if product is in any cart
     */
    public function isInCart($productId)
    {
        $sql = "SELECT COUNT(*) as count FROM cart WHERE product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    // ==================== ADMIN NÂNG CAO ====================

    /**
     * Danh sách sản phẩm (admin) - mặc định ẩn thùng rác
     */
    public function getAdminProducts(bool $includeTrash = false): array
    {
        $sql = "SELECT * FROM {$this->table}";
        if (!$includeTrash) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        $sql .= " ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Danh sách thùng rác
     */
    public function getTrashProducts(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Xóa mềm: đưa vào thùng rác
     */
    public function softDelete(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW(), is_active = 0 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        return (bool)$stmt->execute();
    }

    /**
     * Khôi phục từ thùng rác
     */
    public function restore(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET deleted_at = NULL WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        return (bool)$stmt->execute();
    }

    /**
     * Ngừng/Mở kinh doanh
     */
    public function setActive(int $id, int $isActive): bool
    {
        $isActive = $isActive ? 1 : 0;
        $sql = "UPDATE {$this->table} SET is_active = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $isActive, $id);
        return (bool)$stmt->execute();
    }

    /**
     * Đặt tồn kho tuyệt đối (ít dùng) - giữ lại cho admin nếu cần
     */
    public function setStock(int $id, int $stock): bool
    {
        $stock = max(0, $stock);
        $sql = "UPDATE {$this->table} SET stock = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $stock, $id);
        return (bool)$stmt->execute();
    }

    /**
     * Thống kê nhanh cho dashboard
     */
    public function countNonDeleted(): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Hàm `countTrash`: xử lý một bước nghiệp vụ trong lớp hiện tại.
     */
    public function countTrash(): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE deleted_at IS NOT NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }
}