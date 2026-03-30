<?php

namespace App\Models;

require_once CORE_PATH . '/BaseModel.php';

/**
 * RememberToken Model
 *
 * Table: remember_tokens
 * Used for "Remember me" persistent login.
 */
class RememberToken extends \BaseModel
{
    protected $table = 'remember_tokens';
    protected $primaryKey = 'id';

    /**
     * Tìm token còn hiệu lực theo selector.
     */
    public function findValidBySelector(string $selector): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE selector = ? AND expires_at > NOW() LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $selector);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    /**
     * Tạo mới 1 dòng token trong DB.
     */
    public function createToken(int $userId, string $selector, string $tokenHash, string $expiresAt): int
    {
        $sql = "INSERT INTO {$this->table} (user_id, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('isss', $userId, $selector, $tokenHash, $expiresAt);
        $stmt->execute();
        return (int)$this->db->insert_id;
    }

    /**
     * Rotate/update token hash + expiry.
     */
    public function updateToken(int $id, string $tokenHash, string $expiresAt): bool
    {
        $sql = "UPDATE {$this->table} SET token_hash = ?, expires_at = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('ssi', $tokenHash, $expiresAt, $id);
        return $stmt->execute();
    }

    /**
     * Xoá token theo selector.
     */
    public function deleteBySelector(string $selector): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE selector = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $selector);
        return $stmt->execute();
    }

    /**
     * Xoá toàn bộ token của user (ví dụ khi đổi mật khẩu).
     */
    public function deleteByUserId(int $userId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $userId);
        return $stmt->execute();
    }
}