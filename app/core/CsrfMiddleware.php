<?php
declare(strict_types=1);

/**
 * CSRF cho form POST. Tên hàm theo hợp đồng chung:
 *   token()  : trả về token hiện tại trong session
 *   field()  : trả về HTML <input type="hidden"> (in thô trong view, dùng qua $csrfField)
 *   verify() : true nếu $_POST['csrf_token'] khớp token trong session, ngược lại false
 * Hàm verify() KHÔNG tự exit, nơi gọi (BaseController, AuthController) tự trả lỗi 403.
 */
class CsrfMiddleware
{
    private const KEY = 'csrf_token';

    public static function token(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="' . self::KEY . '" value="' . $token . '">';
    }

    public static function verify(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $sessionToken = $_SESSION[self::KEY] ?? '';
        $postToken    = $_POST[self::KEY] ?? '';

        if (!is_string($sessionToken) || !is_string($postToken) || $sessionToken === '' || $postToken === '') {
            return false;
        }
        return hash_equals($sessionToken, $postToken);
    }

    /** Tên cũ của Khuyên, giữ lại để view nào lỡ gọi vẫn chạy. */
    public static function getToken(): string
    {
        return self::token();
    }

    public static function inputField(): string
    {
        return self::field();
    }
}
