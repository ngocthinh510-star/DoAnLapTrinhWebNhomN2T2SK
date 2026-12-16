<?php
declare(strict_types=1);

class ParentModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? (new Database())->getConnection();
    }

    /** Trả về ['id', 'full_name'] nếu học viên là con của phụ huynh này, ngược lại null. */
    public function getChildByIdAndParent(int $studentId, int $parentId): ?array
    {
        $st = $this->db->prepare(
            'SELECT s.id, u.full_name
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE s.id = ? AND s.parent_id = ?'
        );
        $st->execute([$studentId, $parentId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /** Danh sách con của phụ huynh theo parent_id. */
    public function getChildrenByParentId(int $parentId): array
    {
        $st = $this->db->prepare(
            'SELECT s.id, s.user_id, s.parent_id, s.date_of_birth, u.full_name, u.email, u.status
             FROM students s
             JOIN users u ON u.id = s.user_id
             WHERE s.parent_id = ?
             ORDER BY u.full_name ASC'
        );
        $st->execute([$parentId]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Các lớp học viên đang ghi danh (dùng cho ô lọc theo lớp). */
    public function getClassesByStudent(int $studentId): array
    {
        $st = $this->db->prepare(
            'SELECT DISTINCT c.id, c.class_name
             FROM enrollments e
             JOIN classes c ON c.id = e.class_id
             WHERE e.student_id = ?
             ORDER BY c.class_name ASC'
        );
        $st->execute([$studentId]);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array{present:int, absent:int, late:int} */
    public function getAttendanceSummary(int $studentId, string $from, string $to, ?int $classId = null): array
    {
        $summary = ['present' => 0, 'absent' => 0, 'late' => 0];

        $sql = 'SELECT a.status, COUNT(*) AS total
                FROM attendances a
                WHERE a.student_id = ? AND a.attendance_date BETWEEN ? AND ?';
        $params = [$studentId, $from, $to];

        if ($classId !== null) {
            $sql .= ' AND a.class_id = ?';
            $params[] = $classId;
        }
        $sql .= ' GROUP BY a.status';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
            if (isset($summary[$row['status']])) {
                $summary[$row['status']] = (int) $row['total'];
            }
        }

        return $summary;
    }

    public function getAttendanceDetails(int $studentId, string $from, string $to, ?int $classId = null): array
    {
        $sql = 'SELECT a.id, a.class_id, c.class_name, a.attendance_date, a.status
                FROM attendances a
                JOIN classes c ON c.id = a.class_id
                WHERE a.student_id = ? AND a.attendance_date BETWEEN ? AND ?';
        $params = [$studentId, $from, $to];

        if ($classId !== null) {
            $sql .= ' AND a.class_id = ?';
            $params[] = $classId;
        }
        $sql .= ' ORDER BY a.attendance_date DESC, c.class_name ASC';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getScoresByStudent(int $studentId, ?int $classId = null): array
    {
        $sql = 'SELECT sc.id, sc.class_id, c.class_name, sc.exam_name, sc.score
                FROM scores sc
                JOIN classes c ON c.id = sc.class_id
                WHERE sc.student_id = ?';
        $params = [$studentId];

        if ($classId !== null) {
            $sql .= ' AND sc.class_id = ?';
            $params[] = $classId;
        }
        $sql .= ' ORDER BY c.class_name ASC, sc.id ASC';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTuitionsByStudent(int $studentId, ?string $status = null): array
    {
        $sql = 'SELECT t.id, t.title, t.amount, t.due_date, t.status
                FROM tuitions t
                WHERE t.student_id = ?';
        $params = [$studentId];

        if ($status !== null) {
            $sql .= ' AND t.status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY t.due_date DESC, t.id DESC';

        $st = $this->db->prepare($sql);
        $st->execute($params);

        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}