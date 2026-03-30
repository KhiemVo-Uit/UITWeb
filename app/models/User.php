<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * User Model
 */
class User extends \BaseModel
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $fillable = ['email', 'password', 'fullname', 'phone', 'address', 'dob', 'gender', 'avatar', 'role'];

    /**
     * Tìm user theo email
     */
    public function findByEmail($email)
    {
        return $this->findOneBy('email', $email);
    }

    /**
     * Tìm user theo số điện thoại
     */
    public function findByPhone($phone)
    {
        return $this->findOneBy('phone', $phone);
    }

    /**
     * Tạo user mới và hash mật khẩu trước khi lưu
     */
    public function createUser($data)
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->create($data);
    }

    /**
     * Verify user password
     */
    public function verifyPassword($email, $password)
    {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        return password_verify($password, $user['password']);
    }

    /**
     * Cập nhật/đổi mật khẩu user
     */
    public function updatePassword($userId, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($userId, ['password' => $hashedPassword]);
    }

    /**
     * Check if email exists
     */
    public function emailExists($email, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = ?";
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
        }
        
        $stmt = $this->db->prepare($sql);
        
        if ($excludeId !== null) {
            $stmt->bind_param('si', $email, $excludeId);
        } else {
            $stmt->bind_param('s', $email);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['count'] > 0;
    }

    /**
     * Check if phone exists
     */
    public function phoneExists($phone, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE phone = ?";
        
        if ($excludeId !== null) {
            $sql .= " AND id != ?";
        }
        
        $stmt = $this->db->prepare($sql);
        
        if ($excludeId !== null) {
            $stmt->bind_param('si', $phone, $excludeId);
        } else {
            $stmt->bind_param('s', $phone);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['count'] > 0;
    }

    /**
     * Check if user has orders
     */
    public function hasOrders($userId)
    {
        $sql = "SELECT COUNT(*) as count FROM orders WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    // ==================== DASHBOARD / TỔNG QUAN (ADMIN) ====================

    /**
     * Người dùng mới đăng ký (mặc định lấy role=customer)
     */
    public function getLatestCustomers(int $limit = 5): array
    {
        $limit = max(1, (int)$limit);
        $sql = "SELECT id, fullname, email, created_at
                FROM {$this->table}
                WHERE role = 'customer'
                ORDER BY created_at DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}