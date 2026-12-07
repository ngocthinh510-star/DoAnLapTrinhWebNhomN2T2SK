
<?php

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Tìm tài khoản theo tên đăng nhập
    public function findByUsername(string $username): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, username, password_hash, role, status
             FROM users
             WHERE username = ?
             LIMIT 1'
        );

        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    // Lấy họ tên người dùng
    public function getFullName(int $userId, string $role): string
    {
        $stmt = $this->pdo->prepare(
            'SELECT full_name FROM users WHERE id = ? LIMIT 1'
        );

        $stmt->execute([$userId]);

        return (string) ($stmt->fetchColumn() ?: '');
    }
}
