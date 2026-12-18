<?php
declare(strict_types=1);

class UserModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection(); // class Database trong config/database.php
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, password_hash, full_name, role, status
             FROM users WHERE username = ? LIMIT 1'
        );
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, full_name, role, status FROM users WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy id hồ sơ (teachers.id / students.id / parents.id) từ users.id.
     * Ví dụ: $studentId = (new UserModel())->getProfileId('student', (int) $_SESSION['user_id']);
     */
    public function getProfileId(string $role, int $userId): ?int
    {
        $tables = ['teacher' => 'teachers', 'student' => 'students', 'parent' => 'parents'];
        if (!isset($tables[$role])) {
            return null;
        }
        $stmt = $this->db->prepare("SELECT id FROM {$tables[$role]} WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (int) $id;
    }

    public function updatePasswordSelfService(
        int $userId,
        string $currentPassword,
        string $newPassword,
        ?string $role = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): array {
        $st = $this->db->prepare('SELECT id, role, password_hash FROM users WHERE id = ? LIMIT 1');
        $st->execute([$userId]);
        $user = $st->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return ['ok' => false, 'message' => 'Không tìm thấy tài khoản.'];
        }

        $storedHash = (string) ($user['password_hash'] ?? '');
        if ($storedHash === '' || !password_verify($currentPassword, $storedHash)) {
            return ['ok' => false, 'message' => 'Mật khẩu hiện tại không chính xác.'];
        }

        if (password_verify($newPassword, $storedHash)) {
            return ['ok' => false, 'message' => 'Mật khẩu mới phải khác mật khẩu hiện tại.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $upd = $this->db->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $upd->execute([$newHash, $userId]);

        $effectiveRole = ($role !== null && $role !== '') ? $role : (string) ($user['role'] ?? '');
        $this->logPasswordChange(
            $userId,
            $effectiveRole,
            $ipAddress ?? ($_SERVER['REMOTE_ADDR'] ?? null),
            $userAgent ?? ($_SERVER['HTTP_USER_AGENT'] ?? null)
        );

        return ['ok' => true, 'message' => 'Đổi mật khẩu thành công.'];
    }

    public function logPasswordChange(int $userId, string $role, ?string $ipAddress, ?string $userAgent): void
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO password_change_logs (user_id, role, ip_address, user_agent, changed_at)
                 VALUES (?, ?, ?, ?, NOW())'
            );
            $stmt->execute([
                $userId,
                substr($role, 0, 32),
                $ipAddress !== null ? substr($ipAddress, 0, 45) : null,
                $userAgent !== null ? substr($userAgent, 0, 255) : null,
            ]);
        } catch (Throwable $e) {
            // Không chặn luồng đổi mật khẩu nếu bảng log chưa được import
        }
    }

    public function createPasswordResetToken(int $userId): string
    {
        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $stmt = $this->db->prepare(
            'INSERT INTO password_resets (user_id, token_hash) VALUES (?, ?)'
        );
        $stmt->execute([$userId, $tokenHash]);

        return $rawToken;
    }

    public function findValidPasswordReset(string $rawToken): ?array
    {
        $tokenHash = hash('sha256', $rawToken);
        $stmt = $this->db->prepare(
            'SELECT pr.id, pr.user_id, u.username, u.role
             FROM password_resets pr
             JOIN users u ON u.id = pr.user_id
             WHERE pr.token_hash = ? AND pr.used_at IS NULL
             LIMIT 1'
        );
        $stmt->execute([$tokenHash]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function resetPasswordByToken(string $rawToken, string $newPassword): array
    {
        $reset = $this->findValidPasswordReset($rawToken);
        if (!$reset) {
            return ['ok' => false, 'message' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã được sử dụng.'];
        }

        if (strtolower((string) ($reset['role'] ?? '')) === 'admin') {
            return ['ok' => false, 'message' => 'Tài khoản quản trị viên không hỗ trợ đặt lại mật khẩu qua liên kết này.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                 ->execute([$newHash, (int) $reset['user_id']]);

        $this->db->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = ?')
                 ->execute([(int) $reset['id']]);

        $this->logPasswordChange(
            (int) $reset['user_id'],
            (string) ($reset['role'] ?? ''),
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        );

        return ['ok' => true, 'message' => 'Đặt lại mật khẩu thành công. Bạn có thể đăng nhập ngay.'];
    }
}