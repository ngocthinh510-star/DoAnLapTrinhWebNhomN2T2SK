<?php
declare(strict_types=1);

/**
 * Kiểm tra đăng nhập và phân quyền phía Server.
 * Session keys: user_id (int), username, full_name, role.
 */
class AuthMiddleware
{
    /** role => [controller, action] của trang chủ sau khi đăng nhập */
    private const HOME = [
        'admin'   => ['admin', 'index'],
        'teacher' => ['teacher', 'schedule'],
        'student' => ['student', 'schedule'],
        'parent'  => ['parent', 'index'],
    ];

    public static function check(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['role']);
    }

    public static function role(): ?string
    {
        return self::check() ? (string) $_SESSION['role'] : null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    /** @param string|string[] $roles */
    public static function requireRole($roles): void
    {
        self::requireLogin();

        if (!in_array($_SESSION['role'], (array) $roles, true)) {
            http_response_code(403);
            $home = htmlspecialchars(self::homeUrl(), ENT_QUOTES, 'UTF-8');
            echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>403</title></head><body>'
               . '<h1>403 - Bạn không có quyền truy cập trang này</h1>'
               . '<p><a href="' . $home . '">Về trang của bạn</a></p></body></html>';
            exit;
        }
    }

    public static function homeUrl(?string $role = null): string
    {
        $role = $role ?? self::role();
        if ($role === null || !isset(self::HOME[$role])) {
            return 'index.php?controller=auth&action=login';
        }
        [$controller, $action] = self::HOME[$role];
        return "index.php?controller={$controller}&action={$action}";
    }
}
