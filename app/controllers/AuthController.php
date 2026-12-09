<?php
declare(strict_types=1);

class AuthController extends BaseController
{
    /** Hash giả để thời gian phản hồi giống nhau khi tên đăng nhập không tồn tại. */
    private const DUMMY_HASH = '$2y$12$ouQZxWt4LRJ3XnkFUDw7i.1Dt4XR0tOTFGTHmpXFfQgAR6BF5V2ei';

    /** GET: hiện form đăng nhập | POST: xử lý đăng nhập */
    public function login(): void
    {
        if (AuthMiddleware::check()) {
            header('Location: ' . AuthMiddleware::homeUrl());
            exit;
        }
        if ($this->isPost()) {
            $this->handleLogin();
            return;
        }
        $this->render('auth/login', ['error' => null, 'username' => ''], false);
    }

    /** POST: đăng xuất, hủy sạch session */
    public function logout(): void
    {
        $this->requirePostWithCsrf();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        header('Location: index.php?controller=auth&action=login');
        exit;
    }

    private function handleLogin(): void
    {
        if (!class_exists('CsrfMiddleware') || !CsrfMiddleware::verify()) {
            http_response_code(403);
            echo '403 - CSRF Token không hợp lệ, vui lòng tải lại trang đăng nhập';
            exit;
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->showLoginError('Vui lòng nhập tên đăng nhập và mật khẩu', $username);
            return;
        }

        $user = (new UserModel())->findByUsername($username);
        $passwordOk = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH);

        if ($user === null || !$passwordOk) {
            $this->showLoginError('Tên đăng nhập hoặc mật khẩu không đúng', $username);
            return;
        }
        if ($user['status'] !== 'active') {
            $this->showLoginError('Tài khoản đã bị khóa, vui lòng liên hệ quản trị viên', $username);
            return;
        }

        // Chỉ tạo dữ liệu session khi đăng nhập thành công
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        header('Location: ' . AuthMiddleware::homeUrl($user['role']));
        exit;
    }

    private function showLoginError(string $message, string $username): void
    {
        $this->render('auth/login', ['error' => $message, 'username' => $username], false);
    }
}
