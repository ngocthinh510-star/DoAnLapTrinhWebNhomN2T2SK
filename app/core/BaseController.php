<?php
declare(strict_types=1);

if (!function_exists('e')) {
    /** @param mixed $value */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

abstract class BaseController
{
    /**
     * Hiển thị view app/views/<view>.php, ví dụ render('admin/users', ['users' => $users]).
     * $withLayout = true : header.php -> sidebar.php -> view -> footer.php
     * $withLayout = false: chỉ view (dùng cho login.php, tự chứa HTML đầy đủ)
     *
     * Biến tự có trong mọi view (không cần truyền):
     *   $currentUser (id, username, full_name, role) | $csrfField (HTML, in thô) | $flash (type, message) hoặc null
     */
    protected function render(string $view, array $data = [], bool $withLayout = true): void
    {
        if (!preg_match('#^[a-z]+(/[a-z_]+)*/[A-Za-z0-9_]+$#', $view)) {
            throw new InvalidArgumentException("Tên view không hợp lệ: {$view}");
        }

        $appRoot  = dirname(__DIR__);
        $viewsDir = $appRoot . '/views';
        $files    = [];

        if ($withLayout) {
            $files[] = $viewsDir . '/layouts/header.php';
        }
        $files[] = $viewsDir . "/{$view}.php";
        if ($withLayout) {
            $files[] = $viewsDir . '/layouts/footer.php';
        }

        $projectRoot = dirname($appRoot);
        foreach ($files as $file) {
            if (!is_file($file)) {
                $relative = ltrim(str_replace($projectRoot, '', $file), '/\\');
                throw new RuntimeException('Chưa có file view: ' . $relative);
            }
        }

        if (!class_exists('CsrfMiddleware')) {
            throw new RuntimeException('Thiếu app/core/CsrfMiddleware.php (việc KY-02)');
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $vars = $data;
        $vars['currentUser'] = $this->currentUser();
        $vars['csrfField']   = CsrfMiddleware::field();
        $vars['flash']       = is_array($flash) ? $flash : ($vars['flash'] ?? null);

        $renderer = static function (string $__file, array $__vars): void {
            extract($__vars, EXTR_SKIP);
            require $__file;
        };

        foreach ($files as $file) {
            $renderer($file, $vars);
        }
    }

    /** Chuyển trang: redirect('admin', 'users') hoặc redirect('student', 'tuitions', ['id' => 3]) */
    protected function redirect(string $controller, string $action = 'index', array $params = []): void
    {
        $query = http_build_query(array_merge(['controller' => $controller, 'action' => $action], $params));
        header('Location: index.php?' . $query);
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }

    /** Đầu mọi action thêm/sửa/xóa: bắt buộc POST và đúng CSRF Token. */
    protected function requirePostWithCsrf(): void
    {
        if (!$this->isPost()) {
            http_response_code(405);
            header('Allow: POST');
            echo '405 - Chỉ chấp nhận phương thức POST';
            exit;
        }
        if (!class_exists('CsrfMiddleware') || !CsrfMiddleware::verify()) {
            http_response_code(403);
            echo '403 - CSRF Token không hợp lệ, vui lòng tải lại trang và thử lại';
            exit;
        }
    }

    /** @param string|string[] $roles */
    protected function requireRole($roles): void
    {
        AuthMiddleware::requireRole($roles);
    }

    /** $type theo Bootstrap: success | danger | warning | info */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function currentUser(): ?array
    {
        if (!AuthMiddleware::check()) {
            return null;
        }
        return [
            'id'        => (int) $_SESSION['user_id'],
            'username'  => (string) ($_SESSION['username'] ?? ''),
            'full_name' => (string) ($_SESSION['full_name'] ?? ''),
            'role'      => (string) $_SESSION['role'],
        ];
    }
}