<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * Review Model
 */
class Review extends \BaseModel
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'product_id', 'rating', 'title', 'comment', 'is_approved'];

    /**
     * Lấy tất cả đánh giá của một sản phẩm
     */
    public function getByProductId(int $productId, bool $approvedOnly = true): array
    {
        $sql = "SELECT r.*, u.fullname, u.email
                FROM {$this->table} r
                JOIN user u ON r.user_id = u.id
                WHERE r.product_id = ?";

        if ($approvedOnly) {
            $sql .= " AND r.is_approved = 1";
        }

        $sql .= " ORDER BY r.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lấy đánh giá của user cho một sản phẩm
     */
    public function getUserReview(int $userId, int $productId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    /**
     * Tính điểm đánh giá trung bình của sản phẩm
     */
    public function getAverageRating(int $productId): array
    {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews
                FROM {$this->table}
                WHERE product_id = ? AND is_approved = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return [
            'average' => $row && $row['avg_rating'] ? round((float)$row['avg_rating'], 1) : 0,
            'total' => $row ? (int)$row['total_reviews'] : 0,
        ];
    }

    /**
     * Lấy thống kê đánh giá theo số sao
     */
    public function getRatingStats(int $productId): array
    {
        $sql = "SELECT rating, COUNT(*) as count
                FROM {$this->table}
                WHERE product_id = ? AND is_approved = 1
                GROUP BY rating
                ORDER BY rating DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();

        $stats = [];
        for ($i = 5; $i >= 1; $i--) {
            $stats[$i] = 0;
        }

        while ($row = $result->fetch_assoc()) {
            $stats[(int)$row['rating']] = (int)$row['count'];
        }

        return $stats;
    }

    /**
     * Kiểm tra user đã mua sản phẩm chưa (tuỳ chọn)
     */
    public function hasUserPurchased(int $userId, int $productId): bool
    {
        $sql = "SELECT COUNT(*) as cnt FROM order_items oi
                JOIN orders o ON oi.order_id = o.id
                WHERE o.user_id = ? AND oi.product_id = ? AND o.status <> 'cancelled'";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row && ((int)$row['cnt'] > 0);
    }

    /**
     * Lấy tất cả đánh giá cho admin (nếu cần)
     */
    public function getAllForAdmin(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT r.*, u.fullname, u.email, p.name as product_name
                FROM {$this->table} r
                JOIN user u ON r.user_id = u.id
                JOIN products p ON r.product_id = p.id
                ORDER BY r.created_at DESC
                LIMIT ? OFFSET ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $perPage, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Đếm tổng số đánh giá
     */
    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) as cnt FROM {$this->table}";
        $result = $this->db->query($sql);
        $row = $result->fetch_assoc();
        return $row ? (int)$row['cnt'] : 0;
    }

    /**
     * Duyệt / từ chối đánh giá
     */
    public function approve(int $id, int $approved = 1): bool
    {
        return (bool)$this->update($id, ['is_approved' => $approved]);
    }

    /**
 * Cập nhật cache rating trung bình + tổng số đánh giá vào bảng products
 * - products.rating (DECIMAL)
 * - products.rating_count (INT)
 * Nếu DB chưa có các cột này thì bỏ qua để tránh lỗi.
 */
public function updateProductRating(int $productId): bool
{
    $stats = $this->getAverageRating($productId);
    $avg = (float)($stats['average'] ?? 0);
    $total = (int)($stats['total'] ?? 0);

    $hasRating = $this->hasColumn('products', 'rating');
    $hasCount = $this->hasColumn('products', 'rating_count');

    if (!$hasRating && !$hasCount) {
        return true;
    }

    if ($hasRating && $hasCount) {
        $sql = "UPDATE products SET rating = ?, rating_count = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('dii', $avg, $total, $productId);
        return (bool)$stmt->execute();
    }

    if ($hasRating) {
        $sql = "UPDATE products SET rating = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('di', $avg, $productId);
        return (bool)$stmt->execute();
    }

    // only count column exists
    $sql = "UPDATE products SET rating_count = ? WHERE id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param('ii', $total, $productId);
    return (bool)$stmt->execute();
}

/**
 * Helper: check if a column exists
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
}