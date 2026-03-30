<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * FlashSale Model
 *
 * Quản lý danh sách sản phẩm hiển thị Flash Sale theo ngày.
 *
 * Bảng: flash_sale_items
 *  - sale_date: DATE (ngày áp dụng)
 *  - product_id: INT
 *  - sort_order: INT (thứ tự hiển thị)
 *  - is_active: TINYINT (bật/tắt)
 */
class FlashSale extends \BaseModel
{
    protected $table = 'flash_sale_items';
    protected $primaryKey = 'id';

    protected $fillable = [
        'sale_date',
        'product_id',
        'sort_order',
        'is_active',
    ];

    /**
     * Lấy danh sách item (kèm thông tin sản phẩm) theo ngày
     */
    public function getItemsForDate(string $date): array
    {
        $sql = "SELECT f.*, p.name, p.price, p.original_price, p.image_url, p.stock, p.is_active AS product_active, p.deleted_at
                FROM {$this->table} f
                JOIN products p ON p.id = f.product_id
                WHERE f.sale_date = ?
                ORDER BY f.sort_order ASC, f.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Thêm/ghi đè item vào Flash Sale ngày $date
     */
    public function upsertItem(string $date, int $productId, int $sortOrder = 0): bool
    {
        $sql = "INSERT INTO {$this->table} (sale_date, product_id, sort_order, is_active)
                VALUES (?, ?, ?, 1)
                ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order), is_active = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('sii', $date, $productId, $sortOrder);
        return (bool)$stmt->execute();
    }

    /**
     * Xóa item theo id
     */
    public function deleteItem(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $id);
        return (bool)$stmt->execute();
    }

    /**
     * Update sort_order + is_active hàng loạt
     *
     * @param array $sortOrders [id => sort_order]
     * @param array $activeIds  [id, id, ...] (checkbox)
     */
    public function bulkUpdate(array $sortOrders, array $activeIds = []): bool
    {
        $activeSet = [];
        foreach ($activeIds as $id) {
            $activeSet[(int)$id] = true;
        }

        $this->db->begin_transaction();
        try {
            $sql = "UPDATE {$this->table} SET sort_order = ?, is_active = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);

            foreach ($sortOrders as $id => $sort) {
                $id = (int)$id;
                $sort = (int)$sort;
                $isActive = isset($activeSet[$id]) ? 1 : 0;
                $stmt->bind_param('iii', $sort, $isActive, $id);
                $stmt->execute();
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}