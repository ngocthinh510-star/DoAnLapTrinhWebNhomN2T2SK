<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    private function getPdo(): PDO
    {
        require_once __DIR__ . '/../../config/database.php';

        $database = new Database();
        $pdo = $database->getConnection();

        if (!$pdo instanceof PDO) {
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu.');
        }

    return $pdo;
    }

    private function redirect(string $controller, string $action): void
    {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header('Location: ' . $base . 'index.php?controller=' . $controller . '&action=' . $action);
        exit;
    }

    private function redirectByRole(string $role): void
    {
        $home = [
            'admin'   => ['admin', 'users'],
            'teacher' => ['teacher', 'schedule'],
            'student' => ['student', 'schedule'],
            'parent'  => ['parent', 'index'],
        ];
        [$controller, $action] = $home[$role] ?? ['auth', 'login'];
        $this->redirect($controller, $action);
    }

    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirectByRole($_SESSION['role'] ?? '');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
                $error = 'Phiên làm việc không hợp lệ, vui lòng thử lại.';
            } else {
                $username = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($username === '' || $password === '') {
                    $error = 'Vui lòng nhập tên đăng nhập và mật khẩu.';
                } else {
                    $model = new UserModel($this->getPdo());
                    $user = $model->findByUsername($username);

                    if (!$user || !password_verify($password, $user['password_hash'])) {
                        $error = 'Sai tên đăng nhập hoặc mật khẩu';
                    } elseif ($user['status'] !== 'active') {
                        $error = 'Tài khoản đã bị khóa, vui lòng liên hệ quản trị viên.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['user_id']   = (int) $user['id'];
                        $_SESSION['role']      = $user['role'];
                        $_SESSION['full_name'] = $model->getFullName((int) $user['id'], $user['role']) ?: $user['username'];
                        $this->redirectByRole($user['role']);
                    }
                }
            }
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST'
            && hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
            $_SESSION = [];
            session_destroy();
        }
        $this->redirect('auth', 'login');
    }
}