<?php

namespace Core;

/**
 * Helper CSRF đơn giản để chống giả mạo request.
 *
 * Cách dùng:
 *  - In views: echo \Core\Csrf::field();
 *  - In controllers (POST handlers): $this->verifyCsrf();
 */
class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    /**
     * Lấy (hoặc tạo mới) CSRF token và lưu trong session.
     */
    public static function token(): string
    {
        if (session_status() != PHP_SESSION_ACTIVE) {
            @session_start();
        }

        $token = $_SESSION[self::SESSION_KEY] ?? '';
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $_SESSION[self::SESSION_KEY] = $token;
        }

        return $token;
    }

    /**
     * Render thẻ input hidden chứa CSRF token (để nhúng vào form).
     */
    public static function field(string $name = '_csrf'): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="' . $name . '" value="' . $token . '">';
    }

    /**
     * Đọc CSRF token từ POST hoặc từ header.
     */
    public static function getFromRequest(): ?string
    {
        $postToken = $_POST['_csrf'] ?? null;
        if (is_string($postToken) && $postToken !== '') {
            return $postToken;
        }

        $headerToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (is_string($headerToken) && $headerToken !== '') {
            return $headerToken;
        }

        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            foreach (['X-CSRF-Token', 'X-Csrf-Token', 'X-CSRF-TOKEN'] as $k) {
                if (isset($headers[$k]) && is_string($headers[$k]) && $headers[$k] !== '') {
                    return $headers[$k];
                }
            }
        }

        return null;
    }

    /**
     * So sánh token gửi lên với token trong session để xác thực.
     */
    public static function verify(?string $token): bool
    {
        $sessionToken = $_SESSION[self::SESSION_KEY] ?? '';
        if (!is_string($sessionToken) || $sessionToken === '') {
            return false;
        }
        if (!is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($sessionToken, $token);
    }
}