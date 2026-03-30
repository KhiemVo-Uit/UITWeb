<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * UserAddress Model - sổ địa chỉ giao hàng của người dùng
 */
class UserAddress extends \BaseModel
{
    protected $table = 'user_addresses';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'receiver_name',
        'receiver_phone',
        'address_line',
        'ward',
        'district',
        'city',
        'note',
        'is_default'
    ];

    /**
     * Lấy danh sách địa chỉ theo user (mới nhất trước, default lên đầu)
     */
    public function getByUser(int $userId): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = ?
                ORDER BY is_default DESC, updated_at DESC, created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lấy địa chỉ mặc định (nếu có)
     */
    public function getDefaultByUser(int $userId): ?array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE user_id = ? AND is_default = 1
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    /**
     * Kiểm tra địa chỉ có thuộc về user không
     */
    public function findOwned(int $addressId, int $userId): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? AND user_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ii', $addressId, $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    /**
     * Đặt địa chỉ mặc định
     */
    public function setDefault(int $addressId, int $userId): bool
    {
        $this->beginTransaction();
        try {
            $sql1 = "UPDATE {$this->table} SET is_default = 0 WHERE user_id = ?";
            $stmt1 = $this->db->prepare($sql1);
            $stmt1->bind_param('i', $userId);
            $stmt1->execute();

            $sql2 = "UPDATE {$this->table} SET is_default = 1 WHERE id = ? AND user_id = ?";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->bind_param('ii', $addressId, $userId);
            $ok = $stmt2->execute();

            $this->commit();
            return $ok;
        } catch (\Exception $e) {
            $this->rollback();
            throw $e;
        }
    }

    /**
     * Khi xóa địa chỉ mặc định, tự chọn 1 địa chỉ khác làm mặc định nếu còn
     */
    public function ensureDefaultExists(int $userId): void
    {
        $default = $this->getDefaultByUser($userId);
        if ($default) return;

        $sql = "SELECT id FROM {$this->table} WHERE user_id = ? ORDER BY updated_at DESC, created_at DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row && isset($row['id'])) {
            $this->setDefault((int)$row['id'], $userId);
        }
    }
}