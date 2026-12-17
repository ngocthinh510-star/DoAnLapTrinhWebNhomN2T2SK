<?php
declare(strict_types=1);

class NotificationModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Tạo một thông báo khẩn mới.
     */
    public function create(int $senderId, int $receiverId, string $title, string $message, string $type = 'urgent'): bool
    {
        $type = in_array($type, ['urgent', 'system'], true) ? $type : 'urgent';
        $sql = "INSERT INTO notifications (sender_id, receiver_id, title, message, type, is_read, created_at)
                VALUES (:sender_id, :receiver_id, :title, :message, :type, 0, NOW())";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':sender_id'   => $senderId,
            ':receiver_id' => $receiverId,
            ':title'       => $title,
            ':message'     => $message,
            ':type'        => $type,
        ]);
    }

    public function createBulk(int $senderId, array $receiverIds, string $title, string $message, string $type = 'system'): int
    {
        $count = 0;
        foreach ($receiverIds as $rid) {
            if ($this->create($senderId, (int) $rid, $title, $message, $type)) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Đếm số thông báo chưa đọc của 1 user (dùng để hiện chấm đỏ trên chuông).
     */
    public function getUnreadCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM notifications WHERE receiver_id = :user_id AND is_read = 0";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Lấy danh sách thông báo của 1 user (mới nhất lên trên).
     */
    public function getByUser(int $userId, int $limit = 50): array
    {
        $sql = "SELECT n.*, u.full_name AS sender_name, u.role AS sender_role
                FROM notifications n
                JOIN users u ON u.id = n.sender_id
                WHERE n.receiver_id = :user_id
                ORDER BY n.created_at DESC
                LIMIT :limit";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc.
     */
    public function markAsRead(int $id, int $userId): bool
    {
        $sql = "UPDATE notifications
                SET is_read = 1
                WHERE id = :id AND receiver_id = :user_id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id'      => $id,
            ':user_id' => $userId,
        ]);
    }

    /**
     * Đánh dấu tất cả thông báo của user là đã đọc.
     */
    public function markAllAsRead(int $userId): bool
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE receiver_id = :user_id AND is_read = 0";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':user_id' => $userId]);
    }

    /**
     * Lấy danh sách người nhận hợp lệ theo quyền:
     * - Admin gửi được cho: teacher, student, parent
     * - Teacher gửi được cho: admin
     */
    public function getAllowedReceivers(string $senderRole): array
    {
        if ($senderRole === 'admin') {
            $sql = "SELECT id, full_name, username, role
                    FROM users
                    WHERE role IN ('teacher', 'student', 'parent')
                    ORDER BY FIELD(role, 'teacher', 'student', 'parent'), full_name ASC";
            return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        if ($senderRole === 'teacher') {
            $sql = "SELECT id, full_name, username, role
                    FROM users
                    WHERE role = 'admin'
                    ORDER BY full_name ASC";
            return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        return [];
    }
}