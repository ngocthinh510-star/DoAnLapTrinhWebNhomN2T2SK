<?php
declare(strict_types=1);

class AuthController extends BaseController
{
    private const DUMMY_HASH = '$2y$12$ouQZxWt4LRJ3XnkFUDw7i.1Dt4XR0tOTFGTHmpXFfQgAR6BF5V2ei';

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

    public function changePassword(): void
    {
        AuthMiddleware::requireLogin();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if ($this->isPost()) {
            if (!class_exists('CsrfMiddleware') || !CsrfMiddleware::verify()) {
                http_response_code(403);
                echo '403 - CSRF Token không hợp lệ, vui lòng tải lại trang';
                exit;
            }

            $currentPassword = (string) ($_POST['current_password'] ?? '');
            $newPassword     = (string) ($_POST['new_password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

            if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                $this->setFlash('warning', 'Vui lòng nhập đầy đủ các trường mật khẩu.');
            } elseif (!$this->isStrongPassword($newPassword)) {
                $this->setFlash('warning', 'Mật khẩu mới phải có ít nhất 8 ký tự, gồm chữ hoa, chữ thường và chữ số.');
            } elseif ($newPassword !== $confirmPassword) {
                $this->setFlash('warning', 'Mật khẩu xác nhận không khớp.');
            } else {
                try {
                    $userModel = new UserModel();
                    $result    = $userModel->updatePasswordSelfService(
                        $userId,
                        $currentPassword,
                        $newPassword,
                        (string) ($_SESSION['role'] ?? ''),
                        $_SERVER['REMOTE_ADDR'] ?? null,
                        $_SERVER['HTTP_USER_AGENT'] ?? null
                    );

                    $this->setFlash($result['ok'] ? 'success' : 'danger', (string) $result['message']);

                    if ($result['ok']) {
                        $flash = $_SESSION['flash'] ?? null;
                        session_regenerate_id(true);
                        unset($_SESSION['csrf_token']);
                        if (is_array($flash)) {
                            $_SESSION['flash'] = $flash;
                        }
                    }
                } catch (Throwable $e) {
                    error_log('Change password DB error: ' . $e->getMessage());
                    $this->setFlash('danger', 'Hệ thống đang bận, vui lòng thử lại sau.');
                }
            }

            $this->redirect('auth', 'changePassword');
        }

        $this->render('auth/change_password');
    }

    public function forgotPassword(): void
    {
        [$templateTitle, $templateBody] = $this->getResetTemplate();

        $defaultNotice = 'Vui lòng đến trực tiếp trung tâm tiếng Anh Thủ Khoa để được hỗ trợ cấp lại mật khẩu.';
        $bodyText = $templateBody !== '' ? $templateBody : $defaultNotice;
        $bodyText = str_replace(
            ['{LinkReset}', '{ThoiGianHieuLuc}'],
            [$defaultNotice, 'liên hệ trực tiếp trung tâm'],
            $bodyText
        );

        $this->render('auth/forgot_password', [
            'notice' => [
                'title' => $templateTitle !== '' ? $templateTitle : 'Yêu cầu đặt lại mật khẩu',
                'body'  => $bodyText,
            ],
        ], false);
    }

    public function resetPassword(): void
    {
        $token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));

        try {
            $userModel = new UserModel();
        } catch (Throwable $e) {
            error_log('Reset password DB error: ' . $e->getMessage());
            $this->setFlash('danger', 'Hệ thống đang bận, vui lòng thử lại sau.');
            $this->redirect('auth', 'login');
        }

        if ($this->isPost()) {
            $this->requirePostWithCsrf();

            $newPassword     = (string) ($_POST['new_password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

            if ($token === '') {
                $this->setFlash('danger', 'Thiếu mã xác thực đặt lại mật khẩu.');
            } elseif (!$this->isStrongPassword($newPassword)) {
                $this->setFlash('warning', 'Mật khẩu mới phải có ít nhất 8 ký tự, gồm chữ hoa, chữ thường và chữ số.');
            } elseif ($newPassword !== $confirmPassword) {
                $this->setFlash('warning', 'Mật khẩu xác nhận không khớp.');
            } else {
                $res = $userModel->resetPasswordByToken($token, $newPassword);
                $this->setFlash($res['ok'] ? 'success' : 'danger', (string) $res['message']);
                if ($res['ok']) {
                    $this->redirect('auth', 'login');
                }
            }

            header('Location: index.php?controller=auth&action=resetPassword&token=' . urlencode($token));
            exit;
        }

        $resetRow = $token !== '' ? $userModel->findValidPasswordReset($token) : null;

        $this->render('auth/reset_password', [
            'token'    => $token,
            'resetRow' => $resetRow,
        ], false);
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

        try {
            $user = (new UserModel())->findByUsername($username);
        } catch (Throwable $e) {
            error_log('Login DB error: ' . $e->getMessage());
            $this->showLoginError('Hệ thống đang bận, vui lòng thử lại sau.', $username);
            return;
        }

        $passwordOk = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH);

        if ($user === null || !$passwordOk) {
            $this->showLoginError('Tên đăng nhập hoặc mật khẩu không đúng', $username);
            return;
        }
        if ($user['status'] !== 'active') {
            $this->showLoginError('Tài khoản đã bị khóa, vui lòng liên hệ quản trị viên', $username);
            return;
        }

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

    private function isStrongPassword(string $password): bool
    {
        return mb_strlen($password) >= 8
            && preg_match('/[A-Z]/', $password) === 1
            && preg_match('/[a-z]/', $password) === 1
            && preg_match('/\d/', $password) === 1;
    }

    /** @return array{0: string, 1: string} */
    private function getResetTemplate(): array
    {
        $defaultTitle = 'Yêu cầu đặt lại mật khẩu';
        $defaultBody  = 'Vui lòng đến trực tiếp trung tâm tiếng Anh Thủ Khoa để được hỗ trợ cấp lại mật khẩu.';

        if (!class_exists('Database')) {
            return [$defaultTitle, $defaultBody];
        }

        try {
            $db = (new Database())->getConnection();
            $stmt = $db->query(
                "SELECT setting_key, setting_value FROM settings
                 WHERE setting_key IN ('password_reset_title', 'password_reset_template', 'reset_template_title', 'reset_template_body')"
            );
            $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_KEY_PAIR) : [];

            $title = (string) ($rows['password_reset_title'] ?? $rows['reset_template_title'] ?? $defaultTitle);
            $body  = (string) ($rows['password_reset_template'] ?? $rows['reset_template_body'] ?? $defaultBody);

            return [
                $title !== '' ? $title : $defaultTitle,
                $body !== '' ? $body : $defaultBody,
            ];
        } catch (Throwable $e) {
            return [$defaultTitle, $defaultBody];
        }
    }
}