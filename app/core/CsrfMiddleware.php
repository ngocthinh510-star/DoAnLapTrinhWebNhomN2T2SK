<?php

class CsrfMiddleware
{
    /**
     * Khởi tạo và trả về CSRF token hiện tại trong Session.
     * Dùng để nhúng vào các form POST hoặc meta tag.
     */
    public static function getToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Trả về chuỗi HTML thẻ input ẩn chứa CSRF token.
     * Cách dùng trong View (form POST): <?= CsrfMiddleware::inputField() ?>
     */
    public static function inputField(): string
    {
        $token = htmlspecialchars(self::getToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Kiểm tra tính hợp lệ của CSRF token khi nhận request POST.
     * Gọi hàm này ở đầu các Action xử lý POST hoặc trong router public/index.php.
     */
    public static function verify(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $postToken    = $_POST['csrf_token'] ?? '';

        if ($sessionToken === '' || $postToken === '' || !hash_equals($sessionToken, $postToken)) {
            http_response_code(403);
            exit('403 Forbidden - Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn (CSRF token mismatch).');
        }
    }
}