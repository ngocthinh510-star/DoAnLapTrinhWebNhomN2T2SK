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
}
