<?php

namespace Core;

/**
 * Helper gửi email đơn giản (wrapper quanh hàm mail() hoặc cấu hình khác).
 *
 * - Tries PHP mail() if available
 * - Always logs the email content to storage/mail.log for demo/debug
 */
class Mailer
{
    /**
     * Gửi email dạng HTML.
     * Trả về true nếu gửi thành công (mail() trả true), ngược lại false.
     */
    public static function send(string $to, string $subject, string $htmlBody, ?string $fromEmail = null, ?string $fromName = null): bool
    {
        $fromEmail = $fromEmail ?: (defined('MAIL_FROM_ADDRESS') ? MAIL_FROM_ADDRESS : 'no-reply@localhost');
        $fromName = $fromName ?: (defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'Shop Online');

        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=UTF-8';
        $headers[] = 'From: ' . self::encodeHeader($fromName) . ' <' . $fromEmail . '>';

        // Always log for demo.
        self::logMail($to, $subject, $htmlBody);

        // Attempt to send via PHP mail().
        try {
            return @mail($to, self::encodeHeader($subject), $htmlBody, implode("\r\n", $headers));
        } catch (\Throwable $e) {
            return false;
        }
    }

    private static function encodeHeader(string $text): string
    {
        // Basic RFC 2047 header encoding for UTF-8
        return '=?UTF-8?B?' . base64_encode($text) . '?=';
    }

    private static function logMail(string $to, string $subject, string $htmlBody): void
    {
        $dir = defined('ROOT_PATH') ? (ROOT_PATH . '/storage') : (__DIR__ . '/../storage');
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        $file = rtrim($dir, '/') . '/mail.log';

        $entry = "\n\n" . str_repeat('=', 60) . "\n";
        $entry .= 'Time: ' . date('Y-m-d H:i:s') . "\n";
        $entry .= 'To: ' . $to . "\n";
        $entry .= 'Subject: ' . $subject . "\n";
        $entry .= "Body:\n" . $htmlBody . "\n";

        @file_put_contents($file, $entry, FILE_APPEND);
    }
}